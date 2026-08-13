@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('title', __('Trainings').' | '.app_name())

@push('after-styles')
<link rel="stylesheet" href="{{asset('assets/css/main.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/jquery-ui.css')}}">
@endpush
@push('after-styles')
    <style>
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
        body,li,a,h6,span,h4,p,table,tr,button,select,div,label,input{
          font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        input{
            border: 1px solid #eee;
        }
        .ui-tabs .ui-tabs-panel {
            padding: 15px 0px 0px 0px !important;
        }
        .col-12{
            padding-right: 0px !important;
            padding-left: 0px !important;
        }
        .ui-tabs-collapsible .ui-tabs-nav li.ui-tabs-active .ui-tabs-anchor {
            font-size: 16px;
            font-weight: 600;
        }
        .ui-tabs .ui-tabs-nav .ui-tabs-anchor {
            font-size: 16px;
            font-weight: 600;
        }

    </style>
@endpush
@section('content')
<body>
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">Subordinate Report</h3>
    </div>
    <div class="tracks" style="margin: 10px;">
    <?php $year=date('Y') ;   ?>
        <ul>
            <li><a class="upcoming" href="#upcoming">{{$year}}</a></li>
        <li><a class="current" href="#current">{{$year-1}}</a></li> 
          
        </ul>
        <div class="tabContainer">
        <div id="upcoming"  class="tabtrackContent">
                                    
                                 
                           
                                        <!--filter Box-->
                                <div class="card-body">           
                                
                                <div class="row">  
                                    <div class="col-12"> 
                                        
                                        <div class="table-responsive">
                                           
    
                                            <table id="upcomingTable"
                                                    class="table table-bordered table-striped  dt-select " style="width:98%">
                                                <thead>
                                                <tr>
    
                                                   
							<th>Sr No.</th>
                                <th style="width:8%;">Name</th>
                                <th style="width:8%;">Email</th>
                                <th style="width:8%;">MDP Mandatory Courses</th>
								<th style="width:8%;">TDP Mandatory Courses</th>
								<th style="width:8%;">Other Courses</th>
                                                    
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




                <div id="current"  class="tabtrackContent">
                                    
                                 
                           
                                        <!--filter Box-->
                                <div class="card-body">           
                                
                                <div class="row">  
                                    <div class="col-12"> 
                                        
                                        <div class="table-responsive">
                                           
    
                                            <table id="currentTable"
                                                    class="table table-bordered table-striped  dt-select " style="width:98%">
                                                <thead>
                                                <tr>
    
                                                   
							<th>Sr No.</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th style="width:100px;">MDP Mandatory Courses</th>
								<th>TDP Mandatory Courses</th>
								<th>Other Courses</th>
                                                    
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

<div class="modal" id="myModal">
	<div class="modal-dialog">
	  <div class="modal-content">
	  
		<!-- Modal Header -->
		<div class="modal-header">
		  <h4 class="modal-title">COURSE COMPLETED</h4>
		  <button type="button" class="close" data-dismiss="modal">&times;</button>
		</div>
		
		<!-- Modal body -->
		<div class="modal-body">
		  
		</div>
		
		<!-- Modal footer -->
		<div class="modal-footer">
		  <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
		</div>
		
	  </div>
	</div>
</div>



</body>
<script src="{{asset('assets/js/jquery-ui.js')}}"></script>
<script src="{{asset('assets/js/jquery-1.12.4.js')}}"></script>
<script>
    $( function() {
        $( ".tracks" ).tabs({
            collapsible: true
        });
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
    $('.upcoming').click(function(){
        filterTable('upcoming');
    });
    $('.current').click(function(){
        filterTable('current');
    });
    $('.previous').click(function(){
        filterTable('previous');
    });
    function filterTable(fTable){
       
        var APP_URL = {!! json_encode(url('/')) !!};
        var tab;
        if(fTable=='upcoming'){
            tab=1;
        }
        else if(fTable=='current'){
            tab=2;
        }
        else if(fTable=='previous'){
            tab=3;
        }

        
            
        $.ajax({
                url: APP_URL+'/user/get-course-data?filter='+tab,
                        type: "GET",
                        dataType: "json",
                        success:function(data) {
                            var tableHtml = '';
                            var newtbl='#'+fTable+'Table';
                    var myTable = $(newtbl).DataTable();
                    myTable.clear();
                            $.each(data.data, function(key, val) {
                        
                        myTable.row.add( [(key + 1),val.name, val.email,val.mdpmandatory,val.tdpmandatory,val.other] );

                            });
                    $(newtbl+' tbody').html('');
                    myTable.draw();
                        }
                    });

        
           
    }
        
    $(document).ready(function () {
        debugger;
        
        $( window ).on( "load", filterTable('upcoming'));
            oncourse_count_click = function(element) {
				var user_id = $(element).attr('data-element');
				var years = $(element).attr('year');
				var track_id = $(element).attr('data-element3');
				
				$.ajax({
					url: 'course-details-tdp/'+user_id+'/'+years+'/'+track_id,
					type: "GET",
					dataType: "json",
					before_send: function (){
						$('.modal-body').html('Please wait...');
					},
					success:function(data) {
						var table = $('<table class="table table-bordered table-striped " />');
						table.append( '<tr><th>S.No</th><th>Course Name</th></tr>' );
						var i = 1;
                        if(data.length ==0) {
								table.append('<tr data-no-results-found><td colspan="2" style="text-align:center">No Record Found</td></tr>');
						    }
						$.each( data, function( key, value ) {
                        

							table.append( '<tr><td>' + i + '</td><td>' + value['title'] + '</td></tr>' );
							i++;
                        
						});
						$('.modal-body').html(table);
					}
				});
	        }	


           
        });
  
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

    function checkNomination(id,ar){
        var title=$(ar).attr('title');
        if(confirm('Request Nomination for Training: '+title+'.')){
            $(ar).hide();
            var APP_URL = {!! json_encode(url('/')) !!};
            var url = APP_URL+'/user/nominate?trainings='+id;
            
            $.ajax({
                    url: 'check-nomination-ajax/'+id,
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
    }
    
  
    $('#upcomingTable').DataTable({
                    processing: true,
                serverSide: false,
                    iDisplayLength: 10,
                    retrieve: true,
                    dom: 'lfBrtip<"actions">',
					//lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
					buttons: [
						{
							extend: 'csv',
							exportOptions: {
								columns: [ 0,1, 2, 3,4,5,6,7,8,9 ]

							}
						},
						{
							extend: 'pdf',
							exportOptions: {
								columns: [ 0,1, 2, 3,4,5,6,7,8,9 ]
							}
						},
						'colvis'
					],columnDefs: [
                    {"width": "10%", "targets": 0},
                    ]

         });  
    $('#currentTable').DataTable({
                    processing: true,
                serverSide: false,
                    iDisplayLength: 10,
                    retrieve: true,
                    dom: 'lfBrtip<"actions">',
					//lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
					buttons: [
						{
							extend: 'csv',
							exportOptions: {
								columns: [ 1, 2, 3 ]

							}
						},
						{
							extend: 'pdf',
							exportOptions: {
								columns: [ 1, 2, 3]
							}
						},
						'colvis'
					],columnDefs: [
                    {"width": "10%", "targets": 0},
                    ]

         });  
    $('#previousTable').DataTable({
                    processing: true,
                serverSide: false,
                    iDisplayLength: 10,
                    retrieve: true,
                    dom: 'lfBrtip<"actions">',
					//lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
					buttons: [
						{
							extend: 'csv',
							exportOptions: {
								columns: [ 1, 2, 3 ]

							}
						},
						{
							extend: 'pdf',
							exportOptions: {
								columns: [ 1, 2, 3]
							}
						},
						'colvis'
					],columnDefs: [
                    {"width": "10%", "targets": 0},
                    ]

         });   
   </script>

@endpush