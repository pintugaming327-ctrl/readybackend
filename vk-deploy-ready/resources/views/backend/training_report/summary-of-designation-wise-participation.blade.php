@extends('backend.layouts.app')
@section('title', __('labels.backend.participation-training.title') . ' | ' . app_name())
@section('content')
    <style>
        .inner.show {
            max-height: 250px !important;
        }

        .text-center {
            text-align: center;
        }

        table.dataTable thead th.sorting:before,
        table.dataTable thead th.sorting_asc:before,
        table.dataTable thead th.sorting_desc:before {
            display: none; /* Hides the sorting icons */
        }

        table.dataTable thead th.sorting:after,
        table.dataTable thead th.sorting_asc:after,
        table.dataTable thead th.sorting_desc:after {
            display: none; /* Hides the sorting icons */
        }

    </style>
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">
                {{-- @lang('labels.backend.state-eLearning.title') --}}
                Summary of designation wise participation in classroom training
            </h3>
        </div>
        <div class="filterPanel f-box">
            <div class="row">
                <div class="col-md-3">
                    <p><strong>State</strong><span class="recontrol-label require"></span></p>

                    <select class="form-control selectpicker" name="state_id" id="state_id" multiple="multiple"
                        title="Select State" data-live-search="true" data-actions-box="true">
                        @foreach ($states as $s)
                            @if (auth()->user()->is_admin == 1 && $loginStateId == 44)
                                <option value="{{ $s->id }}">{{ $s->state }}</option>
                            @else
                                <option value="{{ $s->id }}" {{ $s->id == $loginStateId ? 'selected' : '' }}>
                                    {{ $s->state }}</option>
                            @endif
                        @endforeach

                    </select>

                </div>
                <div class="col-md-5">
                    <div class="row">
                        <?php
                        // Get the current date in YYYY-MM-DD format
                        $currentDate = date('Y-m-d');
                        $currentDateMinusOne = date('Y-m-d', strtotime('-1 day'));
                        // echo $currentDate;
                        ?>
                        <h6>&nbsp; <b><u>Duration:</u></b></h6>
                        <div class="col-md-12">
                        </div>
                        <div class="col-md-0" style="margin-left: 2%;">
                            <label class="recontrol-label require"><b>From</b></label>
                        </div>
                        <div class="col-md-5">
                            <input class="form-control" id="from_date" name="from_date" type="date"
                                max="{{ $currentDateMinusOne }}">
                        </div>

                        <div class="col-md-0">
                            <label class="recontrol-label require"><b>To</b></label>
                        </div>
                        <div class="col-md-5">
                            <input class="form-control" id="to_date" name="to_date" type="date"
                                max="{{ $currentDate }}">
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <p><strong>Track</strong><span class="recontrol-label require"></span></p>
                    <select class="form-control selectpicker" name="track_id" id="track_id" multiple="multiple"
                        title="Select Track" data-live-search="true" data-actions-box="true">
                        @foreach ($trackList as $y)
                            <option value="{{ $y->id }}">{{ $y->name }}</option>
                        @endforeach

                    </select>

                </div>

                <div class="col-md-4">
                    <p><strong>Cetegory</strong><span class="recontrol-label require"></span></p>
                    <select class="form-control selectpicker" name="category_id" id="category_id" multiple="multiple"
                        title="Select Category" data-live-search="true" data-actions-box="true">

                    </select>
                </div>

                <div class="col-md-6">
                    <p><strong>Training Title</strong><span class="recontrol-label require"></span></p>
                    <select class="form-control selectpicker" name="training_title" id="training_title" multiple="multiple"
                        title="Select Training Title" data-live-search="true" data-actions-box="true">


                    </select>
                </div>
                <div class="col-md-2">
                    <p style="padding-top:15px;"></p>
                    <input type="button" name="b1" id="b1" value="Search" class="btn btn-success">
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
                                    <th>Training Title</th>
                                    <th>Duration</th>
                                    <th>Total Participants</th>
                                    <th>Designation</th>
                                    <th>Total Officer</th>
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







    {{-- modal code start --}}
    <div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="detailsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="width: 200%;margin-left: -150px;">
                <div class="modal-header" style="display: inline">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h2 class="modal-title" id="m_title">Training</h2>
                    <p class="modal-subtitle" id="m_duration">Duration :</p>
                </div>
                <div class="modal-body">
                    <div id="tableContainer"></div>
                    <div id="paginationControls" class="text-center"></div>

                </div>
            </div>
        </div>
    </div>
    {{-- modal code end --}}



@endsection
@push('after-scripts')
    <script type="text/javascript">
     $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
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

        $(document).ready(function() {
            $("#training_data").hide();
            $("#b1").click(function() {
                var stateId = $('#state_id').val();
                var trainingTitle = $('#training_title').val();
                var from_date = $('#from_date').val();
                // alert(from_date);
                var to_date = $('#to_date').val();
                var track_id = $('#track_id').val();
                var category_id = $('#category_id').val();


                if (from_date == '' && to_date == '' && trainingTitle == '' && track_id == '' &&
                    category_id == '' && stateId == '') {
                    alert(
                        "Please Select State, Track, Category, Duration and Training Title to Search Data!"
                    );
                    return false;
                }
                if (stateId == '') {
                    alert("Please Select State to Search Data!");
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
                if (track_id == '') {
                    alert("Please Select Track to Search Data!");
                    return false;
                }
                if (category_id == '') {
                    alert("Please Select Category to Search Data!");
                    return false;
                }

                if (trainingTitle == '') {
                    alert("Please Select Training Title to Search Data!");
                    return false;
                }
                if (from_date >= to_date) {
                    alert("From Date can not greater than and equal to To Date!");
                    return false;
                }
                if (trainingTitle == '' || trainingTitle == 'undefine') {
                    $('#myTable').DataTable().clear();
                    $('#myTable').DataTable().destroy();
                    $("#training_data").hide();
                    return false;
                }

                $("#training_data").show();
                var mainText = '';
                var columnsData = '';
                var columnsButton = '';
                var columnsPercentage = '';

                mainText = 'Summary of designation wise participation in classroom training \n';

                var Heading = mainText;

                columnsData = [{
                        data: "DT_RowIndex",
                        name: 'DT_RowIndex',
                        searchable: false,
                        orderable: false,
                        className: 'text-center',

                    },
                    {
                        data: "training_title",
                        name: 'training_title',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: "duration",
                        name: 'duration',
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                    },
                    {
                        data: "total_participant",
                        name: 'total_participant',
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                    },
                    {
                        data: "designation",
                        name: 'designation',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: "total_officer",
                        name: 'total_officer',
                        searchable: false,
                        orderable: false,
                        className: 'text-center'
                    },

                ];
                columnsButton = [0, 1, 2, 3, 4, 5];
                var counter = 0;
                var count_same_crt_id = 0;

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
                    // iDisplayLength: 10,
                    // lengthMenu: [10, 25, 50, 100, -1], // Options for display lengths and -1 value for all data.
                    iDisplayLength: -1, // Default display length
                    lengthMenu: [
                        [-1], // Internal values
                        ['All'] // Display labels
                    ],
                    searching: false,
                    filter: false,
                    // language: {
                    //     info: "Showing entries _START_ to _END_ out of _TOTAL_", // Customize the info text
                    //     infoEmpty: "No entries available", // Message when there are no entries
                    //     infoFiltered: "(filtered from _MAX_ total entries)", // Message when entries are filtered
                    // },
                    language: {
                        info: "", // Hide info text
                        infoEmpty: "No entries available", // Message when there are no entries
                        infoFiltered: false, // Hide filtered info
                    },

                    ajax: {
                        url: APP_URL + '/user/summary-of-designation-wise-participation-listajax',
                        type: 'POST',
                        data: function(d) {
                            return {
                                trainingTitle: trainingTitle,
                                stateId: stateId
                            };
                        },
                        error: function(xhr) {
                            // Handle validation errors
                            if (xhr.status === 422) {
                                var errors = xhr.responseJSON.errors;
                                displayErrors(errors);
                            }
                            if (xhr.status === 500) {
                                if (xhr.responseText) {
                                    var response = JSON.parse(xhr.responseText);
                                    if (response.error) {
                                        errorMessage = response.error;
                                        alert(errorMessage);
                                    }
                                }
                                // alert(xhr.responseText);
                                $('#myTable').DataTable().clear();
                                $('#myTable').DataTable().destroy();
                                $("#training_data").hide();
                                return false;
                            }
                        }

                    },

                    columns: columnsData,
                    createdRow: function(row, data, dataIndex) {
                        // Update counter and current values if there's a change
                        if (data.training_id != null) {
                            counter++;
                        }

                        if (data.training_id != null) {
                            count_same_crt_id = data.count_same_crt_id;
                            // console.log(count_same_crt_id);
                        }

                        //Set the row index
                        $('td:eq(0)', row).html(counter);

                        if (counter % 2 === 0) {
                            // If counter is even
                            $(row).css('background-color', '#ffffff'); // Change to your desired color
                        } else {
                            // If counter is odd
                            $(row).css('background-color', 'rgb(251, 235, 235, 0.82)'); // Change to another color
                        }


                        // Check if we need to merge cells
                        if (dataIndex > 0) {
                            // var prevRowData = this.api().row(dataIndex - 1).data();
                            var prevRow = this.api().row(dataIndex - 1).node();

                        
                            // Check conditions for merging
                            if (data.training_id == null) {
                                 
                                // Hide s.no cell and merge
                                $('td:eq(0)', row).hide(); // Adjust index for training_title
                                var rowspan = parseInt($('td:eq(0)', prevRow).attr('rowspan') ||
                                    1);
                                rowspan = count_same_crt_id;
                                $('td:eq(0)', prevRow).attr('rowspan', rowspan);

                                // Hide training_title cell and merge
                                $('td:eq(1)', row).hide(); // Adjust index for training_title
                                var rowspan = parseInt($('td:eq(1)', prevRow).attr('rowspan') ||
                                    1);
                                rowspan = count_same_crt_id;
                                $('td:eq(1)', prevRow).attr('rowspan', rowspan);

                                // Hide duration cell and merge
                                $('td:eq(2)', row).hide(); // Adjust index for training_title
                                var rowspan = parseInt($('td:eq(2)', prevRow).attr('rowspan') ||
                                    1);
                                rowspan = count_same_crt_id;
                                $('td:eq(2)', prevRow).attr('rowspan', rowspan);

                                // Hide total_participant cell and merge
                                $('td:eq(3)', row).hide(); // Adjust index for training_title
                                var rowspan = parseInt($('td:eq(3)', prevRow).attr('rowspan') ||
                                    1);
                                rowspan = count_same_crt_id;
                                $('td:eq(3)', prevRow).attr('rowspan', rowspan);
                            }

                        }

                    },


                    buttons: [{
                            extend: 'excel',
                            title: Heading,
                            exportOptions: {
                                // columns: columnsButton
                                format: {
                                    body: function(data, row, column, node) {
                                        // Handle cases for merged cells
                                        if ($(node).is(':hidden') || data === null) {
                                            return ''; // Return an empty string for hidden or undefined cells
                                        }
                                        return $(node).text(); // Return the text for visible cells
                                    }
                                },
                                columns: [0, 1, 2, 3, 4, 5]
                            }
                        },
                        {
                            extend: 'csv',
                            title: Heading,
                            exportOptions: {
                                // columns: columnsButton
                                format: {
                                    body: function(data, row, column, node) {
                                        // Handle cases for merged cells
                                        if ($(node).is(':hidden') || data === null) {
                                            return ''; // Return an empty string for hidden or undefined cells
                                        }
                                        return $(node).text(); // Return the text for visible cells
                                    }
                                },
                                columns: [0, 1, 2, 3, 4, 5]
                            }
                        },
                        {
                            extend: 'pdfHtml5',
                            title: Heading,
                            orientation: 'landscape',
                            pageSize: 'A4',
                            customize: function(doc) {
                                doc.defaultStyle.fontSize = 8;
                                doc.content[1].table.widths = columnsPercentage;
                            },
                            exportOptions: {
                                // columns: columnsButton
                                format: {
                                    body: function(data, row, column, node) {
                                        // Handle cases for merged cells
                                        if ($(node).is(':hidden') || data === null) {
                                            return ''; // Return an empty string for hidden or undefined cells
                                        }
                                        return $(node).text(); // Return the text for visible cells
                                    }
                                },
                                
                                columns: [0, 1, 2, 3, 4, 5]
                            },
                            
                        },

                    ],

                });
                // Set up CSRF token for AJAX requests
               

            });

            function displayErrors(errors) {
                var errorMessages = '';
                $.each(errors, function(key, messages) {
                    $.each(messages, function(index, message) {
                        alert(message); // Display each error message as an alert
                    });
                });
                $('#myTable').DataTable().clear();
                $('#myTable').DataTable().destroy();
                $("#training_data").hide();
                return false;
            }

            $('select[name="track_id"]').on('change', function() {
                var track_id = $(this).val();
                $('#myTable').DataTable().clear();
                $('#myTable').DataTable().destroy();
                $("#training_data").hide();

                if (track_id) {
                    $.ajax({
                        url: APP_URL + '/user/getCategoryTrainingStatusOne',
                        type: "GET",
                        data: {
                            'track_id': track_id
                        },
                        success: function(data) {
                            $('select[name="category_id"]').empty();
                            var $domainSelect = $('#category_id');
                            $domainSelect.empty();
                            $.each(data, function(k, v) {
                                $domainSelect.append('select[name="category_id"]')
                                    .append('<option value="' + v.id + '" data="' + v
                                        .name + '">' + v.name + '</option>');
                            });
                            $domainSelect.selectpicker('refresh');
                        },
                        error: function(xhr) {
                            // Handle error response
                            if (xhr.status === 500) {
                                if (xhr.responseText) {
                                    var response = JSON.parse(xhr.responseText);
                                    if (response.error) {
                                        errorMessage = response.error;
                                        alert(errorMessage);
                                    }
                                }
                            }
                        }
                    });
                } else {
                    $('select[name="category_id"]').empty();
                }
            });

            $('select[name="category_id"]').on('change', function() {
                var category_id = $('#category_id').val();
                var track_id = $('#track_id').val();
                var from_date = $('#from_date').val();
                var to_date = $('#to_date').val();

                $('#myTable').DataTable().clear();
                $('#myTable').DataTable().destroy();
                // $("#training_heading").hide();
                $("#training_data").hide();

                if (track_id != "" && category_id != "" && from_date != "" && to_date != "") {
                    $.ajax({
                        url: APP_URL + '/user/trainingTitle',
                        type: "GET",
                        data: {
                            'category_id': category_id,
                            'from_date': from_date,
                            'to_date': to_date,
                            'track_id': track_id
                        },
                        success: function(data) {
                            $('select[name="training_title"]').empty();
                            var $domainSelect = $('#training_title');
                            $domainSelect.empty();
                            $.each(data, function(k, v) {
                                $domainSelect.append('select[name="training_title"]')
                                    .append('<option value="' + v.id + '" data="' + v
                                        .title + '">' + v.title + ' (' + v.start_date + ' to '+ v.end_date +') '+'</option>');
                            });
                            $domainSelect.selectpicker('refresh');
                        },
                        error: function(xhr) {
                            // Handle error response
                            if (xhr.status === 500) {
                                if (xhr.responseText) {
                                    var response = JSON.parse(xhr.responseText);
                                    if (response.error) {
                                        errorMessage = response.error;
                                        alert(errorMessage);
                                    }
                                }
                            }
                        }
                    });
                } else {
                    $('select[name="training_title"]').empty();
                }
            });

            $('select[name="state_id"]').on('change', function() {

                // $("#from_date").val('');
                // $("#to_date").val('');

                // Clear the selected options in the track select
                $('#track_id').selectpicker('deselectAll');
                // Optionally, you can refresh the selectpicker to update the UI
                $('#track_id').selectpicker('refresh');

                $('select[name="category_id"]').empty();
                $("#category_id").selectpicker("refresh");

                $('select[name="training_title"]').empty();
                $("#training_title").selectpicker("refresh");

                $('#myTable').DataTable().clear();
                $('#myTable').DataTable().destroy();
                $("#training_data").hide();
            });

            $('input[type=date]').change(function() {

                // Clear the selected options in the track select
                $('#track_id').selectpicker('deselectAll');
                // Optionally, you can refresh the selectpicker to update the UI
                $('#track_id').selectpicker('refresh');

                $('select[name="category_id"]').empty();
                $("#category_id").selectpicker("refresh");

                $('select[name="training_title"]').empty();
                $("#training_title").selectpicker("refresh");

                $('#myTable').DataTable().clear();
                $('#myTable').DataTable().destroy();
                $("#training_data").hide();
            });

            $('select[name="track_id"]').on('change', function() {
                // alert("aaaa");
                $('select[name="category_id"]').empty();
                $("#category_id").selectpicker("refresh");

                $('select[name="training_title"]').empty();
                $("#training_title").selectpicker("refresh");

                $('#myTable').DataTable().clear();
                $('#myTable').DataTable().destroy();
                $("#training_data").hide();
            });
            
            $('select[name="category_id"]').on('change', function() {
                $('select[name="training_title"]').empty();
                $("#training_title").selectpicker("refresh");

                $('#myTable').DataTable().clear();
                $('#myTable').DataTable().destroy();
                $("#training_data").hide();
            });


            $('select[name="training_title"]').on('change', function() {
                $('#myTable').DataTable().clear();
                $('#myTable').DataTable().destroy();
                $("#training_data").hide();
            });


        });

        //modal script code start

        $(document).on('click', '.view_modal_dialog', function(event) {
            event.preventDefault(); // Prevent the default anchor click behavior
            // alert("Clicked!");


            var userId = $(this).data('id');
            // console.log(userId);
            // alert(userId);
            var title = $(this).data('title');
            var duration = $(this).data('duration');

            var title_training = 'Training: ' + title;
            // alert(title_training);
            var time_duration = 'Duration: ' + duration;

            //Set the modal title
            $('#m_title').text(title_training);
            $('#m_duration').text(time_duration);

            $.ajax({
                url: APP_URL + '/user/get-total-list-show-modal',
                method: 'GET',
                data: {
                    user_id: userId
                },
                success: function(response) {
                    populateModal(response);

                },
                error: function() {
                    $('#detailsModal .modal-body').html(
                        '<p>An error occurred while loading the data.</p>');
                }
            });


            function populateModal(data) {
                const itemsPerPage = 10; // Change this to set the number of items per page
                let currentPage = 1;

                function renderTable(page) {
                    const startIndex = (page - 1) * itemsPerPage;
                    const paginatedData = data.slice(startIndex, startIndex + itemsPerPage);

                    let html = '<table class="table table-bordered table-striped">';
                    html +=
                        '<thead><tr><th>Sr.No.</th><th>Emp Code</th><th>Full Name</th><th>Email</th><th>Designation</th><th>Superannuation Date</th></tr></thead>';
                    html += '<tbody>';

                    $.each(paginatedData, function(index, user) {
                        html += '<tr>';
                        html += '<td class="text-center">' + (startIndex + index + 1) + '</td>'; // Sr.No.
                        html += '<td class="text-center">' + user.emp_code + '</td>';
                        html += '<td>' + user.full_name + '</td>';
                        html += '<td>' + user.email + '</td>';
                        html += '<td>' + user.designation + '</td>';
                        html += '<td class="text-center">' + user.superannuation_date + '</td>';
                        html += '</tr>';
                    });

                    html += '</tbody></table>';
                    $('#tableContainer').html(html); // Populate table container
                    renderPaginationControls(page);
                }

                function renderPaginationControls(page) {
                    const totalPages = Math.ceil(data.length / itemsPerPage);
                    let paginationHtml = '';

                    if (page > 1) {
                        paginationHtml += '<button class="btn btn-danger" onclick="changePage(' + (page - 1) +
                            ')">Previous</button>';
                    }

                    paginationHtml += '<span class="mx-2">Page ' + page + ' of ' + totalPages + '</span>';

                    if (page < totalPages) {
                        paginationHtml += '<button class="btn btn-danger" onclick="changePage(' + (page + 1) +
                            ')">Next</button>';
                    }

                    $('#paginationControls').html(paginationHtml);
                }

                window.changePage = function(page) {
                    currentPage = page;
                    renderTable(currentPage);
                }

                renderTable(currentPage);
                $('#detailsModal').modal({
                    backdrop: 'static',
                    keyboard: false
                }).modal('show'); // Show the modal
            }

        });
        //modal script code end
    </script>
@endpush

