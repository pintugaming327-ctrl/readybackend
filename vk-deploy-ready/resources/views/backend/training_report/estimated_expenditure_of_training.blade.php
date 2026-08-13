@extends('backend.layouts.app')
@section('title', __('labels.backend.attended.title').' | '.app_name())
@section('content')
<style>
    .inner.show {
        max-height: 250px !important;
    }

    .margin-cal {
        margin-left: -20px;
    }
</style>
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">@lang('labels.backend.estimate_expenditure_training.title')</h3>
    </div>
    <div class="filterPanel f-box">
        <div class="row">
            <div class="col-md-2 form-group d-flex align-items-center">
                <label for="from_date">From:</label>
                <input type="text" id="from_date" class="form-control" name="from_date" placeholder="01-01-2021" required>
                <i class="fa fa-calendar date_icon_from_date input-prefix margin-cal" tabindex=0></i>
            </div>
            <div class="col-md-2 form-group d-flex align-items-center">
                <label for="to_date">To:</label>
                <input type="text" id="to_date" class="form-control" name="to_date" placeholder="<?php echo date('d-m-Y'); ?>" required>
                <i class="fa fa-calendar icon2 date_icon_to_date input-prefix margin-cal" tabindex=0></i>
            </div>

            <div class="col-md-2 form-group d-flex align-items-center ">
                <label for="track_id" class=" require">Track</label>
                <select class="form-control selectpicker" name="track_id" data-toggle="dropdown" multiple="multiple" title="Select Track" id="track_id" data-live-search="true" data-actions-box="true">
                    {{-- @foreach($track as $y)
                    <option value="{{$y->id}}">{{$y->name}}</option>
                    @endforeach --}}
                </select>
            </div>
            <div class="col-md-4 form-group d-flex align-items-center">
                <label class="recontrol-label require">Category</label>
                <select class="form-control selectpicker" name="category_id" data-toggle="dropdown" multiple="multiple" title="Select Track" id="category_id" data-live-search="true" data-actions-box="true">
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-2 pl-5">
                <input type="radio" name="type" value="1" checked="checked"> Trainings
                <input type="radio" name="type" value="2"> Venues
            </div>

            <div class="col-md-6 training">
                <!-- <p>Training<span class="recontrol-label require"></span></p> -->
                <select class="form-control selectpicker" name="training" id="training" data-toggle="dropdown" multiple="multiple" title="Select Training" data-live-search="true" data-actions-box="true">
                </select>
            </div>
            <div class="col-md-2">

                <input type="button" name="b1" id="b1" value="Search" class="btn btn-success">
            </div>

        </div>

        <!-- <div class="row" id="training_heading">
            <div class="col-md-12">
                <br>
                <h6> Training Title : <span id="trainingT"> </span></h6>
                <h6> Training Duration : <span id="duration"> </span></h6>
                <h6> Mode Of Training : <span id="crt_mode"> </span></h6>
            </div>
        </div> -->

    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                        <thead>
                            <tr id="training_data">
                                <th>@lang('labels.general.sr_no')</th>
                                <th>Training</th>
                                <th>Duratrion</th>
                                <th>Venue</th>
                                <th>Estimated Amount</th>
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
    $('select[name="training_year"]').on('change', function() {
        var trainingYear = $(this).val();
        if (trainingYear == '' || trainingYear == 'undefine') {
            $('select[name="training"]').empty();
            return false;
        }



    });
</script>
<script>
    $(document).ready(function() {

        $('#track_id').on('changed.bs.select', function() {
            // Clear the track_id select picker
            $('#category_id').val('').selectpicker('refresh');

            // Also clear the training select picker if desired
            $('#training').val('').selectpicker('refresh');
        });
        $('select[name="training_year"]').on('change', function() {
            $('select[name="training"]').empty();
            $("#training").selectpicker("refresh");
            // Reset the training dropdown if no tracks are selected
            $('#training_year').on('changed.bs.select', function() {
                if ($(this).val().length === 0) {
                    $('#track_id').val('').selectpicker('refresh');
                }
            });
            // Reset the training dropdown if no tracks are selected
            $('#track_id').on('changed.bs.select', function() {
                if ($(this).val().length === 0) {
                    $('#training').val('').selectpicker('refresh');
                    $('#category_id').val('').selectpicker('refresh');
                }
            });
            $('#myTable').DataTable().clear();
            $('#myTable').DataTable().destroy();
            $("#training_heading").hide();
            $("#training_data").hide();
        });
        $("#training_year").selectpicker("refresh");
        $("#training").selectpicker("refresh");
        // $('select[name="track_id"]').empty();
        // $("#track_id").selectpicker("refresh");
        $("#training_data").hide();
        $("#training_heading").hide();
        var trainingTitle = '';
        var trainingId = '';
        // on click search data of training
        $(document).on("click", '#b1', function() {
            var trainingId = $('#training').val();
            var trainingYear = $('#training_year').val();
            var track_id = $('#track_id').val();
            var category_id = $('#category_id').val();
            let length = trainingId.length;
            var type=$("input[name='type']:checked").val();
            if (trainingYear == '' && trainingId == '' && track_id == '') {
                alert("Please Select Year, Track, Training Name to Search Data!");
                return false;
            }
            if (track_id == '') {
                alert("Please Select Track to Search Data!");
                return false;
            }
            // if(category_id == '' ){
            //     alert("Please Select Category to Search Data!");
            //     return false;
            // }
            if (trainingYear == '') {
                alert("Please Select Year to Search Data!");
                return false;
            }
            if (trainingId == '') {
                alert("Please Select Training Name to Search Data!");
                return false;
            }
            //In case of blank training OR Remove training from dropdown
            if (trainingId == '' || trainingYear == '' || trainingId == 'undefine') {
                $('#myTable').DataTable().clear();
                $('#myTable').DataTable().destroy();
                $("#training_data").hide();
                $("#training_heading").hide();
                return false;
            }

            // In case of signle training selection show name and duration  
            $("#training_data").show();
            if (trainingId) {
                $.ajax({
                    url: 'year-wise-training-name-ajax/' + trainingId,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        $.each(data, function(stdkey1, stdValue1) {
                            $.each(stdValue1, function(key, val1) {
                                $("#trainingT").text(val1.crt_title);
                                $("#duration").text(val1.duration);
                                $("#crt_mode").text(val1.crt_mode);
                            });
                        });
                    }
                });
            }
            var Heading = '';
            var all = '';
            var mainText = '';
            var columnsData = '';
            var columnsButton = '';

            // trainingTitle = $("#training option:selected").attr("data");
            trainingTitle = "Estimated Expenditure for Training(s)";
            mainText = 'Estimated Expenditure for Training(s)';
            all = $("#training option:selected").val();

            if (all == 0 && length == 1) { // All Training search
                var Heading = mainText;
                $("#training_heading").hide();
                columnsData = [{
                        data: "DT_RowIndex",
                        name: 'DT_RowIndex'
                    },
                    {
                        data: "title",
                        name: 'title'
                    },
                    {
                        data: "duration",
                        name: 'duration'
                    },
                    {
                        data: "vanue",
                        name: 'vanue'
                    },
                    {
                        data: "total",
                        name: 'total'
                    }, ,
                ];
                columnsButton = [0, 1, 2, 3, 4];

            } else if (all != 0 && length == 1) { // single Training search
                var Heading = mainText + trainingTitle;
                $("#training_heading").show();
                columnsData = [{
                        data: "DT_RowIndex",
                        name: 'DT_RowIndex'
                    },
                    {
                        data: "title",
                        name: 'title'
                    },
                    {
                        data: "duration",
                        name: 'duration'
                    },
                    {
                        data: "venue",
                        name: 'venue'
                    },
                    {
                        data: "total",
                        name: 'total'
                    },
                ];
                columnsButton = [0, 1, 2, 3, 4, ];

            } else { // multiple training selection
                var Heading = mainText;
                $("#training_heading").hide();
                columnsData = [{
                        data: "DT_RowIndex",
                        name: 'DT_RowIndex'
                    },
                    {
                        data: "title",
                        name: 'title'
                    },
                    {
                        data: "duration",
                        name: 'duration'
                    },
                    {
                        data: "venue",
                        name: 'venue'
                    },
                    {
                        data: "total",
                        name: 'total'
                    },

                ];
                columnsButton = [0, 1, 2, 3, 4, ];
            }
            var url = "{{ route('admin.get.all.estimated.ajax', ['training' => ':training', 'type' => ':type']) }}";
            url = url.replace(':training', trainingId).replace(':type', type);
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
                iDisplayLength: 10,
                searching: true,
                filter: true,

                ajax: {
                    url: url,
                    type: 'GET',
                },

                columns: columnsData,
                buttons: [{
                        extend: 'excel',
                        title: trainingTitle,
                        exportOptions: {
                            columns: columnsButton
                        }
                    },
                    {
                        extend: 'csv',
                        title: trainingTitle,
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

                    },
                    {
                        extend: 'print',
                        exportOptions: {
                            columns: columnsButton
                        }
                    },
                    'colvis'
                ],
            });
        });


        // on change search data of training
        $(document).on("change", '#training', function() {
            var trainingId = $('#training').val();
            var trainingYear = $('#training_year').val();
            var track_id = $('#track_id').val();
            var category_id = $('#category_id').val();
            let length = trainingId.length;
            var type=$("input[name='type']:checked").val();
            if (trainingYear == '' && trainingId == '' && track_id == '') {
                alert("Please Select Year, Track and Training Name to Search Data!");
                return false;
            }
            if (track_id == '') {
                alert("Please Select Track to Search Data!");
                return false;
            }
            // if(category_id == '' ){
            //     alert("Please Select Category to Search Data!");
            //     return false;
            // }
            if (trainingYear == '') {
                alert("Please Select Year to Search Data!");
                return false;
            }

            //In case of blank training OR Remove training from dropdown
            if (trainingId == '' || trainingYear == '' || trainingId == 'undefine') {
                $('#myTable').DataTable().clear();
                $('#myTable').DataTable().destroy();
                $("#training_data").hide();
                $("#training_heading").hide();
                return false;
            }
            
            // In case of signle training selection show name and duration  
            // $("#training_data").show();
            if (trainingId) {
                $("#training_data").show();
                $.ajax({
                    url: 'year-wise-training-name-ajax/' + trainingId,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        $.each(data, function(stdkey1, stdValue1) {
                            $.each(stdValue1, function(key, val1) {
                                $("#trainingT").text(val1.crt_title);
                                $("#duration").text(val1.duration);
                                $("#crt_mode").text(val1.crt_mode);
                            });

                        });

                    }

                });
            }

            var Heading = '';
            var all = '';
            var mainText = '';
            var columnsData = '';
            var columnsButton = '';

            // trainingTitle = $("#training option:selected").attr("data");
            trainingTitle = "Estimated Expenditure for Training(s)";
            mainText = 'Estimated Expenditure for Training(s)';
            all = $("#training option:selected").val();

            if (all == 0 && length == 1) { // All Training search
                var Heading = mainText;
                $("#training_heading").hide();
                columnsData = [{
                        data: "DT_RowIndex",
                        name: 'DT_RowIndex'
                    },
                    {
                        data: "title",
                        name: 'title'
                    },
                    {
                        data: "duration",
                        name: 'duration'
                    },
                    {
                        data: "venue",
                        name: 'venue'
                    },
                    {
                        data: "total",
                        name: 'total'
                    },
                ];
                columnsButton = [0, 1, 2, 3, 4];

            } else if (all != 0 && length == 1) { // single Training search
                var Heading = mainText + trainingTitle;
                $("#training_heading").show();
                columnsData = [{
                        data: "DT_RowIndex",
                        name: 'DT_RowIndex'
                    },
                    {
                        data: "title",
                        name: 'title'
                    },
                    {
                        data: "duration",
                        name: 'duration'
                    },
                    {
                        data: "venue",
                        name: 'venue'
                    },
                    {
                        data: "total",
                        name: 'total'
                    },
                ];
                columnsButton = [0, 1, 2, 3, 4];

            } else { // multiple training selection
                var Heading = mainText;
                $("#training_heading").hide();
                columnsData = [{
                        data: "DT_RowIndex",
                        name: 'DT_RowIndex'
                    },
                    {
                        data: "title",
                        name: 'title'
                    },
                    {
                        data: "duration",
                        name: 'duration'
                    },
                    {
                        data: "venue",
                        name: 'venue'
                    },
                    {
                        data: "total",
                        name: 'total'
                    },
                ];
                columnsButton = [0, 1, 2, 3, 4];
            }
            var url = "{{ route('admin.get.all.estimated.ajax', ['training' => ':training', 'type' => ':type']) }}";
            url = url.replace(':training', trainingId).replace(':type', type);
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
                iDisplayLength: 10,
                searching: true,
                filter: true,

                ajax: {
                    url: url,
                    type: 'GET',
                },

                columns: columnsData,
                buttons: [{
                        extend: 'excel',
                        title: trainingTitle,
                        exportOptions: {
                            columns: columnsButton
                        }
                    },
                    {
                        extend: 'csv',
                        title: trainingTitle,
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

                    },
                    {
                        extend: 'print',
                        exportOptions: {
                            columns: columnsButton
                        }
                    },
                    'colvis'
                ],

            });

        });
        // End on change search data of training

    });
</script>

<script>
    $(document).ready(function() {
        $("button").click(function() {
            $("p").slideToggle();
        });
    });
</script>

<!-- Dated 1 December 2023 Show category on change of Track--->
<script type="text/javascript">
    ////  get catgoery from track
    $('select[name="track_id"]').on('change', function() {
        var track_id = $(this).val();
        $("#training_heading").hide();
        $("#training_data").hide();
        if (track_id == '' || track_id == 'undefine') {
            $('select[name="training"]').empty();
            return false;
        }
        $('select[name="training"]').empty();
        var url = "{{ route('admin.get.category.by.track', ['track' => ':track',]) }}"
            .replace(':track', track_id)

        if (track_id) {
            $.ajax({
                url: url,
                type: "GET",
                dataType: "json",
                success: function(data) {

                    $('select[name="category_id"]').empty();
                    var $category = $('#category_id');
                    $('#myTable').DataTable().clear();
                    $('#myTable').DataTable().destroy();
                    // $("<option value='0' data='List of Training/Event Attendance'>All Training</option>").appendTo('select[name="training"]');
                    $.each(data, function(stdkey1, stdValue1) {
                        // $.each(stdValue1, function(key, val1) {
                        $category.append('<option value="' + stdValue1.id + '">' + stdValue1.name + '</option>');
                        // });

                    });
                    $category.selectpicker('refresh');
                }
            });
        } else {
            //  $('select[name="training"]').empty();
            $category.selectpicker('refresh');
        }
    });
    $('select[name="category_id"]').on('change', function() {
        $('#training').val('').selectpicker('refresh');
        getTraining();
    });


    function getTraining(){
        var category = $('#category_id').val();
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var trainingYear = $('#training_year').val();
        var type = $('input[name="type"]:checked').val();
        $("#training_heading").hide();
        $("#training_data").hide();
        if (category == '' || category == 'undefine') {
            $('select[name="training"]').empty();
            return false;
        }

        $('select[name="training"]').empty();
        var url = "{{ route('admin.get.training.by.category', ['category' => ':category', 'from_date' => ':from_date','to_date'=>':to_date','type'=>':type']) }}"
            .replace(':category', category)
            .replace(':from_date', from_date)
            .replace(':to_date', to_date)
            .replace(':type', type);

        if (category && type) {
            $.ajax({
                url: url,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    $('select[name="training"]').empty();
                    var $training = $('#training');
                    $('#myTable').DataTable().clear();
                    $('#myTable').DataTable().destroy();
                    // $("<option value='0' data='List of Training/Event Attendance'>All Training</option>").appendTo('select[name="training"]');
                    $.each(data.training, function(stdkey1, stdValue1) {
                        // $.each(stdValue1, function(key, val1) {
                        $training.append('<option value="' + stdValue1.id + '" data="' + stdValue1.title + '">' + stdValue1.title + '</option>');
                        // });

                    });
                    $training.selectpicker('refresh');
                }
            });
        } else {
            //  $('select[name="training"]').empty();
            $training.selectpicker('refresh');
        }
    }
    $(function() {
        // debugger;
        var currentYear = (new Date).getFullYear();
        var currentMonth = (new Date).getMonth();
        var currentDay = (new Date).getDate();

        $("#from_date").datepicker({
            changeMonth: true,
            changeYear: true,
            minDate: new Date('{{$StartingYear}}', 1 - 1, 1),
            // dateFormat: 'd-m-y',
            dateFormat: 'dd-mm-yy',
            maxDate: new Date(currentYear, currentMonth, currentDay),
            onClose: function(selectedDate) {
                $("#to_date").datepicker("option", "minDate", selectedDate);
            }
        });
        $("#to_date").datepicker({
            changeMonth: true,
            changeYear: true,
            minDate: new Date('{{$StartingYear}}', 1 - 1, 1),
            //minDate: new Date((currentYear - 2), 12, 2),
            // dateFormat: 'd-m-y',
            dateFormat: 'dd-mm-yy',
            maxDate: new Date(currentYear, currentMonth, currentDay),
            onClose: function(selectedDate) {
                $("#from_date").datepicker("option", "maxDate", selectedDate);
            }
        });


        $('.date_icon_from_date').on('click', function() {
            $('#from_date').focus();
        });

        $('.date_icon_to_date').on('click', function() {
            $('#to_date').focus();
        });



        $(document).ready(function() {
            $('#from_date, #to_date').on('change', function() {

                var fromDate = $('#from_date').val();
                var toDate = $('#to_date').val();
                var url = "{{route('admin.get.track.by.date',['from_date'=>':from_date','to_date'=>':to_date'])}}"
                    .replace(':form_date', fromDate)
                    .replace(':to_date', toDate)
                // Check if both dates are filled
                if (fromDate && toDate) {
                    $.ajax({
                        url: url,
                        method: 'GET',
                        data: {
                            from_date: fromDate,
                            to_date: toDate
                        },
                        success: function(response) {
                            // Assuming response contains an array of tracks
                            $('#track_id').empty();
                            $('#category_id').empty();
                            $('#training').empty();
                            $('#myTable').DataTable().clear();
                            $('#myTable').DataTable().destroy();
                            response.forEach(function(track) {
                                $('#track_id').append(new Option(track.name, track.id));
                            });
                            $('#track_id').selectpicker('refresh'); // Refresh the selectpicker
                        },
                        error: function(xhr) {
                            console.error('Error fetching tracks:', xhr);
                        }
                    });
                }
            });
        });


        $(document).ready(function() {

            $('input[type=radio][name=type]').change(function() {
                getTraining();

            });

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
    });
</script>
@endpush