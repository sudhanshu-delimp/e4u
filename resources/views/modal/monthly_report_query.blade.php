@php
    $title = 'View & Reply';
    $inputHelp = 'Please enter a your query.';
    $maxlength = 500;
    $type = auth()->user()->type;
    $showHideQueryForm = 'style=display:block !important;';
    $levelAccess = "";
    if( $type == '1') {
        $user  =  auth()->user();
        $levelAccess = $user->staff_detail?->position;
        if($levelAccess != "1") {
            $showHideQueryForm = 'style=display:none !important;';
        }
    }
@endphp

<style>

    /* Modal container */
#queryConversationModal .modal-content {
    border: none;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.18);

}

/* Modal header */
#queryConversationModal .modal-header {
    color: #fff;
    padding: 18px 22px;
    border-bottom: none;
}

#queryConversationModal .modal-title {
    font-size: 19px;
    font-weight: 600;
    color: #fff;
}

.custompopicon{max-width: 32px !important;}
.conversation {
    display: inline-block;
    margin: 10px 0px;
     max-width: 60%;
    flex: 0 0 60%;
}
.adminMessage {
    border-radius: 8px;
    max-height: 150px;
    overflow-y: auto;
}

.userMessage {
    padding: 10px;
    border-radius: 8px;
    max-height: 150px;
    overflow-y: auto;
}

.conversation p {
    margin: 0;
    word-break: break-word;
}

.message_time {
    font-size: 11px;
    color: #888;
}
.modal-dialog-scrollable .modal-body {
    overflow-y: auto;
    scroll-behavior: smooth;
}
#my-custom-modal-body {
    overflow-y: auto;
    scroll-behavior: smooth;
}
/* Reply footer */
#my-custom-modal .modal-footer {
    display: block;
    padding: 16px;
    background: #fff;
    border-top: 1px solid #dce3e3;
}

/* Query form */

/* Textarea */
#query_note {
    border: 1px solid #d1d5db;
    border-radius: 9px;
    padding: 12px 14px;
    font-size: 15px;
    color: #333;
    outline: none;
    transition: all 0.2s ease;
    box-shadow: none;
}

#query_note:focus {
    border-color: #008b83;
    box-shadow: 0 0 0 3px rgba(0, 139, 131, 0.10);
}

#query_note::placeholder {
    color: #9299a5;
}

/* Send button */
#submitQuery {
    min-width: 80px;
    padding: 12px 20px;
    border: none;
    border-radius: 7px;
    color: #fff !important;
    font-size: 15px;
    font-weight: 600;
    transition: all 0.2s ease;
}

#submitQuery:hover {
    transform: translateY(-1px);
}

#submitQuery:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

/* Character counter */
#queryForm .character-count,
#queryForm #query_note_count {
    display: block;
    margin-top: 6px;
    font-size: 12px;
    color: #777 !important;
}
    </style>

@if ($console == 'operator')

    <div class="modal fade upload-modal opr-modal center" id="queryConversationModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLongTitle" data-keyboard="false" data-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-white"><img
                            src="{{ asset('assets/dashboard/img/operator/view-reply.png') }}"
                            class="custompopicon"><span id="queryTitle">{{ $title }}</span></h5>
                    <a href="" class="close" data-dismiss="modal" aria-label="Close">
                        <img src="{{ asset('assets/dashboard/img/operator/close.png') }}" class="opr-close-btn">
                    </a>
                </div>
    @else
            <div class="modal fade upload-modal center" id="queryConversationModal" tabindex="-1" role="dialog"
                        aria-labelledby="exampleModalLongTitle" data-keyboard="false" data-backdrop="static"
                        aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-content border-0">
                                    <div class="modal-header">
                                        <span class="custom-pop-wrapper"><img src="/assets/dashboard/img/view-reply.png"
                                                class="custompopicon" alt="cross">
                                            <h5 class="modal-title" id="ticket_name"><span id="queryTitle">{{ $title }}</span></h5>
                                        </span>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true"><img src="{{ asset('assets/app/img/newcross.png') }}"
                                                    class="img-fluid img_resize_in_smscreen"></span>
                                        </button>
                                    </div>
    @endif
            <div class="modal-body my-custom-modal-body" id="my-custom-modal-body">
                <div class="row">
                    <div class="col-sm-12 conv-main" id="conv-main">

                    </div>
                </div>
            </div>
            
                <div class="reply-wrapper p-3" id="showHideQueryForm" >
                    <div {{$showHideQueryForm }}>
                    <form name="queryForm" id="queryForm">
                        <div class="reply-message-box flex-grow-1" >
                            {{ csrf_field() }}
                            <input type="hidden" name="original_status" id="original_status" value="">
                            <input type="hidden" name="report_for" id="report_for" value="{{ $reportFor }}">
                            <input type="hidden" name="fee_id" id="fee_id" value="">
                            <input type="hidden" name="fee_status" id="fee_status" value="">
                            <textarea class="messageBox" name="query_note" id="query_note" rows="4" placeholder="Enter your query..." maxlength="{{$maxlength}}" required></textarea>
                             <button type="button" class="btn-cancel-modal" id="submitQuery" >Send</button>
                        </div>
                        <div class="text-end">
                                <small class="character-count" id="query_note_count">{{$maxlength}} characters remaining</small>
                                
                            </div>
                        <small type="button" class="text-danger d-none" id="message_error">{{ $inputHelp }}</small>
                    </form>
                </div>
                    </div>
            </div>
    </div>
</div>
</div>

@push('script')
    <script>
        var dataTableId = '{{$dataTableId}}';
        let maxLength = parseInt('{{$maxlength}}');
        $("#showHideQueryForm").show();
        $(document).ready(function() {
             $('#ajaxLoader').hide();
            $(document).on('click', '#openQueryModel', function() {
                $('#queryForm')[0].reset();
                let id = $(this).data('id');
                $("#queryForm").show();
                $("#queryTitle").text("View & Reply");
                let status = $(this).data('status');
                let origin_status = $(this).data('original_status');
                let reportFor = $('#report_for').val();
                $('#fee_id').val(id);
                $('#fee_status').val(status);
                $('#original_status').val(origin_status);
                
                $("#showHideQueryForm").show();
                 if(origin_status == 'paid' || origin_status == 'approved' || origin_status == 'bbt_paid' || origin_status == 'authorise') {
                    $("#queryForm").hide();
                    $("#queryTitle").text("View Query");
                 }

                var url = "{{ route('web.monthly.report.view.query') }}";

               $.ajax({
                    url: url,
                    method: 'POST',
                    data: {
                        id: id,
                        fee_report_type: reportFor,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {

                        let html = '';
                        const messages = response.conversations?.messages || [];

                        if (messages.length === 0) {
                            $("#conv-main").html('<p class="text-center">No queries found.</p>');
                            return;
                        }

                        $.each(messages, function(index, message) {

                            let isReceiver = message.side === 'receiver';

                            html += `
                                <div class="row mb-3 ${isReceiver ? '' : 'justify-content-end'}">
                                    <div class="col-sm-6 conversation">
                                        <div class="${isReceiver ? 'adminMessage' : 'userMessage'}">
                                            <p>${escapeHtml(message.message ?? '')}</p>
                                        </div>

                                        <span class="message_time">
                                            Member ID: ${escapeHtml(message.member_id ?? '')},
                                            ${date_time_format(message.report_date)}
                                        </span>
                                    </div>
                                </div>
                            `;
                        });
                         $("#conv-main").html(html);
                            scrollToBottom();
                    },
                    error: function() {
                        alert("Error loading form");
                    }
                });
                $('#queryConversationModal').modal('show');
                return false;
            });

          $(document).on('keydown', '#query_note', function(e) {
           
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                e.stopPropagation();
                console.log('Submit event working');
                $('#submitQuery').trigger('click')
            }
        });

            /*** Submit the query */
            $(document).on('click', '#submitQuery', function(e) {
                e.preventDefault();
                $('#ajaxLoader').hide();
                $('#submitQuery').text("Send");
                $('#submitQuery').prop('disabled', false);
                let id = $('#fee_id').val();
                let status = $('#fee_status').val();
                let origin_status = $('#original_status').val();
                let reportFor = $('#report_for').val();
                
                let note = $('#query_note').val();
                var url = "{{ route('web.monthly.report.query') }}";
                $.ajax({
                    url: url,
                    method: 'POST',
                    data: {
                        id: id,
                        status: status,
                        note: note,
                        report_for: reportFor,
                        _token: '{{ csrf_token() }}'
                    },
                    beforeSend: function() {
                    $('#ajaxLoader').show();
                    $('#submitQuery').text("Sending");
                    $('#submitQuery').prop('disabled', true);
                    
                },
                    success: function(response) {
                        Swal.close();
                        $("#queryForm")[0].reset();
                        $('#submitQuery').text("Send");
                        $('#submitQuery').prop('disabled', false);
                         $('#'+dataTableId).DataTable().ajax.reload(null, false);
                        if (response.status) {
              
                            //$('#queryConversationModal').modal('hide');
                             $('#openQueryModel')
                             .data('id', id)
                             .data('origin_status', origin_status)
                             .data('status', status)
                             .trigger('click');
                           // swal_success_popup(response.message);
                        } else {
                            swal_error_popup(response.message);
                        }
                    },
                    error: function() {
                        swal_error_popup("Error occurred while updating the status.");
                    },
                    complete: function () {
                    $('#ajaxLoader').hide();
                }
                });
            });

            $('#query_note').on('input', function () {

                let currentLength = $(this).val().length;
                let remaining = maxLength - currentLength;
                $('#query_note_count').text(remaining + ' characters remaining');  
            });
        });
        function escapeHtml(value) {
            return $('<div>').text(value).html();
        }
        function refreshThePage() {
            setTimeout(function () {
                window.location.reload();
            }, 2000);
        }

        function scrollToBottom() {
            setTimeout(function () {
        let element = document.getElementById('my-custom-modal-body');

        if (element) {
            element.scrollTop = element.scrollHeight;
        }
    }, 300);
}
        
    </script>
@endpush
