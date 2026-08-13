@extends('backend.layouts.app')
@section('title', __('labels.backend.summaryofparticipation.title').' | '.app_name())
@section('content')
<style>
.inner.show{
        max-height: 250px !important;
    }
	
    .doc-width{
        width: 30%;
    }
    .action-width{
        width: 13%;
    }
    .view_action-width{
        width: 18%;
    }
    .sr-width{
        width: 30px;
    }
    div#loader-img {
        margin-left: 48%;
        margin-top: 2%;
    }
    .view-del-btn{
        width: 23%;
        padding: 3px 35px 10px 1px;
        margin-top: 7px;
    }
    .view-del-icon{
        background: white;
        border-radius: 50% 10% 20%;
        border: 1px solid white;
        padding: 0px 3px 0px 3px;
        cursor: pointer; 
        position: absolute;
        margin-left: -22px;
        margin-top: 7px;

    }
    
    a.btn-danger.view-del-icon {
        color: red !important;
        font-weight: bold;
    &:hover {
        color: white !important; 
        
    } 
}

input[type="radio"], input[type="checkbox"] {
    margin: 7px;
}

</style>

    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Trainings/Venues Wise Participation Summary</h3>
        </div>
        <div class="card-body">           
		       
			   <div class="row" style="margin-top: 1%"> 
                <div class="col-md-5 oldFinancial">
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
                    <div class="row" style="margin-left: 7px;">
                        <div class="col-md-0">
                            <label class="recontrol-label require"><b>Track</b></label>
                        </div> 
                        <div class="col-md-5">
                            <select class="form-control selectpicker" name="track" id="track" multiple="multiple" title="Select Track" data-live-search="true" data-actions-box="true">
                              @foreach($track as $y)
                                  <option value="{{$y->id}}">{{$y->name}}</option>
                              @endforeach
                          </select>
                      </div> 
                    </div>
                    
                </div>

				
            </div> <br/> 
		
		  <div class="row"> 
              								
				<div class="col-md-8">
                    <strong>
					<input type="radio" id="type" name="type" value="1" checked="checked"> Trainings 
					<input type="radio" id="type" name="type" value="2"> Venues
					</strong>
               
			   <select class="form-control selectpicker training_id" name="training" id="training" title="" multiple="multiple" data-live-search="true" data-actions-box="true">
                </select>

                </div>
			
			<div class="col-md-2">
			<p style="padding-top:10px;"></p>  
			<input type="button" name="search_btn" id="search_btn" value="Search" class="btn btn-success" >
			</div>
		</div>
			
		<div class="row">&nbsp;</div>	
			
		

            <div class="row"> 
                <div class="col-12">
                    <div class="table-responsive">
                        

                        <table id="myTable"
                               class="table table-bordered table-striped  dt-select ">
                            <thead>
                            <tr>
                                <th >@lang('labels.general.sr_no')</th>
                                <th >Title</th>
								<th >Venues</th>
                                <th >Duration</th>
                                <th >No. of Nominated Officers </th>
                                <th >No. of Participants</th>
                                <th >Partial day Absent</th>
                                <th >Nominated But Not Attended</th>
                                <th>Bill No.</th>
                                <th>Requested Amount</th>
                                <th>Sanction Order No.</th>
                                <th>Sanctioned Amount</th>
                                <th>UTR No</th>
                                <th>Released Amount</th>
                                <th>Attendance Sheet</th>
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

    <div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="detailsModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="width: 200%;">
                <div class="modal-header" style="display: inline">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h2 class="modal-title" id="detailsModalLabel">Default Title</h2>
                    <p class="modal-subtitle" id="detailsModalLabel">Default Title</p>
                    <p class="modal-venue" style="margin-top: -20px;" id="detailsModalLabel">Default Title</p>
                    <p class="modal-duration" style="margin-top: -20px;" id="detailsModalLabel">Default Title</p>
                </div>
                <div class="modal-body">
                  
                </div>
            </div>
        </div>
    </div>


@endsection

@push('after-scripts')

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

$('input[type=date]').change(function() {

// Clear the selected options in the track select
$('#track').selectpicker('deselectAll');
// Optionally, you can refresh the selectpicker to update the UI
$('#track').selectpicker('refresh');

$('select[name="category_id"]').empty();
$("#category_id").selectpicker("refresh");

$('select[name="training"]').empty();
$("#training").selectpicker("refresh");

$('#myTable').DataTable().clear();
$('#myTable').DataTable().destroy();
$("#myTable").hide();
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

    $(document).ready(function() {
        $('#detailsModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget); 
            var title = button.data('title'); 
            var trainingId = button.data('id');
            var btn_id = button.data('btn_id');

            var training = button.data('training');
            var venue = button.data('venue');
            var duration = button.data('duration');
            var modal = $(this);

            var title_training = 'Training: ' + training;
            var title_venue = 'Venue: ' + venue;
            var title_duration = 'Duration: ' + duration;
            // Set the modal title
            modal.find('.modal-title').text(title);
            modal.find('.modal-subtitle').text(title_training);
            modal.find('.modal-venue').text(title_venue);
            modal.find('.modal-duration').text(title_duration);
            
        // Initialize DataTable
        var table = $('#your-datatable-id').DataTable({
            // DataTable options
            paging: true,
            searching: true,
            ordering: true,
            info: true,
            // Add more configuration as needed
        });

            $.ajax({
                url: '{{ route('admin.get-total-list') }}', 
                method: 'post',
                data: { training_id: trainingId, _token: "{{csrf_token()}}",btn_id: btn_id },
                success: function(response) {
                   var html = '<table id="detailsData" class="table table-bordered table-striped">';
                if(btn_id == 4){
                html += '<thead><tr><th>Sr.No.</th><th>Emp Code</th><th>Full Name</th><th>Designation</th><th>Partial day Absent</th></tr></thead><tbody>';
                }else{
                html += '<thead><tr><th>Sr.No.</th><th>Emp Code</th><th>Full Name</th><th>Email</th><th>Mobile</th><th>Designation</th><th>Superannuation Date</th></tr></thead><tbody>';
                  }
                    var sr =1 ;
                    if(btn_id == 4){
                        $.each(response, function(index, user) {
                        html += '<tr>';
                        html += '<td style="width: 5%;">' + sr + '</td>';
                        html += '<td style="width: 5%;">' + user.emp_code + '</td>';
                        html += '<td style="width: 10%;">' + user.full_name + '</td>';
                        html += '<td style="width: 10%;">' + user.designation + '</td>';
                        html += '<td style="width: 8%;">' + user.absent_days + '</td>';
                        html += '</tr>';
                        sr++;
                    });
                    }else{
                        $.each(response, function(index, user) {
                        html += '<tr>';
                        html += '<td style="width: 5%;">' + sr + '</td>';
                        html += '<td style="width: 5%;">' + user.emp_code + '</td>';
                        html += '<td style="width: 10%;">' + user.full_name + '</td>';
                        html += '<td style="width: 10%;">' + user.email + '</td>';
                        html += '<td style="width: 10%;">' + user.mobile + '</td>';
                        html += '<td style="width: 10%;">' + user.designation + '</td>';
                        html += '<td style="width: 8%;">' + user.superannuation_date + '</td>';
                        html += '</tr>';
                        sr++;
                    });
                    }
                    
                    
                    html += '</tbody></table>';
                    
                    modal.find('.modal-body').html(html);

                    // Initialize DataTable with Buttons
                    $('#detailsData').DataTable({
                        paging: true,
                        searching: true,
                        ordering: true,
                        info: true,
                        dom: 'Bfrtip', // Position of buttons
                        buttons: [
                            {
                                extend: 'csvHtml5',
                                text: 'CSV',
                                title: title
                            },
                            {
                                extend: 'pdfHtml5',
                                text: 'PDF',
                                title: title
                            }
                        ]
                    });
                },
                error: function() {
                    modal.find('.modal-body').html('<p>An error occurred while loading the data.</p>');
                }
            });
        });
    });

    // $('#detailsModal').modal('show');  
    var table; // Declare table globally
    $(document).ready(function () {
        
    var track_id = $('#track').val();
	$("#myTable").hide();
    // Search Start
    $(document).on("click",'#search_btn', function(){
        var track_id = $('#track').val();
        var from_date = $('#from_date').val(); 
        var to_date = $('#to_date').val();
		var training = $('#training').val();
		var type = $('input[type=radio][name=type]:checked').val();
		// var financialYearfunct = $('input[type="radio"][name="FinancialYear"]:checked').val();
       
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

	    if(track_id != '' && training != ''){
            viewAllData(track_id, training, type, from_date, to_date);
	    }
		
		
    });
   
});


function viewAllData(track_id, training, type, from_date, to_date) {
	$("#myTable").show();
        $('#myTable').DataTable().clear();
        $('#myTable').DataTable().destroy();

        var route = '{{ route('admin.summary-total-participation') }}';
        var columnsButton = [0, 1, 2, 3, 4, 5,6,7,8,9,10,11,12];
    // DataTable initialization
    var dataTable = $('#myTable').DataTable({
        processing: true,
        serverSide: false,
        iDisplayLength: 50,
        lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
        retrieve: true,
        dom: 'lfBrtip<"actions">',
        buttons: [
            {
                extend: 'excel',
                exportOptions: {
                columns: columnsButton
                }
            },
            {
                extend: 'csv',
                exportOptions: {
                columns: columnsButton
                }
            },
            {
                extend: 'pdf',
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
            
        ],
        ajax: {
            url: route,
            type: "POST",
            data: {
                'track_id': track_id.length > 0 ? track_id : null,
				'training': training.length > 0 ? training : null,
				'type': type,
                'from_date': from_date,
                'to_date': to_date,
                '_token': "{{ csrf_token() }}"
            },
        },
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex',class: 'sr-width'},
            {data: 'title', name: 'title'},
			{data: 'address', name: 'address'},
            {data: 'duration', name: 'duration'},
            {data: 'nominatedOfficers', name: 'nominatedOfficers'},
            {data: 'numberparticipants', name: 'numberparticipants'},
            {data: 'partialdayabsent', name: 'partialdayabsent'},
            {data: 'notparticipants', name: 'notparticipants'},
            {data: 'bill_no', name: 'bill_no'},
            {data: 'requested_amount', name: 'requested_amount'},
            {data: 'sanction_order_no', name: 'sanction_order_no'},
            {data: 'sanctioned_amount', name: 'sanctioned_amount'},
            {data: 'UTR_no', name: 'UTR_no'},
            {data: 'released_amount', name: 'released_amount'},
            {data: 'attendance_sheet', name: 'attendance_sheet'},
            
            
        ],
        
    });

}


            
            
var APP_URL = {!! json_encode(url('/')) !!};
// ************Training list dropdown on selection Track*****************
$('select[name="track"]').on('change', function() {	
	$("#training").selectpicker("refresh");	    
});	

	
// $('input[type=date]').change(function () {
    $('select[name="track"]').on('change', function() {
	var track_id = $('#track').val();
    var type = $('input[type=radio][name=type]:checked').val();	
    var from_date = $('#from_date').val();
    var to_date = $('#to_date').val();
    
    if(track_id !='') {		 
		 if(type==2){
			$.ajax({
				url: APP_URL +'/user/ParticipationtrainingTrackList',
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
				url: APP_URL +'/user/ParticipationtrainingTrackList',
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
// ************Training list on selection trainings and Venues*****************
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
				url: APP_URL +'/user/ParticipationtrainingTrackList',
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
				url: APP_URL +'/user/ParticipationtrainingTrackList',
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