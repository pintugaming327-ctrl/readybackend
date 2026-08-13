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
            <h3 class="page-title d-inline">@lang('labels.backend.attended.titleParticipant')</h3>
		</div>
         <div class="filterPanel f-box">
         <div class="row">
         <div class="col-md-3">
                <p>Track <span class="recontrol-label require"></span></p>
			  <select class="form-control selectpicker" name="track[]" id="track" multiple="multiple" title="Select Track" data-live-search="true" data-actions-box="true" required>
				@foreach($trackList as $tr)
				<option value="{{$tr->id}}"> {{$tr->name}} </option>
				@endforeach
			  </select> 
		  </div>
		<div class="col-md-3">
       <p>From<span class="recontrol-label require"></span></p>                
        <input type="date" id="from_date" class="form-control" name="from_date" value=""  required>
       </div>
					
       <div class="col-md-3">
       <p>To<span class="recontrol-label require"></span></p>   
       
        <input type="date" id="to_date" class="form-control" name="to_date" value=""  required>
       </div>
                  

				  <div class="col-md-2">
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
                            <tr id="training_heading">
                                <th>@lang('labels.general.sr_no')</th>
                                <th>Track</th>
                                <th>Title</th>
								<th>Start Date</th>
								<th>End Date</th>
								<th>Duration(Days)</th>
								<th class="dt-no_of_attaindies">No. of Participants (Attended/Approved)</th>
                                <th>Training Status</th>
								<th>Institution</th>
								<th>State</th>
								<th>Mode</th>
								
								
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
<script src="https://momentjs.com/downloads/moment.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const today = new Date().toISOString().split('T')[0]; // Get the current date in YYYY-MM-DD format
        const toDateInput = document.getElementById('to_date');
        // toDateInput.value = today; // Set the default date value to today
        toDateInput.setAttribute('max', today); // Disable any date after today        

    });
    document.addEventListener("DOMContentLoaded", function() {
        const today = new Date().toISOString().split('T')[0];
    const toDateInput = document.getElementById('from_date');
        toDateInput.setAttribute('max', today); // Disable any date after today
    });

    $(document).ready(function() {
    // Get the current date
    var currentDate = new Date();
    // Get the current year
    var currentYear = currentDate.getFullYear();
    // Financial year starts from April 1st
    var financialYearStart = new Date(currentYear, 3, 1); // April 1st of the current year
    // If the current month is before April (January, February, March), use the previous year's financial start date
    if (currentDate.getMonth() < 3) {
        financialYearStart = new Date(currentYear - 1, 3, 1); // April 1st of the previous year
    }
    // Manually format the start date and current date as YYYY-MM-DD
    var startDate = financialYearStart.getFullYear() + '-' +
                    ('0' + (financialYearStart.getMonth() + 1)).slice(-2) + '-' + 
                    ('0' + financialYearStart.getDate()).slice(-2);

    var currentDateFormatted = currentDate.getFullYear() + '-' +
                               ('0' + (currentDate.getMonth() + 1)).slice(-2) + '-' + 
                               ('0' + currentDate.getDate()).slice(-2);     

    // Set the values in the date fields
    $('#from_date').val(startDate);
    $('#to_date').val(currentDateFormatted);
});
    
$(document).ready(function () {
    var APP_URL = {!! json_encode(url('/')) !!};
    $("#training_heading").hide();
    
    // On click search data of training
    $(document).on("click", '#b1', function() {
        var Heading = '';
        var Heading2 = '';
        var mainText = '';
        var columnsData = '';
        var columnsButton = '';
        
        var track = $('#track').val();
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        
        if (from_date == '' && to_date == '' && track == '') {
            alert("Please Select track and date range to Search Data!");
            return false;
        }
        if (track == '') {
            alert("Please Select track to Search Data!");
            return false;
        }
        if (from_date == '') {
            alert("Please Select From date to Search Data!");
            return false;
        }
        if (to_date == '') {
            alert("Please Select To date to Search Data!");
            return false;
        }
        
        var mainText = 'Details of the Trainings Organised/Proposed';
        var Heading2 = ' w.e.f.' + from_date + ' to ' + to_date;
        var Heading = mainText + Heading2;
        
        $("#training_heading").show();
        
        columnsData = [
            { data: "DT_RowIndex", name: 'DT_RowIndex' },
            { data: "trackname", name: 'trackname' },
            { data: "title", name: 'title' },
            { data: "start_date", name: 'start_date' },
            { data: "end_date", name: 'end_date' },
            { data: "training_duration", name: 'training_duration' },
            { data: "no_of_attaindies", name: 'no_of_attaindies',  className: 'dt-no_of_attaindies' },
            { data: "training_status", name: 'training_status' },
            { data: "venu", name: 'venu' },
            { data: "statename", name: 'statename' },
            { data: "mode_of_training", name: 'mode_of_training' }
        ];
        
        columnsButton = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
        
        var table = $('#myTable').DataTable({
            "bDestroy": true,
            dom: 'l<"clear">Bfrtip',
            scrollY: 460,
            scroller: {
                rowHeight: 460,
            },
            scrollX: true,
            fixedHeader: true,
            scrollCollapse: true,
            paging: true,
            serverSide: false,
            iDisplayLength: 50,  
            lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
            searching: true,
            filter: true,
            ajax: {
                url: APP_URL + '/user/training-date-listajax/'+ track + '/' + from_date + '/' + to_date,
                type: 'GET',
                data: function (d) {
                    // Additional data function if needed
                }
            },
            columns: columnsData,
            buttons: [
                {
                    extend: 'excel',
                    title: Heading,
                    exportOptions: {
                        columns: columnsButton
                    }
                },
                {
                    extend: 'csv',
                    title: Heading,
                    exportOptions: {
                        columns: columnsButton
                    }
                },
                {
                    extend: 'pdf',
                    title: Heading,
                    orientation: 'landscape',
                    exportOptions: {
                        columns: columnsButton,
                    },
                },
                {
                    extend: 'print',
                    exportOptions: {
                        columns: columnsButton
                    }
                },
                'colvis'
            ],
           
        });
    });
});

</script>


@endpush