@extends('backend.layouts.app')
@section('title', __('labels.backend.approvals.pervious_training').' | '.app_name())
@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.approvals.pervious_training')</h3>
		</div>
            <div class="filterPanel f-box">
                <div class="row">
                    <div class="col-md-4">
                        <p>Year</p>                
                        <select class="form-control"  name="training_year" id="training_year">
                            <option value=""> Select Year</option>
                            @foreach($year as $y)
                            <option value="{{base64_encode($y->id)}}">{{$y->year}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <p>Training</p>   
                        <select class="form-control" name="training" id="training">
                            <option value=""> Select Training</option>
                        </select>
                    </div>
                </div>
                <div class="row" id="training_data">
                	<div class="col-md-12">
                		<br>
                		<h6> Training For : <span id="desi">  </span></h6>
                		<h6> Training Duration : <span id="duration">  </span></h6>
                	</div>	
                </div>	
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
                                <th>Total Participants</th>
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
<script type="">
    $('select[name="training_year"]').on('change', function() {
            var trainingYear = $(this).val();
            //alert(departmentID); exit;
            if(trainingYear) {
                $.ajax({
                    url: 'year-wise-pervious-training-ajax/'+trainingYear,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                    	//var data = JSON.parse(response.responseText);
                        $('select[name="training"]').empty();
                        $('#desi').empty();
                        $('#duration').empty();
                        $("#training_data").hide();
                        $('#myTable').DataTable().clear();
                        $('#myTable').DataTable().destroy();
                        $("<option value=''>Select Training</option>").appendTo('select[name="training"]');
                        $.each(data, function(stdkey1, stdValue1) {
							$.each(stdValue1, function(key, val1) {
                            	$('select[name="training"]').append('<option value="'+ val1.id +'">'+ val1.title +'</option>');
                            });
                        });


                    }
                });
            }else{
                $('select[name="training"]').empty();
            }
        }); 
</script>

    <script>
           
        $(document).ready(function () {
        	$("#training_data").hide();
            var trainingId = '';
            
            $("#training").on("change", function(){
            trainingId = $(this).val();

            $("#training_data").show();
            $("#desi").val("Glenn Quagmire");
            if(trainingId) {
                $.ajax({
                    url: 'year-wise-pervious-training-details-ajax/'+trainingId,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                    	$.each(data, function(stdkey1, stdValue1) {
							$.each(stdValue1, function(key, val1) {
								$("#desi").text(val1.crt_designation);
                            	$("#duration").text(val1.duration);
                            });
                        });


                    }
                });
            }

			var route = '{{route('admin.trainings.full_pervious_training')}}';
            
			
          
			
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
								columns: [ 1, 2, 3, 4, 5, 6, 7, 8, 9]

							}
						},
						{
							extend: 'pdf',
							exportOptions: {
								columns: [ 1, 2, 3, 4, 5, 6, 7, 8, 9]
							}
						},
						'colvis'
					],
                    "ajax":{
                        "url": route,
                        "dataType": "json",
                        "type": "POST",
                        "data":{ trainingId:trainingId,_token:"{{csrf_token()}}" }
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