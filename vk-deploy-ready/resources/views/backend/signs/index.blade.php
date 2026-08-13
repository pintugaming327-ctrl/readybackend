@extends('backend.layouts.app')
@section('title', __('labels.backend.signings.title').' | '.app_name())
@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.signings.title')</h3>
        @if(auth()->user()->isAdmin() || auth()->user()->is_admin == 1 )
        <div class="float-right">
            <a href="{{ route('admin.signing.create') }}"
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
                                <th>@lang('labels.backend.signings.fields.department_id')</th>
                                <th>Tracks</th>
                                <th>Location</th>
                                <th>@lang('labels.backend.signings.fields.officer_id')</th>

                                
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
        var route = '{{route('admin.signing.get_data')}}';

       

        $('#myTable').DataTable({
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
                        columns: [ 1, 2, 3, 4, 5]

                    }
                },
                {
                    extend: 'pdf',
                    exportOptions: {
                        columns: [ 1, 2, 3, 4, 5]
                    }
                },
                'colvis'
            ],
            ajax: route,
            columns: [
                
                {data: "DT_RowIndex", name: 'DT_RowIndex'},
                {data: "department_name", name: 'department_name'},
                {data: "name", name: 'name'},
                {data: "office_name", name: 'office_name'}, 
                {data: "first_name", name: 'first_name'},  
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