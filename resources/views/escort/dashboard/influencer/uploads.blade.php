@extends('layouts.escort')
@section('style')
    <style>
        .table td {
            vertical-align: middle;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid pl-3 pl-lg-4 pr-3 pr-lg-4">
        <!-- Page Heading -->
        <div class="row">
            <div class="custom-heading-wrapper col-md-12">
                <h1 class="h1">Uploads</h1>
                <span class="helpNoteLink" data-toggle="collapse" data-target="#notes" aria-expanded="true"><b>Help?</b></span>
            </div>
            <div class="col-md-12 ">
                <div class="card collapse" id="notes" style="">
                    <div class="card-body">
                        <h3 class="NotesHeader"><b>Notes:</b></h3>
                        <ol>
                            <li>Download the E4U Influencer icon from here and store it on your computer.</li>
                            <li>Click the link to activate the download.</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="influencerUploadTable" width="100%">

                        <thead class="table-bg">
                            <tr>
                                <th>Description</th>

                                <th>Platform</th>
                                <th>Year</th>
                                <th>Logo</th>
                            </tr>
                        </thead>

                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('#influencerUploadTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('influencer-uploads.index') }}",
                ordering: false,
                searching: false,
                paging: false,
                lengthChange: false,
                columns: [

                    {
                        data: 'description',
                        name: 'description'
                    },

                    {
                        data: 'platform',
                        name: 'platform'
                    },
                    {
                        data: 'year',
                        name: 'year'
                    },
                    {
                        data: 'logo',
                        name: 'logo'
                    }
                ],

            });
        });
    </script>
@endsection
