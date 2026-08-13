@extends('backend.layouts.app')
@section('title', __('labels.backend.departments.title').' | '.app_name())


@section('content')

    <div class="card">
        <div class="card-header">
                <h3 class="page-title d-inline">@lang('labels.backend.departments.title')</h3>
            @can('course_create')
                <div class="float-right">
                    <a href="{{ route('admin.departments.create') }}"
                       class="btn btn-success">@lang('strings.backend.general.app_add_new')</a>

                </div>
            @endcan
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        


                        <table id="myTable"
                               class="table table-bordered table-striped dt-select ">
                            <thead>
                            <tr>

                               

                                <th>@lang('labels.general.sr_no')</th>
								<th>@lang('labels.backend.ministry.fields.ministry_name')</th> 
                                <th>@lang('labels.backend.departments.fields.department_name')</th>
								 <th>@lang('labels.backend.departments.fields.logo')</th>
                               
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
            var route = '{{route('admin.departments.get_data')}}';          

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
                            columns: [ 1, 2, 3, 4]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [ 1, 2, 3, 4 ]
                        }
                    },
                    'colvis'
                ],
                ajax: route,
                columns: [
                    
                    {data: "DT_RowIndex", name: 'DT_RowIndex'},
					{data: "ministry_name", name: 'ministry_name'}, 
                    {data: "department_name", name: 'department_name'},
                    {"name": "logo","data": "logo"},
                    					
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