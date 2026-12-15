@extends('layouts.admin')
@section('style')
<style>
   td,
   th {
      vertical-align: middle !important;
   }

   #agentRequestreportTable td {
      white-space: normal !important;
      word-break: break-word;
   }

   .avatar img {
      width: 60px;
      height: 60px;
      border-radius: 50%;
   }

   .d_request_agent_modal td {

      /* padding: 0px; */
   }

   .dataTables_processing {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
   }
</style>
{{-- <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css"> --}}
@endsection
@section('content')
<div class="container-fluid pl-3 pl-lg-4 pr-3 pr-lg-4">
   <!--middle content-->
   <div class="row">

      <div class="d-sm-flex align-items-center justify-content-between col-md-12">
         <div class="custom-heading-wrapper">
            <h1 class="h1">Agent Requests</h1>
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

      <div class="col-md-12 ">
         <div class="card collapse" id="notes">
            <div class="card-body">
               <h3 class="NotesHeader"><b>Notes:</b> </h3>
               <ol>
                  <li>Agent Requests logged by Advertisers are summarised here.</li>
                  <li>The Operations Team can action a Request.</li>
               </ol>
            </div>
         </div>
      </div>
      <div class="col-md-12">
         <div class="d-flex justify-content-end">
            <div class="total_listing mb-3">
               <div><span>Total Appointments : </span></div>
               <div><span class="totalCompletedTask"></span></div>
            </div>
         </div>
         <div class="table-responsive common-card">
            <table class="table w-100" id="agentRequestreportTable">
               <thead class="table-bg">
                  <tr>
                     <th>Ref ID</th>
                     <th>Request Date</th>
                     <th>Member ID</th>
                     <th>Mobile</th>
                     <th>Home State</th>
                     {{-- <th>Status</th> --}}
                     <th>Accepted Date</th>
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
                     <th colspan="3" class="text-left border-0">Server time: <span class="serverTime">{{date('d-m-Y h:i a')}}</span></th>
                     <th colspan="1" class="text-center border-0">Refresh time:<span class="refreshSeconds"> 15</span></th>
                     <th colspan="3" class="text-right border-0" style="text-align:right!important;">Up time: <span class="uptimeClass">{{ getAppUptime() }}</span></th>
                  </tr>
               </tfoot>
            </table>
         </div>
      </div>
   </div>


   <!--right side bar end-->
</div>

<div class="modal fade upload-modal" id="viewAgentdetails" tabindex="-1" role="dialog" aria-labelledby="Edit_CompetitorLabel" aria-hidden="true"></div>


<div class="modal fade upload-modal" id="confirmationPopup" tabindex="-1" role="dialog" aria-labelledby="confirmationPopup" aria-hidden="true" data-backdrop="static"></div>

@endsection
@push('script')
<script type="text/javascript" src="{{ asset('assets/plugins/parsley/parsley.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/plugins/select2/select2.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/plugins/toast-plugin/jquery.toast.min.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>

<script>
   $(document).ready(function() {
      let countSet = false;
      var table = $("#agentRequestreportTable").DataTable({
         processing: true,
         serverSide: true,
         lengthChange: true,
         searching: true,
         bStateSave: false,

         ajax: {
            url: "{{ route('admin.dataTable') }}",
            type: 'GET',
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
               data: 'ref_number',
               name: 'ref_number',
               orderable: true,
               defaultContent: 'NA'
            },
            {
               data: 'requested_at',
               name: 'requested_at',
               orderable: true,
               defaultContent: 'NA'
            },
            {
               data: 'user_member_id',
               name: 'user_member_id',
               orderable: true,
               defaultContent: 'NA'
            },
            {
               data: 'phone',
               name: 'phone',
               orderable: true,
               defaultContent: 'NA'
            },
            {
               data: 'country_code',
               name: 'country_code',
               orderable: true,
               defaultContent: 'NA'
            },
            // { data: 'view_status', name: 'view_status', orderable: false, defaultContent: 'NA' },
            {
               data: 'accepted_date',
               name: 'accepted_date',
               orderable: false,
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


         pageLength: `{{$datatable_entries}}`,
         lengthMenu: `{{config('app.paginate_range')}}`.split(','),
         order: [
            [1, 'desc']
         ],
      });


      $('#agentRequestreportTable').on('init.dt', function() {
         $('.dataTables_filter input[type="search"]').attr('placeholder', 'Search by Member ID or Agent ID');
      });

      table.on('xhr.dt', function(e, settings, json, xhr) {
         if (!countSet) {
            $('.totalCompletedTask').text(json.data.length);
            countSet = true;
         }
      });





      ///////// View Status ///////////

      $(document).on('click', '.current_status', function(e) {
         e.preventDefault();
         var requestId = $(this).data('id');
         var rowData = table.row($(this).parents('tr')).data();
         let statusData = rowData.list_arr;
         let statusRows = [];
         for (let i = 0; i < statusData.agent_id.length; i++) {
            statusRows += `<tr>
                  <td>${statusData.agent_id[i]}</td>
                  <td>${statusData.agent_mobile[i]}</td>
                  <td>${statusData.agent_status[i]}</td>
                  </tr>
            `;
         }

         console.log(statusRows);
         var modal_html = `<div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable" role="document">
                           <div class="modal-content">
                              <div class="modal-header">
                                 <h5 class="modal-title" id="confirmationPopup"> <img src="{{asset('assets/dashboard/img/status.png')}}" style="width:40px; margin-right:10px;" alt="Current Status">  Current Status : Ref - ${rowData.ref_number}</h5>
                                 <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                 <span aria-hidden="true"><img src="{{ asset('assets/app/img/newcross.png')}}" class="img-fluid img_resize_in_smscreen"></span>
                                 </button>
                              </div>
                              <div class="modal-body d_request_agent_modal pb-0" >
                                    <div class="row">
                                       <div class="col-sm-12 my-2 text-center">
                                             
                                          <table border="1" id="agentStatusTable" class="w-100">
                                             <thead class="table-bg">
                                                <tr>
                                                      <th class="font-weight:bold; text-left">Agent ID</th>
                                                      <th class="text-left">Mobile</th>
                                                      <th class="text-left">Status</th>
                                                </tr>
                                             </thead>
                                             <tbody>${statusRows}</tbody>
                                          </table>
                                                                                          
                                       </div>
                                    </div>
                              </div>
                              <div class="modal-footer text-center justify-content-end">             
                                 <button type="button" class="btn-cancel-modal" data-dismiss="modal" aria-label="Close">Close</button>
                              </div>
                           </div>
                        </div>`;

         $('#confirmationPopup').html(modal_html);
         $('#confirmationPopup').modal('show');
      });



      var requestId = $(this).data('id');
      var rowData = table.row($(this).parents('tr')).data();


      ///////////////  View Agent Detail /////////////////////////


      $(document).on('click', '.notiification-confirmation', function(e) {

         e.preventDefault();
         var requestId = $(this).data('id');
         var rowData = table.row($(this).parents('tr')).data();
         let statusData = rowData.list_arr;
         let agent_user_id = [];
         for (let i = 0; i < statusData.agent_user_id.length; i++) {
            agent_user_id.push(statusData.agent_user_id[i]);
         }

         var modal_html = `<div class="modal-dialog modal-dialog-centered" role="document">
                           <div class="modal-content">
                              <div class="modal-header">
                                 <h5 class="modal-title" id="confirmationPopup"> <img src="{{asset('assets/dashboard/img/create-notification.png')}}" class="custompopicon" alt="Request Accepted"> Follow-up Notification</h5>
                                 <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                 <span aria-hidden="true"><img src="{{ asset('assets/app/img/newcross.png')}}" class="img-fluid img_resize_in_smscreen"></span>
                                 </button>
                              </div>
                              <div class="modal-body">
                                    <div class="row">
                                       <div class="col-12 text-center">
                                             <h5 id="task_desc" class="custom_modal_text">Notification Send successfully</h5>           
                                       </div>
                                    </div>
                              </div>
                              <div class="modal-footer text-center justify-content-center pt-0">             
                                 <button type="button" class="btn-cancel-modal" data-dismiss="modal" aria-label="Close">Close</button>
                              </div>
                           </div>
                        </div>`;


         ////////// Send Notification ////////////////////////

         let title = `A request to appoint an Agent in your Territory remains outstanding.
             Please visit <a href="{{ env('APP_URL') . '/agent-dashboard/Advertisers/new-requests' }}">New Requests</a> to acknowledge.`;

         ajaxRequest({
            url: "{{ route('admin.send-notiification') }}",
            method: 'POST',
            data: {
               to_user: agent_user_id,
               title: title,
               message: (typeof message !== 'undefined' && message) ? message : '',
               notification_listing_type: 2,
               notification_type: 'agent_follow_up',
            },

            success: function(response) {
               console.log(response);
               if (response.success) {
                  $('#confirmationPopup').html(modal_html);
                  $('#confirmationPopup').modal('show');
               } else {
                  Swal.fire('Error', response.message, 'error');
               }
            },
            error: function(xhr) {
               const response = xhr.responseJSON;
               if (response && response.errors) {
                  const firstError = Object.values(response.errors)[0][0];
                  Swal.fire('Validation Error', firstError, 'error');
               } else {
                  Swal.fire('Error', 'Something went wrong', 'error');
               }
            }
         });


         ///////// End End Notification /////////////////////                
      });

      $(document).on('click', '.view-agent-details', function(e) {
         e.preventDefault();

         var requestId = $(this).data('id');
         var rowData = table.row($(this).parents('tr')).data();



         let user_img = "{{ asset('assets/img/default_user.png') }}";
         let avatar_base = "{{ asset('avatars') }}/";

         if (rowData.user.avatar_img !== "" && rowData.user.avatar_img !== null) {
            user_img = avatar_base + rowData.user.avatar_img;
         }


         let contact_data = "";
         if (rowData.contact_by_mobile && !rowData.contact_by_email) {
            contact_data = "By Mobile";
         } else if (rowData.contact_by_email && !rowData.contact_by_mobile) {
            contact_data = "By Email";
         } else if (rowData.contact_by_email && rowData.contact_by_mobile) {
            contact_data = "By Mobile or By Email";
         }

         var modal_html = `<div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable" role="document">
       <div class="modal-content basic-modal">
          <div class="modal-header">
           
             <h5 class="modal-title" id="viewAgentdetails"><img src="{{asset('assets/dashboard/img/data-listing.png')}}" class="custompopicon" alt="Request Accepted"> Agent Request</h5>
             <button type="button" class="close" data-dismiss="modal" aria-label="Close">
             <span aria-hidden="true">
                <img src="{{ asset('assets/app/img/newcross.png')}}" class="img-fluid img_resize_in_smscreen"></span>
             </button>
          </div>
          <div class="modal-body pb-0">
             <div class="card mb-4 border-0">
                <div class="card-body">
                   <div class="row">
                      <div class="col mt-0">
                         <div class="d-flex align-items-center">
                            <div class="avatar avatar-xl pr-3 mt-1">
                               <img src="${user_img}">
                            </div>
                            <div class="ms-3 name">
                               <h5 class="primery_color normal_heading mb-0" data-toggle="modal" data-target="#Agent_Name"><a class="collapse-item" href="#"><b>${rowData.first_name} ${rowData.last_name}</b></a></h5>
                               <h6 class="text-muted mb-0 small">Member ID: ${rowData.user_member_id} <span class="ml-5 pl-3">Date: ${rowData.requested_at}</span></h6>
                            </div>
                         </div>
                      </div>
                   </div>
                   <div class="card-body pt-4">
                      <div class="row">
                         <div class="col-md-6 list-sec pt-3">
                            <h6><b>Email :</b> <span>${rowData.email}</span></h6>
                            <h6><b>Mobile :</b> <span class="ml-2">${rowData.mobile_number}</span></h6>
                         </div>
                         <div class="col-md-6 list-sec pt-3">
                            <h6><b>Home State :</b> <span class="ml-2">${rowData.country_code}</span></h6>
                            <h6><b>Contact Method :</b> <span class="ml-2">${contact_data}</span></h6>
                         </div>
                      </div>
                      <div class="row">
                         <div class="col-md-12 list-sec pt-1 d-flex gap-10 align-items-center justify-content-start">
                            <h6><b>Comments :</b> </h6>
                            <h6>${rowData.comments}</h6>
                         </div>
                      </div>

                     <div class="row">
                        <div class="col-lg-12 text-right">
                           <button type="button" class="btn-cancel-modal" data-dismiss="modal" aria-label="Close">Close</button>
                        </div>
                     </div>

                   </div>
                </div>
             </div>
          </div>
       </div>
    </div>`;
         $('#viewAgentdetails').html(modal_html);
         $('#viewAgentdetails').modal('show');
      });

   });
</script>

<script>
   $(document).ready(function(e) {
      let countdown = 15;
      setInterval(() => {
         countdown--;
         $(".refreshSeconds").text(' ' + countdown);

         if (countdown <= 0) {
            $('#agentRequestreportTable').DataTable().ajax.reload(null, false);
            countdown = 15;

         }

      }, 1000);

      $('#customSearch').on('keyup', function() {
         $('#agentRequestreportTable').DataTable().search(this.value).draw();
      });
   })
</script>

@endpush