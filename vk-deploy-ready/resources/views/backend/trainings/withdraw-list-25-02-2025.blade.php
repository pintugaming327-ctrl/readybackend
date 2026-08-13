@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('Withdraw List | '.app_name())

@push('after-styles')
<link rel="stylesheet" href="{{asset('assets/css/main.css')}}">
<!-- <link rel="stylesheet" href="{{asset('assets/css/jquery-ui.css')}}"> -->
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

        .accordion-button:before {
    font-family: "Glyphicons Halflings";
    content: "\2212";
}

/* Icon when the collapsible content is hidden */
.accordion-button.collapsed:before {
    content: "\2b";
}
.loadhide{
    display: none;
}    
span.loadhide.button_display {
    margin-left: 120px;
    margin-top: -34px;
}
.trainings-nav.nav-item.active {
    background-color: red;
}
.trainings-link.nav-link.active {
    color: white!important;
}
.trainings-link.nav-link {
    color: black!important;
    border: 1px solid #c5c5c5;    
    
}
.nav-link-test{
    color: black!important; 
}

div.dataTables_wrapper div.dataTables_filter input {
    border: 1px solid #aaa;
    border-radius: 3px;
    padding: 5px;
    background-color: transparent;
    color: inherit;
    margin-left: 3px;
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
    <h3 class="page-title d-inline">Withdraw List </h3>
    
    <div class="float-right">
    {{-- @foreach($year as $y)
                        <p style="color:#000"><b>@lang('labels.backend.dashboard.current_year_label') :</b> {{$y->year}}</p>
                @endforeach --}}
                
                <a href="{{ route('admin.trainings.training_list') }}"
                   class="btn btn-success">@lang('labels.backend.crts.view')</a>
            </div>
            
   
        
           <p style="color:#000">
                <?php  if ( !empty($crt_name->title) && !empty($crt_name->start_date)  && !empty($crt_name->end_date) ) { ?> 
                <b>Training Name  :</b> {{$crt_name->title}}<br/>
                <b>Venue :</b> {{ $crt_name->venue->address }} <br/>
                <?php $duration=date("d-m-Y", strtotime($crt_name->start_date)) . ' to ' . date("d-m-Y", strtotime($crt_name->end_date)); ?>
                <b>Training Duration  :</b> {{$duration}}
            <?php }?>
          
            </p>
           
               
            	
    </div> 

    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav">
            @if($officeLocation == 0)
            <li class="nav-item ">
              <a class="nav-link nav-link-test" href="{{route('admin.trainings.nominate_list', $crt_name->id)}}">Applied</a>
            </li>
            @endif
            @if($officeLocation == 0)
            @php $title = 'Shortlisted' @endphp
            @else
            @php $title = 'Forwarded by Reporting Officer' @endphp
            @endif
            <li class="nav-item ">
              <a class="nav-link nav-link-test" href="{{route('admin.trainings.selected_list',$crt_name->id)}}">{{$title}}</a>
            </li>
            <li class="nav-item">
              <a class="nav-link nav-link-test" href="{{route('admin.trainings.approved_list',$crt_name->id)}}">Approved</a>
            </li>
            <li class="nav-item">
              <a class="nav-link nav-link-test" href="{{route('admin.trainings.rejected_list',$crt_name->id)}}">Waitlisted</a>
            </li>

            <li class="trainings-nav nav-item active">
                <a class="trainings-link nav-link active withdraw" href="{{route('admin.trainings.withdraw_list',$crt_name->id)}}">Withdrawn</a>
              </li>
          </ul>
        </div>
      </nav>
    
    <div class="tracks" style="margin: 10px;">
	  
	    <div class="tabContainer">
         
    		<div id="withdraw"  class="tabtrackContent">     
                <div class="card-body">
                          <div class="row">
                              <div class="col-12">
                                  <div class="table-responsive">
                                      <table id="withdrawTable"
                                          class="table table-bordered table-striped ">
                                          <thead>
                                          <tr>
                                              <th>@lang('labels.general.sr_no')</th>
                                              {{-- <th>Withdraw Date</th> --}}
                                              
                                              <th >Empcode</th>
                                              <th >Name</th>
                                              <th >Designation</th>
                                              <th >Email</th>                                              
                                              {{-- <th>Superannuation Date</th>     --}}                                             
                                              <th >Place of posting</th>
                                               <th>State </th>
                                              <th>Reason</th>
                                              <th>Request <br/>forwarded by | Mode | Date</th>
                                              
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


<!---  pop up model training attendent-->



</body>

<script src="{{asset('assets/js/jquery-ui.js')}}"></script>
<script src="{{asset('assets/js/jquery-1.12.4.js')}}"></script>
<script>
   
    $(document).ready(function(){
     
        $('.accordion-button').click(function() {
            $(this).find('i').toggleClass('fas fa-plus fas fa-minus');
        });
   
   
});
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
   
    $('.withdraw').click(function(){
        //showLoader();
        filterTable('withdraw');
    });
  
  
    function filterTable(fTable){       
        var route;
        var tab;
        var crtId = '{{$crt_name->id}}';
        var en_crtId='{{base64_encode($crt_name->id)}}';
        var sendData;
        var duration='{{$duration}}';
         var crt_name='{{$crt_name->title}}';	
        var newtbl='#'+fTable+'Table';
        var myTable = $(newtbl).DataTable({
            processing: true,
                serverSide: false,
                iDisplayLength: 50,  
                lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
                    retrieve: true,
                    dom: 'lfBrtip<"actions">',
					//lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
					buttons: [
                        {
                            extend: 'excelHtml5',
                             text: 'CSV Selected',
                             title: 'Withdraw List',
                             exportOptions: {
								columns: [ 0,1, 2, 3,4,5,6,7,8 ],
                                rows: '.selected'

							}
                            
                      },	
                    {
							extend: 'csv',
                            title: 'Withdraw List',
							exportOptions: {
								columns: [ 0,1, 2, 3,4,5,6,7,8 ]

							}
						},
						{
							extend: 'pdf',
                            message: 'Training Name: '+crt_name+'       Training Duration : '+duration,
                            title: 'Withdraw List',
							exportOptions: {
								columns: [ 0,1, 2, 3,4,5,6,7,8]
							}
						},
						'colvis'
					],columnDefs: [
                        {"width": "10%",
                "targets": 0}
                    ],
        });
            tab=2;            
            <?php if($officeLocation==0 || $officeLocation==1){?>
                sendData={withdraw_id:en_crtId,_token:"{{csrf_token()}}",admintype:'2' };
           <?php }else{?>
                sendData={withdraw_id:en_crtId,_token:"{{csrf_token()}}" ,admintype:'3'};
           <?php }?>
             route = "{{route('admin.trainings.withdraw_training_ajax')}}";
       $.ajax({
            url: route,
            type: "POST",
            dataType: "json",
            data: sendData,
            success:function(data) {
                    var tableHtml = '';
                    myTable.clear();
                    if(data.data.length==0){
                            $('#selectid').hide();
                    }
                            $.each(data.data, function(key, val) {   
                                
                    //   if(fTable=='withdraw'){
                        myTable.row.add( [
                            (key + 1),
                            //val.recieved_date,
                            
                            val.empcode,
                            val.fullname,
                            val.designation,
                            val.email,                            
                           // val.superannuation,                           
                            val.place_of_posting,
                            val.state,
                            val.withdraw_reason,
                            val.withdraw_status,
                            // val.actions
                         ]);
                        //  }                        
                        
                            });
                    $(newtbl+' tbody').html('');
                    myTable.draw();
                   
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
$(document).ready(function () {  
          
      $(window ).on( "load", filterTable('withdraw'));
    // var duration='{{$duration}}';
    // var crt_name='{{$crt_name->title}}';		
         
    // $('#withdrawTable').DataTable({
    //                 processing: true,
    //             serverSide: false,
    //                 iDisplayLength: 10,
    //                 retrieve: true,
    //                 dom: 'lfBrtip<"actions">',
	// 				//lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
	// 				buttons: [
    //                     {
    //                         extend: 'excelHtml5',
    //                          text: 'CSV Selected',
    //                          title: 'Withdraw List',
    //                          exportOptions: {
	// 							columns: [ 0,1, 2, 3,4,5,6,7,8 ],
    //                             rows: '.selected'

	// 						}
                            
    //                   },	
    //                 {
	// 						extend: 'csv',
    //                         title: 'Withdraw List',
	// 						exportOptions: {
	// 							columns: [ 0,1, 2, 3,4,5,6,7,8 ]

	// 						}
	// 					},
	// 					{
	// 						extend: 'pdf',
    //                         message: 'Training Name: '+crt_name+'       Training Duration : '+duration,
    //                         title: 'Withdraw List',
	// 						exportOptions: {
	// 							columns: [ 0,1, 2, 3,4,5,6,7,8 ]
	// 						}
	// 					},
	// 					'colvis'
	// 				],columnDefs: [
    //                     {"width": "10%", "targets": [6],
    //                 "render": function (data) {return data.toUpperCase();}}
    //                 ],
                    

    //      }); 

         $('#withdrawTable tbody').on('click', 'tr', function () {
        $(this).toggleClass('selected');
     });

                
});

   

    </script>  


    
@endpush