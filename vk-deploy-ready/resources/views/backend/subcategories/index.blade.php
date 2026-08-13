@extends('backend.layouts.app')
@section('title', __('labels.backend.subcategories.title').' | '.app_name())


@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.subcategories.title')<span><h4><b>Category Name : </b>{{$categories->name}}</h4></span></h3>

        <div class="float-right">
            <a href="{{ route('admin.subcategories.create', base64_encode($id)) }}"
               class="btn btn-success">Create Sub Category</a>

        </div>
        <input type=hidden id="id1" value="{{$id}}"/>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        
                        <table id="myTable"
                               class="table table-bordered table-striped  dt-select ">
                            <thead>
                                <tr>

                                   

                                    <th>@lang('labels.general.sr_no')</th>
                                    <th>@lang('labels.backend.categories.fields.name')</th>
                                    
                                    <th>Slug</th>                            
                                    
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
	
            var id1= $('#id1').val();
            
            var APP_URL = {!! json_encode(url('/')) !!};
            var route = APP_URL+"/user/get-subcategories-data?category_id=" + id1 ;     
	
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
                            columns: [ 1, 2, 3 ]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [ 1, 2, 3 ]
                        }
                    },
                    'colvis'
                ],
                ajax: route,
                columns: [
                    
                    {data: "DT_RowIndex", name: 'DT_RowIndex'},                    
                    {data: "name", name: 'name'}, 
                    {data: "slug", name: 'slug'},           					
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