@extends('backend.layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Pending List</h3>
           <div>
           <p style="color:#000">
                <?php  if ( !empty($pending->title) && !empty($pending->start_date)  && !empty($pending->end_date) ) { ?> 
                <b>Training Name  :</b> {{$pending->title}}<br/>
                <?php $duration=date("d-m-Y", strtotime($pending->start_date)) . ' - ' . date("d-m-Y", strtotime($pending->end_date)); ?>
                <b>Training Duration  :</b> {{$duration}}<br/>
		<?php  $lastdate=date("d-m-Y", strtotime($pending->last_approval));?>
		<b>Last Date for Approval:</b> {{$lastdate}}
            <?php }?>
            </p>
            </div>  
			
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
                                <th>Empcode</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Designation</th>    
                                <th>Place of posting </th>
                                <th>State</th>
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
   <!-- <script src="{{asset('plugins/amigo-sorter/js/amigo-sorter.min.js')}}"></script> -->
   <script>
           
        $(document).ready(function () {
         
            var applied= '{{$_GET["applied"]}}';
            
            var route = '{{route('admin.trainings.pending_training_ajax')}}';
            //alert(route);
            
            
            
           
            
            $('#myTable').DataTable({
                    processing: true,
                    serverSide: true,
                    iDisplayLength: 10,
                    retrieve: true,
                    dom: 'lfBrtip<"actions">',
                    lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
                    buttons: [
                        {
                            extend: 'excel',
                            exportOptions: {
                                columns: [ 0, 1, 2, 3, 4, 5, 6]

                            }
                        },
                        {
                            extend: 'pdf',
                            exportOptions: {
                                columns: [ 0,1, 2, 3, 4, 5, 6 ]
                            }
                        },
                        'colvis'
                    ],
                    "ajax":{
                        "url": route,
                        "dataType": "json",
                        "type": "POST",
                        "data":{applied:applied,_token:"{{csrf_token()}}" }
                    },
                    
                    "columns": [
                        
                        {data: "DT_RowIndex", name: 'DT_RowIndex'},
                        {data: "empcode", name: 'empcode'},
                        {data: "fullname", name: 'fullname'},
                        {data: "email", name: 'email'},
                        {data: "designation", name: 'designation'},
                        {data: "place_of_posting", name: 'place_of_posting'}, 
                        {data: "state", name: 'state'}//,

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

