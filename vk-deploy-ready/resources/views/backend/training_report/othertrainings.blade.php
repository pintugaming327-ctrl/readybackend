@extends('backend.layouts.app')
@section('title', 'NeGD Trainings Nomination' . ' | ' . app_name())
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
            margin-top: -2px;
            top: 50%;
            width: 0;
            cursor: pointer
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
            margin-top: -2px;
            top: 50%;
            width: 0;
            cursor: pointer
        }

        .dt-no_of_attaindies {
            width: 2% !important;
        }

        .dropdown-menu {
            width: -webkit-fill-available;
        }
    </style>

    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">NeGD Trainings Nomination</h3>
        </div>
        <div class="filterPanel f-box">
            <div class="row">
                <div class="col-md-8">
                    <p>Training Name <span class="recontrol-label require"></span></p>

                    <select class="form-control selectpicker" name="training" id="training" title="Select Training"
                        data-live-search="true" data-actions-box="true" required>
                        @foreach ($totaltrainings as $tr)
                            <option value="{{ $tr->id }}"> {{ $tr->title }}, {{ $tr->address }}
                                ({{ date('d-m-Y', strtotime($tr->start_date)) }} to
                                {{ date('d-m-Y', strtotime($tr->end_date)) }}) </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <p style="padding-top:15px;"></p>
                    <input type="button" name="trainingfilter" id="trainingfilter" value="Search" class="btn btn-success">
                </div>
            </div>

        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-12">

                    <div class="table-responsive">

                        <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                            <thead>
                                <tr id="training_heading">
                                    <th>@lang('labels.general.sr_no')</th>
                                     <th>Employee Code</th>
                                <th>Name</th>                                
                                <th>Email</th>
                                    <th>Designation</th> 
                                    <th>Last date of Promotion</th> 
                                <th>Superannuation Date</th> 
                                <th>State</th>
                                    <th>Project Title</th>
                                    <th>Responsibility</th>
                                    <th>Briefly Describe</th>
                                    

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

$(document).ready(function() {

    // When #trainingfilter button is clicked
    $(document).on("click", '#trainingfilter', function() {
        var trainingId = $('#training').val();

        if (trainingId == '') {
            alert("Please Select State to Search Data!");
            return false;
        }

        // Define columns for DataTable
        var columnsData = [
            { data: "DT_RowIndex", name: 'DT_RowIndex' },
            { data: "emp_code", name: 'emp_code' },
            { data: "full_name", name: 'full_name' },
            { data: "email", name: 'email' },
            { data: "designation", name: 'designation' },
            { data: "designation_from", name: 'designation_from' },
            { data: "superannuation_date", name: 'superannuation_date' },
            { data: "state", name: 'state' },
            { data: "project_title", name: 'project_title' },
            { data: "responsibilitytype", name: 'responsibilitytype' },
            { data: "briefly_describe", name: 'briefly_describe' },
           
        ];

        // Columns to export in buttons
        var columnsButton = [...Array(columnsData.length).keys()];  // [0, 1, 2, ..., 14]

        // If DataTable already initialized, destroy it before re-initializing
        if ($.fn.DataTable.isDataTable('#myTable')) {
            $('#myTable').DataTable().clear().destroy();
        }

        // Initialize DataTable
        var table = $('#myTable').DataTable({
            dom: 'l<"clear">Bfrtip',
            scrollY: "460px",
            scrollX: true,
            scrollCollapse: true,
            fixedHeader: true,
            paging: true,
            serverSide: false,
            iDisplayLength: 50,
            lengthMenu: [
                [50, 100, 500, -1],
                [50, 100, 500, "All"]
            ],
            searching: true,
            ajax: {
                url: APP_URL + '/user/other-training-date-listajax',
                type: "POST",
                data: {
                    'trainingId': trainingId,
                    '_token': "{{ csrf_token() }}"
                },
            },
            columns: columnsData,
            buttons: [
                {
                    extend: 'excel',
                    exportOptions: { columns: columnsButton }
                },
                {
                    extend: 'csv',
                    exportOptions: { columns: columnsButton }
                },
                {
                    extend: 'pdf',
                    orientation: 'landscape',
                    exportOptions: { columns: columnsButton }
                },
                {
                    extend: 'print',
                    exportOptions: { columns: columnsButton }
                },
                'colvis'
            ],
        });

    }); // end click #trainingfilter

});

    </script>
@endpush
