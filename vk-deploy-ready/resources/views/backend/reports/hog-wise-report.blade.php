@extends('backend.layouts.app')
@section('title', __('HOG wise Statistics of Completed/In-progress Courses').' | '.app_name())
@section('content')
@push('after-style')

@endpush
<style>
.text-white {
    color: #fff !important;
    background-color: #1e74c5;
    margin-bottom: 15px;
    border: 2px solid #252580;
}</style>
<?php use App\Models\Userdetail; ?>
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">HOG wise Statistics of Completed/In-progress Courses</h3>
            <div class="float-right">
	            <!-- <p style="color:#000"><b>@lang('labels.backend.dashboard.current_year_label') :</b> {{$year->year}}</p> -->
	        </div>
	        <!-- <select id="yearFromDb" class="yearFromDb">
				@foreach($yearData as $keyyearid => $valueyearvalue)
                    @if($keyyearid==$year->id)
                        <option value="{{$year->year}}" selected>{{$year->year}}</option>
                    @else
                        <option value="{{$valueyearvalue}}">{{$valueyearvalue}}</option>
                    @endif
                @endforeach
			</select> -->
		</div>
		
        <div class="card-body" id="tblannualreport">
            <div class="row"> 
                <div class="col-12">
                    
                    <div class="table-responsive">
                         <button onclick="exportexcel()">Export</button> 
                         <div class="col-md-12 text-right">
                              <a href="javascript:void(0)" class="btn bt-success bt-sm  text-white" id="btnExport">
                                  <i class="fa fa-file-excel-o"></i> Export Data Excel
                                </a>  
                               
                            </div>
						<table id="table2excel" class="table table-bordered table-striped display " width="100%">
                            <thead>
                            <tr>
								<th rowspan="2">@lang('labels.general.sr_no')</th>
								<th rowspan="2">HOG Name</th>
								<th rowspan="2">HOD Name</th>
                                <th rowspan="2">@lang('labels.backend.top_ten.fields.emp_code')</th>
                                <th rowspan="2">Emp. Name</th>
                                <th rowspan="2">Designation</th>
                                <th rowspan="2">Place of Posting</th>
                                <th rowspan="2">State</th>
                              <th colspan="3">Mandatory Course</th>
                              <th colspan="3">TDP Courses Completed</th>
                                <th colspan="3">MDP Courses Completed</th>
                               <th rowspan="2">Total Courses<br/>Completed</th>
                                <th colspan="3">Courses Inprogress</th>
                            </tr>
                            <tr style="font-weight: bold;">
                            <td>TDP</td><td>MDP</td><td>Total</td>
                            <td>Mandatory</td><td>Optional</td><td>Total</td>
              <td>Mandatory</td><td>Optional</td><td>Total</td>
                            <td>TDP</td><td>MDP</td><td>Total</td>
                        </tr>
                            </thead>
                            <tbody class="noExl">
                            	
                            	@foreach($hog_list as $hog)
	                            	<?php 
	                            	$admin_model = new Userdetail(); 
	                            	$data = $admin_model->hodlist($hog->emp_code); 
	                            	?>
	                            	
                            	<tr style="background-color: #e1ed3b">
                            		<td></td>
                            		<td colspan="20">{{$hog->employee_name}} ( {{$hog->emp_code}} )</td>
                            	</tr>
                            		@foreach ($data as $key => $values) 
	                            		<?php $repdata = $admin_model->hodreplist($values->hodempcode); ?>
	                            		<tr  style="background-color: #03cafc">
	                            			<td></td>
	                            			<td></td>
	                            			<td colspan="19">{{ $values->hod_name}} ( {{$values->hodempcode}} )</td>
	                            		</tr>
	                            		<?php $i=1; ?>
		                            		@foreach ($repdata as $key => $rep) 
		                            		<tr>
		                            			<td>{{$i}}</td>
		                            			<td></td>
		                            			<td></td>
		                            			<td>{{$rep->empcode}}</td>
		                            			<td>{{$rep->emp_name}}</td>
		                            			<td>{{$rep->designation}}</td>
		                            			<td>{{$rep->placeofposting}}</td>
		                            			<td>{{$rep->state}}</td>



		                            			<?php
                                                //  $allocated = $admin_model->mandatorycourse($rep->empcode); 
                                                   $tdptotalcompcurrentyrar= $admin_model->tdptotalcompcurrentyrar($rep->empid,$rep->designation);
                                               $mdptotalcompcurrentyrar= $admin_model->mdptotalcompcurrentyrar($rep->empid,$rep->designation);
                                                 $allocated = $admin_model->mdpallocated($rep->designation);
                                                 $desigwisecompleted = $admin_model->desigwisecompleted($rep->empid,$rep->designation);
                                                 $desigwiseinprogress = $admin_model->mdpinprogress($rep->empid,$rep->designation);
                                                  $tdpallocated = $admin_model->tdp_allocated($rep->designation);
                                                  $totalallocated=$allocated +$tdpallocated;
                                                  $desigwisetdpcompleted = $admin_model->desigwisetdpcompleted($rep->empid,$rep->designation);
                                                   if($desigwisetdpcompleted==" " || $desigwisetdpcompleted==null){
                                                     $desigwisetdpcompleted=0;
                                                 }
                                                  $totalcompleted=$desigwisetdpcompleted +$desigwisecompleted;
                                                  $desigwiseinchapterstudenttdp = $admin_model->tdp_inprogress($rep->empid,$rep->designation);
                                                  $desigwiseinprogresstdp = $desigwiseinchapterstudenttdp-$desigwisetdpcompleted;
                                                  if($desigwiseinprogresstdp<0){
                                                     $desigwiseinprogresstdp=0;
                                                  }
                                                  $totalprogress=$desigwiseinprogress +$desigwiseinprogresstdp;
                                                  $othertdpcourses=$tdptotalcompcurrentyrar-$desigwisetdpcompleted;
                $othermdpcourses=$mdptotalcompcurrentyrar-$desigwisecompleted;
            $totaltdpandmdp=$tdptotalcompcurrentyrar+$mdptotalcompcurrentyrar;
                                                 
                                                 
                                                 
                                                 ?>

                                            <td>{{$tdpallocated}}</td>
                                            <td>{{$allocated}}</td>
                                            <td>{{$totalallocated}}</td>
                                             <td>{{$desigwisetdpcompleted}}</td>
                                            <td>{{$othertdpcourses}}</td>
                                            <td>{{$tdptotalcompcurrentyrar}}</td>


                                    <td>{{$desigwisecompleted}}</td>
                                <td>{{$othermdpcourses}}</td>
                                <td>{{$mdptotalcompcurrentyrar}}</td>


                                             <td>{{$totaltdpandmdp}}</td>
                                             <td>{{$desigwiseinprogresstdp}}</td>
                                    <td>{{$desigwiseinprogress}}</td>
                                            <td>{{$totalprogress}}</td>

		                            			<!-- <td>{{$allocated[0]}}</td> -->
		                            			<!-- <td>{{$admin_model->hogdesigwiseenroll($rep->empid,$rep->designation)}}</td> -->
		                            			<!-- <td>{{$admin_model->desigwisecompleted($rep->empid,$rep->designation)}}</td>
		                            			<td>{{$admin_model->mdpinprogress($rep->empid,$rep->designation)}}</td> -->
		                            		</tr>
		                            		<?php $i++; ?>
		                            		@endforeach
                            		@endforeach
                            		
                            	@endforeach
                            </tbody>
                        </table>
					</div>
                </div>
            </div>
        </div>
    </div>

@endsection
@push('after-scripts')

<script type="text/javascript">
$("button").click(function(){
    	$("table").tableExport();
} );
</script>
<script>
   
    $('#btnExport').click(function() {
     XLExport("table2excel");
     });
  
        function XLExport(tableId) {
        var tab_text = "<table border='2px'><tr bgcolor='#87AFC6'>";
        var textRange;
        var j = 0;
        tab = document.getElementById(tableId);
        for (j = 0 ; j < tab.rows.length ; j++) {
            tab_text = tab_text + tab.rows[j].innerHTML + "</tr>";
        }
        tab_text = tab_text + "</table>";
        tab_text = tab_text.replace(/<A[^>]*>|<\/A>/g, "");//remove if u want links in your table
        tab_text = tab_text.replace(/<img[^>]*>/gi, ""); // remove if u want images in your table
        tab_text = tab_text.replace(/<input[^>]*>|<\/input>/gi, ""); // remove input params
        sa = window.open('data:application/vnd.ms-excel,filename=filename.xls,' + encodeURIComponent(tab_text));
        return (sa);
    }
 </script>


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


@endpush