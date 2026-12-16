@extends('layouts.operator')
@section('style')
@section('page_title', 'Agents')
    <style>
        form label {
            margin-bottom: 0px;
        }

        .right-sign {
            border-left: 0 !important;
            margin-left: -2px;
        }

        .left-sign {
            border-right: 0 !important;
            margin-right: -2px !important;
        }

        .avertising-input {
            border-right: 0 !important;
        }

        .registration-input {
            border-left: 0 !important;
        }

        ;

        .view_agent_details .table td {
            padding: 10px .75rem !important;
        }

        .view_agent_details .table td,
        .view_agent_details .table th {
            padding: 10px .75rem !important;
        }


    </style>
@stop
@section('content')
            @php
               
            @endphp
            <div class="container-fluid pl-3 pl-lg-4 pr-3 pr-lg-4">
                <!--middle content-->
                <div class="row">
                    <div class="custom-heading-wrapper col-md-12">
                        <h1 class="h1">Agents</h1>
                        <span class="helpNoteLink" data-toggle="collapse" data-target="#notes"
                            style="font-size:16px"><b>Help?</b> </span>
                    </div>
                    <div class="col-md-12">
                        <div class="card collapse" id="notes">
                            <div class="card-body">
                                <h3 class="NotesHeader"><b>Notes:</b> </h3>
                                <ol>
                                    <li>All appointed Agents in your Territory are listed here.</li>
                                    <li>Agent details can only be updated by E4U management.</li>
                                    <li>You can 'Switch' to the Agent's Console from here.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        
                        <div class="table-responsive common-card">
                            <table class="table mb-3 w-100" id="agent_data_table">
                                <thead class="table-bg">
                                    <tr>
                                        <th>Agent ID</th>
                                        <th>Agent</th>
                                        <th style="width: 4%">Territory</th>
                                        <th style="width: 10%">Mobile</th>
                                        <th>Email</th>
                                        <th style="width: 4%">Advertisers</th>
                                        <th style="width: 170px">Last Login</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody class="table-content">

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
  
 <div class="modal fade opr-modal" id="staffViewModal" tabindex="-1" role="dialog"
        aria-labelledby="editStaffnewLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-white" id="viewStaffnewTitle"><img
                            src="{{ asset('assets/dashboard/img/operator-staff-member.png') }}" class="custompopicon">View Agent</h5>
                    <a href="" class="close" data-dismiss="modal" aria-label="Close">
                        <img src="{{ asset('assets/dashboard/img/operator/close.png') }}" class="opr-close-btn">
                    </a>
                </div>
                <div class="modal-body">
                    <div class="modal-content" id="modalViewStaffContent"></div>
                </div>

              
             <div class="d-flex justify-content-end modal-footer">
                <div class="col-12 my-2 text-right">
                    <form id="agentPrintFrm" action="{{ route('operator.management.agent.print') }}" method="post" target="_blank">
                        {{ csrf_field() }}
                        <input name="user_id" type="hidden" id="agentPrintInput" class="user_print_id" value="">
                        <button type="submit" class="print-btn m-0">🖨️ Print</button>
                        <button type="button" class="btn-cancel-modal" data-dismiss="modal" aria-label="Close">Close</button>
                    </form>
                </div>
            </div>

            </div>
        </div>
</div>
@endsection
@push('script')
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}">
    </script>
    <script>
        var adv_commissionfee = "{{ $commissionfee[0]['amount'] }}";
        var massg_commissionfee = "{{ $commissionfee[1]['amount'] }}";

        var commissionAdvertisingType = "{{ $commissionfee[0]['amount_type'] }}";
        var commissionRegistrationType = "{{ $commissionfee[1]['amount_type'] }}";
        $(document).ready(function(e) {
            var table = $("#agent_data_table").DataTable({
                language: {
                    search: "Search: _INPUT_",
                    searchPlaceholder: "Search by Agent ID",
                },

                processing: true,
                serverSide: true,
                lengthChange: true,
                searchable: false,
                bStateSave: false,

                ajax: {
                    url: "{{ route('operator.management.agent.data.list') }}",
                    data: function(d) {
                        d.type = 'player';
                    }
                },
                columns: [{
                        data: 'member_id',
                        name: 'member_id',
                        searchable: true,
                        orderable: true,
                        defaultContent: 'NA'
                    },
                    {
                        data: 'business_name',
                        name: 'business_name',
                        searchable: true,
                        orderable: false,
                        defaultContent: 'NA'
                    },
                    {
                        data: 'territory',
                        name: 'territory',
                        searchable: true,
                        orderable: true,
                        defaultContent: 'NA'
                    },
                    {
                        data: 'phone',
                        name: 'phone',
                        searchable: true,
                        orderable: true,
                        defaultContent: 'NA'
                    },
                    {
                        data: 'email',
                        name: 'email',
                        searchable: false,
                        orderable: true,
                        defaultContent: 'NA'
                    },
                    {
                        data: 'no_of_client',
                        name: 'no_of_client',
                        searchable: true,
                        orderable: false,
                        defaultContent: 'NA'
                    },
                    {
                        data: 'last_login',
                        name: 'last_login',
                        searchable: false,
                        orderable: false,
                        defaultContent: 'NA'
                    },
                    {
                        data: 'status_text',
                        name: 'status_text',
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

                order: [
                    [1, 'desc']
                ],
                lengthMenu: [
                    [10, 25, 50, 100],
                    [10, 25, 50, 100]
                ],
                pageLength: 10,
            });

            /*** Edit the Agent */
        $(document).on('click', '.view-agent-btn', function() {
            let id = $(this).data('id');
            $("#agentPrintInput").val(id);
            $.ajax({
                 url: "{{ route('operator.management.agent.view') }}",
                 method: 'POST',
                    data: {
                        'user_id': id,
                    },
                success: function(response) {
                    if ($.trim(response) === "") {
                        swal_error_popup("Agent data not found");
                    } else {
                        $('#modalViewStaffContent').html(response);
                        $('#staffViewModal').modal('show');
                    }
                },

                error: function() {
                    alert("Error loading form");
                }
            });
        });
        });

        async function switchAccount(url, msg) {
        const result = await Swal.fire({
            title: "Are you sure?",
            text: msg,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes Switch",
            cancelButtonText: "Cancel",
            showDenyButton: false,
        });

        if (result.isConfirmed) {
            window.location.href = url;
        }
        return false;
    }
    </script>
@endpush
