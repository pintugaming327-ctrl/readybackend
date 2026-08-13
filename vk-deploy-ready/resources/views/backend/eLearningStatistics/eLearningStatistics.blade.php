@extends('backend.layouts.app')
@section('title', 'E-learning Statistics' .' | '.app_name())
@section('content')
<style>
    .inner.show{
        max-height: 250px !important;
    }
    @media print {
        @page {
            size: landscape;
        }
    }
</style>
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">E-learning Statistics</h3>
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
                        <p><strong>Designations:</strong></p>     
                        <select class="form-control selectpicker" name="designations_id" id="designations_id" multiple="multiple" title="Select Designations" data-live-search="true" data-actions-box="true">
                            @foreach($deginationLists as $deginationList)
                                <option value="{{$deginationList->id}}">{{$deginationList->designation}}</option>
                            @endforeach
						</select>              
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
                            <thead id="training_data">
                                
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

    var APP_URL = {!! json_encode(url('/')) !!};


    $(document).ready(function () {
        $("#training_data").hide();
        $("#designations_id").selectpicker("refresh");

        $('input[type=date]').on('change', function () {
            $('#designations_id').selectpicker('deselectAll');
            $("#designations_id").selectpicker("refresh");
            $("#training_data").hide();
            if ($.fn.DataTable.isDataTable('#myTable')) {
                $('#myTable').DataTable().clear().destroy();
            }
        });

        $('select[name="designations_id"]').on('change', function () {
            $("#training_data").hide();
            if ($.fn.DataTable.isDataTable('#myTable')) {
                $('#myTable').DataTable().clear().destroy();
            }
        });

        

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $("#b1").click(function() {
            const from_date = $('#from_date').val(); 
            const to_date = $('#to_date').val();
            const designations_id = $('#designations_id').val();

            if (!from_date) {
                alert("Please select the From date.");
                return false;
            }

            if (!to_date) {
                alert("Please select the To date.");
                return false;
            }

            if (from_date > to_date) {
                alert("From date can't be greater than To date.");
                return false;
            }

            $.post(APP_URL + '/user/e-learning-statistics-listajax/', {
                from_date, to_date, designations_id
            }, function(response) {
                const types = ['TDP', 'MDP'];
                let years = [];

                if (response.data.length > 0) {
                    const sample = response.data[0];
                    for (const key in sample) {
                        if (key.startsWith("count_tdp_")) {
                            let year = key.replace("count_tdp_", "");
                            years.push(year);
                        }
                    }
                }

                
                $("#training_data").show();

                
                let colspan = years.length * types.length;
                if (colspan === 0) colspan = 2;  // fallback to 2 columns (TDP, MDP) for empty

                let header1 = `
                    <tr>
                        <th rowspan="2">Sr No</th>
                        <th rowspan="2">Name</th>
                        <th rowspan="2">Emp Code</th>
                        <th rowspan="2">State</th>
                        <th rowspan="2">Designation</th>`;
                years.forEach(y => {
                    header1 += `<th colspan="2" style="text-align:center;">${y}</th>`;
                });

                if(years.length === 0) {
                    header1 += `<th colspan="2" style="text-align:center;">Year</th>`;
                }
                header1 += `</tr>`;

                
                let header2 = `<tr>`;
                if(years.length > 0) {
                    years.forEach(() => {
                        header2 += `<th>TDP</th><th>MDP</th>`;
                    });
                } else {
                    header2 += `<th>TDP</th><th>MDP</th>`;
                }
                header2 += `</tr>`;

                $("#training_data").html(header1 + header2);

               
                const columnsData = [
                    { data: "DT_RowIndex", name: "DT_RowIndex" },
                    { data: "full_name", name: "full_name" },
                    { data: "emp_code", name: "emp_code" },
                    { data: "state", name: "state" },
                    { data: "designation", name: "designation" },
                ];

                
                var exportHeaders = [];
                if(years.length > 0) {
                    exportHeaders = [
                        'Sr No', 'Name', 'Emp Code', 'State', 'Designation'
                    ];

                    years.forEach(y => {
                        columnsData.push({ data: `count_tdp_${y}`, name: `count_tdp_${y}` });
                        columnsData.push({ data: `count_mdp_${y}`, name: `count_mdp_${y}` });
                        exportHeaders.push(`TDP (${y})`);
                        exportHeaders.push(`MDP (${y})`);
                    });

                }else{
                    exportHeaders = ['Sr No', 'Name', 'Emp Code', 'State', 'Designation', 'TDP (Year)', 'MDP (Year)'];
                }

                

                // When no years, push dummy columns so DataTables won't fail
                if(years.length === 0) {
                    columnsData.push({ data: null, defaultContent: "-" });
                    columnsData.push({ data: null, defaultContent: "-" });
                    exportHeaders = ['Sr No', 'Name', 'Emp Code', 'State', 'Designation', 'TDP (Year)', 'MDP (Year)'];
                }

                const columnsButton = columnsData.map((_, i) => i);

                // Destroy existing DataTable before initializing new one
                if ($.fn.DataTable.isDataTable('#myTable')) {
                    $('#myTable').DataTable().clear().destroy();
                }

                $('#myTable').DataTable({
                    bDestroy: true,
                    dom: 'l<"clear">Bfrtip',
                    scrollY: 460,
                    scrollX: true,
                    fixedHeader: true,
                    scrollCollapse: true,
                    paging: true,
                    processing: true,
                    serverSide: false,
                    iDisplayLength: 50,
                    searching: true,
                    lengthMenu: [[50, 100, 500, -1], [50, 100, 500, 'All']],  // <-- Add this line

                    language: {
                        emptyTable: "No data available for selected filters"
                    },

                    ajax: {
                        url: APP_URL + '/user/e-learning-statistics-listajax/',
                        type: 'POST',
                        data: { from_date, to_date, designations_id }
                    },

                    columns: columnsData,

                    buttons: [
                        {
                            extend: 'excel',
                            title: 'E-learning Statistics',
                            exportOptions: {
                                columns: columnsButton,
                                format: {
                                    header: function (data, idx) {
                                        return exportHeaders[idx];
                                    }
                                }
                            }
                        },
                        {
                            extend: 'csv',
                            title: 'E-learning Statistics',
                            exportOptions: {
                                columns: columnsButton,
                                format: {
                                    header: function (data, idx) {
                                        return exportHeaders[idx];
                                    }
                                }
                            }
                        },
                        {
                            extend: 'print',
                            title: 'E-learning Statistics',
                            exportOptions: {
                                columns: columnsButton,
                                format: {
                                    header: function (data, idx) {
                                        return exportHeaders[idx];
                                    }
                                }
                            }
                        }
                    ]
                });
            });
        });



    });
</script>



@endpush