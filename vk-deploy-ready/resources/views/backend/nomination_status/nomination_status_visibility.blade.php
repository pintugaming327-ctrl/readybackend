@extends('backend.layouts.app')
@section('title', 'Ongoing Nomination Status Training/Event'.' | '.app_name())
@section('content')
    <div class="card">
        <div class="card-header">
                <h3 class="page-title d-inline">Ongoing Nomination Status Training/Event</h3>   
           
        </div>
        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                  
                    <div class="table-responsive">
                        <table id="myTable"
                               class="table table-bordered table-striped  dt-select newmytable">
                            <thead>
                            <tr>

                              
                                <th>@lang('labels.general.sr_no')</th>
                                <th>Employee Code </th>
                                <th>Employee Name </th>                               
                                <th>Training Name</th>
                                <th>Venue</th>
                                <th>Last Date Of Nomination (DD-MM-YYYY) </th>
                                <th>Duration (DD-MM-YYYY) </th>                               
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
            var route = '{{route('admin.trainings.approved_training_visibility_ajax')}}';          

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
                           columns: [ 1, 2, 3, 4, 5, 6, 7 ]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                           columns: [ 1, 2, 3, 4, 5, 6, 7 ]
                        }
                    },
                    'colvis'
                ],
                ajax: route,
                columns: [
					
                   {data: "DT_RowIndex", name: 'DT_RowIndex'},
                        {data: "emp_code", name: 'emp_code'},
                        {data: "emp_name", name: 'emp_name'},                       
                        {data: "title", name: 'title'},
                        {data: "address", name: 'address'},
                        {data: "date_of_nomination", name: 'date_of_nomination'},
                        {data: "duration", name: 'duration'},                       
                        {data: "nomination", name: 'nomination'},
                ],
                
                createdRow: function (row, data, dataIndex) {
                    $(row).attr('data-entry-id', data.id);
                }
            });
           
        });

    </script>
    

    


@endpush