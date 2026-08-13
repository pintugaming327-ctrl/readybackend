  @extends('backend.layouts.app')
@section('title', __('Send Mail To HOD').' | '.app_name())
@section('content')
@push('after-style')
<style>
p{
    color:black;
}
.table-bordered thead th, .table-bordered thead td {
    border-bottom-width: 2px;
    text-align: center;
}
</style>
@endpush

<?php use App\Models\Userdetail; ?>
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">HOD Send Mail</h3>
            
	        @if (\Session::has('success'))
			    <div class="alert alert-success">
			        <ul style="margin-bottom: 0rem;list-style-type:none;">
			            <li>{!! \Session::get('success') !!}</li>
			        </ul>
			    </div>
			@endif
		</div>
		
        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                    
                    <div class="table-responsive" style="overflow:auto;height:700px">
                        
						<table id="table2excel" class="table table-bordered table-striped display " width="100%">
                            <thead>
                            <tr>
								<th>@lang('labels.general.sr_no')</th>
								<th>Emp Code</th>
								<th>HoD Name</th>
                                <th>Designation</th>
								<th>Email</th>
						
                                <th>HoG Emp Code</th>
                                <th>HoG Name</th>
                                <th >HoG Email</th>
                                <th >Send Email</th>
                                <th colspan="2">Last Email Send On</th>
                                
                            </tr>
                            </thead>
                            <tbody class="noExl">
                            	<?php $i=1; ?>
                            	@foreach($hqhod as $hod)
                            	<?php 
	                            	$admin_model = new Userdetail(); 
	                            	$data = $admin_model->reportinguser($hod->empcode);
								
	                            	$last = DB::table('inactive_hod_mail_history')->where('hod_id',$hod->empcode)->orderBy('id','desc')->limit('1')->first();
									
	                            	if($last==""){
	                            		$created_at="";
	                            	}else{
	                            		$created_at = $last->created_at;
	                            	}
                                ?>

                            	<tr>
                            		<td>{{$i}}</td>
                            		<td>{{$hod->empcode}}</td>
                            		<td>{{$hod->fullname}}</td>
                                    <td>{{$hod->designation}}</td>
                            		<td>{{$hod->email}}</td>
                            		
                            		<td>{{$hod->hogempcode}}</td>
                            		<td >{{$hod->hogname}}</td>
                            		<td >{{$hod->hog_email}}</td>
                            		<td >
                            			<a href="#" data-toggle="modal" data-element="{{$hod->empcode}}" data-element2="{{$hod->designationid}}" onclick="javascript: oncourse_count_click(this)" data-target="#myModal" class="btn btn-info">Send Email</a>
                            		</td>
                            		<td colspan="2">{{$created_at}}</td>
                                   
                            		
                            	</tr>
                            	<?php $i++; ?>
                            	@endforeach
                            </tbody>
                        </table>
					</div>
                </div>
            </div>
        </div>
    </div>
<!-- The Modal -->
<div class="modal " id="myModal">
	<div class="modal-dialog modal-lg">
	  <div class="modal-content">
	  
		<!-- Modal Header -->
		<div class="modal-header">
		  <h4 class="modal-title">Send Mail</h4>
		  <button type="button" class="close" data-dismiss="modal">&times;</button>
		</div>
		
		<!-- Modal body -->
		<div class="modal-body">
		  <form action="{{url('user/hqhod-inactive-emp-send')}}" method="post" >
		  	<div class="form-group">
		  		<label>To</label>
		  		<input type="email" name="email" id="email" placeholder="Email" class="form-control">
		  	</div>
		  	<div class="form-group">
		  		<label>CC</label>
                  <input type="text" name="cc[]" id="cc" placeholder="CC Email" class="form-control">
		  		<!-- <input type="email" name="cc" id="hogemail" placeholder="CC Email" class="form-control"> -->
		  	</div>
		  	<div class="form-group">
		  		<label>Subject</label>
		  		<input type="text" name="subject" id="subject" placeholder="Subject" class="form-control">
		  	</div>
		  	<div class="form-group">
		  		<label>Mail Body</label>
                     <p><b>This mail is being sent with the approval of HOG(Training).</b></p><br>
                     <p>
                   As you are aware that VidyaKosh is an eLearning initiative of NIC, for providing anywhere and anytime learning to the learner by providing a rich set of courses and facilitates efficient administration of self- learning for all our officials. It is one more step in the same direction to complement the existing services in enhancing knowledge and skills of our officers.
It is encouraging to see many of NIC officers are accessing these courses and learning new technologies but the speed with, IT Industry is growing, it is important for all to keep in pace. 

                </p>
				<p>As per the data available on VidyaKosh portal,below mentioned officers posted in your division/state, have <b>not completed any course </b> in the year 2021.</p>
                <table class="table table-hover table-bordered table-striped no-footer" id="tabid" >
                    <thead>



                    <tr><th rowspan="2">S.No</th><th rowspan="2">Emp Code</th> <th rowspan="2">Emp Name</th> <th rowspan="2">Designation</th><th rowspan="2">Email</th></tr>





                    </thead>
                    <tbody id="mailbody">
                    <div id="wait" style="display:none;top:30%;position:absolute; left:50%;"><img style="width: 200px !important;height: 200px;margin: 0px;" src='{{asset('email/loa-gif.gif')}}' /> </div>
                        <div  class="mailbody"></div>
                    </tbody>
                </table>
                <br>
                <p style="color:#000;">In view of above, you are requested to review the progress of the officers working with you and motivate them to complete all assigned courses by 31st December, 2021. Mandatory courses under MDP have already been assigned to the officers and TDP courses officers can self enroll these courses.List of mandatory courses under TDP and MDP are already available on VidyaKosh portal.The details of the mandatory courses to be completed by NIC Officers are given below:</p>
                <table class="table table-hover table-bordered table-striped no-footer">
                    <thead>
                        <tr><th rowspan="3">S.No</th><th rowspan="3">Designation</th> <th colspan="4" style="text-align:centre">Mandatory Courses</th></tr>
                    <tr><th colspan="2">TDP</th><th rowspan="2">MDP</th><th rowspan="2">TOTAL</th></tr>
                    <tr><th>General</th><th>As per work area</th></tr>
                  </thead>

                    <!-- id="mailbodydesi" -->
                    <tbody>
                    	<tr>
                            <td>1</td>
                            <td>Up to Scientist-E</td>
                             <td>4</td>
                              <td>4</td>
                            <td>4</td>
                           
                            <td>12</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Scientist-F</td>
                             <td>4</td>
                             <td>0</td>
                            <td>9</td>
                           
                            <td>13</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Scientist-G</td>
                            <td>0</td>
                            <td>0</td>
                            <td>2</td>
                            <td>2</td>
                        </tr>
                    </tbody>
                </table>
                <br>
                <p>
                    The URL for accessing VidyaKosh courses is <a href="https://vidyakosh.nic.in" target="_blank">https://vidyakosh.nic.in.</a>
                    In case of any query or support, you may contact 011-24305939 or drop email at vidya.kosh@nic.in

                </p>
                
                
		  	</div>
            <input type="hidden" name="hodempcode" id="hodempcode" class="form-control">
            <input type="hidden" name="designationid" id="designationid" class="form-control">
            <input type="hidden" name="hodcode" id="hodcode" class="form-control">
		  	@csrf
		  	<div class="form-group">
		  		<input type="submit" name="" value="Send" class="btn btn-info">
		  	</div>
		  </form>
		</div>
		
		<!-- Modal footer -->
		<div class="modal-footer">
		  <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
		</div>
		
	  </div>
	</div>
</div>
@endsection
@push('after-scripts')


<script type="text/javascript">
$(document).ready(function () {	
	oncourse_count_click = function(element) {
      
        $("#wait").css("display", "block");
				var hodempcode = $(element).attr('data-element');
				var designationid = $(element).attr('data-element2');
				 $("#tabid > tbody").empty();
                  $('#email').empty();
				$.ajax({
					url: 'send-inactive-emp-mail-data/state-ajax/'+hodempcode,
					type: "GET",
					dataType: "json",
					before_send: function (){
						$('.modal-body').html('Please wait...');
					},
					success:function(data) {
                        $("#wait").css("display", "none");
                        $('#mailbody').empty();
						$.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                            	if(stdkey=="state_user"){
                                    $('#email').val(val.hod_email);
									$('#hodcode').val(val.hodcode);
                                    $('#cc').val(val.hog_email);






                                    
									var totmandatorytdpcourse=val.tdp_mandatory_courses_compl +val.tdp_mandatory_courses_asperworkarea_compl;
								var totalmandatory=val.tdp_mandatory_courses_compl + val.tdp_mandatory_courses_asperworkarea_compl + val.mdp_mandatory_courses_compl;
								var othercourses=val.totalcourses-totalmandatory;
                                   tbody = '';
                                    
                                   tbody = '';
                                   tbody += '<tr><td>'+val.srno+'</td><td>'+val.emp_code+'</td><td>'+val.name+'</td><td>'+val.designation+'</td><td>'+val.emails+'</td></tr>';

                                   $('#subject').val(val.subject);
                                    $('#mailbody').append(tbody);
                                }
                                /*if(stdkey=="mdp_state_desi"){
                                    tbody = '';
                                    
                                    tbody += '<tr><td>'+val.srno+'</td><td>'+val.designation+'</td><td>'+val.allocated+'</td></tr>';
                                    
                                    $('#mailbodydesi').append(tbody);
                                }*/
                            });
                        });
					}
				});
	        }
});	        
</script>
<script type="text/javascript" href="{{asset('tabletoexcel/FileSaver.min.js')}}"></script>
<script type="text/javascript" href="{{asset('tabletoexcel/xlsx.core.min.js')}}"></script>
<script type="text/javascript" href="https://unpkg.com/tableexport@5.2.0/dist/js/tableexport.min.js"></script>


@endpush