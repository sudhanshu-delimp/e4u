<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notebox;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\NoteboxWithdrawnMail;
use App\Models\Notification;
use Override;
use Yajra\DataTables\Facades\DataTables;

class AdminNoteboxReportController extends Controller
{

    protected $notification;

    public function __construct()
    {
        $this->notification = new Notification();
    }
    public function index(Request $request)
    {
        if ($request->ajax()) {
            // In index() method:
            $query = Notebox::with(['viewer', 'advertiser'])->select('notebox.*');

            return DataTables::of($query)
                ->addColumn('ref', function ($row) {
                    return $row->ref_number ?? $row->id;
                })
                ->addColumn('viewer_id', function ($row) {
                    return $row->viewer->member_id ?? 'NA';
                })
                ->addColumn('home_state', function ($row) {
                    if ($row->viewer && !empty($row->viewer->home_state)) {
                        return $row->viewer->home_state;
                    }

                    $stateId = $row->viewer->state_id ?? null;

                    return $stateId
                        ? (data_get(config('escorts'), "profile.states.{$stateId}.stateAbbr") ?? 'NA')
                        : 'NA';
                })

                ->addColumn('adv_id', function ($row) {
                    return $row->member_id ?? ($row->advertiser->member_id ?? 'NA');
                })

                // Viewer Mobile (from users.phone)
                ->addColumn('mobile', function ($row) {
                    return $row->viewer->phone ?? 'NA';
                })

                ->addColumn('adv_home_state', function ($row) {
                    $stateId = $row->advertiser->state_id ?? $row->state;

                    return $stateId
                        ? (data_get(config('escorts'), "profile.states.{$stateId}.stateAbbr") ?? 'NA')
                        : 'NA';
                })

                ->addColumn('created', function ($row) {
                    return $row->created_at ? $row->created_at->format('d-m-Y') : 'NA';
                })
                ->editColumn('status', function ($row) {
                    $status = $row->status ?: 'Active';


                    return '<span class="custom_badge ' . getStatusBadgeClass($status) . '">' . e($status) . '</span>';
                })
                ->addColumn('action', function ($row) {
                    // Normalize current status (default is Active when null/empty)
                    $currentStatus = ucfirst(strtolower($row->status ?: 'Active'));

                    $items = [];

                    // Show Active option only if current status is not Active
                    if ($currentStatus !== 'Active') {
                        $items[] = '
            <a class="dropdown-item d-flex justify-content-start gap-10 align-items-center change-status-btn"
                href="javascript:void(0)" data-id="' . $row->id . '" data-status="Active">
                <i class="fa fa-check"></i> Active
            </a>';
                    }

                    // Show Withdrawn option only if current status is not Withdrawn
                    if ($currentStatus !== 'Withdrawn') {
                        $items[] = '
            <a class="dropdown-item d-flex justify-content-start gap-10 align-items-center change-status-btn"
                href="javascript:void(0)" data-id="' . $row->id . '" data-status="Withdrawn">
                <i class="fa fa-ban"></i> Withdrawn
            </a>';
                    }

                    // Show Pending option only if current status is not Pending
                    if ($currentStatus !== 'Pending') {
                        $items[] = '
                            <a class="dropdown-item d-flex justify-content-start gap-10 align-items-center change-status-btn"
                                href="javascript:void(0)" data-id="' . $row->id . '" data-status="Pending">
                                <i class="fa fa-clock"></i> Pending
                            </a>';
                                    }

                                    // Always show View option
                                    $items[] = '
                        <a class="dropdown-item d-flex justify-content-start gap-10 align-items-center view-summary-btn"
                            href="javascript:void(0)" data-id="' . $row->id . '">
                            <i class="fa fa-eye"></i> View
                        </a>';

                                    return '
                    <div class="dropdown no-arrow">
                        <a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                        </a>
                        <div class="dot-dropdown dropdown-menu dropdown-menu-right shadow animated--fade-in">
                            ' . implode('<div class="dropdown-divider"></div>', $items) . '
                        </div>
                    </div>';
                })
                // Filter rows by Viewer ID when searching
                ->filterColumn('viewer_id', function ($query, $keyword) {
                    $query->whereHas('viewer', function ($q) use ($keyword) {
                        $q->where('member_id', 'like', "%{$keyword}%");
                    });
                })
                ->orderColumn('created', function ($query, $order) {
                    $query->orderBy('notebox.created_at', $order);
                })
                ->orderColumn('ref', function ($query, $order) {
                    $query->orderBy('notebox.ref_number', $order);
                })
                ->orderColumn('status', function ($query, $order) {
                    $query->orderBy('notebox.status', $order);
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        $totalNoteboxes = Notebox::count();

        return view('admin.management.reports.notebox', compact('totalNoteboxes'));
    }

    public function show($id)
    {
        $notebox = Notebox::with(['viewer', 'advertiser'])->findOrFail($id);
        $viewerStateId = $notebox->viewer->state_id ?? null;
        $advStateId    = $notebox->advertiser->state_id ?? $notebox->state;

        return response()->json([
            'success' => true,
            'data' => [
                'ref_number'               => $notebox->ref_number ?? $notebox->id,
                'viewer_name'              => $notebox->viewer->name ?? 'NA',
                'viewer_id'                => $notebox->viewer->member_id ?? 'NA',
                'viewer_home_state' => $notebox->viewer->home_state
                    ?? ($viewerStateId ? (data_get(config('escorts'), "profile.states.{$viewerStateId}.stateAbbr") ?? 'NA') : 'NA'),
                'viewer_mobile'     => $notebox->viewer->phone ?? 'NA',
                'advertiser_id'            => $notebox->member_id ?? 'NA',
                // Inside response data array:
                'viewer_mobile'  => $notebox->viewer->phone ?? 'NA',
                'adv_home_state'    => $advStateId
                    ? (data_get(config('escorts'), "profile.states.{$advStateId}.stateAbbr") ?? 'NA')
                    : 'NA',
                'profile_pic' => $notebox->profile_pic,
                'status'                   => $notebox->status ?: 'Active',
                'created_at'               => $notebox->created_at ? $notebox->created_at->format('d-m-Y') : 'NA',
            ]
        ]);
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'id'     => 'required|exists:notebox,id',
            'status' => 'required|in:Active,Withdrawn,Pending',
        ]);

        $notebox = Notebox::with('viewer')->findOrFail($request->id);
        $oldStatus = $notebox->status;

        $notebox->status       = $request->status;
        $notebox->admin_action = $request->status;
        $notebox->admin_id     = Auth::id();
        $notebox->updated_by   = Auth::id();
        $notebox->save();



        // Inside updateStatus() when $request->status === 'Withdrawn'
        if ($request->status === 'Withdrawn' && $oldStatus !== 'Withdrawn') {
            $viewerMemberId = $notebox->viewer->member_id ?? 'Member';
            $escortMemberId = $notebox->member_id ?? '';
            $createDate     = $notebox->created_at ? $notebox->created_at->format('d-m-Y') : '';

            // 1. Alert Centre Notification (replace with your project's notification model)
            $notificationMsg = "Member ID {$escortMemberId} Notebox created on {$createDate} has been removed.";

            $this->notification->sendNotification([
                'title'                     => '<a href="' . route('user.list') . '" style="color:inherit;text-decoration:none;display:block;">' . $notificationMsg . '</a>',
                'to_user'                   => [$notebox->user_id],
                'notification_type'         => 'general',
                'notification_listing_type' => '2',
            ]);

            // 2. Send email to Viewer using the Notebox Withdrawn template
            if ($notebox->viewer && !empty($notebox->viewer->email)) {
                $body = [
                    'member_id'        => $viewerMemberId,
                    'escort_member_id' => $escortMemberId,
                    'create_date'      => $createDate,
                ];

                Mail::to($notebox->viewer->email)->queue(new NoteboxWithdrawnMail($body));
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Status updated to {$request->status} successfully."
        ]);
    }
}
