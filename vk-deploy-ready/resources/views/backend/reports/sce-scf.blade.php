@extends('backend.layouts.app')
@section('title', 'Scientist-E and Scientist-F Details'.' | '.app_name())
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

</style>
<?php use App\Models\Userdetail; ?>
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Scientist-E and Scientist-F</h3>
            <div class="float-right">
	          
	        </div>
	      
		</div>
		
        <div class="card-body">
        <button onclick="exportexcel()">Export</button> 
        <div class="card-body" id="tblannualreport">
            <div class="row">
                
           
    
                            <!-- <div class="col-md-12 text-right">
                              <a href="javascript:void(0)" class="btn bt-success bt-sm  text-white" id="btnExport">
                                  <i class="fa fa-file-excel-o"></i> Export Data Excel
                                </a>  
                                
                            </div>  -->

                <div class="col-12">
                    <?php
                    date_default_timezone_set('Asia/Kolkata');
					$today =  date('d/m/Y');
                    ?>
                    <div class="table-responsive">
                    
                        <table id="myTable" class="table table-bordered table-striped  dt-select newmytable" style="border:1px solid black">
                            <thead>
                            	<tr style="background-color: #AFF8D2"><th colspan="13" class="text-center"> TDP and MDP Course Completion Rangewise Statistics (As on {{$today}}) </th></tr>
                                <tr style="background-color: #ffba70"><th rowspan="3">State Name</th><th colspan="6">Scientist-E</th><th colspan="6">Scientist-F</th></tr>

                                <tr style="background-color: #ffba70"><th rowspan="2">Total Scientist-E</th><th colspan="5">Course Completed by Users</th> <th rowspan="2">Total
Scientist-F </th><th colspan="5">Course Completed by Users</th></tr>     

                            <tr style="background-color: #ffba70;">
                               
                            
							
                                <th>=1(NOS)</th>
                                <th>2-5(NOS)</th>
                                <th>6-9(NOS) </th>
                                <th>>9(NOS) </th>
                                <th>Total </th>

                                
                                <th>=1(NOS)</th>
                                <th>2-5(NOS)</th>
                                <th>6-9(NOS) </th>
                                <th>>9(NOS) </th>
                                <th>Total </th>
                                
                              
                            </tr>
                            </thead>
                            <tbody >
								<?php
									$i="1"; 
                                    $admin_model = new Userdetail();
							foreach ($desigwisetdpmdpcount as $d) {	
                              
                             
                               
							?>
							<tr style="border:1px solid black">
                        

							<td> {{ $d->state_name }}</td>
								<td> {{ $d->destotsce }}</td>
								<td> {{$d->eqonesce}}</td>
                                <td> {{$d->twoandfivesce }}</td>
                                <td> {{$d->sixandninesce}}</td>
                                <td> {{$d->grtninesce}}</td>
                                <td> {{$d->totalsce}}</td>

                                <td> {{ $d->destotscf }}</td>
								<td> {{$d->eqonescf}}</td>
                                <td> {{$d->twoandfivescf }}</td>
                                <td> {{$d->sixandninescf}}</td>
                                <td> {{$d->grtninescf}}</td>
                                <td> {{$d->totalscf}}</td>
							</tr>
							<?php 
							$i++; 
						 } 
						 ?>
							</tbody>
                        </table>
					</div>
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
	
	$(document).ready(function () {
    $('#myTable').DataTable({
        "lengthMenu": [[10, 50, 100,-1], [10, 50, 100,  "All"]],
        dom: 'Blfrtip',
        stateSave: true,
        "scrollX": true,
        buttons: [
            {
                extend: 'copyHtml5',
                exportOptions: {
                    columns: [0, ':visible']
                }
            },
            {
                extend: 'excelHtml5',
                exportOptions: {
                    columns: ':visible'
                }
            },
            {
                extend: 'pdfHtml5',
                exportOptions: {
                    columns: [0, 1, 2,3,4,5,6,7,8,9,10]
                }
            },
            'colvis'
        ]
    });
});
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
    $('#btnExport').click(function() {
     XLExport("myTable");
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
        tab_text = tab_text.replace(/<,img[^>]*>/gi, ""); // remove if u want images in your table
        tab_text = tab_text.replace(/<input[^>]*>|<\/input>/gi, ""); // remove input params
        sa = window.open('data:application/vnd.ms-excel,filename=filename.xls,' + encodeURIComponent(tab_text));
        return (sa);
    }
 </script>
@endpush