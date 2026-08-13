@extends('backend.layouts.app')
@section('title', __('HOG wise Statistics of Pursuing Courses').' | '.app_name())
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
            <h3 class="page-title d-inline">HOG wise Statistics of Officer Pursuing Courses</h3>
            <div class="float-right">
	            <p style="color:#000"><b>@lang('labels.backend.dashboard.current_year_label') :</b> {{$year->year}}</p>
	        </div>
	        <select id="yearFromDb" class="yearFromDb">
				@foreach($yearData as $keyyearid => $valueyearvalue)
                    @if($keyyearid==$year->id)
                        <option value="{{$year->year}}" selected>{{$year->year}}</option>
                    @else
                        <option value="{{$valueyearvalue}}">{{$valueyearvalue}}</option>
                    @endif
                @endforeach
			</select>
		</div>
		
        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                    
                    <div class="table-responsive">
                        
                        <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                            <thead>
                            <tr>
								<th>@lang('labels.general.sr_no')</th>
                                <th>Emp Code</th>
                                <th>HoG Name</th>
								<th>State/Head Qarter</th>
                                <th>Total no of users</th>
                                <th>Total no of users pursuing courses</th>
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
			var d = new Date();
				var month = d.getMonth()+1;
				var day = d.getDate();
				var year = d.getFullYear();
				const date = day+"/"+month+"/"+year;

				var route = '{{route('admin.trainings.hog-wises')}}';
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
							extend: 'csv',
							title: 'HOG wise Statistics of NIC Officers Pursuing Vidyakosh Courses (As on '+date+')',
							exportOptions: {
								columns: [0, 1, 2, 3 ,4  ]

							},
							customize: function(doc) {
						     	doc.defaultStyle.alignment = 'center';
						     	doc.styles.tableHeader.alignment = 'center';
						    },
						},
						{
							extend: 'pdf',
							title: 'HOG wise Statistics of NIC Officers Pursuing Vidyakosh Courses (As on '+date+')',
							exportOptions: {
								columns: [0, 1, 2, 3 ,4 ]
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
						{data: "empcode", name: 'empcode'},
						{data: "hogname", name:'hogname'},
						{data: "state", name:'state'},
						{data: "noofuser", name: 'noofuser'},
                        {data: "course", name: 'course'}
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

				var route = '{{route('admin.trainings.hog-wises')}}';
				
                $('#myTable').DataTable().destroy();
				$('#myTable').DataTable({
					processing: true,
					serverSide: true,
					iDisplayLength: 10,
					retrieve: true,
					dom: 'lfBrtip<"actions">',
					buttons: [
						{
							extend: 'csv',
							title: 'HOG wise Statistics of NIC Officers Pursuing Vidyakosh Courses (As of '+yearId+')',
							exportOptions: {
								columns: [0, 1, 2, 3 ,4 ]

							},
							customize: function(doc) {
						     	doc.defaultStyle.alignment = 'center';
						     	doc.styles.tableHeader.alignment = 'center';
						    },

						},
						{
							extend: 'pdf',
							title: 'HOG wise Statistics of NIC Officers Pursuing Vidyakosh Courses (As of '+yearId+')',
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
                        "data":{ year_id:yearId,_token:"{{csrf_token()}}" }
                    },
					
					"columns": [
						
						{data: "DT_RowIndex", name: 'DT_RowIndex'},
						{data: "empcode", name: 'empcode'},
						{data: "hogname", name:'hogname'},
						{data: "state", name:'state'},
						{data: "noofuser", name: 'noofuser'},
                        {data: "course", name: 'course'}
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