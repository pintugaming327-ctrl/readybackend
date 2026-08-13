@extends('backend.layouts.app')
@section('title', 'Designation Wise Details'.' | '.app_name())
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
            <h3 class="page-title d-inline"> Designation Wise Details</h3>
            <div class="float-right">
	          
	        </div>
	      
		</div>
		
        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                    <?php
                    date_default_timezone_set('Asia/Kolkata');
					$today =  date('d/m/Y');
                    ?>
                    <div class="table-responsive">
                        
                        <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                            <thead>
                            	<tr><th colspan="10" class="text-center">  Designation Wise Details (As on {{$today}}) </th></tr>
                            <tr>
								<th>Sr. No.</th>
                                <th>Designation</th>
                                <th>Total Users </th>
                                <th>TDP </th>
                                <th>MDP </th>
                                
                              
                            </tr>
                            </thead>
                            <tbody>
								<?php
									$i="1"; 
                                    $admin_model = new Userdetail();
							foreach ($desigwisetdpmdpcount as $d) {	
                              
                                $mdptotaldesigwise = $admin_model->mdptotaldesigwise( $d->desig);
                                $tdptotaldesigwise = $admin_model->tdptotaldesigwise( $d->desig);
                               
							?>
							<tr>
								<td> {{ $i }}</td>
								<td> {{ $d->designation }}</td>
								<td> {{ $d->totusers }}</td>
                                <td> {{$tdptotaldesigwise[0]->course_completed }}</td>
                                <td> {{ $mdptotaldesigwise[0]->course_completed}}</td>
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
                    columns: [0, 1, 2]
                }
            },
            'colvis'
        ]
    });
});
	</script>
@endpush