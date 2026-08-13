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
.row-color{
	background:#ff970036 !important;
}
.row-f{
	font-size:15px !important;
}
</style>
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.attended.titleHog')</h3>
		</div>
			<div class="filterPanel f-box">
			
					
		<div class="row">
		<div class="col-md-2">
			<label class="recontrol-label require"><b>Track</b></label>
		  	  <select class="form-control selectpicker" name="track[]" id="track" multiple="multiple" title="Select Track" data-live-search="true" data-actions-box="true">
				@foreach($trackList as $tr)
				<option value="{{$tr->id}}"> {{$tr->name}} </option>
				@endforeach
			  </select> 
		  </div>
		  <div class="col-md-4">
            <label class="recontrol-label require"><b>HOG Name</b></label>		
        <select class="form-control selectpicker" name="hogname[]" id="hogname" multiple="multiple" title="Select HOG Name" data-live-search="true" data-actions-box="true">		
           @foreach($hogList as $hog)
           <option value="{{$hog->hogempcode}}">{{$hog->hog_name}}</option>
           @endforeach
          </select>
            </div>
            <div class="col-md-2">
                <label class="recontrol-label require"><b>From</b></label>
			
			<input type="date" id="from_date" class="form-control" name="from_date" value="">
		   </div>
		    <div class="col-md-2">
                <label class="recontrol-label require"><b>To</b></label>
		   <input type="date" id="to_date" class="form-control" name="to_date" value="" >
		   </div>
           <div class="col-md-2">
			<p>&nbsp;</p>
			<input type="button" name="btns" id="btns" value="Search" class="btn btn-success" >
			</div>
		  
			</div>
						
			
	</div>

        <div class="card-body">
            <div class="row"> 
                <div class="col-12">
                  
                    <div class="table-responsive">
                    
        <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                     <thead>
                            <tr id="training_data">
                                <th>@lang('labels.general.sr_no')</th>
								<th>HOG Name</th>
                                <th>Employee Code</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Mobile</th>
								<th>Designation</th>
                                <th>Place of Posting</th>
								<th>Track</th>
							    <th>Training Name</th>
                              <!-- <th>Duration</th>-->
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
var APP_URL = {!! json_encode(url('/')) !!};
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
    $("#training_data").hide();
     
	$(document).on("click",'#btns', function(){
      
	    var from_date = $('#from_date').val();
		var to_date = $('#to_date').val();
		var track = $('#track').val();
        var hogname = $('#hogname').val();
	// validation	
	if(track == '' && hogname == '' && from_date == '' && to_date == ''){
	alert("Please Select all required fields to Search Data!");
	return false;
	}
	if(track == '' ){
		alert("Please Select Track to Search Data!");
		return false;
	}
	if(hogname == '' ){
	alert("Please Select HOG Name to Search Data!");
	return false;
	}
	if(from_date == '' ){
	alert("Please Select From Date to Search Data!");
	return false;
	}
	if(to_date == '' ){
	alert("Please Select To Date to Search Data!");
	return false;
	}
	// End validation	
		 $("#training_data").show();
		var Heading ='';        
        var mainText ='';
        var columnsData = '';
        var columnsButton = '';
		
		var duration = '';
		if (from_date !='' && to_date != '') {
			var duration = from_date + ' - ' + to_date;
		}else{
			var duration = '';
		}
	
		var track_heading = '';
		if (track.includes('1')) {
		track_heading += 'TDP';
		}
		
		if (track.includes('2')) {
		  if (track_heading !== '') {
			track_heading += ', ';
		  }
		  track_heading += 'MDP';
		}
		
		if (track.includes('3')) {
		  if (track_heading !== '') {
			track_heading += ', ';
		  }
		  track_heading += 'Induction Training';
		}
		
        mainText = 'HOG wise Training/Event Attendees List ';
		var Heading = mainText+ '('+ track_heading +')'+ '\n' + duration;
		
			columnsData = [
                {data: "DT_RowIndex", name: 'DT_RowIndex'},
								
                 {data: "hog_name", name: 'hog_name',
                    render: function (data, type, row, meta) {
                        if (type === 'display' && meta.row > 0 && row.hog_name === table.row(meta.row - 1).data().hog_name) {
                            return '';
                        } else {
                            return data;
                        }
                    }
                ,visible:false},
                {data: "empcode", name: 'empcode'},
                {data: "fullname", name: 'fullname'},
                {data: "email", name: 'email'},
                {data: "mobile", name: 'mobile'},
				{data: "designation", name: 'designation'},
                {data: "place_of_posting", name: 'place_of_posting'},
				{data: "track_name", name: 'track_name', visible:false},
				{data: "title",  name: 'title'}, 
               // {data: "training_duration", name: 'training_duration'}, 
                ];
                columnsButton = [ 0, 1, 2, 3, 4, 5, 7, 8];
			
		 var table = $('#myTable').DataTable({
         "bDestroy":true,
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
				url: APP_URL +'/user/attendees-hog-users-listajax',
				type: "POST",
				data: {
                'track': track.length > 0 ? track : null,
                'hogname': hogname.length > 0 ? hogname : null,
                'from_date': from_date,
				'to_date': to_date,
                '_token': "{{ csrf_token() }}"
            },
        },
		
        columns: columnsData,
		  rowGroup: {
                dataSrc: 'hog_name'
            },
            drawCallback: function (settings) {
                var api = this.api();
                var rows = api.rows({page: 'current'}).nodes();
                var last = null;

                api.column(1, {page: 'current'}).data().each(function (group, i) {
                    if (last !== group) {
                        $(rows).eq(i).before(
                            '<tr class="group row-color"><td colspan="7"><span class="row-f"><b>' + group + '</b></span></td></tr>'
                        );

                        last = group;
                    }
                });
            },
        buttons: [{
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
                    
                }
                
            ],
     
    });    
    
  });
});

</script>
@endpush