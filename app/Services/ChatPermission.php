<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class ChatPermission
{
    /**
     * Check one direction only: can $from message $to by type rules.
     */
    protected function allowed(int $fromType, int $toType): bool
    {
        $rules = config('chat.rules', []);

        return in_array($toType, $rules[$fromType] ?? [], true);
    }

    public function isManagingDirector(User $admin): bool
    {
        $position = DB::table('staff_details')->where('user_id', $admin->id)->value('position');

        // The level is stored as a number (1 = Managing Director) or as text
        return (int) $position === 1 || strcasecmp(trim((string) $position), 'Managing Director') === 0;
    }

    /**
     * Two-way check: both sides must permit the pair.
     */
    public function canChat(User $a, User $b): bool
    {
        if ($a->id === $b->id) {
            return false;
        }

        // E4U staff can chat with the allowed user types, and those users can answer them
       if ($this->isAdmin($a) || $this->isAdmin($b)) {
            $admin = $this->isAdmin($a) ? $a : $b;
            $other = $this->isAdmin($a) ? $b : $a;

            // Operators can only chat with the Managing Director, not with Directors or Staff
            if (in_array((int) $other->type, config('chat.operator_types', []), true)
                && ! $this->isManagingDirector($admin)) {
                return false;
            }

            return in_array((int) $other->type, config('chat.admin_targets', []), true);
        }

        return $this->allowed((int) $a->type, (int) $b->type)
            && $this->allowed((int) $b->type, (int) $a->type);
    }

    /**
     * Agent can't be blocked, everyone else in the chat can.
     */
    public function canBlock(User $blocker, User $target): bool
    {
        if (! $this->canChat($blocker, $target)) {
            return false;
        }

        return ! in_array((int) $target->type, config('chat.unblockable', []), true);
    }

    /**
     * Types a given user may see in the "New chat" member search.
     */
    public function allowedTargetTypes(User $user): array
    {
        if (in_array((int) $user->type, config('chat.operator_types', []), true)) {
            return array_merge(config('chat.rules.' . (int) $user->type, []), config('chat.admin_types', []));
        }
        if ($this->isAdmin($user)) {
            return config('chat.admin_targets', []);
        }

        return config('chat.rules.' . (int) $user->type, []);
    }


    public function isAdmin(User $user): bool
    {
        return in_array((int) $user->type, config('chat.admin_types', []), true);
    }

    /**
     * Escort -> Viewer new chat needs extra checks (settings + Legbox).
     * The actual check is filled in once the settings/Legbox tables are known.
     */
    public function needsViewerChecks(User $starter, User $target): bool
    {
        return in_array((int) $starter->type, config('chat.requires_viewer_checks', []), true)
            && (int) $target->type === config('chat.types.viewer');
    }
}
