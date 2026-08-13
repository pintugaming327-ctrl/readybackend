@extends('backend.layouts.app')
@section('title', __('Send Mail To HOD').' | '.app_name())
@section('content')
{{-- @push('after-style') --}}
<style>
p{
    color:black;
}
.table-bordered thead th, .table-bordered thead td {
    border-bottom-width: 2px;
    text-align: center;
}

.performance_ul {
  list-style-type: none;
  margin-bottom: 10px;
  padding: 0;
  overflow: hidden;
  background-color: #e9e9e9;
}

.performance_li {
  float: left;
}

.performance_li .performance_a {
  display: block;
  color: #333333;
  text-align: center;
  padding: 10px;
  text-decoration: none;
  margin: 2px
}
a.performance_a.active {
   color: white;
    background-color: red;
}
a.performance_a {
    border: 1px solid #c5c5c5;
    background: #f6f6f6;
    font-weight: normal;
    color: #454545;
    text-align: center;
}
</style>
{{-- @endpush --}}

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
            <ul class="performance_ul">        
            <li class="performance_li"> <a href="{{ route('admin.trainings.mdp-send-hod-reports.2024')  }}" class="performance_a  active">2024</a> </li>
                <li class="performance_li"> <a href="{{ route('admin.trainings.mdp-send-hod-reports.2023')  }}" class="performance_a  ">2023</a> </li>
                <li class="performance_li">
            <a href="{{route('admin.trainings.mdp-send-hod-report')}}" class="performance_a ">2022</a></li>
            </ul>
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
	                            	$last = DB::table('hod_mail_history')->where('hod_id',$hod->empcode)->orderBy('id','desc')->limit('1')->first();
									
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
		  <form action="{{url('user/hqhod-mail-send-2024')}}" method="post" >
		  	<div class="form-group">
		  		<label>To</label>
		  		<input type="email" name="email" id="email" placeholder="Email" class="form-control">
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
                     <p><b> This mail is being sent with the approval of HOG(Training).</b></p><br>
                     
                     <p>
                        This is in continuation of emails being sent from time to time to all the NIC Officers regarding publishing of new set of courses on Vidyakosh platform under the MDP and TDP (for the Year 2024-25) under the option <strong>'Mandatory Courses' and 'Courses for Selection'</strong>. It is encouraging to see that many of the NIC officers are accessing these courses and learning new technologies. But looking at the speed with which IT Industry is growing, it is important for all of us to keep pace with the latest trends and enroll oneself for as many courses as possible.</p>
               <p>As per the data available on VidyaKosh portal, active participation of the officers (posted in your Division/State), is as under:</p>
               <table class="table table-hover table-bordered table-striped no-footer" id="tabid">
                    <thead>

                        <tr><th rowspan="3">S.No</th>
                            <th rowspan="3">Emp Code</th> 
                            <th rowspan="3">Emp Name</th> 
                            <th rowspan="3">Designation</th>
                            <th rowspan="3">Email</th>                        
                            <th colspan="4" >Mandatory Courses Completed</th>
                            <th rowspan="3" >Total Mandatory Courses Completed</th>
                            <th rowspan="3" >Mandatory Courses Completed (Duration in Minutes)</th>
                            <th rowspan="3" >Other Courses Completed</th>
                            <th rowspan="3">Total Courses Completed</th>                        
                        </tr>
                            <tr><th colspan="2">TDP</th><th colspan="2">MDP</th></tr>
                            <tr><th>Part I <br>Mandatory Courses</th><th>Part II <br>Course for Selection</th>
                                <th>Part I<br>Mandatory Courses</th><th>Part II<br> Courses for Selection</th>   
                            </tr>

                        </thead>
                    <tbody id="mailbody">
                        <div id="wait" style="display:none;top:30%;position:absolute; left:50%;"><img style="width: 200px !important;height: 200px;margin: 0px;" src='{{asset('email/loa-gif.gif')}}' /> </div>
                        <div  class="mailbody"></div>
                    </tbody>
                </table>
                <br>
                <p>In view of the numerous requests received by the Training Division for an extension of the deadline to complete the Vidyakosh Courses, it has been decided to extend the deadline for completion of the mandatory Vidyakosh Courses to <strong>31st May 2025.</strong>
                You are requested to review the progress of the officers working in your State/Division and encourage them to complete the mandatory courses within the extended timeline.</p>
               
                
                <p><strong>Officers can self-enroll themselves for the mandatory courses under MDP and TDP. List of Mandatory Courses under MDP and TDP are already available on VidyaKosh portal under eLearning Courses>>Mandatory Courses.</strong></p>
            <p>Details of the mandatory courses to be completed by NIC Officers are given below:</p>
                <table class="table table-hover table-bordered table-striped no-footer">
                    <thead>
                        <tr><th rowspan="3">S.No</th><th rowspan="3">Designation</th> 
                        <th colspan="2">TDP</th><th colspan="2">MDP</th>
                        </tr>
                    <tr>
                        </tr>

                        <tr><th>Part I <br>Mandatory Courses </th><th>Part II <br>Course for Selection(Minimum Learning Hours)</th>
                                <th>Part I<br>Mandatory Courses(Minimum Learning Hours)</th><th>Part II<br> Courses for Selection(Minimum Learning Hours)</th>   
                            </tr>
                  </thead>

                    <!-- id="mailbodydesi" -->
                    <tbody>
                    	<tr>
                            <td>1</td>
                            <td>Scientist-D to Scientist-F </td>
                            <td>37</td>
                            <td>23</td>
                            <td>17</td> 
                            <td>23</td>                          
                         
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Scientific/Technical Assistant-A to Scientist-C  </td>
                            <td>37</td>
                            <td>53</td>
                            <td>10</td>
                            <td>--</td>
                      
                        </tr>
                
                    </tbody>
                </table>
                <br>
            <p>The URL for accessing VidyaKosh courses is https://vidyakosh.nic.in. In case of any query or support, you may please contact 011-24305939 or drop an email at vidya.kosh@nic.in.</p></div>
            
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
                  var APP_URL = {!! json_encode(url('/')) !!};
                var url = "{{ route('admin.trainings.state-mail-reporting-data-2024',':hodempcode') }}";
                url = url.replace(':hodempcode', hodempcode);

				$.ajax({
					url: url,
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
							       tbody = '';
                                    
                                   tbody = '';
                                //    tbody += '<tr><td>'+val.srno+'</td><td>'+val.emp_code+'</td><td>'+val.name+'</td><td>'+val.designation+'</td><td>'+val.emails+'</td><td>'+val.tdp_mandatory_courses_compl+'</td><td>'+val.tdp_mandatory_courses_asperworkarea_compl+'</td><td>'+val.mdp_mandatory_courses_compl+'</td><td>'+val.mdp_mandatory_sel_courses_compl+'</td><td>'+val.videominutes+'</td><td>'+val.other_courses_completed+'</td><td>'+val.totalcourses+'</td></tr>';
                                   tbody += '<tr><td>'+val.srno+'</td><td>'+val.emp_code+'</td><td>'+val.name+'</td><td>'+val.designation+'</td><td>'+val.emails+'</td><td>'+val.tdp_mandatory_courses_compl+'</td><td>'+val.tdp_mandatory_courses_asperworkarea_compl+'</td><td>'+val.mdp_mandatory_courses_compl+'</td><td>'+val.mdp_mandatory_sel_courses_compl+'</td><td>'+val.total_mandatory_courses+'</td><td>'+val.videominutes+'</td><td>'+val.other_courses_completed+'</td><td>'+val.totalcourses+'</td></tr>';
                                   
                                   $('#subject').val(val.subject);
                                    $('#mailbody').append(tbody);
                                }
                                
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