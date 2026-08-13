@extends('backend.layouts.app')

@section('title', app_name() . ' | ' . __('labels.backend.access.users.management'))

@section('breadcrumb-links')
    @include('backend.auth.user.includes.breadcrumb-links')
@endsection
<style>
	.dropdown-menu a:nth-child(2) {
  			display:none;
		
}
</style>	
@section('content')
<div class="card">
	<div class="card-header">
        <h3 class="page-title d-inline">{{ __('labels.backend.access.users.management') }} <small class="text-muted">{{ __('labels.backend.access.users.active') }}</small></h3>
                <div class="float-right">
                {{-- <a href="{{ route('admin.auth.user.deleted') }}" class="btn btn-danger">Deleted Users</a> --}}
                {{-- <a href="{{ route('admin.auth.user.deactivated') }}" class="btn btn-warning">Deactivated Users</a> --}}
                {{-- @include('backend.auth.user.includes.header-buttons') --}}
        </div>
            </div>
    <div class="card-body">
              <div class="row">
            <div class="col">
                <div class="table-responsive">
                <table id="myTable" class="table table-bordered table-striped ">
                        <thead>
                        <tr>
                        <th>Sr.No</th>
                            <th>Emp Code</th>
                            <th>Full Name</th>                            
                            <th>@lang('labels.backend.access.users.table.email')</th>  
                            <th>@lang('labels.backend.access.users.table.last_updated')</th>
                            <th>@lang('labels.general.actions')</th>
                        </tr>
                        </thead>
                        <tbody>
                       
                        </tbody>
                    </table>
                </div>
            </div><!--col-->
        </div><!--row-->
        
    </div><!--card-body-->
</div><!--card-->
@endsection
@push('after-scripts')
    <script>
        $(document).ready(function () {
            var route = '{{route('admin.auth.active_users.get_data')}}';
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
                            columns: [ 0, 1, 2,3,4]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [ 0, 1, 2,3,4]
                        }
                    },
                    'colvis'
                ],
                ajax: route,
                columns: [
                 
                    {data: "DT_RowIndex", name: 'DT_RowIndex'},
                    {data: "emp_code", name: 'emp_code'}, 
                    {data: "full_name", name: 'full_name'}, 
                    {data: "email", name: 'email'}, 
                   // {data: "confirmed_label", name: 'confirmed_label'}, 
                    {data: "updated_at", name: 'updated_at'}, 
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