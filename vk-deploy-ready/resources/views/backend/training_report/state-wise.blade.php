@extends('backend.layouts.app')
@section('title', __('labels.backend.approvals.state_training').' | '.app_name())
@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.approvals.state_training')</h3>
		</div>
        
        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                  
                    <div class="table-responsive">
                        <div class="d-block">
                            <ul class="list-inline">
                                <li class="list-inline-item">
                                    <a href="{{ route('admin.trainings.index') }}"
                                       style="{{ request('show_deleted') == 1 ? '' : 'font-weight: 700' }}">{{trans('labels.general.all')}}</a>
                                </li>
                                |
                                <li class="list-inline-item">
                                    <a href="{{ route('admin.trainings.index') }}?show_deleted=1"
                                       style="{{ request('show_deleted') == 1 ? 'font-weight: 700' : '' }}">{{trans('labels.general.trash')}}</a>
                                </li>
                            </ul>
                        </div>


                        <table id="myTable"
                               class="table table-bordered table-striped  dt-select newmytable">
                            <thead>
                            <tr>
                                <th>@lang('labels.general.sr_no')</th>
                                <th>State</th>
                                <th>Total User</th>
                                <th>Scientific/Technical Assistant A</th>
                                <th>Scientific/Technical Assistant-B</th>
                                <th>Scientific Officer/Engineer-SB</th>
                                <th>Scientist-B</th>
                                <th>Scientist-C</th>
                                <th>Scientist-D</th>
                                <th>Scientist-E</th>
                                <th>Scientist-F</th>
                                <th>Scientist-G</th>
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
        	
			var route = '{{route('admin.trainings.full_state_training')}}';
            
			
          
			
			$('#myTable').DataTable({
					processing: true,
					serverSide: false,
					iDisplayLength: 50,  
                    lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
					retrieve: true,
					dom: 'lfBrtip<"actions">',
					buttons: [
						{
							extend: 'csv',
							exportOptions: {
								columns: [ 1, 2, 3, 4, 5, 6, 7, 8, 9,10,11]

							}
						},
						{
							extend: 'pdf',
							exportOptions: {
								columns: [ 1, 2, 3, 4, 5, 6, 7, 8, 9,10,11]
							}
						},
						'colvis'
					],
                    "ajax":{
                        "url": route,
                        "dataType": "json",
                        "type": "POST",
                        "data":{ _token:"{{csrf_token()}}" }
                    },
					
					"columns": [
						
						{data: "DT_RowIndex", name: 'DT_RowIndex'},
						{data: "state", name: 'state'},
						{data: "total_participants", name: 'total_participants'}, 
                        {data: "scientific_a", name: 'scientific_a'}, 
                        {data: "scientific_b", name: 'scientific_b'}, 
                        {data: "scientific_sb", name: 'scientific_sb'}, 
                        {data: "scientist_B", name: 'scientist_B'}, 
                        {data: "scientist_C", name: 'scientist_C'}, 
                        {data: "scientist_D", name: 'scientist_D'}, 
                        {data: "scientist_E", name: 'scientist_E'}, 
                        {data: "scientist_F", name: 'scientist_F'}, 
                        {data: "scientist_G", name: 'scientist_G'}
						
					],
					
					@if(request('show_deleted') != 1)
					columnDefs: [
						{"width": "5%", "targets": 0},
						{"className": "text-center", "targets": [0]}
					],
					@endif
					columnDefs: [
						{"width": "auto", "targets": 1},
						{"className": "dg_dashboard_second_crt_user", "targets": [1]}
					],
					createdRow: function (row, data, dataIndex) {
						$(row).attr('data-entry-id', data.id);
						
					
					}
                
				});
            
           
           
        });

    </script>


<script>
$(document).ready(function(){
$("#accordion").on("hide.bs.collapse show.bs.collapse", e => {
  $(e.target)
    .prev()
    .find("i:last-child")
    .toggleClass("fa-minus fa-plus");
});
});
</script>

@endpush