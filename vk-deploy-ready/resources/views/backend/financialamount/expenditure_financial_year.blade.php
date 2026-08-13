@extends('backend.layouts.app')
@section('title', __('labels.backend.expenditurefinancialyear.title').' | '.app_name())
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
            <h3 class="page-title d-inline">Expenditure Statement for Financial Year Details</h3>
        </div>
        <div class="card-body">
            {{-- <div class="row">
            <div class="col-md-8" >
                <input class="FinancialYear" type="radio" name="FinancialYear"
                    id="currentFinancial" value="1" checked > Current Financial Year                
                <input class="FinancialYear" type="radio" name="FinancialYear"
                    id="oldFinancial" value="0" > Financial Year                
            </div>
         </div> --}}
		       
			   <div class="row" style="margin-left: 1px;"> 
                <div class="col-md-5">
                    <div class="row" >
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
                               class="table table-bordered table-striped dt-select">
                            <thead>
                            <tr>
                                <th rowspan="2">@lang('labels.general.sr_no')</th>
                                <th rowspan="2">Title</th>
                                <th rowspan="2">Track</th>
								<th rowspan="2">Venues</th>
                                <th rowspan="2">Duration</th>
                                <th rowspan="2">Attendees (Number)</th>
                                <th rowspan="2">Estimated Approved Amount (Rupees)</th>
                                <th rowspan="2">IFD Diary Number & Date</th>
                                <th colspan="3" style="text-align: center;">Bill Amount Details</th>
                                <th colspan="2" style="text-align: center;">Sanction Amount Details</th>                                
                                <th rowspan="2">UTR No</th>
                                <th rowspan="2">Released Amount (Rupees)</th>
                                <th rowspan="2">Released Payment Financial Year</th>
                                <th rowspan="2">Remarks</th>                                
                            </tr>
                            <th>Bill No. & Date</th>
                                <th>GST Amount (Rupees)</th>
                                <th>Amount (Rupees) Including GST</th>
                                <th >Sanction Order No. & Date</th>
                                <th >Amount (Rupees)</th>
                            </thead>                            
                            <tbody>
                            </tbody>
                            <tfoot>
                            <tr>
                                <th colspan="6">Total</th>
                                <th></th> <!-- Approved Amount Total -->
                                <th colspan="7"></th>
                                <th></th> <!-- Released Amount Total -->
                                <th></th> <!-- Sanctioned Amount Total -->
                                <th></th> <!-- Sanctioned Amount Total -->
                            </tr>
                        </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
@endsection

@push('after-scripts')
<script>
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
    // Financial year ends on March 31st of the next year
    var financialYearEnd = new Date(financialYearStart.getFullYear() + 1, 2, 31); // March 31st of next year

    // Manually format the start date and current date as YYYY-MM-DD
    var startDate = financialYearStart.getFullYear() + '-' +
                ('0' + (financialYearStart.getMonth() + 1)).slice(-2) + '-' + 
                ('0' + financialYearStart.getDate()).slice(-2);

    // Ensure to_date doesn't go beyond the financial year's end (March 31st)
    var currentDateFormatted =  financialYearEnd.getFullYear() + '-' + 
                           ('0' + (financialYearEnd.getMonth() + 1)).slice(-2) + '-' + 
                           ('0' + financialYearEnd.getDate()).slice(-2);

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
       
        if(track_id == ''){
            alert("Please Select Track!");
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
        if(from_date > to_date){
            alert("From Date Cannot be Greter than To Date.");
            return false;  
        }
        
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
    var customTitle = '';
    document.title = customTitle;

    $("#myTable").show();
    $('#myTable').DataTable().clear();
    $('#myTable').DataTable().destroy();

    var route = '{{ route('admin.expenditure-financial-year-total') }}';
    var columnsButton = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12,13,14,15];
    var formattedApprovedAmount, formattedReleasedAmount;
    // Global variables to store the totals
    var approvedAmountTotal = 0;
    var releasedAmountTotal = 0;

    var dataTable = $('#myTable').DataTable({
        processing: true,
        serverSide: false,
        iDisplayLength: -1,
        lengthMenu: [[50, 100, 500, -1], [50, 100, 500, "All"]],
        retrieve: true,
        dom: 'lfBrtip<"actions">',
        footerCallback: function (row, data, start, end, display) {
            var api = this.api();

            // Function to parse numeric values
            function parseValue(value) {
                if (typeof value === 'string') {
                    value = value.replace(/[^0-9.-]/g, '');  // Remove non-numeric characters
                }
                return isNaN(parseFloat(value)) ? 0 : parseFloat(value);
            }

            // Calculate totals for specific columns
            approvedAmountTotal = api.column(6, { page: 'all' }).data().reduce(function (a, b) {
                return parseValue(a) + parseValue(b);
            }, 0);

            releasedAmountTotal = api.column(14, { page: 'all' }).data().reduce(function (a, b) {
                return parseValue(a) + parseValue(b);
            }, 0);

            // Use Intl.NumberFormat to format the totals in INR (Indian Rupees)
             formattedApprovedAmount = new Intl.NumberFormat('en-IN', {
                style: 'currency',
                currency: 'INR',
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(approvedAmountTotal);

            formattedReleasedAmount = new Intl.NumberFormat('en-IN', {
                style: 'currency',
                currency: 'INR',
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(releasedAmountTotal);

            // Update the footer with formatted totals
            $(api.column(6).footer()).html(formattedApprovedAmount);
            $(api.column(14).footer()).html(formattedReleasedAmount);
        },
         buttons: [
            {
                extend: 'csv',
                exportOptions: {
                    columns: columnsButton
                },
                customize: function (csv) {
                // Append footer data to the CSV file
                var totalsRow = [
                'Total Approved Amount', formattedApprovedAmount,
                'Total Released Amount', formattedReleasedAmount
                ];
                csv += "\n" + totalsRow.join(',');
                return csv;
                }
            },
            {
                extend: 'pdf',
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
               
            }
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
            {data: 'DT_RowIndex', name: 'DT_RowIndex', class: 'sr-width'},
            {data: 'trainingtitle', name: 'trainingtitle'},
            {data: 'track_name', name: 'track_name'},
            {data: 'address', name: 'address'},
            {data: 'duration', name: 'duration'},
            {data: 'attendees', name: 'attendees'},
            {data: 'approved_amount', name: 'approved_amount'},
            {data: 'ifd_no_date', name: 'ifd_no_date'},
            {data: 'bill_no_date', name: 'bill_no_date'},
            {data: 'gst_bill_amount', name: 'gst_bill_amount'},
            {data: 'bill_amount', name: 'bill_amount'},
            {data: 'sanction_order_no_date', name: 'sanction_order_no_date'},
            {data: 'sanctioned_amount', name: 'sanctioned_amount'},
            {data: 'UTR_no', name: 'UTR_no'},
            {data: 'released_amount', name: 'released_amount'},
            {data: 'payment_financial_year', name: 'payment_financial_year'},
            {data: 'payment_status', name: 'payment_status'},
        ]
    });

    dataTable.on('draw', function () {
        // Now we are sure that the table is drawn and totals are updated
        // Updating the document title once the data is loaded
        document.title = 'Expenditure Statement for Financial Year Details <br/> Total Approved Amount: ' + formattedApprovedAmount + ' | Total Released Amount: ' + formattedReleasedAmount;
    });
}



var APP_URL = {!! json_encode(url('/')) !!};
// ************Training list dropdown on selection Track*****************
$('select[name="track"]').on('change', function() {
	$("#training").selectpicker("refresh");	    
});	

    $('select[name="track"]').on('change', function() {
	var track_id = $('#track').val();
    var type = $('input[type=radio][name=type]:checked').val();	
    var from_date = $('#from_date').val();
    var to_date = $('#to_date').val();    	
    if(track_id !='') {		 
		 if(type==2){
			$.ajax({
				url: APP_URL +'/user/expenditurefinancialtrainingTrackList',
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
				url: APP_URL +'/user/expenditurefinancialtrainingTrackList',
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
        if(track_id == '' || track_id == 'undefined'){
        alert("Please Select  Track!");  
        return false;
        }
    
	 if(type==2) { 
		  $.ajax({
				url: APP_URL +'/user/expenditurefinancialtrainingTrackList',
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
				url: APP_URL +'/user/expenditurefinancialtrainingTrackList',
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