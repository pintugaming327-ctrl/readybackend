@extends('backend.layouts.app')
@section('title','email'.' | '.app_name())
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
                        <h3 class="page-title d-inline">Mail to DII Project Guide</h3>
                    </div> 
					<div class="col-md-6 " >
                       <button  onclick="createMail()" class="btn btn-success float-right"id="mailsend">Send mail</button>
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
                            	<tr><th colspan="10" class="text-center">Project Guide Details </th></tr>
                            <tr>
									<th>Sr. No.</th>
                                <th> Name</th>
                                <th> email</th>
                                <th>Designation</th>
								 <th>Project Name</th>
									<th>Division</th>
                                
                            </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
					</div>
                </div>
            </div>
        </div>
    </div>
<!-- The Modal -->
 <div class="modal fade bd-example-modal-lg sendModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
            
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body training-view-modal">
                <div class="container-fluid">
                      
                        <form class="form-horizontal mail_form col-12" action ="{{route('admin.maildivhead')}}" method="POST" id="mailForm">
                                <input type='hidden' name='_token' value='{{csrf_token()}}'>

                                    <div class="row">
                                        <div class="col-12 col-lg-12 form-group">
                                            <label for="z" class="control-label require">From</label>
                                            <div class="form-validation-control" ><input class="form-control required" required placeholder="From Email" required name="fromemail" type="text" value="internship-nic@nic.in"></div>
                                        </div> 
                                    </div> 
                                    <div class="row">
                                    <div class="col-12 col-lg-12 form-group">
                                        <label for="z" class="control-label require">To</label>
                                        <div class="form-validation-control" ><textarea class="form-control required toMail" required rows="3" placeholder="To Email" required name="toemail"></textarea></div>
                                    </div>
                                    </div> 
                                    <div class="row">
                                    <div class="col-12 col-lg-12 form-group">
                                        <label for="z" class="control-label require">CC</label>
                                        <div class="form-validation-control" ><textarea class="form-control ccemail required" placeholder="CC Email" required rows="1" name="ccemail"><?php echo auth()->user()->email;?></textarea></div>
                                    </div>
                                    </div> 
                                    <div class="row">
                                    <div class="col-12 col-lg-12 form-group">
                                        <label for="z" class="control-label require">Subject</label>
                                        <div class="form-validation-control" >
<input required class="form-control required" placeholder="Subject" required name="subjectemail" type="text" value="Joining of DII interns at respective Division/State regd."></div>
                                        </div> 
                                    </div>
                                    <div class="row">
                                    <div class="col-12 col-lg-12 form-group">
                                        <label for="z" class="control-label require">Description</label>
                                        <div class="form-validation-control" id="d10">
					<textarea id="mailbox" class="form-control required" rows="20" cols="40" placeholder="Add Email Content" required name="mailbox" >
        Dear Sir/Ma'am,<br/><br/>
       This is to inform you that students selected under Digital India Internship, Summer 2022 are directed to report to their respective Division/State NIC office on 1st June 2022 for two months internship under your guidance.You are requested to verify the recommendation letter from their institute and the original certificates etc.,forwarded to you through Vidyakosh portal. Please email their joining report as per format enclosed to g.thakur@nic.in. Also find enclosed the form for recording their attendance every month. The duly signed attendance form also to be emailed at the end of every month.You are requested to assign project, guide and monitor them. They are supposed to prepare Project Report and submit to you and Training Division in the last week of Internship. They may be asked to give presentation in mid term and towards the end of their Internship.
		<p>
		<br/>
		With Regards
		<br/>
		HoD (Training)
		
		<p>
      
					</textarea></div>
                                    </div> 
                                </div> 
                                <div class="row">
                                    <div class="col-12 col-lg-12">
                                        <div class="form-group row justify-content-center">
                                                
                                                    <button class="btn btn-success pull-right" type="submit">Send Mail </button>
                                        </div> 

                                    </div><!--col-->
                                </div>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('after-scripts')
	<script>
        $(document).ready(function () {
        	
			var d = new Date();
				var month = d.getMonth()+1;
				var day = d.getDate();
				var year = d.getFullYear();
				const date = day+"/"+month+"/"+year;

				var route = '{{route('admin.internship-mailer-projectguide-data')}}';
				yearId = $("#yearFromDb").val();
				
                $('#myTable').DataTable().destroy();
				$('#myTable').DataTable({

					processing: true,
					serverSide: true,
					iDisplayLength: 10,
					retrieve: true,
					dom: 'lfBrtip<"actions">',
					buttons: [
						{
							extend: 'excel',
							title: 'Top 10 Performers of Vidyakosh (As on '+date+')',
							exportOptions: {
								columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9 ]

							}
						},
						{
							extend: 'pdf',
							title: 'Top 10 Performers of Vidyakosh (As on '+date+')',
							exportOptions: {
								columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9 ]
							},
							customize: function(doc) {
						     	doc.defaultStyle.alignment = 'center';
						     	doc.styles.tableHeader.alignment = 'center';
						    },
						},
						'colvis'
					],
                    "ajax":{
                        "url": route,
                        "dataType": "json",
                        "type": "POST",
                        "data":{ year_id:yearId,_token:"{{csrf_token()}}" }
                    },
					
					"columns": [
						
						{data: "DT_RowIndex", name: 'DT_RowIndex'},
					
						{data: "name", name:'name'},
					
						{data: "email", name: 'email'},
                        {data: "designation", name: 'designation'},
						 {data: "division_name", name: 'division_name'},
						 {data: "division", name: 'division'}
						
					],
					@if(request('show_deleted') != 1)
					columnDefs: [
						{"width": "5%", "targets": 0},
						{"className": "text-center", "targets": [0]}
					],
					@endif
					columnDefs: [
						{"width": "auto", "targets": 1},
						{"className": "dg_dashboard_second_crt_user newuser", "targets": [1]}
					],
					createdRow: function (row, data, dataIndex) {
						$(row).attr('data-entry-id', data.id);
						
					
					},
					
					language:{
						url : "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/{{$locale_full_name}}.json",
						buttons :{
							colvis : '{{trans("datatable.colvis")}}',
							pdf : '{{trans("datatable.pdf")}}',
							csv : '{{trans("datatable.csv")}}',
						}
					}
				
				});
			
			
		
        });

</script>
<script>
   function createMail(){
	   debugger
	     $.ajax({
              url:"{{ route('admin.projectheadmail') }}",
               data: {
                   val: 5,
                    _token: '{{ csrf_token() }}'
                },
              type: "GET",
              dataType: "json",
              success:function(data) { 
			  		var email='';
							$.each( data, function( key, value ) {
							//var email =value['email'];
							 email += value['email'] +',';
						});
						email = email.replace(/,\s*$/, "");
         $('.toMail').val(email);        
				


                     
              }
          });
	   
	
        $('.sendModal').modal('show');
        }

</script>
<script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
<script>
        CKEDITOR.replace( 'mailbox' );
</script>
		
	<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
	
@endpush