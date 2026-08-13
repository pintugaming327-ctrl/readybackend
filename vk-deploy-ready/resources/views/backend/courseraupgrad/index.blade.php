@extends('backend.layouts.app')
@section('title', __('Course upGrad').' | '.app_name())


@section('content')

    <div class="card">
        <div class="card-header">
                <h3 class="page-title d-inline">Course upGrad</h3>
            @can('course_create')
                <div class="float-right">
                    <a href="{{ route('admin.courseraupgrad.create') }}"
                       class="btn btn-success">@lang('strings.backend.general.app_add_new')</a>
                       <button type="button" class="btn btn-info" data-toggle="modal" data-target="#uploadModal">
                Upload Courses CSV File
            </button>
                       
                    <a href="{{asset('assets/images/csv/courses_upgrad_Upload.csv') }}" target="_blank" class="download btn btn-warning">Sample CSV File</a>
                </a></button>
                </div>
            @endcan
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">                       
                        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

                        <table id="myTable"
                               class="table table-bordered table-striped  dt-select ">
                            <thead>
                            <tr>                               

                                <th>@lang('labels.general.sr_no')</th>
                                <th>Course Name</th>                    
                                <th>Provider</th>                    
                                <th>Theme</th>                    
                                <th>Platform</th>                    
                                <th>Duration</th>                    
                                <th>Fee</th>  
                                <th>Competency area</th>    
                                    <th>@lang('strings.backend.general.actions')</th>
                                
                            </tr>
                            </thead>

                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="uploadModal" tabindex="-1" role="dialog" aria-labelledby="uploadModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form method="POST" action="{{ route('admin.courseraupgrad.upload') }}" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadModalLabel">Upload Courses CSV File</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="form-group">
                        <label>Select CSV File</label>
                        <input type="file" name="csv_file" accept=".csv" required class="form-control">
                        <small class="text-muted">Only .csv files allowed</small>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Upload</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@push('after-scripts')
    <script>

        $(document).ready(function () {
            var route = '{{route('admin.courseraupgrad.get_data')}}';           

            $('#myTable').DataTable({
                processing: true,
                serverSide: false,
                iDisplayLength: 50,  
                lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
                retrieve: true,
                dom: 'lfBrtip<"actions">',
                buttons: [
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: [ 1, 2,3,4,5,6,7,8 ]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [ 1, 2,3,4,5,6,7,8 ]
                        }
                    },
                    'colvis'
                ],
                ajax: route,
                columns: [
					
                    {data: "DT_RowIndex", name: 'DT_RowIndex'},
                    {data: "course_name", name: 'course_name'}, 
                    {data: "provider", name: 'provider'},
                    {data: "theme", name: 'theme'},
                    {data: "platform", name: 'platform'},
                    {data: "duration", name: 'duration'},
                    {data: "course_fee", name: 'course_fee'},
                    {data: "competency_area", name: 'competency_area'},
                    {data: "actions", name: 'actions'}
                ]
            });
           
        });

    </script>

@endpush