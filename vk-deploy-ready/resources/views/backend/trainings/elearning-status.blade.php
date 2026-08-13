@extends('backend.layouts.app')
@section('title', __('labels.backend.elearningstatus.title').' | '.app_name())
@section('content')
@push('after-styles')
<link rel="stylesheet" type="text/css" href="{{asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css')}}">
 <link rel="stylesheet" href="{{asset('css/jquery-ui.css')}}">
 <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.css')}}">
  <link rel="stylesheet" href="{{asset('css/jquery.timepicker.min.css')}}">

<style>
.fonts{
	    font-family: -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif,"Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol" !important;
}	

</style>
@endpush

<div class="card">
	@if(session()->has('message'))
    <div class="alert alert-success">
        {{ session()->get('message') }}
    </div>
    @endif
    <div class="card-header">
        <h3 class="page-title d-inline">User Details</h3>
        
    </div>
    <div class="card-body">
        <div class="row"> 
            <div class="col-12">
                 <div class="col fonts" id="tabs">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-expanded="true"><i class="fas fa-user"></i> @lang('labels.backend.access.users.tabs.titles.overview')</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#history" role="tab" aria-controls="overview" aria-expanded="true"><i class="fas fa-book"></i> E-learning Courses</a>
                    </li>
					
                </ul>

                <div class="tab-content">
                    <div class="tab-pane" id="overview" role="tabpanel" aria-expanded="true">
						<div class="table-responsive">
        					<table class="table table-hover">
								@foreach($userdetails as $u)
            					<tbody>
									<tr>
                						<th>Full Name</th>
                						<td>{{$u->first_name}} {{$u->last_name}}</td>
            						</tr>
									<tr>
										<th>E-mail</th>
										<td>{{$u->email}}</td>
									</tr>
									<tr>
										<th>Emp.Code</th>
										<td>{{$u->emp_code}}</td>
									</tr>
								</tbody>
								@endforeach
							</table>
    					</div>
                    </div><!--tab-->
                </div><!--tab-content-->
                <div class="tab-content">
                    <div class="tab-pane" id="history" role="tabpanel" aria-expanded="true">
						<div class="row"> 
            			<div class="col-12">
						<div class="">
                        <table class="table table-bordered table-stripe categorymyTable" style="width:100%;">
                        <thead style="width: 100% !important;">
                            <tr>
								<th>S.No.</th>
                                <th>Category</th>
								<th>Sub Category</th>
                                <th>Course Name</th>
								<th>Difficulty</th>
								<th>Action</th>
							</tr>
                        </thead>
					    <tbody id="training_attended_tbody">
					    	
					    </tbody>
                    </table>
						</div>
							</div>
							</div>
                    </div><!--tab-->
                </div><!--tab-content-->
				
            </div><!--col-->
            </div>
        </div>
    </div>
</div>


<!-- Courses Name Modal Popup -->
  <div class="modal CustomModal" id="CoursesModal">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Lesson Details  </h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>        
        <div class="modal-body">
			<div class="table-responsive">
				<div class="extend"></div>
				<div class="lesson"></div>
				<div class="test"></div>
				
    		</div>  
        </div>        
      </div>
    </div>
  </div>

<!-- Modal -->
<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      
      <div class="modal-body">
        <div aria-labelledby="swal2-title" aria-describedby="swal2-content" class="swal2-popup swal2-modal swal2-show" tabindex="-1" role="dialog" aria-live="assertive" aria-modal="true" style="display: flex;"><div class="swal2-header"><ul class="swal2-progresssteps" style="display: none;"></ul><div class="swal2-icon swal2-error" style="display: none;"><span class="swal2-x-mark"><span class="swal2-x-mark-line-left"></span><span class="swal2-x-mark-line-right"></span></span></div><div class="swal2-icon swal2-question" style="display: none;"><span class="swal2-icon-text">?</span></div><div class="swal2-icon swal2-warning swal2-animate-warning-icon" style="display: flex;"><span class="swal2-icon-text">!</span></div><div class="swal2-icon swal2-info" style="display: none;"><span class="swal2-icon-text">i</span></div><div class="swal2-icon swal2-success" style="display: none;"><div class="swal2-success-circular-line-left" style="background-color: rgb(255, 255, 255);"></div><span class="swal2-success-line-tip"></span> <span class="swal2-success-line-long"></span><div class="swal2-success-ring"></div> <div class="swal2-success-fix" style="background-color: rgb(255, 255, 255);"></div><div class="swal2-success-circular-line-right" style="background-color: rgb(255, 255, 255);"></div></div><img class="swal2-image" style="display: none;"><h2 class="swal2-title" id="swal2-title">Are you sure?</h2><button type="button" class="swal2-close" style="display: none;">×</button></div><div class="swal2-content"><div id="swal2-content" style="display: none;"></div><input class="swal2-input" style="display: none;"><input type="file" class="swal2-file" style="display: none;"><div class="swal2-range" style="display: none;"><input type="range"><output></output></div><select class="swal2-select" style="display: none;"></select><div class="swal2-radio" style="display: none;"></div><label for="swal2-checkbox" class="swal2-checkbox" style="display: none;"><input type="checkbox"></label><textarea class="swal2-textarea" style="display: none;"></textarea><div class="swal2-validationerror" id="swal2-validationerror" style="display: none;"></div></div><div class="swal2-actions" style="display: flex;"><div class="testid"></div><button type="button" class="swal2-cancel swal2-styled" aria-label="" style="display: inline-block;" data-dismiss="modal">Cancel</button></div><div class="swal2-footer" style="display: none;"></div></div>
      </div>
      
    </div>

  </div>
</div>

<!-- Modal -->
<div id="lessonmyModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      
      <div class="modal-body">
        <div aria-labelledby="swal2-title" aria-describedby="swal2-content" class="swal2-popup swal2-modal swal2-show" tabindex="-1" role="dialog" aria-live="assertive" aria-modal="true" style="display: flex;"><div class="swal2-header"><ul class="swal2-progresssteps" style="display: none;"></ul><div class="swal2-icon swal2-error" style="display: none;"><span class="swal2-x-mark"><span class="swal2-x-mark-line-left"></span><span class="swal2-x-mark-line-right"></span></span></div><div class="swal2-icon swal2-question" style="display: none;"><span class="swal2-icon-text">?</span></div><div class="swal2-icon swal2-warning swal2-animate-warning-icon" style="display: flex;"><span class="swal2-icon-text">!</span></div><div class="swal2-icon swal2-info" style="display: none;"><span class="swal2-icon-text">i</span></div><div class="swal2-icon swal2-success" style="display: none;"><div class="swal2-success-circular-line-left" style="background-color: rgb(255, 255, 255);"></div><span class="swal2-success-line-tip"></span> <span class="swal2-success-line-long"></span><div class="swal2-success-ring"></div> <div class="swal2-success-fix" style="background-color: rgb(255, 255, 255);"></div><div class="swal2-success-circular-line-right" style="background-color: rgb(255, 255, 255);"></div></div><img class="swal2-image" style="display: none;"><h2 class="swal2-title" id="swal2-title">Are you sure?</h2><button type="button" class="swal2-close" style="display: none;">×</button></div><div class="swal2-content"><div id="swal2-content" style="display: none;"></div><input class="swal2-input" style="display: none;"><input type="file" class="swal2-file" style="display: none;"><div class="swal2-range" style="display: none;"><input type="range"><output></output></div><select class="swal2-select" style="display: none;"></select><div class="swal2-radio" style="display: none;"></div><label for="swal2-checkbox" class="swal2-checkbox" style="display: none;"><input type="checkbox"></label><textarea class="swal2-textarea" style="display: none;"></textarea><div class="swal2-validationerror" id="swal2-validationerror" style="display: none;"></div></div><div class="swal2-actions" style="display: flex;"><div class="lessonid"></div><button type="button" class="swal2-cancel swal2-styled" aria-label="" style="display: inline-block;" data-dismiss="modal">Cancel</button></div><div class="swal2-footer" style="display: none;"></div></div>
      </div>
      
    </div>

  </div>
</div>

<!-- Modal -->
<div id="extenddateModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      
      <div class="modal-body">
        <div aria-labelledby="swal2-title" aria-describedby="swal2-content" class="swal2-popup swal2-modal swal2-show" tabindex="-1" role="dialog" aria-live="assertive" aria-modal="true" style="display: flex;"><div class="swal2-header"><ul class="swal2-progresssteps" style="display: none;"></ul><div class="swal2-icon swal2-error" style="display: none;"><span class="swal2-x-mark"><span class="swal2-x-mark-line-left"></span><span class="swal2-x-mark-line-right"></span></span></div><div class="swal2-icon swal2-question" style="display: none;"><span class="swal2-icon-text">?</span></div><div class="swal2-icon swal2-warning swal2-animate-warning-icon" style="display: flex;"><span class="swal2-icon-text">!</span></div><div class="swal2-icon swal2-info" style="display: none;"><span class="swal2-icon-text">i</span></div><div class="swal2-icon swal2-success" style="display: none;"><div class="swal2-success-circular-line-left" style="background-color: rgb(255, 255, 255);"></div><span class="swal2-success-line-tip"></span> <span class="swal2-success-line-long"></span><div class="swal2-success-ring"></div> <div class="swal2-success-fix" style="background-color: rgb(255, 255, 255);"></div><div class="swal2-success-circular-line-right" style="background-color: rgb(255, 255, 255);"></div></div><img class="swal2-image" style="display: none;"><h2 class="swal2-title" id="swal2-title">Are you sure?</h2><button type="button" class="swal2-close" style="display: none;">×</button></div><div class="swal2-content"><div id="swal2-content" style="display: none;"></div><input class="swal2-input" style="display: none;"><input type="file" class="swal2-file" style="display: none;"><div class="swal2-range" style="display: none;"><input type="range"><output></output></div><select class="swal2-select" style="display: none;"></select><div class="swal2-radio" style="display: none;"></div><label for="swal2-checkbox" class="swal2-checkbox" style="display: none;"><input type="checkbox"></label><textarea class="swal2-textarea" style="display: none;"></textarea><div class="swal2-validationerror" id="swal2-validationerror" style="display: none;"></div></div><div class="swal2-actions" style="display: flex;"><div class="extendid"></div><button type="button" class="swal2-cancel swal2-styled" aria-label="" style="display: inline-block;" data-dismiss="modal">Cancel</button></div><div class="swal2-footer" style="display: none;"></div></div>
      </div>
      
    </div>

  </div>
</div>
@endsection

@push('after-scripts')


<script>
$(document).ready(function() {	
$( function() {
    $( "#tabs" ).tabs();
	$( "#tabs2" ).tabs();
  } );
} );	
</script>	
<script>
	function lessonpopup(element) {
	$('.lesson').empty();
	$('.test').empty();
	$('.extend').empty();	
	
      var APP_URL = {!! json_encode(url('/')) !!};
	  var url_route = APP_URL+"/user/get-lesson-test";

            var userid=element.getAttribute("data_id");
            var courseid=element.getAttribute("id");
			$.ajax({
					url:url_route,
					dataType: "json",
					type: "POST",
                    data:{ userid:userid,courseid:courseid,_token:"{{csrf_token()}}" },
					complete: function (response) {
						var data = JSON.parse(response.responseText);
						var data2 = JSON.parse(response.responseText);
        				var data3 = JSON.parse(response.responseText);
						
						var thead = '',  tbody = '';
							//for (var key in data[0]) {
								thead += '<tr><th>S.No.</th><th>Lesson Title</th><th>Lesson Passing Score</th><th>Lesson Attempt</th><th>Lesson User Score</th><th>Lesson User Attempt</th><tr>';
							//}
							if(data.data.length>0){
							$.each(data.data, function (i, d) {
								tbody += '<tr><td>' + d.sno + '</td><td>' + d.title + '</td><td>' + d.passingscore + '</td><td>' + d.allowedattempt + '</td><td>' + d.userscore + '</td><td>' + d.userattempt + '</td></tr>';
								$('.lessonid').empty();
								$(".lessonid").append($('<form method="post" action="../lesson-attempt" ><input type="hidden" name="lessonid" value="'+d.lessonid+'"/><input type="hidden" name="userid" value="'+d.userid+'"/><input type="submit" value="Reset" class="swal2-confirm swal2-styled"><input type="hidden" name="_token" value="'+d.lessonsession+'"/></form>'));
							});
							}else{
								tbody += '<tr><td colspan="6" style="text-align:center;">No data available in table</td></tr>';
							}
						
        $(".lesson").append($('<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>'));	
						
						var thead = '',  tbody = '';
							//for (var key in data[0]) {
								thead += '<tr><th>S.No.</th><th>Test Title</th><th>Test Passing Score</th><th>Test Attempt</th><th>Test User Score</th><th>Test User Attempt</th><tr>';
							//}
							if(data2.data2.length>0){
							$.each(data2.data2, function (i, b) {
								tbody += '<tr><td>' + b.testsno + '</td><td>' + b.testtitle + '</td><td>' + b.testscore + '</td><td>' + b.testallowedattempt + '</td><td>' + b.testuserscore + '</td><td>' + b.testuserattempt + '</td></tr>';
								$('.testid').empty();
								$(".testid").append($('<form method="post" action="../test-attempt" ><input type="hidden" name="testid" value="'+b.testid+'"/><input type="hidden" name="userid" value="'+b.userid+'"/><input type="submit" value="Reset" class="swal2-confirm swal2-styled"><input type="hidden" name="_token" value="'+b.session+'"/></form>'));	
								
							});
							}else{
								tbody += '<tr><td colspan="6" style="text-align:center;">No data available in table</td></tr>';
							}
				
        $(".test").append($('<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>'));	
						
						var thead = '',  tbody = '';
							thead += '<tr><th>S.No.</th><th> Course Name</th><th> Previous Date</th><th>Action</th><tr>';
							
							if(data3.data3.length>0){
							$.each(data3.data3, function (i, z) {
								tbody += '<tr><td>' + z.sno + '</td><td>' + z.title + '</td><td>' + z.previousdate + '</td><td>' + z.action + '</td></tr>';
								$('.extendid').empty();
								$(".extendid").append($('<form method="post" action="../extend-attempt" ><input type="hidden" name="extendid" value="'+z.id+'"/><input type="hidden" name="end_date" id="extenddate"/><input type="submit" value="Update" class="swal2-confirm swal2-styled"><input type="hidden" name="_token" value="'+z.session+'"/></form>'));
							});
							}else{
								tbody += '<tr><td colspan="4" style="text-align:center;">No data available in table</td></tr>';
							}
						
        $(".extend").append($('<table class="table table-hover nowrap table-bordered table-striped no-footer">' + thead + tbody + '</table>'));	
						
		}
			});			
        $("#CoursesModal").modal('show');
    }
</script>
<script>
	$(document).on('click', '.form-control.date', function(e){
	 $('#end_date').datepicker({
            autoclose: true,
            dateFormat: "{{ config('app.date_format_js') }}"
       
});	
});	
</script>
<script>
	// Get value on button click and show alert
    function extendupdate(element){
		
        var str = $("#end_date").val();
		if(str==""){
			alert("Please select date");
		}else{
			$("#extenddate").val(str)
			$("#extenddateModal").modal('show');
		}
        
    }

</script>
<script>
$(document).ready(function() {
	var APP_URL = {!! json_encode(url('/')) !!};
	var url_route = APP_URL+"/user/elearning-user-details-list";
	var userid = '{{$userid}}';

	$.ajax({
				 url: url_route,
				 type: "POST",
				 dataType: 'json',
				 data:{ userid:userid,_token:"{{csrf_token()}}" },
				 success: function(response){
					 var resultData = response.data;

					 //alert(response);
					 var bodyData = '';
					 var i=1;
                    if(resultData.length>0){ 
    					$.each(resultData,function(index,row){

    						bodyData+="<tr>"

    						bodyData+="<td>"+ i++ +"</td><td>"+row.category+"</td><td>"+row.subcategory+"</td><td>"+row.course+"</td><td>"+row.difficulty+"</td><td>"+row.action+"</td>";
    						bodyData+="</tr>";
    					})
                    }else{
                        bodyData+="<tr>"

                            bodyData+="<td colspan='6' style='text-align:center'>No data available in table</td>";
                            bodyData+="</tr>";
                    }
					$("#training_attended_tbody").append(bodyData);
				 }
			});
	
    
} );

</script>

@endpush