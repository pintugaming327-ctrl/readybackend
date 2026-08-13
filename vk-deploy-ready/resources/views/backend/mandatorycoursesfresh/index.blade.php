@extends('backend.layouts.app')
@section('title', __('labels.backend.mandatorycoursesfresh.title').' | '.app_name())
@section('content')
    <div class="card">
        <div class="card-header">
                <h3 class="page-title d-inline">@lang('labels.backend.mandatorycoursesfresh.title')</h3>
           
                <div class="float-right">
                    <a href="{{ route('admin.mandatorycoursesfresh.create') }}"
                       class="btn btn-success">@lang('strings.backend.general.app_add_new')</a>
                </div>
            
        </div>
        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                    <div class="table-responsive">
                        

                        <table id="myTable"  class="table table-bordered table-striped ">
                            <thead>
                            <tr>
                                <th>Sr.No</th>
                                <th>Mandatory Year</th>
                                <th>Category </th>	
                                <th>Courses Type</th>							
                                <th>Display Title</th>
                                <th>Duration</th>
                                <th>Courses Name</th>
                                <th>Participants (Designation)</th>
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

@endsection

@push('after-scripts')
    <script>
        $(document).ready(function () {
            var route = '{{route('admin.mandatorycoursesfresh.get_data')}}';
            $('#myTable').DataTable({
                processing: true,
                serverSide: false,
                iDisplayLength: 10,
                retrieve: true,
                dom: 'lfBrtip<"actions">',
                buttons: [
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: [ 0, 1, 2,3,4,5,6,7]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [ 0, 1, 2,3,4,5,6,7]
                        }
                    },
                    'colvis'
                ],
                ajax: route,
                columns: [
                 
                    {data: "DT_RowIndex", name: 'DT_RowIndex'},
                    {data: "mandatory_year", name: 'mandatory_year'}, 
                    {data: "category", name: 'category'},
                    {data: "courses_type", name: 'courses_type'},  
                    {data: "display_title", name: 'display_title'}, 
                    {data: "duration", name: 'duration'}, 
                    {data: "courses_name", name: 'courses_name'},
                    {data: "designation", name: 'designation'},
                    {data: "actions", name: 'actions'}
                    
                ],
                @if(request('show_deleted') != 1)
                columnDefs: [
                    {"width": "5%", "targets": 0},
                    {"className": "text-center", "targets": [0]}
                ],
                @endif

                createdRow: function (row, data, dataIndex) {
                    $(row).attr('data-entry-id', data.id);
                }
            });
            
        });

    </script>

@endpush