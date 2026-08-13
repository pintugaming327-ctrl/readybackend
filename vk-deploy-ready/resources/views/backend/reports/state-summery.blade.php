@extends('backend.layouts.app')
@section('title','Statewise Summary'.' | '.app_name())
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
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Statewise Summary</h3>
            <!-- <div class="float-right">
	            <p style="color:#000"><b>@lang('labels.backend.dashboard.current_year_label') :</b> {{$year->year}}</p>
	        </div> -->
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
		
        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                    
                    <div class="table-responsive">
					<?php
                    date_default_timezone_set('Asia/Kolkata');
					$today =  date('d/m/Y');
                    ?>
                        <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                            <thead>
							<tr style="background-color: #AFF8D2;"><th colspan="13" class="text-center"> Statewise Summary of NIC Officers Pursuing Vidyakosh Courses (As on {{$today}}) </th></tr>
                            <tr>
								<th>Sr No.</th>
								<th>State</th>
                                <th>Total employees</th>
                                <th>Employees completed at least one course </th>
                                <th>Employees pursuing first course </th>
                            </tr>
                            </thead>
                            <tbody></tbody>
                            <!-- <tfoot>
						    <tr>
						      <th colspan="3" style="text-align:right">Total:</th>
						      <th></th>
						    </tr>
						  </tfoot> -->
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
			var d = new Date();
				var month = d.getMonth()+1;
				var day = d.getDate();
				var year = d.getFullYear();
				const date = day+"/"+month+"/"+year;

				var route = '{{route('admin.trainings.statewise-summerys')}}';
				yearId = $("#yearFromDb").val();
				
                $('#myTable').DataTable().destroy();
				$('#myTable').DataTable({
					processing: true,
					serverSide: true,
					iDisplayLength: 10,
					retrieve: true,
					lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
    				dom: 'lfBrtip<"actions">',
					buttons: [
						{
							extend: 'excel',
							title: 'Statewise Summary of NIC Officers Pursuing/Completed Vidyakosh Courses (As on ' +date+')',
							exportOptions: {
								columns: [0, 1, 2, 3, 4 ]

							}
							 
						},
						{
							extend: 'pdf',
							title: 'Statewise Summary of NIC Officers Pursuing/Completed Vidyakosh Courses (As on ' +date+')',
							
						    footer: true,
							exportOptions: {
								columns: [0,  1, 2, 3, 4 ]
							},
							customize: function(doc) {
						     	doc.defaultStyle.alignment = 'center';
						     	doc.styles.tableHeader.alignment = 'center';
						    },
						},
						'colvis'
					],
					/*"footerCallback": function(row, data, start, end, display) {
				        var api = this.api(),
				          data;

				        // Remove the formatting to get integer data for summation
				        var intVal = function(i) {
				          return typeof i === 'string' ?
				            i.replace(/[\$,]/g, '') * 1 :
				            typeof i === 'number' ?
				            i : 0;
				        };

				        // Total over all pages
				        total = api
				          .column(2)
				          .data()
				          .reduce(function(a, b) {
				            return intVal(a) + intVal(b);
				          }, 0);

				        // Total over this page
				        pageTotal = api
				          .column(2, {
				            page: 'current'
				          })
				          .data()
				          .reduce(function(a, b) {
				            return intVal(a) + intVal(b);
				          }, 0);

				        // Update footer
				        $(api.column(2).footer()).html(
				          pageTotal
				        );
				        $('#total').text(Number(pageTotal).toFixed(2));
				    },*/
                    "ajax":{
                        "url": route,
                        "dataType": "json",
                        "type": "POST",
                        "data":{ year_id:yearId,_token:"{{csrf_token()}}" }
                    },
					
					"columns": [
						
						{data: "DT_RowIndex", name: 'DT_RowIndex'},
						{data: "state", name: 'state'},
						{data: "totaluser", name: 'totaluser'},
						{data: "totalcompuser", name: 'totalcompuser'},
						{data: "totalprogress", name:'totalprogress'}
						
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
			
			var yearId = '';
			$("#yearFromDb").on("change", function(){
				yearId = $(this).val();

				var route = '{{route('admin.trainings.statewise-summerysajax')}}';
				
                $('#myTable').DataTable().destroy();
				$('#myTable').DataTable({
					processing: true,
					serverSide: true,
					iDisplayLength: 10,
					retrieve: true,
					lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
    				
					dom: 'lfBrtip<"actions">',
					buttons: [
						{
							extend: 'excel',
							title: 'Statewise Summary of NIC Officers Pursuing/Completed Vidyakosh Courses (As of ' +yearId+')',
							exportOptions: {
								columns: [0,  1, 2, 3, 4 ]

							}
							
						},
						{
							extend: 'pdf',
							title: 'Statewise Summary of NIC Officers Pursuing/Completed Vidyakosh Courses (As of ' +yearId+')',
							exportOptions: {
								columns: [0,  1, 2, 3, 4 ]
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
						{data: "state", name: 'state'},
						{data: "totaluser", name: 'totaluser'},
						{data: "totalcompuser", name: 'totalcompuser'},
						{data: "totalprogress", name:'totalprogress'}
					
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
        });

</script>
@endpush