@extends('backend.layouts.app')
@section('title', __('labels.backend.state_summery.title').' | '.app_name())
@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.state_summery.title')</h3>
            <div class="float-right">
	            <p style="color:#000"><b>@lang('labels.backend.dashboard.current_year_label') :</b> {{$year->year}}</p>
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
		
        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                    
                    <div class="table-responsive">
                        
                        <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                            <thead>
                            <tr>
								<th>@lang('labels.general.sr_no')</th>
								<th>@lang('labels.backend.state_summery.fields.state')</th>
                                <th>@lang('labels.backend.state_summery.fields.total_user')</th>
                                <th>@lang('labels.backend.state_summery.fields.enroll_user')</th>
                                <th>@lang('labels.backend.state_summery.fields.comp_user')</th>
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

				var route = '{{route('admin.trainings.mdp-statewise-summerys')}}';
				
				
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
							extend: 'csv',
							title: 'Statewise Summary of NIC Officers Pursuing/Completed Vidyakosh Courses (As on ' +date+')',
							exportOptions: {
								columns: [0, 1, 2, 3, 4 ]

							},
							customize: function(doc) {
						     	doc.defaultStyle.alignment = 'center';
						     	doc.styles.tableHeader.alignment = 'center';
						    },
							 
						},
						{
							extend: 'excel',
							title: 'Statewise Summary of NIC Officers Pursuing/Completed Vidyakosh Courses (As on ' +date+')',
							exportOptions: {
								columns: [0, 1, 2, 3, 4 ]

							},
							 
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
                        "data":{ _token:"{{csrf_token()}}" }
                    },
					
					"columns": [
						
						{data: "DT_RowIndex", name: 'DT_RowIndex'},
						{data: "state", name: 'state'},
						{data: "totaluser", name: 'totaluser'},
						{data: "totalenrolluser", name:'totalenrolluser'},
						{data: "totalcompuser", name: 'totalcompuser'}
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
@endpush