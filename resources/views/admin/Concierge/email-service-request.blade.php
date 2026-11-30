@extends('layouts.admin')
@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/datatables/css/dataTables.bootstrap.min.css') }}">
    <style>
        .swal-button {
            background-color: #242a2c;
        }
    </style>
@stop
@section('content')
    @php
        $securityLevel = isset(auth()->user()->staff_detail->security_level)
            ? auth()->user()->staff_detail->security_level
            : 0;
        $editAccess = staffPageAccessPermission($securityLevel, 'edit');
        $editAccessEnabled = isset($editAccess['yesNo']) && $editAccess['yesNo'] == 'yes';
    @endphp
    <div class="container-fluid pl-3 pl-lg-5 pr-3 pr-lg-5">
        <div class="row">
            <div class="custom-heading-wrapper col-md-12">
                <h1 class="h1">Email Requests</h1>
                <span class="helpNoteLink" data-toggle="collapse" data-target="#notes" style="font-size:16px"><b>Help?</b>
                </span>
            </div>
            <div class="col-md-12">
                <div class="card collapse" id="notes">
                    <div class="card-body">
                        <h3 class="NotesHeader"><b>Notes:</b> </h3>
                        <ol>
                            <li>An email request is to be actioned within 24 hours of receipt.</li>
                            <li>An email notification has also been sent to <a href="mailto:admin@e4u.com.au"
                                    class="custom_links_design">admin@e4u.com.au</a>.</li>
                            <li>When establishing the Email account, ensure:
                                <ol class="level-2">
                                    <li>the Member and Email details are entered up in the Email Register before
                                        completing this page.</li>
                                    <li>Activate account.</li>
                                </ol>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive custom-badge common-card">
                    <table class="table w-100" id="EmailRequestTable">
                        <thead class="table-bg">
                            <tr>
                                <th>Ref</th>
                                <th>Member ID</th>
                                <th>Member</th>
                                <th>Order Date</th>
                                <th>Notification Address</th>
                                <th>Order Number</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody class="table-content">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

<div class="modal fade upload-modal" id="active_req" tabindex="-1" aria-labelledby="active_reqLabel" aria-modal="true"
    role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="active_req"><img src="{{ asset('assets/dashboard/img/published.png') }}"
                        alt="alert" class="custompopicon"> Active
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><img src="{{ asset('assets/app/img/newcross.png') }}"
                            class="img-fluid img_resize_in_smscreen"></span>
                </button>
            </div>
            <div class="modal-body pb-0">
                <form>
                    <div class="row">

                        <div class="col-12 mb-3">
                            <label for="email">Email</label>
                            <input type="email" class="form-control rounded-0" placeholder="Enter your email ">
                        </div>
                        <div class="col-12 mb-3">
                            <label for="password">Password</label>
                            <input type="password" class="form-control rounded-0" placeholder="Enter your password">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn-success-modal">save</button>
            </div>
        </div>
    </div>
</div>
{{-- end --}}
{{-- confirm_popup --}}
<div class="modal fade upload-modal" id="confirm_popup" tabindex="-1" aria-labelledby="confirm_popupLabel"
    aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirm_popup"><img src="{{ asset('assets/dashboard/img/unblock.png') }}"
                        alt="alert" class="custompopicon"> Completed
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><img src="{{ asset('assets/app/img/newcross.png') }}"
                            class="img-fluid img_resize_in_smscreen"></span>
                </button>
            </div>
            <div class="modal-body pb-0">
                <h5 class="custom_modal_text">
                    The order has been completed.
                </h5>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn-cancel-modal" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
{{-- end --}}

{{-- reject_popup --}}
<div class="modal fade upload-modal" id="reject_popup" tabindex="-1" aria-labelledby="reject_popupLabel"
    aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reject_popup"><img src="{{ asset('assets/dashboard/img/block.png') }}"
                        alt="alert" class="custompopicon"> Deactivate Email Account
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><img src="{{ asset('assets/app/img/newcross.png') }}"
                            class="img-fluid img_resize_in_smscreen"></span>
                </button>
            </div>
            <div class="modal-body pb-0">
                <h5 class="custom_modal_text">
                    Are you sure you want to deactivate account?
                </h5>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn-success-modal" data-dismiss="modal">Confirm</button>
                <button type="button" class="btn-cancel-modal" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="emailRequestDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">Email Request Details</h4>
                <button type="button" class="close" data-dismiss="modal">
                    &times;
                </button>
            </div>

            <div class="modal-body" id="emailRequestDetailsContent">
                <div class="text-center">
                    Loading...
                </div>
            </div>

        </div>
    </div>
</div>


{{-- end --}}
@push('script')
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}">
    </script>

    <script>
        $(document).ready(function() {

            $('#EmailRequestTable').DataTable({
                processing: true,
                serverSide: true,

                ajax: {
                    url: "{{ route('admin.email-service-request.list') }}",
                    type: "GET"
                },

                columns: [{
                        data: 'ref_number',
                        name: 'ref_number',
                        orderable: false,
                        searchable: false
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
                        data: 'order_date',
                        name: 'order_date'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'order_number',
                        name: 'order_number'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],

                language: {
                    search: "Search: _INPUT_",
                    searchPlaceholder: "Search by Member ID"
                },

                order: [
                    [3, 'desc']
                ],

                pageLength: 10,
                lengthChange: true,
                searching: true,
                paging: true,
                info: true
            });

        });
        $(document).on('click', '.updateEmailRequestStatus', function(e) {
            e.preventDefault();

            let button = $(this);
            let id = button.data('id');
            let status = button.data('status');

            let statusText = status.replace('_', ' ').replace(/\b\w/g, char => char.toUpperCase());

            Swal.fire({
                title: 'Are you sure?',
                text: `Do you want to change the request status to ${statusText}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, update it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {

                if (result.isConfirmed) {

                    $.ajax({
                        url: "{{ route('admin.email-service-request.status') }}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            id: id,
                            status: status
                        },
                        beforeSend: function() {
                            button.addClass('disabled');
                        },
                        success: function(response) {
                            if (response.success) {

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Status Updated!',
                                    text: response.message ||
                                        'The report has been successfully approved.',
                                    timer: 1500,
                                    showConfirmButton: false
                                });

                                $('#EmailRequestTable').DataTable().ajax.reload(null, false);
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    text: message || 'Failed to update the request.',
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                            }
                        },
                        error: function(xhr) {
                            toastr.error(
                                xhr.responseJSON?.message || 'Something went wrong.'
                            );
                        },
                        complete: function() {
                            button.removeClass('disabled');
                        }
                    });
                }
            });
        });
    </script>
@endpush
