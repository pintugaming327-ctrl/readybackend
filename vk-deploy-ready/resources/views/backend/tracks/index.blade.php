@extends('backend.layouts.app')
@section('title', __('labels.backend.tracks.title').' | '.app_name())


@section('content')

    <div class="card">
        <div class="card-header">
                <h3 class="page-title d-inline">@lang('labels.backend.tracks.title')</h3>
            @if(auth()->user()->isAdmin() || (auth()->user()->is_admin == 1 && $officeLocation == 0))
                <div class="float-right">
                    <a href="{{ route('admin.track.create') }}"
                       class="btn btn-success">@lang('strings.backend.general.app_add_new')</a>

                </div>
            @endif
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
								<th>@lang('labels.backend.tracks.fields.department_id')</th>
								<th>@lang('labels.backend.tracks.fields.name')</th>
                                        									
                                <th>@lang('labels.backend.tracks.fields.status')</th>
                              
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
            var route = '{{route('admin.track.get_data')}}';

            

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
                    {data: "department_name", name: 'department_name'}, 
					{data: "name", name: 'name'}, 
                     
                    {data: "status", name: 'status'},     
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