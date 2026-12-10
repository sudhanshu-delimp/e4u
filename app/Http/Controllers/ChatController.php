<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Events\MessagesRead;
use App\Events\UserTyping;
use App\Models\ChatAttachment;
use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\User;
use App\Services\ChatEligibility;
use App\Support\ChatState;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Events\MessageChanged;
use App\Models\Notification;
use App\Events\CallOffer;
use App\Events\CallingChanged;
use App\Events\CallLogged;
use App\Services\ChatSocket;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class ChatController extends Controller
{

    protected $notification;
    // Filesystem disk (config/filesystems.php) where chat attachments are stored
    private const EDIT_MINUTES = 15;
    private const DISK = 'local';

    // Supported attachment extensions => [kind, mime used when the server cannot detect it]
    private const ATTACHMENT_EXTENSIONS = [
        // Images
        'jpg'  => ['image', 'image/jpeg'],
        'jpeg' => ['image', 'image/jpeg'],
        'jpe'  => ['image', 'image/jpeg'],
        'jfif' => ['image', 'image/jpeg'],
        'png'  => ['image', 'image/png'],
        'gif'  => ['image', 'image/gif'],
        'webp' => ['image', 'image/webp'],
        'bmp'  => ['image', 'image/bmp'],
        'avif' => ['image', 'image/avif'],
        'heic' => ['image', 'image/heic'],
        'heif' => ['image', 'image/heif'],
        'tif'  => ['image', 'image/tiff'],
        'tiff' => ['image', 'image/tiff'],
        'ico'  => ['image', 'image/x-icon'],
        // Videos
        'mp4'  => ['video', 'video/mp4'],
        'm4v'  => ['video', 'video/x-m4v'],
        'mov'  => ['video', 'video/quicktime'],
        'webm' => ['video', 'video/webm'],
        'ogv'  => ['video', 'video/ogg'],
        'mkv'  => ['video', 'video/x-matroska'],
        'avi'  => ['video', 'video/x-msvideo'],
        'wmv'  => ['video', 'video/x-ms-wmv'],
        'flv'  => ['video', 'video/x-flv'],
        '3gp'  => ['video', 'video/3gpp'],
        '3g2'  => ['video', 'video/3gpp2'],
        'mpg'  => ['video', 'video/mpeg'],
        'mpeg' => ['video', 'video/mpeg'],

        // Documents
        'pdf'  => ['document', 'application/pdf'],
        'doc'  => ['document', 'application/msword'],
        'docx' => ['document', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
        'xls'  => ['document', 'application/vnd.ms-excel'],
        'xlsx' => ['document', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
        'ppt'  => ['document', 'application/vnd.ms-powerpoint'],
        'pptx' => ['document', 'application/vnd.openxmlformats-officedocument.presentationml.presentation'],
        'txt'  => ['document', 'text/plain'],
        'csv'  => ['document', 'text/csv'],
        'rtf'  => ['document', 'application/rtf'],
        'odt'  => ['document', 'application/vnd.oasis.opendocument.text'],
        'ods'  => ['document', 'application/vnd.oasis.opendocument.spreadsheet'],
        'odp'  => ['document', 'application/vnd.oasis.opendocument.presentation'],

        // Voice messages and audio
        'weba' => ['audio', 'audio/webm'],
        'm4a'  => ['audio', 'audio/mp4'],
        'ogg'  => ['audio', 'audio/ogg'],
        'oga'  => ['audio', 'audio/ogg'],
        'opus' => ['audio', 'audio/ogg'],
        'mp3'  => ['audio', 'audio/mpeg'],
        'wav'  => ['audio', 'audio/wav'],
        'aac'  => ['audio', 'audio/aac'],
    ];

    public function __construct(private ChatEligibility $eligibility)
    {
        $this->middleware('auth');
        $this->notification = new Notification();
    }
    /**
     * Chat list. Query: filter=active|archived|deleted, location=australia|mine
     *
     * A chat is listed when it was added by this person (is_listed), or when it has messages
     * and was not deleted by this person. The appointed Agent is always listed first.
     */
    public function index(Request $request): JsonResponse
    {
        $me       = $request->user();
        $filter   = $request->query('filter', 'active');
        $location = $request->query('location', 'australia');

        // Current location, falling back to the home state when it is empty
        $myLocation = (int) ($me->current_state_id ?: $me->state_id);
        $myAgentIds = $this->appointedAgentIds($me);

        // The appointed Agent always has a chat in the list, nobody has to search for it
        $this->ensureAgentChats($me);

        $query = DB::table('chat_participants as p')
            ->join('chat_conversations as c', 'c.id', '=', 'p.conversation_id')
            ->where('p.user_id', $me->id)
            ->select(
                'c.id',
                'c.user_one_id',
                'c.user_two_id',
                'c.last_message_id',
                'c.last_message_at',
                'p.is_muted',
                'p.is_archived',
                'p.deleted_at',
                'p.cleared_at'
            );

        if ($filter === 'deleted') {
            // Deleted by me, and not brought back by a newer message or by adding the member again
            $query->whereNotNull('p.deleted_at')
                ->where('p.is_listed', 0)
                ->where(function ($q) {
                    $q->whereNull('c.last_message_at')
                        ->orWhereColumn('c.last_message_at', '<=', 'p.deleted_at');
                });
        } else {
            $this->whereVisible($query);
            $query->where('p.is_archived', $filter === 'archived' ? 1 : 0);
        }

        $rows = $query
            ->orderByRaw('COALESCE(c.last_message_at, c.created_at) DESC')
            ->limit(50)
            ->get();

        $otherIds = $rows->map(fn($r) => (int) $r->user_one_id === $me->id ? $r->user_two_id : $r->user_one_id);

        $users = User::query()
            ->whereIn('id', $otherIds)
            ->get([
                'id',
                'name',
                'business_name',
                'entity_name',
                'member_id',
                'avatar_img',
                'state_id',
                'current_state_id',
                'last_online_at',
                'type',
            ])
            ->keyBy('id');
        $positions = DB::table('staff_details')->whereIn('user_id', $otherIds)->pluck('position', 'user_id');

        // Newest message I can still see in each chat. Messages before a delete or "Clear chat",
        // and messages I deleted for myself, are left out.
        $lastIds = DB::table('chat_messages as m')
            ->join('chat_participants as p', function ($join) use ($me) {
                $join->on('p.conversation_id', '=', 'm.conversation_id')
                    ->where('p.user_id', '=', $me->id);
            })
            ->whereIn('m.conversation_id', $rows->pluck('id'))
            ->where(function ($q) {
                $q->whereNull('p.deleted_at')->orWhereColumn('m.created_at', '>', 'p.deleted_at');
            })
            ->where(function ($q) {
                $q->whereNull('p.cleared_at')->orWhereColumn('m.created_at', '>', 'p.cleared_at');
            })
            ->whereNotExists(function ($q) use ($me) {
                $q->select(DB::raw(1))
                    ->from('chat_message_hides as h')
                    ->whereColumn('h.message_id', 'm.id')
                    ->where('h.user_id', $me->id);
            })
            ->groupBy('m.conversation_id')
            ->selectRaw('m.conversation_id, MAX(m.id) as last_id')
            ->pluck('last_id', 'conversation_id');

        $lastMessages = ChatMessage::withTrashed()
            ->whereIn('id', $lastIds->values())
            ->get(['id', 'body', 'type', 'sender_id', 'created_at', 'deleted_at'])
            ->keyBy('id');

        $unread = $this->unreadCounts($me->id, $rows->pluck('id')->all());
        // Blocks in either direction, to show the banner and disable the composer
        $blockedByMe = DB::table('chat_blocks')->where('blocker_id', $me->id)
            ->whereIn('blocked_id', $otherIds)->pluck('blocked_id')->all();
        $blockedMe = DB::table('chat_blocks')->where('blocked_id', $me->id)
            ->whereIn('blocker_id', $otherIds)->pluck('blocker_id')->all();

        $australiaIds = collect(config('escorts.profile.states', []))
            ->filter(fn($s) => str_starts_with($s['timeZone'] ?? '', 'Australia/'))
            ->keys()
            ->map(fn($k) => (int) $k)
            ->all();

        $data = $rows->map(function ($r) use ($me, $users, $lastMessages, $unread, $myAgentIds, $blockedByMe, $blockedMe, $lastIds, $positions) {
            $otherId = (int) $r->user_one_id === $me->id ? (int) $r->user_two_id : (int) $r->user_one_id;
            $other   = $users->get($otherId);
            if (! $other) {
                return null; // the user was deleted, the final ->filter() drops this row
            }
            $last    = $lastMessages->get($lastIds[$r->id] ?? 0);

            // Messages before a delete or "Clear chat" are hidden for me
            // $hideBefore = collect([$r->deleted_at, $r->cleared_at])->filter()->max();

            // if ($last && $hideBefore && (string) $r->last_message_at <= (string) $hideBefore) {
            //     $last = null;
            // }

            return [
                'id'           => $r->id,
                'user'         => [
                    'id'             => $other->id,
                    'name'           => ChatState::displayName($other),
                    'member_id'      => $other->member_id,
                    'avatar'         => $other->avatar_img,
                    'color'          => ChatState::color($other->state_id),
                    'type'           => (int) $other->type,
                    'type_label'     => ChatState::typeLabel($other, $positions[$other->id] ?? null),
                    'location_id'    => (int) ($other->current_state_id ?: $other->state_id),
                    'last_online_at' => $other->last_online_at,
                ],
                'last'         => $last ? [
                    'preview'    => $this->preview($last),
                    'created_at' => \Carbon\Carbon::parse($last->created_at)->toIso8601String(),
                    'mine'       => (int) $last->sender_id === $me->id,
                ] : null,
                'unread'       => (int) ($unread[$r->id] ?? 0),
                'is_muted'     => (bool) $r->is_muted,
                'is_archived'  => (bool) $r->is_archived,
                'is_appointed' => in_array((int) $other->id, $myAgentIds, true),
                'blocked_by_me' => in_array($other->id, $blockedByMe),
                'blocked_me'    => in_array($other->id, $blockedMe),
            ];
        })->filter();

        // Location radio:
        // "mine" = same state as me (all shown when my own location is unknown),
        // "australia" = any Australian state
        $isAustralian = fn($id) => in_array((int) $id, $australiaIds, true);

        $adminTypes = config('chat.admin_types', []);
        $meIsAdmin  = in_array((int) $me->type, $adminTypes, true);
        $meIsOperator = in_array((int) $me->type, config('chat.operator_types', []), true);

        $data = $data->filter(function ($item) use ($location, $myLocation, $australiaIds, $meIsAdmin, $meIsOperator, $adminTypes) {
            if (
                $item['is_appointed']
                || $meIsAdmin
                || $meIsOperator
                || in_array($item['user']['type'], $adminTypes, true)
                || in_array((int) $item['user']['type'], config('chat.operator_types', []), true)
            ) {
                return true;
            }

            $stateId = $item['user']['location_id'];

            if ($location === 'mine') {
                return $myLocation === 0 || $stateId === $myLocation;
            }

            return in_array($stateId, $australiaIds, true);
        });


        // The appointed Agent stays on top, the rest keep the latest-message order
        $data = $data->sortBy(fn($item) => $item['is_appointed'] ? 0 : 1);

        return response()->json(['data' => $data->values()]);
    }

    /**
     * New chat modal: search members by Member ID.
     */
    /**
     * Add Member modal: everyone who can be chatted with and is not in my chat list yet.
     * An empty search returns the full list, otherwise it matches Member ID or name.
     */
    public function members(Request $request): JsonResponse
    {
        $me   = $request->user();
        $term = trim((string) $request->query('q', ''));

        $query = User::query()
            ->whereIn('type', $this->eligibility->targetTypes($me))
            ->where('id', '!=', $me->id);

        // Members who already have a chat in my list are not offered again
        $inList = $this->visibleChatUserIds($me->id);

        if ($inList) {
            $query->whereNotIn('id', $inList);
        }

        if ($term !== '') {
            $like = '%' . $term . '%';

            $query->where(function ($q) use ($like) {
                $q->where('member_id', 'like', $like)
                    ->orWhere('name', 'like', $like)
                    ->orWhere('business_name', 'like', $like);
            });
        }

        $type = (int) $me->type;

        if ($type === (int) config('chat.types.agent')) {
            $agentCountry  = (int) DB::table('states')->where('id', (int) $me->state_id)->value('country_id');
            $operatorTypes = array_map('strval', config('chat.operator_types', [7]));

            // An Agent sees advertisers who appointed them, and the Operators of their country
            $query->where('enabled', 1)->where(function ($q) use ($me, $agentCountry, $operatorTypes) {
                $q->where('assigned_agent_id', $me->id)
                    ->orWhereIn('id', DB::table('agent_escorts')->where('agent_id', $me->id)->pluck('escort_id'))
                    ->orWhere(function ($o) use ($agentCountry, $operatorTypes) {
                        $o->whereIn('type', $operatorTypes)->where('country_id', $agentCountry);
                    });
            });
        } elseif (in_array($type, [(int) config('chat.types.escort'), (int) config('chat.types.massage_center')], true)) {
            // An escort or massage centre sees viewers who have them in their Legbox, and their own Agent
            $viewerIds = $this->eligibility->viewerIdsFor($me);

            $agentIds = DB::table('agent_escorts')->where('escort_id', $me->id)->pluck('agent_id');

            $query->where(function ($q) use ($viewerIds, $me, $agentIds) {
                $q->whereIn('id', $viewerIds)
                    ->orWhere('id', (int) $me->assigned_agent_id)
                    ->orWhereIn('id', $agentIds);
            });
        } elseif ($type === (int) config('chat.types.viewer')) {
            $query->whereIn('id', $this->eligibility->advertiserIdsIn($me));
        } elseif (in_array($type, config('chat.operator_types', []), true)) {
            $stateIds   = $this->eligibility->stateIdsOfCountry((int) $me->country_id);
            $adminTypes = array_map('strval', config('chat.admin_types', []));

            // An Operator sees Agents in their country, and E4U staff
            $query->where('enabled', 1)->where(function ($q) use ($stateIds, $adminTypes) {
                $q->where(function ($a) use ($stateIds) {
                    $a->where('type', (string) config('chat.types.agent'))->whereIn('state_id', $stateIds);
                })->orWhereIn('type', $adminTypes);
            });
        }


        if (in_array($type, config('chat.admin_types', []), true)) {
            // E4U staff can message anyone who is active
            $query->where('enabled', 1);
        }

        $users = $query->orderBy('member_id')->limit(50)->get([
            'id',
            'name',
            'business_name',
            'entity_name',
            'member_id',
            'avatar_img',
            'state_id',
            'type',
            'last_online_at',
            'assigned_agent_id',
            'operator_id',
        ]);

        $positions = DB::table('staff_details')->whereIn('user_id', $users->pluck('id'))->pluck('position', 'user_id');

        // The remaining rules (settings, blocks, appointment) are checked per person
        $data = $users
            ->filter(fn(User $u) => $this->eligibility->canStart($me, $u)['ok'])
            ->map(fn(User $u) => [
                'id'             => $u->id,
                'name'           => ChatState::displayName($u),
                'member_id'      => $u->member_id,
                'avatar'         => $u->avatar_img,
                'color'          => ChatState::color($u->state_id),
                'type_label'     => ChatState::typeLabel($u, $positions[$u->id] ?? null),
                'last_online_at' => $u->last_online_at,
            ])
            ->values();

        return response()->json(['data' => $data]);
    }

    private function isAdminUser(User $user): bool
    {
        return in_array((int) $user->type, config('chat.admin_types', []), true);
    }

    /**
     * Start a chat (or reopen an existing one) with the given user.
     * The chat is listed for the person who adds the member right away,
     * the other person sees it once the first message is sent.
     */
    public function store(Request $request): JsonResponse
    {
        $input = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $me     = $request->user();
        $target = User::findOrFail($input['user_id']);

        $result = $this->eligibility->canStart($me, $target);

        if (! $result['ok']) {
            return response()->json(['message' => $result['reason']], 422);
        }

        $conversation = DB::transaction(function () use ($me, $target) {
            $conversation = ChatConversation::between($me->id, $target->id)
                ?? ChatConversation::forceCreate([
                    'user_one_id' => min($me->id, $target->id),
                    'user_two_id' => max($me->id, $target->id),
                ]);

            foreach ([$me->id, $target->id] as $userId) {
                $exists = DB::table('chat_participants')
                    ->where('conversation_id', $conversation->id)
                    ->where('user_id', $userId)
                    ->exists();

                if (! $exists) {
                    DB::table('chat_participants')->insert([
                        'conversation_id' => $conversation->id,
                        'user_id'         => $userId,
                    ]);
                }
            }

            // Show it in my list, even before a message exists
            DB::table('chat_participants')
                ->where('conversation_id', $conversation->id)
                ->where('user_id', $me->id)
                ->update(['is_listed' => 1, 'is_archived' => 0]);

            return $conversation;
        });

        return response()->json([
            'conversation_id' => $conversation->id,
            // Full user details so the header can show them before the first message
            'user'            => [
                'id'             => $target->id,
                'name'           => ChatState::displayName($target),
                'member_id'      => $target->member_id,
                'avatar'         => $target->avatar_img,
                'color'          => ChatState::color($target->state_id),
                'type'           => (int) $target->type,
                'type_label'     => ChatState::typeLabel($target, DB::table('staff_details')->where('user_id', $target->id)->value('position')),
                'location_id'    => (int) ($target->current_state_id ?: $target->state_id),
                'last_online_at' => $target->last_online_at,
            ],
        ]);
    }

    /**
     * Messages of one conversation, newest page first.
     * Query: before_id (cursor), limit (default 30, max 100).
     * Returned in ascending order so the UI can prepend the page.
     */
    public function messages(Request $request, int $conversation): JsonResponse
    {
        $me   = $request->user();
        $conv = $this->conversationFor($me->id, $conversation);

        $limit    = max(1, min((int) $request->query('limit', 30), 100));
        $beforeId = (int) $request->query('before_id', 0);

        $participant = DB::table('chat_participants')
            ->where('conversation_id', $conv->id)
            ->where('user_id', $me->id)
            ->first();

        $query = ChatMessage::withTrashed()
            ->where('conversation_id', $conv->id)
            ->whereNotExists(function ($q) use ($me) {
                $q->select(DB::raw(1))
                    ->from('chat_message_hides as h')
                    ->whereColumn('h.message_id', 'chat_messages.id')
                    ->where('h.user_id', $me->id);
            })
            ->with('attachments', 'reactions', 'replyTo')
            ->orderByDesc('id');

        if ($beforeId > 0) {
            $query->where('id', '<', $beforeId);
        }

        // History I deleted earlier stays hidden for me only
        // History I deleted or cleared earlier stays hidden for me only
        $hideBefore = collect([$participant->deleted_at ?? null, $participant->cleared_at ?? null])
            ->filter()
            ->max();

        if ($hideBefore) {
            $query->where('created_at', '>', $hideBefore);
        }

        $rows    = $query->limit($limit + 1)->get();
        $hasMore = $rows->count() > $limit;
        $rows    = $rows->take($limit)->reverse()->values();

        return response()->json([
            'data'     => $rows->map(fn(ChatMessage $m) => $this->payload($m))->values(),
            'has_more' => $hasMore,
        ]);
    }

    /**
     * Send a message: text, several images/videos, or both (files with a caption).
     */
    public function send(Request $request, int $conversation): JsonResponse
    {
        $me   = $request->user();
        $conv = $this->conversationFor($me->id, $conversation);

        $input = $request->validate([
            'body'    => ['nullable', 'string', 'max:5000', 'required_without:files'],
            'files'   => ['nullable', 'array', 'max:10', 'required_without:body'],
            'files.*' => ['file', 'max:51200'], // 50 MB each, in kilobytes
            'reply_to' => ['nullable', 'integer'],
        ]);

        $otherId = $conv->otherUserId($me->id);
        $other   = User::findOrFail($otherId);

        // Rules are enforced on the server, hiding UI is not enough
        if (! $this->eligibility->canContinue($me, $other)) {
            return response()->json(['message' => 'You cannot message this user.'], 403);
        }

        $body = isset($input['body']) ? trim($input['body']) : '';
        $body = $body === '' ? null : $body;

        // A reply must point to a message of this same chat
        $replyTo = null;

        if (! empty($input['reply_to'])) {
            $replyTo = ChatMessage::withTrashed()
                ->where('id', (int) $input['reply_to'])
                ->where('conversation_id', $conv->id)
                ->value('id');
        }

        $files = $request->file('files') ?: [];

        if ($files instanceof UploadedFile) {
            $files = [$files];
        }

        if (! $files && $body === null) {
            return response()->json(['message' => 'Message is empty.'], 422);
        }

        // Check every file before anything is saved
        $items = [];

        foreach ($files as $file) {
            // getRealPath() can return false on Windows when the temp folder is restricted
            $realPath = $file->getRealPath() ?: $file->getPathname();

            if (! $file->isValid() || ! $realPath || ! is_readable($realPath)) {
                Log::warning('Chat upload rejected', [
                    'error_code'     => $file->getError(),
                    'error_message'  => $file->getErrorMessage(),
                    'client_name'    => $file->getClientOriginalName(),
                    'upload_max'     => ini_get('upload_max_filesize'),
                    'post_max'       => ini_get('post_max_size'),
                    'upload_tmp_dir' => ini_get('upload_tmp_dir'),
                ]);

                return response()->json([
                    'message' => 'Upload failed: ' . $file->getErrorMessage(),
                ], 422);
            }

            $info = $this->detectAttachment($file);

            if (! $info) {
                return response()->json([
                    'message' => $file->getClientOriginalName() . ' is not supported. Send images or videos.',
                ], 422);
            }

            $items[] = $info + ['path' => $realPath, 'size' => (int) $file->getSize()];
        }

        $message = DB::transaction(function () use ($conv, $me, $body, $items, $replyTo) {
            $message = ChatMessage::create([
                'conversation_id' => $conv->id,
                'sender_id'       => $me->id,
                'body'            => $body,
                'type'            => $items ? $items[0]['kind'] : 'text',
                'reply_to_id'     => $replyTo,
            ]);

            foreach ($items as $item) {
                $path = 'chat/' . $conv->id . '/' . Str::uuid() . '.' . $item['ext'];

                if (! Storage::disk(self::DISK)->put($path, file_get_contents($item['path']))) {
                    throw new \RuntimeException('Attachment could not be saved.');
                }

                ChatAttachment::create([
                    'message_id' => $message->id,
                    'path'       => $path,
                    'name'       => $item['name'] ?? null,
                    'kind'       => $item['kind'],
                    'mime'       => $item['mime'],
                    'size'       => $item['size'],
                ]);
            }

            $conv->update([
                'last_message_id' => $message->id,
                'last_message_at' => $message->created_at,
            ]);

            // A new message shows the chat in both lists and brings it back from the archive
            DB::table('chat_participants')
                ->where('conversation_id', $conv->id)
                ->update(['is_archived' => 0, 'is_listed' => 1]);

            return $message;
        });

        $message->load('attachments');

        $payload = $this->payload($message);

        $sender = $request->user();

        $muted = (bool) DB::table('chat_participants')
            ->where('conversation_id', $conv->id)
            ->where('user_id', $otherId)
            ->value('is_muted');

        // Extra info is only for the notification, the saved message is unchanged
        broadcast(new MessageSent($payload + ['notify' => [
            'muted'  => $muted,
            'name'   => ChatState::displayName($sender),
            'avatar' => $sender->avatar_img,
            'color'  => ChatState::color($sender->state_id),
        ]], $otherId));

        $this->notifyNewMessage($me, $other, $conv);

        return response()->json(['data' => $payload], 201);
    }

    /**
     * Alert Centre notification for a new message. Skipped when the chat is muted,
     * or when the person still has an unseen notification from the same sender.
     */
    private function chatConsoleUrl(User $to, int $conversationId): ?string
    {
        $base = match ((int) $to->type) {
            0    => route('user.viewer-messages', [], false),
            1, 2 => route('admin.messages', [], false),
            3    => route('escort.dashboard.agent-messages', [], false),
            4    => '/center-dashboard/messages',
            5    => route('agent.agent-messages', [], false),
            7, 9 => route('operator.operator-messages', [], false),
            default => null,
        };

        return $base ? $base . '?conversation=' . $conversationId : null;
    }

    private function notifyNewMessage(User $from, User $to, ChatConversation $conv): void
    {
        try {
            $muted = DB::table('chat_participants')
                ->where('conversation_id', $conv->id)
                ->where('user_id', $to->id)
                ->value('is_muted');

            if ($muted) {
                return;
            }

            $text = 'New message from ' . e(ChatState::displayName($from));
            $url  = $this->chatConsoleUrl($to, $conv->id);
            $title = $url
                ? '<a href="' . e($url) . '" style="color:inherit;text-decoration:none;display:block;">' . $text . '</a>'
                : $text;

            $unseen = DB::table('notifications')
                ->where('to_user', $to->id)
                ->where('title', $title)
                ->where('is_seen', 0)
                ->exists();

            if ($unseen) {
                return;
            }

            $this->notification->sendNotification([
                'title'                     => $title,
                'to_user'                   => [$to->id],
                'notification_type'         => 'general',
                'notification_listing_type' => '2',
            ]);
        } catch (\Throwable $e) {
            // A notification problem must never stop the message
            report($e);
        }
    }


    /**
     * Mark everything in the conversation as read for me
     * and tell the sender so the ticks turn blue.
     */
    public function read(Request $request, int $conversation): JsonResponse
    {
        $me   = $request->user();
        $conv = $this->conversationFor($me->id, $conversation);

        $latestId = ChatMessage::query()->where('conversation_id', $conv->id)->max('id');

        if ($latestId) {
            DB::table('chat_participants')
                ->where('conversation_id', $conv->id)
                ->where('user_id', $me->id)
                ->update(['last_read_message_id' => $latestId]);

            $updated = ChatMessage::query()
                ->where('conversation_id', $conv->id)
                ->where('sender_id', '!=', $me->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);

            if ($updated > 0) {
                broadcast(new MessagesRead(
                    $conv->id,
                    $me->id,
                    (int) $latestId,
                    $conv->otherUserId($me->id)
                ));
            }
        }

        return response()->json(['ok' => true]);
    }

    /**
     * "User is typing" signal for the other participant.
     */
    public function typing(Request $request, int $conversation): JsonResponse
    {
        $me   = $request->user();
        $conv = $this->conversationFor($me->id, $conversation);

        $otherId = $conv->otherUserId($me->id);

        if (! $this->isBlockedEitherWay($me->id, $otherId)) {
            broadcast(new UserTyping($conv->id, $me->id, $otherId));
        }

        return response()->json(['ok' => true]);
    }


    /**
     * Details of the person on the other side, for the Contact Info popup.
     */
    public function contact(Request $request, int $conversation): JsonResponse
    {
        $me   = $request->user();
        $conv = $this->conversationFor($me->id, $conversation);

        $user = User::findOrFail($conv->otherUserId($me->id));

        $locationId = (int) ($user->current_state_id ?: $user->state_id);
        $homeId     = (int) $user->state_id;

        return response()->json([
            'data' => [
                'id'             => $user->id,
                'name'           => ChatState::displayName($user),
                'phone'          => formatMobileNumber($user->phone),
                'member_id'      => $user->member_id,
                'email'      => $user->email,
                'avatar'         => $user->avatar_img,
                'color'          => ChatState::color($user->state_id),
                'type'           => ChatState::typeLabel($user, DB::table('staff_details')->where('user_id', $user->id)->value('position')),
                'location'       => config("escorts.profile.states.{$locationId}.stateName"),
                'home_state'     => config("escorts.profile.states.{$homeId}.stateName"),
                'member_since'   => $user->created_at ? $user->created_at->format('d-m-Y') : null,
                'last_online_at' => $user->last_online_at
                    ? $user->last_online_at->format('d-m-Y H:i A')
                    : null,
            ],
        ]);
    }

    /**
     * Archive or unarchive a conversation for me only.
     * Body: archived (true to archive, false to bring it back).
     */
    public function archive(Request $request, int $conversation): JsonResponse
    {
        $me   = $request->user();
        $conv = $this->conversationFor($me->id, $conversation);
        // The chat with the appointed Agent always stays in the list
        if (
            $request->boolean('archived', true)
            && in_array($conv->otherUserId($me->id), $this->appointedAgentIds($me), true)
        ) {
            return response()->json(['message' => 'The chat with your appointed Agent cannot be archived.'], 422);
        }

        $archived = $request->boolean('archived', true);

        DB::table('chat_participants')
            ->where('conversation_id', $conv->id)
            ->where('user_id', $me->id)
            ->update(['is_archived' => $archived ? 1 : 0]);

        return response()->json(['archived' => $archived]);
    }

    public function search(Request $request, ChatConversation $conversation)
    {
        abort_unless($conversation->hasParticipant($request->user()->id), 403);

        $term = trim((string) $request->query('q', ''));

        if (mb_strlen($term) < 2) {
            return response()->json(['total' => 0, 'data' => []]);
        }

        $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term) . '%';

        $query = ChatMessage::where('conversation_id', $conversation->id)
            ->whereNotNull('body')
            ->where('body', 'like', $like);

        $total = (clone $query)->count();

        $rows = $query->orderByDesc('id')->limit(50)->get(['id', 'sender_id', 'body', 'created_at']);

        return response()->json(['total' => $total, 'data' => $rows]);
    }


    /**
     * Delete a conversation for me only. The other person keeps it and
     * every message stays in the database. A new message brings the chat back,
     * but the history before the delete stays hidden for me.
     */
    public function destroy(Request $request, int $conversation): JsonResponse
    {
        $me   = $request->user();
        $conv = $this->conversationFor($me->id, $conversation);
        // OC(A): records are kept, E4U staff can archive but not delete
        if ($this->isAdminUser($me)) {
            return response()->json(['message' => 'Chats cannot be deleted. Use Archive instead.'], 422);
        }
        // The chat with the appointed Agent always stays in the list
        if (in_array($conv->otherUserId($me->id), $this->appointedAgentIds($me), true)) {
            return response()->json(['message' => 'The chat with your appointed Agent cannot be deleted.'], 422);
        }

        $latestId = ChatMessage::withTrashed()->where('conversation_id', $conv->id)->max('id');

        DB::table('chat_participants')
            ->where('conversation_id', $conv->id)
            ->where('user_id', $me->id)
            ->update([
                'deleted_at'           => now(),
                'is_archived'          => 0,
                'is_listed'            => 0,
                'last_read_message_id' => $latestId,
            ]);

        return response()->json(['deleted' => true]);
    }

    /**
     * Edit my own message, only within the first 15 minutes.
     */
    public function updateMessage(Request $request, int $message): JsonResponse
    {
        $me   = $request->user();
        $msg  = ChatMessage::withTrashed()->findOrFail($message);
        $conv = $this->conversationFor($me->id, $msg->conversation_id);

        abort_if((int) $msg->sender_id !== (int) $me->id, 403);

        if ($msg->trashed()) {
            return response()->json(['message' => 'This message was deleted.'], 422);
        }

        if ($msg->attachments()->exists()) {
            return response()->json(['message' => 'Messages with attachments cannot be edited.'], 422);
        }

        if ($msg->created_at->lt(now()->subMinutes(self::EDIT_MINUTES))) {
            return response()->json([
                'message' => 'Messages can be edited only within ' . self::EDIT_MINUTES . ' minutes.',
            ], 422);
        }

        $input = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $body = trim($input['body']);

        if ($body === '') {
            return response()->json(['message' => 'Message is empty.'], 422);
        }

        $otherId = $conv->otherUserId($me->id);

        if (! $this->eligibility->canContinue($me, User::findOrFail($otherId))) {
            return response()->json(['message' => 'You cannot message this user.'], 403);
        }

        $msg->update(['body' => $body, 'edited_at' => now()]);
        $msg->load('attachments');

        $payload = $this->payload($msg);

        broadcast(new MessageChanged($payload, $otherId));

        return response()->json(['data' => $payload]);
    }

    /**
     * Delete a message. Mode "me" hides it for me only (any message),
     * mode "everyone" removes it for both people (my own messages only).
     * The record stays in the database either way.
     */
    public function deleteMessage(Request $request, int $message): JsonResponse
    {
        $me   = $request->user();
        $msg  = ChatMessage::withTrashed()->findOrFail($message);
        $conv = $this->conversationFor($me->id, $msg->conversation_id);

        $input = $request->validate([
            'mode' => ['required', 'in:me,everyone'],
        ]);

        // Records in chats with E4U staff are kept
        if ($this->isAdminUser($me)) {
            return response()->json(['message' => 'Messages cannot be deleted. Use Archive instead.'], 422);
        }

        $peer = User::find($conv->otherUserId($me->id));

        if ($input['mode'] === 'everyone' && $peer && $this->isAdminUser($peer)) {
            return response()->json(['message' => 'Messages in chats with E4U staff cannot be deleted for everyone.'], 422);
        }

        if ($input['mode'] === 'me') {
            DB::table('chat_message_hides')->insertOrIgnore([
                'message_id' => $msg->id,
                'user_id'    => $me->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['hidden' => true]);
        }

        abort_if((int) $msg->sender_id !== (int) $me->id, 403);

        if (! $msg->trashed()) {
            $msg->delete();
        }

        $payload = $this->payload($msg);

        broadcast(new MessageChanged($payload, $conv->otherUserId($me->id)));

        return response()->json(['data' => $payload]);
    }


    /**
     * React to a message with one emoji. The same emoji again removes the reaction,
     * a different emoji replaces it.
     */
    public function react(Request $request, int $message): JsonResponse
    {
        $me   = $request->user();
        $msg  = ChatMessage::withTrashed()->findOrFail($message);
        $conv = $this->conversationFor($me->id, $msg->conversation_id);

        if ($msg->trashed()) {
            return response()->json(['message' => 'This message was deleted.'], 422);
        }

        $input = $request->validate([
            'emoji' => ['required', 'string', 'max:16'],
        ]);

        // Any emoji is accepted, plain text is not
        if (! preg_match('/[^\x00-\x7F]/u', $input['emoji']) || preg_match('/[\x00-\x20A-Za-z0-9<>"\'&]/', $input['emoji'])) {
            return response()->json(['message' => 'This reaction is not available.'], 422);
        }

        $otherId = $conv->otherUserId($me->id);

        if (! $this->eligibility->canContinue($me, User::findOrFail($otherId))) {
            return response()->json(['message' => 'You cannot message this user.'], 403);
        }

        $existing = DB::table('chat_reactions')
            ->where('message_id', $msg->id)
            ->where('user_id', $me->id)
            ->first();

        if ($existing && $existing->emoji === $input['emoji']) {
            DB::table('chat_reactions')->where('id', $existing->id)->delete();
        } elseif ($existing) {
            DB::table('chat_reactions')->where('id', $existing->id)
                ->update(['emoji' => $input['emoji'], 'updated_at' => now()]);
        } else {
            DB::table('chat_reactions')->insert([
                'message_id' => $msg->id,
                'user_id'    => $me->id,
                'emoji'      => $input['emoji'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $msg->load('attachments', 'reactions');

        $payload = $this->payload($msg);

        // The other person's page updates the message the same way as an edit
        broadcast(new MessageChanged($payload, $otherId));

        return response()->json(['data' => $payload]);
    }



    /**
     * Clear the messages of a conversation for me only. The chat stays in my list
     * and the other person keeps everything.
     */
    public function clear(Request $request, int $conversation): JsonResponse
    {
        $me   = $request->user();
        $conv = $this->conversationFor($me->id, $conversation);
        // OC(A): records are kept, E4U staff can archive but not delete
        if ($this->isAdminUser($me)) {
            return response()->json(['message' => 'Chats cannot be deleted. Use Archive instead.'], 422);
        }

        $latestId = ChatMessage::withTrashed()->where('conversation_id', $conv->id)->max('id');

        DB::table('chat_participants')
            ->where('conversation_id', $conv->id)
            ->where('user_id', $me->id)
            ->update(['cleared_at' => now(), 'last_read_message_id' => $latestId]);

        return response()->json(['cleared' => true]);
    }

    /**
     * Block the person on the other side of this conversation.
     */
    public function block(Request $request, int $conversation): JsonResponse
    {
        $me    = $request->user();
        $conv  = $this->conversationFor($me->id, $conversation);
        $other = User::findOrFail($conv->otherUserId($me->id));

        if (in_array((int) $other->type, config('chat.unblockable', []), true)) {
            return response()->json(['message' => 'This user cannot be blocked.'], 422);
        }

        DB::table('chat_blocks')->insertOrIgnore([
            'blocker_id' => $me->id,
            'blocked_id' => $other->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['blocked' => true]);
    }

    public function unblock(Request $request, int $conversation): JsonResponse
    {
        $me   = $request->user();
        $conv = $this->conversationFor($me->id, $conversation);

        DB::table('chat_blocks')
            ->where('blocker_id', $me->id)
            ->where('blocked_id', $conv->otherUserId($me->id))
            ->delete();

        return response()->json(['blocked' => false]);
    }

    /**
     * Stream an attachment, only for the two people in the conversation.
     */
    public function attachment(Request $request, int $attachment)
    {
        $row     = ChatAttachment::findOrFail($attachment);
        $message = ChatMessage::withTrashed()->findOrFail($row->message_id);

        $this->conversationFor($request->user()->id, $message->conversation_id);

        // A message deleted for everyone no longer serves its files
        abort_if($message->trashed(), 404);

        $disk = Storage::disk(self::DISK);

        abort_unless($disk->exists($row->path), 404);

        // Drop any stray output so the file is not corrupted
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        return response()->file($disk->path($row->path), [
            'Content-Type'           => $row->mime ?: 'application/octet-stream',
            'Cache-Control'          => 'private, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    // ---------------------------------------------------------------
    // Helpers
    // ---------------------------------------------------------------

    /**
     * Load a conversation and make sure the user belongs to it.
     */
    private function conversationFor(int $userId, int $conversationId): ChatConversation
    {
        $conv = ChatConversation::find($conversationId);

        abort_if(! $conv, 404);
        abort_if(! $conv->hasParticipant($userId), 403);

        return $conv;
    }


    /**
     * users.id of the contacts that are always in this person's list, at the top:
     * the appointed Agent of an escort or massage centre, and the Operator of an Agent.
     */
    private function appointedAgentIds(User $user): array
    {


        // An Agent's Operator (same country) is always listed, like an advertiser's appointed Agent
        if ((int) $user->type === (int) config('chat.types.agent')) {
            $country = (int) DB::table('states')->where('id', (int) $user->state_id)->value('country_id');

            if (! $country) {
                return [];
            }

            return User::query()
                ->where('type', (string) config('chat.types.operator'))
                ->where('country_id', $country)
                ->where('enabled', 1)
                ->limit(5)
                ->pluck('id')
                ->map(fn($id) => (int) $id)
                ->all();
        }

        if (in_array((int) $user->type, array_merge([(int) config('chat.types.agent')], config('chat.admin_types', [])), true)) {
            return [];
        }

        return collect([(int) $user->assigned_agent_id])
            ->merge(DB::table('agent_escorts')->where('escort_id', $user->id)->pluck('agent_id'))
            ->map(fn($id) => (int) $id)
            ->filter()
            ->unique()
            ->values()
            ->all();
    }


    /**
     * The appointed Agent always has a chat in the list, so nobody has to search for them.
     * The chat cannot be deleted or archived, and its history is always shown.
     */
    private function ensureAgentChats(User $me): void
    {
        foreach ($this->appointedAgentIds($me) as $agentId) {
            $agent = User::query()->find($agentId, ['id', 'type', 'assigned_agent_id', 'state_id', 'country_id']);

            if (! $agent || ! $this->eligibility->canStart($me, $agent)['ok']) {
                continue;
            }

            $conv = ChatConversation::between($me->id, $agentId)
                ?? ChatConversation::forceCreate([
                    'user_one_id' => min($me->id, $agentId),
                    'user_two_id' => max($me->id, $agentId),
                ]);

            foreach ([$me->id, $agentId] as $userId) {
                $exists = DB::table('chat_participants')
                    ->where('conversation_id', $conv->id)
                    ->where('user_id', $userId)
                    ->exists();

                if (! $exists) {
                    DB::table('chat_participants')->insert([
                        'conversation_id' => $conv->id,
                        'user_id'         => $userId,
                    ]);
                }
            }

            // Only touch the row when something hides the chat
            DB::table('chat_participants')
                ->where('conversation_id', $conv->id)
                ->where('user_id', $me->id)
                ->where(function ($q) {
                    $q->where('is_listed', 0)->orWhere('is_archived', 1)->orWhereNotNull('deleted_at');
                })
                ->update(['is_listed' => 1, 'is_archived' => 0, 'deleted_at' => null]);
        }
    }


    /**
     * Limit a participants+conversations query to chats that are shown in the list:
     * added by this person, or having messages and not deleted by this person
     * (or deleted, but a newer message arrived).
     */
    private function whereVisible($query): void
    {
        $query->where(function ($q) {
            $q->where('p.is_listed', 1)
                ->orWhere(function ($withMessages) {
                    $withMessages->whereNull('p.deleted_at')->whereNotNull('c.last_message_at');
                })
                ->orWhere(function ($afterDelete) {
                    $afterDelete->whereNotNull('p.deleted_at')->whereColumn('c.last_message_at', '>', 'p.deleted_at');
                });
        });
    }

    /**
     * User ids of everyone I currently have a chat with in my active list.
     */
    private function visibleChatUserIds(int $userId): array
    {
        $query = DB::table('chat_participants as p')
            ->join('chat_conversations as c', 'c.id', '=', 'p.conversation_id')
            ->where('p.user_id', $userId)
            ->where('p.is_archived', 0);

        $this->whereVisible($query);

        return $query->get(['c.user_one_id', 'c.user_two_id'])
            ->map(fn($r) => (int) $r->user_one_id === $userId ? (int) $r->user_two_id : (int) $r->user_one_id)
            ->unique()
            ->values()
            ->all();
    }

    private function isBlockedEitherWay(int $a, int $b): bool
    {
        return DB::table('chat_blocks')
            ->where(function ($q) use ($a, $b) {
                $q->where('blocker_id', $a)->where('blocked_id', $b);
            })
            ->orWhere(function ($q) use ($a, $b) {
                $q->where('blocker_id', $b)->where('blocked_id', $a);
            })
            ->exists();
    }

    /**
     * Unread message count per conversation for one user.
     */
    private function unreadCounts(int $userId, array $conversationIds)
    {
        if (empty($conversationIds)) {
            return collect();
        }

        return DB::table('chat_messages as m')
            ->join('chat_participants as p', function ($join) use ($userId) {
                $join->on('p.conversation_id', '=', 'm.conversation_id')
                    ->where('p.user_id', '=', $userId);
            })
            ->whereIn('m.conversation_id', $conversationIds)
            ->where('m.sender_id', '!=', $userId)
            ->whereNull('m.deleted_at')
            ->whereNotExists(function ($q) use ($userId) {
                $q->select(DB::raw(1))
                    ->from('chat_message_hides as h')
                    ->whereColumn('h.message_id', 'm.id')
                    ->where('h.user_id', $userId);
            })
            ->whereRaw('m.id > COALESCE(p.last_read_message_id, 0)')

            ->where(function ($q) {
                $q->whereNull('p.deleted_at')
                    ->orWhereColumn('m.created_at', '>', 'p.deleted_at');
            })
            ->where(function ($q) {
                $q->whereNull('p.cleared_at')
                    ->orWhereColumn('m.created_at', '>', 'p.cleared_at');
            })


            ->groupBy('m.conversation_id')
            ->selectRaw('m.conversation_id, COUNT(*) as unread')
            ->pluck('unread', 'conversation_id');
    }

    private function preview($message): string
    {
        if ($message->deleted_at) {
            return 'This message was deleted';
        }

        return match ($message->type) {
            'image' => 'Photo',
            'video' => 'Video',
            'audio' => 'Voice message',
            'document' => 'Document',
            default => (string) $message->body,
        };
    }

    /**
     * Work out whether an uploaded file is an image, a video or a document we accept.
     * Returns ['kind' => 'image|video|document', 'mime' => string, 'ext' => string, 'name' => string] or null.
     */
    private function detectAttachment(UploadedFile $file): ?array
    {
        $mime  = strtolower((string) $file->getMimeType());
        $ext   = preg_replace('/[^a-z0-9]/', '', strtolower((string) $file->getClientOriginalExtension()));
        $known = self::ATTACHMENT_EXTENSIONS[$ext] ?? null;
        $name  = mb_substr(preg_replace('/[\x00-\x1F\x7F\/\\\\]/', '', basename((string) $file->getClientOriginalName())), 0, 150);

        // SVG files and anything that can run as a page or a program are never accepted
        $blocked = [
            'image/svg+xml',
            'text/html',
            'application/xhtml+xml',
            'application/javascript',
            'text/javascript',
            'application/x-httpd-php',
            'text/x-php',
            'application/x-dosexec',
            'application/x-executable',
        ];

        if ($ext === 'svg' || in_array($mime, $blocked, true)) {
            return null;
        }

        // Documents are accepted by their extension (servers report office files in many ways)
        // Documents and audio (voice messages) are accepted by their extension
        if ($known && in_array($known[0], ['document', 'audio'], true)) {
            return ['kind' => $known[0], 'mime' => $known[1], 'ext' => $ext, 'name' => $name];
        }

        // Audio the server recognised without a known extension
        if (str_starts_with($mime, 'audio/')) {
            return ['kind' => 'audio', 'mime' => $mime, 'ext' => $file->guessExtension() ?: 'weba', 'name' => $name];
        }

        // The server recognised it as an image or a video
        if (str_starts_with($mime, 'image/') || str_starts_with($mime, 'video/')) {
            return [
                'kind' => str_starts_with($mime, 'image/') ? 'image' : 'video',
                'mime' => $mime,
                'ext'  => $known ? $ext : ($file->guessExtension() ?: ($ext ?: 'bin')),
                'name' => $name,
            ];
        }

        // Some formats (HEIC, MKV, 3GP...) are reported as a generic binary on some servers.
        // Trust the extension only in that case.
        $generic = ['', 'application/octet-stream', 'binary/octet-stream'];

        if ($known && in_array($mime, $generic, true)) {
            return ['kind' => $known[0], 'mime' => $known[1], 'ext' => $ext, 'name' => $name];
        }

        return null;
    }

    private function payload(ChatMessage $m): array
    {
        $deleted = $m->trashed();

        return [
            'id'              => $m->id,
            'conversation_id' => $m->conversation_id,
            'sender_id'       => $m->sender_id,
            'call' => $m->meta ? json_decode($m->meta, true) : null,
            'body'            => $deleted ? null : $m->body,
            'type'            => $m->type,
            'deleted'         => $deleted,
            'edited'          => ! $deleted && $m->edited_at !== null,
            'reply'           => $m->replyTo ? [
                'id'        => $m->replyTo->id,
                'sender_id' => (int) $m->replyTo->sender_id,
                'preview'   => $m->replyTo->trashed() ? '' : Str::limit($this->preview($m->replyTo), 120),
                'deleted'   => $m->replyTo->trashed(),
            ] : null,
            'reactions'       => $deleted ? [] : $m->reactions->map(fn($r) => [
                'user_id' => (int) $r->user_id,
                'emoji'   => $r->emoji,
            ])->values()->all(),
            'read_at'         => $m->read_at?->toIso8601String(),
            'created_at'      => $m->created_at->toIso8601String(),
            'attachments'     => $deleted ? [] : $m->attachments->map(fn($a) => [
                'id'   => $a->id,
                'kind' => $a->kind,
                'mime' => $a->mime,
                'size' => $a->size,
                'name' => $a->name,
                // The escorts disk root is public/escorts, so files open at /escorts/{path}
                'url'  => route('chat.attachment', ['attachment' => $a->id], false),
            ])->values()->all(),
        ];
    }


    /**
     * Start an audio or video call: check the two users may talk,
     * then ring the other person. The call itself runs browser to browser.
     */
    public function call(Request $request, int $conversation): JsonResponse
    {
        $me   = $request->user();
        $conv = $this->conversationFor($me->id, $conversation);

        $data = $request->validate([
            'kind' => 'required|in:audio,video',
            'sdp'  => 'required|string|max:20000',
        ]);

        // Same way the other user is found in send()
        $otherId = (int) ($conv->user_one_id == $me->id ? $conv->user_two_id : $conv->user_one_id);
        abort_unless(
            $this->callingEnabled($me->id) && $this->callingEnabled($otherId),
            403,
            'Calling must be enabled by both users.'
        );

        // TODO: also run the same eligibility / block checks that send() runs before it broadcasts
        $blocked = DB::table('chat_blocks')
            ->where(fn($q) => $q->where('blocker_id', $me->id)->where('blocked_id', $otherId))
            ->orWhere(fn($q) => $q->where('blocker_id', $otherId)->where('blocked_id', $me->id))
            ->exists();

        abort_if($blocked, 403, 'You cannot call this user.');

        $callId = (string) Str::uuid();
        Cache::put('chatcall:' . $callId, [
            'caller_id'       => (int) $me->id,
            'callee_id'       => $otherId,
            'conversation_id' => (int) $conv->id,
            'kind'            => $data['kind'],
        ], now()->addHours(6));

        broadcast(new CallOffer([
            'call_id'         => $callId,
            'caller_id'       => (int) $me->id,
            'callee_id'       => $otherId,
            'conversation_id' => (int) $conv->id,
            'kind'            => $data['kind'],
            'sdp'             => $data['sdp'],
            'from'            => [
                'id'     => (int) $me->id,
                'name'   => ChatState::displayName($me),
                'avatar' => $me->avatar_img,
                'color'  => ChatState::color($me->state_id),
            ],
        ], $otherId));

        $offerPayload = [
            'call_id'         => $callId,
            'caller_id'       => (int) $me->id,
            'callee_id'       => $otherId,
            'conversation_id' => (int) $conv->id,
            'kind'            => $data['kind'],
            'sdp'             => $data['sdp'],
            'from'            => [
                'id'     => (int) $me->id,
                'name'   => ChatState::displayName($me),
                'avatar' => $me->avatar_img,
                'color'  => ChatState::color($me->state_id),
            ],
        ];

        ChatSocket::emit([$otherId], 'CallOffer', $offerPayload);

        return response()->json(['call_id' => $callId]);
    }


    

    public function callLog(Request $request, int $conversation): JsonResponse
    {
        $me   = $request->user();
        $conv = $this->conversationFor($me->id, $conversation);

        $data = $request->validate([
            'call_id' => 'required|string|max:64',
            'outcome' => 'required|in:ended,declined,busy,cancelled,no_answer,missed,error',
            'seconds' => 'nullable|integer|min:0|max:86400',
        ]);

        $info = Cache::get('chatcall:' . $data['call_id']);

        abort_unless(
            $info
            && (int) $info['conversation_id'] === (int) $conv->id
            && in_array((int) $me->id, [(int) $info['caller_id'], (int) $info['callee_id']], true),
            404
        );

        if (! Cache::add('chatcalllog:' . $data['call_id'], 1, now()->addHours(6))) {
            return response()->json(['logged' => false]);
        }

        $kind    = $info['kind'] === 'video' ? 'video' : 'audio';
        $seconds = (int) ($data['seconds'] ?? 0);

        $status = $seconds > 0 ? 'answered' : match ($data['outcome']) {
            'declined' => 'declined',
            'busy'     => 'busy',
            'error'    => 'failed',
            default    => 'missed', // cancelled, no answer, ended before it connected
        };

        $body = match ($status) {
            'answered' => ucfirst($kind) . ' call · ' . sprintf('%02d:%02d', intdiv($seconds, 60), $seconds % 60),
            'missed'   => 'Missed ' . $kind . ' call',
            'declined' => ucfirst($kind) . ' call declined',
            'busy'     => ucfirst($kind) . ' call · user busy',
            default    => ucfirst($kind) . ' call failed',
        };

        $message = new ChatMessage();
        $message->forceFill([
            'conversation_id' => $conv->id,
            'sender_id'       => $info['caller_id'],
            'body'            => $body,
            'meta'            => json_encode(['kind' => $kind, 'status' => $status, 'seconds' => $seconds]),
        ])->save();

        // Keep the chat list order and preview right (only the columns that exist)
        foreach (['last_message_id' => $message->id, 'last_message_at' => now()] as $column => $value) {
            if (Schema::hasColumn('chat_conversations', $column)) {
                $conv->{$column} = $value;
            }
        }

        $conv->save();

        $payload = $this->payload($message->load('attachments'));

        broadcast(new CallLogged($payload, [(int) $info['caller_id'], (int) $info['callee_id']]));
        $payload = $this->payload($message->load('attachments'));

        ChatSocket::emit([(int) $info['caller_id'], (int) $info['callee_id']], 'CallLogged', $payload);

        return response()->json(['logged' => true]);
    }

    private function callingEnabled(int $userId): bool
    {
        return (bool) DB::table('chat_user_settings')->where('user_id', $userId)->value('calling_enabled');
    }

    /** My setting, and which of the people I chat with have calling enabled */
    public function calling(Request $request): JsonResponse
    {
        $me = $request->user();

        $peerIds = DB::table('chat_conversations')
            ->where('user_one_id', $me->id)->orWhere('user_two_id', $me->id)
            ->get(['user_one_id', 'user_two_id'])
            ->map(fn($c) => (int) ($c->user_one_id == $me->id ? $c->user_two_id : $c->user_one_id))
            ->unique()->values()->all();

        $enabled = DB::table('chat_user_settings')
            ->whereIn('user_id', $peerIds)->where('calling_enabled', 1)
            ->pluck('user_id')->map(fn($id) => (int) $id)->all();

        return response()->json([
            'mine'  => $this->callingEnabled($me->id),
            'peers' => $enabled,
        ]);
    }

    /** Turn calling on or off for me */
    public function setCalling(Request $request): JsonResponse
    {
        $me      = $request->user();
        $enabled = $request->boolean('enabled');

        DB::table('chat_user_settings')->updateOrInsert(
            ['user_id' => $me->id],
            ['calling_enabled' => $enabled, 'updated_at' => now()]
        );

        // Tell the people I chat with, so their call icons update at once
        $partners = DB::table('chat_conversations')
            ->where('user_one_id', $me->id)->orWhere('user_two_id', $me->id)
            ->get(['user_one_id', 'user_two_id'])
            ->map(fn($c) => (int) ($c->user_one_id == $me->id ? $c->user_two_id : $c->user_one_id))
            ->unique()->values()->all();

        if ($partners) {
            broadcast(new CallingChanged((int) $me->id, $enabled, $partners));
        }

        return response()->json(['enabled' => $enabled]);
    }
}
