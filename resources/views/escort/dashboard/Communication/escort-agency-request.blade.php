
@extends('layouts.escort')
@section('style')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/select2/select2.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/toast-plugin/jquery.toast.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/app/vendor/file-upload/css/pintura.min.css') }}">

<style type="text/css">
    .parsley-errors-list {
        list-style: none;
        color: rgb(248, 0, 0)
    }
</style>
@endsection
@section('content')
<div class="container-fluid pl-3 pl-lg-4 pr-3 pr-lg-4">  

    <div class="row">
        <div class="col-md-12 custom-heading-wrapper">
            <h1 class="h1">Agent Request</h1>
            <span class="helpNoteLink font-weight-bold" data-toggle="collapse" data-target="#notes" aria-expanded="true">Help?</span>
        </div>
        <div class="col-md-12 ">
            <div class="card collapse" id="notes">
            <div class="card-body">
               <h3 class="NotesHeader"><b>Notes:</b></h3>
                <ol>
                    <li>This form will be pre-populated with your details according to what you have selected in your <a href="notifications-features" class="custom_links_design">Notifications & Features</a> settings.
                Use this form to request an Agent for assistance.</li>
                    {{-- <li>Select the Agent you wish to appoint from the list of available Agents (Step 1).</li> --}}
                    <li>Complete the form to request a Support Agent for assistance. When completing the form
                      please ensure all of the details are correct and you have selected the correct option for
                      communications. Once a Support Agent is appointed, they will remain your Support
                      Agent for you to <a href="{{ route('escort.dashboard.agent-messages') }}" class="custom_links_design">communicate</a> with and address any of your
                      concerns.</li>
                    <li>Once the Agent has accepted your request for support, you will receive a Notification.</li>
                </ol>
            </div>
            </div>
        </div>
    </div>

    @if(auth()->user()->is_agent_assign=='1' && auth()->user()->assigned_agent_id!=null)
     <div class="row">
        <div class="col-md-12 add-punterbox-report mb-3">
             <p class="mb-0" style="font-size: 20px;color:red"><b>Note : You have already been assigned an Agent.</b> </p>
        </div>
     </div>
    @endif

            <div class="row">
            <div class="col-md-12">
               <div class="common-card">
                <form action="{{route('escort.agent-request')}}" method="post" name="agent_request_frm" id="agent_request_frm" class="common-form">

                    <div class="row inner-row">
                        <div class="col-md-12">
                            <div class="inner-field-row">
                                <div class="form-group ">
                                    <label for="email"><b>First Name</b> </label>
                                    <input id="name" placeholder="First Name" name="first_name" type="text" class="form-control" required="">
                                </div>
                                <div class="form-group ">
                                    <label for="email"><b>Last Name</b> </label>
                                    <input id="name" placeholder="Last Name" name="last_name" type="text" class="form-control" >

                                </div>

                                <div class="form-group ">
                                    <label for="email"><b>Email</b></label>
                                    <input id="name" placeholder="Email Address" name="email" type="text" class="form-control" required>

                                </div>

                                <div class="form-group ">
                                    <label for="email"><b>Mobile Number</b> </label>
                                    <input id="name" placeholder="Mobile Number" name="mobile_number" type="text" class="form-control" required>
                                </div>
                                <div class="form-group">
                                     <label for="email">Agent</label>
                                    <div class="mt-1">
                                         <div class="form-check m-0">
                                            <input class="form-check-input" type="checkbox"  name="contact_by_email" value="1" id="Method_Message">
                                            <label class="form-check-label" for="Method_Message">Contact me by email</label>
                                        </div>
                                         <div class="form-check m-0">
                                            <input class="form-check-input" type="checkbox" name="contact_by_mobile" value="1" id="Method_Text">
                                            <label class="form-check-label" for="Method_Text">Contact me by mobile</label>
                                        </div>
                                    </div>                                
                                </div>

                            </div>

                            
                             <div class="inner-field-row">
                                <div class="form-group ">
                                    <label for="exampleFormControlTextarea1">
                                        Comments
                                    </label>
                                    <textarea class="form-control what_happened" id="comments" name="comments" placeholder="Up to 300 characters"></textarea>
                                    <p class="cp-hint mb-0">
                                            <small><i>please provide any additional information to assist us</i> </small>
                                        </p>
                                </div>
                             </div>
                             <div class="common-footer">
                                @if(auth()->user()->is_agent_assign == '0' || auth()->user()->assigned_agent_id == null)
                                <input type="submit" id="submitTicketBtn" value="Submit Request" class="common-save-btn" name="submit">
                                @endif
                                
                                @csrf
                                @include('partials.snippet.error')
                            </div>
                        </div>
                        
                    </div>

                   
                </form>                                   
                </div>
            </div>
            </div>
    <!--middle content end here-->
</div>


<div class="modal fade upload-modal" id="agentconfirmationPopup" tabindex="-1" role="dialog" aria-labelledby="confirmationPopup" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" role="document">
       <div class="modal-content">
          <div class="modal-header">
             <h5 class="modal-title" id="confirmationPopup"> <img src="{{asset('assets/dashboard/img/request-submit.png')}}" style="width:32px; margin-right:10px;">
             @if(session('resposne_status') === true)
             {{ 'Agent Request Submitted' }}
             @else
              {{ 'Request Notification'}}
            @endif
            
            </h5>
             <button type="button" class="close close_request_modal" data-dismiss="modal" aria-label="Close">
             <span aria-hidden="true"><img src="{{ asset('assets/app/img/newcross.png')}}" class="img-fluid img_resize_in_smscreen"></span>
             </button>
          </div>
          <div class="modal-body pb-0">
                <div class="row">
                   <div class="col-sm-12">

                    @if(session('resposne_status') === true)

                            <h5 class="custom_modal_text">Your Request for a Support Agent has been submitted. A Support Agent will be in touch
                            with you according to your preferred method.</h5>
                            <h5 class="custom_modal_text">If a Support Agent has not contacted you within 24 hours, please raise a Support Ticket
                                quoting the following reference : 
                                @if(session('req_ref_number'))
                                {{ session('req_ref_number') }}.
                                @endif
                            </h5>

                     @else
                           <h5 class="custom_modal_text">{{ session('agent_success') }}</h5> 

                    @endif
                                
                        
                   </div>
                </div>
          </div>
          <div class="modal-footer text-center justify-content-center">             
             <button type="button" class="btn-success-modal close_request_modal"  data-dismiss="modal" aria-label="Close">Close</button>
          </div>
       </div>
    </div>
 </div>

 
@endsection
@push('script')
<!-- file upload plugin start here -->


<script type="text/javascript">
$(document).ready(function() {
   $('#agent_request_frm').on('submit', function() {
        $('#submitTicketBtn').prop('disabled', true).val('Submitting please wait...');
    });
});
</script>

@if(session('agent_success'))
<script>
$(document).ready(function() {

    @if(session('resposne_status') === true)

        showAlert(
            'success',
            'Agent Request Submitted',
            `
            <p>
                Your Request for a Support Agent has been submitted.
                A Support Agent will be in touch with you according to your preferred method.
            </p>

            <p>
                If a Support Agent has not contacted you within 24 hours,
                please raise a Support Ticket quoting the following reference:
                <strong>{{ session('req_ref_number') }}</strong>.
            </p> `,
            'Close'
        );

    @else

        showAlert(
            'error',
            'Request Notification',
            @json(session('agent_success')),
            'Close'
        );

    @endif

});
</script>
@endif
@endpush
