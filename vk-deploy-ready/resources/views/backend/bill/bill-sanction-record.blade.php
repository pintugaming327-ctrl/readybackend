@extends('backend.layouts.app')
@section('title', __('labels.backend.billsanction.title').' | '.app_name())
@section('content')
<style>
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

table.dataTable thead>tr>th.sorting_asc, table.dataTable thead>tr>th.sorting_desc, table.dataTable thead>tr>th.sorting, table.dataTable thead>tr>td.sorting_asc, table.dataTable thead>tr>td.sorting_desc, table.dataTable thead>tr>td.sorting{
    padding-right: 40px !important;
}

</style>

    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Bill & Sanction Order</h3>
        </div>
        <div class="card-body">
            <div class="float-right">
                <a href="{{ route('admin.bill-sanction-rpt') }}" target="_blank" class="btn btn-secondary">Generate Report</a>
            </div>
            <div class="row"> 
                <div class="col-md-3">
                    <h6><b><u class="require">Track:</u></b></h6>
                    <select class="form-control selectpicker" name="track[]" id="track" title="Select Track" multiple="multiple" data-live-search="true" data-actions-box="true">
                        @foreach($track as $y)
                            <option value="{{$y->id}}">{{$y->name}}</option>
                        @endforeach
                    </select>
                </div>

                <div class="row" style="margin:0%; margin-bottom:2%"> 
                    <h6><b><u>Duration:</u></b></h6>
                    <div class="col-md-12">
                    </div>
                    <div class="col-md-0" style="margin-left: 2%;">
                        <label class="recontrol-label "><b>From</b></label>
                    </div>
                    <div class="col-md-4">
                        <input class="form-control" required id="from_date" name="from_date" type="date">
                    </div>

                    <div class="col-md-0">
                        <label class="recontrol-label "><b>To</b></label>
                    </div>
                    <div class="col-md-4">
                        <input class="form-control" required id="to_date" name="to_date" type="date">
                    </div>
                    <div class="col-md-2">
                        <input type="button" name="search_btn" id="search_btn" value="Search" class="btn btn-success" >
                    </div>
                </div>                
            </div>        

            <div class="row"> 
                <div class="col-12">
                    <div class="table-responsive">
                        
                        <table id="myTable"
                               class="table table-bordered table-striped @if(auth()->user()->isAdmin()) @if ( request('show_deleted') != 1 ) dt-select @endif @endcan">
                            <thead>
                            <tr>
                                <th rowspan="2">@lang('labels.general.sr_no')</th>
                                <th rowspan="2">Title</th>
                                <th rowspan="2">Venues</th>
                                <th rowspan="2">Duration</th>
                                <th rowspan="2">Action</th>
                                <th colspan="3" style="text-align: center;">View Uploaded Documents</th>
                            </tr>
                                <th>Bill Document/ Requested Amount</th>
                                <th>Sanction Order Document/ Sanctioned Amount</th>
                                <th>Released Amount</th>
                            </tr>
                            </thead>

                            <tbody>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="5">Total</th>
                                    <th id="totalRequestedAmount"></th>
                                    <th id="totalSanctionedAmount"></th>
                                    <th id="totalReleasedAmount"></th>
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

     document.addEventListener('DOMContentLoaded', function() {
        // Training Year
        var selectTrackr = document.getElementById('track');
        $(selectTrackr).selectpicker('selectAll');
    });

    var table; // Declare table globally

$(document).ready(function () {
    var track_id = $('#track').val();
    var from_date = $('#from_date').val();
    var to_date = $('#to_date').val();
    viewAllData(track_id, from_date, to_date);

    $(document).on("click", '#search_btn', function () {
        var track_id = $('#track').val();
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();

        if (from_date == '') {
            alert("Please Select From Date!");
            return false;
        }
        if (to_date == '') {
            alert("Please Select To Date!");
            return false;
        }

        if (track_id == '') {
            alert("Please Select Track!");
            return false;
        }
        if (from_date > to_date) {
            alert("From Date Cannot be Greater than To Date.");
            return false;
        }

        viewAllData(track_id, from_date, to_date);
    });
});

function viewAllData(track_id, from_date, to_date) {
    $('#myTable').DataTable().clear();
    $('#myTable').DataTable().destroy();

    var route = '{{ route('admin.bill-sanction-record-data') }}';

    var dataTable = $('#myTable').DataTable({
        processing: true,
        serverSide: true,
        iDisplayLength: 50,
           lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
        retrieve: true,
        dom: 'lfBrtip<"actions">',
        buttons: [
            'colvis'
        ],
        ajax: {
            url: route,
            type: "POST",
            data: {
                'track_id': track_id.length > 0 ? track_id : null,
                'from_date': from_date,
                'to_date': to_date,
                '_token': "{{ csrf_token() }}"
            },
            dataSrc: function (json) {
                json.totalRequestedAmount = parseFloat(json.totalRequestedAmount) || 0;
                json.totalReleasedAmount = parseFloat(json.totalReleasedAmount) || 0;
                return json.data;
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', class: 'sr-width' },
            { data: 'title', name: 'title' },
	        {data: 'address', name: 'address'},
            { data: 'duration', name: 'duration' },
            { data: 'action', name: 'action', class: 'action-width' },
            { data: 'bill_action', name: 'bill_action' },
            { data: 'sanction_action', name: 'sanction_action' },
            { data: 'amount', name: 'amount', class: 'highlight-cell' } // Add specific class
        ],
        drawCallback: function () {

        // TotalRequestedAmount code start
            // Get the amount data from the cells with the highlight-cell-1 class
            var totalRequestedAmount = [];

            dataTable.column(5).nodes().to$().each(function (index, cell) {
                // Grab the value inside the <span class="highlight-cell">
                var totalRequestedAmountText = $(cell).find('.highlight-cell-1').text().trim(); // Get the text from the <span>
                if (totalRequestedAmountText) {
                     // Strip the currency symbol, the commas, and the /- suffix
                     var totalRequestedAmount_amountValue = totalRequestedAmountText.replace('₹', '').replace('/-', '').replace(/,/g, '').trim();
                     totalRequestedAmount.push(parseFloat(totalRequestedAmount_amountValue)); // Store the numeric value
                }
            });

            // Log the amount data (values as numbers)                     

            // Calculate total sum of the amount values
            var totalRequestedAmount = totalRequestedAmount.reduce(function (sum, value) {
                return sum + value;
            }, 0);
          

            // Optionally, update the total in the HTML (you can display it wherever you want)
            $('#totalRequestedAmount').text('₹ ' + totalRequestedAmount.toFixed(2) + '/-');
        // TotalRequestedAmount code end

        // TotalSanctionedAmount code start
            // Get the amount data from the cells with the highlight-cell-2 class
            var totalSanctionedAmount = [];
            dataTable.column(6).nodes().to$().each(function (index, cell) {
                // Grab the value inside the <span class="highlight-cell">
                var totalSanctionedAmountText = $(cell).find('.highlight-cell-2').text().trim(); // Get the text from the <span>
                if (totalSanctionedAmountText) {
                     // Strip the currency symbol, the commas, and the /- suffix
                     var totalSanctionedAmount_amountValue = totalSanctionedAmountText.replace('₹', '').replace('/-', '').replace(/,/g, '').trim();
                     totalSanctionedAmount.push(parseFloat(totalSanctionedAmount_amountValue)); // Store the numeric value
                }
            });

            // Log the amount data (values as numbers)          

            // Calculate total sum of the amount values
            var totalSanctionedAmount = totalSanctionedAmount.reduce(function (sum, value) {
                return sum + value;
            }, 0);

            // Optionally, update the total in the HTML (you can display it wherever you want)
            $('#totalSanctionedAmount').text('₹ ' + totalSanctionedAmount.toFixed(2) + '/-');
        // TotalSanctionedAmount code end


        // TotalReleasedAmount code start
            // Get the amount data from the cells with the highlight-cell-3 class
            var totalReleasedAmount = [];
            dataTable.column(7).nodes().to$().each(function (index, cell) {
                // Grab the value inside the <span class="highlight-cell">
                var totalReleasedAmountText = $(cell).find('.highlight-cell-3').text().trim(); // Get the text from the <span>
                if (totalReleasedAmountText) {
                     // Strip the currency symbol, the commas, and the /- suffix
                     var totalRequestedAmount_amountValue = totalReleasedAmountText.replace('₹', '').replace('/-', '').replace(/,/g, '').trim();
                     totalReleasedAmount.push(parseFloat(totalRequestedAmount_amountValue)); // Store the numeric value
                }
            });

            // Log the amount data (values as numbers)         

            // Calculate total sum of the amount values
            var totalReleasedAmount = totalReleasedAmount.reduce(function (sum, value) {
                return sum + value;
            }, 0);

            // Optionally, update the total in the HTML (you can display it wherever you want)
            $('#totalReleasedAmount').text('₹ ' + totalReleasedAmount.toFixed(2) + '/-');
        // TotalReleasedAmount code end
            
        }
    });
}




    </script>

@endpush