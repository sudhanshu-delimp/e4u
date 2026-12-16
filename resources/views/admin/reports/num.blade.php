@extends('layouts.admin')
@section('style')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/datatables/css/dataTables.bootstrap.min.css') }}">
<style type="text/css">
    .parsley-errors-list {
        list-style: none;
        color: rgb(248, 0, 0)
    }

    .details-row {
        background-color: #f9f9f9;
    }

    .details-row th {
        color: var(--primary-color);
        font-weight: bold;
    }
</style>
@endsection
@section('content')
<div class="container-fluid pl-3 pl-lg-4 pr-3 pr-lg-4">
    <!--middle content start here-->
    <!-- Page Heading -->
    <div class="row">
        <div class="custom-heading-wrapper col-md-12">
            <h1 class="h1">NUM Reports</h1>
            <span class="helpNoteLink" data-toggle="collapse" data-target="#notes"
                aria-expanded="true"><b>Help?</b></span>
        </div>
        <div class="col-md-12">
            <div class="card collapse" id="notes" style="">
                <div class="card-body">
                    <h3 class="NotesHeader"><b>Notes:</b></h3>
                    <ol>
                        <li>NUM Reports is a consolidation of reports made by Escorts (<b>Report</b>) on their
                            respective clients. Reports are to be actioned within 24 hours.</li>
                        <li>To action a Report, other than approval (publish) or rejected, the Escort’s consent
                            must be obtained. Where a Report, in the view of administration staff, needs to be
                            amended, the Report can be amended and the amendment forwarded to the Escort
                            for approval (Support Ticket). The Member can not be contacted by phone.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Heading -->
    <div class="row">
        <div class="col-md-12">        
            <div class="common-card">
                <div class="stats-card-grid">
                    <div class="stats-card">
                        <div class="stats-details">
                            <div class="stats-icon">
                                <svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M3 9H21M7 3V5M17 3V5M6 12H8M11 12H13M16 12H18M6 15H8M11 15H13M16 15H18M6 18H8M11 18H13M16 18H18M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z" stroke="#ff3c5f" stroke-width="2" stroke-linecap="round"></path> </g></svg>
                            </div>
                            <div class="stat-text">
                                <div class="stats-label ">Today</div>
                                <div class="stats-value today_report">2</div>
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
                                <div class="stats-value month_report">25</div>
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
                                <div class="stats-value year_report">125</div>
                            </div>
                        </div>
                    </div>

                    <div class="stats-card">
                        <div class="stats-details">
                            <div class="stat-icon">
                                <svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M3 9H21M7 3V5M17 3V5M6 12H8M11 12H13M16 12H18M6 15H8M11 15H13M16 15H18M6 18H8M11 18H13M16 18H18M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z" stroke="#ff3c5f" stroke-width="2" stroke-linecap="round"></path> </g></svg>
                            </div>
                            <div class="stat-text">
                                <div class="stats-label ">All Time</div>
                                <div class="stats-value all_time_report">1258</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="table-responsive common-card">
                <table id="myReportListTable" class="table w-100">
                    <thead class="bg-first">
                        <tr>
                            <th>REF ID</th>
                            <th>Member ID </th>
                            <th>Member </th>
                            <th>Incident Date</th>
                            <th>Incident Location</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>123</td>
                            <td>E40161</td>
                            <td>Julie</td>
                            <td>03-05-2025</td>
                            <td>Brisbane</td>
                            <td>Pending</td>
                            <td class="text-center">
                                <div class="dropdown no-arrow">
                                    <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-ellipsis fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>

                                    </a>
                                    <div class="dot-dropdown dropdown-menu dropdown-menu-right shadow animated--fade-in" aria-labelledby="dropdownMenuLink" style="">

                                        <a class="dropdown-item d-flex align-items-center gap-10 justify-content-start" href="#"> <i class="fa fa-pause-circle"></i> On Hold</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item d-flex align-items-center gap-10 justify-content-start" href="#" data-toggle="modal" data-target="#edit_req"> <i class="fa fa-check-circle"></i> Publish</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item d-flex align-items-center gap-10 justify-content-start" href="#" data-toggle="modal" data-target="#renew_req"> <i class="fa fa-times-circle "></i>Rejected </a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item d-flex align-items-center gap-10 justify-content-start" href="#" data-toggle="modal" data-target="#reject_popup"> <i class="fa fa-eye"></i> View Report </a>
                                    </div>
                                </div>
                            </td>

                        </tr>
                    </tbody>
                    <tr>
                        <th colspan="7" class="border-0"></th>
                    </tr>
                    <tfoot class="bg-first t-foot">
                        <tr>
                            <th colspan="3" class="text-left border-0">Server time: <span class="serverTime">{{date('d-m-Y h:i a')}}</span></th>
                            <th colspan="1" class="text-center border-0">Refresh time:<span class="refreshSeconds"> 15</span></th>
                            <th colspan="3" class="text-right border-0" style="text-align: right!important;">Up time: <span class="uptimeClass">{{ getAppUptime() }}</span></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <!--middle content end here-->

    {{-- confirm modal --}}
    <div class="modal fade upload-modal" id="confirm-popup" tabindex="-1" role="dialog" aria-labelledby="confirmPopupLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content basic-modal">
                <div class="modal-header border-0">
                    <input type="hidden" id="status_data_id">
                    <input type="hidden" id="status_data_value">
                    <h5 class="modal-title d-flex align-items-center" id="confirmPopupLabel">
                        <img src="{{ asset('assets/dashboard/img/question-mark.png') }}" alt="resolved" class="custompopicon">
                        <span>Confirmation <span class="ref_clas"></span></span>
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <img src="{{ asset('assets/app/img/newcross.png') }}" class="img-fluid img_resize_in_smscreen">
                        </span>
                    </button>
                </div>

                <div class="modal-body teop-text text-center">
                    <h5 class="custom_modal_text">
                        <span id="Lname">Are you sure you want to <span class="add_review_title"></span> this Report?</span>
                        <div class="mx-auto w-75 my-3 action_reason_div" style="display: none;">
                            <select name="action_reason" class="form-control " id="action_reason" style="color: #525a64;">
                                <option value="Report is not factual" selected>Report is not factual</option>
                                <option value="Report does not comply with Code of Conduct">Report does not comply with Code of Conduct</option>
                                <option value="Inappropriate language">Inappropriate language</option>
                                <option value="Report is slanderous">Report is slanderous</option>
                            </select>
                        </div>

                    </h5>

                </div>

                <div class="modal-footer justify-content-center pt-0">
                    <button type="button" class="btn-cancel-modal" data-dismiss="modal" aria-label="Close">Cancel</button>
                    <button type="button" class="btn-success-modal saveStatus" data-dismiss="modal" aria-label="Close">Save</button>
                </div>
            </div>
        </div>
    </div>


    {{-- published modal --}}
    <div class="modal fade upload-modal" id="confirm_publish_popup" tabindex="-1" role="dialog"
        aria-labelledby="confirmPopupLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content basic-modal">
                <div class="modal-header border-0">
                    <h5 class="modal-title d-flex align-items-center " id="confirmPopupLabel">
                        <img src="{{ asset('assets/dashboard/img/published.png') }}" id="custompopicon" alt="published"
                            class="custompopicon">
                        <span class="success-modal-title">Published</span>
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <img src="{{ asset('assets/app/img/newcross.png') }}"
                                class="img-fluid img_resize_in_smscreen">
                        </span>
                    </button>
                </div>

                <div class="modal-body text-center">
                    <h6 class="popu_heading_style mt-2">
                        <span id="" class="success-modal-text">We’re happy to inform you that your query
                            has been <br> successfully resolved.</span>
                    </h6>

                </div>

                <div class="modal-footer justify-content-center border-0 pb-4">
                    <button type="button" class="btn-success-modal px-4" data-dismiss="modal"
                        aria-label="Close">OK</button>
                </div>
            </div>
        </div>
    </div>


</div>
@endsection
@push('script')
<script type="text/javascript" charset="utf8" src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script>
    $(document).ready(function() {
        let countdown = 15;
        setInterval(() => {
            countdown--;
            $(".refreshSeconds").text(' ' + countdown);

            if (countdown <= 0) {
                $('#myReportListTable').DataTable().ajax.reload(null, false);
                countdown = 15;

            }

        }, 1000);

        $('#customSearch').on('keyup', function() {
            $('#myReportListTable').DataTable().search(this.value).draw();
        });

        // Initialize DataTable
        var table = $('#myReportListTable').DataTable({

            "language": {
                "zeroRecords": "No Record Found!",
                searchPlaceholder: "Search by Member or Ref ID"
            },
            paging: true,
            processing: false,
            serverSide: false,
            order: [
                [3, "desc"]
            ],
            pageLength: `{{$datatable_entries}}`,
            lengthMenu: `{{config('app.paginate_range')}}`.split(','),
            ordering: true,
            columnDefs: [{
                targets: 5,
                type: "status"
            }, ],
            ajax: {
                url: "{{ route('admin.num.ajax') }}",
                type: "GET",
                dataSrc: function(json) {
                    console.log("Received Data:", json); // Debug here
                    $(".today_report").text(json.today);
                    $(".month_report").text(json.this_month);
                    $(".year_report").text(json.this_year);
                    $(".all_time_report").text(json.all_time);
                    $('.serverTime').text(json.server_time);
                    $('.uptimeClass').html(json.server_up_time);
                    return json.data; // Return the data array for DataTables to render
                }
            },
            columns: [{
                    data: 'ref',
                    name: 'ref'
                },
                {
                    data: 'member_id',
                    name: 'member_id'
                },
                {
                    data: 'member_name',
                    name: 'member_name'
                },
                {
                    data: 'incident_date',
                    name: 'incident_date'
                },
                {
                    data: 'location',
                    name: 'location'
                },
                {
                    data: 'status',
                    name: 'status',
                    type: 'status'
                },
                {
                    data: 'actions',
                    name: 'actions',
                    orderable: false,
                    searchable: false,
                    class: 'text-center'
                }
            ]
        });

        // Handle expand/collapse
        $('#myReportListTable tbody').on('click', '.view_report', function(e) {
            e.preventDefault();

            const tr = $(this).closest('tr');
            const row = table.row(tr);

            row.child(format(row.data())).show();
            tr.addClass('shown');
            $(this).addClass('open');
        });

        // CLOSE BUTTON HANDLER (only closes, no toggle)
        $(document).on('click', '.close_report_btn', function(e) {
            e.preventDefault();

            const tr = $(this).closest('tr').parent();
            const row = table.row(tr);

            tr.removeClass('shown');
            $(this).closest('tr').hide()
        });

        function formatDate(dateString) {
            if (!dateString) return 'N/A';
            const date = new Date(dateString);
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const year = date.getFullYear();
            return `${day}-${month}-${year}`;
        }

        function format(data) {
            return `
                    <div class="details-content p-3 bg-light border rounded">
                        <div class="mb-3 d-flex justify-content-end">
                            <button class="btn-sm btn-cancel-modal close_report_btn" type="button"> Close</button>
                        </div>
                        <table class="table mb-0">
                            <tbody>
                                <tr>
                                    <th>Ref:</th>
                                    <td class="border-0">${data.ref ?? 'N/A'}</td>
                                    <th>Incident Date:</th>
                                    <td class="border-0">${data.incident_date ?? 'N/A'}</td>
                                </tr>
                                <tr>
                                    <th>Member ID:</th>
                                    <td class="border-0">${data.user.member_id ?? 'N/A'}</td>
                                    <th>Member Name:</th>
                                    <td class="border-0">${data.user.name ?? 'N/A'}</td>
                                </tr>
                                <tr>
                                    <th>Incident Type:</th>
                                    <td class="border-0">${data.incident_nature ?? 'N/A'}</td>
                                    <th>Location:</th>
                                    <td class="border-0">${data.location ?? 'N/A'}</td>
                                </tr>
                                <tr>
                                    <th>Incident Create:</th>
                                    <td class="border-0">${formatDate(data.created_at) ?? 'N/A'}</td>
                                    <th>Status:</th>
                                    <td class="border-0">
                                        ${data.status ? data.status.replace(/<[^>]*>/g, '') : 'N/A'}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Summary of Incident:</th>
                                    <td colspan="3" class="border-0">${data.what_happened ?? 'N/A'}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                `;
        }

        // $('#myReportListTable tbody').on('click', '.update_status', function(e) {
        //     e.preventDefault();

        //     const reportId = $(this).data('id');
        //     const newStatus = $(this).data('status');
        //     console.log('report & new ', reportId, newStatus);



        // });

        $(document).on('click', '.update_status', function(e) {
            e.preventDefault();
            let reportId = $(this).data('id');
            let status = $(this).data('status');
            let ref = $(this).data('ref');
            //let st = status == 'published' ? 'publish' : 'reject';
            $(".action_reason_div").css('display', 'none');

            if (status == 'on_hold') {
                st = 'mark as on hold';
            } else if (status == 'rejected') {
                st = 'reject';
                $(".action_reason_div").css('display', 'block');
            } else if (status == 'pending') {
                st = 'pending';
            } else {
                st = 'publish';
            }

            $('#status_data_id').val(reportId);
            $('#status_data_value').val(status);
            $('.add_review_title').text(st);
            //$('.ref_class').text(ref);
            //$("#success-popup").modal('show');

            console.log(reportId, status);

        });

        $(document).on('click', '.saveStatus', function(e) {
            e.preventDefault();
            let reviewId = $('#status_data_id').val();
            let status = $('#status_data_value').val();
            let action_reason = $('#action_reason').val();
            var reviewData = {
                'id': reviewId,
                'status': status,
                'action_reason': action_reason,
            }

            $(".action_reason_div").css('display', 'none');

            let imageUrl = '{{ asset("assets/dashboard/img/rejected.png") }}';
            if (status == 'published') {
                $(".success-modal-title").text('Published');
                imageUrl = '{{ asset("assets/dashboard/img/published.png") }}';
                $("#custompopicon").attr('src', imageUrl);

                $(".success-modal-text").text('This report is now Published');

            } else if (status == 'rejected') {
                $(".success-modal-title").text('Rejected');
                imageUrl = '{{ asset("assets/dashboard/img/rejected.png") }}';
                $("#custompopicon").attr('src', imageUrl);
                $(".success-modal-text").text('This report is now Rejected.');
                $(".action_reason_div").css('display', 'block');
            } else if (status == 'on_hold') {
                $(".success-modal-title").text('On Hold');
                $("#custompopicon").attr('src', imageUrl);
                $(".success-modal-text").text('This report is now On Hold.');
            } else {
                $(".success-modal-title").text('Pending');
                $("#custompopicon").attr('src', imageUrl);
                $(".success-modal-text").text('We’re sorry to inform you that your report has been updated to pending.');
            }

            var url = "{{route('admin.num.status.ajax')}}";
            updateMemberReportStatus(reviewData, url);
        });

        function updateMemberReportStatus(reportData, routeUrl) {
            const reportId = $(this).data('id');

            $.ajax({
                url: routeUrl, // replace with your actual route
                method: 'POST',
                data: {
                    'id': reportData.id,
                    'status': reportData.status,
                    'action_reason': reportData.action_reason,
                },
                success: function(response) {
                    if (response.error == false) {

                        $('#myReportListTable').DataTable().ajax.reload(null, false);
                        $("#confirm_publish_popup").modal('show');
                    }
                },
                error: function(xhr) {
                    console.error('Failed to fetch data');
                    $('#view-listing .modal-body').html('<p class="text-danger">Error loading data...</p>');
                }
            });
        }

        $(document).on('click', '.close_report_btn', function(e) {
            e.preventDefault();
            $("#print-advertiser-reviews").hide();
        });


    });
</script>


@endpush