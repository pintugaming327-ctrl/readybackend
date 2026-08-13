@extends('backend.layouts.app')
@section('title', __('labels.backend.attended.title').' | '.app_name())
@section('content')
<style>
 .inner.show{
        max-height: 250px !important;
    }
</style>
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">@lang('labels.backend.attended.title')</h3>
		</div>
         <div class="filterPanel f-box">
                <div class="row">
                <div class="col-md-5">
                            <div class="row"> 
                    <h6>&nbsp; <b><u>Duration:</u></b></h6>
                    <div class="col-md-12">
                    </div>
                    <div class="col-md-0" style="margin-left: 2%;">
                        <label class="recontrol-label require"><b>From</b></label>
                    </div>
                    <div class="col-md-5">
                        <input class="form-control" id="from_date" name="from_date" type="date">
                    </div>

                    <div class="col-md-0">
                        <label class="recontrol-label require"><b>To</b></label>
                    </div>
                    <div class="col-md-5">
                        <input class="form-control" id="to_date" name="to_date" type="date">
                    </div>
                </div> 
                </div>       
					<div class="col-md-3">
                        <p><strong>Track</strong><span class="recontrol-label require"></span></p>     
                        <select class="form-control selectpicker" name="track_id" id="track_id" multiple="multiple" title="Select Track" data-live-search="true" data-actions-box="true">
						@foreach($trackList as $y)
                        <option value="{{$y->id}}">{{$y->name}}</option>
                        @endforeach

						</select>            
                        
                    </div>
					
					<div class="col-md-4">
                        <p><strong>Cetegory</strong><span class="recontrol-label require"></span></p>                
                      <select class="form-control selectpicker" name="category_id" id="category_id" multiple="multiple" title="Select Category" data-live-search="true" data-actions-box="true">
					  
                    </select>
                    </div>
					 
				    <div class="col-md-8">
                        <p><strong>Training</strong><span class="recontrol-label require"></span></p>   
                        <select class="form-control selectpicker" name="training" id="training" multiple="multiple" title="Select Training"  data-live-search="true" data-actions-box="true">
                         
                           
                        </select>
                    </div>
                   <div class="col-md-2">
                        <p style="padding-top:15px;"></p>   
                        <input type="button" name="b1" id="b1" value="Search" class="btn btn-success" >
                    </div>

                </div>

                <div class="row" id="training_heading">
                <div class="col-md-12">
                <p >&nbsp;</p>
                		<h6> Training Title : <span id="trainingT">  </span></h6>
                		<h6> Training Duration : <span id="duration">  </span></h6>
                        <h6> Mode Of Training : <span id="crt_mode">  </span></h6>
						<h6> Training for: <span id="crt_for">  </span></h6>
						<h6> Organized by : <span id="crt_by">  </span></h6>
						<h6> Venue : <span id="crt_venues">  </span></h6>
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
                                <th>Employee Code</th>
                                <th>Name</th>
                                <th>Email</th>
								<th>Designation</th>
								<th>Mobile</th>
								<th>Gender</th>
								<th>Superannuation Date</th>
                                <th>Track Name</th>
                                <th>Domain</th>
                                <th>Sub Domain</th>
                                <th>Training Attended</th>
                               <th>Duration</th>
                               <th>Venue</th>
							   <th>Training for</th>
                               <th>Completion Date</th>
							   <th>Organized by</th>
                              <th>Mode Of Training</th>
                              <th>Place of Posting</th>
                              <th>State</th>
							 <th>Training Id</th>
							 <th>Start Date</th>
							 <th>End Date</th>
                             <th>Financial Year</th>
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
$("#training_heading").hide();
var trainingTitle = '';
var trainingId = '';

//********On click of button show training data***********************
		$("#b1").click(function(){
        var trainingId = $('#training').val();
		var from_date = $('#from_date').val(); 
        var to_date = $('#to_date').val();
        var track_id = $('#track_id').val();
		var category_id = $('#category_id').val();
		let length = trainingId.length;
        var all = '';
        all = $("#training option:selected").val();
        $('#training_heading').hide();
        $("#trainingT").text('');
        $("#duration").text('');
        $("#crt_mode").text('');
        $("#crt_for").text('');
        $("#crt_by").text('');
        $("#crt_venues").text('');
       
    if(length =='1'){
        var trainingT= $('#training option:selected').attr('crt_title');
        var duration= $('#training option:selected').attr('duration');
        var crt_mode= $('#training option:selected').attr('crt_mode');
        var crt_for= $('#training option:selected').attr('crt_for');
        var crt_by= $('#training option:selected').attr('crt_by');
        var crt_venues= $('#training option:selected').attr('crt_venues');
        $("#trainingT").append(trainingT);
        $("#duration").append(duration);
        $("#crt_mode").append(crt_mode);
        $("#crt_for").text(crt_for);
        $("#crt_by").text(crt_by);
        $("#crt_venues").text(crt_venues);
    }else{
        $('#training_heading').hide();
    }
if(from_date == '' && to_date == '' && trainingId == '' && track_id == '' && category_id == ''){
    alert("Please Select Track, Category, Duration and Training to Search Data!");
    return false;
}
if(from_date == ''){
alert("Please Select From Date!");
return false;
}
if(to_date == ''){
alert("Please Select To Date!");
return false;
}
if(track_id == '' ){
    alert("Please Select Track to Search Data!");
    return false;
}
if(category_id == '' ){
    alert("Please Select Category to Search Data!");
    return false;
}

if(trainingId == '' ){
    alert("Please Select Training to Search Data!");
    return false;
}
//In case of blank training OR Remove training from dropdown
if(trainingId == '' || trainingId == 'undefine'){
            $('#myTable').DataTable().clear();
            $('#myTable').DataTable().destroy();
            $("#training_data").hide();
            $("#training_heading").hide();
            return false;
        }

        $("#training_data").show();
        var Heading ='';        
        var mainText ='';
        var columnsData = '';
        var columnsButton = '';
		var columnsPercentage ='';
       
        mainText = 'List of Training/Event Attendees \n';
        if(length == 1){  // single Training search
            var Heading = mainText + trainingT + ' (' + duration + ')';
             $("#training_heading").show();
            columnsData = [
            {data: "DT_RowIndex", name: 'DT_RowIndex'},
            {data: "empcode", name: 'empcode'},
            {data: "fullname", name: 'fullname'},
            {data: "email", name: 'email'},
			{data: "designation", name: 'designation'},
			{data: "mobile", name: 'mobile'},
			{data: "gender", name: 'gender'},
			{data: "superannuation_date", name: 'superannuation_date'},
            {data:'track_name',name:'track_name'},
            {data: "domain",  name: 'domain', visible:false}, 
            {data: "sub_domain",  name: 'sub_domain', visible:false}, 
            {data: "title",  name: 'title', visible:false}, 
            {data: "training_duration", name: 'training_duration', visible:false}, 
            {data: "address", name: 'address', visible:false},
			{data: "training_for", name: 'training_for', visible:false},
            {data: "completion_date", name: 'completion_date', visible:false},
			{data: "hostingstate", name: 'hostingstate', visible:false},
            {data: "mode_of_training", name: 'mode_of_training', visible:false},
            {data: "place_of_posting", name: 'place_of_posting'},
            {data: "state", name: 'state'},
            {data: "training_ids", name: 'training_ids'},
            {data: "t_start_date", name: 't_start_date'},
            {data: "t_end_date", name: 't_end_date'},
            {data: "training_financial_year", name: 'training_financial_year'},
            ];
			columnsPercentage = ['3%','4%','10%','10%','10%','6%','10%','9%','8%','8%','8%','8%','8%','8%'];
				columnsButton = [ 0, 1, 2, 3, 4, 5, 6, 8, 9, 10, 11, 12, 13, 14,15,16,17,18,19,20,21,22,23 ];
        } else {  // multiple training selection
            var Heading = mainText;
            columnsData = [
                {data: "DT_RowIndex", name: 'DT_RowIndex'},
                {data: "empcode", name: 'empcode'},
                {data: "fullname", name: 'fullname'},
                {data: "email", name: 'email'},
				{data: "designation", name: 'designation'},
                {data: "mobile", name: 'mobile'},
				{data: "gender", name: 'gender'},
				{data: "superannuation_date", name: 'superannuation_date'},
                {data:'track_name',name:'track_name'},
                {data: "domain",  name: 'domain', visible:true}, 
                {data: "sub_domain",  name: 'sub_domain', visible:true},
                {data: "title",  name: 'title', visible:true}, 
                {data: "training_duration", name: 'training_duration'}, 
                {data: "address", name: 'address'},
				{data: "training_for", name: 'training_for'},
                {data: "completion_date", name: 'completion_date', visible:true},
				{data: "hostingstate", name: 'hostingstate'},
                {data: "mode_of_training", name: 'mode_of_training'},
                {data: "place_of_posting", name: 'place_of_posting'},
                {data: "state", name: 'state'},
                {data: "training_ids", name: 'training_ids'},
                {data: "t_start_date", name: 't_start_date'},
            {data: "t_end_date", name: 't_end_date'},
            {data: "training_financial_year", name: 'training_financial_year'},
                ];
				columnsPercentage = ['3%','4%','10%','8%','9%','5%','10%','7%','7%','8%','6%','8%','8%','8%','9%'];
					columnsButton = [ 0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14,15,16,17,18,19,20,21,22,23 ];
        }
   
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
                 url: APP_URL +'/user/training-attended-listajax/'+trainingId+'/'+from_date+'/'+to_date+'/'+track_id+'/'+category_id,
                 type: 'GET',
               data: function (d) {

            }
                },

        columns: columnsData,
        buttons: [{
                    extend: 'excel',
                    title: trainingT,
                    exportOptions: {
                    columns: columnsButton
                    }
                },
                {
                    extend: 'csv',
                    title: trainingT,
                    exportOptions: {
                    columns: columnsButton
                    }
                },
                {
                    extend: 'pdfHtml5',
                    title: Heading,
                    orientation: 'landscape',
					pageSize : 'A4',
					customize: function(doc) {
					doc.defaultStyle.fontSize = 8; 
					doc.content[1].table.widths = columnsPercentage;
				   },
                    exportOptions: {
                    columns: columnsButton,
                    },
                    
                },
               
            ],
     
    });

  });
//********End On click of button show training data***********************

});
</script>


<!------ Show category on change of Track------>
 <script type="text/javascript">
        $('select[name="track_id"]').on('change', function() {
        var track_id = $(this).val();
		var from_date = $('#from_date').val(); 
		var to_date = $('#to_date').val();
		
		
		if(track_id) {
            $.ajax({
				url: APP_URL +'/user/getCategory',
                type: "GET",
                data:{'track_id':track_id,'from_date':from_date,'to_date':to_date},
                success:function(data) {
                    $('select[name="category_id"]').empty();
					var $domainSelect = $('#category_id');
                    $domainSelect.empty();
                    $.each(data, function(k, v) {
                        $domainSelect.append('select[name="category_id"]').append('<option value="'+ v.id +'" data="'+ v.name +'">'+v.name +'</option>');
                    });
                     $domainSelect.selectpicker('refresh');
                }
            });
        } 
    });
//******Start On change other relevant dropdown reset************
$('select[name="track_id"]').on('change', function() {
    $('select[name="training"], select[name="category_id"]').empty();
    $("#training, #category_id").selectpicker("refresh");			
	$('#myTable').DataTable().clear();
	$('#myTable').DataTable().destroy();
    $("#training_heading").hide();
    $("#training_data").hide();
});
$('select[name="category_id"]').on('change', function() {
	$('select[name="training"]').empty();
	$("#training").selectpicker("refresh");		
	$('#myTable').DataTable().clear();
	$('#myTable').DataTable().destroy();
    $("#training_heading").hide();
    $("#training_data").hide();
});

$('input[type=date]').change(function () {
    $('select[name="track_id"], select[name="training"], select[name="category_id"]').val('').trigger('change');
    $("#track_id, #training, #category_id").selectpicker("refresh");
	
	$('#myTable').DataTable().clear();
	$('#myTable').DataTable().destroy();
    $("#training_heading").hide();
    $("#training_data").hide();
	});
	
//******End On change other relevant dropdown reset************

$('select[name="category_id"]').on('change', function() {
			var category_id = $('#category_id').val();
			var track_id = $('#track_id').val();
			var from_date = $('#from_date').val(); 
			var to_date = $('#to_date').val();
			
			$('#myTable').DataTable().clear();
			$('#myTable').DataTable().destroy();
            $("#training_heading").hide();
            $("#training_data").hide();
			       
			if(category_id) {
                $.ajax({
                     url: APP_URL +'/user/trainingCategory/'+category_id+'/'+from_date+'/'+to_date+'/'+track_id,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                     var $domainSelect = $('#training');
                    $domainSelect.empty();
                        $('#myTable').DataTable().clear();
                        $('#myTable').DataTable().destroy();
                        $.each(data, function(stdkey1, stdValue1) {
							$.each(stdValue1, function(key, val1) {
                            	$domainSelect.append('select[name="training"]').append('<option value="'+ val1.id +'" crt_title="'+ val1.crt_title +'" crt_mode="'+ val1.crt_mode +'" crt_for="'+ val1.crt_for +'" crt_by="'+ val1.crt_by +'" crt_venues="'+ val1.crt_venues +'" duration="'+ val1.duration +'">'+ val1.title +'</option>');
                            });
                          
                        });
                        $domainSelect.selectpicker('refresh');
                    }
                });
            }else{
             $('select[name="training"]').empty();
            }
        });

        
</script>
@endpush