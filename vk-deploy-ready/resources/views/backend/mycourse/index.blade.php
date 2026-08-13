@extends('backend.layouts.app')

@section('title', __('strings.backend.dashboard.title').' | '.app_name())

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
    bottom: 125%; /* position above the icon */
    left: 50%;
    transform: translateX(-50%);
    white-space: pre-line; /* allow line breaks */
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
<h3 class="mb-4">My Courses &nbsp;</h3>
<div class="card mainCard">
    {{-- <div class="card-header"> --}}
    <h3 class="mb-0">
        <ul class="nav nav-tabs nav-justified" id="myTab" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="active-tab" data-toggle="tab" href="#active" role="tab" aria-controls="active" aria-selected="true">Active Courses</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="expired-tab" data-toggle="tab" href="#expired" role="tab" aria-controls="expired" aria-selected="false">Expired Courses</a>
            </li>
        </ul>
    </h3>
    {{-- </div> --}}
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane show active" id="active" role="tabpanel" aria-labelledby="active-tab">
            <div class="filterPanel f-box-2">
                <div class="d-flex flex-column mb-2 mt-4">
                    <div class="row">
                        <div class="col-6 col-md-3 d-flex justify-content-center">
                            <div class="card my-2 infoCards infoCardsact focus" style="background-color: #9ed264; color: #cae1b0;" data-searchAttr="all">
                                <div class="container">
                                    <i class="text-wrapper-big fa fa-book float-left" aria-hidden="true"></i>
                                    <span class="text-wrapper-big float-right">{{$totalCount}}</span>
                                </div>
                                <div class="container text-wrapper text-right">Active</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3 d-flex justify-content-center">
                            <div class="card my-2 infoCards infoCardsact" style="background-color: #ff9575; color: #f7bead;" data-searchAttr="completed">
                                <div class="container">
                                    <i class="text-wrapper-big fa fa-check float-left" aria-hidden="true"></i>
                                    <span class="text-wrapper-big float-right">{{$completedCount}}</span>
                                </div>
                                <div class="container text-wrapper text-right">Completed</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3 d-flex justify-content-center">
                            <div class="card my-2 infoCards infoCardsact" style="background-color: #0ec599; color: #93d7c6;" data-searchAttr="inprogress">
                                <div class="container">
                                    <i class="text-wrapper-big fa fa-spinner float-left" aria-hidden="true"></i>
                                    <span class="text-wrapper-big float-right">{{$inprogressCount}}</span>
                                </div>
                                <div class="container text-wrapper text-right">In-Progress</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3 d-flex justify-content-center">
                            <div class="card my-2 infoCards infoCardsact" style="background-color: #f9699c; color: #dfa6ba;" data-searchAttr="start">
                                <div class="container">
                                    <i class="text-wrapper-big fa fa-bookmark float-left" aria-hidden="true"></i>
                                    <span class="text-wrapper-big float-right">{{$yettostartCount}}</span>
                                </div>
                                <div class="container text-wrapper text-right">Yet to be Started</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if($continueLearningView != "")
                <div id="continueLearningView">
                    <h3>Continue Learning...</h3>
                    <div class="container-fluid row">
                        {!! $continueLearningView !!}
                    </div>
                </div>
                @endif
                @if($mandatoryView != "")
                <div id="mandatoryActiveView" class="viewGroup">
                    <h3>Mandatory Courses</h3>
                    <div class="container-fluid carousel-2 owl-carousel" style="padding-bottom: 0px !important;">
                        {!! $mandatoryView !!}
                    </div>
                    @if ($mandatoryCount > 4)
                    <div class="d-flex justify-content-end">
                        <button type="button" data-toggle="modal" data-target="#allCourseModal" class="btn btn-primary showall" data-title="Mandatory Courses" data-course="1">Show All &nbsp;<i class="fa fa-arrow-right" aria-hidden="true"></i></button>
                    </div>
                    @endif
                </div>
                @endif
                <div id="otherActiveView" class="viewGroup">
                    @if($otherView != "")
                    <h3>Other Courses</h3>
                    <div class="container-fluid carousel-3 owl-carousel" style="padding-bottom: 0px !important;">
                        {!! $otherView !!}
                    </div>
                    @if ($otherCount > 4)
                    <div class="d-flex justify-content-end">
                        <button type="button" data-toggle="modal" data-target="#allCourseModal" class="btn btn-primary showall" data-title="Other Courses" data-course="2">Show All &nbsp;<i class="fa fa-arrow-right" aria-hidden="true"></i></button>
                    </div>
                    @endif
                    @endif
                </div>

                <div id="otherActiveView" class="viewGroup">
                    @if($aspireView != "")
                    <h3>Aspire Journey</h3>
                    <div class="container-fluid carousel-3 owl-carousel" style="padding-bottom: 0px !important;">
                        {!! $aspireView !!}
                    </div>
                    @if ($aspireCount > 4)
                    <div class="d-flex justify-content-end">
                        <button type="button" data-toggle="modal" data-target="#allCourseModal" class="btn btn-primary showall" data-title="Aspire Journey" data-course="2">Show All &nbsp;<i class="fa fa-arrow-right" aria-hidden="true"></i></button>
                    </div>
                    @endif
                    @endif
                </div>
                @if ($mandatoryCount == 0 && $otherCount == 0)
                <div class="container-fluid text-center" style="padding-bottom: 0px !important;">
                    <h5>Select e-Learning courses->Self-Enrollment via the sidebar to get started with enrolling courses.<br>Or<br>Click the Expired Courses tab to renew previously enrolled courses</h5>
                </div>
                @endif
            </div>
        </div>
        <div class="tab-pane" id="expired" role="tabpanel" aria-labelledby="expired-tab">
            <div class="container-fluid">
                <div class="row">
                    <div class="d-flex col-12">
                        <div style="padding: 0.375rem 0.75rem;font-size: large;">
                            Select Allocation Year:&nbsp;
                        </div>
                        <div class="dropdown dropright">
                            <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="font-size: large;">
                                Recently Expired
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownButton">
                                <button class="dropdown-item" value="1">Recently Expired</button>
                                <button class="dropdown-item" value="0">All</button>
                                @foreach ($years as $year)
                                <button class="dropdown-item" value="{{$year->year}}">{{$year->year}}</button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="expired-content" style="display: none;">
                <div class="filterPanel f-box-2">
                    <div class="d-flex flex-column mb-2 mt-4">
                        <div class="row">
                            <div class="col-6 col-md-3 d-flex justify-content-center">
                                <div class="card my-2 infoCards infoCardsexp focus" style="background-color: #9ed264; color: #cae1b0;" data-searchAttr="all">
                                    <div class="container">
                                        <i class="text-wrapper-big fa fa-book float-left" aria-hidden="true"></i>
                                        <span class="text-wrapper-big float-right" id="exptotalCount">0</span>
                                    </div>
                                    <div class="container text-wrapper text-right">Total</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 d-flex justify-content-center">
                                <div class="card my-2 infoCards infoCardsexp" style="background-color: #ff9575; color: #f7bead;" data-searchAttr="completed">
                                    <div class="container">
                                        <i class="text-wrapper-big fa fa-check float-left" aria-hidden="true"></i>
                                        <span class="text-wrapper-big float-right" id="expcompletedCount">0</span>
                                    </div>
                                    <div class="container text-wrapper text-right">Completed</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 d-flex justify-content-center">
                                <div class="card my-2 infoCards infoCardsexp" style="background-color: #0ec599; color: #93d7c6;" data-searchAttr="inprogress">
                                    <div class="container">
                                        <i class="text-wrapper-big fa fa-spinner float-left" aria-hidden="true"></i>
                                        <span class="text-wrapper-big float-right" id="expinprogressCount">0</span>
                                    </div>
                                    <div class="container text-wrapper text-right">In-Progress</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 d-flex justify-content-center">
                                <div class="card my-2 infoCards infoCardsexp" style="background-color: #f9699c; color: #dfa6ba;" data-searchAttr="start">
                                    <div class="container">
                                        <i class="text-wrapper-big fa fa-bookmark float-left" aria-hidden="true"></i>
                                        <span class="text-wrapper-big float-right" id="expyettostartCount">0</span>
                                    </div>
                                    <div class="container text-wrapper text-right">Yet to be Started</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col d-flex mt-2">
                    <div class="col container-fluid">
                        <div class="row">
                            <div class="col-12 col-sm-6 col-md-8">
                                <label for="trackFilters">Select Track</label>
                                <div id="trackFilters" class="w-100 trackFilter">
                                    <button class="btn btn-outline-danger mx-1 mb-1 selectFilter all selected" type="button" data-value="" data-attribute="track" data-context=".tab-pane">All Tracks</option>
                                        @foreach ($tracks as $track)
                                        <button class="btn btn-outline-danger mx-1 mb-1 selectFilter" type="button" data-value="{{$track->name}}" data-attribute="track" data-context=".tab-pane">{{$track->name}}</option>
                                            @endforeach
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-4">
                                <label for="expSearch"></label>
                                <input id="expSearch" class="form-control searchCourse" value="" placeholder="Search Course" autocomplete="false" data-context=".tab-pane">
                                <i class="fa fa-search" aria-hidden="true" style="position: absolute;top: 1.9rem;right: 2rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="container-fluid row" id="expcourse-container">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="allCourseModal" tabindex="-1" role="dialog" aria-labelledby="allCourseModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #DA2D29; color:#fff">
                <h5 class="modal-title" id="ModalLongTitle"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-8 col-sm-9">
                            <div class="row">
                                <div class="col-12 col-sm-4">
                                    <label for="trackFilter">Select Track</label>
                                    <div id="trackFilter" class="w-100 trackFilter">
                                        <button class="btn btn-outline-danger mx-1 selectFilter all selected" type="button" data-value="" data-attribute="track" data-context=".modal-body">All Tracks</option>
                                            @foreach ($tracks as $track)
                                            <button class="btn btn-outline-danger mx-1 selectFilter" type="button" data-value="{{$track->name}}" data-attribute="track" data-context=".modal-body">{{$track->name}}</option>
                                                @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-4 col-sm-3">
                            <label></label>
                            <input type="text" class="form-control searchCourse" value="" placeholder="Search Course" autocomplete="false" data-context=".modal-body">
                            <i class="fa fa-search" aria-hidden="true" style="position: absolute;top: 1.9rem;right: 2rem;"></i>
                        </div>
                    </div>
                </div>
                <div class="container-fluid row">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="lessonModal" tabindex="-1" role="dialog" aria-labelledby="lessonModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" id="lessonModalContent" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #DA2D29; color:#fff">
                <h5 class="modal-title" id="exampleModalLongTitle">Course Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <h5 class="d-flex mb-4">Course Name:&nbsp;&nbsp;<div class="course_name"></div>
                </h5>
                <table class="table table-striped table-bordered" id="lessonInfo">
                    <thead>
                        <tr>
                            <td>S.no</td>
                            <td>Lesson Name</td>
                            <td>Completion Status</td>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!--  Online Course Modal -->
<div class="modal fade" id="onlineCourseModal" tabindex="-1" role="dialog"
    aria-labelledby="onlineCourseModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg rounded">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="onlineCourseModalLabel">
                    <i class='fas fa-book-reader'></i> Online Course Request
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body text-center p-4">
                <p class="mb-4 text-muted">
                    Please submit your request for consumption of online courses using the link below-
                </p>

                <a href="{{ route('admin.reimburse.generate') }}"
                    class="btn btn-primary btn-lg">
                    Request for Online Course
                </a>
            </div>

        </div>
    </div>
</div>
<!--  Nomination Modal -->
<div class="modal fade" id="nominationModal" tabindex="-1" role="dialog" aria-labelledby="nominationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-center" id="exampleModalLabel">Classroom Trainings</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <ul class="nav nav-tabs nav-justified" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link  active" id="self-tab" data-toggle="tab" href="#self" role="tab" aria-controls="self" aria-selected="true">Trainings Seeking Nomination</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link " id="request-tab" data-toggle="tab" href="#request" role="tab" aria-controls="request" aria-selected="false">Upcoming Trainings</a>
                    </li>
                </ul>
                <div class="tab-content mt-2">
                    <div class="tab-pane show active" id="self" role="tabpanel" aria-labelledby="self-tab">
                        <div class="table-responsive">
                            <div class="d-block">
                            </div>
                            <table id="selfTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>S. No.</th>
                                        <th>Training Name</th>
                                        <th>Duration</th>
                                        <th>Venue Name, State</th>
                                        <th>Mode of Training </th>
                                        <th>Sponsored By</th>
                                        <th>Training for</th>
                                        <th>Level of participants</th>
                                        <th>Last Date of Nomination</th>
                                        <th>Pre-requisite courses</th>
                                        <th>Flyer</th>
                                        {{-- <th>Work Experience (Required)</th>
                        <th>Work Experience (Submitted)</th> --}}
                                        <th>Action / Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>

                        </div>
                    </div>


                    <div class="tab-pane" id="request" role="tabpanel" aria-labelledby="request-tab">
                        <div class="table-responsive">
                            <div class="d-block">
                            </div>
                            <table id="requestTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>S. No.</th>
                                        <th>Training Name</th>
                                        <th>Duration</th>
                                        <th>Venue Name, State</th>
                                        <th>Mode of Training </th>
                                        <th>Sponsored By</th>
                                        <th>Training for</th>
                                        <th>Level of participants</th>
                                        <th>Last Date of Nomination</th>
                                        <th>Pre-requisite courses</th>
                                        <th>Flyer</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div> -->
        </div>
    </div>
</div>

{{-- @php
    $professiodesignation = in_array(auth()->user()->userDetails->designation_id,[1, 2, 3, 4, 5, 6, 7, 8,9]);
     @endphp
     @if ($professiodesignation == 1)  --}}
<!--  Professional Details Modal -->
{{-- <div class="modal fade" id="professionalModal" tabindex="-1" role="dialog" aria-labelledby="professionalModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content professional-m">
        <div class="modal-header">          
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <h4> Please submit your professional details <a href="{{ route('admin.technical.submitexpertise') }}" target="_blank"> here </a></h4>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
</div>
</div>
</div>
</div> --}}

{{-- @endif --}}

<div class="modal fade workExModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg w-50">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header" style="background-color: #DA2D29; color:#fff">
                <h5 class="modal-title"></h5>
                <h5 class="modal-title workExtitle" id="workExtitle" style="display: none"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body training-view-modal">
                <div class="row">
                    <!-- Section 2: Upload Pre-requisite Course Certificates -->
                    <div class="col-12 mb-4">
                        <h6><strong>1. Upload Pre-requisite Course Certificates</strong></h6>
                        <input type="file" id="imageUpload" name="workex_images[]" accept=".jpg, .jpeg, .png" multiple class="form-control-file">
                        <small>You can upload multiple images (JPG, PNG)</small>
                    </div>

                    <!-- Section 1: Current Project/Activities -->
                    <div class="col-12 mb-3">
                        <!-- <h6><strong>2. Current Project/Activities</strong></h6> -->
                                    <h6 style="display: flex; align-items: center; gap: 8px;">
    <strong>2. Brief description of duties / Area of activities assigned / Projects assigned / Technologies Used</strong>
    <span class="tooltip-containerpop">
        <i class="fas fa-info-circle"></i>
        <div class="tooltip-box">Please describe the following:
            1. Brief description of duties: e.g., Management of Trainings
            2. Area of activities assigned: e.g., Conducting Webinars
            3. Projects assigned: e.g., Vidyakosh Portal
            4. Technologies Used: e.g., PHP, MySQL
        </div>
    </span>
</h6>
                                                    <textarea
                                        name="workex_text_content"
                                        class="w-100 rounded border workex-textarea"
                                        id="workex_text_content"
                                        autocomplete="on"
                                        rows="9"
                                        minlength="50"
                                        maxlength="500"
                                        placeholder="
                                     1. Brief description of duties: e.g., Management of Trainings
                                     2. Area of activities assigned: e.g., Conducting Webinars
                                     3. Projects assigned: e.g., Vidyakosh Portal 
                                     4. Technologies Used: e.g., PHP, MySQL"
                                        oninput="sanitizeTextarea(this)"
                                        required
                                    ></textarea>
                        <!-- <textarea name="workex_text_content" class="w-100 rounded border workex-textarea" id="workex_text_content"
                            autocomplete="on" rows="9" minlength="50" maxlength="500" oninput="sanitizeTextarea(this)" required></textarea> -->
                        <small>*between 50 to 500 characters</small>
                        <small class="float-right character-counter">0/500</small>
                    </div>



                    <!-- Submit Button -->
                    <div class="col-12 d-flex justify-content-center">
                        <button class="btn btn-success" id="submitNominationWithText">Submit Request for Nomination</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- <div class="modal fade workExModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg w-50">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #DA2D29; color:#fff">
                <h5 class="modal-title" >Current Project/Activities</h5>
                <h5 class="modal-title workExtitle" id="workExtitle" style="display: none"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body training-view-modal">
                <div class="row">
                    
                    <div class="col-12 p-4">
                        <textarea name="workex_text_content" class="w-100 rounded border workex-textarea" id="workex_text_content" autocomplete="on"  rows="9" minlength="50" maxlength="500" oninput="sanitizeTextarea(this)" required></textarea>
                        <small>*between 50 to 500 characters</small>
                        <small class="float-right character-counter">0/500</small>
                    </div>
                    <div class="col-12 row d-flex justify-content-center">
                        <div class="col-auto">
                            <button class="btn btn-success" id="submitNominationWithText">Submit Request for Nomination</button>
                            {{-- <button class="btn btn-success apply applywork" >Submit Request for Nomination</button> --}}
                        </div>
                    </div>
                </div>
            </div>
           

        </div>
    </div>
</div> -->

<div class="modal fade" id="prerequisiteModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pre-requisite Required</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p id="prerequisiteModalMsg">Loading message...</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="modalNoBtn">No</button>
                {{-- <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button> --}}
                <button type="button" class="btn btn-primary" id="modalYesBtn">Yes</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade  iGOTKarmayogi_msg" tabindex="-1" role="dialog"
    aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog ">
        <div class="modal-content text-center">
            <div class="modal-body">

                <h6 style="font-size: 15px;"><b>You have been registered successfully.</b></h6>
                {{-- <h6 style="font-size: 15px;"><b>You have been registered provisionally. However, you will be considered for final selection subject
                        to verification of completion of the pre-requisite courses.</b></h6> --}}
            </div>
        </div>
    </div>
</div>

@endsection
@php
$popMsg = DB::table('technicalexpertise')->where('user_id', Auth::user()->id)->exists();
@endphp
@push('after-scripts')
<script>
    $(document).ready(function () {
        $('#nominationModal').modal('hide');

        @if (featureEnabled('onlinecourse') && (
        !$reimbursement ||
        $reimbursement?->final_submit === 0
    ))
            // Open first modal ONLY if feature is enabled
            $('#onlineCourseModal').modal({
                backdrop: 'static',
                keyboard: false
            });

            // When first modal is closed, open second
            $('#onlineCourseModal').on('hidden.bs.modal', function () {
                $('#nominationModal').modal('show');
            });
        @else
            // If online course feature is disabled, directly open nomination modal
            $('#nominationModal').modal('show');
        @endif
    });
</script>
<!-- <script>
$(document).ready(function () {
 $('#nominationModal').modal('hide');
    // Open first modal
    $('#onlineCourseModal').modal({
        backdrop: 'static',
        keyboard: false
    });

    // When first modal is closed, open second
    $('#onlineCourseModal').on('hidden.bs.modal', function () {
        $('#nominationModal').modal('show');
    });

});
</script> -->
<!-- <script>
    $(document).ready(function() {
        $('#onlineCourseModal').modal('show');
    });
</script> -->
<script>
    $('.char').hide();
    var maxchars = 500;
    $(document).on('keyup', '.work_exprience', function() {
        var tlength = $(this).val().length;
        $(this).val($(this).val().substring(0, maxchars));
        var tlength = $(this).val().length;
        remain = maxchars - parseInt(tlength);
        $('.char').show();
        $('.remain').text(remain);
    });
    //Add Loader to Document
    $(document).ready(function() {


        // $('#nominationModal').modal().show();
        if (@php echo $popMsg ? 'true' : 'false'; @endphp === false) {
            $('#professionalModal').modal('show');
        }
        $('body').prepend('<div class="processing_bg" style="background-color: #0000004d;height: 100%;width: 100%;position: fixed;z-index: 2000;display: flex;justify-content: center;align-items: center;"><div class="card loading" style="align-items: center;justify-content: center;display: flex;flex-direction: column;max-width: min-content;"><div class="card-body" style="text-align: center;"><div class="loader"></div>Loading ...</div></div></div>');
        $('.processing_bg').hide();
    });
</script>
<script>
    //Loader hide script
    function processingLoader() {
        $('.processing_bg').show();
    }
</script>
<script>
    //infoCards Selection Class Script i.e tab click events
    $('.infoCards').on('click', function() {
        $(this).closest('.row').find('.focus').each(function() {
            $(this).removeClass('focus')
        });
        $(this).addClass('focus');
        $('.searchCourse').val("");

        $('.infoCardsexp').closest('.tab-pane').find('.selectFilter').removeClass('selected');
        $('.infoCardsexp').closest('.tab-pane').find('.selectFilter.all').addClass('selected');

        $(".renewal").popover('hide');
    });
    $('.nav-link').click(function() {
        $(".renewal").popover('hide');
    });
</script>
<script>
    //State Variables
    const mandatoryCourse = $('.carousel-2').html();
    const otherCourse = $('.carousel-3').html();
    let expiredCourse = "";
    //carousel reinit variables
    let currentMandatoryCourse = mandatoryCourse;
    let currentOtherCourse = otherCourse;
    //filter context variables
    let selectedAttributes = new Object();
    //Carousel interaction and main Script
    //Carousel Initialize Script 
    $(".owl-carousel").owlCarousel({
        items: 4,
        itemsMobile: [767, 1],
        itemsTablet: [991, 2],
        itemsDesktopSmall: [1199, 3],
        stagePadding: 50,
        loop: false,
        rewindNav: false,
        navigation: true,
        pagination: false,
        slideBy: 4,
        navigationText: [
            '<i class="fa fa-angle-left" aria-hidden="true"></i>',
            '<i class="fa fa-angle-right" aria-hidden="true"></i>'
        ],
    });
    //Carousel Filter Script
    $('.infoCardsact').on('click', function() {
        $('#continueLearningView').hide();
        let searchAttr = $(this).attr('data-searchAttr');
        $('.owl-carousel').each(function() {
            $(this).parent().off().show();
            let testCar = $(this).data('owlCarousel');
            $(testCar).trigger('destroy');
            $(this).html("");
            ($(this).hasClass('carousel-2')) ? $(this).append(mandatoryCourse): $(this).append(otherCourse);
            let courses = $(this).find('.course-card-wrapper');
            if (searchAttr == "all") {
                $('#continueLearningView').one().show();
            } else if (searchAttr == "completed") {
                $(courses).each(function() {
                    if ($(this).data('progress') != 100) {
                        $(this).remove();
                    }
                });
            } else if (searchAttr == "inprogress") {
                $(courses).each(function() {
                    if ($(this).data('progress') > 0 && $(this).data('progress') < 100) {
                        $(this).show();
                    } else {
                        $(this).remove();
                    }
                });
            } else {
                $(courses).each(function() {
                    if ($(this).data('progress') != 0) {
                        $(this).remove();
                    }
                });
            }
            $(this).owlCarousel({
                items: 4,
                itemsMobile: [767, 1],
                itemsTablet: [991, 2],
                itemsDesktopSmall: [1199, 3],
                stagePadding: 50,
                loop: false,
                rewindNav: false,
                navigation: true,
                pagination: false,
                slideBy: 4,
                navigationText: [
                    '<i class="fa fa-angle-left" aria-hidden="true"></i>',
                    '<i class="fa fa-angle-right" aria-hidden="true"></i>'
                ],
            });

            if ($(this).find('.owl-wrapper-outer').length == 0) {
                $(this).closest('.viewGroup').off().hide();
            } else {
                $(this).closest('.viewGroup').parent().off().show();
                var wid = $(this).find('.owl-wrapper-outer').width();
                $(this).find('.owl-item').each(function() {
                    $(this).css('width', wid / 4);
                });
            }
        });
        currentMandatoryCourse = "";
        currentOtherCourse = "";
        $('.carousel-2').find('.owl-item').each(function() {
            currentMandatoryCourse += $(this).html();
        });
        $('.carousel-3').find('.owl-item').each(function() {
            currentOtherCourse += $(this).html();
        });
    });
</script>
<script>
    //Show All Modal Script
    $('#allCourseModal').on('show.bs.modal', function(event) {
        $('.infoCardsexp').closest('.tab-pane').find('.selectFilter').removeClass('selected');
        $('.infoCardsexp').closest('.tab-pane').find('.selectFilter.all').addClass('selected');
        $(this).find('.searchCourse').val("");
        $(this).find('.selectFilter').val("");
        var button = $(event.relatedTarget);
        $(this).find('.modal-title').html(button.data('title'));
        if (button.data('course') == '1') {
            var courses = currentMandatoryCourse;
        } else {
            var courses = currentOtherCourse;
        }
        var row = $(this).find('.container-fluid.row');
        row.html(courses);
        courses = row.find('.course-card-wrapper');
        courses.each(function() {
            $(this).addClass('col-12 col-md-6 col-lg-4 col-xl-3 p-4 p-md-6');
        });
    });
</script>
<script>
    //Lesson Info Modal Script
    $('#lessonModal').on('show.bs.modal', function(event) {
        $("#lessonInfo tbody").html("");
        var link = $(event.relatedTarget) // Link that triggered the modal
        var courseId = link.data('courseid') // Extract info from data-* attributes
        var courseName = link.data('coursename') // Extract info from data-* attributes
        var lessonsReq = $.post("{{route('admin.mycourse.lessonProgresss')}}", {
            _token: "{{csrf_token()}}",
            courseId: courseId
        })
        var modal = $(this)
        modal.find('.course_name').html(courseName)
        lessonsReq.done(function(response) {
            var tableBody = $("#lessonInfo tbody");
            response = JSON.parse(response);
            $(response).each(function(key, value) {
                var row = $('<tr/>');
                var sno = `<td>` + value.sno + `</td>`;
                var name = `<td>` + value.name + `</td>`;
                var status = `<td>` + value.status + `</td>`;
                $(row).append(sno);
                $(row).append(name);
                $(row).append(status);
                $(tableBody).append(row);
            });
        });
    });
    $('#lessonModal').on('shown.bs.modal', function(event) {
        if ($('#allCourseModal').is(':visible')) {
            $('#lessonModal').css('z-index', 1060);
            $('.modal-backdrop').last().css('z-index', 1055);
        }
    });
</script>
<script>
    //Add initial expired code here FIRST TIME ONLY
    $('#expired-tab').one('click', function() {
        let year = "1";
        let postReq = $.post("{{route('admin.mycourse.getExpiredCourses')}}", {
            _token: "{{csrf_token()}}",
            year: year
        });
        $('.processing_bg').show();
        postReq.done(function(response) {
            response = JSON.parse(response);
            $('#expcourse-container').html("");

            $('#exptotalCount').html(response.totalCount);
            $('#expcompletedCount').html(response.completedCount);
            $('#expinprogressCount').html(response.inprogressCount);
            $('#expyettostartCount').html(response.yettostartCount);

            $('.expired-content').show();
            $('#expcourse-container').append(response.courses);
            expiredCourse = $('#expcourse-container').html();
            //popover Event loop register
            $(".renewal").popover({
                html: true
            });
            $(".renewal").on('click', function() {
                $(".renewal").popover('hide');
                var nam = $(this).attr('data-id');
                var elem = this;
                $(this).popover('show');
                $(this).popover().on('shown.bs.popover', function() {
                    $(".close_popover").on('click', function() {
                        $(".renewal").popover('hide');
                    });
                    $('.dateP').off().on('click', function() {
                        if ($("#datepicker_" + nam).css("display") == "none") {
                            $("#datepicker_" + nam).datepicker({
                                onSelect: function(dateText, inst) {
                                    $('#datepicker1').val(dateText);
                                    $('#datepicker123').val(dateText);
                                    $('#submit_' + nam).attr('disabled', false);
                                },
                                minDate: '0',
                                maxDate: "{{date_format(date_add(date_create(date('Y-m-d')), date_interval_create_from_date_string('1 month')),'Y-m-d')}}",
                                dateFormat: 'yy-mm-dd',
                            });
                            $("#datepicker_" + nam).css("display", "flex");
                        } else {
                            $("#datepicker_" + nam).css("display", "none");
                        }
                        $(elem).popover('update')
                    });
                });
            });
        });
        postReq.fail(function() {
            alert('Network Error while fetching Resource');
        });
        postReq.always(function() {
            $('.processing_bg').hide();
        });
    });
</script>
<script>
    //Expired Courses Dropdown Select Script
    $('button[class="dropdown-item"]').on('click', function() {
        let year = $(this).attr('value');
        let yearText = $(this).html();
        let postReq = $.post("{{route('admin.mycourse.getExpiredCourses')}}", {
            _token: "{{csrf_token()}}",
            year: year
        });
        $('.processing_bg').show();
        postReq.done(function(response) {
            //Visual Stuff
            $('.infoCardsexp').closest('.row').find('.focus').each(function() {
                $(this).removeClass('focus')
            });
            $('.infoCardsexp').first().addClass('focus');

            $('.infoCardsexp').closest('.tab-pane').find('.selectFilter').removeClass('selected');
            $('.infoCardsexp').closest('.tab-pane').find('.selectFilter.all').addClass('selected');

            response = JSON.parse(response);
            $('#expcourse-container').html("");

            $('#exptotalCount').html(response.totalCount);
            $('#expcompletedCount').html(response.completedCount);
            $('#expinprogressCount').html(response.inprogressCount);
            $('#expyettostartCount').html(response.yettostartCount);

            $('.expired-content').show();
            $('#expcourse-container').append(response.courses);
            expiredCourse = $('#expcourse-container').html();

            $('#dropdownButton').html(yearText);

            //popover Event loop register
            $(".renewal").popover({
                html: true
            });

            $(".renewal").on('click', function() {
                $(".renewal").popover('hide');
                var nam = $(this).attr('data-id');
                var elem = this;
                $(this).popover('show');
                $(this).popover().on('shown.bs.popover', function() {
                    $(".close_popover").on('click', function() {
                        $(".renewal").popover('hide');
                    });
                    $('.dateP').off().on('click', function() {
                        if ($("#datepicker_" + nam).css("display") == "none") {
                            $("#datepicker_" + nam).datepicker({
                                onSelect: function(dateText, inst) {
                                    $('#datepicker1').val(dateText);
                                    $('#datepicker123').val(dateText);
                                    $('#submit_' + nam).attr('disabled', false);
                                },
                                minDate: '0',
                                maxDate: "{{date_format(date_add(date_create(date('Y-m-d')), date_interval_create_from_date_string('1 month')),'Y-m-d')}}",
                                dateFormat: 'yy-mm-dd',
                            });
                            $("#datepicker_" + nam).css("display", "flex");
                        } else {
                            $("#datepicker_" + nam).css("display", "none");
                        }
                        $(elem).popover('update');
                    });

                });
            });
        });
        postReq.always(function() {
            $('.processing_bg').hide();
        });
    });
</script>
<script>
    //Filtering Script for Expired Courses
    $(".infoCardsexp").on('click', function() {
        let searchAttr = $(this).attr('data-searchAttr');
        $('#expcourse-container').html("");
        $('#expcourse-container').append(expiredCourse);
        let courses = $('#expcourse-container').find('.course-card-wrapper');
        $('#expcourse-container').find('.nosearch').remove();
        if (searchAttr == "all") {
            $(courses).show();
        } else if (searchAttr == "completed") {
            $(courses).each(function() {
                if ($(this).data('progress') != 100) {
                    $(this).hide();
                } else {
                    $(this).show();
                }
            });
        } else if (searchAttr == "inprogress") {
            $(courses).each(function() {
                if ($(this).data('progress') > 0 && $(this).data('progress') < 100) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        } else {
            $(courses).each(function() {
                if ($(this).data('progress') != 0) {
                    $(this).hide();
                } else {
                    $(this).show();
                }
            });
        }
        courses = $('#expcourse-container').find('.course-card-wrapper:visible');
        $('#expcourse-container').html("");
        $('#expcourse-container').append(courses);
        if ($('#expcourse-container').find('.course-card-wrapper:visible').length == 0) {
            var message = `<div class="container-fluid d-flex justify-content-center nosearch"><h5>No Courses in this Category</h5></div>`;
            $('#expcourse-container').append(message);
        }
        $(".renewal").popover({
            html: true
        });
        $(".renewal").on('click', function() {
            $(".renewal").popover('hide');
            var nam = $(this).attr('data-id');
            var elem = this;
            $(this).popover('show');
            $(this).popover().on('shown.bs.popover', function() {
                $(".close_popover").on('click', function() {
                    $(".renewal").popover('hide');
                });
                $('.dateP').off().on('click', function() {
                    if ($("#datepicker_" + nam).css("display") == "none") {
                        $("#datepicker_" + nam).datepicker({
                            onSelect: function(dateText, inst) {
                                $('#datepicker1').val(dateText);
                                $('#datepicker123').val(dateText);
                                $('#submit_' + nam).attr('disabled', false);
                            },
                            minDate: '0',
                            maxDate: "{{date_format(date_add(date_create(date('Y-m-d')), date_interval_create_from_date_string('1 month')),'Y-m-d')}}",
                            dateFormat: 'yy-mm-dd',
                        });
                        $("#datepicker_" + nam).css("display", "flex");
                    } else {
                        $("#datepicker_" + nam).css("display", "none");
                    }
                    $(elem).popover('update')
                });
            });
        });
    });

    //Courses Searching Script
    $('.searchCourse').on('keyup', function(event) {
        var val = $(this).val().toLowerCase();
        var context = $(this).data('context');
        var container = $(this).closest(context).find('.container-fluid.row');
        container.find('.nosearch').remove();
        if (val != "" && Object.keys(selectedAttributes).length > 0) {
            var courses = container.find('.course-card-wrapper');
            courses.show();
            Object.keys(selectedAttributes).forEach(function(attribute) {
                courses = container.find('.course-card-wrapper:visible');
                $(courses).filter(function() {
                    $(this).toggle($(this).data(attribute).indexOf(selectedAttributes[attribute]) > -1)
                });
            });
            courses = container.find('.customtooltip:visible');
            $(courses).filter(function() {
                $(this).closest('.course-card-wrapper').toggle($(this).attr('title').toLowerCase().indexOf(val) > -1)
            });
        } else if (val == "" && Object.keys(selectedAttributes).length == 0) {
            container.find('.course-card-wrapper').show();
        } else if (val == "" && Object.keys(selectedAttributes).length > 0) {
            var courses = container.find('.course-card-wrapper');
            courses.show();
            Object.keys(selectedAttributes).forEach(function(attribute) {
                courses = container.find('.course-card-wrapper:visible');
                $(courses).filter(function() {
                    $(this).toggle($(this).data(attribute).indexOf(selectedAttributes[attribute]) > -1)
                });
            });
        } else {
            var courses = container.find('.customtooltip');
            $(courses).filter(function() {
                $(this).closest('.course-card-wrapper').toggle($(this).attr('title').toLowerCase().indexOf(val) > -1)
            });
        }
        if (container.find('.course-card-wrapper:visible').length == 0) {
            var message = `<div class="container-fluid d-flex justify-content-center nosearch"><h5>No Courses as per Search Query</h5></div>`;
            container.append(message);
        }
    });
</script>
<script>
    //Courses Filtering Script
    $('.selectFilter').on('click', function() {
        var val = $(this).data('value');
        var attribute = $(this).data('attribute');
        $(this).closest('.trackFilter').find('.selectFilter').each(function() {
            if ($(this).data('attribute') == attribute) {
                $(this).removeClass('selected')
            }
        });
        $(this).addClass('selected');
        //attribute array only has unique elements
        selectedAttributes[attribute] = val;
        var context = $(this).data('context');
        var container = $(this).closest(context).find('.container-fluid.row');
        container.find('.nosearch').remove();
        $(this).closest(context).find('.searchCourse').val("");
        switch (val) {
            case val:
                var courses = container.find('.course-card-wrapper');
                courses.show();
                Object.keys(selectedAttributes).forEach(function(attribute) {
                    courses = container.find('.course-card-wrapper:visible');
                    $(courses).filter(function() {
                        $(this).toggle($(this).data(attribute).indexOf(selectedAttributes[attribute]) > -1)
                    });
                });
                break;
            default:
                //add fun code here if needed
                break;
        }
        if (container.find('.course-card-wrapper:visible').length == 0) {
            var message = `<div class="container-fluid d-flex justify-content-center nosearch"><h5>No Courses as per Search Query</h5></div>`;
            container.append(message);
        }
    });



    $(document).ready(function() {



        var nominationTable = $('#selfTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.training.nomination.index') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                },
                {
                    data: 'title',
                    name: 'title'
                },
                {
                    data: 'duration',
                    name: 'duration'
                },
                {
                    data: 'venuname',
                    name: 'venuname'
                },
                {
                    data: 'mode_of_training',
                    name: 'mode_of_training'
                },
                {
                    data: 'statename',
                    name: 'statename'
                },
                {
                    data: 'training_for',
                    name: 'training_for'
                },
                {
                    data: 'target',
                    name: 'target'
                },
                {
                    data: 'nomination_date',
                    name: 'nomination_date'
                },
                {
                    data: 'prerequisite',
                    name: 'prerequisite',
                },
                {
                    data: 'curriculum',
                    name: 'curriculum'
                },
                // {
                //     data: 'workex_required',
                //     name: 'workex_required'
                // },
                // {
                //     data:'workex_submitted',
                //     name:'workex_submitted',
                // },
                {
                    data: 'action',
                    name: 'action'
                },

            ],
            'columnDefs': [{
                    "targets": 0, // your case first column
                    "className": "text-center",
                    "width": "1%"
                },
                {
                    "targets": 8, // your case first column
                    "className": "text-center",
                },
            ]
        });

        ////  Request Table

        var requestTable = $('#requestTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.training.nomination.unpublish') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                },
                {
                    data: 'title',
                    name: 'title'
                },
                {
                    data: 'duration',
                    name: 'duration'
                },
                {
                    data: 'venuname',
                    name: 'venuname'
                },
                {
                    data: 'mode_of_training',
                    name: 'mode_of_training'
                },
                {
                    data: 'statename',
                    name: 'statename'
                },
                {
                    data: 'training_for',
                    name: 'training_for'
                },


                {
                    data: 'target',
                    name: 'target'
                },
                {
                    data: 'nomination_date',
                    name: 'nomination_date'
                },
                {
                    data: 'prerequisite',
                    name: 'prerequisite',
                },
                {
                    data: 'curriculum',
                    name: 'curriculum'
                },
            ],
            'columnDefs': [{
                    "targets": 0, // your case first column
                    "className": "text-center",
                    "width": "1%"
                },
                {
                    "targets": 8, // your case first column
                    "className": "text-center",
                },
            ]
        });
        // Function to check if both tables have data
        function checkTables() {
            if (nominationTable.rows().count() > 0 || requestTable.rows().count() > 0) {
                //$('#nominationModal').modal('show'); // Show modal if either table has data
            } else {
                $('#nominationModal').modal('hide'); // Hide modal if both tables are empty
            }
        }

        // Run checkTables() after each table loads new data
        nominationTable.on('draw', checkTables);
        requestTable.on('draw', checkTables);


        $('.workExModal').on('hidden.bs.modal', function(event) {
            $('#workex_text_content').val('');
        });

        $('.workExModal').on('show.bs.modal', function(event) {
            var training_id = $(event.relatedTarget).attr('data-trainid');
            var trainingName = $(event.relatedTarget).attr('data-trainname');
            var trainingWorkRequired = $(event.relatedTarget).attr('data-workex');
            $('.applywork').attr('data-trainid', training_id);
            $('.applywork').attr('data-trainname', trainingName);
            $('.applywork').attr('data-workex', trainingWorkRequired);
            // $("#training_id").val(filtre);
        });
        $(document).on('click', '.apply', function() {
            var workex = $(this).attr('data-workex');
            var training_name = $(this).attr('data-trainname');
            var training_id = $(this).attr('data-trainid');
            //  var workExVal= $('#workex'+training_id).val();
            var workex_content = $('#workex_text_content').val();
            console.log(workex, workex_content);
            if (workex == 1 && workex_content == '') {
                alert("Work Experience Required");
                return false;
            }
            if (confirm('Nomination Submission in \n Training Name :- ' + training_name)) {
                var crtId = $(this).attr('data-trainid');


                var url = "";
                // url=  url.replace(':crt',crtId);
                var csrf_token = $('meta[name="csrf-token"]').attr('content');
                data = {
                    'crt': crtId,
                    'workex': workex_content,
                    '_token': csrf_token
                }
                $.ajax({
                    'url': url,
                    'data': data,
                    'datatype': 'json',
                    'method': 'POST',
                    success: function(res) {
                        var result = JSON.parse(res);
                        nominationTable.ajax.reload(null, false);
                        if (result.status == true) {

                            $('.workExModal').modal('hide');
                            // console.log(res.status)
                        }
                    },
                    error: function() {

                    }

                });
            }
        });


    });

    // $('#submitNominationWithText').on('click',function(){
    //     var maxlimit = 500;
    //     var minlimit = 50;
    //     var val = $('#workex_text_content').val().length;
    //     var text = $.param({'experience': $('#workex_text_content').val() });

    //     var APP_URL = {!! json_encode(url('/')) !!};
    //     var id = $("#workExtitle").attr('data-id');
    //     var url = APP_URL+'/user/nominate?trainings='+id+'&'+text;

    //     if(val < minlimit || val > maxlimit){
    //         alert("Experience Needs to be Between 50 - 500 Characters");
    //     }else{
    //         $.ajax({
    //                 url: 'check-nomination-ajax/'+id,
    //                 type: "GET",
    //                 dataType: "json",
    //                 success:function(data) {
    //                     if(parseInt(data) > 0){
    //                         $(".nomination_msg").modal('show');
    //                     }else{
    //                         $(".iGOTKarmayogi_msg").modal('show');
    //                         setTimeout(function() {
    //                             window.location.href = url;
    //                         }, 3000);
    //                     }

    //                 }
    //         });
    //     }
    // });

    $('#submitNominationWithText').on('click', function() {
        var maxlimit = 500;
        var minlimit = 50;
        var experienceText = $('#workex_text_content').val().trim();
        var val = experienceText.length;

        if (val < minlimit || val > maxlimit) {
            alert("Experience needs to be between 50 - 500 characters.");
            return;
        }

        var imageFiles = $('#imageUpload')[0].files;
        if (imageFiles.length === 0) {
            alert("Please upload at least one Pre-requisite Course Certificates.");
            return;
        }

        var id = $("#workExtitle").attr('data-id');
        var APP_URL = {!!json_encode(url('/')) !!};

        // Check if already nominated
        $.ajax({
            url: 'check-nomination-ajax/' + id,
            type: "GET",
            dataType: "json",
            success: function(data) {
                if (parseInt(data) > 0) {
                    $(".nomination_msg").modal('show');
                } else {
                    var formData = new FormData();
                    formData.append('experience', experienceText);
                    formData.append('trainings', id);

                    for (var i = 0; i < imageFiles.length; i++) {
                        formData.append('images[]', imageFiles[i]);
                    }
                    $.ajax({
                        url: APP_URL + '/user/submit-nomination',
                        type: "POST",
                        data: formData,
                        contentType: false,
                        processData: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }, // Laravel CSRF token
                        success: function(response) {
                            $(".iGOTKarmayogi_msg").modal('show');
                            setTimeout(function() {
                                // window.location.href = url;
                                location.reload();
                            }, 3000);
                        },
                        error: function() {
                            alert("An error occurred while submitting the nomination.");
                        }
                    });
                }
            },
            error: function() {
                alert("Error checking nomination status.");
            }
        });
    });

    function checkNomination(id, ar) {
        var title = $(ar).attr('title');
        // if(confirm('Request Nomination for Training: '+title+'.')){
        var APP_URL = {!!json_encode(url('/')) !!};
        var url = APP_URL + '/user/nominate?trainings=' + id;
        var title = $(ar).attr('data-wextitle');
        if (title == "") {
            $(ar).hide();
            $.ajax({
                url: 'check-nomination-ajax/' + id,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    if (parseInt(data) > 0) {
                        $(".nomination_msg").modal('show');
                    } else {
                        $(".iGOTKarmayogi_msg").modal('show');
                        setTimeout(function() {
                            window.location.href = url;
                        }, 3000);
                    }

                }
            });
        } else {
            $('.workExtitle').html(title);
            $('.workExtitle').attr("data-id", id);
            $('.workExModal').modal('show');
        }
        // }
    }




    let selectedTrainingId = null;

    function prerequisiteCourse(trainingId, el) {
        selectedTrainingId = trainingId;
        el = el;
        // $('#nominationModal').modal('hide');
        const msg = el.getAttribute('data-msg') || "Have you completed pre-requisite courses?";
        document.getElementById('prerequisiteModalMsg').innerText = msg;

        // Show modal (Bootstrap 4 with jQuery)
        $('#prerequisiteModal').modal('show');

        // Detach previous click handler and attach new one
        $('#modalYesBtn').off('click').on('click', function() {
            $('#prerequisiteModal').modal('hide');
            checkNomination(selectedTrainingId, el)
            // submitRegistrationForm(selectedTrainingId);
        });
    }

    $(document).ready(function() {
        $(document).on('click', '#modalNoBtn', function(event) {
            event.preventDefault();

            $('#modalYesBtn').hide();
            $('#modalNoBtn').hide();

            const msgElem = document.getElementById('prerequisiteModalMsg');
            const oldMessage = msgElem.textContent;
            const oldColor = msgElem.style.color || 'black';

            // const shouldShowMessage = Math.random() < 0.5;
            // if (shouldShowMessage) {
            msgElem.textContent = 'Not registered, Please complete pre-requisite courses and register again.';
            msgElem.style.color = 'blue';
            msgElem.style.fontSize = '15px';
            const $this = $(this);
            $this.prop('disabled', true);

            setTimeout(() => {
                $('#prerequisiteModal').modal('hide');
                $this.prop('disabled', false);

                // Restore original message and color
                msgElem.textContent = oldMessage;
                msgElem.style.color = oldColor;

                $('#modalYesBtn').show();
                $('#modalNoBtn').show();

                document.activeElement.blur();
            }, 5000);

            // } else {
            //   $('#prerequisiteModal').modal('hide');
            //   $('#modalYesBtn').show();
            //   $('#modalNoBtn').show();
            //   document.activeElement.blur();
            // }
        });
    });
    // function submitRegistrationForm(trainingId) {
    //     // Create form element

    //     let form = document.createElement('form');
    //     var APP_URL = {!! json_encode(url('/')) !!};
    //     var url = APP_URL+'/user/nominateprerequisite?trainings='+trainingId;
    //     form.method = 'GET';
    //     form.action = url; // Change this to your actual route

    //     // CSRF Token
    //     let csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    //     let csrfInput = document.createElement('input');
    //     csrfInput.type = 'hidden';
    //     csrfInput.name = '_token';
    //     csrfInput.value = csrfToken;
    //     form.appendChild(csrfInput);

    //     // Training ID
    //     let idInput = document.createElement('input');
    //     idInput.type = 'hidden';
    //     idInput.name = 'trainings';
    //     idInput.value = trainingId;
    //     form.appendChild(idInput);
    //     document.body.appendChild(form);
    //     form.submit();
    // }
</script>

<script>
    $(function() { //<-- wrapped here
        $('.restrictInput').on('input', function() {
            this.value = this.value.replace(/[^a-zA-Z0-9()-:-\s]/g, ''); //<-- replace all other than given set of values
        });
        $(document).on('textarea', '.restrictText', function() {
            this.value = this.value.replace(/[^a-zA-Z0-9()-:-\s]/g, ''); //<-- replace all other than given set of values
        });
        $('.number').on('input', function() {
            this.value = this.value.replace(/[^a-zA-Z0-9]/g, ''); //<-- replace all other than given set of values
        });
    });

    function sanitizeTextarea(element) {
        element.value = element.value.replace(/[^a-zA-Z0-9(),.:-\s]/g, '');
    }


    $('#workex_text_content').on('input', function() {
        var maxlimit = 500;
        var minlimit = 50;
        var val = $(this).val().length;
        $(this).closest('.col-12').find('.character-counter').html(val + '/' + maxlimit);
    });

    document.getElementById('imageUpload').addEventListener('change', function(event) {
        const allowedTypes = ['image/jpeg', 'image/png'];
        const files = event.target.files;
        for (let i = 0; i < files.length; i++) {
            if (!allowedTypes.includes(files[i].type)) {
                alert('Only JPG and PNG files are allowed.');
                event.target.value = ''; // Clear the input
                break;
            }
        }
    });
</script>
@endpush