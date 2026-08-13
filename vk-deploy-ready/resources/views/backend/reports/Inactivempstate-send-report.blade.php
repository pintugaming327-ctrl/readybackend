@extends('backend.layouts.app')
@section('title', __('Send Mail To State HoG').' | '.app_name())
@section('content')
@push('after-style')
<style>
p{
    color:black;
}
</style>
@endpush

<?php use App\Models\Userdetail; ?>
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">State HoG Mail</h3>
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
                    
                    <div class="table-responsive">
                        
						<table id="table2excel" class="table table-bordered table-striped display " width="100%">
                            <thead>
                            <tr>
								<th>Sr. No.</th>
								<th>State</th>
                                <th >Hog</th>
                                <th >Send Email</th>
                                <th colspan="4">Last Email Send On</th>
                                                        </tr>
                            </thead>
                            <tbody class="noExl">
                            	<?php $i=1; ?>
                            	@foreach($statesio as $send)
                            	<?php 
	                            	$admin_model = new Userdetail(); 
	                        
                                    $last = DB::table('sio_inactive_mail_history')->where('empcode',$send->emp_code)->orderBy('id','desc')->limit('1')->first();
                                    if($last==""){
                                        $created_at="";
                                    }else{
                                        $created_at = $last->created_at;
                                    }
                                ?>

                            	<tr>
                            		<td>{{$i}}</td>
                            		<td>{{$send->state}}</td>
                            		<td>{{$send->employee_name}}</td>
                            		<td >
                            			<a href="#" data-toggle="modal" data-element="{{$send->state_id}}"  data-element1="{{$send->emp_code}}"  onclick="javascript: oncourse_count_click(this)" data-target="#myModal" class="btn btn-info">Send Email</a>
                            		</td>       
                                    <td colspan="4">{{$created_at}}</td>
                            	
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
		  <form action="{{url('user/state-inactiveemp-mail-send')}}" method="post" >
		  	 <div class="form-group">
		  		<label>To</label>
		  		<input type="text" name="email[]" id="email" placeholder="SIO Email" class="form-control">
		  	</div>
		  	<div class="form-group">
		  		<label>CC</label>
		  		<input type="text" name="cc[]" id="cc" placeholder="CC Email" class="form-control">
		  	</div>
		  	<div class="form-group">
		  		<label>Subject</label>
		  		<input type="text" name="subject" id="subject" placeholder="Subject" class="form-control">
		  	</div> 
		  	<div class="form-group">
		  		<label>Mail Body</label>
                    <p><b> This mail is being sent with the approval of HoG(Training).</b></p><br>
                     <p>
                   As you are aware that VidyaKosh is an eLearning initiative of NIC, for providing anywhere and anytime learning to the learner by providing a rich set of courses and facilitates efficient administration of self- learning for all our officials. It is one more step in the same direction to complement the existing services in enhancing knowledge and skills of our officers.
It is encouraging to see many of NIC officers are accessing these courses and learning new technologies but the speed with, IT Industry is growing, it is important for all to keep in pace. 

                </p>
				<p>As per the data available on VidyaKosh portal,below mentioned officers posted in your division/state, have <b>not completed any course </b> in the year 2021.</p>
                <table class="table table-hover table-bordered table-striped no-footer" id="tabid">
                    <thead>
					
					
					
                        <tr><th rowspan="2">S.No</th><th rowspan="2">Emp Code</th> <th rowspan="2">Emp Name</th> <th rowspan="2">Designation</th><th rowspan="2">Email</th></tr>
                        
                    </thead>
                    <tbody id="mailbody">
                        <div id="wait" style="display:none;top:30%;position:absolute; left:50%;"><img style="width: 200px !important;height: 200px;margin: 0px;" src='{{asset('email/loa-gif.gif')}}' /> </div>
                        <div  class="mailbody"></div>
                    </tbody>
                </table>
                <br>
                  <p style="color:#000;">In view of above, you are requested to review the progress of the officers working with you and motivate them to complete all assigned courses by 15th January 2022. Mandatory courses under MDP have already been assigned to the officers and officers can self enroll TDP courses. List of mandatory courses under TDP and MDP are already available on VidyaKosh portal under eLearning courses. </p>
                <p>The details of the mandatory courses to be completed by NIC Officers are given below:</p>
                <table class="table table-hover table-bordered table-striped no-footer">
                    <thead>
                       <tr style="text-align: center;"><th rowspan="3">S.No</th><th rowspan="3">Designation</th> <th colspan="4" style="text-align:centre">Mandatory Courses</th></tr>
                    <tr style="text-align: center;"><th colspan="2">TDP</th><th rowspan="2">MDP</th><th rowspan="2">TOTAL</th></tr>
                    <tr style="text-align: center;"><th>General</th><th>As per work area</th></tr>
                    </thead>

                    <!-- id="mailbodydesi" -->
                    <tbody >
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
                            <td>10</td>
                           
                            <td>14</td>
                        </tr>
                       
                    </tbody>
                </table>
                <br>
                <p>
                    The URL for accessing VidyaKosh courses is <a href="https://vidyakosh.nic.in" target="_blank">https://vidyakosh.nic.in.</a>
                    In case of any query or support, you may contact 011-24305939 or drop email at vidya.kosh@nic.in

                </p>
                
                
		  	</div>
            <input type="hidden" name="stateid" id="stateid" class="form-control">
            <input type="hidden" name="stateuserid" id="stateuserid" class="form-control">
            <input type="hidden" name="sioempcode" id="sioempcode" class="form-control">
			 <input type="hidden" name="hogcode" id="hogcode" class="form-control">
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
        debugger;
           $("#wait").css("display", "block");
                var state_id = $(element).attr('data-element');
				 var hogcode = $(element).attr('data-element1');
				// var user_id = $(element).attr('data-element2');
				// var emp_code = $(element).attr('data-element3');
				//$("#tabid > tbody").remove();
                 $("#tabid > tbody").empty();
                  $("#email").empty();
                  $("#cc").empty();
                  $("#subject").empty();

				$.ajax({
					url: 'send-mail-data/state-inactiveuser-ajax/'+state_id+'/'+hogcode,
					type: "GET",
					dataType: "json",
					before_send: function (){
						$('.modal-body').html('Please wait...');
                        $('#tabid > tbody').html('Please wait...');
                       
					},
					success:function(data) {
                          $("#wait").css("display", "none");
                       //  
                        // 
                        $('#tableId').empty();
                       
						$.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                                if(stdkey=="state_user"){
                                      $('#email').val(val.hog_email);
									$('#hogcode').val(val.hogcode);
                                    $('#cc').val(val.statecordinator);
									var totmandatorytdpcourse=val.tdp_mandatory_courses_compl +val.tdp_mandatory_courses_asperworkarea_compl;
								var totalmandatory=val.tdp_mandatory_courses_compl + val.tdp_mandatory_courses_asperworkarea_compl + val.mdp_mandatory_courses_compl;
								var othercourses=val.totalcourses-totalmandatory;
                                   tbody = '';
                                  


                                       tbody += '<tr><td>'+val.srno+'</td><td>'+val.emp_code+'</td><td>'+val.name+'</td><td>'+val.designation+'</td><td>'+val.emails+'</td></tr>';
                                    
                                    $('#mailbody').append(tbody);
                                    $('#stateid').val(val.stateid);
									
                                    $('#subject').val(val.subject);
                                   
                                }/*if(stdkey=="mdp_state_desi"){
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