@extends('backend.layouts.app')
@push('after-styles')
   
@endpush

@section('content')
<style>
    .btn1{
            padding:1% 2%;
        }
    </style>
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.attendedtraings.title')</h3>
          
			
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        <table id="myAttendedTable"
                               class="table table-bordered table-striped ">
                            <thead>
                            <tr>
                                <th>@lang('labels.general.sr_no')</th>
                                 
                                <th>Training Category</th>
                                <th>Mode Of Training</th>
                                <th>Training Title</th>
                                <th>Training Venue</th>
                                <th>Organiser</th>
                                <th>Training Duration (DD-MM-YYYY)</th>
                                <th>Test Score</th>	
                                <th>Group Photo</th>			
                                <th>Training Material</th>
                             
                            </tr>
                            </thead>
                            <tbody >
                               
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<div class="modal fade bd-example-modal-lg crt_details" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Training View</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body training-view-modal">
                
            </div>

            {{-- Training Material --}}
                <div class="modal-body ">
                    <label class="text-center"><b>Training Material</b></label>
                <table id="materialTable" class="table table-bordered table-striped  dt-select newmytable">
                    <thead>
                        <tr>
                            <th style="width: 10px;" class="text-center">@lang('labels.general.sr_no')</th>
                            <th>Date</th>
                            <th>Duration</th>
                            <th>Title</th>
                            <th>Resource Person</th>
                            <th>Training Material</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
                </div>
        </div>
    </div>
</div>

@endsection

@push('after-scripts')
  
    <script>


        $(document).ready(function () {           
    
    var table = $('#myAttendedTable').DataTable({
                    processing: true,
                    serverSide: false,
                    iDisplayLength: 50,  
                    lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
                    retrieve: true,
                    dom: 'lfBrtip<"actions">',
            ajax: "{{route('admin.trainings.attended_ajax')}}",
            buttons: [                        		
                    {
							extend: 'csv',
                            title: 'Attended Trainings List',
							exportOptions: {
								columns: [1,2,3,4,5,6,7]

							}
						},
						{
							extend: 'pdf',
                            title: 'Attended Trainings List',
							exportOptions: {
								columns: [ 1,2,3,4,5,6,7 ]
							}
						},
						'colvis'
					],	
            columns: [                
                {
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    data: 'trainingcategory',
                    name: 'trainingcategory'
                },
                {
                    data: 'mode_of_training',
                    name: 'mode_of_training'
                },
                {
                    data: 'title',
                    name: 'title'
                },
                {
                    data: 'venue',
                    name: 'venue'
                },
                {
                    data: 'training_for',
                    name: 'training_for'
                },
                {
                    data: 'duration_date',
                    name: 'duration_date'
                },
                {
                    data: 'markss',
                    name: 'markss'
                },
                {
                    data: 'group_photo',
                    name: 'group_photo'
                },
                {
                    data: 'actions',
                    name: 'actions'
                },
                
                
               

            ],
            
        });
	});


    //  Trainign Matrial 
    $(document).on('hidden.bs.modal','.crt_details', function(event) {
            $('#materialTable').DataTable().clear().draw();
              $('#materialTable').DataTable().destroy();
         });
        $(document).on('click', '.viewDetails', function() {
            var APP_URL = {!!json_encode(url('/')) !!};
            var trainignid = $(this).attr('data-id');
            var route =  APP_URL + '/user/get-material/' + trainignid ;
            console.log(route);
            $('#materialTable').DataTable({
                processing: true,
                serverSide: true,
                iDisplayLength: 10,
                retrieve: true,
                dom: 'lfBrtip<"actions">',
                buttons: [{
                        extend: 'csv',
                        exportOptions: {
                            columns: [0,1, 2, 3, 4, 5]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [0,1, 2, 3, 4, 5]
                        }
                    },
                    'colvis'
                ],
                "ajax": {
                    "url": route,
                    "dataType": "json",
                    "type": "GET",
                    
                },

                "columns": [{
                        data: "DT_RowIndex",
                        name: 'DT_RowIndex'
                    },
                    {
                        data: "session_date",
                        name: 'session_date'
                    },
                    {
                        data: "duration",
                        name: 'duration'
                    },
                    {
                        data: "title",
                        name: 'title'
                    },
                    {
                        data: "resource_person",
                        name: 'resource_person'
                    },
                    
                    {
                        data: 'action',
                        name: 'action'
                    }
                ],
                columnDefs: [{
                        "width": "auto",
                        "targets": 1
                    },
                    {
                        "className": "dg_dashboard_second_crt_user newuser",
                        "targets": [1]
                    }
                ],
                createdRow: function(row, data, dataIndex) {
                    $(row).attr('data-entry-id', data.id);


                }

            });
        });

            
        function viewDetails(id){
            
            $.ajax({
                url: 'crt-details-ajax/'+id,
                type: "GET",
                dataType: "json",
                success:function(data) {
                    var html = "";
                    html +='<div class="container-fluid">';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Training Title :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.title +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Duration : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.start_date +' to '+ data.end_date +'</p></div>';
                            
                        html +='</div>';                       
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Description :</label></b></div>';
                            html +='<div class="col-md-10 m-0 p-0"><p>'+ data.description +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Agenda :</label></b></div>';
                    html +='</div>';
                       
                        html +='<div class="row mb-2">';
                        html +='</div>';
                    html +='</div>';
                    
                    $(".training-view-modal").html(html);
                    $(".crt_details").modal('show');
                }
            });

        }

        
    </script>
@endpush

