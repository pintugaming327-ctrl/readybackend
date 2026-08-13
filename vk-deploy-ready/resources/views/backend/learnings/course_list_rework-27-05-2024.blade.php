@extends('backend.layouts.app')
@section('title', __('Course List').' | '.app_name())

@push('after-styles')
    <style>
        .progress {
            background-color: #b6b9bb;
            height: 2em;
            font-weight: bold;
            font-size: 0.8rem;
            text-align: center; 
        }

        body,li,a,h6,span,h4{
          font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        .notice {
          background-color: #DA2D29;
          color: white;
        }
        .table.lessonTable {
          margin-bottom: 0px;
          background-color: white;
        }
        .modal > .modal-lg {
          max-width: 50%;
          margin-top: 20px;
        }
        .table.lessonTable tr td {
          
	        padding: 0.3rem;

        }
        .table.table-striped.table-bordered.subtab {
            padding: 0px;
            margin-bottom: 0px;
            background-color: white;
            display: inline-table;

        }
        td.subtable {
            padding: 0px;
        }
        .form-check-input.unregMDP {
            position: unset;
        }
        .form-check-input.unregWA {
            position: unset;
        }
        .red {
	    background-color: #FBEEEE !important;
        }
        .white {
	    background-color: #fff !important;
        }
        tr:nth-child(2n+1) td.table-rows{
            background-color: #FBEEEE !important;
        } 
        tr:nth-child(2n) td.table-rows{
            background-color: #fff !important;
        }
        .form-check .unreg:checked{
        background-color:black !important;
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
        .form-check-input {
            height: 25px !important;
            width: 25px !important;
        }
        .ui-widget.ui-widget-content {
	    border: none !important;
        }
        .ui-corner-all, .ui-corner-top, .ui-corner-right, .ui-corner-tr {
	        border-top-right-radius: 0px;
        }
        .ui-corner-all, .ui-corner-top, .ui-corner-left, .ui-corner-tl {
            border-top-left-radius: 0px;
        }
        .ui-corner-all, .ui-corner-bottom, .ui-corner-right, .ui-corner-br {
            border-bottom-right-radius: 0px;
        }
        .ui-corner-all, .ui-corner-bottom, .ui-corner-left, .ui-corner-bl {
            border-bottom-left-radius: 0px;
        }
        ul li.ui-tabs-tab {
	        border-top-right-radius: 3px;
	        border-top-left-radius: 3px;
        }
        select.form-control,select.form-control:focus {
	        color: inherit;
        }
    </style>
@endpush
@section('content')
<body>
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline mb-4">Course List</h3>
        @if(Session::has('message'))
        <div class="alert {{ Session::get('alert-class') }}" role="alert">
            {{ Session::get('message') }}
        </div>
        @endif
    </div>
  
    <div class="years p-0 mx-0 mt-4">
        <ul>
            @foreach ($years as $year)
            <li><a href="#{{$year}}">{{$year}}</a></li>
            @endforeach
        </ul>
        @foreach ($years as $year)
        <div class="years p-0 m-0" id="{{$year}}">
            <div class="tracks p-0 m-0">
                <ul class="m-0">
                    @if(isset($tdpMandatoryCourses[$year]) || isset($tdpWorkAreaMandatoryCourses[$year]))
                        <li><a href="#tdp_{{$year}}">TDP</a></li>
                    @endif
                    @if (!empty($mdpMandatoryCourses[$year]))
                        <li><a href="#mdp_{{$year}}">MDP</a></li>
                    @endif
                </ul>
                <div class="tabContainer">
                    @if(isset($tdpMandatoryCourses[$year]) || isset($tdpWorkAreaMandatoryCourses[$year]))
                        <div id="tdp_{{$year}}"  class="tabtrackContent p-0 m-0">
                            <div class="category p-0 m-0">
                                <ul class="m-0">
                                    @if(isset($tdpMandatoryCourses[$year]))
                                        <li><a href="#mandatory">Register for TDP Mandatory Courses</a></li>
                                    @endif
                                    @if(isset($tdpWorkAreaMandatoryCourses[$year]) || isset($tdpWorkAreaMandatoryCourses2021))
                                        <li><a href="#workarea">Register for courses as per Work Area (Mandatory Upto Scientist-E)</a></li>
                                    @endif
                                </ul>
                                @if(isset($tdpMandatoryCourses[$year]))
                                <div id="mandatory"  class="tabtrackContent m-0">
                                    <div class="card">
                                        <div class="card-body px-4 pt-2">
                                            <div style="display: flex;">
                                                <h4>List of Mandatory Courses Under TDP (Mandatory Upto Scientist-F)</h4>
                                                <button class="btn btn-primary float-right ml-auto" >
                                                    <a href="{{asset('course_list/mandatory_courses_'.$year.'.pdf')}}"  style="text-decoration:none; color: white;" download="TDP Mandatory Courses {{$year}}" class="dnldbtn">
                                                        <i class="fas fa-download"></i>  Download Courses List PDF
                                                    </a>
                                                </button>
                                            </div>
                                            <table class="table table-striped table-bordered mandatoryCourses" id="mandatoryTable" style="margin-top: 20px; font-size:13px;">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 8%;">S.no</th>
                                                        <th style="width: 15%;">Name</th>
                                                        <th style="width: 10%;">Difficulty Level</th>
                                                        <th style="width: 40%;">Lessons</th>
                                                        <th style="width: 15%;">Duration (in minutes)</th>
                                                        <th>Allocated in Year</th>
                                                        <th >Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <form action="{{route('admin.mandatory.enroll')}}" method="post" id="mandatoryCourseCheck{{$year}}" autocomplete="off">
                                                        @csrf
                                                            @foreach ($tdpMandatoryCourses[$year] as $manCourse)
                                                            <tr>
                                                                <td>{{$loop->iteration}}.</td>
                                                                <td class="getCourseName">{{$manCourse->display_title}}</td>
                                                                <td class="getCourseDiff">{{$manCourse->difficulty->name}}</td>
                                                                <td class="p-0">
                                                                    <table class="table lessonTable border-0 w-100">
                                                                        @foreach ($manCourse->course_model->publishedLessons as $lesson)
                                                                            <tr>
                                                                                @if ($loop->first)
                                                                                    <td class="border-right-0 border-left-0 border-top-0">{{$lesson->title}}</td>
                                                                                @elseif ($loop->last)
                                                                                    <td class="border-right-0 border-left-0 border-bottom-0">{{$lesson->title}}</td>
                                                                                @else
                                                                                    <td class="border-right-0 border-left-0">{{$lesson->title}}</td>
                                                                                @endif
                                                                            </tr>
                                                                        @endforeach
                                                                    </table>
                                                                </td>
                                                                <td class="getCourseDura">{{$manCourse->duration}}</td>
                                                                <td>{{ isset($allocated_courses[$manCourse->course_model->id]) ? $allocated_courses[$manCourse->course_model->id]->allocated_year : '-' }}</td>
                                                                <td>
                                                                    @if( isset($allocated_courses[$manCourse->course_model->id]) )
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" name="courseList[]" type="checkbox" value="{{$manCourse->id}}" checked disabled>
                                                                    </div>
                                                                    @else
                                                                    <div class="form-check">
                                                                        <input class="form-check-input unreg" name="courseList[]" type="checkbox" value="{{$manCourse->id}}">
                                                                    </div>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                    </form>
                                                </tbody>
                                            </table>
                                            <h4 style="font-weight: bold;">Note : You have to complete any 4 courses out of {{count($tdpMandatoryCourses[$year])}} Mandatory Courses (for year {{$year}})</h4>
                                            <button type="button"  data-toggle="modal" data-target="#CourseModal" class="btn btn-primary float-right mandatoryTdp" style="width: 15%;font-size: large;">Self Enroll</button>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                @if(isset($tdpWorkAreaMandatoryCourses[$year]) || isset($tdpWorkAreaMandatoryCourses2021[2021]))
                                <div id="workarea"  class="tabtrackContent m-0">
                                    <div class="card">
                                        <div class="card-title">
                                        </div>
                                        <div class="card-body" style="padding-left: 3%;padding-right: 3%;padding-top: 1%;">
                                            <div style="display: flex;">
                                                <h4>Courses as per work area of Officers (Mandatory Upto Scientist-E)</h4>
                                                <button class="btn btn-primary float-right ml-auto">
                                                    <a href="{{asset('course_list/tdp_mandatory_as_per_work_area_'.$year.'.pdf')}}"  style="text-decoration:none; color: white;" download="TDP Mandatory Courses as per Work-Area {{$year}}" class="dnldbtn">
                                                        <i class="fas fa-download"></i>  Download Courses List PDF
                                                    </a>
                                                </button>
                                            </div>
                                            @if ($year == 2021)
                                                <table class="table table-striped table-bordered workareaCourses" data-for-year="{{$year}}" id="workareaTable{{$year}}" style="margin-top: 20px; font-size:13px;">
                                                    <thead>
                                                    <tr>
                                                        <th>S.no</th>
                                                        <th style="width: 15%;">Field</th>
                                                        <th style="width: 15%;">Category</th>
                                                        <th style="width: 35%;">Courses</th>
                                                        <th>Validity for Year</th>
                                                        <th>Completed in Year</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                        <form action="{{route('admin.mandatory.enroll')}}" method="post" id="workareaCourseCheck{{$year}}" autocomplete="off">
                                                        @csrf
                                                            @foreach ($tdpWorkAreaMandatoryCourses2021[$year] as $WAKey => $workArea)
                                                                @foreach ($workArea as $catKey => $category)
                                                                    @foreach ($category as $courses)
                                                                        <tr>
                                                                            @if ($loop->parent->first && $loop->first)
                                                                                <td class="text-center align-middle work-area-sno parent-rowspan" rowspan="{{$workArea->flatten(1)->count()}}">
                                                                                    {{$loop->parent->parent->iteration}}.
                                                                                </td> 
                                                                                <td class="text-center align-middle work-area parent-rowspan" rowspan="{{$workArea->flatten(1)->count()}}">
                                                                                    {{$courses->first()->category->name}}
                                                                                </td> 
                                                                            @endif
                                                                            @if ($loop->first)
                                                                                <td class="text-center align-middle work-area-category child-rowspan" rowspan="{{$category->count()}}">
                                                                                    Category&nbsp;{{$courses->first()->category_grouping}}
                                                                                </td> 
                                                                            @endif
                                                                            @if ($courses->count() > 1)
                                                                            <td class="table-rows">
                                                                                <select class="form-control form-select alternates" name="test" id="">
                                                                                    @if (!empty($courses->first()->alternates_title))
                                                                                        <option value="">Select {{$courses->first()->alternates_title->title}} Courses</option>
                                                                                    @else
                                                                                        <option value="">Select a Course</option>
                                                                                    @endif
                                                                                    @foreach ($courses as $course)
                                                                                        <option value="{{$course->id}}" 
                                                                                            data-year = "{{$year}}"
                                                                                            data-validity_year="@php
                                                                                                                    if($course->courses->count() > 1 || !isset($allocated_courses[$course->course_model->id])){
                                                                                                                        echo "-";
                                                                                                                    }else {
                                                                                                                        echo $allocated_courses[$course->course_model->id]->validity_year;
                                                                                                                    }
                                                                                                                @endphp"
                                                                                            data-completed_year="@php
                                                                                                                    if($course->courses->count() > 1 || !isset($completed_courses[$course->course_model->id])){
                                                                                                                        echo "-";
                                                                                                                    }else {
                                                                                                                        echo $completed_courses[$course->course_model->id]->completed_year;
                                                                                                                    }
                                                                                                                @endphp"@php
                                                                                                            if($course->courses->count() == 1 && isset($completed_courses[$course->course_model->id])){
                                                                                                                echo ($completed_courses[$course->course_model->id]->completed_year != 2021 ? "" : "disabled");
                                                                                                            }
                                                                                                            @endphp>{{$course->display_title}}</option>
                                                                                    @endforeach
                                                                                </select>
                                                                                <div class="errorBox text-danger" tabindex="1" style="display: none;"></div>
                                                                            </td>
                                                                            <td class="alottedYr table-rows">-</td>
                                                                            <td class="completedYR table-rows">-</td>
                                                                            <td class="table-rows">
                                                                                <input type="checkbox" name="courseList[]" data-workArea="{{$courses[0]->category->name}}" value="" class="form-check-input position-relative m-0 unregWA2021" data-type="{{$WAKey}}" data-cat="{{$catKey}}">
                                                                            </td>
                                                                            @else
                                                                            <td class="table-rows">{{$courses[0]->display_title}}
                                                                                <div class="errorBox text-danger" tabindex="1" style="display: none;"></div>
                                                                            </td>
                                                                            <td class="alottedYr table-rows">
                                                                                @php
                                                                                    if($courses[0]->courses->count() > 1 || !isset($allocated_courses[$courses[0]->course_model->id])){
                                                                                        echo "-";
                                                                                    }else {
                                                                                        echo $allocated_courses[$courses[0]->course_model->id]->validity_year;
                                                                                    }
                                                                                @endphp
                                                                            </td>
                                                                            <td class="completedYR table-rows">    
                                                                                @php
                                                                                    if($courses[0]->courses->count() > 1 || !isset($completed_courses[$courses[0]->course_model->id])){
                                                                                        echo "-";
                                                                                    }else {
                                                                                        echo $completed_courses[$courses[0]->course_model->id]->completed_year;
                                                                                    }
                                                                                @endphp
                                                                            </td>
                                                                            <td class="table-rows">
                                                                                @php
                                                                                    if($courses[0]->courses->count() > 1 || !isset($completed_courses[$courses[0]->course_model->id]) || $completed_courses[$courses[0]->course_model->id]->completed_year == $year){
                                                                                        echo '<input type="checkbox" name="courseList[]" value="'.$courses[0]->id.'" class="form-check-input position-relative m-0 unregWA2021" data-type="'.$WAKey.'" data-cat="'.$catKey.'" data-coursename="'.$courses[0]->display_title.'" data-workArea="'.$courses[0]->category->name.'">';
                                                                                    }else {
                                                                                        echo '<input type="checkbox" value="'.$courses[0]->id.'" class="form-check-input position-relative m-0" checked disabled data-type="'.$WAKey.'" data-cat="'.$catKey.'">';
                                                                                    }
                                                                                @endphp
                                                                            </td>
                                                                            @endif
                                                                        </tr>
                                                                    @endforeach
                                                                @endforeach
                                                            @endforeach
                                                        </form>
                                                    </tbody>
                                                </table>
                                                <button id="waButton{{$year}}" type="button" data-form="workareaCourseCheck{{$year}}" class="btn btn-primary float-right mandatoryWA2021" style="width: 15%;font-size: large;">Self Enroll</button>
                                            @else
                                            <table class="table table-striped table-bordered workareaCourses" data-for-year="{{$year}}" id="workareaTable{{$year}}" style="margin-top: 20px; font-size:13px;">
                                                <thead>
                                                <tr>
                                                    <th>S.no</th>
                                                    <th style="width: 15%;">Field</th>
                                                    <th style="width: 35%;">Courses</th>
                                                    <th>Duration(in Mins)</th>
                                                    <th>Validity for Year</th>
                                                    <th>Completed in Year</th>
                                                    <th>Action</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                    <form action="{{route('admin.mandatory.enroll')}}" method="post" id="workareaCourseCheck{{$year}}" autocomplete="off">
                                                    @csrf
                                                        @foreach ($tdpWorkAreaMandatoryCourses[$year] as $workArea)
                                                            @foreach ($workArea as $courses)
                                                                <tr>
                                                                    @if ($loop->first)
                                                                        <td class="text-center align-middle parent-rowspan" rowspan="{{$workArea->count()}}">{{$loop->parent->iteration}}.</td>
                                                                        <td class="text-center align-middle work-area parent-rowspan" rowspan="{{$workArea->count()}}">{{$courses[0]->category->name}}</td>
                                                                    @endif
                                                                    @if ($courses->count() > 1)
                                                                        <td class="table-rows">
                                                                            <select class="form-control form-select alternates auto-select" name="test" id="">
                                                                                @if (!empty($courses->first()->alternates_title))
                                                                                    <option value="">Select {{$courses->first()->alternates_title->title}} Courses</option>
                                                                                @else
                                                                                    <option value="">Select a Course</option>
                                                                                @endif

                                                                                @foreach ($courses as $course)
                                                                                    <option value="{{$course->id}}" 
                                                                                        data-duration="{{$course->duration}}" 
                                                                                        data-year = "{{$year}}"
                                                                                        data-validity_year="@php
                                                                                                            if($course->courses->count() > 1 || !isset($allocated_courses[$course->course_model->id])){
                                                                                                                echo "-";
                                                                                                            }else {
                                                                                                                echo $allocated_courses[$course->course_model->id]->validity_year;
                                                                                                            }
                                                                                                            @endphp"
                                                                                        data-completed_year="@php
                                                                                                            if($course->courses->count() > 1 || !isset($completed_courses[$course->course_model->id])){
                                                                                                                echo "-";
                                                                                                            }else {
                                                                                                                echo $completed_courses[$course->course_model->id]->completed_year;
                                                                                                            }
                                                                                                            @endphp"
                                                                                        data-duration="{{isset($course->duration) ? $course->duration : "-"}}">{{$course->display_title}}</option>
                                                                                @endforeach
                                                                            </select>
                                                                            <div class="errorBox text-danger" tabindex="1" style="display: none;"></div>
                                                                        </td>
                                                                        <td class="courseDur table-rows">-</td>
                                                                        <td class="alottedYr table-rows">-</td>
                                                                        <td class="completedYR table-rows">-</td>
                                                                        <td class="table-rows">
                                                                            <input type="checkbox" value="" data-workArea="{{$courses[0]->category->name}}" name="courseList[]" class="form-check-input position-relative m-0 unregWA">
                                                                        </td>
                                                                    @else
                                                                        <td class="table-rows">{{$courses[0]->display_title}}
                                                                            {{-- Course Name --}}
                                                                            <div class="errorBox text-danger" tabindex="1" style="display: none;"></div>
                                                                        </td>
                                                                        <td class="courseDur table-rows">{{ isset($courses[0]->duration) ? $courses[0]->duration : '-'}}</td>
                                                                        <td class="alottedYr table-rows">
                                                                            {{-- Alotted Year --}}
                                                                            @php
                                                                                if($courses[0]->courses->count() > 1 || !isset($allocated_courses[$courses[0]->course_model->id])){
                                                                                    echo "-";
                                                                                }else {
                                                                                    echo $allocated_courses[$courses[0]->course_model->id]->validity_year;
                                                                                }
                                                                            @endphp
                                                                        </td>
                                                                        <td class="completedYR table-rows">
                                                                            {{-- Completed Year --}}
                                                                            @php
                                                                                if($courses[0]->courses->count() > 1 || !isset($completed_courses[$courses[0]->course_model->id])){
                                                                                    echo "-";
                                                                                }else {
                                                                                    echo $completed_courses[$courses[0]->course_model->id]->completed_year;
                                                                                }
                                                                            @endphp                                                                        
                                                                        </td>
                                                                        <td class="table-rows">
                                                                            {{-- Checkbox --}}
                                                                            @php
                                                                                if($courses[0]->courses->count() > 1 || !isset($completed_courses[$courses[0]->course_model->id]) || $completed_courses[$courses[0]->course_model->id]->completed_year == $year){
                                                                                    echo '<input type="checkbox" name="courseList[]" value="'.$courses[0]->id.'" class="form-check-input position-relative m-0 unregWA" data-coursename="'.$courses[0]->display_title.'" data-workArea="'.$courses[0]->category->name.'">';
                                                                                }else {
                                                                                    echo '<input type="checkbox" value="'.$courses[0]->id.'" class="form-check-input position-relative m-0" checked disabled>';
                                                                                }
                                                                            @endphp
                                                                        </td>
                                                                    @endif
                                                                </tr>
                                                            @endforeach
                                                        @endforeach
                                                    </form>
                                                </tbody>
                                            </table>
                                            <h4 style="font-weight: bold;">Note : Officer has to opt any 5 courses out of 29 mandatory Courses  (for year {{$year}})</h4>
                                            <button id="waButton{{$year}}" type="button" data-form="workareaCourseCheck{{$year}}" class="btn btn-primary float-right mandatoryWA" style="width: 15%;font-size: large;">Self Enroll</button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    @endif
                    @if(!empty($mdpMandatoryCourses[$year]))
                        @if($year == 2021)
                        <div id="mdp_{{$year}}"  class="tabtrackContent">
                            <div class="card">
                                <div class="card-body" style="padding-left: 3%;padding-right: 3%;padding-top: 1%;">
                                    <div style="display: flex;">
                                        <h4>List of Mandatory Courses Under MDP</h4>
                                        <button class="btn btn-primary float-right" style="margin-left:auto;">
                                            <a href="{{asset('course_list/mdp_mandatory_courses_'.$year.'.pdf')}}"  style="text-decoration:none; color: white;" download="mdp_mandatory_courses_2021" class="dnldbtn">
                                                <i class="fas fa-download"></i>  Download Courses List PDF
                                            </a>
                                        </button>
                                    </div>
                                    <table class="table table-striped table-bordered MDPcourses" id="mdpTable" style="margin-top: 20px; font-size:13px;">
                                        <thead>
                                            <tr>
                                                <th>Level</th>
                                                <th>Category</th>
                                                <th>Courses</th>
                                                <th>Duration (in minutes)</th>
                                                <th>Allocated in Year</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <form action="{{route('admin.mandatory.enroll')}}" method="post" id="mdpCourseCheck{{$year}}" autocomplete="off">
                                                @csrf
                                                @foreach ($mdpMandatoryCourses[$year] as $designation => $category)
                                                    @if(in_array(auth()->user()->userDetails->designation_id,$category->first()->first()->designations_array))
                                                        @foreach ($category as $courses)
                                                            @foreach ($courses as $course)
                                                            @php
                                                                $desigArr = $course->designations_array;
                                                                $firstDesig = reset($desigArr);
                                                                $lastDesig = end($desigArr);
                                                            @endphp
                                                            <tr>
                                                                @if ($loop->parent->first && $loop->first)
                                                                    <td class="text-center align-middle parent-rowspan" rowspan="{{$category->flatten()->count()}}">
                                                                    
                                                                        @if (count($course->designations_array) == 1)
                                                                            {{$course->alotted_for_designations->first()->designation}}
                                                                        @else
                                                                            {{$course->alotted_for_designations->where('id',$firstDesig)->first()->designation}}
                                                                            <br>
                                                                            to
                                                                            <br>
                                                                            {{$course->alotted_for_designations->where('id',$lastDesig)->first()->designation}} 
                                                                        @endif
                                                                    </td> 
                                                                @endif
                                                                @if ($loop->first)
                                                                    <td class="getCourseCatMDP child-rowspan" rowspan="{{$courses->count()}}">{{$course->category->name}}</td> 
                                                                @endif
                                                                <td class="getCourseNameMDP table-rows">{{$course->courses[0]->title}}</td>
                                                                <td class="getCourseDuraMDP table-rows">{{$course->duration}}</td>
                                                                <td class="table-rows">{{ isset($allocated_courses[$course->courses[0]->id]) ? $allocated_courses[$course->courses[0]->id]->allocated_year : '-' }}</td>
                                                                <td class="table-rows">
                                                                    @if( isset($allocated_courses[$course->courses[0]->id]) )
                                                                    <div class="form-check">
                                                                        <input class="form-check-input m-0 position-relative" name="courseList[]" type="checkbox" value="{{$course->id}}" checked disabled>
                                                                    </div>
                                                                    @else
                                                                    <div class="form-check">
                                                                        <input class="form-check-input m-0 position-relative unregMDP" name="courseList[]" data-category="{{$course->category->name}}" type="checkbox" value="{{$course->id}}">
                                                                    </div>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                        @endforeach
                                                    @endif
                                                @endforeach
                                            </form>
                                        </tbody>
                                    </table>
                                    <h4 style="font-weight: bold;">Note : You have to complete all these Courses (for year 2021)</h4>
                                    <button type="button" class="btn btn-primary float-right mandatoryMdp" data-toggle="modal" data-target="#CourseModal" style="width: 15%;font-size: large;" >Self Enroll</button>
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($year == 2023)
                            <div id="mdp_{{$year}}"  class="tabtrackContent">
                                <div class="tabtrackContent">
                                    <div class="card" style="padding-left: 3%;padding-right: 3%;padding-top: 1%;">
                                        <div class="card-title">
                                            <h3></h3>
                                        </div>
                                        <div class="card-body" style="padding-left: 3%;padding-right: 3%;padding-top: 1%;">
                                            <div style="display: flex;">
                                                <h4>List of Mandatory Courses Under MDP</h4>
                                                <button class="btn btn-primary float-right" style="margin-left:auto;">
                                                    <a href="{{asset('course_list/mdp_mandatory_courses_'.$year.'.pdf')}}"  style="text-decoration:none; color: white;" download="mdp_mandatory_courses_{{$year}}" class="dnldbtn">
                                                        <i class="fas fa-download"></i>  Download Courses List PDF
                                                    </a>
                                                </button>
                                            </div>
                                            @if (auth()->user()->userDetails->designation_id == 9)
                                                <h4 class="my-4 font-weight-bold">Note : For Scientist-G Mandatory Courses are optional (for year 2023)</h4>
                                            @else
                                                <h4 class="my-4 font-weight-bold">Note : You have to complete all Mandatory Courses and {{ isset($count_of_selection_courses_2023) ? $count_of_selection_courses_2023 : 'No' }}&nbsp;Selection courses (for year 2023)</h4>
                                            @endif
                                            <form action="{{route('admin.mandatory.enroll')}}" method="post" id="mdpCourseCheck{{$year}}" autocomplete="off">
                                            @csrf
                                            <div class="d-flex mt-4 fs-4">
                                                <h5>Part I. Mandatory Courses</h3>
                                            </div>
                                            <table class="table table-striped table-bordered MDPcoursesMandatory2023" style="margin-top: 10px; font-size:13px;">
                                                <thead>
                                                    <tr>
                                                        <th>Level</th>
                                                        <th>Category</th>
                                                        <th>Courses</th>
                                                        <th>Duration (in minutes)</th>
                                                        <th>Allocated in Year</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($mdpMandatoryCourses[$year] as $designation => $category)
                                                        @if(in_array(auth()->user()->userDetails->designation_id,$category->first()->first()->designations_array) || auth()->user()->userDetails->designation_id == 9)
                                                            @foreach ($category as $courses)
                                                                @foreach ($courses as $course)
                                                                @php
                                                                    $desigArr = $course->designations_array;
                                                                    $firstDesig = reset($desigArr);
                                                                    $lastDesig = end($desigArr);
                                                                @endphp
                                                                <tr>
                                                                    @if ($loop->parent->first && $loop->first)
                                                                        <td class="text-center align-middle parent-rowspan" rowspan="{{$category->flatten()->count()}}">
                                                                        
                                                                            @if (count($course->designations_array) == 1)
                                                                                {{$course->alotted_for_designations->first()->designation}}
                                                                            @else
                                                                                {{$course->alotted_for_designations->where('id',$firstDesig)->first()->designation}}
                                                                                <br>
                                                                                to
                                                                                <br>
                                                                                {{$course->alotted_for_designations->where('id',$lastDesig)->first()->designation}} 
                                                                            @endif
                                                                        </td> 
                                                                    @endif
                                                                    @if ($loop->first)
                                                                        <td class="getCourseCatMDP child-rowspan" rowspan="{{$courses->count()}}">{{$course->category->name}}</td> 
                                                                    @endif
                                                                    <td class="getCourseNameMDP table-rows">{{$course->courses[0]->title}}</td>
                                                                    <td class="getCourseDuraMDP table-rows">{{$course->duration}}</td>
                                                                    <td class="table-rows">{{ isset($allocated_courses[$course->courses[0]->id]) ? $allocated_courses[$course->courses[0]->id]->allocated_year : '-' }}</td>
                                                                    <td class="table-rows">
                                                                        @if( isset($allocated_courses[$course->courses[0]->id]) )
                                                                        <div class="form-check">
                                                                            <input class="form-check-input m-0 position-relative" name="courseList[]" type="checkbox" value="{{$course->id}}" checked disabled>
                                                                        </div>
                                                                        @else
                                                                        <div class="form-check">
                                                                            <input class="form-check-input m-0 position-relative unregMDP" name="courseList[]" data-category="{{$course->category->name}}" type="checkbox" value="{{$course->id}}">
                                                                        </div>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                                @endforeach
                                                            @endforeach
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                            </table>
                                            @if (isset($count_of_selection_courses_2023) || auth()->user()->userDetails->designation_id == 9)    
                                                <div class="d-flex mt-3 fs-4">
                                                    <h5>Part II. Courses for Selection</h3>
                                                </div>
                                                <table class="table table-striped table-bordered MDPcoursesSelected2023" style="margin-top: 10px; font-size:13px;">
                                                    <thead>
                                                        <tr>
                                                            <th>Level</th>
                                                            <th>Category</th>
                                                            <th>Courses</th>
                                                            <th>Duration (in minutes)</th>
                                                            <th>Allocated in Year</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                            @foreach ($mdpSelectionCourses[$year] as $designation => $category)
                                                                @if(in_array( auth()->user()->userDetails->designation_id, $category->first()->first()->designations_array ) || auth()->user()->userDetails->designation_id == 9)
                                                                    @foreach ($category as $courses)
                                                                        @foreach ($courses as $course)
                                                                        @php
                                                                            $desigArr = $course->designations_array;
                                                                            $firstDesig = reset($desigArr);
                                                                            $lastDesig = end($desigArr);
                                                                        @endphp
                                                                        <tr>
                                                                            @if ($loop->parent->first && $loop->first)
                                                                                <td class="text-center align-middle parent-rowspan" rowspan="{{$category->flatten()->count()}}">
                                                                                
                                                                                    @if (count($course->designations_array) == 1)
                                                                                        {{$course->alotted_for_designations->first()->designation}}
                                                                                    @else
                                                                                        {{$course->alotted_for_designations->where('id',$firstDesig)->first()->designation}}
                                                                                        <br>
                                                                                        to
                                                                                        <br>
                                                                                        {{$course->alotted_for_designations->where('id',$lastDesig)->first()->designation}} 
                                                                                    @endif
                                                                                </td> 
                                                                            @endif
                                                                            @if ($loop->first)
                                                                                <td class="getCourseCatMDP child-rowspan" rowspan="{{$courses->count()}}">{{$course->category->name}}</td> 
                                                                            @endif
                                                                            <td class="getCourseNameMDP table-rows">{{$course->courses[0]->title}}</td>
                                                                            <td class="getCourseDuraMDP table-rows">{{$course->duration}}</td>
                                                                            <td class="table-rows">{{ isset($allocated_courses[$course->courses[0]->id]) ? $allocated_courses[$course->courses[0]->id]->allocated_year : '-' }}</td>
                                                                            <td class="table-rows">
                                                                                @if( isset($allocated_courses[$course->courses[0]->id]) )
                                                                                <div class="form-check">
                                                                                    <input class="form-check-input m-0 position-relative" name="courseList[]" type="checkbox" value="{{$course->id}}" checked disabled>
                                                                                </div>
                                                                                @else
                                                                                <div class="form-check">
                                                                                    <input class="form-check-input m-0 position-relative" name="courseList[]" data-category="{{$course->category->name}}" type="checkbox" value="{{$course->id}}">
                                                                                </div>
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                        @endforeach
                                                                    @endforeach
                                                                @endif
                                                            @endforeach
                                                    </tbody>
                                                </table>
                                            @endif
                                            </form>
                                            <button type="button" class="btn btn-primary float-right mandatoryMdp" data-toggle="modal" data-target="#CourseModal" style="width: 15%;font-size: large;" >Self Enroll</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <!-- MODALS -->
    
    <div class="modal fade bd-example-modal-lg" id="CourseModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
            <div class="modal-header" style="background-color: #DA2D29;">
                <h5 class="modal-title" id="exampleModalLongTitle" style="color: white;"> Selected Courses</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <h5>Do you Wish to Proceed:-</h5>   
                <br>
                <br>
                <table class="table table-striped table-bordered " id="selectedCoursesTable">
                <thead>
                    <tr>
                    <th>Course Name</th>
                    <th>Difficulty Level</th>
                    <th>Duration (in minutes)</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="Submit" class="btn btn-primary submitform" form="" onClick="processingLoader()">Enroll Courses</button>
            </div>
            </div>
        </div>
    </div>
</div>  
</body>
<script>
  	$( function() {
    	$( ".years" ).tabs({
            collapsible: true,                     
    	});
    	$( ".tracks" ).tabs({
            collapsible: true,                   
    	});
    	$( ".category" ).tabs({
      		collapsible: true,   
    	});
    	openParentTab();
  	});
	function openParentTab() {
  		locationHash = location.hash.substring( 1 );
		// Check if we have an location Hash
	  	if (locationHash) {
	    // Check if the location hash exsist.
	    var hash = jQuery('#'+locationHash);
			if (hash.length) {
		      	// Check of the location Hash is inside a tab.
		      	if (hash.closest(".tabContent").length) {
		        	// Grab the index number of the parent tab so we can activate it
		        	var tabNumber = hash.closest(".tabContent").index();
		        	jQuery(".tabs.fix").tabs({ active: tabNumber });
		        	// Not need but this puts the focus on the selected hash
		        	hash.get(0).scrollIntoView();
		        	setTimeout(function() {
		          		hash.get(0).scrollIntoView();
		        	}, 1000);
		      	}
		    }
	  	}
	}
{{-- selected*** functions are run before final Confirmation and are used to Update the tabes within modals --}}
    function selectedCourses(tableRows){
        var columns = [
            'Course Name',
            'Difficulty Level',
            'Duration (in minutes)',
        ];

        $("#CourseModal").find('table > thead').html("");
        var header = `<tr>`;
        $.each(columns,function(key,value){
            header += `<th>`+value+`</th>`;
        })
        header += `</tr>`;
        $("#selectedCoursesTable thead").append(header);
        $("#selectedCoursesTable tbody").html("");
        var courseName;
        var courseDifficulty;
        var courseDuration;
        var tbody = "";
        $(tableRows).each(function(){

            if($(this).find("input:checked:not(:disabled)").length != 0){

                courseName = $(this).find(".getCourseName").html();
                courseDifficulty = $(this).find(".getCourseDiff").html();
                courseDuration = $(this).find(".getCourseDura").html();
                tbody = '<tr><td>'+courseName+'</td><td>'+courseDifficulty+'</td><td>'+courseDuration+'</td></tr>';
                $(tbody).appendTo($("#selectedCoursesTable"));

            }
            
        });
        //set form to be submitted
        $('#CourseModal').find('.submitform').attr('form',$(tableRows).first().closest('table').find('form').attr('id'));

    }
    function selectedCoursesMDP(tableRows){
        var columns = [
            'Course Category',
            'Course Name',
            'Duration (in minutes)',
        ];

        $("#CourseModal").find('table > thead').html("");
        var header = `<tr>`;
        $.each(columns,function(key,value){
            header += `<th>`+value+`</th>`;
        })
        header += `</tr>`;
        $("#selectedCoursesTable thead").append(header);

        $("#selectedCoursesTable tbody").html("");
        var courseName;
        var courseCategory;
        var courseDuration;
        var courseCategoryCopy;
        var tbody = "";
        $(tableRows).each(function(){

            if($(this).find("input:checked:not(:disabled)").length != 0){

                courseName = $(this).find(".getCourseNameMDP").html();
                courseDuration = $(this).find(".getCourseDuraMDP").html();
                courseCategory = $(this).find("input:checked").attr("data-category");

                tbody = '<tr><td>'+courseCategory+'</td><td>'+courseName+'</td><td>'+courseDuration+'</td></tr>';

                $(tbody).appendTo($("#selectedCoursesTable"));
            }
        });
        if( $('#selectedCoursesTable tbody').find('tr').length > 0 ){
            $('#CourseModal').find('.submitform').attr('disabled',false);
        }else{ 
            $('#CourseModal').find('.submitform').attr('disabled',true);
        }
        $('#CourseModal').find('.submitform').attr('form',$(tableRows).first().closest('.card').find('form').attr('id'));
    }
    function selectedCoursesWA(tableRows){
        var columns = [
            'Work Area',
            'Course Name',
            'Duration (in minutes)',
        ];

        $("#CourseModal").find('table > thead').html("");
        var header = `<tr>`;
        $.each(columns,function(key,value){
            header += `<th>`+value+`</th>`;
        })
        header += `</tr>`;
        $("#selectedCoursesTable thead").append(header);

        $("#selectedCoursesTable tbody").html("");
        $(tableRows).each(function(){

            if($(this).find("input:checked:not(:disabled)").length != 0){

                field = $(this).find('input:checked').attr('data-workArea');
                courseName = $(this).find("input:checked").attr('data-coursename');
                courseDur = $(this).find(".courseDur").html();
                tbody = '<tr><td>'+field+'</td><td>'+courseName+'</td><td>'+courseDur+'</td></tr>';
                $(tbody).appendTo($("#selectedCoursesTable"));
            
            }

        });
        if( $('#selectedCoursesTable tbody').find('tr').length > 0 ){
            $('#CourseModal').find('.submitform').attr('disabled',false);
        }else{ 
            $('#CourseModal').find('.submitform').attr('disabled',true);
        }
        $('#CourseModal').find('.submitform').attr('form',$(tableRows).first().closest('table').find('form').attr('id'));

        $('#CourseModal').modal('show');
        
    }
    function selectedCoursesWA2021(tableRows){
        var columns = [
            'Work Area',
            'Category',
            'Course Title',
        ];

        $("#CourseModal").find('table > thead').html("");
        var header = `<tr>`;
        $.each(columns,function(key,value){
            header += `<th>`+value+`</th>`;
        })
        header += `</tr>`;
        $("#selectedCoursesTable thead").append(header);

        $("#selectedCoursesTableWA > tbody").html("");
        $(tableRows).each(function(){
            if($(this).find("input:checked:not(:disabled)").length != 0){

                field = $(this).find('input:checked').attr('data-workArea');
                courseName = $(this).find("input:checked").attr('data-coursename');
                courseCat = $(this).find("input:checked").attr('data-cat');
                tbody = '<tr><td>'+field+'</td><td>Category '+courseCat+'</td><td>'+courseName+'</td></tr>';
                $(tbody).appendTo($("#selectedCoursesTable"));

            }

        });

        $('#CourseModal').find('.submitform').attr('form',$(tableRows).first().closest('table').find('form').attr('id'));

        $('#CourseModal').modal('show');

    }
    {{-- Validation functions are to separate validation logic --}}
    function validate2021MandatoryCourses(table){
        /* Validation Logic specific to 2021 courses */

        var passes = 1;
        var counter = 0;
        var selected_courses = $(table).find('input:checked:not(:disabled)');
        var type = $(selected_courses).first().attr('data-type');
        var category2courses = $(table).find('input[type="checkbox"]').map(function(){
                if( $(this).attr('data-type') == type && $(this).attr('data-cat') == 2){
                    return this;
                }
            });
        var category1courses = $(table).find('input[type="checkbox"]').map(function(){
                if( $(this).attr('data-type') == type && $(this).attr('data-cat') == 1){
                    return this;
                }
            });

        /*
        * Condition 1: All Cat 2 Courses Must be Fresh Enrolls
        */
        $(category2courses).each(function(){
  
            if ( !$(this).is(':checked:not(:disabled)') ){
                passes = 0;

                $(this).closest('tr').find('.errorBox').html('* You have Enrolled this course in another year,please select a different work-area').show();

            }
        });
        /*
        * Condition 2: only 1 course selected from category 1, if exists
        */
        $(selected_courses).each(function(){
            
            if ( $(this).attr('data-cat') == 1 ){
                counter++;
            }
        });
        if(counter != 1 && category1courses.length != 0){

            passes = 0;
            var message;

            if (counter == 0){
                message = "* Please Select a category 1 course";
            }else{
                message = "* Only one category 1 course may be selected"
            }
            $(category1courses).each(function(){

                $(this).closest('tr').find('.errorBox').html(message).show();

            });

        }
        /*
        * Condition 3: Select (Alternates cannot be empty)
        */
        $(selected_courses).each(function(){
            if ($(this).val() == ""){
                passes = 0;
                $(this).closest('tr').find('.errorBox').html('* Please Select a course from the dropdown').show();
            }
        });

        if(passes == 0){
            $(table).find('.errorBox:visible').first().focus();
            var y = $(window).scrollTop();  
            $('.app-body').scrollTop(y-120);

            return false;
        }else{
            return true;
        }

    }
    function validateSelectedAlternates(table){
        var passes = 1;

        var selected_courses = $(table).find('input:checked:not(:disabled)');

        $(selected_courses).each(function(){
            if ($(this).val() == ""){
                passes = 0;
                $(this).closest('tr').find('.errorBox').html('* Please Select a course from the dropdown').show();
            }
        });

        if(passes == 0){

            $(table).find('.errorBox:visible').first().focus();
            var y = $('.app-body').scrollTop(); 
            $('.app-body').scrollTop(y-120);
     
            return false;
        }else{
            return true;
        }
    }
</script>
<script>
{{-- Checkbox Input Special behaviours are defined here --}}
    $(".unregMDP").change(function(){
        var checkboxes = $(this).closest('table').find('input[type="checkbox"]:not(:disabled)');
        $(this).is(':checked') ? checkboxes.prop('checked',true) : checkboxes.prop('checked',false);
    });
    $(".unregWA2021").click(function(){
        
        var type = $(this).attr('data-type');
        var cat = $(this).attr('data-cat');

        var all_checkboxes = $(this).closest('table').find('input[type="checkbox"]');
        
        var valid_checkboxes = all_checkboxes.map(function(){
            if($(this).attr('data-type') == type && !( $(this).is(':checked') && $(this).is(':disabled') )){
                return this;
            }
        });

        var valid_checkboxes1 = valid_checkboxes.map(function(){
            if( $(this).attr('data-cat') == 1 ){
                return this;
            }
        });
        
        var valid_checkboxes2 = valid_checkboxes.map(function(){
            if($(this).attr('data-cat') == 2 ){
                return this;
            }
        });

        if($(this).is(':checked')){
            if(cat == 1){
                
                $(valid_checkboxes1).prop('checked',false);
                $(all_checkboxes).prop('disabled',true);
                $(this).prop('checked',true);
                $(this).prop('disabled',false);

                $(valid_checkboxes2).prop('checked',true);
                $(valid_checkboxes2).prop('disabled',false);

            }else{
                $(all_checkboxes).prop('disabled',true);
                $(valid_checkboxes1).prop('disabled',false);
                $(valid_checkboxes2).prop('disabled',false);
                $(valid_checkboxes2).prop('checked',true);
            }
        }else{
                $(all_checkboxes).closest('table').find('.errorBox').hide();
                $(valid_checkboxes1).prop('checked',false);
                $(valid_checkboxes1).prop('disabled',false);
                $(valid_checkboxes2).prop('checked',false);
                $(all_checkboxes).each(function(){
                    if( !( $(this).is(':checked') && $(this).is(':disabled') ) )
                    {
                        $(this).prop('checked',false);
                        $(this).prop('disabled',false);

                    }
                });

            $(this).closest('table').find('select').val('');
        }

    });
    $(".auto-select").on('change',function(){
        if($(this).val() != ""){
            $(this).closest('tr').find('input[type="checkbox"]').prop('checked',true);
        }else{
            $(this).closest('tr').find('input[type="checkbox"]').prop('checked',false);
        }
    });
</script>
<script>
{{-- Form Submission Confirmation Behaviors Defined here --}}
    $('.mandatoryTdp').on('click',function(){
        var tableRows = $(this).closest('.card-body').find('table:first > tbody > tr');
        selectedCourses(tableRows);
    });
    $('.mandatoryMdp').on('click',function(){
        var tableRows = $(this).closest('.card-body').find("input:checked:not(:disabled)").closest('tr');
        selectedCoursesMDP(tableRows);
    });
    $('.mandatoryWA2021').on('click',function(){
        var table = $(this).closest('.card-body').find('table:first');
        var tableRows = $(this).closest('.card-body').find('table:first > tbody > tr');
        
        if ( validate2021MandatoryCourses(table) ){
            tableRows = $(this).closest('.card-body').find('table:first > tbody > tr').map(function(){
                if( $(this).find('input:checked:not(:disabled)').length != 0 ){
                    return this;
                }
            });
            selectedCoursesWA2021(tableRows);
        }
    });
    $('.mandatoryWA').on('click',function(){
        var tableRows = $(this).closest('.card-body').find('table:first > tbody > tr');
        if ( validateSelectedAlternates( $(this).closest('.card-body').find('table:first') ) ){
            selectedCoursesWA( tableRows );
        }
    });
</script>
<script>
{{-- Value Change and updation for Select fields (alternates) in the forms --}}
    $('.alternates').on('change',function(){

        var coursename = "";
        var completed_year = "-";
        var validity_year = "-";
        var duration = "-";
        var value = "";

        if($(this).find('option:selected').val() != ""){
            coursename = $(this).find('option:selected').html();
            completed_year = $(this).find('option:selected').attr('data-completed_year');
            validity_year = $(this).find('option:selected').attr('data-validity_year');
            duration = $(this).find('option:selected').attr('data-duration');
            value = $(this).val();

            $(this).closest('tr').find('.errorBox').hide();
        }

        $(this).closest('tr').find('input[type="checkbox"]').attr('data-coursename',coursename);
            
        $(this).closest('tr').find('input[type="checkbox"]').val(value);

        $(this).closest('tr').find('.completedYR').html(completed_year);

        $(this).closest('tr').find('.alottedYr').html(validity_year);

        $(this).closest('tr').find('.courseDur').html(duration);

    });
</script>
<script>
{{-- Fixing Table Colours--}}
    $('table:has(td[rowspan])').each(function(){

        $(this).find('tr:has(.parent-rowspan):odd').addClass('white');
        $(this).find('tr:has(.parent-rowspan):even').addClass('red');

        $(this).find('tr > .child-rowspan:odd').addClass('white');
        $(this).find('tr > .child-rowspan:even').addClass('red');

    });

</script>
<script>
    $(document).ready(function(){
        $('body').prepend('<div class="processing_bg" style="background-color: #0000004d;height: 100%;width: 100%;position: fixed;z-index: 2000;display: flex;justify-content: center;align-items: center;"><div class="card loading" style="align-items: center;justify-content: center;display: flex;flex-direction: column;max-width: min-content;"><div class="card-body" style="text-align: center;"><div class="loader"></div>Processing ...</div></div></div>');
        $('.processing_bg').hide();
    });
</script>
<script>
    function processingLoader(){
        $('.processing_bg').show();
    }
</script>
@endsection