<?php

namespace App\Http\Controllers\Admin\Management;

use App\Http\Controllers\Controller;
use App\Models\ViewerTemplate;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Barryvdh\DomPDF\Facade\Pdf;

class ViewerTemplateController extends Controller
{
  public function index()
  {
    return view('admin.management.notifications.viewers.index');
  }
  public function list(Request $request)
  {
    $query = ViewerTemplate::query()->orderBy('id', 'desc');

    return DataTables::of($query)

      // Search only by title
      ->filterColumn('title', function ($query, $searchValue) {
        $query->where('title', 'like', '%' . $searchValue . '%');
      })
      ->editColumn('status', function ($row) {
$status = $row->status === 'suspend' ? 'suspended' : $row->status;

return '<span class="custom_badge badge_'.$status.'">'.ucfirst($status).'</span>';      })
      ->addColumn('action', function ($row) {

        $actionHtml = '
            <div class="dropdown no-arrow">
                <a class="dropdown-toggle" href="#" role="button"
                    data-toggle="dropdown">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                </a>

                <div class="dot-dropdown dropdown-menu dropdown-menu-right shadow animated--fade-in">

                    <a class="dropdown-item edit-notification"
                        href="javascript:void(0)"
                        data-id="' . $row['id'] . '"
                         data-identifier="' . $row['identifier'] . '"
                          data-title="' . e($row['title']) . '"
                          data-text="' . e($row['text']) . '" >
                        <i class="fa fa-edit text-dark"></i> Edit
                    </a>

                    <div class="dropdown-divider"></div>';

        // Suspend / Activate
        if ($row['status'] === 'active') {

          $actionHtml .= '
                    <a class="dropdown-item update-notification-status"
                        href="javascript:void(0)"
                        data-id="' . $row['id'] . '"
                        data-value="suspend"
                        data-toggle="modal"
                        data-target="#confirm-popup">
                        <i class="fa fa-ban text-dark"></i> Suspend
                    </a>';
        } else {

          $actionHtml .= '
                    <a class="dropdown-item update-notification-status"
                        href="javascript:void(0)"
                        data-id="' . $row['id'] . '"
                        data-value="active"
                        data-toggle="modal"
                        data-target="#confirm-popup">
                        <i class="fa fa-check-circle text-dark"></i> Activate
                    </a>';
        }

        $actionHtml .= '
                    <div class="dropdown-divider"></div>

                    <a class="dropdown-item view-notification"
                        href="javascript:void(0)"
                        data-id="' . $row['id'] . '"  
                        data-identifier="' . $row['identifier'] . '"
                        data-title="' . e($row['title']) . '"
                        data-text="' . e($row['text']) . '"
                        data-make="' . $row['make'] . '"
                        data-status="' . $row['status'] . '">
                        <i class="fa fa-eye text-dark"></i> View
                    </a>

                </div>
            </div>';

        return $actionHtml;
      })

      ->rawColumns(['action','status'])->make(true);
  }

  public function store(Request $request)
  {
    $validated = $request->validate([
      'title' => 'required|string|max:255',
      'text'  => 'required|string',
    ]);
    // Generate next identifier
    $lastTemplate = ViewerTemplate::latest('id')->first();

    $nextNumber = $lastTemplate
      ? ((int) substr($lastTemplate->identifier, 4)) + 1
      : 1;

    $identifier = '400-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

    ViewerTemplate::create([
      'identifier' => $identifier,
      'title' => $validated['title'],
      'text' => $validated['text'],
    ]);

    return response()->json([
      'status' => true,
      'message' => 'Template saved successfully.',
      'data' => $validated
    ]);
  }
  public function update(Request $request, $id)
  {
    $validated = $request->validate([
      'title' => 'required|string|max:255',
      'text'  => 'required|string',
    ]);

    $template = ViewerTemplate::find($id);

    if (!$template) {
      return response()->json([
        'status' => false,
        'message' => 'Template not found.'
      ], 404);
    }

    $template->update([
      'title' => $validated['title'],
      'text' => $validated['text'],
    ]);

    return response()->json([
      'status' => true,
      'message' => 'Template updated successfully.',
      'data' => $template
    ]);
  }
  public function updateStatus(Request $request, $id)
  {
    $validated = $request->validate([
      'status' => 'required|in:active,suspend',
    ]);

    $template = ViewerTemplate::find($id);

    if (!$template) {
      return response()->json([
        'status' => false,
        'message' => 'Template not found.',
      ], 404);
    }

    $template->status = $validated['status'];
    $template->save();

    return response()->json([
      'status' => true,
      'message' => 'Template ' . ucfirst($validated['status']) . ' successfully.',
    ]);
  }

  public function printPdf($id)
  {
    $template = ViewerTemplate::findOrFail($id);

    $pdf = Pdf::loadView('admin.management.notifications.viewers.pdf', compact('template'));

    $fileName = 'viewer-template-' . $template->identifier . '.pdf';

    return $pdf->stream($fileName);
  }
}
