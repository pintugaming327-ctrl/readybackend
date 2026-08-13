@extends('backend.layouts.app')
@section('title', __('labels.backend.faculty.title').' | '.app_name())
@push('after-styles')
<style>
        .heading-title {
	        font-weight: 500;
        }
        .subtit-container {
            display: flex;
            justify-content: flex-start;
            font-size: 22px;
        }
        .subtitle-textClass {
            font-weight: 500;
        }
        .red-text {
            color: #8c1711;
            font-weight: 600;
            flex: 1;
        }
        .course-text{
            flex: 1;
            font-weight: 500;
        }
</style>
@endpush
@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.faculty.title')</h3>
        @if(auth()->user()->isAdmin() || (auth()->user()->is_admin == 1 && $officeLocation == 0) || auth()->user()->is_admin == 1 )
        <div class="float-right">
            <a href="{{ route('admin.faculty.create') }}"
               class="btn btn-success">@lang('strings.backend.general.app_add_new')</a>
        </div>
        @endif
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12">

                <div class="table-responsive">
                   

                    <table id="myTable" class="table table-bordered table-striped  dt-select ">
                        <thead>
                            <tr>
                               

                                <th>@lang('labels.general.sr_no')</th>
                                <th>@lang('labels.backend.faculty.fields.department_id')</th>
                                <th>@lang('labels.backend.faculty.fields.institute_industry_id')</th>
                                <th>@lang('labels.backend.faculty.fields.name')</th>         									
                                <th>@lang('labels.backend.faculty.fields.email')</th>  	
                                <th>Mobile</th>								
                                <th>@lang('labels.backend.designations.fields.status')</th>
                               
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
        var route = '{{route('admin.faculty.get_data')}}';

       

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
                        columns: [ 0, 2, 3, 4, 5,6 ]

                    }
                },
                {
                    extend: 'pdf',
                    exportOptions: {
                        columns: [ 0, 2, 3, 4, 5,6 ]
                    }
                },
                'colvis'
            ],
            ajax: route,
            columns: [
               
                {data: "DT_RowIndex", name: 'DT_RowIndex'},
                {data: "department_name", name: 'department_name'}, 
                {data: "institute_industry_name", name: 'institute_industry_name'}, 
                {data: "name", name: 'name'}, 
                {data: "email", name: 'email'}, 
                {data: "mobile", name: 'mobile'}, 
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