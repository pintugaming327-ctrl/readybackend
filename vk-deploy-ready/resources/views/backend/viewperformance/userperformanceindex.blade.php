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
<?php use App\Models\Userdetail; ?>
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Your Performance</h3>
            <div class="float-right">
	         
	        </div>
	      
		</div>
		
        <div class="card-body">

             {{--<ul class="performance_ul">
                 <li class="performance_li"> <a href="{{ route('admin.employeeperformances.2025') }}"
                        class="performance_a ">2025-2026</a> </li>
             <li class="performance_li"> <a href="{{ route('admin.employeeperformances.2024')  }}" class="performance_a ">2024</a> </li>
            <li class="performance_li"> <a href="{{ route('admin.employeeperformances.2023')  }}" class="performance_a active ">2023</a> </li>
            <li class="performance_li">
        <a href="{{route('admin.employeeperformance')}}" class="performance_a ">2022</a></li>
        </ul>  --}}

           <ul class="performance_ul">
                <li class="performance_li"> <a href="{{ route('admin.employeeperformances.2025') }}"
                        class="performance_a ">2025-2026</a> </li>
                <li class="performance_li"> <a href="{{ route('admin.employeeperformances.2024') }}"
                        class="performance_a ">2024-2025</a> </li>
                <li class="performance_li"> <a href="{{ route('admin.employeeperformances.2023') }}"
                        class="performance_a  active">2023-2024</a> </li>
                <li class="performance_li">
                    <a href="{{ route('admin.employeeperformance') }}" class="performance_a ">2022-2023</a>
                </li>
            </ul>
        <div class="card-body" >
            <div class="row">
						<div class="col-md-12 text-right">
<button class="button" onclick="exportexcel()">Export</button> 
</div>
                <div class="col-12" id="tblannualreport">
                  
                   
                    <div class="table-responsive">
					
				<?php 

                $prevdate=date('d-M-Y', strtotime(' -1 day'));

                ?>
					
					   
                    <!-- <button onclick="exportexcel()">Export</button>  -->
                        <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                            <thead >
                            <!-- <tr><th colspan="11" class="text-center" style="font-size:15px;border:1px solid #000">Performance with respect to your peer officers In year 2023 (as on {{$prevdate}})</th></tr> -->
                            <tr><th colspan="11" class="text-center" style="font-size:15px;border:1px solid #000">Performance with respect to your peer officers during the financial year (2023-2024)</th></tr>
                                <tr>
                                    <th colspan="5" style="border:1px solid #000" >Mandatory Courses To Be Completed</th>
                                    <th colspan="4" style="border:1px solid #000" >Mandatory Courses Completed</th>
                                    <th rowspan="3" style="vertical-align: middle;border:1px solid #000">Other Courses Completed</th>
                                    <th rowspan="3" style="vertical-align: middle;border:1px solid #000">Total Courses Completed</th>
                                   <!--   <th colspan="3" style="border:1px solid #000">Average No. of Courses Completed By Active NIC Officers</th>  -->
                                </tr>
								
                        <tr>
                        <th colspan="2" style="border:1px solid #000">TDP</th>
                        <th colspan="2" style="border:1px solid #000" >MDP</th>
                        <th rowspan="2" style="border:1px solid #000" >Total</th>
						<th colspan="2" style="border:1px solid #000" >TDP</th>
                        <th colspan="2" style="border:1px solid #000" >MDP</th>
						<!-- <th rowspan="2" style="border:1px solid #000"  ><span style="color:red">*</span>State Peer Index</th>
                        <th rowspan="2" style="border:1px solid #000"  ><span style="color:red">**</span>National Peer Index</th>
                        <th rowspan="2" style="border:1px solid #000" ><span style="color:red">***</span>Overall index</th>  -->
                    </tr>
                    <tr>
                        <th style="border:1px solid #000" >General</th>
                        <th style="border:1px solid #000" >As Per Work Area</th>
                        
                        <th style="border:1px solid #000" >Part I. Mandatory Courses</th>
                        <th style="border:1px solid #000" >Part II. Courses for Selection</th>

                        <th style="border:1px solid #000">General</th>
                        <th style="border:1px solid #000">As Per Work Area</th>

                        <th style="border:1px solid #000" >Part I. Mandatory Courses</th>
                        <th style="border:1px solid #000" >Part II. Courses for Selection</th>
                    </tr>
                   </thead>
                        

                          <tbody>
                            <tr style="height: 60px;font-weight:bold">

                            <td style="border:1px solid #000" >{{$tdpmandtotal->requirement_count}}</td>
                            <td style="border:1px solid #000" >{{$tdpasperdtotal->requirement_count}}</td>
                            <td style="border:1px solid #000" >{{$mdpmandtotal->requirement_count}}</td>
                            <td style="border:1px solid #000" >{{$mdpselcoutotal->requirement_count}}</td>
                            <td style="border:1px solid #000" >{{$mandatorycoursestotal}}</td>


                            <td style="border:1px solid #000" >{{$generalcoursestotal}}</td>
                            <td style="border:1px solid #000" >{{$tdpasperdcoursestotal}}</td>
                            <td style="border:1px solid #000" >{{$mdpmandcoursestotal}}</td>
                            <td style="border:1px solid #000" >{{$mdpselcoursestotal}}</td>

                             <td style="border:1px solid #000" >{{$othercoursestotal}}</td>

                            <td style="border:1px solid #000" >{{$mandatorycompletedtotal}}</td>

                           <!-- <td style="border:1px solid #000" >N/A</td>

                            <td style="border:1px solid #000" >N/A</td>

                            <td style="border:1px solid #000" >N/A</td> -->

                            </tr>    
                         </tbody>
                           
								
							<br>
                        </table>
					
					</div>
					<br>
					<!-- <b>Note:-</b>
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
                </table> -->
			<!--  <small style=" position: relative;bottom: -30px; font-weight: 700; color: red;">Note: Data will  update with in 24 hours</small> -->
                </div>
            </div>
            </div>
        </div>
    </div>

@endsection

@push('after-scripts')
 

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
@endpush