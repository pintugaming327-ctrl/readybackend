@extends('backend.layouts.app')
@section('title', 'Your Performance'.' | '.app_name())
@section('content')
<style type="text/css">
	div.dataTables_wrapper div.dataTables_processing {
  top: 50%;
  color: blue !important;
  font-size: xx-large !important;
  opacity: 1 !important;
  text-decoration: none;
}
.dataTables_wrapper{
	min-height:400px;
}
.table th, .table td {
    text-align: center;
}
.button {
  width: 100px;
height: 35px;
font-family: 'Roboto', sans-serif;
font-size: 15px;
text-transform: uppercase;
letter-spacing:1px;
font-weight: bold;
color: #fff;
background-color: #535553c2;
border: none;
border-radius: 4px;
box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.4);
transition: all 0.3s ease 0s;
cursor: pointer;
outline: none;
margin-left: 90%;
  }
  .button:hover {
  background-color: #282d28c2;
  box-shadow: 0px 8px 15px rgba(15, 13, 13, 0.51);
  color: #fff;
  font-size: 17px;
  transform: translateY(-2px);
}
.performance_ul {
  list-style-type: none;
  margin: 0;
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
            <h3 class="page-title d-inline">Your Performance</h3>
            <div class="float-right">
	        </div>
		</div>
        <div class="card-body">
            {{--  <ul class="performance_ul">
             <li class="performance_li"> <a href="{{ route('admin.employeeperformances.2024')  }}" class="performance_a ">2024</a> </li>
            <li class="performance_li"><a href="{{  route('admin.employeeperformances.2023')  }}" class="performance_a  ">2023</a></li>
            <li class="performance_li"><a href="{{ route('admin.employeeperformance') }}" class="performance_a active ">2022</a></li>
        </ul> --}}
           <ul class="performance_ul">
                <li class="performance_li"> <a href="{{ route('admin.employeeperformances.2025') }}"
                        class="performance_a ">2025-2026</a> </li>
                <li class="performance_li"> <a href="{{ route('admin.employeeperformances.2024') }}"
                        class="performance_a ">2024-2025</a> </li>
                <li class="performance_li"> <a href="{{ route('admin.employeeperformances.2023') }}"
                        class="performance_a  ">2023-2024</a> </li>
                <li class="performance_li">
                    <a href="{{ route('admin.employeeperformance') }}" class="performance_a active">2022-2023</a>
                </li>
            </ul>
        <div class="card-body" >
            <div class="row">
						<div class="col-md-12 text-right">
<button class="button" onclick="exportexcel()">Export</button> 
</div>
                <div class="col-12" id="tblannualreport">
                   {{-- @php
                     date_default_timezone_set('Asia/Kolkata');
					$today =  date('d/m/Y');
                 //dump($userChangeArr['state_user'][0]); 
                // update Surendra 28/12/2022
				//	$tdpmandatory=$userChangeArr['state_user'][0]['tdp_mandatory_courses_compl'] + $userChangeArr['state_user'][0]['tdp_mandatory_courses_asperworkarea_compl'];
                     $tdpmandatory=$userChangeArr['state_user'][0]['tdp_mandatory_courses_compl'];
                   $tdpmandatoryasperwork = $userChangeArr['state_user'][0]['tdp_mandatory_courses_asperworkarea_compl'];
					$totalmandatory=$userChangeArr['state_user'][0]['tdp_mandatory_courses_compl'] + $userChangeArr['state_user'][0]['tdp_mandatory_courses_asperworkarea_compl'] +$userChangeArr['state_user'][0]['mdp_mandatory_courses_compl'];
					$othercourses=$userChangeArr['state_user'][0]['totalcourses'] - $totalmandatory;
                    $a=date('Y');
					$prevdate=date('d-M-Y', strtotime(' -1 day')); -->
                    @endphp  

                    @php
    date_default_timezone_set('Asia/Kolkata');

    // Get today's date
    $today = date('d/m/Y');
    $a = date('Y');
    $prevdate = date('d-M-Y', strtotime('-1 day'));

    // Use null coalescing to avoid undefined index errors
    $stateUser = $userChangeArr['state_user'][0] ?? null;

    $tdpmandatory = $stateUser['tdp_mandatory_courses_compl'] ?? 0;
    $tdpmandatoryasperwork = $stateUser['tdp_mandatory_courses_asperworkarea_compl'] ?? 0;
    $mdpmandatory = $stateUser['mdp_mandatory_courses_compl'] ?? 0;
    $totalcourses = $stateUser['totalcourses'] ?? 0;

    $totalmandatory = $tdpmandatory + $tdpmandatoryasperwork + $mdpmandatory;
    $othercourses = max(0, $totalcourses - $totalmandatory); // prevent negative numbers
@endphp --}}

{{-- 
@php
    date_default_timezone_set('Asia/Kolkata');

    // Dates
    $today = date('d/m/Y');
    $a = date('Y');
    $prevdate = date('d-M-Y', strtotime('-1 day'));

    // Safely check if state_user is an array with at least 1 element
    $stateUser = (is_array($userChangeArr['state_user'] ?? null) && isset($userChangeArr['state_user'][0]))
        ? $userChangeArr['state_user'][0]
        : [];

    // Safely extract values or default to 0
    $tdpmandatory = $stateUser['tdp_mandatory_courses_compl'] ?? 0;
    $tdpmandatoryasperwork = $stateUser['tdp_mandatory_courses_asperworkarea_compl'] ?? 0;
    $mdpmandatory = $stateUser['mdp_mandatory_courses_compl'] ?? 0;
    $totalcourses = $stateUser['totalcourses'] ?? 0;

    // Calculate totals safely
    $totalmandatory = $tdpmandatory + $tdpmandatoryasperwork + $mdpmandatory;
    $othercourses = max(0, $totalcourses - $totalmandatory);
@endphp  --}}

@php
    date_default_timezone_set('Asia/Kolkata');

    $today = date('d/m/Y');
    $a = date('Y');
    $prevdate = date('d-M-Y', strtotime('-1 day'));

    // Default values
    $tdpmandatory = 0;
    $tdpmandatoryasperwork = 0;
    $mdpmandatory = 0;
    $totalcourses = 0;

    // ✅ SAFELY extract data only if state_user is a non-empty array
    if (isset($userChangeArr['state_user']) && is_array($userChangeArr['state_user']) && isset($userChangeArr['state_user'][0])) {
        $stateUser = $userChangeArr['state_user'][0];

        $tdpmandatory = $stateUser['tdp_mandatory_courses_compl'] ?? 0;
        $tdpmandatoryasperwork = $stateUser['tdp_mandatory_courses_asperworkarea_compl'] ?? 0;
        $mdpmandatory = $stateUser['mdp_mandatory_courses_compl'] ?? 0;
        $totalcourses = $stateUser['totalcourses'] ?? 0;
    }

    $totalmandatory = $tdpmandatory + $tdpmandatoryasperwork + $mdpmandatory;
    $othercourses = max(0, $totalcourses - $totalmandatory);
@endphp


                    <div class="table-responsive">
                    <!-- <button onclick="exportexcel()">Export</button>  -->
                        <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                            <thead >
                            <!-- <tr><th colspan="12" class="text-center" style="font-size:15px;border:1px solid #000">Performance with respect to your peer officers In year 2022 (as on {{$prevdate}})</th></tr> -->
                            <tr><th colspan="12" class="text-center" style="font-size:15px;border:1px solid #000">Performance with respect to your peer officers during the financial year (2022-2023)</th></tr>
                                <tr>
                                    <th colspan="4" style="border:1px solid #000" >Mandatory Courses To Be Completed</th>
                                    <th colspan="3" style="border:1px solid #000" >Mandatory Courses Completed</th>
                                    <th rowspan="3" style="vertical-align: middle;border:1px solid #000">Other Courses Completed</th>
                                    <th rowspan="3" style="vertical-align: middle;border:1px solid #000">Total Courses Completed</th>
                                    <th colspan="3" style="border:1px solid #000">Average No. of Courses Completed By Active NIC Officers</th>
                                </tr>
                        <tr>
                        <th colspan="2" style="border:1px solid #000">TDP</th>
                        <th rowspan="2"style="border:1px solid #000" >MDP</th>
                        <th rowspan="2" style="border:1px solid #000" >Total</th>
						<th colspan="2" style="border:1px solid #000" >TDP</th>
                        <th rowspan="2" style="border:1px solid #000" >MDP</th>
						<th rowspan="2" style="border:1px solid #000"  ><span style="color:red">*</span>State Peer Index</th>
                        <th rowspan="2" style="border:1px solid #000"  ><span style="color:red">**</span>National Peer Index</th>
                        <th rowspan="2" style="border:1px solid #000" ><span style="color:red">***</span>Overall index</th>
                    </tr>
                    <tr>
                        <th style="border:1px solid #000" >General</th>
                        <th style="border:1px solid #000" >As Per Work Area</th>
                        <th style="border:1px solid #000">General</th>
                        <th style="border:1px solid #000">As Per Work Area</th>
                    </tr>
                            </thead>
								 <?php  
                    if($userChangeArr['state_user'][0]!=null)
                    {
                    ?>
                            <tbody>
							<tr style="height: 60px;font-weight:bold">
							<td style="border:1px solid #000" > {{ $userChangeArr['state_user'][0]['tdp_total_mandatory']  }}</td>
							<td style="border:1px solid #000" > {{ $userChangeArr['state_user'][0]['tdp_asperworkarea_mandatory'] }}</td>
                            <td style="border:1px solid #000" > {{ $userChangeArr['state_user'][0]['mdp_total_mandatory'] }}</td>
							<td style="border:1px solid #000" > {{ $userChangeArr['state_user'][0]['totmandatorytobecompleted'] }}</td>	
							<td style="border:1px solid #000" > {{ $tdpmandatory }}</td>
                            <td style="border:1px solid #000" > {{ $tdpmandatoryasperwork }}</td>
							<td style="border:1px solid #000" > {{ $userChangeArr['state_user'][0]['mdp_mandatory_courses_compl'] }}</td>						
							<td style="border:1px solid #000" > {{ $othercourses }}</td>
                            <!-- <td style="border:1px solid #000" ><a href="#" data-toggle="modal" year="2021"  data-element={{ $userChangeArr['state_user'][0]['userid'] }} data-element3="1" onclick="javascript: oncourse_count_click(this)" data-target="#myModal" style="color:blue"> {{ $tdpmandatory}} </a></td>
                            <td style="border:1px solid #000" ><a href="#" data-toggle="modal" year="2021"  data-element={{ $userChangeArr['state_user'][0]['userid'] }} data-element3="2" onclick="javascript: oncourse_count_click(this)" data-target="#myModal" style="color:blue"> {{ $userChangeArr['state_user'][0]['mdp_mandatory_courses_compl'] }} </a></td>							
                            <td style="border:1px solid #000" ><a href="#" data-toggle="modal" year="2021"  data-element={{ $userChangeArr['state_user'][0]['userid'] }} data-element3="3" onclick="javascript: oncourse_count_click(this)" data-target="#myModal" style="color:blue"> {{ $othercourses }} </a></td> -->
                            <td style="border:1px solid #000" > {{ $userChangeArr['state_user'][0]['totalcourses'] }}</td>
                            <td style="border:1px solid #000" > {{ $userChangeArr['state_user'][0]['statepeerindexvalue'] }}</td>
                            <td style="border:1px solid #000" > {{ $userChangeArr['state_user'][0]['nationalpeerindexvalue'] }}</td>
                            <td style="border:1px solid #000" > {{ $userChangeArr['state_user'][0]['overallpeerindex'] }}</td>
							</tr>
							</tbody>
							 <?php 
                    } else{
                     ?>
					  <tbody>
							<tr style="height: 60px">                    
							<td colspan="11" STYLE="border:1px solid #000">No Record Found</td>
							</tr>
							</tbody>
				<?php 	}  ?>
							<br>
                        </table>
					</div>
					<br>
					<b>Note:-</b>
					<table  style="border:1px solid #000; width:100%;font-size:16px">
                    <tbody>
                          <tr>
                            <td style="border:1px solid #000"><b>*State peer index </b></td>
                            <td style="border:1px solid #000">Average No. of courses completed by the active officers  in same designation in a state. </td>
                        </tr>
						 <tr>
                            <td style="border:1px solid #000"><b>**National peer index </b></td>
                            <td style="border:1px solid #000">Average No. of courses completed by the active officers in same designation at national level. </td>
                        </tr>
                         <tr>
                            <td style="border:1px solid #000"><b>***Overall index </b></td>
                            <td style="border:1px solid #000">Average No. of courses completed by the active officers irrespective of designation at national level.</td>
                        </tr>
						   <tr>
                            <td colspan="2"><b>Active officers:-</b> Those who have completed at least one course</td> 
                        </tr>
                    </tbody>
                </table>
			 <small style=" position: relative;bottom: -30px; font-weight: 700; color: red;">Note: Data will  update with in 24 hours</small>
                </div>
            </div>
            </div>
        </div>
    </div>
<!-- The Modal -->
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
@endsection
@push('after-scripts')
 <script>
//	$(document).ready(function () {
//    $('#cdetails').DataTable({
 //       "lengthMenu": [[10, 50, 100,-1], [10, 50, 100,  "All"]],
  //      dom: 'Blfrtip',
  //      stateSave: true,
  //      "scrollX": true,
 //       buttons: [
  //          {
  //              extend: 'copyHtml5',
  //              exportOptions: {
   //                 columns: [0, ':visible']
   //             }
   //         },
    //        {
    //            extend: 'excelHtml5',
   //             exportOptions: {
   //                 columns: ':visible'
   //             }
    //        },
    //        {
    //            extend: 'pdfHtml5',
     //           exportOptions: {
     //               columns: [0, 1, 2,3,4,5,6,7,8,9,10]
      //          }
      //      },
       //     'colvis'
    //    ]
  //  });
//  }); 
	</script> 
    <script type="text/javascript" href="{{asset('tabletoexcel/FileSaver.min.js')}}"></script>
<script type="text/javascript" href="{{asset('tabletoexcel/xlsx.core.min.js')}}"></script>
<script type="text/javascript" href="https://unpkg.com/tableexport@5.2.0/dist/js/tableexport.min.js"></script>
<script type="text/javascript">  
            function exportexcel() {  
var htmltable= document.getElementById('tblannualreport');
       var html = htmltable.outerHTML;
       window.open('data:application/vnd.ms-excel,' + encodeURIComponent(html));
        }  
</script> 
<script>
    // $('#btnExport').click(function() {
    //  XLExport("myTable");
    //  });
    //     function XLExport(tableId) {
    //     var tab_text = "<table border='2px'><tr bgcolor='#87AFC6'>";
    //     var textRange;
    //     var j = 0;
    //     tab = document.getElementById(tableId);
    //     for (j = 0 ; j < tab.rows.length ; j++) {
    //         tab_text = tab_text + tab.rows[j].innerHTML + "</tr>";
    //     }
    //     tab_text = tab_text + "</table>";
    //     tab_text = tab_text.replace(/<A[^>]*>|<\/A>/g, "");//remove if u want links in your table
    //     tab_text = tab_text.replace(/<,img[^>]*>/gi, ""); // remove if u want images in your table
    //     tab_text = tab_text.replace(/<input[^>]*>|<\/input>/gi, ""); // remove input params
    //     sa = window.open('data:application/vnd.ms-excel,filename=filename.xls,' + encodeURIComponent(tab_text));
    //     return (sa);
    // }
 </script>
 <script>
$('#btnExport').click(function fnExcelReport()
{
    var tab_text="<table border='2px'><tr bgcolor='#87AFC6'>";
    var textRange; var j=0;
    tab = document.getElementById('headerTable'); // id of table
    for(j = 0 ; j < tab.rows.length ; j++) 
    {     
        tab_text=tab_text+tab.rows[j].innerHTML+"</tr>";
        //tab_text=tab_text+"</tr>";
    }
    tab_text=tab_text+"</table>";
    tab_text= tab_text.replace(/<A[^>]*>|<\/A>/g, "");//remove if u want links in your table
    tab_text= tab_text.replace(/<img[^>]*>/gi,""); // remove if u want images in your table
    tab_text= tab_text.replace(/<input[^>]*>|<\/input>/gi, ""); // reomves input params
    var ua = window.navigator.userAgent;
    var msie = ua.indexOf("MSIE "); 
    if (msie > 0 || !!navigator.userAgent.match(/Trident.*rv\:11\./))      // If Internet Explorer
    {
        txtArea1.document.open("txt/html","replace");
        txtArea1.document.write(tab_text);
        txtArea1.document.close();
        txtArea1.focus(); 
        sa=txtArea1.document.execCommand("SaveAs",true,"Say Thanks to Sumit.xls");
    }  
    else                 //other browser not tested on IE 11
        sa = window.open('data:application/vnd.ms-excel,' + encodeURIComponent(tab_text));  
    return (sa);
});
 </script>
 <script type="text/javascript">  
            function exportexcel() {   
var htmltable= document.getElementById('tblannualreport');
       var html = htmltable.outerHTML;
       window.open('data:application/vnd.ms-excel,' + encodeURIComponent(html));
        } 
     $(document).ready(function () {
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
						var table = $('<table id="cdetails" class="table table-bordered table-striped " />');
						table.append( '<tr><th>S.No</th><th>Course Name</th><th>Completion Date</th></tr>' );
						var i = 1;
                        if(data.length ==0) {
								table.append('<tr data-no-results-found><td colspan="2" style="text-align:center">No Record Found</td></tr>');
						    }
						$.each( data, function( key, value ) {
							table.append( '<tr><td>' + i + '</td><td>' + value['title'] + '</td><td>' + value['compdate'] + '</td></tr>' );
							i++;
						});
						$('.modal-body').html(table);
					}
				});
	        }	
        });     
</script> 
@endpush