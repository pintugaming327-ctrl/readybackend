@extends('backend.layouts.app')
@section('title', __('labels.backend.attended.title').' | '.app_name())
@section('content')
<style>
	.select2-container--default .select2-selection--multiple:before {
    content: ' ';
    display: block;
    position: absolute;
    border-color: #888 transparent transparent transparent;
    border-style: solid;
    border-width: 5px 4px 0 4px;
    height: 0;
    right: 6px;
    margin-left: -4px;
    margin-top: -2px;top: 50%;
    width: 0;cursor: pointer
}

.select2-container--open .select2-selection--multiple:before {
    content: ' ';
    display: block;
    position: absolute;
    border-color: transparent transparent #888 transparent;
    border-width: 0 4px 5px 4px;
    height: 0;
    right: 6px;
    margin-left: -4px;
    margin-top: -2px;top: 50%;
    width: 0;cursor: pointer
}
.dt-no_of_attaindies{
    width: 2% !important;
}
</style>

    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Training Completion Status</h3>
		</div>
         <div class="filterPanel f-box">
         <div class="row">
		<div class="col-md-2">
       <p>Year<span class="recontrol-label require"></span></p>                
            <select class="form-control selectpicker" name="year[]" id="year" multiple="multiple" title="Select Year" data-live-search="true" data-actions-box="true">
                @foreach($year as $year)
                    <option value="{{$year->id}}"> {{$year->year}} </option>
                @endforeach
            </select> 
       </div>
					
       <div class="col-md-2">
        <p>Track<span class="recontrol-label require"></span></p>   
            <select class="form-control selectpicker" name="track[]" id="track" multiple="multiple" title="Select Track" data-live-search="true" data-actions-box="true">
                @foreach($trackList as $tr)
                    <option value="{{$tr->id}}"> {{$tr->name}} </option>
                @endforeach
            </select> 
       </div>

       <div class="col-md-7">
        <p>Training<span class="recontrol-label require"></span></p>   
            <select class="form-control selectpicker" name="training[]" id="training" multiple="multiple" title="Select Training" data-live-search="true" data-actions-box="true">
                <!-- Options will be populated here based on AJAX response -->
            </select> 
       </div>
                  

				  <div class="col-md-1">
                        <p style="padding-top:15px;"></p>   
                        <input type="button" name="b1" id="b1" value="Search" class="btn btn-success" >
                    </div>
                </div>

            </div>

        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                    <div class="table-responsive">
                        <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                            <thead>
                                <tr>
                                    <th rowspan="2">@lang('labels.general.sr_no')</th>
                                    <th rowspan="2">Year</th>
                                    <th rowspan="2">Track</th>
                                    <th rowspan="2">Training</th>
                                    <th rowspan="2">Start Date</th>
                                    <th rowspan="2">End Date</th>
                                    <th colspan="3" style="text-align: center;">Upload Status</th>
                                </tr>
                                <tr>
                                    <th>Attendance</th>
                                    <th>Training Material</th>
                                    <th>Test Marks</th>
                                </tr>
                            </thead>
                            
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('after-scripts')
<script src="https://momentjs.com/downloads/moment.min.js"></script>
<script>
$(document).ready(function () {

    $('#year').change(function() {
        $('#track').val(null).selectpicker('refresh');
        $('#training').val(null).selectpicker('refresh');
    });

    $('#track').change(function() {
        // Get selected track and year
        var selectedTracks = $('#track').val();
        var selectedYears = $('#year').val();
        // Check if both are selected
        if (selectedTracks.length > 0 && selectedYears.length > 0) {
            $.ajax({
                url: APP_URL + '/user/getTrainingData/',
                method: 'POST',
                data: {
                    tracks: selectedTracks,
                    years: selectedYears,
                    _token: '{{ csrf_token() }}'
                },
                success: function(data) {
                    // Clear current options
                    $('#training').empty();

                    // Populate the training dropdown
                    $.each(data, function(index, training) {
                        // Format the start date (DD-MM-YYYY)
                        var startDate = training.start_date.split(' ')[0];
                        var dateParts = startDate.split('-');
                        var formattedStartDate = dateParts[2] + '-' + dateParts[1] + '-' + dateParts[0];

                        // Format the end date (DD-MM-YYYY)
                        var endDate = training.end_date.split(' ')[0];
                        var dateEndParts = endDate.split('-');
                        var formattedEndDate = dateEndParts[2] + '-' + dateEndParts[1] + '-' + dateEndParts[0];

                        // Create the title with the formatted dates
                        var title = training.title + ' [' + formattedStartDate + ' to ' + formattedEndDate + ']';
                        
                        // Append the new option to the select element
                        $('#training').append(new Option(title, training.id));
                    });


                    // Refresh the selectpicker to show new options
                    $('#training').selectpicker('refresh');
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        } else {
            // Clear training options if no tracks or years are selected
            $('#training').empty().selectpicker('refresh');
        }
    });




    var APP_URL = {!! json_encode(url('/')) !!};
    
    
    $(document).on("click", '#b1', function() {
        var selectedYears = $('#year').val();
        var selectedTracks = $('#track').val();
        var selectTraining = $('#training').val();
        
        if (!selectedYears || selectedYears.length === 0) {
            alert("Please Select Year!");
            return false;
        }
        if (!selectedTracks || selectedTracks.length === 0) {
            alert("Please Select Track!");
            return false;
        }
        if (!selectTraining || selectTraining.length === 0) {
            alert("Please Select Training!");
            return false;
        }

        var columnsData = [
            { data: "DT_RowIndex", name: 'DT_RowIndex' },
            { data: "year", name: 'year' },
            { data: "trackname", name: 'trackname' },
            { data: "title", name: 'title' },
            { data: "start_date", name: 'start_date' },
            { data: "end_date", name: 'end_date' }, 
            { data: "attendance", name: 'attendance' },
            { data: "training_material", name: 'training_material' },
            { data: "test_marks", name: 'test_marks' }
        ];

        var columnsButton = [0, 1, 2, 3, 4, 5, 6, 7,8];

    
        if ($.fn.dataTable.isDataTable('#myTable')) {
            $('#myTable').DataTable().clear().destroy();
        }

        // Initialize the DataTable
        var table = $('#myTable').DataTable({
            "bDestroy": true,  // Allow destruction
            dom: 'l<"clear">Bfrtip',
            scrollY:460,
                    scroller:{
                        rowHeight:460,
                    },
                    scrollX:true,
                    fixedHeader:true,
                    scrollCollapse:true,
                    paging:true,
                    serverSide: false,
                    iDisplayLength: 10,
                    searching: true,
                    filter: true,
            ajax: {
                url: APP_URL + '/user/training-data-yearwise/',
                type: 'POST',
                data: function (d) {
                    d.years = selectedYears;
                    d.tracks = selectedTracks;
                    d.trainings = selectTraining;
                    d._token = '{{ csrf_token() }}'; 
                },
                dataSrc: function (json) {
                    if (json.data.length === 0) {
                        $('#myTable').hide();
                        alert("No data found for the selected filters.");
                    } else {
                        $('#myTable').show();
                    }
                    return json.data;
                }
            },
            columns: columnsData,
            buttons: [
                {
                    extend: 'excel',
                    title: 'Training Data Export',
                    exportOptions: {
                        columns: columnsButton
                    }
                },
                {
                    extend: 'csv',
                    title: 'Training Data Export',
                    exportOptions: {
                        columns: columnsButton
                    }
                },
                {
                    extend: 'pdf',
                    title: 'Training Data Export',
                    orientation: 'landscape',
                    exportOptions: {
                        columns: columnsButton
                    }
                },
                {
                    extend: 'print',
                    exportOptions: {
                        columns: columnsButton
                    }
                },
                'colvis'
            ]
        });
    });
});

</script>
@endpush