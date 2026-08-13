@extends('backend.layouts.app')
@section('title', __('labels.backend.approvals.title').' | '.app_name())
@section('content')
<style>
    .app, app-dashboard, app-root {
    /* display: -webkit-box;
    display: -ms-flexbox; */
    display: block;
    }
</style>
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.approvals.title')</h3>
        <div class="float-right d-none">
            <p style="color:#000"><b>@lang('labels.backend.dashboard.current_year_label') :</b> {{$year->year}}</p>
        </div>

        <div class="row" style="margin-top: 20px;">
            <div class="col-md-0" style="margin-left: 2%;">
                    <label class="recontrol-label "><b>Financial Year</b></label>
                </div>
                <div class="col-md-2">
                    <select id="yearFromDb" class=" form-control yearFromDb">
                        @foreach($yearData as $keyyearid => $valueyearvalue)
                            @if($year->id==$keyyearid)
                            <option value="{{$keyyearid}}" selected>{{$valueyearvalue}} - {{$valueyearvalue+1}}</option>
                            @else
                            <option value="{{$keyyearid}}">{{$valueyearvalue}} - {{$valueyearvalue+1}}</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div class="col-md-0">
                    <label class="recontrol-label "><b>Track</b></label>
                </div>
                <div class="col-md-2">
                    <select class="form-control selectpicker" name="track[]" title="Select Track" id="track" multiple="multiple" data-live-search="true" data-actions-box="true">
                        @foreach($track as $val)
                            <option value="{{$val['id']}}">{{$val['name']}}</option>
                        @endforeach
                    </select>
                </div>
            
        </div>
    </div>
        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                  
                    <div class="table-responsive">
                        <table id="myTable"
                               class="table table-bordered table-striped  dt-select newmytable">
                            <thead>
                            <tr>

                              
                                <th>@lang('labels.general.sr_no')</th>
                                <th>Training Category</th>
                                <th>Mode Of Training</th>
                                <th>Training Name</th>
                                <th>Venue</th>
                                <th>Last Date Of Nomination (DD-MM-YYYY) </th>
                                <th>Duration (DD-MM-YYYY) </th>
                                <th>Participants (Designation)</th>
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
<div class="modal fade bd-example-modal-lg crt_details" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Training View</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body training-view-modal">

            </div>
        </div>
    </div>
</div>
@endsection

@push('after-scripts')


    <script>
           
        $(document).ready(function () {
            $('#yearFromDb').select2();
            // Initialize selectpicker
            $('.selectpicker').selectpicker();

            var yearId = $('#yearFromDb').val();
            var track = $('#track').val();
            runTrainingList(yearId,track);

            $('.yearFromDb').change(function(){
                var yearId=$(this).val();
                var track = $('#track').val();
                runTrainingList(yearId,track);
            });

            $('#track').change(function(){
                var track=$(this).val();
                var yearId = $('#yearFromDb').val();
                runTrainingList(yearId,track);
            });

            function runTrainingList(yearId,track) {
			
            var route = '{{route('admin.trainings.full_training_list')}}';
            
            $('#myTable').DataTable().destroy();

			$('#myTable').DataTable({
					processing: true,
					serverSide: false,
					iDisplayLength: 50,
					retrieve: true,
					dom: 'lfBrtip<"actions">',
					lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
					buttons: [
						{
							extend: 'csv',
							exportOptions: {
								columns: [ 1, 2, 3, 4, 5, 6, 7 ]

							}
						},
						{
							extend: 'pdf',
							exportOptions: {
								columns: [ 1, 2, 3, 4, 5, 6, 7 ]
							}
						},
						'colvis'
					],
                    "ajax":{
                        "url": route,
                        "dataType": "json",
                        "type": "POST",
                        "data":{ year_id:yearId,_token:"{{csrf_token()}}",track:track }
                    },
					
					"columns": [
						
						{data: "DT_RowIndex", name: 'DT_RowIndex'},
						{data: "trainingcategory", name: 'trainingcategory'},
                        {data: "mode_of_training", name: 'mode_of_training'},
						{data: "title", name: 'title'},
						{data: "address", name: 'address'},
                        {data: "date_of_nomination", name: 'date_of_nomination'},
						{data: "duration", name: 'duration'}, 
                        {data: "design", name: 'design'}, 
                        {data: "nomination", name: 'nomination'}, 
						
					],
					columnDefs: [
						{"width": "auto", "targets": 1},
						{"className": "dg_dashboard_second_crt_user newuser", "targets": [1]}
					],
					createdRow: function (row, data, dataIndex) {
						$(row).attr('data-entry-id', data.id);
						
					
					},			
					
                
				});
            }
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