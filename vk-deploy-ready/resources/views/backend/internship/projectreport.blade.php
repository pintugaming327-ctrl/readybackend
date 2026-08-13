@extends('backend.layouts.app')
@section('title','projectreport'.' | '.app_name())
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
.table thead th, .table-responsive .table tbody td, table.table tbody th, .ui-tabs .ui-tabs-nav .ui-tabs-anchor {
    font-size: 13px;
    color: #60686f;
    height: 40px;
}



</style>
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.0/themes/base/jquery-ui.css">
  <link rel="stylesheet" href="/resources/demos/style.css">
  <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
  <script src="https://code.jquery.com/ui/1.13.0/jquery-ui.js"></script>
  
    <div class="card">
        <div class="card-header">
			
		 <div class="row">
                    <div class="col-md-6">
                        <h3 class="page-title d-inline">DII Summer 2022</h3>
                    </div> 
				
					</div>
		</div>

		
        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                    <?php
                    date_default_timezone_set('Asia/Kolkata');
					$today =  date('d/m/Y');
                    ?>
					
                    <div class="table-responsive" id="tableHolder" >
                        
                        <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                            <thead>

                            <tr>
									<th>Sr. No.</th>
                                    <th> Title</th>
                                    <th>Internship Report</th>
                            </tr>
                            </thead>
                           
							<tbody>
								<?php
									$i="1"; 
                                  
							foreach ($diidata as $diidataval) {	
								$year=$diidataval->year;
								$session=$diidataval->session;
								if($session=='S'){
									$sessionvar='Summer';
								}else{
									$sessionvar='Winter';
								}
							?>
							<tr>
								<td> {{ $i }}</td>
								<td> DII {{$sessionvar}} {{ $diidataval->year }}</td>
								<td>  <a href="{{url('user/dii-project-report')}}" >
				 <button type='button' class='btn btn-primary' data-toggle='modal' >View Details</button> </a></td>
                              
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

@endsection

@push('after-scripts')

	<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
	
@endpush