@extends('layouts.admin')
@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/datatables/css/dataTables.bootstrap.min.css') }}">

@stop
@section('content')
    <div class="container-fluid pl-3 pl-lg-4 pr-3 pr-lg-4">
        <div class="row">
            <div class="custom-heading-wrapper col-md-12">
                <h1 class="h1">Viewers (Notifications)</h1>
                <span class="helpNoteLink" data-toggle="collapse" data-target="#notes" style="font-size:16px"><b>Help?</b>
                </span>
            </div>
            <div class="col-md-12">
                <div class="card collapse" id="notes">
                    <div class="card-body">
                        <h3 class="NotesHeader"><b>Notes:</b></h3>

                        <ol>
                            <li>Template Notifications used in the Notifications module - Viewers are stored here.</li>
                            <li>Templates can be created and edited.</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 pb-3">
                <div class="bothsearch-form" style="gap: 10px;">
                    <button type="button" class="create-tour-sec dctour" data-toggle="modal" data-target="#addNewSupplier">
                        New Template
                    </button>
                </div>
            </div>

            <div class="col-md-12">
                <div class="table-responsive common-card">
                    <table class="table w-100" id="viewer_template">
                        <thead class="table-bg">
                            <tr>
                                <th>Identifier</th>
                                <th>Title</th>
                                <th>Text</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody class="table-content"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Add New Template Modal -->
        <!-- Add New Template Modal -->
        <div class="modal fade upload-modal" id="addNewSupplier" tabindex="-1" role="dialog"
            aria-labelledby="templateModalLabel" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title" id="templateModalLabel">
                            Add New Template
                        </h5>

                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true"><img src="{{ asset('assets/app/img/newcross.png') }}"
                                    class="img-fluid img_resize_in_smscreen"></span>
                        </button>
                    </div>

                    <form id="viewerTemplateForm">
                        <div class="modal-body">

                            <div class="form-group">
                                <label for="templateTitle">Title</label>
                                <input type="text" class="form-control" id="templateTitle" name="title"
                                    placeholder="Enter template title" required>
                            </div>

                            <div class="form-group">
                                <label for="templateText">Text</label>
                                <textarea class="form-control" id="templateText" name="text" rows="4" placeholder="Enter notification text"
                                    required></textarea>
                            </div>

                        </div>

                        <div class="modal-footer">


                            <button type="submit" class="btn   btn-info d-none" id="updateTemplateBtn">
                                Update
                            </button>
                            <button type="submit" class="btn   btn-info" id="saveTemplateBtn">
                                Save
                            </button>
                            <button type="button" class="btn btn-info" data-dismiss="modal">
                                Cancel
                            </button>
                            <button type="button" class="btn   btn-info d-none" id="printTemplate">
                                Print
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

    </div>
@endsection
@push('script')
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}">
    </script>

    <script>
        $(document).ready(function() {

            $('#viewer_template').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('admin.viewer-template.list') }}",
                    type: "GET"
                },
                language: {
                    search: "Search: ",
                    searchPlaceholder: "Search by title..."
                },
                columns: [{
                        data: 'identifier',
                        name: 'identifier',
                        searchable: false
                    },
                    {
                        data: 'title',
                        name: 'title',
                        searchable: true
                    },
                    {
                        data: 'text',
                        name: 'text',
                        searchable: false
                    },
                    {
                        data: 'status',
                        name: 'status',
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            // Open modal for adding a new template
            // Reset form whenever modal opens
            // $('#addNewSupplier').on('show.bs.modal', function() {

            //     $('#viewerTemplateForm')[0].reset();

            //     $('#templateModalLabel').text('Add New Template');

            //     $('#viewerTemplateForm').removeData('edit-id');
            // });

            $(document).on('click', '#addNewSupplierBtn', function(e) {
                e.preventDefault();

                let form = $('#viewerTemplateForm');

                form[0].reset();
                form.removeData('edit-id');

                $('#templateModalLabel').text('Add New Template');

                // Enable fields
                $('#templateTitle, #templateText').prop('disabled', false);

                // Button visibility
                $('#saveTemplateBtn').removeClass('d-none');
                $('#updateTemplateBtn').addClass('d-none');
                $('#printTemplate').addClass('d-none');
            });


            $('#viewerTemplateForm').on('submit', function(e) {
                e.preventDefault();

                let form = $(this);
                let editId = form.data('edit-id');
                let isEdit = !!editId;

                let submitBtn = isEdit ?
                    $('#updateTemplateBtn') :
                    $('#saveTemplateBtn');

                // Prevent multiple submissions
                if (submitBtn.prop('disabled')) {
                    return;
                }

                let formData = form.serialize();

                let url = isEdit ?
                    "{{ route('admin.viewer-template.update', ':id') }}".replace(':id', editId) :
                    "{{ route('admin.viewer-template.store') }}";

                let method = isEdit ? 'PUT' : 'POST';

                // Disable button and show loader
                submitBtn.prop('disabled', true);
                submitBtn.html('<i class="fa fa-spinner fa-spin"></i> ' + (isEdit ? 'Updating...' :
                    'Saving...'));

                $.ajax({
                        url: url,
                        type: method,
                        data: formData,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    })

                    .done(function(response) {

                        if (response.status) {

                            swal_success_popup(response.message);

                            $('#addNewSupplier').modal('hide');

                            form[0].reset();
                            form.removeData('edit-id');

                            if ($.fn.DataTable.isDataTable('#viewer_template')) {
                                $('#viewer_template').DataTable().ajax.reload(null, false);
                            }

                        } else {
                            swal_success_popup(response.message || 'Something went wrong.');
                        }

                    })

                    .fail(function(xhr) {
                        displaySwal(xhr);
                    })

                    .always(function() {

                        submitBtn.prop('disabled', false);
                        submitBtn.html(isEdit ? 'Update' : 'Save');

                    });
            });


            $(document).on('click', '.view-notification', function(e) {
                e.preventDefault();

                let button = $(this);
                let form = $('#viewerTemplateForm');

                form[0].reset();

                // Store template ID for update
                form.data('edit-id', button.data('id'));

                // Populate fields
                $('#templateTitle').val(button.data('title'));
                $('#templateText').val(button.data('text'));

                // Modal title
                $('#templateModalLabel').text(
                    'Template Summary: ' + button.data('identifier')
                );

                // Keep fields editable
                $('#templateTitle, #templateText').prop('disabled', false);

                // Show Update button
                $('#saveTemplateBtn').addClass('d-none');
                $('#updateTemplateBtn').removeClass('d-none');
                $('#printTemplate').removeClass('d-none');

                  $('#printTemplate')
        .data('id', button.data('id'))
        .removeClass('d-none');
                $('#addNewSupplier').modal('show');
            });


            // EDIT TEMPLATE
            $(document).on('click', '.edit-notification', function(e) {
                e.preventDefault();

                let button = $(this);
                let form = $('#viewerTemplateForm');

                form[0].reset();

                // Store edit ID
                form.data('edit-id', button.data('id'));

                // Populate fields
                $('#templateTitle').val(button.attr('data-title'));
                $('#templateText').val(button.attr('data-text'));

                // Modal title
                $('#templateModalLabel').text(
                    'Edit Template: ' + button.attr('data-identifier')
                );

                // Enable fields
                $('#templateTitle, #templateText').prop('disabled', false);

                // Button visibility
                $('#saveTemplateBtn').addClass('d-none');
                $('#updateTemplateBtn').removeClass('d-none');
                $('#printTemplate').addClass('d-none');

                $('#addNewSupplier').modal('show');
            });

            $(document).on('click', '.update-notification-status', function(e) {
                e.preventDefault();

                let id = $(this).data('id');
                let status = $(this).data('value');

                let action = status === 'active' ? 'Activate' : 'Suspend';

                Swal.fire({
                    title: "Are you sure?",
                    text: "Do you want to " + action.toLowerCase() + " this template?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, " + action,
                    cancelButtonText: "Cancel",
                    confirmButtonColor: status === 'inactive' ? '#d33' : '#3085d6',
                    cancelButtonColor: '#6c757d'
                }).then((result) => {

                    if (!result.isConfirmed) {
                        return;
                    }

                    $.ajax({
                        url: "{{ route('admin.viewer-template.update-status', ':id') }}"
                            .replace(':id', id),
                        type: "PATCH",
                        data: {
                            status: status,
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.status) {
                                swal_success_popup(response.message);

                                $('#viewer_template').DataTable().ajax.reload(null,
                                    false);
                            }
                        },
                        error: function(xhr) {
                            displaySwal(xhr);
                        }
                    });
                });
            });
            $(document).on('click', '#printTemplate', function(e) {
                e.preventDefault();

                let id = $(this).data('id');

                if (!id) {
                    Swal.fire('Error', 'Template ID not found.', 'error');
                    return;
                }

                let url = "{{ route('admin.viewer-template.print', ':id') }}"
                    .replace(':id', id);

                window.open(url, '_blank');
            });
        });
    </script>
@endpush
