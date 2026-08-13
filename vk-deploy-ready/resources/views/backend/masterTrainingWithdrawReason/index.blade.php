@extends('backend.layouts.app')
@section('title', __('labels.backend.masterTrainingWithdrawReason.title').' | '.app_name())
@section('content')
    <div class="card">
        <div class="card-header">
                <h3 class="page-title d-inline">@lang('labels.backend.masterTrainingWithdrawReason.title')</h3>
            @if(auth()->user()->isAdmin() || (auth()->user()->is_admin == 1 ) || auth()->user()->is_admin == 1 )
                <div class="float-right">
                    <a href="{{ route('admin.masterTrainingWithdrawReason.create') }}"
                       class="btn btn-success">@lang('strings.backend.general.app_add_new')</a>
                </div>
            @endif
        </div>
        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                    <div class="table-responsive">
                        

                        <table id="myTable"
                               class="table table-bordered table-striped ">
                            <thead>
                            <tr>
                                <th>Sr.No</th>
								<th>Title</th>
                                @if( request('show_deleted') == 1 )
                                    <th>@lang('strings.backend.general.actions')</th>
                                @else
                                    <th>@lang('strings.backend.general.actions')</th>
                                @endif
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
            var route = '{{route('admin.masterTrainingWithdrawReason.get_data')}}';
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
                            columns: [ 0, 1, 2]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [ 0, 1, 2]
                        }
                    },
                    'colvis'
                ],
                ajax: route,
                columns: [
                 
                    {data: "DT_RowIndex", name: 'DT_RowIndex'},
                    {data: "name", name: 'name'}, 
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