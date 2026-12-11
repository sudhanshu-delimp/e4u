@extends('layouts.admin')

@section('style')
<style>
    @media print {
        body * { visibility: hidden; }
        #printableSummary, #printableSummary * { visibility: visible; }
        #printableSummary { position: absolute; left: 0; top: 0; width: 100%; }
        .no-print { display: none !important; }
    }
</style>
@stop

@section('content')
<div class="container-fluid pl-3 pl-lg-4 pr-3 pr-lg-4">
    <div class="row">
        <div class="custom-heading-wrapper col-md-12">
            <h1 class="h1">Notebox Listings</h1>
            <span class="helpNoteLink" data-toggle="collapse" data-target="#notes" style="font-size:16px">
                <b>Help?</b>
            </span>
        </div>
        <div class="col-md-12">
            <div class="card collapse" id="notes">
                <div class="card-body">
                    <h3 class="NotesHeader"><b>Notes:</b></h3>
                    <ol>
                        <li>Notebox Reports is a consolidation of reports made by Viewers (<b>Report</b>) on
                            Advertisers. <u>No action is required by E4U</u>.
                        </li>
                        <li>At the discretion of the Managing Director, to action a Report which is being
                            considered for removal, the Viewer’s consent must be obtained. Where a Report
                            needs to be removed, or to the lesser extent amended, the Report can be amended
                            and the amendment forwarded to the Viewer for approval (Support Ticket). <u>The
                            Member can not be contacted by phone</u>.
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-sm-12 d-flex justify-content-end" style="gap: 50px;">
            <div class="total_listing">
                <div><span>Total Noteboxes: </span></div>
                <div><span>{{ $totalNoteboxes ?? 0 }}</span></div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="table-responsive common-card">
                <table class="table w-100" id="noteboxReportTable" width="100%">
                    <thead class="table-bg">
                        <tr>
                            <th>Ref</th>
                            <th>Viewer ID</th>
                            <th>Home State</th>
                            <th>Mobile</th>
                            <th>Advertiser ID</th>
                            <th>Home State</th>
                            <th>Created</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- View Summary Modal -->
<div class="modal fade upload-modal" id="viewMemberdetails" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content" id="printableSummary">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmationPopup">
                    <svg fill="#ff3c5f" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve" width="24px" height="24px">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <g>
                                <g>
                                    <rect x="61.566" y="88.707" width="265.623" height="30.417"></rect>
                                </g>
                            </g>
                            <g>
                                <g>
                                    <rect x="151.579" y="139.402" width="175.619" height="30.417"></rect>
                                </g>
                            </g>
                            <g>
                                <g>
                                    <rect x="61.566" y="139.402" width="59.593" height="30.417"></rect>
                                </g>
                            </g>
                            <g>
                                <g>
                                    <rect x="61.566" y="190.097" width="265.623" height="30.417"></rect>
                                </g>
                            </g>
                            <g>
                                <g>
                                    <path d="M501.715,106.196c-13.703-13.703-35.998-13.702-49.699,0l-63.27,63.27V0H0.008v512h388.738V268.862l112.968-112.968 C515.417,142.193,515.417,119.897,501.715,106.196z M30.426,481.583V30.417H358.33v169.466l-40.908,40.908H61.566v30.417h225.439 l-51.692,51.692v19.281H61.566v30.417h173.747h15.209h34.49l73.319-73.319v182.302H30.426z M388.748,225.847L388.748,225.847 L272.412,342.182h-6.683V335.5l123.017-123.017l45.657-45.657l6.683,6.683L388.748,225.847z M480.207,134.386L462.594,152 l-6.683-6.683l17.614-17.614c1.84-1.84,4.839-1.842,6.683,0C482.049,129.547,482.049,132.544,480.207,134.386z"></path>
                                </g>
                            </g>
                            <g>
                                <g>
                                    <rect x="61.566" y="291.488" width="151.863" height="30.417"></rect>
                                </g>
                            </g>
                        </g>
                    </svg>    
                    View Summary
                </h5>
                <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('assets/app/img/newcross.png') }}" class="img-fluid img_resize_in_smscreen">
                    </span>
                </button>
            </div>
            <div class="modal-body pb-0">
                <div class="row">
                    <div class="col-sm-12">
                        <table class="table table-bordered mb-3">
                            <tbody id="summaryTableBody">
                                
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-end mb-3 no-print">
                            <button type="button" class="btn-success-modal ml-2" id="printSummaryBtn">Print</button>
                            <button type="button" class="btn-cancel-modal ml-2" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>

$(document).ready(function () {
    var table = $("#noteboxReportTable").DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.notebox') }}",
        language: {
            search: "Search: _INPUT_",
            searchPlaceholder: "Search by Viewer ID"
        },
        info: true,
        paging: true,
        lengthChange: true,
        searching: true,
        bStateSave: false,
        // Default sorting by Created column (descending)
        order: [[6, 'desc']],
        pageLength: {{ $datatable_entries ?? 10 }},
        lengthMenu: "{{ config('app.paginate_range', '10,25,50,100') }}".split(',').map(Number),
        columns: [
            { data: 'ref', name: 'ref', searchable: false, orderable: false },
            { data: 'viewer_id', name: 'viewer_id', searchable: true, orderable: true },
            { data: 'home_state', name: 'home_state', searchable: false, orderable: true },
            { data: 'mobile', name: 'mobile', searchable: false, orderable: false },
            { data: 'adv_id', name: 'member_id', searchable: false, orderable: true },
            { data: 'adv_home_state', name: 'state', searchable: false, orderable: true },
            { data: 'created', name: 'created', searchable: false, orderable: false },
            { data: 'status', name: 'status', searchable: false, orderable: false },
            { data: 'action', name: 'action', searchable: false, orderable: false, className: 'text-center' }
        ]
    });

    // Helper function to send status update request via AJAX
    function updateNoteboxStatus(id, status) {
        $.ajax({
            url: "{{ route('admin.notebox.updateStatus') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: id,
                status: status
            },
            success: function (res) {
                if (res.success) {
                    table.ajax.reload(null, false);
                    showAlert('success', '', res.message,'Ok');
                } else {
                    showAlert('Error', '', res.message || 'Unable to update status.','Ok');
                }
            },
            error: function (xhr) {
                var errorMessage = xhr.responseJSON && xhr.responseJSON.message
                    ? xhr.responseJSON.message
                    : 'Something went wrong while updating status.';
                showAlert('Error', '', errorMessage,'Ok');
            }
        });
    }

// Handle status change (Active / Withdrawn / Pending) using isConfirm()
    $(document).on('click', '.change-status-btn', async function () {
        var id = $(this).data('id');
        var status = $(this).data('status');

        if (status === 'Withdrawn') {
            const confirmed = await isConfirm({
                text: 'You want to mark this Notebox as Withdrawn? This will remove the listing from VC and notify the Viewer.',
                action: 'withdraw'
            });

            if (confirmed === true) {
                updateNoteboxStatus(id, status);
            }
        } else {
            updateNoteboxStatus(id, status);
        }
    });

    // Load full Notebox summary inside the View modal
    $(document).on('click', '.view-summary-btn', function () {
        var id = $(this).data('id');
        var url = "{{ route('admin.notebox.show', ':id') }}".replace(':id', id);

        $('#summaryTableBody').html('<tr><td colspan="2" class="text-center">Loading...</td></tr>');
        $('#viewMemberdetails').modal('show');

        $.get(url, function (res) {
            if (res.success) {
                var d = res.data;
                var imgUrl = d.profile_pic
                    ? d.profile_pic
                    : "{{ asset('assets/dashboard/img/no-imag-placeholder_new.png') }}";
               
                var html = `
                    <tr><td colspan="2"><img src="${imgUrl}" style="width: 100px; height: 100px; object-fit: cover; border-radius: 100%; border: 1px solid #ccc;"></td></tr>
                   <tr><th><b>Name</b></th><td>${d.viewer_name}</td></tr>
                    <tr><th><b>Viewer ID</b></th><td>${d.viewer_id}</td></tr>
                    <tr><th><b>Home State</b></th><td>${d.viewer_home_state}</td></tr>
                    <tr><th><b>Mobile</b></th><td>${d.viewer_mobile}</td></tr>
                    <tr><th><b>Advertiser ID</b></th><td>${d.advertiser_id}</td></tr>
                    <tr><th><b>Home State</b></th><td>${d.adv_home_state}</td></tr>
                    <tr><th><b>Status</b></th><td>${d.status}</td></tr>
                    <tr><th><b>Created</b></th><td>${d.created_at}</td></tr>
                `;
                $('#summaryTableBody').html(html);
            } else {
                $('#viewMemberdetails').modal('hide');
                showAlert('Error', '', 'Unable to load Notebox summary.','Ok');
            }
        }).fail(function () {
            $('#viewMemberdetails').modal('hide');
            showAlert('Error', '', 'Failed to fetch Notebox summary.','Ok');
        });
    });

    // Trigger browser print for the summary modal
    $('#printSummaryBtn').on('click', function () {
        window.print();
    });
});
</script>
@endpush