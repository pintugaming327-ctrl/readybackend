@extends('backend.layouts.app')
@push('after-styles')
   
@endpush 

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.attended.title')</h3>
            <div class="float-right d-none">
                @foreach($year as $y)
                        <p style="color:#000"><b>@lang('labels.backend.dashboard.current_year_label') :</b> {{$y->year}}</p>
                @endforeach
                
            </div>
			<select id="yearFromDb">
				<!--option value="">Please Select</option-->
				@foreach($yearData as $keyyearid => $valueyearvalue)
                    @foreach($year as $y)
                        @if($keyyearid==$y->id)
                        <option value="{{$y->id}}" selected>{{$y->year}}</option>
                        @else
                        <option value="{{$keyyearid}}">{{$valueyearvalue}}</option>
                        @endif
                    @endforeach
                @endforeach
			</select>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
				
                    <div class="table-responsive">
                        <table id="myTable" class="table table-bordered table-striped ">
                            <thead>
								<tr>
									<th>@lang('labels.general.sr_no')</th>
									
									<th>Employee Name</th>
									<th>Emp Code</th>
									<th>Training Category</th>
                                    <th>Mode Of Training</th>
									<th>@lang('labels.backend.rejects.fields.title')</th>
									<th>Training Venue</th>
									<th>Organiser</th>
									<th>Duration (DD-MM-YYYY)</th>
								 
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
        </div>
    </div>
</div>

@endsection

@push('after-scripts')
   <!-- <script src="{{asset('plugins/amigo-sorter/js/amigo-sorter.min.js')}}"></script> -->
	<script>
       $(document).ready(function () {
		var yearId = $('#yearFromDb').find(":selected").val();
        var route = '{{route('admin.trainings.training_attended_ajax_list')}}';
        load(route,yearId);

		
		$(document).on("change","#yearFromDb", function(){
            var yearId = $(this).val();
			var route = '{{route('admin.trainings.training_attended_ajax_list')}}';
            
            load(route,yearId);            
		});
	});
    
    function load(route,yearId){
       // var yearId = yearId; 
        var table = $('#myTable').DataTable({
                    scrollY:460,
                    scroller:{
                        rowHeight:460,
                    },
                    scrollX:true,
                    fixedHeader:true,
                    scrollCollapse:true,
                    paging:false,
                    serverSide: false,
                    iDisplayLength: 10,
                    destroy: true,
                   
                   // retrieve: true,
                    dom: 'lfBrtip<"actions">',
            ajax: { url : route,
                    data : {"year_id": yearId}    
                    },
            buttons: [{
                        extend: 'csv',
                        text: 'CSV',
                        title: 'Attended Training List',
                        exportOptions: {
                            columns: [0,1, 2, 3, 4, 5, 6, 7,8]

                        }
                    },
                    {
                        extend: 'pdf',
                        title: 'Attended Training List',
                        exportOptions: {
                            columns: [2, 1, 3, 4, 5, 6, 7]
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
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'empcode',
                    name: 'empcode'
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
                    data: 'parent_office_id',
                    name: 'parent_office_id'
                },
                {
                    data: 'duration',
                    name: 'duration'
                },               
               

            ],
            "columnDefs": [{
                "width": "10%",
                "targets": 0
            }]
            
        });

    
    }
    

      
	</script>
    <script>
        $(document).ready(function () {
            
            $(".viewDetails").click(function(){
            var id = $(this).attr('data-id');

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
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Department : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.department_name +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Description :</label></b></div>';
                            html +='<div class="col-md-10 m-0 p-0"><p>'+ data.description +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Track :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.track +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Category Name : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.category +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Year :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.year +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>State : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.state +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>City :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.city +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Venue : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.venue +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
			        if(data.designfun==1){
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Designation :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.designation +'</p></div>';
                        }else{
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Functional Role :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.fn_role +'</p></div>';                       
                        }
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Timing : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.timing +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Training For :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.training_for +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Training Type : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.training_type +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Last Nomination :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.lastnominne +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Start Date : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.start_date +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>End Date :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.end_date +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Nomination From Office : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.nomination_office +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Feedback :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.feedback +'</p></div>';
                        html +='</div>';

                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Agenda :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.agendaPDF +'</p></div>';
                    html +='</div>';
                        html +='<div class="row mb-2">';
                        html += data.agenda;
                        html +='</div>';
                        html +='<div class="row mb-2">';
                       //     html += '<a href="{{URL::to('/')}}/user/agendaPDF?crt='+data.id+'" class="btn btn-xs btn-success mb-1 viewDetails" data-id="">Download PDF</a>';
                        html +='</div>';
                    html +='</div>';
                    
                    $(".training-view-modal").html(html);
                    $(".crt_details").modal('show');
                }
            });

        });
    });
    </script>
    
@endpush

