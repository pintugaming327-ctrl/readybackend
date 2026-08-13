@extends('backend.layouts.app')
@section('title', __('labels.backend.approvals.api_title').' | '.app_name())
@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">{{$study_material->title}}</h3>
            <ol class="breadcrumb" style="border: none;padding: 0px;">
                <li><a href="{{ route('admin.study-material') }}"> Archived Study Material</a> > </li>
                <li><a href=""> APIs and API Management </a></li>
            </ol>
		</div>
        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                  
                    <div class="table-responsive">
                        <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                            <thead>
                            <tr>
                                <th>@lang('labels.general.sr_no')</th>
                                <th>Title</th>
                                <th>@lang('strings.backend.general.actions')</th>
                            </tr>
                            </thead>
                            <tbody>
							                                                                                                   	
                            </tbody>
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
        	var material_id = '{{base64_decode($_GET['material_id'])}}';
        	
			var route = '{{route('admin.trainings.full_api_material')}}';
          
			$('#myTable').DataTable({
					processing: true,
					serverSide: true,
					iDisplayLength: 10,
					retrieve: true,
					dom: 'lfBrtip<"actions">',
					buttons: [
						{
							extend: 'csv',
							exportOptions: {
								columns: [ 1, 2]

							}
						},
						{
							extend: 'pdf',
							exportOptions: {
								columns: [ 1, 2 ]
							}
						},
						'colvis'
					],
                    "ajax":{
                        "url": route,
                        "dataType": "json",
                        "type": "POST",
                        "data":{ material_id:material_id,_token:"{{csrf_token()}}" }
                    },
					
					"columns": [
						
						{data: "DT_RowIndex", name: 'DT_RowIndex'},
						{data: "title", name: 'title'}, 
                        {data: "file", name: 'file'}, 
						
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
						
					
					}
                
				});
            
           
        });

    </script>

@endpush