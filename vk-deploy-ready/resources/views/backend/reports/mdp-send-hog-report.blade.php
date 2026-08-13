  @extends('backend.layouts.app')
@section('title', __('Send Mail To HOG').' | '.app_name())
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
            <h3 class="page-title d-inline">HOG Send Mail</h3>
            
	        @if (\Session::has('success'))
			    <div class="alert alert-success">
			        <ul style="margin-bottom: 0rem;list-style-type:none;">
			            <li>{!! \Session::get('success') !!}</li>
			        </ul>
			    </div>
			@endif
			@if (\Session::has('error'))
			    <div class="alert alert-danger">
			        <ul style="margin-bottom: 0rem;list-style-type:none;">
			            <li>{!! \Session::get('error') !!}</li>
			        </ul>
			    </div>
			@endif
		</div>
		
        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                    
                    <div class="table-responsive" style="overflow:auto;height:800px">
                        
						<table id="table2excel" class="table table-bordered table-striped display " width="100%">
                            <thead>
                            <tr>
								<th>@lang('labels.general.sr_no')</th>
								<th>Emp Code</th>
								<th>Name</th>
								
								<th colspan="2">Designation</th>
								<th colspan="2">Email</th>
                                <th colspan="3">Send Email</th>
                                <th colspan="2">Last Email Send On</th>
                                
                            </tr>
                            </thead>
                            <tbody class="noExl">
                            	<?php $i=1; ?>
                            	@foreach($hqhog as $hog)
                            	<?php 
	                            	$admin_model = new Userdetail(); 
	                            	$data = $admin_model->hogreportinguser($hog->empcode);
	                            	$last = DB::table('hog_mail_history')->where('hog_id',$hog->userid)->orderBy('id','desc')->limit('1')->first();
	                            	if($last==""){
	                            		$created_at="";
	                            	}else{
	                            		$created_at = $last->created_at;
	                            	}
                                ?>

                            	<tr>
                            		<td>{{$i}}</td>
                            		<td>{{$hog->empcode}}</td>
                            		<td>{{$hog->fullname}}</td>
                            		
                            		<td colspan="2">{{$hog->designation}}</td>
									<td colspan="2">{{$hog->email}}</td>
                            		<td colspan="3">
                            			<a href="#" data-toggle="modal" data-element="{{$hog->empcode}}" data-element2="{{$hog->designationid}}" onclick="javascript: oncourse_count_click(this)" data-target="#myModal" class="btn btn-info">Send Email</a>
                            		</td>
                            		<td colspan="2" style="color: green">{{$created_at}}</td>
                                    <thead>
                            			<tr>
                            				<th rowspan="2" colspan="2"></th>
                            				<th rowspan="2">@lang('labels.general.sr_no')</th>
                            				<th rowspan="2">Emp Code</th>
                            				<th rowspan="2">Emp Name</th>
                            				<th rowspan="2">Designation</th>
											<th rowspan="2">Email</th>
                            				<th colspan="6">Mandatory Course</th>
                            			
                            			</tr>
                                         <tr style="font-weight: bold;">
                            <td colspan="2">TDP</td><td colspan="2">MDP</td><td colspan="2">Total</td>
                           
                        </tr>
                            		</thead>
                            		<tbody>
                            			<?php $j=1; ?>
                            			@if(count($data)>0)
                            			@foreach($data as $d)
                            			<tr>
                            				<td colspan="2"></td>
                            				<td>{{$j}}</td>
                            				<td>{{$d->empcode}}</td>
                            				<td>{{$d->fullname}}</td>
											<td>{{$d->designation}}</td>
                                            <td>{{$d->email}}</td>
                            				
                            				<?php


								
                            				$allocated = $admin_model->mdpallocated($d->designation);
                            			
                                             $tdpallocated = $admin_model->tdp_allocated($d->designation);
                                             $totalallocated=$allocated +$tdpallocated;
                                           
                            				?>
                                            <td colspan="2">{{$tdpallocated}}</td>
                            				<td colspan="2">{{$allocated}}</td>
                                            <td colspan="2">{{$totalallocated}}</td>


                                           


                            			</tr>
                            			<?php $j++ ?>
                            			@endforeach                           			
                            			@else
                            			<tr><td colspan="2"></td><td colspan="14" class="text-center" style="color: red;text-transform: uppercase;"><b>Data Not Found</b></td></tr>
                            			@endif
                            		</tbody>
                                    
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
		  <form action="{{url('user/hog-mail-send')}}" method="post" >
		  	<div class="form-group">
		  		<label>To</label>
		  		<input type="email" name="email" id="email" placeholder="Email" class="form-control">
		  	</div>
		  	<div class="form-group">
		  		<label>CC</label>
		  		<input type="text" name="cc" id="hogemail" placeholder="CC Email" class="form-control">
		  	</div>
		  	<div class="form-group">
		  		<label>Subject</label>
		  		<input type="text" name="subject" id="subject" placeholder="Subject" class="form-control">
		  	</div>
		  	<div class="form-group">
		  		<label>Mail Body</label>
                    <p><b> This mail is being sent with the approval of HOG(Training).</b></p><br>
                    <P style="color:#000;">Dear Sir/Madam,<br><br>
                    This is in continuation of email sent by HOD(Training Division) on 10th November 2022  to all NIC Officers regarding completion of mandatory VidyaKosh courses. As per the data available on VidyaKosh portal, the details of the <b>Vidyakosh TDP/MDP Courses</b> completed by NIC S&T Officers posted in  <b>your Group </b> are given below:</P>
					<div style="width:100%;overflow-x: auto;">
                <table class="table table-hover table-bordered table-striped no-footer" id="tabid">
                    <thead>
                        <tr><th rowspan="2">S.No</th><th rowspan="2">Emp Code</th> <th rowspan="2">Emp Name</th><th rowspan="2">Designation</th><th rowspan="2">Email</th> <th colspan="3">Total no. of Mandatory Courses to be Completed</th><th colspan="3">Total no. of TDP Courses Completed</th><th colspan="3">Total no. of MDP Courses Completed</th><th rowspan="2">Total no. of TDP and MDP Courses Completed</th><th colspan="3">Total no. of Mandatory Courses Inprogress</th></tr>
                        <tr>
						<td>TDP</td><td>MDP</td><td>Total</td>
                            <td>Mandatory</td><td>Optional</td><td>Total</td>
							<td>Mandatory</td><td>Optional</td><td>Total</td>
                            <td>TDP</td><td>MDP</td><td>Total</td>

                        </tr>
                    </thead>
                    <tbody id="mailbody">
                         <div id="wait" style="display:none;top:30%;position:absolute; left:50%;"><img style="width: 200px !important;height: 200px;margin: 0px;" src='{{asset('email/loa-gif.gif')}}' /> </div>
                        <div  class="mailbody"></div>
                    </tbody>
                </table>
											</div>
                <br>
                <p style="color:#000;">In view of above, you are requested to review the progress of the officers working with you and motivate them to complete all assigned courses by 31st December, 2021. Mandatory courses under MDP have already been assigned to the officers and officers can self enroll TDP courses. List of mandatory courses under TDP and MDP are already available on VidyaKosh portal under eLearning courses. </p>
                <p>The details of the mandatory courses to be completed by NIC Officers are given below:</p>
                <table class="table table-hover table-bordered table-striped no-footer">
                    <thead style="text-align: center;">
                        <tr><th rowspan="3">S.No</th><th rowspan="3">Designation</th> <th colspan="4" style="text-align:centre">Mandatory Courses</th></tr>
                    <tr><th colspan="2">TDP</th><th rowspan="2">MDP</th><th rowspan="2">TOTAL</th></tr>
                    <tr><th>General</th><th>As per <br/>work area</th></tr>
                  </thead>

                  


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
                            <td>10</td>
                           
                            <td>14</td>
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
                    <!-- <tbody >
                        <tr>
                            <td>1</td>
                            <td>Up to Scientist-E</td>
                            <td>
                            	<ol>
                            		<li>Personal Development Curriculum</li>
                            		<li>Emotional Intelligence</li>
                            		<li>Communication Curriculum</li>
                            		<li>Communication Essentials</li>
                            	</ol>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Scientist-F</td>
                            <td>
                            	<ol>
	                            	<li>Workplace Management</li>
	                            	<li>Team Management</li>
	                            	<li>Agile Methodology</li>
	                            	<li>Leadership Foundation</li>
	                            	<li>Improving Leadership Skills</li>
	                            	<li>Personal Development Curriculum</li>
	                            	<li>Emotional Intelligence</li>
	                            	<li>Communication Curriculum</li>
	                            	<li>Communication Essentials</li>
                            	</ol>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Scientist-G </td>
                            <td>
                            	<ol>
                            		<li>Workplace Management</li>
                            		<li>Improving Leadership Skills</li>
                            	</ol>
                            </td>
                        </tr>
                    </tbody> -->
                </table>
                <br>
                <p>
                    The URL for accessing VidyaKosh courses is <a href="https://vidyakosh.nic.in" target="_blank">https://vidyakosh.nic.in.</a>
                    In case of any query or support, you may contact 011-24305939 or drop email at vidya.kosh@nic.in

                </p>
                
                
		  	</div>
            <input type="hidden" name="hogempcode" id="hogempcode" class="form-control">
            <input type="hidden" name="designationid" id="designationid" class="form-control">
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

				var hogempcode = $(element).attr('data-element');
				var designationid = $(element).attr('data-element2');
				$("#tabid > tbody").empty();
                  $('#email').empty();
				$.ajax({
					url: 'send-mail-hog-reporting-data/state-ajax/'+hogempcode+'/'+designationid,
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
                            	if(stdkey=="statedata"){
                                    $('#email').val(val.hodemail);
                            		$('#subject').val(val.hodsubject);
                                    $('#hogemail').val(val.hogrepemail);
                                    $('#hogempcode').val(val.hogempcode);
                                    $('#designationid').val(val.designationid);
                            	}if(stdkey=="state_user"){
                                    
                                   tbody = '';
                                    tbody += '<tr><td>'+val.srno+'</td><td>'+val.emp_code+'</td><td>'+val.name+'</td><td>'+val.designation+'</td><td>'+val.emails+'</td><td>'+val.tdpallocated+'</td><td>'+val.allocated+'</td><td>'+val.totalallocated+'</td><td>'+val.desigwisetdpcompleted+'</td><td>'+val.othertdpcourses+'</td><td>'+val.tdptotalcompcurrentyrar+'</td><td>'+val.desigwisecompleted+'</td><td>'+val.othermdpcourses+'</td><td>'+val.mdptotalcompcurrentyrar+'</td><td>'+val.totaltdpandmdp+'</td><td>'+val.desigwiseinprogresstdp+'</td><td>'+val.desigwiseinprogress+'</td><td>'+val.totalprogress+'</td></tr>';
                                    $('#mailbody').append(tbody);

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