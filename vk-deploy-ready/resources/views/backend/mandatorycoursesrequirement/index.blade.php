@extends('backend.layouts.app')
@section('title', __('labels.backend.mandatorycourserequirement.title').' | '.app_name())
@section('content')
    <div class="card">
        <div class="card-header">
                <h3 class="page-title d-inline">@lang('labels.backend.mandatorycourserequirement.title')</h3>
           
                <div class="float-right">
                    <a href="{{ route('admin.mandatorycourserequirement.create') }}"
                       class="btn btn-success">@lang('strings.backend.general.app_add_new')</a>
                </div>
            
        </div>
        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                    <div class="table-responsive">
                        

                        <table id="myTable"  class="table table-bordered table-striped ">
                            <thead>
                            <tr>
                                <th>Sr.No</th>
                                <th>Mandatory Year</th>
                                <th>Track </th>	
                                <th>Requirement Number</th>							
                                <th>Type</th>                               
                                <th>Designation</th>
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
            var route = '{{route('admin.mandatorycourserequirement.get_data')}}';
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
                            columns: [ 0, 1, 2,3,4,5,6,7]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [ 0, 1, 2,3,4,5,6,7]
                        }
                    },
                    'colvis'
                ],
                ajax: route,
                columns: [
                 
                    {data: "DT_RowIndex", name: 'DT_RowIndex'},
                    {data: "year", name: 'year'}, 
                    {data: "trackname", name: 'trackname'},
                    {data: "requirement_count", name: 'requirement_count'},  
                    {data: "mandatoryname", name: 'mandatoryname'}, 
                    {data: "designations", name: 'designations'}, 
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