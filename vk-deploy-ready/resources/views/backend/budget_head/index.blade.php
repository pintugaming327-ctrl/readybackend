@extends('backend.layouts.app')
@section('title', __('labels.backend.budgethead.title').' | '.app_name())
@section('content')

    <div class="card">
        <div class="card-header">
                <h3 class="page-title d-inline">@lang('labels.backend.budgethead.title')</h3>
            @if(auth()->user()->isAdmin() || (auth()->user()->is_admin == 1 ) || auth()->user()->is_admin == 1 )
                <div class="float-right">
                    <a href="{{ route('admin.budgethead.create') }}"
                       class="btn btn-success">@lang('strings.backend.general.app_add_new')</a>

                </div>
            @endif
        </div>
        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                    <div class="table-responsive">
                        
                        <table id="myTable"
                               class="table table-bordered table-striped dt-select">
                            <thead>
                            <tr>

                               

                                <th>Sr.No</th>
								<th>Name</th>
								<th>Name in Hindi</th>         									
                               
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="{{asset('assets/js/hindi.js')}}"></script>

    <script>

        $(document).ready(function () {
            pdfMake.fonts = {
                'NirmalaUI': {
                    normal: 'NirmalaUI.ttf',
                    bold:'NirmalaUI.ttf',
               
                },
              
            };
            var route = '{{route('admin.budgethead.get_data')}}';          

            $('#myTable').DataTable({
                processing: true,
                serverSide: false,
                iDisplayLength: 10,
                retrieve: true,
                dom: 'Bfrtip',
                // dom: 'lfBrtip<"actions">',
                buttons: [
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: [ 0, 1, 2]

                        }
                    },
                    {
                        extend: 'pdfHtml5',
                        exportOptions: {
                            columns: [0, 1, 2 ]
                        },
                        customize: function(doc) {
                            doc.defaultStyle = {
                                font: 'NirmalaUI'
                            };
                            
                        }
                    },
                    'colvis'
                ],
                ajax: route,
                columns: [
                 
                    {data: "DT_RowIndex", name: 'DT_RowIndex'},
                    {data: "title", name: 'title'}, 
					{data: "title_hindi", name: 'title_hindi'},      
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