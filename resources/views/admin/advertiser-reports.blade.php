@extends('layouts.admin')
@section('style')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/select2/select2.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/toast-plugin/jquery.toast.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/app/vendor/file-upload/css/pintura.min.css') }}">
<style type="text/css">
    .parsley-errors-list {
        list-style: none;
        color: rgb(248, 0, 0)
    }

    #cke_1_contents {
        height: 150px !important;
    }

    .paging_simple_numbers {
        margin-top: 18px;
    }

    .table-report-info tr td {
        border: 0;
    }

    .table-report-info th {
        border-top: 0px solid #dee2e6 !important;
    }

    .popu_heading_style {
        font-family: Poppins;
        font-style: normal;
        font-weight: 500;
        font-size: 20px;
        line-height: 29px;
        color: #0C223D;
    }
</style>
@endsection
@section('content')
<div class="container-fluid pl-3 pl-lg-4 pr-3 pr-lg-4" id="common-container">
    <!--middle content-->
    <div class="row">
        <div class="custom-heading-wrapper col-md-12">
            <h1 class="h1"> Advertiser Reports </h1>
            <span class="helpNoteLink" data-toggle="collapse" data-target="#notes"
                ><b>Help?</b> </span>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card collapse" id="notes">
                <div class="card-body">
                    <h3 class="NotesHeader"><b>Notes:</b> </h3>
                    <ol>
                        <li>Reports are a consolidation of reports on Advertisers <span style="font-weight:400;color: #555;">(</span><b>Report</b><span style="font-weight:400;color: #555;">)</span>.</li>
                        <li>When a Report has been made about an Advertiser, place the Advertiser status on
                            'Suspended' until the Report is resolved.</li>
                        <li>The Operations Team will assess the Report that has been made by the Viewer
                            regarding an Advertiser (usually an Escort) and produce the results to management
                            for a decision.</li>
                        <li>Where the decision is to:</li>
                        <ol class="level-2">
                            <li>
                                Cancel the Advertiser's Membership, place the status on 'Cancelled',
                            </li>
                            <li>
                                Re-instate the Advertiser's membership, place the status on 'Registered',
                            </li>
                        </ol>
                        <p>then the Console will generate emails to the Member notifying accordingly the
                            outcome.</p>
                    </ol>

                </div>
            </div>
        </div>
        <div class="col-md-12 mb-4">
            <div class="common-card">
                <div class="stats-card-grid">
                    <div class="stats-card">
                        <div class="stats-details">
                            <div class="stats-icon">
                                <svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M3 9H21M7 3V5M17 3V5M6 12H8M11 12H13M16 12H18M6 15H8M11 15H13M16 15H18M6 18H8M11 18H13M16 18H18M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z" stroke="#ff3c5f" stroke-width="2" stroke-linecap="round"></path> </g></svg>
                            </div>
                            <div class="stat-text">
                                <div class="stats-label ">Today</div>
                                <div class="stats-value today-rep-cnt">{{$reports['today']}}</div>
                            </div>
                        </div>
                    </div>

                    <div class="stats-card">
                        <div class="stats-details">
                            <div class="stats-icon">
                                <svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M3 9H21M7 3V5M17 3V5M6 12H8M11 12H13M16 12H18M6 15H8M11 15H13M16 15H18M6 18H8M11 18H13M16 18H18M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z" stroke="#ff3c5f" stroke-width="2" stroke-linecap="round"></path> </g></svg>
                            </div>
                            <div class="stat-text">
                                <div class="stats-label ">This Month</div>
                                <div class="stats-value month-rep-cnt">{{$reports['month']}}</div>
                            </div>
                        </div>
                    </div>

                    <div class="stats-card">
                        <div class="stats-details">
                            <div class="stats-icon">
                                <svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M3 9H21M7 3V5M17 3V5M6 12H8M11 12H13M16 12H18M6 15H8M11 15H13M16 15H18M6 18H8M11 18H13M16 18H18M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z" stroke="#ff3c5f" stroke-width="2" stroke-linecap="round"></path> </g></svg>
                            </div>
                            <div class="stat-text">
                                <div class="stats-label ">This Year</div>
                                <div class="stats-value year-rep-cnt">{{$reports['year']}}</div>
                            </div>
                        </div>
                    </div>

                    <div class="stats-card">
                        <div class="stats-details">
                            <div class="stats-icon">
                                <svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M3 9H21M7 3V5M17 3V5M6 12H8M11 12H13M16 12H18M6 15H8M11 15H13M16 15H18M6 18H8M11 18H13M16 18H18M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z" stroke="#ff3c5f" stroke-width="2" stroke-linecap="round"></path> </g></svg>
                            </div>
                            <div class="stat-text">
                                <div class="stats-label ">All Time</div>
                                <div class="stats-value all-time-rep-cnt">{{$reports['all_time']}}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-12 ">
            <div class="table-responsive custom-badge common-card">
                <table class="table w-100" id="AdvertiserReportTable" style="width: 100%">
                    <thead class="table-bg">
                        <tr>
                            <th scope="col">
                                Profile ID

                            </th>
                            {{-- <th scope="col">
                            Date

                            </th> --}}
                            <th scope="col">
                                Member ID
                            </th>
                            <th scope="col">
                                Report Type
                            </th>
                            <th scope="col">
                                Viewer ID
                            </th>
                            <th scope="col">
                                Stage Name
                            </th>
                            <th scope="col">
                                Date Created

                            </th>
                            {{-- <th scope="col">
                            Mobile
                            </th>
                            <th scope="col">Home State</th> --}}
                            <th scope="col">Status</th>
                            <th scope="col" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="table-content">

                    </tbody>

                    <tr>
                        <th colspan="11" class="border-0"></th>
                    </tr>
                    <tfoot class="bg-first t-foot">
                        <tr>
                            <th colspan="3" class="text-left border-0">Server time: <span class="serverTime">{{date('d-m-Y h:i a')}}</span></th>
                            <th colspan="3" class="text-center border-0">Refresh time:<span class="refreshSeconds"> 15</span></th>
                            <th colspan="2" class="text-right border-0">Up time: <span class="uptimeClass">{{ getAppUptime() }}</span></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>        
    </div>
    <div class="row">
        <div class="col-md-12" id="print-advertiser-report">
            <div class="my-account-card">
                <div class="card-head">
                    <h2 class="font-weight-bold">My Report Information </h2>
                    <button class="print-btns" type="button"><i class="fa fa-print"></i> Print Report</button>
                    <input type="hidden" id="printReportId" value="">
                </div>
                <table class="table  w-100 table-report-info">
                    <tr class="details-row">
                        <td colspan="7">
                            <div>
                                <table class="table border-0 table-report-info">
                                    <tbody>
                                        <tr>
                                            <th>Profile ID:</th>
                                            <td class="report_ref"></td>
                                            <th>Member ID:</th>
                                            <td class="report_member_id"></td>
                                            {{-- <th>Date:</th>
                                  <td class="report_date">14-05-2025</td> --}}
                                        </tr>
                                        <tr>
                                            <th>Report Type:</th>
                                            <td class="report_type"></td>
                                            <th>Advertiser ID:</th>
                                            <td class="report_advertiser_id"></td>

                                            {{-- <th>Viewer ID:</th>
                                  <td class="report_viewer_id">14-05-2025</td> --}}
                                            {{-- <td class="report_escort_id">14-05-2025</td> --}}

                                        </tr>
                                        <tr>
                                            <th>Stage Name:</th>
                                            <td class="report_stage_name"></td>
                                            <th>Date Created:</th>
                                            <td class="report_date"></td>
                                            {{-- <th>Mobile :</th>
                                  <td class="report_mobile">WA - Perth</td> --}}
                                            {{-- <th>Mobile:</th>
                                  <td class="report_viewer_mobile">Adrian Weinstein</td> --}}

                                        </tr>

                                        <tr>

                                            {{-- <th>Home State:</th>
                                  <td  class="report_home_state">WA</td> --}}
                                            <th>Viewer ID:</th>
                                            <td class="report_viewer_id"></td>
                                            <th>Status:</th>
                                            <td colspan="3" class="report_status">Current</td>
                                        </tr>
                                        <tr>
                                            <th>Comments:</th>
                                            <td colspan="3" class="report_comment">Great service, very polite.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </td>
                    </tr>
                </table>
                <div class="notes-section">
                    <div class="notes-label">Notes:</div>
                    <div class="lines"></div>
                    <div class="lines"></div>
                    <div class="lines"></div>
                    <div class="lines"></div>
                    <div class="lines"></div>

                    <div class="mt-5 table-responsive">
                        <table style="width:100%; border-collapse:collapse;">
                            <tr>
                                <td colspan="2" style="border:1px solid #000; padding:8px; font-weight:bold;">Management only:</td>
                                <td colspan="2" style="border:1px solid #000; padding:8px;">
                                    <label style="display:inline-flex; align-items:center; gap:6px; margin:0;">
                                        <input type="checkbox" style="margin:0;"> <span style="font-weight:600;">Cancel Membership</span>
                                    </label>
                                </td>
                                <td colspan="2" style="border:1px solid #000; padding:8px;">
                                    <label style="display:inline-flex; align-items:center; gap:6px; margin:0;">
                                        <input type="checkbox" style="margin:0;"> <span style="font-weight:600;">Re-instate Membership</span>
                                    </label>
                                </td>
                            </tr>

                            <tr>
                                <td colspan="1" style="border:1px solid #000; padding:25px 12px; font-weight:bold; width:110px;" colspan="1">Name:</td>
                                <td colspan="2" style="border:1px solid #000; padding:25px 12px;"></td>
                                <td colspan="1" style="border:1px solid #000; padding:25px 12px; font-weight:bold; width:120px">Signature:</td>
                                <td colspan="2" style="border:1px solid #000; padding:25px 12px;"></td>
                            </tr>
                        </table>



                    </div>

                </div>
            </div>

        </div>
    </div>
    
</div>

<div class="modal fade upload-modal" id="confirm-popup" tabindex="-1" role="dialog" aria-labelledby="confirmPopupLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content basic-modal">
            <div class="modal-header border-0">
                <input type="hidden" id="status_data_id">
                <input type="hidden" id="status_data_value">
                <h5 class="modal-title d-flex align-items-center" id="confirmPopupLabel">
                    <img src="{{ asset('assets/dashboard/img/question-mark.png') }}" alt="resolved" class="custompopicon">
                    <span>Confirmation</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('assets/app/img/newcross.png') }}" class="img-fluid img_resize_in_smscreen">
                    </span>
                </button>
            </div>

            <div class="modal-body teop-text text-center">
                <h5 class="custom_modal_text">
                    <span id="Lname">Are you sure you want to perform this action.</span>
                </h5>

            </div>

            <div class="modal-footer justify-content-center pt-0">
                <button type="button" class="btn-cancel-modal" data-dismiss="modal" aria-label="Close">Cancel</button>
                <button type="button" class="btn-success-modal saveStatus" data-dismiss="modal" aria-label="Close">Save</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade upload-modal" id="success_popup" tabindex="-1" role="dialog" aria-labelledby="confirmPopupLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content basic-modal">
            <div class="modal-header border-0">
                <h5 class="modal-title d-flex align-items-center" id="confirmPopupLabel">
                    <img src="{{ asset('assets/dashboard/img/unblock.png') }}" alt="resolved" class="custompopicon">
                    <span class="success-modal-title">Resolved</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('assets/app/img/newcross.png') }}" class="img-fluid img_resize_in_smscreen">
                    </span>
                </button>
            </div>

            <div class="modal-body pb-0 teop-text text-center">
                <h6 class="popu_heading_style mt-2">
                    <span class="Lname success-modal-text">We’re happy to inform you that your query has been <br> successfully resolved.</span>
                </h6>

            </div>

            <div class="modal-footer justify-content-center border-0 pb-4">
                <button type="button" class="btn-success-modal" data-dismiss="modal" aria-label="Close">OK</button>
            </div>
        </div>
    </div>
</div>


{{-- add notes  --}}
<div class="modal fade upload-modal" id="add-note-popup" tabindex="-1" role="dialog" aria-labelledby="confirmPopupLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content basic-modal">
            <div class="modal-header border-0">
                <h5 class="modal-title d-flex align-items-center" id="confirmPopupLabel">
                    <img src="{{ asset('assets/dashboard/img/add-task.png') }}" alt="resolved" class="custompopicon">
                    Add Note
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="{{ asset('assets/app/img/newcross.png') }}" class="img-fluid img_resize_in_smscreen">
                    </span>
                </button>
            </div>

            <div class="modal-body">
                <form>
                    <!-- Notes -->
                    <div class="form-group mb-3">
                        <label for="notes"><strong>Notes:</strong></label>
                        <textarea id="notes" name="notes" class="form-control" rows="3" placeholder="Enter notes here..."></textarea>
                    </div>


                    <!-- Name -->
                    <div class="form-group mb-3">
                        <label for="name"><strong>Name:</strong></label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Enter name">
                    </div>

                    <!-- Signature -->
                    <div class="form-group mb-3">
                        <label for="signature"><strong>Signature:</strong></label>
                        <input type="text" id="signature" name="signature" class="form-control" placeholder="Enter signature">
                    </div>
                    <!-- Management Only Section -->
                    <div class="form-group mb-3 d-flex align-items-center justify-content-start gap-10">
                        <label><strong>Management Only:</strong></label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" id="cancelMembership" name="management_action" value="cancel">
                            <label class="form-check-label" for="cancelMembership">Cancel Membership</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" id="reinstateMembership" name="management_action" value="reinstate">
                            <label class="form-check-label" for="reinstateMembership">Re-instate Membership</label>
                        </div>
                    </div>


                </form>
            </div>

            <div class="modal-footer justify-content-center border-0 pb-4">
                <button type="button" class="btn-cancel-modal px-4" data-dismiss="modal" aria-label="Close">Cancel</button>
                <button type="button" class="btn-success-modal px-4" data-dismiss="modal" aria-label="Close">Submit</button>
            </div>
        </div>
    </div>
</div>
{{-- end notes --}}

@endsection
@push('script')

<script type="text/javascript" charset="utf8" src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
        ajaxReload();
        let countdown = 15;
        setInterval(() => {
            countdown--;
            $(".refreshSeconds").text(' ' + countdown);

            if (countdown <= 0) {
                $('#AdvertiserReportTable').DataTable().ajax.reload(null, false);
                countdown = 15;

            }

        }, 1000);

        $('#customSearch').on('keyup', function() {
            $('#AdvertiserReportTable').DataTable().search(this.value).draw();
        });

        $(document).on('click', '.print-btns', function(e) {
            e.preventDefault();

            var printReportId = $("#printReportId").val();
            var printUrl = "{{route('admin.print.single-member-reports')}}?report_id=" + printReportId;
            location.href = printUrl;
        });

        $("#print-advertiser-report").slideUp();

        // $(document).on('click', '.view_member_report', function(e) {
        //     e.preventDefault();

        //     // Get the data-id value
        //     var reportId = $(this).data('id');
        //     $("#printReportId").val(reportId);
        //     console.log("Report ID:", reportId);
        //     let routeUrl = '{{route("admin.single-member-reports.ajax")}}';
        //     $("#print-advertiser-report")
        //         .stop(true, true) // stop any current animation
        //         .slideUp(0) // instantly hide
        //         .slideDown(800); // slide down again

        //     $('html, body').animate({
        //         scrollTop: $("#print-advertiser-report").offset().top
        //     }, 500); // 500ms for smooth scroll

        //     viewMemberReportAjax(reportId, routeUrl);

        // });
        $(document).on('click', '.view_member_report', function(e) {
    e.preventDefault();

    // Get the data-id value
    var reportId = $(this).data('id');
    $("#printReportId").val(reportId);
    console.log("Report ID:", reportId);
    let routeUrl = '{{ route("admin.single-member-reports.ajax") }}';

    viewMemberReportAjax(reportId, routeUrl);

    $("#print-advertiser-report")
        .stop(true, true)
        .hide()
        .slideDown(500, function() {
            var $container = $('#common-container');

            if ($container.length && $container[0].scrollHeight > $container[0].clientHeight && $container.css('overflow-y') !== 'visible') {
                var maxScroll = $container[0].scrollHeight - $container[0].clientHeight;
                var targetScroll = Math.max(0, maxScroll - 250);

                $container.stop(true).animate({
                    scrollTop: targetScroll
                }, 1200, 'swing');
            } else {
                var maxPageScroll = $(document).height() - $(window).height();
                var targetPageScroll = Math.max(0, maxPageScroll - 250);

                $('html, body').stop(true).animate({
                    scrollTop: targetPageScroll
                }, 1200, 'swing');
            }
        });
});

        $(document).on('click', '.update-member-status', function(e) {
            e.preventDefault();
            let reportId = $(this).data('id');
            let status = $(this).data('val');

            $('#status_data_id').val(reportId);
            $('#status_data_value').val(status);

            //$("#success-popup").modal('show');

            console.log(reportId, status);


        });

        $(document).on('click', '.saveStatus', function(e) {
            e.preventDefault();
            let reportId = $('#status_data_id').val();
            let status = $('#status_data_value').val();
            var reportData = {
                'reportId': reportId,
                'status': status,
            }

            var url = "{{route('admin.advertiser.report-status')}}";
            updateMemberReportStatus(reportData, url);
        });

        function updateMemberReportStatus(reportData, routeUrl) {
            const reportId = $(this).data('id');

            $.ajax({
                url: routeUrl, // replace with your actual route
                method: 'POST',
                data: {
                    'report_id': reportData.reportId,
                    'status': reportData.status,
                },
                success: function(response) {
                    if (response.error == false) {
                        if (response.member_status == 'resolved') {
                            $(".success-modal-title").text('Resolved');
                            $(".success-modal-text").text('We’re happy to inform you that your query has been successfully resolved.');

                        } else {
                            $(".success-modal-title").text('Current');
                            $(".success-modal-text").text('We’re happy to inform you that we are currently working on your report.');
                        }

                        $('#AdvertiserReportTable').DataTable().ajax.reload(null, false);
                        // $("#success_popup").modal('show');
                        var myModal = new bootstrap.Modal(document.getElementById('success_popup'));
                        myModal.show();
                        // alert('sdfd');
                    }
                },
                error: function(xhr) {
                    console.error('Failed to fetch data');
                    $('#view-listing .modal-body').html('<p class="text-danger">Error loading data...</p>');
                }
            });
        }

        function capitalizeFirstLetter(str) {
            return str.charAt(0).toUpperCase() + str.slice(1);
        }

        function viewMemberReportAjax(report_id, routeUrl) {
            const reportId = $(this).data('id');

            $.ajax({
                url: routeUrl, // replace with your actual route
                method: 'GET',
                data: {
                    'report_id': report_id
                },
                success: function(response) {
                    if (response.error == false) {

                        $(".report_ref").text('');
                        $(".report_date").text('');
                        $(".report_member_id").text('');
                        $(".report_escort_id").text('');
                        $(".report_viewer_id").text('');
                        $(".report_status").text('');
                        $(".report_home_state").text('');
                        $(".report_comment").text('');
                        $(".report_mobile").text('');
                        $(".report_viewer_mobile").text('');
                        $(".report_stage_name").text('');
                        $(".report_type").text('');
                        $(".report_advertiser_id").text('');


                        let status = (response.data.report_status == 'pending') ? 'Current' : response.data.report_status;


                        if (response.data.advertiser_type == 'escort') {
                            //$(".report_ref").text('#'+response.data.id +''+ response.data.advertiser_id);
                            $(".report_ref").text(response.data.escort.slug);
                            $(".report_date").text(response.data.formatted_created_at);
                            $(".report_member_id").text(response.data.escort.user.member_id);
                            $(".report_escort_id").text(response.data.advertiser_id);
                            $(".report_viewer_id").text(response.data.viewer_id);
                            $(".report_status").text(capitalizeFirstLetter(status));
                            $(".report_home_state").text(response.data.escort.user.state_id);
                            $(".report_comment").text(response.data.report_desc ? capitalizeFirstLetter(response.data.report_desc) : "");
                            $(".report_mobile").text(response.data.escort.user.phone);
                            $(".report_viewer_mobile").text(response.data.viewer.phone);
                            $(".report_stage_name").text(response.data.escort.name);
                            $(".report_type").text(response.data.report_tag);
                            $(".report_advertiser_id").text(response.data.advertiser_id);
                        } else {
                            //$(".report_ref").text('#'+response.data.id +''+ response.data.advertiser_id);
                            $(".report_ref").text(response.data.massage.slug);
                            $(".report_date").text(response.data.formatted_created_at);
                            $(".report_member_id").text(response.data.massage.user.member_id);
                            $(".report_escort_id").text(response.data.advertiser_id);
                            $(".report_viewer_id").text(response.data.viewer_id);
                            $(".report_status").text(capitalizeFirstLetter(status));
                            $(".report_home_state").text(response.data.massage.user.state_id);
                            $(".report_comment").text(response.data.report_desc ? capitalizeFirstLetter(response.data.report_desc) : "");
                            $(".report_mobile").text(response.data.massage.user.phone);
                            $(".report_viewer_mobile").text(response.data.viewer.phone);
                            $(".report_stage_name").text(response.data.massage.name);
                            $(".report_type").text(response.data.report_tag);
                            $(".report_advertiser_id").text(response.data.advertiser_id);
                        }


                    }
                },
                error: function(xhr) {
                    console.error('Failed to fetch data');
                    $('#view-listing .modal-body').html('<p class="text-danger">Error loading data...</p>');
                }
            });
        }

        ajaxReload('AdvertiserReportTable', "{{ route('admin.advertiser-reports.ajax') }}", 'GET')

        function ajaxReload(tableId, ajaxUrl, method) {
            var table = $('#' + tableId).DataTable({
                language: {
                    search: "Search: _INPUT_",
                    searchPlaceholder: "Search by Member ID"
                },
                processing: true,
                serverSide: true,
                paging: true,
                info: true,
                searching: true,
                bStateSave: true,
                // ordering: false,
                ajax: {
                    url: ajaxUrl,
                    type: method,
                    dataSrc: function(json) {
                        console.log(json.reports.month)
                        $('.today-rep-cnt').html(json.reports.today)
                        $('.month-rep-cnt').html(json.reports.month)
                        $('.year-rep-cnt').html(json.reports.year)
                        $('.all-time-rep-cnt').html(json.reports.all_time)
                        $(".serverTime").text(json.server_time);
                        $(".uptimeClass").html(json.server_up_time)
                        return json.data;
                    }
                },
                drawCallback: function(settings) {},
                columns: [{
                        data: 'ref',
                        name: 'ref'
                    },
                    {
                        data: 'member_id',
                        name: 'member_id'
                    },
                    {
                        data: 'report_type',
                        name: 'report_type'
                    },
                    {
                        data: 'viewer_id',
                        name: 'viewer_id'
                    },
                    // { data: 'mobile', name: 'mobile' },
                    // { data: 'home_state', name: 'home_state' },
                    {
                        data: 'stage_name',
                        name: 'stage_name'
                    },
                    {
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        class: 'text-center'
                    }
                ]
            });
        }

    });
</script>
@endpush