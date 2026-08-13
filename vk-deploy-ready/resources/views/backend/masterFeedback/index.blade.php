@extends('backend.layouts.app')
@section('title', __('labels.backend.masterFeedback.title').' | '.app_name())
@section('content')
    <div class="card">
        <div class="card-header">
                <h3 class="page-title d-inline">@lang('labels.backend.masterFeedback.title')</h3>
            @if(auth()->user()->isAdmin() || (auth()->user()->is_admin == 1 ) || auth()->user()->is_admin == 1 )
                <div class="float-right">
                    <a href="{{ route('admin.masterFeedback.create') }}"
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
								<th>Feedback Title</th>
								<th>Feedback Type</th>         									
								<th>Feedback Sub Type</th>         									
                               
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
            var route = '{{route('admin.masterFeedback.get_data')}}';

            

            $('#myTable').DataTable({
                scrollY: "500px",
                scrollX: true,
                fixedHeader: true,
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
                            columns: [ 0, 1, 2, 3, 4]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [ 0, 1, 2, 3, 4 ]
                        }
                    },
                    'colvis'
                ],
                ajax: route,
                columns: [
                 
                    {data: "DT_RowIndex", name: 'DT_RowIndex'},
                    {data: "title", name: 'title'}, 
					{data: "feedback_type", name: 'feedback_type'},      
					{data: "feedback_sub_type", name: 'feedback_sub_type'},      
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