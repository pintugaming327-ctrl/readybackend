@extends('backend.layouts.app')
@section('title', __('labels.backend.institute-industry.title').' | '.app_name())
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
                <h3 class="page-title d-inline">@lang('labels.backend.institute-industry.title')</h3>
            @if(auth()->user()->isAdmin() || (auth()->user()->is_admin == 1 && $officeLocation == 0) || auth()->user()->is_admin == 1 )
                <div class="float-right">
                    <a href="{{ route('admin.institutes-industries.create') }}"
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
                                <th>@lang('labels.backend.institute-industry.fields.type_id')</th> 
                                <th>@lang('labels.backend.institute-industry.fields.name')</th> 
                                <th>@lang('labels.backend.institute-industry.fields.phone')</th> 
								<th>@lang('labels.backend.institute-industry.fields.email')</th> 
								<th>@lang('labels.backend.institute-industry.fields.address')</th> 
                                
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
            var route = '{{route('admin.institutes-industries.get_data')}}';           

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
                            columns: [ 1, 2, 3, 4, 5, 6 ]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [ 1, 2, 3, 4, 5, 6 ]
                        }
                    },
                    'colvis'
                ],
                ajax: route,
                columns: [
                    
                    {data: "DT_RowIndex", name: 'DT_RowIndex'},
                    {data: "type_id", name: 'type_id'}, 
					{data: "name", name: 'name'},
					{data: "phone", name: 'phone'},
					{data: "email", name: 'email'},
					{data: "address", name: 'address'},      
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