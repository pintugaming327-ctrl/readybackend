@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('title', __('labels.backend.course-allotment.title').' | '.app_name())

@section('content')


    <div class="card">
        <div class="card-header">
            <h3 class="page-title float-left mb-0">@lang('labels.backend.course-allotment.title')</h3>
            @can('course_create')
                <div class="float-right">
                    <a href="{{ route('admin.course_allotment.create') }}"
                       class="btn btn-success">@lang('strings.backend.general.app_add_new')</a>

                </div>
            @endcan
        </div>
        <div class="card-body">
            <div class="table-responsive">
                
                <table id="corseallotmentTable" class="table table-bordered table-striped  dt-select ">
                    <thead>
                    <tr>
                        


                        
                                <th>@lang('labels.general.sr_no')</th>
                           

                        <th>@lang('labels.backend.course-allotment.fields.departmet')</th>
                        <th>@lang('labels.backend.course-allotment.fields.track')</th>
                        <th>@lang('labels.backend.courses.fields.category')</th>
                       
                            <th>@lang('strings.backend.general.actions')</th>
                        
                    </tr>
                    </thead>

                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@stop

@push('after-scripts')
    <script>

        $(document).ready(function () {
            var route = '{{route('admin.course_allotment.get_course_allotment')}}';

            $('#corseallotmentTable').DataTable({
                processing: true,
                serverSide: false,
                iDisplayLength: 50,
                lengthMenu: [ [50,100,500,-1], [50,100,500,'All'] ],
                retrieve: true,
                dom: 'lfBrtip<"actions">',
                buttons: [
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: [ 1, 2, 3, 4 ]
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

                    
                    {data: "department", name: 'department'},
                    {data: "track", name: 'track'},
                    {data: "category", name: "category"},
                    {data: "actions", name: "actions"}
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