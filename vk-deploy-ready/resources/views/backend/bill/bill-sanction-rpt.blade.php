
@extends('backend.layouts.app')
@section('title', __('labels.backend.billsanction.title').' | '.app_name())
@section('content')
<style>
    .inner.show {
        max-height: 250px !important;
    }

    .doc-width {
        width: 30%;
    }

    .action-width {
        width: 13%;
    }

    .view_action-width {
        width: 18%;
    }

    .sr-width {
        width: 30px;
    }

    div#loader-img {
        margin-left: 48%;
        margin-top: 2%;
    }

    .view-del-btn {
        width: 23%;
        padding: 3px 35px 10px 1px;
        margin-top: 7px;
    }

    .view-del-icon {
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
        <h3 class="page-title d-inline">Bill & Sanction Order</h3>
    </div>
    <div class="card-body">

        <div class="row">
            <div class="row" style="margin:0%; margin-bottom:2%">
                <h6><b><u>Duration:</u></b></h6>
                <div class="col-md-12">
                </div>
                <div class="col-md-0" style="margin-left: 2%;">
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
            <div class="col-md-3">
                <h6><b><u>Track:</u></b></h6>
                <select class="form-control selectpicker" name="track" id="track" title="Select Track" multiple="multiple" data-live-search="true" data-actions-box="true">
                    @foreach($track as $y)
                    <option value="{{$y->id}}">{{$y->name}}</option>
                    @endforeach
                </select>
            </div>

           


        </div>

        <div class="row">

            <div class="col-md-8">
                <strong>
                    <input type="radio" id="type" name="type" value="1" checked="checked"> Trainings
                    <input type="radio" id="type" name="type" value="2"> Venues
                </strong>

                {{-- <select class="form-control selectpicker" name="training"  title="Select Trainings" id="training" multiple="multiple" data-live-search="true" data-actions-box="true">
                </select> --}}
                <select class="form-control selectpicker training_id" name="training" id="training" title="" multiple="multiple" data-live-search="true" data-actions-box="true">
                </select>
            </div>

            <div class="col-md-2">
                <p style="padding-top:10px;"></p>
                <input type="button" name="search_btn" id="search_btn" value="Search" class="btn btn-success">
            </div>
        </div>

        <div class="row">&nbsp;</div>



        <div class="row">
            <div class="col-12">
                <div class="table-responsive">


                    <table id="myTable"
                        class="table table-bordered table-striped  dt-select">
                        <thead>
                            <tr>
                                <th rowspan="2">@lang('labels.general.sr_no')</th>
                                <th rowspan="2">Title</th>
                                <th rowspan="2">Venues</th>
                                <th rowspan="2">Duration</th>
                                <th rowspan="2">Action</th>
                                <th colspan="9" style="text-align: center;">View Uploaded Documents</th>
                            </tr>
                            <th>Bill No.</th>
                            <th>Bill Date</th>
                            <th>Requested Amount</th>
                            <th>Sanction Order No.</th>
                            <th>Sanction Order Date</th>
                            <th>Sanctioned Amount</th>
                            <th>UTR No</th>
                            <th>UTR Date</th>
                            <th>Released Amount</th>
                            </tr>
                        </thead>

                        <tbody>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="7">Total</th>
                                <th id="totalRequestedAmount"></th>
                                <th colspan="2"></th>
                                <th id="totalSanctionedAmount"></th>
                                <th colspan="2"></th>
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

    $('input[type=date]').change(function() {
        $('#track').selectpicker('deselectAll');
    // Optionally, you can refresh the selectpicker to update the UI
$       ('#track').selectpicker('refresh');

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

    var table; // Declare table globally
    $(document).ready(function() {
        var track_id = $('#track').val();
        $("#myTable").hide();
        // Search Start
        $(document).on("click", '#search_btn', function() {
            var track_id = $('#track').val();
            var from_date = $('#from_date').val();
            var to_date = $('#to_date').val();
            var training = $('#training').val();
            var type = $('input[type=radio][name=type]:checked').val();

            if (track_id == '') {
                alert("Please Select Track!");
                return false;
            }
            if (from_date == '') {
                alert("Please Select From Date!");
                return false;
            }
            if (to_date == '') {
                alert("Please Select To Date!");
                return false;
            }

            if (type == 1 && training == '') {
                alert("Please Select Trainings List!");
                return false;
            }
            if (type == 2 && training == '') {
                alert("Please Select Venues List!");
                return false;
            }

            if (from_date > to_date) {
                alert("From Date Cannot be Greter than To Date.");
                return false;
            }

            if (track_id != '' && from_date != '' && to_date != '' && training != '') {
                viewAllData(track_id, training, type, from_date, to_date);
            }


        });

    });


    function viewAllData(track_id, training, type, from_date, to_date) {
        $("#myTable").show();
        $('#myTable').DataTable().clear();
        $('#myTable').DataTable().destroy();

        var route = '{{ route('admin.bill-sanction-rpt-data') }}';
        var columnsButton = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13];
        // DataTable initialization
        var dataTable = $('#myTable').DataTable({
            processing: true,
            serverSide: true,
            iDisplayLength: 50,
            lengthMenu: [[50,100,500, -1], [50,100,500, "All"]],
            retrieve: true,
            dom: 'lfBrtip<"actions">',
            buttons: [{
                    extend: 'excel',
                    exportOptions: {
                        columns: columnsButton
                    },
                    customize: function(xlsx) {
                        // Ensure the totals are calculated just before export
                        totalRequestedAmount = calculateTotalAmount(7, dataTable);
                        totalSanctionedAmount = calculateTotalAmount(10, dataTable);
                        totalReleasedAmount = calculateTotalAmount(13, dataTable);

                        // Get the sheet from xlsx
                        var sheet = xlsx.xl.worksheets['sheet1.xml'];

                        // Find the last row index to append the totals
                        var lastRowIndex = $(sheet).find('row').length + 1;

                        // Create a new row with totals
                        var row = '<row>';
                        row += '<c r="A' + lastRowIndex + '" t="s"><v>Total</v></c>';
                        row += '<c r="B' + lastRowIndex + '"><v></v></c>';
                        row += '<c r="C' + lastRowIndex + '"><v></v></c>';
                        row += '<c r="D' + lastRowIndex + '"><v></v></c>';
                        row += '<c r="E' + lastRowIndex + '"><v></v></c>';
                        row += '<c r="F' + lastRowIndex + '"><v></v></c>';
                        row += '<c r="G' + lastRowIndex + '"><v></v></c>';
                        // Format the totals with two decimal places and set as numeric format (t="n")
                        row += '<c r="H' + lastRowIndex + '" t="n"><v>' + totalRequestedAmount.toFixed(2) + '</v></c>';
                        row += '<c r="I' + lastRowIndex + '"><v></v></c>';
                        row += '<c r="J' + lastRowIndex + '"><v></v></c>';
                        row += '<c r="K' + lastRowIndex + '" t="n"><v>' + totalSanctionedAmount.toFixed(2) + '</v></c>';
                        row += '<c r="L' + lastRowIndex + '"><v></v></c>';
                        row += '<c r="M' + lastRowIndex + '"><v></v></c>';
                        row += '<c r="N' + lastRowIndex + '" t="n"><v>' + totalReleasedAmount.toFixed(2) + '</v></c>';
                        row += '</row>';

                        // Append the row to the sheet
                        $(sheet).find('sheetData').append(row);
                    }
                },
                {
                    extend: 'csv',
                    exportOptions: {
                        columns: columnsButton
                    },
                    customize: function(csv) {
                        var totalsRow = '\nTotal ,' + ',' + ',' + ',' + ',' + ',' + ',' + totalRequestedAmount.toFixed(2) + ',' + ',' + ',' + totalSanctionedAmount.toFixed(2) + ',' + ',' + ',' + totalReleasedAmount.toFixed(2);
                        return csv + totalsRow;
                    }
                },
                
                {
                    extend: 'print',
                    exportOptions: {
                        columns: columnsButton
                    },
                    customize: function(win) {
                        // Ensure totals are valid numbers
                        var validTotalRequestedAmount = isNaN(totalRequestedAmount) ? 0 : totalRequestedAmount;
                        var validTotalSanctionedAmount = isNaN(totalSanctionedAmount) ? 0 : totalSanctionedAmount;
                        var validTotalReleasedAmount = isNaN(totalReleasedAmount) ? 0 : totalReleasedAmount;

                        var footer = '<div style="text-align: center; font-weight: bold;">' +
                            'Total Requested Amount: ₹ ' + validTotalRequestedAmount.toFixed(2) + ' | ' +
                            'Total Sanctioned Amount: ₹ ' + validTotalSanctionedAmount.toFixed(2) + ' | ' +
                            'Total Released Amount: ₹ ' + validTotalReleasedAmount.toFixed(2) +
                            '</div>';

                        $(win.document.body).append(footer);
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
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    class: 'sr-width'
                },
                {
                    data: 'title',
                    name: 'title'
                },
                {
                    data: 'address',
                    name: 'address'
                },
                {
                    data: 'duration',
                    name: 'duration'
                },
                {
                    data: 'action',
                    name: 'action',
                    class: 'action-width'
                },
                {
                    data: 'bill_no',
                    name: 'bill_no'
                },
                {
                    data: 'bill_date',
                    name: 'bill_date'
                },
                {
                    data: 'bill_amount',
                    name: 'bill_amount'
                },
                {
                    data: 'sanction_no',
                    name: 'sanction_no'
                },
                {
                    data: 'sanction_date',
                    name: 'sanction_date'
                },
                {
                    data: 'sanction_amount',
                    name: 'sanction_amount'
                },
                {
                    data: 'utr_no',
                    name: 'utr_no'
                },
                {
                    data: 'utr_date',
                    name: 'utr_date'
                },
                {
                    data: 'amount',
                    name: 'amount'
                },
            ],
            drawCallback: function() {
                // Calculate totals after data is drawn
                totalRequestedAmount = calculateTotalAmount(7, dataTable);
                totalSanctionedAmount = calculateTotalAmount(10, dataTable);
                totalReleasedAmount = calculateTotalAmount(13, dataTable);

                $('#totalRequestedAmount').text('₹ ' + totalRequestedAmount.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",") + '/-');
                $('#totalSanctionedAmount').text('₹ ' + totalSanctionedAmount.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",") + '/-');
                $('#totalReleasedAmount').text('₹ ' + totalReleasedAmount.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",") + '/-');
            }
        });

        // Function to calculate total amount from specific column
        function calculateTotalAmount(columnIndex, dataTable) {
            var totalAmount = [];
            dataTable.column(columnIndex).nodes().to$().each(function(index, cell) {
                var amountText = $(cell).text().trim();
                if (amountText) {
                    var amountValue = amountText.replace(/,/g, '').trim();
                    if (!isNaN(amountValue)) {
                        totalAmount.push(parseFloat(amountValue));
                    }
                }
            });

            return totalAmount.reduce(function(sum, value) {
                return sum + value;
            }, 0);
        }


    }

    var APP_URL = {!!json_encode(url('/'))!!};
    // ************Training list dropdown on selection Track*****************
    $('select[name="track"]').on('change', function() {

        $("#training").selectpicker("refresh");
    });

    $('select[name="track"]').on('change', function() {
        var track_id = $('#track').val();
        
        var type = $('input[type=radio][name=type]:checked').val();
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();

        if (to_date != '' && from_date != '' && track_id != '') {

            if (type == 2) {
                $.ajax({
                    url: APP_URL + '/user/trainingTrackList',
                    type: "GET",
                    data: {
                        'track_id': track_id,
                        'type': type,
                        'from_date': from_date,
                        'to_date': to_date
                    },
                    success: function(data) {
                        $('select[name="training"]').empty();
                        var $domainSelect = $('#training');
                        $domainSelect.empty();
                        $.each(data, function(k, v) {
                            $domainSelect.append('select[name="training"]').append('<option value="' + v.venue_id + '" data="' + v.address + '">' + v.address + '</option>');
                        });
                        $domainSelect.selectpicker('refresh');
                    }
                });
            }

            if (type == 1) {
                $.ajax({
                    url: APP_URL + '/user/trainingTrackList',
                    type: "GET",
                    data: {
                        'track_id': track_id,
                        'type': type,
                        'from_date': from_date,
                        'to_date': to_date
                    },
                    success: function(data) {
                        $('select[name="training"]').empty();
                        var $domainSelect = $('#training');
                        $domainSelect.empty();
                        $.each(data, function(k, v) {
                            $domainSelect.append('select[name="training"]').append('<option value="' + v.id + '" data="' + v.title + '">' + v.title + '</option>');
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

        if (type == 2 && to_date != '') {
            $.ajax({
                url: APP_URL + '/user/trainingTrackList',
                type: "GET",
                data: {
                    'track_id': track_id,
                    'type': type,
                    'from_date': from_date,
                    'to_date': to_date
                },
                success: function(data) {
                    $('select[name="training"]').empty();
                    var $domainSelect = $('#training');
                    $domainSelect.empty();
                    $.each(data, function(k, v) {
                        $domainSelect.append('select[name="training"]').append('<option value="' + v.venue_id + '" data="' + v.address + '">' + v.address + '</option>');
                    });
                    $domainSelect.selectpicker('refresh');
                }
            });
        }
        if (type == 1 && to_date != '') {
            $.ajax({
                url: APP_URL + '/user/trainingTrackList',
                type: "GET",
                data: {
                    'track_id': track_id,
                    'type': type,
                    'from_date': from_date,
                    'to_date': to_date
                },
                success: function(data) {
                    $('select[name="training"]').empty();
                    var $domainSelect = $('#training');
                    $domainSelect.empty();
                    $.each(data, function(k, v) {
                        $domainSelect.append('select[name="training"]').append('<option value="' + v.id + '" data="' + v.title + '">' + v.title + '</option>');
                    });
                    $domainSelect.selectpicker('refresh');
                }
            });
        }

    });
</script>

@endpush