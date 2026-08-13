@extends('backend.layouts.app')
@section('title', 'State Designation Wise Details'.' | '.app_name())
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
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.0/themes/base/jquery-ui.css">
  <link rel="stylesheet" href="/resources/demos/style.css">
  <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
  <script src="https://code.jquery.com/ui/1.13.0/jquery-ui.js"></script>
  <script>
  $( function() {
    var dateFormat = "mm/dd/yy",
      from = $( "#from" )
        .datepicker({
          maxDate: 0,
          defaultDate: "-1w",
          changeMonth: true,
          numberOfMonths: 1
        })
        .on( "change", function() {
          to.datepicker( "option", "minDate", getDate( this ) );
        }),
      to = $( "#to" ).datepicker({
        defaultDate: "+1w",
        changeMonth: true,
        numberOfMonths: 1
      })
      .on( "change", function() {
        from.datepicker( "option", "maxDate", getDate( this ) );
      });
 
    function getDate( element ) {
      var date;
      try {
        date = $.datepicker.parseDate( dateFormat, element.value );
      } catch( error ) {
        date = null;
      }
 
      return date;
    }
  } );
  </script>
<?php use App\Models\Userdetail; ?>
    <div class="card">


        <div class="card-header">
        <div class="row">
                    <div class="col-md-7">


            <h3 class="page-title d-inline">State Designation Wise Details</h3>
            </div> 
	
     
            <div class="col-md-2"> 
          
            <input type="text" class="form-control" id="from" name="from" placeholder="from">
            </div>
            <div class="col-md-2"> 
          
            <input type="text" class="form-control" id="to" name="to" placeholder="To">  
            </div>
            <div class="col-md-1"> 
            <button type="button" class="btn btn-danger statedesigper" action="javascript:void(0);" id="statedesigper">Go</button>  
</div>
	       
		</div>
       </div> 
	



        <div class="card-body">
        <div class="card-body" id="tblannualreport">
            <div class="row">       
                <div class="col-12">
                    <?php
                    date_default_timezone_set('Asia/Kolkata');
					$today =  date('d/m/Y');
                    ?>
                    <div class="table-responsive">
                    <!-- <button onclick="exportexcel()">Export</button>  -->
                        <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                            <thead>
                            	<tr style="background-color: #AFF8D2;"><th colspan="18" class="text-center"> State Details Designation wise (As on {{$today}}) </th></tr>
                                <tr style="background-color: #ffba70;"><th rowspan="2">State Name</th><th rowspan="2">Total</th><th colspan="2">Scientific/Technical Assistant A</th><th colspan="2">Scientific/Technical Assistant-B</th><th colspan="2">Scientific Officer/Engineer-SB</th><th colspan="2">Scientist-B</th><th colspan="2">Scientist-C</th><th colspan="2">Scientist-D</th><th colspan="2">Scientist-E</th><th colspan="2">Scientist-F</th></tr>

                               
                            <tr style="background-color: #ffba70;">
                                <th>Total</th>
                                <th>Completed At least one course</th>
                                <th>Total</th>
                                <th>Completed At least one course</th>
                                <th>Total</th>
                                <th>Completed At least one course</th>
                                <th>Total</th>
                                <th>Completed At least one course</th>
                                <th>Total</th>
                                <th>Completed At least one course</th>
                                <th>Total</th>
                                <th>Completed At least one course</th>
                                <th>Total</th>
                                <th>Completed At least one course</th>
                                <th>Total</th>
                                <th>Completed At least one course</th>
                                

                            </tr>
                            </thead>
                            <tbody>
							<?php
									$i="1"; 
                                    $admin_model = new Userdetail();
							foreach ($desigwisetdpmdpcount as $d) {	
                              
                             
                               
							?>


 
							<tr>
                                <td> {{ $d->state_name }}</td>
                                <td> {{ $d->total }}</td>
								<td> {{ $d->staAtotal }}</td>
								<td> {{$d->totactivestA}}</td>
                                <td> {{$d->staBtotal }}</td>
                                <td> {{$d->totactivestB}}</td>
                                <td> {{$d->sosbtotal}}</td>
                                <td> {{$d->totactivesosb}}</td>

                                <td> {{ $d->scBtotal }}</td>
								<td> {{$d->totactivescB}}</td>
                                  <td> {{ $d->scCtotal }}</td>
								<td> {{$d->totactivescC}}</td>
                                  <td> {{ $d->scDtotal }}</td>
								<td> {{$d->totactivescD}}</td>
                                  <td> {{ $d->scEtotal }}</td>
								<td> {{$d->totactivescE}}</td>
                                  <td> {{ $d->scFtotal }}</td>
								<td> {{$d->totactivescF}}</td>
                                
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
		dom: 'lfBrtip<"actions">',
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
 	<script>
    
	$(".statedesigper").click(function(){
        
           $("#wait").css("display", "block");
            
                 $("#myTable > tbody").empty();
               
				 	var startdate=jQuery('#from').val();	
					var enddate=jQuery('#to').val();
			
			
				if(startdate=='' && enddate==''){
					alert("select start Date and end date");
				return false;
				}
				var route = '{{route('admin.state-designation-wise-ajax')}}';

				$.ajax({
					url: route,
					type: "GET",
					dataType: "json",
					data:{ startdate:startdate,enddate:enddate,_token:"{{csrf_token()}}" },

					before_send: function (){
						$('.modal-body').html('Please wait...');
                        $('#myTable > tbody').html('Please wait...');
                       
					},
					success:function(data) {
                          $("#wait").css("display", "none");
                     
                        $('#myTable').empty();
                       
						$.each(data, function(stdkey, stdValue) {
                            $.each(stdValue, function(key, val) {
                                if(stdkey=="desigwisetdpmdpcount"){
                                    
									
                                   tbody = '';
                                  
										
								  tbody += '<tr><td>'+val.state_name+'</td><td>'+val.total+'</td><td>'+val.staAtotal+'</td><td>'+val.totactivestA+'</td><td>'+val.staBtotal+'</td><td>'+val.totactivestB+'</td><td>'+val.sosbtotal+'</td><td>'+val.totactivesosb+'</td><td>'+val.scBtotal+'</td><td>'+val.totactivescB+'</td><td>'+val.scCtotal+'</td> <td>'+val.totactivescC+'</td><td>'+val.scDtotal+'</td><td>'+val.totactivescD+'</td><td>'+val.scEtotal+'</td><td>'+val.totactivescE+'</td><td>'+val.scFtotal+'</td><td>'+val.totactivescF+'</td></tr>';                                   
                                    $('#myTable').append(tbody);
                                   
                                   
                                }
											
							});
						
                        });
							
					}
				});
	        });
       
	</script>
@endpush