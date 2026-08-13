  @extends('backend.layouts.app')
@section('title', __('Send Mail To HOD').' | '.app_name())
@section('content')
<!-- @push('after-style') -->

<!-- @endpush -->



<?php use App\Models\Userdetail; ?>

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
        <li class="performance_li"> <a href="{{ route('admin.trainings.mdp-send-hod-reports.2024')  }}" class="performance_a  ">2024</a> </li>       
                <li class="performance_li"> <a href="{{ route('admin.trainings.mdp-send-hod-reports.2023')  }}" class="performance_a  ">2023</a> </li>
                <li class="performance_li">
            <a href="{{route('admin.trainings.mdp-send-hod-report')}}" class="performance_a active">2022</a></li>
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
	                            	$admin_model = new Userdetail(); 
	                            	$data = $admin_model->reportinguser($hod->empcode);
								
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
		  <form action="{{url('user/hqhod-mail-send')}}" method="post" >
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
                     <p><b> This mail is being sent with the approval of HOG(Training).</b></p><br>
                     <p>
                     This is in continuation of email dated 10th November 2022 sent to all the NIC Officers regarding providing a rich set of new courses under TDP (for the Year 2022) under the option  <b>'Mandatory Courses'</b> and <b>'Mandatory - as per Work Area'</b>. It is encouraging to see that many of the NIC officers are accessing these courses and learning new technologies, but the speed with which the IT Industry is growing, it is important for all of us to keep pace with the latest trends. The peer index report which is part of this mail, indicates the active participation from all the NIC officers.
                    </p>
				<p>As per the data available on VidyaKosh portal, active participation of the officers (posted in your Division) with respect to other colleagues is given below:</p>
                <table class="table table-hover table-bordered table-striped no-footer" id="tabid">
                    <thead>



                    <tr><th rowspan="2">S.No</th><th rowspan="2">Emp Code</th> <th rowspan="2">Emp Name</th> <th rowspan="2">Designation</th><th rowspan="2">Email</th><th colspan="2" >Mandatory Courses Completed</th><th rowspan="2" >Other Courses Completed</th><th rowspan="2">Total No. of Courses Completed</th><th colspan="3">Average no. of Courses Completed by NIC Officers</th></tr>
                        <tr><th>TDP</th><th>MDP</th><th>*State Peer index</th><th>**National Peer index</th></tr>





                    </thead>
                    <tbody id="mailbody">
                    <div id="wait" style="display:none;top:30%;position:absolute; left:50%;"><img style="width: 200px !important;height: 200px;margin: 0px;" src='{{asset('email/loa-gif.gif')}}' /> </div>
                        <div  class="mailbody"></div>
                    </tbody>
                </table>
                <br>
                <p style="color:#000;"><b>The mandatory courses under MDP have already been assigned to the officers and they can self-enroll themselves for TDP courses. List of Mandatory Courses under TDP and MDP are already available on VidyaKosh portal under eLearning Courses>>Mandatory Courses.</b></p>
                <p>Details of the mandatory courses to be completed by NIC Officers are given below:</p>
                <table class="table table-hover table-bordered table-striped no-footer">
                    <thead>
                        <tr><th rowspan="3">S.No</th><th rowspan="3">Designation</th> <th colspan="4" style="text-align:centre">Mandatory Courses</th></tr>
                    <tr><th colspan="2">TDP</th><th rowspan="2">MDP</th><th rowspan="2">TOTAL</th></tr>
                    <tr><th>General</th><th>As per Work Area</th></tr>
                  </thead>

                    <!-- id="mailbodydesi" -->
                    <tbody>
                    	<tr>
                            <td>1</td>
                            <td>Up to Scientist-E</td>
                            <td>4</td>
                            <td>5</td>
                            <td>1</td>                           
                            <td>10</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Scientist-F</td>
                            <td>4</td>
                            <td>0</td>
                            <td>1</td>
                            <td>5</td>
                        </tr>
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
					url: 'send-mail-reporting-data/state-ajax/'+hodempcode,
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
                                   tbody += '<tr><td>'+val.srno+'</td><td>'+val.emp_code+'</td><td>'+val.name+'</td><td>'+val.designation+'</td><td>'+val.emails+'</td><td>'+totmandatorytdpcourse+'</td><td>'+val.mdp_mandatory_courses_compl+'</td><td>'+othercourses+'</td><td>'+val.totalcourses+'</td><td>'+val.statepeerindexvalue+'</td><td>'+val.nationalpeerindexvalue+'</td></tr>';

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