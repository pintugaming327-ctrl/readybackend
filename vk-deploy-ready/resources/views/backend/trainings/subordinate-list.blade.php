@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('Nomination List | '.app_name())

@push('after-styles')

<link rel="stylesheet" href="{{asset('assets/css/main.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/jquery-ui.css')}}">
@endpush
@push('after-styles')
    <style>
 #loader {
            border: 12px solid #f3f3f3;
            border-radius: 50%;
            border-top: 12px solid #444444;
            width: 70px;
            height: 70px;
            animation: spin 1s linear infinite;
        }
          
        @keyframes spin {
            100% {
                transform: rotate(360deg);
            }
        }
          
        .center {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            right: 0;
            margin: auto;
        }
        .trend-badge-2 {
            top: -10px;
            left: -52px;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            position: absolute;
            padding: 40px 40px 12px;
            -webkit-transform: rotate(-45deg);
            transform: rotate(-45deg);
            background-color: #ff5a00;
        }

        .progress {
            background-color: #b6b9bb;
            height: 2em;
            font-weight: bold;
            font-size: 0.8rem;
            text-align: center; 
        }
 
        .best-course-pic {
            background-color: #333333;
            background-position: center;
            background-size: cover;
            height: 150px;
            width: 100%;
            background-repeat: no-repeat;
        }
        body,li,a,h6,span,h4{
          font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }


    </style>
@endpush
@section('content')
<body>
    
@if (\Session::has('message'))
<input type="hidden" onclick='onclick' id="returnval" value={!! \Session::get('message') !!}>     
@endif



<div class="alert alert-success" role="alert" style="display:none">
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
    <span class="successText"></span>
</div>
<div class="alert alert-danger" role="alert" style="display:none">
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
    <span class="errorText"></span>
</div>
<div class="card">
    <div class="card-header">
    <h3 class="page-title d-inline">Subordinate Nomination List</h3>
    
    
    <div>
           <p style="color:#000">
                <?php  if ( !empty($crt_name->title) && !empty($crt_name->start_date)  && !empty($crt_name->end_date) ) { ?> 
                <b>Training Name  :</b> {{$crt_name->title}}<br/>
                <?php $duration=date("d-m-Y", strtotime($crt_name->start_date)) . ' to ' . date("d-m-Y", strtotime($crt_name->end_date)); ?>
                <b>Training Duration  :</b> {{$duration}}<br/>

                @if($crt_name->last_approval == "" || $crt_name->last_approval == "0000-00-00 00:00:00") 
                @else
                <b>Last Date of Approval :</b> {{date("d-m-Y", strtotime($crt_name->last_approval))}}                
                @endif
            <?php }?>
            @if(strtotime($crt_name->last_approval) >= strtotime(date('d-m-Y')))
            @php $approval = ""; @endphp
            @else
            @php $approval = "(Approval Date Expired)"; @endphp
            @endif
            </p>
            
               
            </div> 		
    </div> 
    
    <div class="tracks" style="margin: 10px;">
	  	<ul>
          <li tab="pending"><a class="pending" href="#pending">Pending List</a></li>
	    	<li tab="approved"><a class="approved" href="#approved">Approved List</a></li>
	    	<li tab="rejected"><a class="rejected" href="#rejected">Rejected List</a></li>
	    </ul>
	    <div class="tabContainer">
        <div id="loader" class="center"></div>   
    		<div id="pending"  class="tabtrackContent">
                 <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                            
                                <div class="table-responsive">
                                    <table id="pendingTable"
                                        class="table table-bordered table-striped ">
                                        <thead>
                                            <tr>
                                           
                                            <th>@lang('labels.general.sr_no')</th>
                                                    <th>Emp Code</th>
                                                    <th>Employee Name</th>
                                                    <th>Email</th>
                                                    <th>Designation</th>
                                                    <th>Place Of Posting</th>
                                                    <th>State</th>
                                                    <th>Work Experience</th>
                                                    
                                                  <th>@lang('strings.backend.general.actions')<br/>  <span style="color: red;font-size: smaller;">{{$approval}}</span></th>
                                                      
                                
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
    		<div id="approved"  class="tabtrackContent">
                    <div class="card-body">
                       <div class="row">
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table id="approvedTable"
                                        class="table table-bordered table-striped ">
                                        <thead>
                                        <tr>
                                            <th>@lang('labels.general.sr_no')</th>
                                            <th>Empcode</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Designation</th>    
                                            <th>Place of posting </th>
                                            <th>State</th>

                                                    </tr>
                                                    </thead>
                                                    <tbody> 
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                </div>
                            

                               
</div>    		</div>
            <div id="rejected"  class="tabtrackContent">     
              <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table id="rejectedTable"
                                        class="table table-bordered table-striped ">
                                        <thead>
                                        <tr>
                                            <th>@lang('labels.general.sr_no')</th>
                                            <th>Rejected Date</th>
                                            <th>Empcode</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Designation</th>    
                                            <th>State </th>
                                            <th>Place of posting</th>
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
    	</div>			
	</div>    
</div>  


<div class="modal CustomModal show" id="CustomModal1" aria-modal="true">
    <div class="modal-dialog modal-lg">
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
			<div class="col-md-12">
            <div id="accordion" class="myaccordion">
					<div class="card">
						<div class="card-header" id="headingOne">
						  <h2 class="mb-0 collapseclick" data-url="1">
							<button class="d-flex align-items-center justify-content-between btn btn-link" data-toggle="collapse" data-target="#collapseOne1" aria-expanded="true" aria-controls="collapseOne">
                TRAININGS / EXECUTIVE BRIEFINGS / SEMINARS
							
							</button>
						  </h2>
						</div>
						<div id="collapseOne1" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion" data-url2="1">

                          <div class="card-body">
                            
						   <div class="col md-12">
                  <div>
                      <span><b>ATTENDED TRAININGS: <span class="tAll"></span></b></span>
                      <br>
                      <span class="training"></span> 
                  </div>
								 <table id="" class="table table-hover table-bordered table-striped attended_training" style="width:100%">
									<thead>
										<tr>
											  <th>Track</th>
											  <th>Category</th>
											  <th>Training Type</th>
											  <th>Title</th>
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
				<div id="accordion" class="myaccordion">
					<div class="card">
						<div class="card-header" id="headingOne">
						  <h2 class="mb-0 collapseclick" data-url="2">
							<button class="d-flex align-items-center justify-content-between btn btn-link" data-toggle="collapse" data-target="#collapseOne2" aria-expanded="true" aria-controls="collapseOne">
                E-LEARNING COURSES
      							</button>
						  </h2>
						</div>
						<div id="collapseOne2" class="collapse " aria-labelledby="headingOne" data-parent="#accordion" data-url2="2">
                        
						  <div class="card-body">
                        
						   <div class="col md-12">
                           <div>
                                <span><b>COMPLETED COURSES: <span class="cAll"></span></b></span>
                                <br>
                                <span class="courses"></span> 
                            </div>
               
								 <table id="compcoursse" class="table table-hover table-bordered table-striped compcoursse newmytable" style="width:100%">
									<thead>
										<tr>
											  <th>Track</th>
											  <th>Category</th>
											  <th>Sub-Category</th>
                        <th>Course Title</th>
											  <th>Level</th>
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


</body>

<script src="{{asset('assets/js/jquery-ui.js')}}"></script>
<script src="{{asset('assets/js/jquery-1.12.4.js')}}"></script>
 <!-----------------
     * 
     * Pending List Tab
     * 
     ---------------------->
    
    <!-----------------
     * 
     * Pending List Tab
     * 
     ---------------------->
    
<script>
        $(window ).on( "load", filterTable('pending'));

  	$( function() {
    	$( ".tracks" ).tabs();
    	openParentTab();

  	});
	function openParentTab() {
  		locationHash = location.hash.substring( 1 );
		// Check if we have an location Hash
        

	  	if (locationHash) {
	    // Check if the location hash exsist.
	    var hash = jQuery('#'+locationHash);
      
			if (hash.length) {
		      	// Check of the location Hash is inside a tab.
		      	if (hash.closest(".tabContent").length) {
		        	// Grab the index number of the parent tab so we can activate it

		        	var tabNumber = hash.closest(".tabContent").index();

		        	jQuery(".tabs.fix").tabs({ active: tabNumber });
                  
		        	// Not need but this puts the focus on the selected hash
		        	hash.get(0).scrollIntoView();
		        	setTimeout(function() {
		          		hash.get(0).scrollIntoView();
		        	},0);
		      	}
		    }
	  	}
	}
    $('.approved').click(function(){
        showLoader();
        filterTable('approved');
    });
    $('.pending').click(function(){
        showLoader();
        filterTable('pending');
    });
    $('.rejected').click(function(){
        showLoader();
        filterTable('rejected');
    });
    // $("#yearFromDb").on("change", function(){
	// 	var tab=$('.tracks').find('.ui-state-active').attr('tab');
    //     filterTable(tab);
    // });
    function filterTable(fTable){
       // var yearId=$('#yearFromDb').val();
        //var APP_URL = '{!! json_encode(url('/')) !!}';
        var route;
        var tab;
        var crtId = '{{$_GET["crt"]}}';
        var en_crtId='{{base64_encode($_GET["crt"])}}';
        var sendData;

        if(fTable=='approved'){
            tab=1;
             route = "{{route('admin.trainings.approved_training_ajax_list')}}";
             /**@abstract
              * approved_nomination_training_ajax_list/approved_training_ajax_list new link
              */
              sendData={approved_id:en_crtId,_token:"{{csrf_token()}}"};


        }
        else if(fTable=='pending'){
            tab=3;
             route = "{{route('admin.trainings.getApprovedRO')}}";
            sendData={crtId:crtId,_token:"{{csrf_token()}}" };

        }
        else if(fTable=='rejected'){
            tab=2;
            
            sendData={reject_id:en_crtId,_token:"{{csrf_token()}}"};


             route = "{{route('admin.trainings.rejected_training_ajax_list')}}";

        }

        $.ajax({
            url: route,
            type: "POST",
            dataType: "json",
            data: sendData,
            success:function(data) {
                    var tableHtml = '';
                    var newtbl='#'+fTable+'Table';
                    var myTable = $(newtbl).DataTable();
                    myTable.clear();
                    console.log(newtbl);
                    console.log(data.data);
                    if(data.data.length==0){
                            $('#selectid').hide();
                    }


                    $.each(data.data, function(key, val) {     
                     if(fTable=='pending'){
                        myTable.row.add( [
                            (key + 1),
                            val.emp_code,
                            val.emp_name_actions,
                            val.email,
                            val.d_name,
                            val.place_of_posting,
                            val.state,
                            val.work_experiance,
                                val.actions
                         ]);
                        }else 
                        if(fTable=='approved'){

                            myTable.row.add( [
                            (key + 1),
                            val.empcode,
                            val.fullname,
                            val.email,
                            val.designation,
                            val.place_of_posting,
                            val.state,
                            val.mobile,
                            val.reporting_name,
                            val.reporting_email,
                            // val.reporting_designation,
                            // val.reporting_mobile,
                            // val.reporting_ip,
                            val.hod_name,
                            val.hod_email,
                            // val.hod_designation,
                            // val.hod_mobile,
                            // val.hod_ip,
                            val.hog_name,
                            val.hog_email,
                            val.workex_text_content, 
                            val.docs//,
                          //  val.actions
                         ]);
                         
                        }
                        else{

                            myTable.row.add( [
                            (key + 1),
                            val.recieved_date,
                            val.empcode,
                            val.fullname,
                            val.email,
                            val.designation,
                            val.state,
                            val.place_of_posting,
                            val.actions
                         ]);
                        }
                    });
                   
                    $(newtbl+' tbody').html('');
                    myTable.draw();
                    hideLoader();
                    

      

                        }
                    });
                    


            
    }
        
    </script>  

@endsection
<?php
$param1 = 1;
$param2 = 0;
if (isset($_GET['p']) && strip_tags($_GET['p']) != "") {
    $p = explode(",", strip_tags($_GET['p']));
    $param1 = $p[0];
    $param2 = $p[1];
}
$filter = $param1 . "," . $param2;
?>


@push('after-scripts')
<script>
  

document.onreadystatechange = function() {
            if (document.readyState !== "complete") {
               document.querySelector(
                 ".tabContainer").style.visibility = "hidden";
                document.querySelector(
                  "#loader").style.visibility = "visible";
            } else {
                document.querySelector(
                  "#loader").style.visibility = "hidden";
                document.querySelector(
                 ".tabContainer").style.visibility = "visible";
            }
        };
        function showLoader(){
       //   document.querySelector(
        //        ".tabContainer").style.visibility = "hidden";
                document.querySelector(
                  "#loader").style.visibility = "visible";
        }
        function  hideLoader(){
            document.querySelector(
                  "#loader").style.visibility = "hidden";
              // document.querySelector(
                // ".tabContainer").style.visibility = "visible";
        }
</script>

<script>
    $('.attended_training').DataTable({
                    processing: true,
                serverSide: false,
                    iDisplayLength: 10,
                    retrieve: true,
             //       dom: 'lfBrtip<"actions">',
					//lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
					buttons: [
						{
							extend: 'csv',
							exportOptions: {
								columns: [ 0,1, 2, 3,4,5]

							}
						},
						{
							extend: 'pdf',
							exportOptions: {
								columns: [ 0,1, 2, 3,4,5 ]
							}
						},
						'colvis'
					],columnDefs: [
                    {"width": "10%", "targets": 0},
                    ]

         });  
    $('.compcoursse').DataTable({
                    processing: true,
                serverSide: false,
                    iDisplayLength: 10,
                    retrieve: true,
                  //  dom: 'lfBrtip<"actions">',
					//lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
					buttons: [
						{
							extend: 'csv',
							exportOptions: {
								columns: [ 0,1, 2, 3,4,5 ]

							}
						},
						{
							extend: 'pdf',
							exportOptions: {
								columns: [ 0,1, 2, 3,4,5 ]
							}
						},
						'colvis'
					],columnDefs: [
                    {"width": "10%", "targets": 0},
                    ]

         });  
	function user(element) {
	var id=element.getAttribute("data_id");
    $.ajax({
                    url: 'completed/'+id,
                    type: "GET",
                    dataType: "json",
		
    success:function(data) {
   
		 $('.compcoursse').DataTable().clear();
		 $('.attended_training').DataTable().clear();
    
 
  $('.tAll').text(data['attended_training'][0].length);
  $('.cAll').text(data['completedcourse'][0].length);

  $('.training').html('');
  $('.courses').html('');
  if(data['training']){
      $.each(data['training'],function(a,b){
    $('.training').append('<span >'+a+' Trainings: '+b+'</span><br>');
  });
}
if(data['courses']){

  $.each(data['courses'],function(a,b){
    $('.courses').append('<span >'+a+' Courses: '+b+'</span><br>');
  });
}

  $.each(data, function(stdkey, stdValue) {
           
    
	 
    $.each(stdValue[0], function(a, b) {
      	if(stdkey == "attended_training"){
			//$('.attended_training').DataTable().destroy();
		  	$(".attended_training").DataTable().row.add([
          b.tname,
          b.trainingcategory,
          b.crttype,
          b.title,
          b.start_date+'-'+b.end_date,
          b.venue]       
			);
		  	
		 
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
		//$('.compcoursse').DataTable().destroy();
			 // $('.compcoursse tbody').remove();
       $(".compcoursse").DataTable().row.add([
            b.tname,
            b.cname,
            b.scname,
            b.title,
            b.cdname
          ]);

		  
      }
    });
    $(".compcoursse tbody").html('');
    $(".attended_training tbody").html('');
    $(".attended_training").DataTable().draw();
    $(".compcoursse").DataTable().draw();
  });

  $("#CustomModal1").modal('show');
}
                });
		  }
	</script>
   
    
@endpush