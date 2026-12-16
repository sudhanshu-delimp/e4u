@extends('layouts.userDashboard')
@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/toast-plugin/jquery.toast.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/app/vendor/file-upload/css/pintura.min.css') }}">


    <link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/select2/select2.min.css') }}">
    <style type="text/css">
        .conversation {
            display: inline-block;
            margin: 10px 0px;
        }

        .adminMessage,
        .userMessage {
            padding: 10px;
            border-radius: 10px;
        }

        .userMessage {
            background-color: lightgray;
        }

        .adminMessage {
            background-color: #ff3c5fc9;
            color: white;
        }

        .message_time {
            font-size: 10px;
            position: absolute;
            right: 5%;
            /*bottom: 0;*/
        }

        .modal-body {
            /* min-height: 200px; */
        }

        .messageBox {
            border-radius: 10px;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid pl-3 pl-lg-4 pr-3 pr-lg-4 register-pin-up">
        <!--middle content start here-->
        <!-- Page Heading -->
        <div class="row">
            <div class="custom-heading-wrapper col-md-12">
                <h1 class="h1">View & Reply</h1>
                <span class="helpNoteLink" data-toggle="collapse" data-target="#notes" aria-expanded="true"><b>Help?</b>
                </span>
            </div>
            <div class="col-md-12 mb-4">
                <div class="card collapse" id="notes" style="">
                    <div class="card-body">
                        <h3 class="NotesHeader"><b>Notes:</b></h3>
                        <ol>
                            <li>You will receive a Notification, located in the Support Ticket Alert (top menu bar), when
                                you have an unread Support Ticket message.</li>
                            <li>Use the <a href="{{ route('user.viewer-messages') }}"
                                    class="custom_links_design">Messaging</a> service for communication with other Users (if
                                available).</li>

                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="box-body table-responsive common-card">
                    <table class="table w-100" id="supportTicketsTable">
                        <thead id="table-sec" class="table-bg">
                            <tr>
                                <th>Ticket ID </th>
                                <th>Department</th>
                                <th>Priority</th>
                                <th>Service Type</th>
                                <th>Subject</th>
                                <th>Date Created</th>
                                <th>Document</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade upload-modal" id="conversation_modal" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLongTitle" data-keyboard="false" data-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                {{-- {{ route('escort.upload.gallery') }} --}}
                <div class="modal-content border-0">
                    <div class="modal-header">
                        <span class="custom-pop-wrapper">
                            <span class="pr-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30px" height="30px" class="icon" style="vertical-align: middle; fill: currentcolor; overflow: hidden;" version="1.1" viewBox="-307.2 -307.2 1638.4 1638.4" fill="#ffffff" stroke="#ffffff" stroke-width="51.2" color="rgb(255, 255, 255)"><g id="SVGRepo_bgCarrier" stroke-width="0"><rect x="-307.2" y="-307.2" width="1638.4" height="1638.4" rx="819.2" fill="#ff3c5f" strokewidth="0"></rect></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d="M884.0704 351.8464a390.2464 390.2464 0 0 0-749.568 0.5632A139.0592 139.0592 0 0 0 24.7808 488.192v101.9392A139.008 139.008 0 0 0 163.84 728.9856h22.528a59.0848 59.0848 0 0 0 59.0336-59.0336V408.3712A59.136 59.136 0 0 0 199.68 350.9248a328.8064 328.8064 0 0 1 619.9296 0.6144 59.136 59.136 0 0 0-43.1616 56.832v261.5808a59.136 59.136 0 0 0 31.1808 51.968c-25.6 47.3088-88.4224 130.7648-221.44 143.36a49.7152 49.7152 0 0 0-38.5536-18.2272h-41.984a49.92 49.92 0 0 0-49.9712 50.2784v1.4848a49.8688 49.8688 0 0 0 49.92 49.92H547.84a49.8688 49.8688 0 0 0 40.96-21.5552c113.4592-9.8816 184.6784-63.0784 225.5872-108.4416a337.92 337.92 0 0 0 58.5728-90.5728 139.0592 139.0592 0 0 0 123.8016-138.24V488.192a139.008 139.008 0 0 0-112.6912-136.3456zM183.7568 667.5456H163.84a77.5168 77.5168 0 0 1-77.4144-77.4144V488.192A77.5168 77.5168 0 0 1 163.84 410.7776h20.1216z m751.4624-77.4144a77.4656 77.4656 0 0 1-77.4144 77.4144h-20.0704V410.7776h20.0704a77.4656 77.4656 0 0 1 77.4144 77.4144z" fill="#ffffff"></path></g></svg>
                        </span>
                            <h5 class="modal-title" id="ticket_name">Support Ticket</h5>
                        </span>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true"><img src="{{ asset('assets/app/img/newcross.png') }}"
                                    class="img-fluid img_resize_in_smscreen"></span>
                        </button>
                    </div>
                    <div class="modal-body my-custom-modal-body">
                        <div class="row">
                            <div class="col-sm-12 conv-main" id="conv-main">

                            </div>
                        </div>
                    </div>
                    <div class="reply-wrapper p-3 ">
                        <form id="sendMessage">
                            <div class="reply-message-box">
                                <textarea class="messageBox" name="message" id="message" rows="4" required></textarea>
                                <input type="hidden" name="ticketId" id="ticketId" value="">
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
                                </svg>Send</button>
                            </div>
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
        var ticketId = 0;
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).ready(function() {




            var table = $("#supportTicketsTable").DataTable({
                language: {
                    zeroRecords: "No record(s) found."
                },
                processing: true,
                serverSide: true,
                lengthChange: true,
                lengthMenu: paginateRange,
                pageLength: paginateLength,
                ajax: {
                    url: "{{ route('support-ticket.dataTable') }}",
                    type: 'GET',
                    data: function(d) {
                        d.type = 'player';
                        // You can add additional filters here if needed
                    }
                },

                columns: [{
                        data: 'ref_number',
                        name: 'ref_number',
                        orderable: true,
                        defaultContent: 'NA'
                    },
                    {
                        data: 'department',
                        name: 'department',
                        orderable: true,
                        defaultContent: 'NA'
                    },
                    {
                        data: 'priority',
                        name: 'priority',
                        orderable: true,
                        defaultContent: 'NA'
                    },
                    {
                        data: 'service_type',
                        name: 'service_type',
                        orderable: true,
                        defaultContent: 'NA'
                    },
                    {
                        data: 'subject',
                        name: 'subject',
                        orderable: true,
                        defaultContent: 'NA'
                    },
                    {
                        data: 'created_on',
                        name: 'created_on',
                        orderable: true,
                        defaultContent: 'NA'
                    },
                    {
                        data: 'file',
                        name: 'file',
                        orderable: true,
                        defaultContent: 'No Documents'
                    },
                    {
                        data: 'status_mod',
                        name: 'status_mod',
                        orderable: true,
                        defaultContent: 'NA'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        defaultContent: 'NA',
                        class: 'text-center'
                    },
                ],

                order: [
                    [6, 'desc']
                ], // Default sort by created_on descending
            });

            // ✅ Add placeholder to search input
            $('#supportTicketsTable').on('init.dt', function() {
                $('.dataTables_filter input[type="search"]').attr('placeholder', 'Search by Ticket ID');
            });

            // 🟠 Cancel Ticket
            $(document).on('click', ".cancelTicket", function() {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to reverse this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, withdraw it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        var ticketId = $(this).data('id');
                        var cancelTicketBtn = $(this);
                        $.ajax({
                            method: "PUT",
                            dataType: "json",
                            url: "{{ route('support-ticket.withdraw', ':id') }}".replace(
                                ':id', ticketId),
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(data) {
                                if (data.status == "success") {
                                    cancelTicketBtn.closest('tr').find('.status').data(
                                        'status-id', 4).html('Withdrawn');
                                    cancelTicketBtn.closest('tr').find('.cancelTicket')
                                        .remove();
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Withdrawn',
                                        text: 'Your ticket withdrawn successfully.',
                                        showConfirmButton: false,
                                        timer: 1500
                                    });
                                } else {
                                    Swal.fire(
                                        'Oops!',
                                        data.message,
                                        'error'
                                    );
                                }
                                $('#supportTicketsTable').DataTable().ajax.reload(null,
                                    false);
                            }
                        });
                    }
                });
            });

            // 🟠 View Ticket
            $(document).on('click', ".view_ticket", function() {
                var ticketId = $(this).data("id");
                _load_conversations(ticketId);
            });

            // 🟠 Auto Open Ticket if ID in URL
            @if (request()->segment(3) && is_numeric(request()->segment(3)))
                $("#conversation_modal").modal('show');
                _load_conversations({{ request()->segment(3) }});
            @endif


            setInterval(function() {
                table.ajax.reload(null, false);
            }, 15000);

        });





        function _load_conversations(tId) {
            let resolved = "";
            $("#conv-main").html('');

            $.ajax({
                method: "GET",
                url: "{{ route('support-ticket.conversations') }}" + '/' + tId,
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

                        resolved =
                            `<div class="col-sm-12 text-center complete_ticket mt-3" style="font-weight: 700; font-size: 20px;color: green;"> ${message}</div>`
                    }

                    var modalHeading = "<b>" + data.subject + '</b> - ' + date_time_format(data.created_on) +
                        '<br>';
                    // "<span>"+data.user.name+'</span> ( '+ data.user.member_id +')';
                    $("#ticket_name").html(modalHeading);
                    var html = '<div class="col-sm-6 conversation"> </div>' +
                        // '<div class="col-sm-6 conversation"> </div>' +
                        '<div class="col-sm-6 conversation">' +
                        '    <div class="userMessage">' +
                        '       <p>' + data.message + '</p>' +
                        '   </div>' +
                        '       <span class="message_time"> Member ID: ' + data.user.member_id + ',  ' +
                        date_time_format(data.created_on) + '</span>' +
                        '</div>';


                    $(data.conversations).each(function(index, conversation) {
                        if (conversation.admin_id) {
                            html +=
                                '<div class="col-sm-6 conversation">' +
                                '    <div class="adminMessage">' +
                                '       <p>' + conversation.message + '</p>' +
                                '   </div>' +
                                '       <span class="message_time"> Member ID: ' + conversation
                                .user_from_admin.member_id + ',   ' + date_time_format(conversation
                                    .date_time) + '</span>' +
                                '</div>' +
                                // '<div class="col-sm-6 conversation"> </div>' +
                                '<div class="col-sm-6 conversation"> </div>';
                        } else {
                            html += '<div class="col-sm-6 conversation"> </div>' +
                                // '<div class="col-sm-6 conversation"> </div>' +
                                '<div class="col-sm-6 conversation">' +
                                '    <div class="userMessage">' +
                                '       <p>' + conversation.message + '</p>' +
                                '   </div>' +
                                '       <span class="message_time">Member ID: ' + conversation
                                .user_from_user.member_id + ',   ' + date_time_format(conversation
                                    .date_time) + '</span>' +
                                '</div>';
                        }
                    });
                    $("#conv-main").html(html);
                    $("#ticketId").val(tId);
                    if (data.status == 'Resolved' || data.status == 'Withdrawn') {
                        $('#conv-main').append(resolved);
                    }



                }
            })
        }


        /*$(document).on('click','.delete-center', function(e){
            e.preventDefault();
            var $this = $(this);
            $("#Lname").html("<p>Would you like to Delete?</p>");

            $('#delete_profile').modal('show');

            $("#save_change").click(function(e){
                console.log($this.attr('href'));
                $.ajax({
                        method: "POST",
                        url:$this.attr('href'),
                        contentType: false,
                        processData: false,
                        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                        success: function (data) {
                            location.reload();
                        }

                })
            });*/



        @foreach (['success', 'warning', 'info', 'error'] as $alert)
            @if (Session::has($alert))
                swal.fire('Message Sent!', '{{ Session::get($alert) }}', '{{ $alert }}');
            @endif
        @endforeach


        $("#submit_message").on('click', function(e) {
            e.preventDefault();
            var message = $("#message").val();
            $.ajax({
                method: "POST",
                dataType: "json",
                data: {
                    ticketId: $("#ticketId").val(),
                    message: message
                },
                url: "{{ route('support-ticket.saveMessage') }}",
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
                        Swal.fire(
                            'Oops!',
                            'Error while saving the message',
                            'error'
                        );
                    }
                }
            });
            // $("#sendMessage").reset();
        });
    </script>
@endpush
