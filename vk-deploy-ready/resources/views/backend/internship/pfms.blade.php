@extends('backend.layouts.app')
@section('title','pfms'.' | '.app_name())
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
                        <h3 class="page-title d-inline">PFMS Details</h3>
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
                            	<tr><th colspan="10" class="text-center"> PFMS Detils For Selected interns </th></tr>
                            <tr>
									<th>Sr. No.</th>
                                    <th>Arn No.</th>
                                    <th> Name</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
									<th>Bank Details</th>
								    <th>PFMS Details</th>
								    <th>Action</th>

                            </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
					</div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('after-scripts')
	<script>
        $(document).ready(function () {
        	
		

				var route = '{{route('admin.pfms-details-data')}}';
			
				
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
							title: 'Pfms Details',
							exportOptions: {
								columns: [0, 1, 2, 3, 4]

							}
						},
						{
							extend: 'pdf',
							title: 'Pfms Details',
							exportOptions: {
								columns: [0, 1, 2, 3, 4 ]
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
                        "data":{_token:"{{csrf_token()}}" }
                    },
					
					"columns": [
						
						{data: "DT_RowIndex", name: 'DT_RowIndex'},
					
						{data: "arn_no", name:'arn_no'},
						{data: "name", name:'name'},
						{data: "email", name: 'email'},
                        {data: "mobile", name: 'mobile'},
						 {data: "bankdetails", name: 'bankdetails'},
						 {data: "pfms", name: 'pfms'},
						 {data: "pfmsapprovebtn", name: 'pfmsapprovebtn'}
						 
						
					],
					@if(request('show_deleted') != 1)
					columnDefs: [
						{"width": "5%", "targets": 0},
						{"className": "text-center", "targets": [0]}
					],
					@endif
					columnDefs: [
						{"width": "auto", "targets": 1},
						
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

function pfmsaction(id){
	
     var arn_no=id;
      $.ajax({
              url:"{{ route('admin.pfmsaction') }}",
               data: {
                   val: arn_no,
                    _token: '{{ csrf_token() }}'
                },
              type: "POST",
              dataType: "json",
              success:function(data) {
                  if(data == "true"){
                      location.reload();
                  }else{
                      location.reload();
                  }
              }
          });
  }


  function pfmsreject(id){
	
	var arn_no=id;
	 $.ajax({
			 url:"{{ route('admin.pfmsreject') }}",
			  data: {
				  val: arn_no,
				   _token: '{{ csrf_token() }}'
			   },
			 type: "POST",
			 dataType: "json",
			 success:function(data) {
				 if(data == "true"){
					 location.reload();
				 }else{
					 location.reload();
				 }
			 }
		 });
 }


  </script>



	<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
	
@endpush