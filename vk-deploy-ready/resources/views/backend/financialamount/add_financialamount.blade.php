@extends('backend.layouts.app')
@section('title', __('labels.backend.financialamount.title').' | '.app_name())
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
        <h3 class="page-title d-inline">Management of Financial Approval</h3>
    </div>
    <div class="card-body">            

        <div class="row">   
            <div class="col-md-5">
                <div class="row" style="margin:0%; margin-bottom:2%"> 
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
            <div class="col-md-7">
                <div class="row">
                    <div class="col-md-0" style="margin-left: 1px;">
                        <label class="recontrol-label require"><b>Track</b></label>
                    </div>  
                    <div class="col-md-4">
                     <select class="form-control selectpicker" name="track[]" id="track" title="Select Track" multiple="multiple" data-live-search="true" data-actions-box="true">
                        @foreach($track as $y)
                            <option value="{{$y->id}}">{{$y->name}}</option>
                        @endforeach
                    </select>
                    </div>
                    <div class="col-md-0" style="margin-left: 1px;">
                        <label class="recontrol-label require"><b>Status</b></label>
                    </div> 
                    <div class="col-md-4">
                        <select class="form-control selectpicker" name="status[]" id="status" title="Select Status" multiple="multiple" data-live-search="true" data-actions-box="true">
                         <option value="1">Published</option>
                         <option value="0">Unpublished</option> 
                       </select>
                       </div>
                    <div class="col-md-2">
                        <input type="button" name="search_btn" id="search_btn" value="Search" class="btn btn-success" >
                    </div>
                </div>
            </div>
        </div><br/>

        <div class="row"> 
            <div class="col-12">
                <div class="table-responsive">

                    <table id="myTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>@lang('labels.general.sr_no')</th>
                                <th>Title</th>
                                <th>Venues</th>
                                <th>Duration</th>
                                <th>Training Status</th>
                                <th>Approved Amount (Rupees)</th>
                                <th>IFD Diary Number</th>
                                <th>IFD Diary Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="5">Total</th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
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

    document.addEventListener('DOMContentLoaded', function() {
        var selectTrackr = document.getElementById('track');
        $(selectTrackr).selectpicker('selectAll');

        var selectStatus = document.getElementById('status');
        $(selectStatus).selectpicker('selectAll');
    });

    $(document).ready(function () {
        var track_id = $('#track').val();
        var from_date = $('#from_date').val(); 
        var to_date = $('#to_date').val(); 
        var status = $('#status').val();
        
        viewAllData(track_id, from_date, to_date, status);

        // Search Start
        $(document).on("click", '#search_btn', function() {
            var track_id = $('#track').val();
            var from_date = $('#from_date').val(); 
            var to_date = $('#to_date').val(); 
            var status = $('#status').val();

            if (from_date == '') {
                alert("Please Select From Date!");
                return false;
            }
            if (to_date == '') {
                alert("Please Select To Date!");
                return false;
            }
            if (from_date > to_date) {
                alert("From Date Cannot be Greater than To Date.");
                return false;  
            }

            if (track_id == '') {
                alert("Please Select Track!");
                return false;
            }       

            viewAllData(track_id, from_date, to_date, status);
        });
    });

    function viewAllData(track_id, from_date, to_date, status) {
    // Clear and destroy the DataTable instance
    $('#myTable').DataTable().clear();
    $('#myTable').DataTable().destroy();

    var route = '{{ route('admin.financialamount-data') }}';
    var columnsButton = [0, 1, 2, 3, 4, 5, 6, 7];

    var dataTable = $('#myTable').DataTable({
    processing: true,
    serverSide: false,
    iDisplayLength: -1,
    // iDisplayLength: 50,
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
            approvedAmountTotal = api.column(5, { page: 'all' }).data().reduce(function (a, b) {
                return parseValue(a) + parseValue(b);
            }, 0);
            // Use Intl.NumberFormat to format the totals in INR (Indian Rupees)
             formattedApprovedAmount = new Intl.NumberFormat('en-IN', {
                style: 'currency',
                currency: 'INR',
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(approvedAmountTotal);
            // Update the footer with formatted totals
            $(api.column(5).footer()).html(formattedApprovedAmount);
            
        },
    buttons: [
        {
                extend: 'csv',
                exportOptions: {
                    columns:  columnsButton
                },
                customize: function (csv) {
                // Append footer data to the CSV file
                var totalsRow = [
                'Total Approved Amount', formattedApprovedAmount
                ];
                csv += "\n" + totalsRow.join(',');
                return csv;
                }
            },
        {
            extend: 'pdf',
            orientation: 'landscape',
            exportOptions: 
            { columns: columnsButton }
        },
        {
            extend: 'print',
            exportOptions: { columns: columnsButton }
        }
    ],
    ajax: {
        url: route,
        type: "POST",
        data: function(d) {
            d.track_id = track_id.length > 0 ? track_id : null;
            d.from_date = from_date;
            d.to_date = to_date;
            d.status = status;
            d._token = "{{ csrf_token() }}";
        }
    },
    columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', class: 'sr-width' },
        { data: 'title', name: 'title' },
        { data: 'address', name: 'address' },
        { data: 'duration', name: 'duration' },
        { data: 'training_status', name: 'training_status' },
        { data: 'approved_amount', name: 'approved_amount' },
        { data: 'ifd_no', name: 'ifd_no' },
        { data: 'ifd_date', name: 'ifd_date' },
        { data: 'action', name: 'action', class: 'action-width' }
    ],
    
    });
    dataTable.on('draw', function () {
        // Now we are sure that the table is drawn and totals are updated
        // Updating the document title once the data is loaded
        document.title = 'Total Financial Approval Amount : ' + formattedApprovedAmount ;
    });

}

</script>
@endpush