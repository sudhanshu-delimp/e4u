@extends('layouts.admin')
@section('style')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/select2/select2.min.css') }}">
<style type="text/css">
    .conversation {
        display: inline-block;
        margin: 10px 0px;
    }

    .change_status button {
        color: #000;
        font-size: 13px;
        border: 1px solid;
        border-radius: 3px;
        padding: 10px 15px;
    }

    .custom-tabale-layout #supportTicketsTable_length {
        float: left;
    }

    .custom-tabale-layout #supportTicketsTable_length select {
        width: 100px;
    }

    .custom-tabale-layout #supportTicketsTable_filter input {
        margin-left: 10px;
    }

    .dataTables_paginate {
        float: right;
    }

    #supportTicketsTable_info {
        float: left;
    }

    /* #supportTicketsTable td  {
          text-align: center;
    } */
</style>
@endsection
@section('content')
@php
$securityLevel = isset(auth()->user()->staff_detail->security_level) ? auth()->user()->staff_detail->security_level: 0;
$editAccess = staffPageAccessPermission($securityLevel, 'edit');
$editAccessEnabled = isset($editAccess['yesNo']) && $editAccess['yesNo'] == 'yes';
$addAccess = staffPageAccessPermission($securityLevel, 'add');
$addAccessEnabled = isset($addAccess['yesNo']) && $addAccess['yesNo'] == 'yes';
@endphp

<div class="container-fluid pl-3 pl-lg-4 pr-3 pr-lg-4">
    <div class="row">
        <div class="d-sm-flex align-items-center justify-content-between col-md-12">
            <div class="custom-heading-wrapper">
                <h1 class="h1">Support Tickets</h1>
                <span class="helpNoteLink" data-toggle="collapse" data-target="#notes" aria-expanded="true"><b>Help?</b> </span>
            </div>
            @if (request('from') == 'dashboard')
            <div class="back-to-dashboard">
                <a href="{{ url()->previous() ?? route('dashboard.home') }}">
                    <img src="{{ asset('assets/dashboard/img/crossimg.png') }}" alt="Back To Dashboard">
                </a>
            </div>
            @endif
        </div>
        <div class="col-md-12" id="profile_and_tour_options">
            <div class="card collapse" id="notes">
                <div class="card-body">
                    <h3 class="NotesHeader"><b>Notes:</b> </h3>
                    <ol>
                        <li>Use this feature to review and make changes to your Profiles.</li>
                        <li>You can view and edit a Profile by selecting 'Action'. By selecting the Action function, you will be able to View, Edit or Delete the Profile.</li>
                        <li>To suspend a Profile listing go to <a href="/escort-dashboard/listings/upcoming" class="custom_links_design">View Listings.</a></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="box-body table-responsive custom-tabale-layout common-card">
                <table class="table w-100" id="supportTicketsTable">
                    <thead id="table-sec" class="table-bg">
                        <tr>
                            <th> ID</th>
                            <th>Ticket ID</th>
                            <th>Member ID</th>
                            <th>Department</th>
                            <th>Subject</th>
                            <th>Date Created</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    <tr>
                        <th colspan="8" class="border-0"></th>
                    </tr>
                    <tfoot class="bg-first t-foot">
                        <tr>
                            <th colspan="3" class="text-left border-0">Server time: <span class="serverTime">{{date('d-m-Y h:i a')}}</span></th>
                            <th colspan="2" class="text-center border-0">Refresh time:<span class="refreshSeconds"> 15</span></th>
                            <th colspan="3" class="text-right border-0" style="text-align:right!important;">Up time: <span class="uptimeClass">{{ getAppUptime() }}</span></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="modal fade upload-modal center" id="conversation_modal" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLongTitle" data-keyboard="false" data-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg modal-dialog-centered"
        role="document">
        <div class="modal-content">
            {{-- {{ route('escort.upload.gallery') }} --}}
            <div class="modal-content border-0">
                <div class="modal-header">
                    <span class="custom-pop-wrapper">
                        <span class="pr-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30px" height="30px" class="icon" style="vertical-align: middle; fill: currentcolor; overflow: hidden;" version="1.1" viewBox="-307.2 -307.2 1638.4 1638.4" fill="#ffffff" stroke="#ffffff" stroke-width="51.2" color="rgb(255, 255, 255)"><g id="SVGRepo_bgCarrier" stroke-width="0"><rect x="-307.2" y="-307.2" width="1638.4" height="1638.4" rx="819.2" fill="#ff3c5f" strokewidth="0"></rect></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d="M884.0704 351.8464a390.2464 390.2464 0 0 0-749.568 0.5632A139.0592 139.0592 0 0 0 24.7808 488.192v101.9392A139.008 139.008 0 0 0 163.84 728.9856h22.528a59.0848 59.0848 0 0 0 59.0336-59.0336V408.3712A59.136 59.136 0 0 0 199.68 350.9248a328.8064 328.8064 0 0 1 619.9296 0.6144 59.136 59.136 0 0 0-43.1616 56.832v261.5808a59.136 59.136 0 0 0 31.1808 51.968c-25.6 47.3088-88.4224 130.7648-221.44 143.36a49.7152 49.7152 0 0 0-38.5536-18.2272h-41.984a49.92 49.92 0 0 0-49.9712 50.2784v1.4848a49.8688 49.8688 0 0 0 49.92 49.92H547.84a49.8688 49.8688 0 0 0 40.96-21.5552c113.4592-9.8816 184.6784-63.0784 225.5872-108.4416a337.92 337.92 0 0 0 58.5728-90.5728 139.0592 139.0592 0 0 0 123.8016-138.24V488.192a139.008 139.008 0 0 0-112.6912-136.3456zM183.7568 667.5456H163.84a77.5168 77.5168 0 0 1-77.4144-77.4144V488.192A77.5168 77.5168 0 0 1 163.84 410.7776h20.1216z m751.4624-77.4144a77.4656 77.4656 0 0 1-77.4144 77.4144h-20.0704V410.7776h20.0704a77.4656 77.4656 0 0 1 77.4144 77.4144z" fill="#ffffff"></path></g></svg>
                        </span>
                        <h5 class="modal-title" id="ticket_name"> Support Ticket</h5>
                    </span>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true"><img src="{{ asset('assets/app/img/newcross.png')}}"
                                class="img-fluid img_resize_in_smscreen"></span>
                    </button>
                </div>
                <div class="modal-body my-custom-modal-body">
                    <div class="row">
                        <div class="col-sm-12 conv-main" id="conv-main">

                        </div>
                    </div>
                </div>
                <div class="reply-wrapper p-3">
                    @if($editAccessEnabled)
                    <form id="sendMessage">
                        <div class="reply-message-box">
                            <textarea class="messageBox" name="message" id="message" placeholder="Type your message..." rows="1" required></textarea>
                            <input type="hidden" name="reference_id" id="reference_id">
                            <button class="btn-cancel-modal py-3" id="submit_message">
                                <svg version="1.1" id="Icons" width="20px" height="20px" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 32 32" xml:space="preserve" fill="#ffffff" stroke="#ffffff" color="rgb(255, 255, 255)">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier"><!-- Uploaded to: SVG Repo, www.svgrepo.com, Generator: SVG Repo Mixer Tools -->
                                        <style type="text/css">
                                            .st0 {
                                                fill: none;
                                                stroke: #ffffff;
                                                stroke-width: 2;
                                                stroke-linecap: round;
                                                stroke-linejoin: round;
                                                stroke-miterlimit: 10;
                                            }
                                        </style>
                                        <path d="M29,2.9c0-0.1,0-0.2,0-0.3c0,0,0-0.1,0-0.1c0-0.1-0.1-0.2-0.2-0.2c0,0,0,0,0-0.1c0,0,0,0,0,0c0,0,0,0,0,0 c-0.1-0.1-0.2-0.1-0.3-0.2c0,0-0.1,0-0.1,0c-0.1,0-0.2,0-0.3-0.1c0,0-0.1,0-0.1,0c-0.1,0-0.2,0-0.3,0c0,0-0.1,0-0.1,0c0,0,0,0,0,0 l-25,12C2.3,14.3,2,14.6,2,14.9s0.1,0.7,0.4,0.9l5.2,3.9l6.8-5.5c0.4-0.3,1.1-0.3,1.4,0.2c0.3,0.4,0.3,1.1-0.2,1.4L9,21.1V29 c0,0.4,0.3,0.8,0.7,0.9C9.8,30,9.9,30,10,30c0.3,0,0.6-0.1,0.8-0.4l3.7-4.8l3.9,2.9c0.2,0.1,0.4,0.2,0.6,0.2c0.1,0,0.2,0,0.3,0 c0.3-0.1,0.5-0.3,0.7-0.6l9-24C29,3.2,29,3.1,29,2.9C29,3,29,3,29,2.9z"></path>
                                    </g>
                                </svg> Send</button>
                        </div>
                        <small class="text-danger d-none" id="message_error">Please enter a message.</small>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Change Status Popup Popup -->
<div class="modal fade upload-modal" id="statusConfirmModal" tabindex="-1" role="dialog" aria-labelledby="statusConfirmModallabel"
    aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"> <img src="{{ asset('assets/dashboard/img/complete-appointment.png') }}" alt="Change Status Popup" class="custompopicon"> Change Status</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><img src="{{ asset('assets/app/img/newcross.png') }}"
                            class="img-fluid img_resize_in_smscreen"></span>
                </button>
            </div>
            <div class="modal-body pb-0 agent-tour">
                <form method="post" id="task_form" action="#">
                    <div class="row" id="task_form_button">
                        <div class="col-md-12 mb-3">
                            <h4 id="task_desc">Are you sure you want to change the status?</h4>

                            <div class="form-group">
                                <div class="d-flex align-items-center justify-content-end">

                                    <div>
                                        <button type="button" class="btn-cancel-modal" data-dismiss="modal" aria-label="Close" id="cancel_button">No</button>
                                        <button type="submit" class="btn-success-modal" id="confirmYes">Yes</button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
{{-- end --}}
@endsection
@push('script')
<script type="text/javascript" charset="utf8" src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>

<script>
    $(document).ready(function(e) {
        let countdown = 15;
        setInterval(() => {
            countdown--;
            $(".refreshSeconds").text(' ' + countdown);

            if (countdown <= 0) {
                $('#supportTicketsTable').DataTable().ajax.reload(null, false);
                countdown = 15;

            }

        }, 1000);

        $('#customSearch').on('keyup', function() {
            $('#supportTicketsTable').DataTable().search(this.value).draw();
        });
    });
    var table;
    var ticketId = 0;
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });


    $(document).ready(function() {
        table = $("#supportTicketsTable").DataTable({
            "language": {
                "zeroRecords": "No record(s) found.",
                "searchPlaceholder": "Search by Ticket ID",
            },
            processing: true,
            serverSide: true,
            lengthChange: true,

            searchable: false,
            //searching:false,
            bStateSave: false,

            ajax: {
                url: "{{ route('admin.support-ticket.dataTable') }}",
                data: function(d) {
                    d.type = 'player';
                },
                dataSrc: function(json) {
                    $(".serverTime").text(json.server_time);
                    $(".uptimeClass").html(json.server_up_time);
                    return json.data;
                }
            },
            columns: [{
                    data: 'id',
                    name: 'id',
                    searchable: true,
                    orderable: true,
                    defaultContent: 'NA'
                },
                {
                    data: 'ref_number',
                    name: 'ref_number',
                    searchable: true,
                    orderable: true,
                    defaultContent: 'NA'
                },
                {
                    data: 'member_id',
                    name: 'member_id',
                    searchable: true,
                    orderable: false,
                    defaultContent: 'NA'
                },
                {
                    data: 'department',
                    name: 'department',
                    searchable: true,
                    orderable: true,
                    defaultContent: 'NA'
                },
                {
                    data: 'subject',
                    name: 'start_date',
                    searchable: true,
                    orderable: true,
                    defaultContent: 'NA'
                },
                {
                    data: 'created_on',
                    name: 'created_on',
                    searchable: false,
                    orderable: true,
                    defaultContent: 'NA'
                },
                {
                    data: 'status_badge',
                    name: 'status_badge',
                    searchable: false,
                    orderable: true,
                    defaultContent: 'NA'
                },
                {
                    data: 'action',
                    name: 'edit',
                    searchable: false,
                    orderable: false,
                    defaultContent: 'NA',
                    class: 'text-center'
                },
            ],
            order: [6, 'desc'],
        });


        $(document).on('click', ".view_ticket", function() {
            let source = Number($(this).data('source'));
            // reset first
            $('#message').prop('disabled', false);
            $('#submit_message').prop('disabled', false);
            $('#message').attr('placeholder', 'Type your message...');

            if (source === 1 || source === 2) {
                $('#message').prop('disabled', true);
                $('#submit_message').prop('disabled', true);
                $('#message').attr('placeholder', 'Reply is not available for this ticket.');
            }

            ticketId = $(this).closest('tr').find('td:first').html();
            reference_id = $(this).closest('tr').find('td:eq(1)').html();
            //console.log('reference_id',reference_id);
            $('#reference_id').val(reference_id);
            let resolved = "";
            $("#conv-main").html('');
            $("#sendMessage").parent().show()
            $.ajax({
                method: "GET",
                url: "{{ route('admin.support-ticket.conversations') }}" + '/' + ticketId,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(data) {
                    console.log(data.status_id);
                    if (data.status_id == 3 || data.status_id == 4) {
                        $("#sendMessage").parent().hide();
                    } else {
                        $("#sendMessage").parent().show();
                    }


                    if (data.status == 'Resolved' || data.status == 'Withdrawn') {
                        if (data.status == 'Resolved') {
                            message = 'This Ticket is now resolved';
                        } else {
                            message = 'This Ticket has been withdrawn';
                        }

                        resolved = `<div class="col-sm-12 text-center complete_ticket mt-3" style="font-weight: 700; font-size: 20px;color: green;"> ${message}</div>`
                    }

                    var modalHeading = "<b>" + data.subject + '</b> - ' + date_time_format(data.created_on);

                    $("#ticket_name").html(modalHeading);
                    var html =
                        // '<div class="col-sm-6 conversation"> </div>' +
                        '<div class="col-sm-6 conversation">' +
                        '    <div class="userMessage">' +
                        '       <p>' + data.message + '</p>' +
                        '   </div>' +
                        '       <span class="message_time"> Member ID: ' + data.user.member_id + ',  ' + date_time_format(data.created_on) + '</span>' +

                        '</div>' +
                        '<div class="col-sm-6 conversation"> </div>';
                    $(data.conversations).each(function(index, conversation) {
                        if (conversation.admin_id) {
                            html += // '<div class="col-sm-6 conversation"> </div>' +
                                '<div class="col-sm-6 conversation"> </div>' +
                                '<div class="col-sm-6 conversation">' +
                                '    <div class="adminMessage">' +
                                '       <p>' + conversation.message + '</p>' +
                                '   </div>' +
                                '       <span class="message_time"> Member ID: ' + conversation.user_from_admin.member_id + ',   ' + date_time_format(conversation.date_time) + '</span>' +
                                '</div>';
                        } else {
                            html +=
                                // '<div class="col-sm-6 conversation"> </div>' +
                                '<div class="col-sm-6 conversation">' +
                                '    <div class="userMessage">' +
                                '       <p>' + conversation.message + '</p>' +
                                '   </div>' +
                                '       <span class="message_time">Member ID: ' + conversation.user_from_user.member_id + ',   ' + date_time_format(conversation.date_time) + '</span>' +
                                '</div>' +
                                '<div class="col-sm-6 conversation"> </div>';
                        }
                    });
                    $("#conv-main").html(html);
                    if (data.status == 'Resolved' || data.status == 'Withdrawn') {
                        $('#conv-main').append(resolved);
                    }
                }
            })
        });
    });

    $("#submit_message").on('click', function(e) {
        e.preventDefault();
        var message = $("#message").val();

        if (message === '') {
            $('#message_error').removeClass('d-none');
            $('#message').addClass('is-invalid');
            return false;
        } else {
            $('#message_error').addClass('d-none');
            $('#message').removeClass('is-invalid');
        }

        var reference_id = $("#reference_id").val();

        let data = {
            'title': 'Please wait...',
            'message': 'your reply is sending.',
        }

        swal_waiting_popup(data);

        $.ajax({
            method: "POST",
            dataType: "json",
            data: {
                ticketId: ticketId,
                message: message,
                reference_id: reference_id
            },
            url: "{{ route('admin.support-ticket.saveMessage') }}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(data) {
                if (data.status == "success") {
                    Swal.fire(
                        'Message Sent!',
                        'Your message has been successfully sent.',
                        'success'
                    );
                    $("#conversation_modal").modal('hide');
                    $("#sendMessage")[0].reset();
                } else {
                    Swal.close();
                    Swal.fire(
                        'Oops!',
                        'Error while saving the message.',
                        'error'
                    );
                }
            }
        });
        // $("#sendMessage").reset();
    });

    $(document).on('click', '.change-status-btn', async function(e) {
        e.preventDefault();
        if (await isConfirm({
                'title': 'NA',
                'action': 'Change ',
                'text': 'Are you sure to change the status ?'
            })) {
            let id = $(this).data('id');
            let status = $(this).data('status');
            change_status(id, status);
        }
    });

    function change_status(id, status_id) {
        $.ajax({
            method: "PUT",
            dataType: "json",
            url: "{{ route('support-ticket.status.update', [':id', ':status_id']) }}".replace(':id', id).replace(':status_id', status_id),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(data) {
                if (data.status == "success") {
                    Swal.fire('Ticket Status!', 'Changed as ' + data.message, 'success');
                    table.ajax.reload(null, false);
                } else {
                    Swal.fire('Oops!', data.message, 'error');
                }
            }
        });
        return false;
    }

    $('#conversation_modal').on('hidden.bs.modal', function() {
        $('#message').val('');
        $('#message_error').addClass('d-none');
        $('#message').removeClass('is-invalid');
    });
</script>
@endpush