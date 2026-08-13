@extends('backend.layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.approveds.title')</h3>
           <div>
           <p style="color:#000">
                <?php  if ( !empty($approved->title) && !empty($approved->start_date)  && !empty($approved->end_date) ) { ?> 
                <b>Training Name  :</b> {{$approved->title}}<br/>
                <?php $duration=date("d-m-Y", strtotime($approved->start_date)) . ' - ' . date("d-m-Y", strtotime($approved->end_date)); ?>
                <b>Training Duration  :</b> {{$duration}}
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
         
            var approved_id= '{{$_GET["approved"]}}';
            
            var route = '{{route('admin.trainings.approved_training_ajax_list')}}';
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
                        "data":{approved_id:approved_id,_token:"{{csrf_token()}}" }
                    },
                    
                    "columns": [
                        
                        {data: "DT_RowIndex", name: 'DT_RowIndex'},
                        {data: "empcode", name: 'empcode'},
                        {data: "fullname", name: 'fullname'},
                        {data: "email", name: 'email'},
                        {data: "designation", name: 'designation'},
                        {data: "place_of_posting", name: 'place_of_posting'}, 
                        {data: "state", name: 'state'}//,

                        // {data: "reporting_name", name: 'reporting_name'},
                        // {data: "reporting_email", name: 'reporting_email'},
                        // {data: "reporting_designation", name: 'reporting_designation'},
                        // {data: "reporting_mobile", name: 'reporting_mobile'},
                        // {data: "reporting_ip", name: 'reporting_ip'},

                        // {data: "hod_name", name: 'hod_name'},
                        // {data: "hod_email", name: 'hod_email'},
                        // {data: "hod_designation", name: 'hod_designation'},
                        // {data: "hod_mobile", name: 'hod_mobile'},
                        // {data: "hod_ip", name: 'hod_ip'},

                        // {data: "hog_name", name: 'hog_name'},
                        // {data: "hog_email", name: 'hog_email'},
                        // {data: "hog_designation", name: 'hog_designation'},
                        // {data: "hog_mobile", name: 'hog_mobile'},
                        // {data: "hog_ip", name: 'hog_ip'},
                        
                    ],
                    @if(request('show_deleted') != 1)
                    columnDefs: [
                        {"width": "5%", "targets": 0},
                        {"className": "text-center", "targets": [0]}
                    ],
                    @endif
                    columnDefs: [
                        {"width": "auto", "targets": 1},
                        {"className": "dg_dashboard_second_crt_user newuser", "targets": [1]}
                    ],
                    createdRow: function (row, data, dataIndex) {
                        $(row).attr('data-entry-id', data.id);
                        
                    }
                
                });
            
            
        });


</script>
  
@endpush

