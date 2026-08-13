@extends('backend.layouts.app')
@section('title', __('labels.backend.feedback_report.title').' | '.app_name())
@push('after-styles')
<style>
    .trend-badge-2 {
        top: -10px;
        left: -52px;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        position: absolute;
        padding: 40px 40px 12px;
        -webkit-transform: rotate(-45deg);
        transform: rotate(-45deg);
        background-color: #ff5a00;
    }
    .progress {
        background-color: #bdbdbd;
        height: 2em;
        font-weight: bold;
        font-size: 0.8rem;
        text-align: center;
        border-radius: 1px;
    }
    .best-course-pic {
        background-color: #333333;
        background-position: center;
        background-size: cover;
        height: 150px;
        width: 100%;
        background-repeat: no-repeat;
    }
    .best-course-text .course-meta .alert {
        padding: 2px;
        font-size: 13px;
    }
    .input-group-addon.icon {
        width: 20%;
        background-color: #E1E1E1 !important;
        color: #000 !important;
    }
    .ui-datepicker-inline.ui-datepicker.ui-widget.ui-widget-content.ui-helper-clearfix.ui-corner-all {
        flex: 1;
    }
    .popover-header {
        color: black;
        display: flex;
    }
    .popover {
        width: 100%;
        z-index: 100;
    }
    .app-footer {
        z-index: 200;
    }
    .fas.fa-calendar {
        scale: 2;
        position: absolute;
        right: 5%;
        top: 15%;
        padding: 2%;
    }
    .fas.fa-calendar:hover {
        cursor: pointer;
        text-shadow: 0 0 10px #535353;
    }
    .close_popover {
        padding-left: 10%;
        scale: 1.3;
        color: #717171;
    }
    .close_popover:hover {
        cursor: pointer;
        color: #464646;
    }
    .ui-state-highlight,
    .ui-widget-content .ui-state-highlight,
    .ui-widget-header .ui-state-highlight {
        border: 1px solid #dad55e;
        background: #fffa90;
        color: #777620;
    }
    .unselectable {
        -webkit-touch-callout: none;
        -webkit-user-select: none;
        -khtml-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
    }
    .invisible {
        color: #fff0;
        background-color: #fff0
    }
    .text-wrapper {
        font-size: 14px;
        color: white;
        font-weight: 600;
    }
    .text-wrapper-big {
        font-size: 43px !important;
        color: white;
    }
    .infoCards {
        cursor: pointer;
        -webkit-transition: all .25s ease;
        -o-transition: all .25s ease;
        -moz-transition: all .25s ease;
        transition: all .25s ease;
        box-shadow: none;
    }
    .infoCards:hover {
        -webkit-transform: translateY(-4px) scale(1.02);
        -moz-transform: translateY(-4px) scale(1.02);
        -ms-transform: translateY(-4px) scale(1.02);
        -o-transform: translateY(-4px) scale(1.02);
        transform: translateY(-4px) scale(1.02);
        -webkit-box-shadow: 0 0px 4px rgba(0, 0, 0, 0.7);
        box-shadow: 0 0px 4px rgba(0, 0, 0, 0.7);
        z-index: 9;
    }
    .focus {
        -webkit-box-shadow: 0 0 0 0.4rem currentColor;
        box-shadow: 0 0 0 0.4rem currentColor;
        -webkit-transform: translateY(-4px) scale(1.02);
        -moz-transform: translateY(-4px) scale(1.02);
        -ms-transform: translateY(-4px) scale(1.02);
        -o-transform: translateY(-4px) scale(1.02);
        transform: translateY(-4px) scale(1.02);
    }
    .focus:hover {
        -webkit-box-shadow: 0 0 0 0.4rem currentColor;
        box-shadow: 0 0 0 0.4rem currentColor;
    }
    .tooltip-container {
        color: white;
        padding: 0.25rem;
        font-weight: 600;
        text-transform: uppercase;
        background-color: #5c5b5b;
        font-size: 12px;
    }
    .container-fluid.course-container {
        padding: 0px !important;
    }
    #yearButton {
        font-size: 1rem;
        color: #4d5358;
    }
    .showall {
        margin-right: 2.75rem;
    }
    body {
        overflow-y: hidden;
        /* Hide vertical scrollbar */
    }
    .mainCard {
        padding: 0px !important;
        /* remove unnecessary padding */
    }
    #active-tab.active {
        color: #fff;
        background: #1e979d;
        border-color: #c8ced3;
        border-bottom-color: #fff;
    }
    #active-tab:focus {
        background: #1e979d;
        border-color: #c8ced3;
        border-bottom-color: #fff;
    }
    #expired-tab.active {
        color: #fff;
        background: #e14d4d;
        border-color: #c8ced3;
        border-bottom-color: #fff;
    }
    #expired-tab:focus {
        background: #e14d4d;
        border-color: #c8ced3;
        border-bottom-color: #fff;
    }
    #self-tab.active {
        color: #fff;
        background: #1e979d;
        border-color: #c8ced3;
        border-bottom-color: #fff;
    }
    #self-tab:focus {
        background: #1e979d;
        border-color: #c8ced3;
        border-bottom-color: #fff;
    }
    #request-tab.active {
        color: #fff;
        background: #e14d4d;
        border-color: #c8ced3;
        border-bottom-color: #fff;
    }
    #request-tab:focus {
        background: #e14d4d;
        border-color: #c8ced3;
        border-bottom-color: #fff;
    }
    .modal-body .nav-tabs .nav-link {
        color: #888;
        border: 1px solid #c8ced3;
        font-size: 15px;
        font-weight: bold;
    }
    .nav-tabs .nav-link {
        color: #888;
        border: 1px solid #c8ced3;
    }
    .tab-content .tab-pane {
        padding: 0px;
    }
    .owl-item {
        padding-right: 15px;
        padding-left: 15px;
    }
    .owl-carousel .owl-controls .owl-buttons .owl-prev {
        left: 0px;
    }
    .owl-carousel .owl-controls .owl-buttons div {
        height: 25px;
        width: 25px;
        font-size: 25px;
        text-align: center;
        text-indent: 0px;
    }
    .owl-carousel .owl-controls .owl-buttons div {
        height: fit-content;
        width: fit-content;
        color: #868686;
        font-size: 63px;
        text-align: center;
        vertical-align: middle;
        text-indent: 0px;
        background-color: #e6e6e6;
        position: absolute;
        top: 33%;
        padding: 7px;
    }
    .owl-item .card {
        box-shadow: none;
        border: 1px solid #c8ced3;
    }
    .container-fluid.row {
        padding-top: 15px !important;
        padding-bottom: 0px !important;
        padding-left: 3rem !important;
        padding-right: 1rem !important;
    }
    .container-fluid.row .course-card-wrapper .card {
        box-shadow: none;
        border: 1px solid #c8ced3;
    }
    .container-fluid.row .course-card-wrapper {
        padding: 0px 1rem 0px 1rem !important;
    }
    .course-card-wrapper .card {
        margin-bottom: 0px !important;
    }
    .course-card-wrapper {
        margin-bottom: 1rem !important;
    }
    .owl-prev {
        background: none;
        margin-right: 0px;
    }
    .container-fluid.owl-carousel.owl-theme {
        padding-top: 10px !important;
        padding-bottom: 10px !important;
    }
    #expcourse-container .card {
        box-shadow: none;
        border: 1px solid #c8ced3;
    }
    .dropright .dropdown-toggle::after {
        vertical-align: 0;
        font-size: inherit;
        margin-left: 0.75rem;
    }
    /* .modal-backdrop.fade.show:nth-of-type(2n) {
        z-index: 1051 !important;
    }
    .modal.fade.show:nth-of-type(2n) {  
    z-index: 1052 !important;
    } */
    .selectFilter.selected {
        color: #fff !important;
        background-color: #f86c6b !important;
        border-color: #f86c6b !important;
    }
    .selectFilter {
        border-radius: 20px;
    }
    @media only screen and (max-width: 768px) {
        #lessonModalContent {
            max-width: 100% !important;
        }
    }
    #lessonModalContent {
        max-width: 55%;
    }
    .owl-buttons>div:hover {
        -webkit-transform: scale(1.05);
        -moz-transform: scale(1.05);
        -ms-transform: scale(1.05);
        -o-transform: scale(1.05);
        transform: scale(1.05);
        -webkit-transition: all .25s ease;
        -o-transition: all .25s ease;
        -moz-transition: all .25s ease;
        transition: all .25s ease;
    }
    .owl-buttons>div {
        -webkit-box-shadow: 0 0px 4px rgba(0, 0, 0, 0.7);
        box-shadow: 0 0px 4px rgba(0, 0, 0, 0.7);
    }
    .loader,
    .loader:before,
    .loader:after {
        border-radius: 50%;
    }
    .loader {
        color: #ea6b6b;
        font-size: 11px;
        text-indent: -99999em;
        margin: 0px;
        position: relative;
        width: 10em;
        height: 10em;
        box-shadow: inset 0 0 0 1em;
        -webkit-transform: translateZ(0);
        -ms-transform: translateZ(0);
        transform: translateZ(0);
    }
    .loader:before,
    .loader:after {
        position: absolute;
        content: '';
    }
    .loader:before {
        width: 5.2em;
        height: 10.2em;
        background: #fff;
        border-radius: 10.2em 0 0 10.2em;
        top: -0.1em;
        left: -0.1em;
        -webkit-transform-origin: 5.1em 5.1em;
        transform-origin: 5.1em 5.1em;
        -webkit-animation: load2 2s infinite ease 1.5s;
        animation: load2 2s infinite ease 1.5s;
    }
    .loader:after {
        width: 5.2em;
        height: 10.2em;
        background: #fff;
        border-radius: 0 10.2em 10.2em 0;
        top: -0.1em;
        left: 4.9em;
        -webkit-transform-origin: 0.1em 5.1em;
        transform-origin: 0.1em 5.1em;
        -webkit-animation: load2 2s infinite ease;
        animation: load2 2s infinite ease;
    }
    @-webkit-keyframes load2 {
        0% {
            -webkit-transform: rotate(0deg);
            transform: rotate(0deg);
        }
        100% {
            -webkit-transform: rotate(360deg);
            transform: rotate(360deg);
        }
    }
    @keyframes load2 {
        0% {
            -webkit-transform: rotate(0deg);
            transform: rotate(0deg);
        }
        100% {
            -webkit-transform: rotate(360deg);
            transform: rotate(360deg);
        }
    }
    p {
        color: #555;
    }
    .workex-textarea:focus {
        border: 1px solid #c8ced3 !important;
    }
    small {
        color: red;
    }
    .professional-m {
        width: 130%;
    }
    @media (max-width: 767px) {
        .professional-m {
            width: 100%;
        }
    }
    .tooltip-containerpop {
        position: relative;
        display: inline-block;
        cursor: pointer;
    }
    .tooltip-box {
        visibility: hidden;
        background-color: #333;
        color: #fff;
        text-align: left;
        padding: 8px 10px;
        border-radius: 6px;
        position: absolute;
        z-index: 10;
        bottom: 125%;
        /* position above the icon */
        left: 50%;
        transform: translateX(-50%);
        white-space: pre-line;
        /* allow line breaks */
        width: max-content;
        max-width: 250px;
        font-size: 13px;
        opacity: 0;
        transition: opacity 0.3s;
    }
    .tooltip-containerpop:hover .tooltip-box {
        visibility: visible;
        opacity: 1;
    }
</style>
@endpush
@section('content')
@if(session()->has('success'))
<div class="alert alert-success">
    {{ session()->get('success') }}
</div>
@endif
<h3 class="mb-4">Report of Training Feedback(General)  </h3>
<div class="card mainCard">
    {{-- <div class="card-header"> --}}
    <h3 class="mb-0">
        <ul class="nav nav-tabs nav-justified" id="myTab" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="active-tab" data-toggle="tab" href="#active" role="tab" aria-controls="active" aria-selected="true">Submission of Training Feedback</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="expired-tab" data-toggle="tab" href="#expired" role="tab" aria-controls="expired" aria-selected="false">Summery of Training Feedback</a>
            </li>
        </ul>
    </h3>
    {{-- </div> --}}
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane show active" id="active" role="tabpanel" aria-labelledby="active-tab">
            <div class="filterPanel f-box-2">
                <div class="d-flex flex-column mb-2 mt-4">
                    <div class="row">
                        <div class="col-md-2">
                            <p>Financial Year<span class="recontrol-label require"></span></p>
                            <select class="form-control selectpicker" name="finacial_year" data-toggle="dropdown" id="finacial_year" class="chosen-select select2 placeholder">
                                <!-- <option value="0">All</option> -->
                                @foreach($financialYear as $year)
                                <option value="{{$year->id}}" {{$year->is_current == 1 ? 'selected' :''}}>{{$year->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <p>Track<span class="recontrol-label require"></span></p>
                            <select class="form-control selectpicker" name="track_id" id="track_id" title="Select Track">
                                @if(count($tracks)> 1 )
                                <!-- <option value="0">All</option> -->
                                @endif
                                @foreach($tracks as $track)
                                <option value="{{$track->id}}">{{$track->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <p>Cetegory<span class="recontrol-label require"></span></p>
                            <select class="form-control selectpicker" name="category_id" id="category_id" title="Select Category">
                            </select>
                        </div>
                        <div class="col-md-4">
                            <p>Training<span class="recontrol-label require"></span></p>
                            <select class="form-control selectpicker" name="training_id" id="training_id" title="Select Training">
                            </select>
                        </div>
                        <!-- <div class="col-md-2">
                                <p style="padding-top:15px;"></p>
                                <input type="button" name="b1" id="b1" value="Search" class="btn btn-success">
                            </div> -->
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive mt-3">
                <table id="myTable" class="table table-bordered table-striped @can('course_delete') @if ( request('show_deleted') != 1 ) dt-select @endif @endcan">
                    <thead>
                        <th>Sr No</th>
                        <th>Emp Code</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Submission of Feedback Status</th>
                        <th>View Details</th>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
        <div class="tab-pane" id="expired" role="tabpanel" aria-labelledby="expired-tab">
            <div class="container-fluid">
                <div class="row">
                    <div class="d-flex col-12">
                    </div>
                </div>
            </div>
            <div class="row">
            </div>
        </div>
    </div>
</div>
@endsection
@push('after-scripts')
<script>
     var table;
    $("#track_id").selectpicker("refresh");
    $("#category_id").selectpicker("refresh");
    $("#training_id").selectpicker("refresh");
    $('#track_id').on('change', function() {
        var track_id = $(this).val();
        var year_id = $("#finacial_year").val();
        $('select[name="category_id"]').empty();
        $('select[name="training_id"]').empty();
        if (track_id) {
            var url = `{{route('admin.get.category.by.track',[':track']) }}`;
            url = url.replace(':track', encodeURIComponent(track_id));
            $.ajax({
                url: url,
                type: "GET",
                success: function(data) {
                    $('select[name="category_id"]').empty();
                    $('select[name="training_id"]').empty();
                    var $domainSelect = $('#category_id');
                    $domainSelect.empty();
                    $.each(data, function(k, v) {
                        $domainSelect.append('<option value="' + v.id + '" data="' + v.name + '">' + v.name + '</option>');
                    });
                    $domainSelect.selectpicker('refresh');
                    $('#training_id').selectpicker('refresh');
                }
            });
        }
    });
    $('#category_id').on('change', function() {
        var category_id = $(this).val();
        var finacial_year = $("#finacial_year").val();
        $('select[name="training_id"]').empty();
        if (category_id) {
            var url = `{{route('admin.get.tranining.by.category.year',[':finacialyear',':category']) }}`;
            url = url.replace(':category', encodeURIComponent(category_id)).replace(':finacialyear', encodeURIComponent(finacial_year));
            $.ajax({
                url: url,
                type: "GET",
                success: function(data) {
                    $('select[name="training_id"]').empty();
                    var $domainSelect = $('#training_id');
                    $domainSelect.empty();
                    $.each(data, function(k, v) {
                        $domainSelect.append('<option value="' + v.id + '" data="' + v.name + '">' + v.name + '</option>');
                    });
                    $domainSelect.selectpicker('refresh');
                    $('#training_id').selectpicker('refresh');
                }
            });
        }
    });
$('#training_id').on('change', function() {
    var training_id = $(this).val();
    //   $('#myTable').removeClass('d-none');  
    if ($.fn.DataTable.isDataTable('#myTable')) {
        $('#myTable').DataTable().destroy();
        //$('#myTable').empty(); // optional but safer
    }
    if (training_id) {
        var url = `{{ route('admin.get.candidate.by.training',[':training']) }}`;
        url = url.replace(':training', encodeURIComponent(training_id));
        table = $('#myTable').DataTable({
            processing: true,
            serverSide: true,
              dom: 'Blfrtip', // <-- IMPORTANT
            // dom: 'lfrtipB<"actions">', // Correct order (B must be before r/t)
            lengthMenu: [
                [10, 25, 50, 100, 200, 500, -1],
                [10, 25, 50, 100, 200, 500, "All"]
            ],
             pageLength: -1,
            ajax: url,
            buttons: [{
                    extend: 'csvHtml5',
                    text: 'Export CSV',
                    title: 'general_feedback_report',
                    exportOptions: {
                        columns: [1, 2,3,4] // exclude checkbox & actions
                    }
                },
                {
                    extend: 'excelHtml5',
                    text: 'Export Excel',
                    title: 'general_feedback_report',
                    exportOptions: {
                        columns: [1,2,3,4]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: 'Export PDF',
                    title: 'general_feedback_report',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    exportOptions: {
                        columns: [1, 2,3,4 ]
                    }
                },
                {
                    extend: 'colvis',
                    text: 'Column Visibility'
                }
            ],
            columns: [
                {
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false

                },
                {
                    data: 'emp_code',
                    name: 'emp_code'
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'designation',
                    name: 'designation'
                },
                {
                    data: 'feedback_status',
                    name: 'feedback_status'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }
            ],
            columnDefs: [
                {
                    targets: 0,
                    className: "text-center",
                    width: "1%"
                }
            ]
        });
    }
});
</script>
@endpush