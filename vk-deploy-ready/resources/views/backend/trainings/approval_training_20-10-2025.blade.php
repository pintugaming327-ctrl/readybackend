@extends('backend.layouts.app')
@section('title', __('labels.backend.request_approval.title').' | '.app_name())
@section('content')
    <div class="card">
        <div class="card-header">
                <h3 class="page-title d-inline">@lang('labels.backend.request_approval.title')</h3>
			<!--<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#CustomModal1">
  Open modal
</button>-->
{{-- <div class="float-right">
                @foreach($year as $y)
                        <p style="color:#000"><b>@lang('labels.backend.dashboard.current_year_label') :</b> {{$y->year}}</p>
                @endforeach
            </div> --}}
            
			<select id="yearFromDb" class="yearFromDb">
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
                    <!-- <div class="button_display">
                        <button type="button" class="btn btn-success" onclick="allapproved()">Approved</button> 
                        <button type="button" class="btn btn-danger" onclick="allreject()">Reject</button> 
                    </div>
                    <button type="button" class="btn btn-info"><input type="checkbox" id="select_all"/> Select all</button>
                    <br><br> -->
                    <div class="table-responsive">
                        


                        <table id="myTable"
                               class="table table-bordered table-striped  dt-select newmytable">
                            <thead>
                            <tr>

                                
                                <th>@lang('labels.general.sr_no')</th>
                                <th>Employee Name</th>
                                <th>Emp Code</th>
                                <th>Training Category</th>
                                <th>Mode Of Training</th>
                                <th>@lang('labels.backend.approveds.fields.title')</th>
                                <th>Training Venue</th>
                                <th>Organiser</th>
                                <th>Duration (DD-MM-YYYY) </th>
                                <th>@lang('labels.backend.crts.fields.lastapproval') (DD-MM-YYYY) </th>
                                <th>Work Experience</th>
                                <th width="250">Training Attended</th>
                                <th width="250">Training Nominated</th>
                                <th>@lang('strings.backend.general.actions')</th>
                                
                            </tr>
                            </thead>
                            <tbody>
							                                                                                                   	
                            </tbody>
                        </table>
						Note: By clicking on <strong>Employee name</strong>, you can view course/training history of employee
                    
                    </div>
                </div>
            </div>
        </div>
    </div>
<div class="modal fade bd-example-modal-lg crt_details" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" >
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

<script type="text/javascript">
        function checkapprove(id){
        var APP_URL = {!! json_encode(url('/')) !!};
        var url = APP_URL+'/user/approved?trainings='+id;
        
        $.ajax({
                url: 'check-approve-ajax/'+id,
                type: "GET",
                dataType: "json",
                success:function(data) {
                    if(parseInt(data) > 0){
                        $(".nomination_msg").modal('show');
                    }else{
                        window.location.href = url;
                    }
                    
                }
        });
 
    }
       function checkreject(id){
        var APP_URL = {!! json_encode(url('/')) !!};
        var url = APP_URL+'/user/reject?trainings='+id;
        
        $.ajax({
                url: 'check-reject-ajax/'+id,
                type: "GET",
                dataType: "json",
                success:function(data) {
                    if(parseInt(data) > 0){
                        $(".nomination_msg").modal('show');
                    }else{
                        window.location.href = url;
                    }
                    
                }
        });
 
    }

    $("#myTable").on('click','.action', function(){
        $(this).closest('tr').remove();
    });


    
</script>

<script type="text/javascript">
function allapproved(){
    var checkboxes = document.getElementsByName('crtid[]');
    var val = "";
    for (var i=0, n=checkboxes.length;i<n;i++) 
    {
        if (checkboxes[i].checked) 
        {
            val += ","+checkboxes[i].value;
        }
    }
    
    val = val.substring(1);

    var APP_URL = {!! json_encode(url('/')) !!};
    //var url = APP_URL+'/user/approved?trainings='+val;
    $.ajax({
            url: 'check-allapprove-ajax/'+val,
            type: "GET",
            dataType: "json",
            success:function(data) {
                if(data == "true"){
                    location.reload();
                }else{
                    location.reload();
                }
                    
            }
        });
    
}
function allreject(){
    var checkboxes = document.getElementsByName('crtid[]');
    var val = "";
    for (var i=0, n=checkboxes.length;i<n;i++) 
    {
        if (checkboxes[i].checked) 
        {
            val += ","+checkboxes[i].value;
        }
    }
    
    val = val.substring(1);
    var APP_URL = {!! json_encode(url('/')) !!};
    //var url = APP_URL+'/user/reject?trainings='+id;
    $.ajax({
            url: 'check-allreject-ajax/'+val,
            type: "GET",
            dataType: "json",
            success:function(data) {
                if(data == "true"){
                    location.reload();
                }else{
                    window.location.href = url;
                }
            }
        });
}
</script>

    <script>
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
                        }                            html +='<div class="col-md-2 m-0 p-0"><b><label>Timing : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.timing +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Training For :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.training_for +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Training Type : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.training_type +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Nomination From Office : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.nomination_office +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Last Nomination :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.lastnominne +'</p></div>';
                        html +='</div>';
                        html +='<div class="row mb-2">';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>Start Date : </label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.start_date +'</p></div>';
                            html +='<div class="col-md-2 m-0 p-0"><b><label>End Date :</label></b></div>';
                            html +='<div class="col-md-4 m-0 p-0"><p>'+ data.end_date +'</p></div>';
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
                          //  html += '<a href="{{URL::to('/')}}/user/agendaPDF?crt='+data.id+'" class="btn btn-xs btn-success mb-1 viewDetails" data-id="">Download PDF</a>';
                        html +='</div>';
                    html +='</div>';

                    $(".training-view-modal").html(html);
                    $(".crt_details").modal('show');
                }
            });
        }
        
        $(document).ready(function () {
			var yearId = '';
			
            $("#yearFromDb").on("change", function(){
				yearId = $(this).val();
				
				var route = '{{route('admin.trainings.getApproved')}}';
				
				
				
                $('#myTable').DataTable().destroy();
				$('#myTable').DataTable({
					processing: true,
					serverSide: true,
					iDisplayLength: 10,
					retrieve: true,
					dom: 'lfBrtip<"actions">',
					buttons: [
						{
							extend: 'csv',
							exportOptions: {
								columns: [ 1, 2, 3, 4, 5, 6, 7,8 ]

							}
						},
						{
							extend: 'pdf',
							exportOptions: {
								columns: [ 1, 2, 3, 4, 5, 6, 7,8 ]
							}
						},
						'colvis'
					],
                    "ajax":{
                        "url": route,
                        "dataType": "json",
                        "type": "POST",
                        "data":{ year_id:yearId,_token:"{{csrf_token()}}" }
                    },
					
					"columns": [
						
					    /*{data: "DT_RowIndex", name: 'DT_RowIndex'},*/
                        {data: "emp_id_actions", name: 'emp_id_actions'},
						{data: "emp_name_actions", name:'emp_name_actions'},
						{data: "emp_code", name: 'emp_code'},
						{data: "trainingcategory", name: 'trainingcategory'},
                        {data: "mode_of_training", name: 'mode_of_training'},
						{data: "title", name: 'title'},
						{data: "address", name: 'address'},
						{data: "parent_office_id", name: 'parent_office_id'},
						{data: "duration", name: 'duration'}, 
                        {data: "last_approval", name: 'last_approval'}, 
                        {data: "work_experiance", name: 'work_experiance'}, 
                        {data: "trainingtitle", name: 'trainingtitle'},
                        {data: "titleNomination", name: 'titleNomination'}, 
						{data: "actions", name: 'actions'}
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
            var route = '{{route('admin.trainings.getApproved')}}';
            //alert(route);
			
			 <?php foreach($year as $y){ ?>
                       var y = '{{$y->id}}';
			 <?php } ?>
			
            yearId = y;
			
            @if(request('show_deleted') == 1)
                route = '{{route('admin.trainings.getApproved',['show_deleted' => 1])}}';
            @endif
			
			$('#myTable').DataTable({
					processing: true,
					serverSide: true,
					iDisplayLength: 10,
					retrieve: true,
					dom: 'lfBrtip<"actions">',
					buttons: [
						{
							extend: 'csv',
							exportOptions: {
								columns: [ 1, 2, 3, 4, 5, 6, 7,8 ]

							}
						},
						{
							extend: 'pdf',
							exportOptions: {
								columns: [ 1, 2, 3, 4, 5, 6, 7,8 ]
							}
						},
						'colvis'
					],
                    "ajax":{
                        "url": route,
                        "dataType": "json",
                        "type": "POST",
                        "data":{ year_id:yearId,_token:"{{csrf_token()}}" }
                    },
					
					"columns": [
						/*{data: "crt_checkbox", name: 'crt_checkbox'},*/
						/*{data: "DT_RowIndex", name: 'DT_RowIndex'},*/
						{data:"emp_id_actions", name:'emp_id_actions'},
                        {data: "emp_name_actions", name:'emp_name_actions'},
						{data: "emp_code", name: 'emp_code'},
						{data: "trainingcategory", name: 'trainingcategory'},
                        {data: "mode_of_training", name: 'mode_of_training'},
						{data: "title", name: 'title'},
						//{data: "description", name: 'description'},
						{data: "address", name: 'address'},
						{data: "parent_office_id", name: 'parent_office_id'},
						{data: "duration", name: 'duration'},
                        {data: "last_approval", name: 'last_approval'},  
                        {data: "work_experiance", name: 'work_experiance'},  
						{data: "actions", name: 'actions'}
					],
					@if(request('show_deleted') != 1)
					columnDefs: [
						{"width": "5%", "targets": 0},
						{"className": "text-center", "targets": [0]}
					],
					@endif
                    columnDefs: [
						{"width": "auto", "targets": 0},
						{"className": "dg_dashboard_second_crt_user newuser", "targets": [0]},
						{"width": "auto", "targets": 1},
						{"className": "dg_dashboard_second_crt_user newuser", "targets": [1]}
					],
					createdRow: function (row, data, dataIndex) {
						$(row).attr('data-entry-id', data.id);
						
					
					}
                
				});
            
          
        });

    </script>


<div class="modal CustomModal show" id="CustomModal1" aria-modal="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title animated" id="modaltitle">Employee Details</h4>         
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>       
        <div class="modal-body">
			
			<div class="col-md-12 EmployeedetailModal">
				<div class="">
					 <table id="usertab" class="table table-hover table-bordered table-striped " style="width:100%">
									<thead>
										<tr>
                                            <th>Emp Code</th>
											<th>Name</th>
											<th>Email</th>
											<th>Division</th>
											
											<th>Designation</th>
											<th>State</th>
											<th>Functional Role</th>
											<!--<th>Reporting Manager</th>-->
										</tr>
									</thead>
									   <tbody>
										   
									 </tbody>
								</table>
			
				</div>
			</div>
			<div class="col-md-12 naccordion" id="accordion" >
                <div  class="myaccordion">
					<div class="card">
						<div class="card-header crt-heading" id="headingOne">
						  <h2 class="mb-0 collapseclick" data-url="2">
							<button class="d-flex align-items-center justify-content-between btn btn-link" data-toggle="collapse" data-target="#collapseOne1" aria-expanded="true" aria-controls="collapseOne1">
							  Classroom Training/Executive Briefings/Seminars/Webinars/Workshop/Induction Training 
							<!--  <span class="fa-stack fa-2x">
								<i class="fa fa-circle fa-stack-2x"></i>
								<i class="fa fa-plus fa-stack-1x fa-inverse"></i>
							  </span> -->
							</button>
						  </h2>
						</div>
						<div id="collapseOne1" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion" data-url2="1">
						  <div class="card-body">
						   <div class="col md-12">
								 <table id="" class="table table-hover table-bordered table-striped attended_training" >
									<thead>
										<tr>
											  <th>Track</th>
											  <th>Category</th>
											  <th>Title</th>
                                              <th>Types of Training </th>
                                              <th>Mode of Training</th>
											  <th>Schedule</th>
											  <th>Venue</th>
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


				<div  class="myaccordion">
					<div class="card">
						<div class="card-header el-heading" id="headingOne">
						  <h2 class="mb-0 collapseclick" data-url="1">
							<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
							  E-learning Courses
							 <!-- <span class="fa-stack fa-2x">
								<i class="fa fa-circle fa-stack-2x"></i>
								<i class="fa fa-plus fa-stack-1x fa-inverse"></i>
							  </span> -->
							</button>
						  </h2>
						</div>
						<div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion" data-url2="2">
						  <div class="card-body">
						   <div class="col md-12">
								 <table id="compcoursse" class="table table-hover table-bordered table-striped compcoursse newmytable" style="width:100%">
									<thead>
										<tr>
											  <th>Track</th>
											  <th>Category</th>
											  <th>Sub-Category</th>
											  <th>Level</th>
											<th>Course Title</th>
										</tr>
									</thead>
									   <tbody id="compcoursebody">
										   
									 </tbody>
								</table>
							</div>
						  </div>
						</div>
					  </div>
				</div>
			</div>
        </div>        
      </div>
    </div>
  </div>

<script>
$(document).ready(function(){
// $("#accordion").on("hide.bs.collapse show.bs.collapse", e => {
  //$(e.target)
    //.prev()
    //.find("i:last-child")
    //.toggleClass("fa-minus fa-plus");
//});
});
</script>
<script>
	function user(element) {
	var id=element.getAttribute("data_id");
    $.ajax({
                    url: 'completed/'+id,
                    type: "GET",
                    dataType: "json",
		
    success:function(data) {
		//$('.compcoursse tbody').parent().remove();
		
		 //$('.compcoursse').empty();
		 $('.compcoursse').DataTable().clear();
		 $('.attended_training').DataTable().clear();
  //$(".attended_training tbody").empty();
  $.each(data, function(stdkey, stdValue) {
	 
    $.each(stdValue[0], function(a, b) {
            if(b.crttype ==='CRT Training'){
                var crttype="Classroom Training";
            }else{
                    var crttype=b.crttype;
            }
      	if(stdkey == "attended_training"){
			$('.attended_training').DataTable().destroy();
		  	$(".attended_training tbody").append($('<tr>')
				.append($("<td>"+b.tname+"</td>"))
				.append($("<td>"+b.trainingcategory+"</td>"))
				.append($("<td>"+b.title+"</td>"))
                .append($("<td>"+crttype+"</td>"))
                .append($("<td>"+b.mode_of_training+"</td>"))
				.append($("<td>"+b.start_date+' to '+b.end_date+"</td>"))
				.append($("<td>"+b.venue+"</td>"))
			);
		  	
		   	$('.attended_training').DataTable({
				
               
                        	buttons: [
						{
							extend: 'csv',
							exportOptions: {
								columns: [ 1, 2, 3, 4, 5, 6,7 ]

							}
						},
						{
							extend: 'pdf',
							exportOptions: {
								columns: [ 1, 2, 3, 4, 5, 6,7]
							}
						},
						'colvis'
					],
                
                  columnDefs: [
                        { "width": "20%", "targets": 0 },       
                        { "width": "60px", "targets": [4] }
                        ],
				"columns": [
					{ "stdValue": "b.tname"},
					 { "stdValue": "b.trainingcategory"},
					 { "stdValue": "b.title"},
                     {"stdValue": "b.crttype"},
                     { "stdValue": "b.mode_of_training"},
					 { "stdValue": "b.start_date"},
					 { "stdValue": "b.venue"},
				]	 

        	});
	  }

	if(stdkey == "users"){
	    $("#usertab tbody").empty();
        $("#usertab tbody").append($('<tr>')
        .append($("<td>"+b.empcode+"</td>"))
        .append($("<td>"+b.first_name+"</td>"))
        .append($("<td>"+b.email+"</td>"))
		.append($("<td>"+b.divname+"</td>"))					   
        .append($("<td>"+b.dname+"</td>"))
        .append($("<td>"+b.sname+"</td>"))
        .append($("<td>"+b.rname+"</td>"))
        //.append($("<td>"+b.repname+"</td>"))
        )
     }

     if(stdkey == "completedcourse"){
		  //$("#compcoursse").remove();
		 // $("#compcoursebody").empty();
		   //$('.compcoursse').text('');
		$('.compcoursse').DataTable().destroy();
			 // $('.compcoursse tbody').remove();
		$(".compcoursse tbody").append($('<tr>')
			.append($("<td>"+b.tname+"</td>"))
			.append($("<td>"+b.cname+"</td>"))
			.append($("<td>"+b.scname+"</td>"))
			.append($("<td>"+b.cdname+"</td>"))
			.append($("<td>"+b.title+"</td>"))
		);
		$('.compcoursse').DataTable({
            //"processing": true,
            //"serverSide": false,
            //"dom":"10",
            //"searching":true,
             columnDefs: [
                        { "width": "30px", "targets": [0,1] },       
                        { "width": "40px", "targets": [4] }
                        ],
            "columns": [
				{ "stdValue": "b.tname"},
				{ "stdValue": "b.cname"},
				{ "stdValue": "b.scname"},
				{ "stdValue": "b.cdname"},
				{ "stdValue": "b.title"},
            ]	 

        });
		  
      }
    });
  });

  $("#CustomModal1").modal('show');
}
                });
		  }
	</script>
<script type="text/javascript">
    $(document).ready(function(){
        $('.button_display').hide();
    });
</script>
<script type="text/javascript">
$(document).ready(function(){
    $('#select_all').on('click',function(){
        if(this.checked){
            $('.checkbox').each(function(){
                this.checked = true;
                $('.button_display').show();
            });
        }else{
             $('.checkbox').each(function(){
                this.checked = false;
                $('.button_display').hide();
            });
        }
    });
    
    $('.checkbox').on('click',function(){
        if($('.checkbox:checked').length == $('.checkbox').length){
            $('#select_all').prop('checked',true);
            
        }else{
            $('#select_all').prop('checked',false);
            
        }
    });

});
</script>

<script>
function checkdata(element) {
    var id=element.getAttribute("data_id2");
        if($(".checkbox").prop('checked') == true){
            $('.button_display').show();
        }else{
            $('.button_display').hide();
        }
}
</script>
@endpush