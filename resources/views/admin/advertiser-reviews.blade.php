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

        .manage-table table tr:first-child td {
            border-top: 1px solid #000 !important;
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
                <h1 class="h1"> Advertiser Reviews </h1>
                <span class="helpNoteLink" data-toggle="collapse" data-target="#notes"><b>Help?</b>
                </span>
            </div>
            <div class="col-md-12">
                <div class="card collapse" id="notes">
                    <div class="card-body">
                        <h3 class="NotesHeader"><b>Notes:</b> </h3>
                        <ol>
                            <li>Reviews are a consolidation of reviews on Advertisers <span style="font-weight:400;color: #555;">(</span><b>Review</b><span style="font-weight:400;color: #555;">)</span>.</li>
                            <li>When a Review has been made about an Advertiser, the Review remains pending
                                until approved.</li>
                            <li>The Operations Team will assess the Review that has been made by the Viewer
                                regarding an Advertiser (usually an Escort) and produce any adverse results to
                                management for a decision.</li>
                            <li>Where the decision is to:</li>
                            <ol class="level-2">
                                <li>
                                    Reject the Review, place the Review status on ‘Rejected’; or
                                </li>
                                <li>
                                    Approve the Review, place the status on ‘Approved’,
                                </li>
                            </ol>
                            <p>then the Console will generate emails to the Members notifying them accordingly of
                                the outcome.</p>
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
                                    <div class="stats-value">{{ $reports['today'] }}</div>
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
                                    <div class="stats-value">{{ $reports['month'] }}</div>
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
                                    <div class="stats-value">{{ $reports['year'] }}</div>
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
                                    <div class="stats-value">{{ $reports['all_time'] }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-12 col-md-12 col-lg-12 ">

                <div class="table-responsive common-card">
                    <table class="table w-100" id="advertiserReviewTable">
                        <thead class="table-bg">
                            <tr>
                                <th width="10%">Ref</th>
                                <th>Date</th>
                                <th width="25%">Escort/Massage ID</th>
                                <th>Viewer ID</th>
                                <th>Mobile</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                        </tbody>

                    <tr>
                        <th colspan="7" class="border-0"></th>
                    </tr>
                    <tfoot class="bg-first t-foot">
                        <tr>
                            <th colspan="2" class="text-left border-0">Server time: <span class="serverTime">{{date('d-m-Y h:i a')}}</span></th>
                            <th colspan="2" class="text-center border-0">Refresh time:<span class="refreshSeconds"> 15</span></th>
                            <th colspan="3" class="text-right border-0" style="text-align: right!important;">Up time: <span class="uptimeClass">{{ getAppUptime() }}</span></th>
                        </tr>
                    </tfoot>
                    </table>

                </div>
            </div>

            <div class="col-md-12" id="print-advertiser-reviews">
                <div class="my-account-card">
                    <div class="card-head">
                        <h2 class="font-weight-bold">My Report Information </h2>
                        <div>
                            <button class="print-btns" type="button"><i class ="fa fa-print"></i> Print Report</button>
                            <button class="btn-cancel-modal close_report_btn" type="button"> Close</button>
                        </div>

                        <input type="hidden" id="printReportId" value="">
                    </div>
                    <table class="table  w-100 table-report-info">
                        <tr class="details-row">
                            <td colspan="7">
                                <div>
                                    <table class="table border-0 table-report-info">
                                        <tbody>
                                            <tr>
                                                <th>Our Ref:</th>
                                                <td class="report_ref">#30</td>
                                                <th>Date:</th>
                                                <td class="report_date">14-05-2025</td>
                                            </tr>
                                            <tr>
                                                <th>Escort ID:</th>
                                                <td class="report_escort_id">14-05-2025</td>
                                                <th>Viewer ID:</th>
                                                <td class="report_viewer_id">WA - Perth</td>
                                            </tr>
                                            <tr>

                                                <th>Status:</th>
                                                <td class="report_status">Current</td>
                                                <th>Mobile:</th>
                                                <td class="report_mobile">Adrian Weinstein</td>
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
                                    <td colspan="2" style="border:1px solid #000; padding:8px; font-weight:bold;">
                                        Management only:</td>
                                    <td colspan="2" style="border:1px solid #000; padding:8px;">
                                        <label style="display:inline-flex; align-items:center; gap:6px; margin:0;">
                                            <input type="checkbox" style="margin:0;"> <span
                                                style="font-weight:600;">Reject
                                                Review</span>
                                        </label>
                                    </td>
                                    <td colspan="2" style="border:1px solid #000; padding:8px;">
                                        <label style="display:inline-flex; align-items:center; gap:6px; margin:0;">
                                            <input type="checkbox" style="margin:0;"> <span
                                                style="font-weight:600;">Publish
                                                Review</span>
                                        </label>
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="1"
                                        style="border:1px solid #000; padding:25px 12px; font-weight:bold; width:110px;"
                                        colspan="1">Name:</td>
                                    <td colspan="2" style="border:1px solid #000; padding:25px 12px;"></td>
                                    <td colspan="1"
                                        style="border:1px solid #000; padding:25px 12px; font-weight:bold; width:120px">
                                        Signature:</td>
                                    <td colspan="2" style="border:1px solid #000; padding:25px 12px;"></td>
                                </tr>
                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- confirm modal --}}
    <div class="modal fade upload-modal" id="confirm-popup" tabindex="-1" role="dialog"
        aria-labelledby="confirmPopupLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content basic-modal">
                <div class="modal-header border-0">
                    <input type="hidden" id="status_data_id">
                    <input type="hidden" id="status_data_value">
                    <h5 class="modal-title d-flex align-items-center" id="confirmPopupLabel">
                        <img src="{{ asset('assets/dashboard/img/question-mark.png') }}" alt="resolved"
                            class="custompopicon">
                        <span>Confirmation <span class="ref_clas"></span></span>
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <img src="{{ asset('assets/app/img/newcross.png') }}"
                                class="img-fluid img_resize_in_smscreen">
                        </span>
                    </button>
                </div>

                <div class="modal-body teop-text text-center">
                    <h6 class="custom_modal_text">
                        <span id="Lname">Are you sure you want to <span class="add_review_title"></span> this
                            Review?</span>
                    </h6>

                </div>

                <div class="modal-footer justify-content-center pt-0">
                    <button type="button" class="btn-cancel-modal" data-dismiss="modal"
                        aria-label="Close">Cancel</button>
                    <button type="button" class="btn-success-modal saveStatus" data-dismiss="modal"
                        aria-label="Close">Save</button>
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
@endsection
@push('script')

    <script>

        $(document).ready(function(e) {
            ajaxReload();
            let countdown = 15;
            setInterval(() => {
                countdown--;
                $(".refreshSeconds").text(' '+countdown);

                if (countdown <= 0) {
                    $('#advertiserReviewTable').DataTable().ajax.reload(null, false);
                    countdown = 15;
                    
                }

            }, 1000);

            $('#customSearch').on('keyup', function() {
                $('#advertiserReviewTable').DataTable().search(this.value).draw();
            });
        })
        $(document).on('click', '.close_report_btn', function(e) {
            e.preventDefault();
            $("#print-advertiser-reviews").hide();
        });

        $(document).on('click', '.print-btns', function(e) {
            e.preventDefault();

            var printReportId = $("#printReportId").val();
            var printUrl = "{{ route('admin.print.single-member-reviews') }}?report_id=" + printReportId;
            location.href = printUrl;
        });

        $("#print-advertiser-reviews").slideUp();

      $(document).on('click', '.view_member_report', function(e) {
            e.preventDefault();

            var reviewId = $(this).data('id');
            $("#printReportId").val(reviewId);
            let routeUrl = '{{ route('admin.single-member-reviews.ajax') }}';

            viewMemberReportAjax(reviewId, routeUrl);

            $("#print-advertiser-reviews")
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

        $(document).on('click', '.update-review-status', function(e) {
            e.preventDefault();
            let reportId = $(this).data('id');
            let status = $(this).data('value');
            let ref = $(this).data('ref');
            //let st = status == 'published' ? 'publish' : 'reject';

            if (status == 'pending') {
                st = 'mark as pending';
            } else if (status == 'rejected') {
                st = 'reject';
            } else {
                st = 'publish';
            }

            $('#status_data_id').val(reportId);
            $('#status_data_value').val(status);
            $('.add_review_title').text(st);
            $('.ref_class').text(ref);
            //$("#success-popup").modal('show');

            console.log(reportId, status);

        });

        $(document).on('click', '.saveStatus', function(e) {
            e.preventDefault();
            let reviewId = $('#status_data_id').val();
            let status = $('#status_data_value').val();
            var reviewData = {
                'reviewId': reviewId,
                'status': status,
            }

            let imageUrl = '{{ asset('assets/dashboard/img/rejected.png') }}';
            if (status == 'published') {
                $(".success-modal-title").text('Published');
                imageUrl = '{{ asset('assets/dashboard/img/published.png') }}';
                $("#custompopicon").attr('src', imageUrl);

                $(".success-modal-text").text('This Review is now Published');

            } else if (status == 'rejected') {
                $(".success-modal-title").text('Rejected');
                imageUrl = '{{ asset('assets/dashboard/img/rejected.png') }}';
                $("#custompopicon").attr('src', imageUrl);
                $(".success-modal-text").text('This Review is now Rejected.');
            } else {
                $(".success-modal-title").text('Pending');
                $("#custompopicon").attr('src', imageUrl);
                $(".success-modal-text").text(
                    'We’re sorry to inform you that your review has been updated to pending.');
            }

            var url = "{{ route('admin.advertiser.reviews-status') }}";
            updateMemberReportStatus(reviewData, url);
        });

        function updateMemberReportStatus(reportData, routeUrl) {
            const reportId = $(this).data('id');

            $.ajax({
                url: routeUrl, // replace with your actual route
                method: 'POST',
                data: {
                    'review_id': reportData.reviewId,
                    'status': reportData.status,
                },
                success: function(response) {
                    if (response.error == false) {

                        $('#advertiserReviewTable').DataTable().ajax.reload(null, false);
                        var myModal = new bootstrap.Modal(document.getElementById('confirm_publish_popup'));
                        myModal.show();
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

        function viewMemberReportAjax(review_id, routeUrl) {
            const reportId = $(this).data('id');

            $.ajax({
                url: routeUrl, // replace with your actual route
                method: 'GET',
                data: {
                    'review_id': review_id
                },
                success: function(response) {
                    if (response.error == false) {
                        console.log(response.data);

                        let status = (response.data.status == 'pending') ? 'Pending' : response.data.status;

                        $(".report_ref").text('#' + response.data.id + '' + response.data.escort_id);
                        $(".report_date").text(response.data.formatted_created_at);
                        $(".report_escort_id").text(response.data.escort.user.member_id);
                        $(".report_viewer_id").text(response.data.user.member_id);
                        $(".report_status").text(status);
                        $(".report_comment").text(capitalizeFirstLetter(response.data.description));
                        $(".report_mobile").text(response.data.user.phone);
                    }
                },
                error: function(xhr) {
                    console.error('Failed to fetch data');
                    $('#view-listing .modal-body').html('<p class="text-danger">Error loading data...</p>');
                }
            });
        }

        ajaxReload('advertiserReviewTable', "{{ route('admin.advertiser-reviews.ajax') }}", 'GET')

        function ajaxReload(tableId, ajaxUrl, method) {
            var table = $('#' + tableId).DataTable({
                language: {
                    search: "Search: _INPUT_",
                    searchPlaceholder: "Search by Escort/Massage ID"
                },

                processing: true,
                serverSide: true,
                paging: true,
                info: true,
                searching: true,
                bStateSave: false,
                 // Disable initial sorting
                order: [],
                //ordering:false,
                // autoWidth: false,
                columnDefs: [{
                    width: "12%",
                    targets: 1
                }],
                ajax: {
                    url: ajaxUrl,
                    type: method,
                    dataSrc: function(json) {
                        $(".serverTime").text(json.server_time);
                        $(".uptimeClass").html(json.server_up_time);
                        return json.data;
                    }
                },
                drawCallback: function(settings) {},
                columns: [{
                        data: 'ref',
                        name: 'ref'
                    },
                    {
                        data: 'date',
                        name: 'date',
                        orderable: true,
                    },
                    {
                        data: 'escort_id',
                        name: 'escort_id'
                    },
                    {
                        data: 'viewer_id',
                        name: 'viewer_id'
                    },
                    {
                        data: 'mobile',
                        name: 'mobile'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        searchable: false
                    },
                    // { data: 'review', name: 'review'},
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        class: 'text-center'
                    }
                ]
            });
        }
    </script>
@endpush
