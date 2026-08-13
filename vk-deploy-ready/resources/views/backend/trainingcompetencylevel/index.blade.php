@extends('backend.layouts.app')
@section('title', __('labels.backend.trainingcompetencylevel.title').' | '.app_name())


@section('content')

    <div class="card">
        <div class="card-header">
                <h3 class="page-title d-inline">@lang('labels.backend.trainingcompetencylevel.title')</h3>
            @can('course_create')
                <div class="float-right">
                    <a href="{{ route('admin.trainingcompetencylevel.create') }}"
                       class="btn btn-success">@lang('strings.backend.general.app_add_new')</a>

                </div>
            @endcan
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        
                        <table id="myTable"
                               class="table table-bordered table-striped  dt-select ">
                            <thead>
                            <tr>                               
                                <th>@lang('labels.general.sr_no')</th>
                                <th>@lang('labels.backend.trainingcompetencylevel.fields.title_level')</th>                    
                               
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
            var route = '{{route('admin.trainingcompetencylevel.get_data')}}';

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
                            columns: [ 1, 2 ]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [ 1, 2 ]
                        }
                    },
                    'colvis'
                ],
                ajax: route,
                columns: [
					
                    {data: "DT_RowIndex", name: 'DT_RowIndex'},
                    {data: "title_level", name: 'title_level'},    
                    {data: "actions", name: 'actions'}
                ],
                createdRow: function (row, data, dataIndex) {
                    $(row).attr('data-entry-id', data.id);
                }
                
            });
            
        });

    </script>

@endpush