  @extends('backend.layouts.app')
@section('title', __('Send Mail To HOG').' | '.app_name())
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
          <h3 class="page-title d-inline text-center">To send mail regarding non participants in Daily Webinar </h3><br/>
            <h4 class="page-title d-inline">List of SIOs</h4>
            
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
								<th>HOG Name</th>
                                <th>Designation</th>
								<th>Email</th>
								<th>State</th>
                                <th >Send Email</th>
                                <th colspan="2">Last Email Send On</th>
                                
                            </tr>
                            </thead>
                            <tbody class="noExl">
                            	<?php $i=1; ?>
                            	@foreach($hqhog as $hod)
                            	<?php 
	                            
	                            	$last = DB::table('webinar_mail_history')->where('hog_code',$hod->empcode)->orderBy('id','desc')->limit('1')->first();
									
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
                            		<td>{{$hod->state}}</td>
                            		
                            		<td >
                            			<a href="#" data-toggle="modal" data-element="{{$hod->empcode}}" data-element2="{{$hod->designationid}}" data-element3="{{$hod->state_id}}" onclick="javascript: onmailsend(this)" data-target="#myModal" class="btn btn-info">Send Email</a>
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
		  <form action="{{url('user/webinar-statehog-mail-send')}}" method="post" >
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
                    Dear Sir/Ma'am,
                </p>
                <p>
                   Kindly find below the list of  officers in the level of scientist-D to Scientist-F , who are yet to deliver technical lectures through NIC's in-house Webinar platform from your State. It is  requested to kindly motivate/guide/encourage those who have not yet participated, to kindly register for Webinar sessions.

                </p>
			
                <table class="table table-hover table-bordered table-striped no-footer" id="tabid">
                    <thead>



                    <tr><th rowspan="2">S.No</th> <th rowspan="2">Emp Name</th><th rowspan="2">Emp Code</th> <th rowspan="2">Designation</th><th rowspan="2">Email</th><th rowspan="2">Place of Posting</th></tr>





                    </thead>
                    <tbody id="mailbody">
                    <div id="wait" style="display:none;top:30%;position:absolute; left:50%;"><img style="width: 200px !important;height: 200px;margin: 0px;" src='{{asset('email/loa-gif.gif')}}' /> </div>
                        <div  class="mailbody"></div>
                    </tbody>
                </table>
                <br>
                
		  	</div>
            <input type="hidden" name="hogempcode" id="hogempcode" class="form-control">
            <input type="hidden" name="designationid" id="designationid" class="form-control">
            <input type="hidden" name="hodcode" id="hodcode" class="form-control">
			 <input type="hidden" name="stateid" id="stateid" class="form-control">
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
	onmailsend = function(element) {
      debugger;
	 
        $("#wait").css("display", "block");
				var hogempcode = $(element).attr('data-element');
				var designationid = $(element).attr('data-element2');
				var stateid = $(element).attr('data-element3');
				
				 $("#tabid > tbody").empty();
                  $('#email').empty();
				$.ajax({
					url: 'send-state-mail-webinar-data/hq-ajax/'+hogempcode,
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
                                    $('#email').val(val.hogemail);
									 $('#cc').val('rkpathak@nic.in,g.thakur@nic.in');
									 
									$('#hogempcode').val(val.hogcode);
									$('#stateid').val(val.stateid);
                                   // $('#cc').val(val.hog_email);
                                   tbody = '';
                                    
                                   tbody = '';
                                   tbody += '<tr><td>'+val.srno+'</td><td>'+val.name+'</td><td>'+val.emp_code+'</td><td>'+val.designation+'</td><td>'+val.email+'</td><td>'+val.placeofposting+'</td></tr>';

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