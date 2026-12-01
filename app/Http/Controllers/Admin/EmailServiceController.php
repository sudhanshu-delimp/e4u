<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailHostingRequest;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class EmailServiceController extends Controller
{
  /**
   * Admin email requests page
   */
  public function index()
  {
    return view('admin.Concierge.email-service-request');
  }

  /**
   * Fetch email requests for DataTable
   */

  public function list(Request $request)
  {
    if (!$request->ajax()) {
      abort(404);
    }

    $query = EmailHostingRequest::with('user')
      ->select([
        'id',
        'ref_number',
        'user_id',
        'first_name',
        'last_name',
        'created_at',
        'email',
        'order_id',
        'status',
        'payment_status',
      ]);

    return DataTables::of($query)

    
      // Member ID
      ->addColumn('member_id', function ($row) {
        return $row->usref_numberer_id;
      })
      ->addColumn('member_id', function ($row) {
        return $row->user? $row->user->member_id:'';
      })

      // Member name
      ->addColumn('member_name', function ($row) {
        return trim(($row->first_name ?? '') . ' ' . ($row->last_name ?? ''));
      })

      // Order date
      ->addColumn('order_date', function ($row) {
        return $row->created_at
          ? $row->created_at->format('d-m-Y')
          : '';
      })

      // Email
      ->addColumn('email', function ($row) {
        return $row->email ?? '';
      })

      // Order number
      ->addColumn('order_number', function ($row) {
        return $row->order_id ?? '';
      })

      // Status
      ->editColumn('status', function ($row) {
        switch ($row->status) {
          case 'completed':
            $status = '<span class="custom_badge badge_completed">Completed</span>';
            break;

          case 'active':
            $status = '<span class="custom_badge badge_active">Active</span>';
            break;

          case 'on_hold':
            $status = '<span class="custom_badge badge_onHold">On Hold</span>';
            break;

          case 'rejected':
            $status = '<span class="custom_badge badge_rejected">Rejected</span>';
            break;

          case 'cancelled':
            $status = '<span class="custom_badge badge_cancelled">Cancelled</span>';
            break;

          case 'pending':
          default:
            $status = '<span class="custom_badge badge_pending">Pending</span>';
            break;
        }

        return $status;
      })
      ->rawColumns(['status'])

      // Action dropdown
      ->addColumn('action', function ($row) {
        return '
                <div class="dropdown no-arrow">
                    <a class="dropdown-toggle"
                        href="javascript:void(0)"
                        role="button"
                        data-toggle="dropdown"
                        aria-haspopup="true"
                        aria-expanded="false">
                        <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                    </a>

                    <div class="dot-dropdown dropdown-menu dropdown-menu-right shadow animated--fade-in">

                        <a class="dropdown-item d-flex align-items-center gap-10 justify-content-start updateEmailRequestStatus"
                            href="javascript:void(0)"
                            data-id="' . $row->id . '"
                            data-status="pending">
                            <i class="fa fa-hourglass-half"></i> Pending
                        </a>

                        <div class="dropdown-divider"></div>

                        <a class="dropdown-item d-flex align-items-center gap-10 justify-content-start updateEmailRequestStatus"
                            href="javascript:void(0)"
                            data-id="' . $row->id . '"
                            data-status="on_hold">
                            <i class="fa fa-pause-circle"></i> On Hold
                        </a>

                        <div class="dropdown-divider"></div>

                        <a class="dropdown-item d-flex align-items-center gap-10 justify-content-start updateEmailRequestStatus"
                            href="javascript:void(0)"
                            data-id="' . $row->id . '"
                            data-status="active">
                            <i class="fa fa-circle"></i> Active
                        </a>

                        <div class="dropdown-divider"></div>

                        <a class="dropdown-item d-flex align-items-center gap-10 justify-content-start updateEmailRequestStatus"
                            href="javascript:void(0)"
                            data-id="' . $row->id . '"
                            data-status="rejected">
                            <i class="fa fa-fw fa-ban"></i> Rejected
                        </a>

                    </div>
                </div>
            ';
      })

      /*
        |--------------------------------------------------------------------------
        | Search Filters
        |--------------------------------------------------------------------------
        */

      // Member ID
      ->filterColumn('member_id', function ($query, $keyword) {
        $query->where('user_id', 'LIKE', "%{$keyword}%");
      })
  

      /*
        |--------------------------------------------------------------------------
        | Sorting
        |--------------------------------------------------------------------------
        */

      // Member ID
      ->orderColumn('member_id', function ($query, $order) {
        $query->orderBy('user_id', $order);
      })

      // Member Name
      ->orderColumn('member_name', function ($query, $order) {
        $query->orderBy('first_name', $order)
          ->orderBy('last_name', $order);
      })

      // Order Date
      ->orderColumn('order_date', function ($query, $order) {
        $query->orderBy('created_at', $order);
      })

      // Email
      ->orderColumn('email', function ($query, $order) {
        $query->orderBy('email', $order);
      })

      // Order Number
      ->orderColumn('order_number', function ($query, $order) {
        $query->orderBy('order_id', $order);
      })

      ->rawColumns(['action', 'status'])

      ->make(true);
  }

  /**
   * View full request details
   */
  public function show($id)
  {
    $request = EmailHostingRequest::findOrFail($id);

    return response()->json([
      'success' => true,
      'data'   => $request,
    ]);
  }

  /**
   * Update request status
   */
  public function updateStatus(Request $request)
  {
    $validated = $request->validate([
      'id' => 'required|exists:email_hosting_requests,id',
      'status' => 'required|in:pending,on_hold,active,rejected',
    ]);

    $emailRequest = EmailHostingRequest::findOrFail($validated['id']);

    $emailRequest->status = $validated['status'];
    $emailRequest->updated_by = auth()->id();
    $emailRequest->save();

    return response()->json([
      'success' => true,
      'message' => 'Email hosting request status updated successfully.',
    ]);
  }

  /**
   * Update admin comments
   */
}
