@extends('layouts.agent')
@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/select2/select2.min.css') }}">
@endsection
@section('content')
<style>
    .swal2-title {font-size: 1.145em !important;}
    .swal2-popup{max-width: 500px !important;}
    
    </style>
    <div class="container-fluid pl-3 pl-lg-4 pr-3 pr-lg-4">
        <div class="row">
            <div class="d-flex align-items-center justify-content-between col-md-12">
                    <div class="custom-heading-wrapper">
                        <h1 class="h1">Monthly Fee Reports</h1>
                        <span class="helpNoteLink" data-toggle="collapse" data-target="#notes" aria-expanded="true"><b>Help?</b></span>
                    </div>                    
                    @if (request('from') == 'dashboard')
                        <div class="back-to-dashboard">
                            <a href="{{ route('agent.dashboard') }}">
                                <img src="{{ asset('assets/dashboard/img/crossimg.png') }}" alt="Back To Dashboard">
                            </a>
                        </div>
                    @endif
            </div>
            <div class="col-md-12">
                <div class="card collapse" id="notes">
                    <div class="card-body">
                       <h3 class="NotesHeader"><b>Notes:</b></h3>
                        <ol>
                            <li>
                                The following definitions are from the Agent Agreement and apply for the purpose of
                                calculating the Fee:
                                <ol class="level-2">
                                    <li><b>Fees</b> mean the fees calculated pursuant to Item 5 of Schedule 1 and payable
                                        pursuant to clause 9.1.</li>
                                    <li><b>Monthly Report</b> means the online report summarising all the activities for
                                        that
                                        month for Signed Up Advertisers which the calculation of the Fees for that month
                                        will be based on.</li>
                                </ol>
                            </li>
                            <li>
                                The Fees will be paid to you, by the @if (config('constants.bbt_pay_enabled')) Operator @else E4U Accounts @endif, within seven Business Days of the
                                Monthly Report having been approved by you, provided:
                                <ol class="level-2">
                                    <li>you have confirmed the correctness of the Monthly Report within three days;</li>
                                    <li>where a query is raised in respect of the Monthly Report, the Fee corresponding
                                        to the Query will be separated from the Report and remain in escrow until the query
                                        is resolved (<b>Resolved Query</b>); and</li>
                                    <li>a Resolved Query will be included in the following Monthly Report.</li>
                                </ol>
                            </li>
                            <li>All Fees paid to you under the Agent Agreement will be paid into your nominated Bank Account, by the @if (config('constants.bbt_pay_enabled')) Operator @else E4U Accounts @endif. Fees are inclusive of GST.
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive common-card">
                    <table class="table w-100" id="commissionStatementTable">
                        <thead class="table-bg">
                            <tr>
                                <th>Report Date</th>
                                <th>Billing Period</th>
                                {{-- <th>Agent ID</th>
                                <th>Territory</th> --}}
                                <th>Spend</th>
                                <th>Fees</th>
                                <th>Status</th>
                                <th>Report Approved</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody class="table-content"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
        <!-- View Report -->
        <div class="modal fade upload-modal" id="viewMonthlyReportModel" tabindex="-1" role="dialog"
            aria-labelledby="viewMonthlyReportModelLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title text-white"><img src="{{ asset('assets/dashboard/img/admin-report.png') }}"
                                class="custompopicon"><span id="reportendDate">Fee Report<span></h5>
                        <a href="" class="close" data-dismiss="modal" aria-label="Close">
                            <img src="{{ asset('assets/app/img/newcross.png') }}" class="opr-close-btn">
                        </a>
                    </div>
                    <div class="modal-body">
                        <!-- content area -->
                        <div id="renderMonthlyViewDetail"></div>
                        <!-- End content area -->
                    </div>
                    <div class="modal-footer">
                        <form action="{{ route('agent.print.monthly.fee') }}" method="post" target="_blank">
                            {{ csrf_field() }}
                            <input type="hidden" name="fee_print_id" id="fee_print_id" value="">
                            <button type="submit" class="print-btn m-0">🖨️ Print Report</button>
                            <button type="button" class="btn-cancel-modal" data-dismiss="modal"
                                aria-label="Close">Close</button>
                        </form>
                        {{--  <button type="button" class="btn-success-modal" data-dismiss="modal">Query</button>
                        <button type="button" class="btn-success-modal" data-dismiss="modal">Approve</button> --}}
                    </div>
                </div>
            </div>
        </div>
     @include('modal.monthly_report_query', ['console'=>'agent', 'reportFor' => 'agent', 'dataTableId' => "commissionStatementTable"])
     @include('modal.monthly_report.monthly_tax_invoice', ['console'=>'agent', 'reportFor' => 'agent'])
    @endsection
    @push('script')
        <!-- file upload plugin start here -->
        <script type="text/javascript" charset="utf8" src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}">
        </script>

        <script>
            $(document).ready(function() {
                $('#ajaxLoader').hide();
                var table = $('#commissionStatementTable').DataTable({
                    language: {
                        search: "Search: _INPUT_",
                        searchPlaceholder: "Search by status",
                    },
                    processing: true,
                    serverSide: true,
                    lengthChange: true,
                    searchable: false,
                    bStateSave: false,
                    lengthMenu: paginateRange,
                    pageLength: paginateLength,
                    ajax: {
                        url: "{{ route('agent.fees.monthly-report-ajax') }}",
                        data: function(d) {
                            d.type = 'player';
                        }
                    },
                    order: [
                        [0, 'DESC']
                    ],
                    columns: [{
                            data: 'reportDate',
                            name: 'reportDate',
                            searchable: true,
                            orderable: true,
                            defaultContent: 'NA'
                        },
                        {
                            data: 'billing_period',
                            name: 'billing_period',
                            searchable: true,
                            orderable: false,
                            defaultContent: 'NA'
                        },
                        /*{ data: 'agent_id',  beforeSend: function () {
                 $('#ajaxLoader').show();
                 return false;
                },name: 'agent_id', searchable: true, orderable:true ,defaultContent: 'NA'},
                        { data: 'territory', name: 'territory', searchable: true, orderable:true ,defaultContent: 'NA'},*/
                        {
                            data: 'total_spend',
                            name: 'total_spend',
                            searchable: true,
                            orderable: false,
                            defaultContent: 'NA'
                        },
                        {
                            data: 'total_fees',
                            name: 'total_fees',
                            searchable: false,
                            orderable: false,
                            defaultContent: 'NA'
                        },
                        {
                            data: 'status_name',
                            name: 'status_name',
                            searchable: false,
                            orderable: true,
                            defaultContent: 'NA'
                        },
                        {
                            data: 'report_pproved_date',
                            name: 'report_pproved_date',
                            searchable: false,
                            orderable: false,
                            defaultContent: 'NA'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            searchable: false,
                            orderable: false,
                            defaultContent: 'NA',
                            class: 'text-center'
                        },
                    ],
                });

                $('#commissionStatementTable_filter input')
                    .off()
                    .on('keyup', function() {
                        var value = $(this).val();

                        if (value.length >= 2 || value.length === 0) {
                            table.search(value).draw();
                        }
                    });

                /*** call monthly detail */
                $(document).on('click', '#getMontlyViewReportPage', function() {
                    let id = $(this).data('id');
                    let agent_id = $(this).data('agent_id');
                    var url = "{{ route('agent.fees.view.detail') }}";
                    $.ajax({
                        url: url,
                        method: 'POST',
                        data: {
                            id: id,
                            agent_id: agent_id,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if ($.trim(response) === "") {
                                swal_error_popup("Monthly fee report data not found.");
                            } else {
                                $("#fee_print_id").val(id);
                                $('#renderMonthlyViewDetail').html(response);
                                $('#viewMonthlyReportModel').modal('show');
                            }
                        },
                        error: function() {
                            alert("Error loading form");
                        }
                    });
                });

                /*** call monthly detail */
                $(document).on('click', '#updateMonthlyReportStatus', async function(e) {

                    let id = $(this).data('id');
                    let status = $(this).data('status');
                    note = "";
                    submitStatus(table, id, status, note);

                });

                /*** Query detail */
                $(document).on('click', '.getSubmittedQuery', function() {
                    let id = $(this).data('id');
                    let agent_id = $(this).data('agent_id');
                    var url = "{{ route('agent.fees.view.query') }}";
                    $.ajax({
                        url: url,
                        method: 'POST',
                        data: {
                            id: id,
                            agent_id: agent_id,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if ($.trim(response) === "") {
                                swal_error_popup("Query not found.");
                            } else {

                                $('#renderMonthlyRaiseQuery').html(response);
                                $('#viewMonthlyQueryModel').modal('show');
                            }
                        },
                        error: function() {
                            alert("Error loading form");
                        }
                    });
                });
            });

            async function submitStatus(table, id, status, note) {
                if (await isConfirm({
                        'action': 'Update',
                        'text': 'Are you sure you want to update status?'
                    })) {
                    var url = "{{ route('agent.fees.update.status.detail') }}";
                    url = url.replace(':id', id);
                    url = url.replace(':status', status);
                    $.ajax({
                        url: url,
                        method: 'POST',
                        data: {
                            id: id,
                            status: status,
                            note: note,
                            _token: '{{ csrf_token() }}'
                        },
                        beforeSend: function () {
                            $('#ajaxLoader').show();
                        },
                        success: function(response) {
                            Swal.close();
                            $('#raiseQueryModel').modal('hide');
                            if (response.status) {
                                table.ajax.reload(null, false);
                                swal_success_popup(response.message);
                            } else {
                                swal_error_popup(response.message);
                            }
                        },
                        error: function() {
                            alert("Error occurred while updating the status.");
                        },
                        complete: function () {
                            $('#ajaxLoader').hide();
                        }
                    });
                }
            }
        </script>
    @endpush
