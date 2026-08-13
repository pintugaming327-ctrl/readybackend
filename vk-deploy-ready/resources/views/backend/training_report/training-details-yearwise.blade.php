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
input[type="radio"]{
    margin: 7px;
}
</style>

    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Training Completion Status</h3>
		</div>
        <div class="card-body">    
         {{-- <div class="filterPanel f-box"> --}}
         <div class="row" style="margin-top: 1%">
            <div class="col-md-5">
                <div class="row" style="margin:0%; margin-bottom:2%">
                <div class="col-md-0">
                    <label class="recontrol-label require"><b>From</b></label>
                </div>
                <div class="col-md-5">
                    <input class="form-control" required id="from_date" name="from_date" type="date">
                </div>

                <div class="col-md-0">
                    <label class="recontrol-label require"><b>To</b></label>
                </div>
                <div class="col-md-5">
                    <input class="form-control" required id="to_date" name="to_date" type="date">
                </div>
            </div>
            </div>  
       <div class="col-md-5">
        <div class="row" >
        <div class="col-md-0">
            <label class="recontrol-label require"><b>Track</b></label>
        </div> 
        <div class="col-md-5">
            <select class="form-control selectpicker" name="track" id="track" multiple="multiple" title="Select Track" data-live-search="true" data-actions-box="true">
                @foreach($trackList as $tr)
                    <option value="{{$tr->id}}"> {{$tr->name}} </option>
                @endforeach
            </select> 
       </div>
    </div>
    </div>
    </div>
    <br/> 
    <div class="row"> 
       <div class="col-md-8">
        
        <strong>
            <input type="radio" id="type" name="type" value="1" checked="checked"> Trainings 
            <input type="radio" id="type" name="type" value="2"> Venues
            </strong>     
            <select class="form-control selectpicker" name="training" id="training" multiple="multiple" title="" data-live-search="true" data-actions-box="true">
               
            </select> 
       </div>
				  <div class="col-md-2">
                    <p style="padding-top:15px;"></p>  
                        <input type="button" name="b1" id="b1" value="Search" class="btn btn-success" >
                    </div>
                </div>

            {{-- </div> --}}
        </div>
        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                    <div class="table-responsive">
                        <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                            <thead>
                                <tr>
                                    <th rowspan="2">@lang('labels.general.sr_no')</th>
                                    {{-- <th rowspan="2">Year</th> --}}
                                    <th rowspan="2">Track</th>
                                    <th rowspan="2">Title</th>
                                    <th rowspan="2">Duration</th>
                                    <th rowspan="2">Venues</th>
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
    var APP_URL = {!! json_encode(url('/')) !!};
$(document).ready(function () {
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
    
$('input[type=date]').change(function() {

// Clear the selected options in the track select
$('#track').selectpicker('deselectAll');
// Optionally, you can refresh the selectpicker to update the UI
$('#track').selectpicker('refresh');

$('select[name="category_id"]').empty();
$("#category_id").selectpicker("refresh");

$('select[name="training"]').empty();
$("#training").selectpicker("refresh");

$('#myTable').DataTable().clear().destroy();
});

$(document).ready(function() {
        // Function to update the selectpicker's title based on the selected radio button
        function updateSelectTitle() {
            var selectedType = $("input[name='type']:checked").val();            
            var title = (selectedType == 1) ? "Select Training" : "Select Venue";
            $('#training').selectpicker('destroy'); 
            $('#training').attr('title', title);
            $('#training').selectpicker();
        }        
        updateSelectTitle();
        $("input[name='type']").change(function() {
            updateSelectTitle();
        });
        });
    
    $(document).on("click", '#b1', function() {
        var track_id = $('#track').val();
        var from_date = $('#from_date').val(); 
        var to_date = $('#to_date').val();
		var training = $('#training').val();
		var type = $('input[type=radio][name=type]:checked').val();        
        
        if(track_id == ''){
            alert("Please Select Track!");
            return false;
        }        
        // if(financialYearfunct != 1){
		if(from_date == ''){
            alert("Please Select From Date!");
            return false;
        }
        if(to_date == ''){
            alert("Please Select To Date!");
            return false;
        }
        if(from_date > to_date){
            alert("From Date Cannot be Greter than To Date.");
            return false;  
        }
        // }
		if(type == 1 && training == ''){
            alert("Please Select Trainings List!");
            return false;
        }
		if(type == 2 && training == ''){
            alert("Please Select Venues List!");
            return false;
        }

        var columnsData = [
            { data: "DT_RowIndex", name: 'DT_RowIndex' },
            // { data: "year", name: 'year' },
            { data: "trackname", name: 'trackname' },
            { data: "title", name: 'title' },
            { data: "start_date", name: 'start_date' },
            { data: "venues", name: 'venues' }, 
            { data: "attendance", name: 'attendance' },
            { data: "training_material", name: 'training_material' },
            { data: "test_marks", name: 'test_marks' }
        ];

        var columnsButton = [0, 1, 2, 3, 4, 5, 6, 7];

    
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
                    iDisplayLength: 50,  
                    lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
                    searching: true,
                    filter: true,
            ajax: {
                url: APP_URL + '/user/training-data-yearwise/',
                type: 'POST',
                data: function (d) {
                    d.track_id = track_id;
                    d.training = training;
                    d.type = type;
                    d.from_date = from_date;
                    d.to_date = to_date;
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

$('select[name="track"]').on('change', function() {
	$("#training").selectpicker("refresh");	    
    $('#myTable').DataTable().clear().destroy();
    });
    $('select[name="track"]').on('change', function() {
	var track_id = $('#track').val();
    var type = $('input[type=radio][name=type]:checked').val();	
    var from_date = $('#from_date').val();
    var to_date = $('#to_date').val();
    
    if(track_id !='') {		 
		 if(type==2){
			$.ajax({
				url: APP_URL +'/user/getTrainingData',
                type: "GET",
               data:{'track_id':track_id,'type':type,'from_date':from_date,'to_date':to_date},
                success:function(data) {
                    $('select[name="training"]').empty();
					var $domainSelect = $('#training');
                    $domainSelect.empty();
                    $.each(data, function(k, v) {
                        $domainSelect.append('select[name="training"]').append('<option value="'+ v.venue_id +'" data="'+ v.address +'">'+v.address +'</option>');
                    });
					$domainSelect.selectpicker('refresh');
                }
            }); 
		 }
		 
		 if(type==1){
		  $.ajax({
				url: APP_URL +'/user/getTrainingData',
                type: "GET",
               data:{'track_id':track_id,'type':type,'from_date':from_date,'to_date':to_date},
                success:function(data) {
                    $('select[name="training"]').empty();
					var $domainSelect = $('#training');
                    $domainSelect.empty();
                    $.each(data, function(k, v) {
                        $domainSelect.append('select[name="training"]').append('<option value="'+ v.id +'" data="'+ v.title +'">'+v.title +'</option>');
                    });
					$domainSelect.selectpicker('refresh');
                }
            });
		 }
}
});

$('input[type=radio][name=type]').change(function() {
	  var track_id = $('#track').val(); 
	  var from_date = $('#from_date').val();
      var to_date = $('#to_date').val();
	  var type = $('input[type=radio][name=type]:checked').val();
      var financialYearfunct = $('input[type="radio"][name="FinancialYear"]:checked').val();
	  if(financialYearfunct != 1){
      if(track_id == '' || track_id == 'undefined'){
       alert("Please Select date and Track!");
       $('#training').selectpicker('refresh')
		    return false;
        }
    }else{
        if(track_id == '' || track_id == 'undefined'){
        alert("Please Select  Track!");  
        return false;
        }
    }
	 if(type==2) { 
		  $.ajax({
				url: APP_URL +'/user/getTrainingData',
                type: "GET",
                data:{'track_id':track_id,'type':type,'from_date':from_date,'to_date':to_date},
                success:function(data) {
                    $('select[name="training"]').empty();
					var $domainSelect = $('#training');
                    $domainSelect.empty();
                    $.each(data, function(k, v) {
                        $domainSelect.append('select[name="training"]').append('<option value="'+ v.venue_id +'" data="'+ v.address +'">'+v.address +'</option>');
                    });
					$domainSelect.selectpicker('refresh');
                }
            });
	  }
	 if(type==1) {	  
		$.ajax({
				url: APP_URL +'/user/getTrainingData',
                type: "GET",
                data:{'track_id':track_id,'type':type,'from_date':from_date,'to_date':to_date},
                success:function(data) {
                    $('select[name="training"]').empty();
					var $domainSelect = $('#training');
                    $domainSelect.empty();
                    $.each(data, function(k, v) {
                        $domainSelect.append('select[name="training"]').append('<option value="'+ v.id +'" data="'+ v.title +'">'+v.title +'</option>');
                    });
					$domainSelect.selectpicker('refresh');
                }
            });  
	  }
	  
});

</script>
@endpush