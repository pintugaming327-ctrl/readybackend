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

        .ui-tabs .ui-tabs-nav li {
            padding: 1px;
            border-radius: 10px 0px 10px 0px;
            margin: 3px 5px 5px 5px;
        }
        .ui-state-active, .ui-widget-content .ui-state-active, .ui-widget-header .ui-state-active, a.ui-button:active, .ui-button:active, .ui-button.ui-state-active:hover {
            border: 2px solid #2096f3;
            background: #da2d29;
            font-weight: 700;
        }


    </style>
@endpush
@section('content')
<body>
    @php
      $designation_id = auth()->user()->userDetails->designation_id;
    @endphp
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline mb-4">List of Mandatory and Selective Courses</h3>
        @if(Session::has('message'))
        <div class="alert {{ Session::get('alert-class') }}" role="alert">
            {{ Session::get('message') }}
        </div>
        @endif
    </div>
  
    <div class="years p-0 mx-0 mt-4">
        <ul>
            @foreach ($years as $year)
            <li><a href="#{{$year}}">{{$year}} - {{ $lastTwoDigits = substr($year, -2)+1}}</a></li>
            @endforeach
        </ul>
        @foreach ($years as $year)
        <div class="years p-0 m-0" id="{{$year}}">
            <div class="tracks p-0 m-0">
                <ul class="m-0">
                    @if(isset($tdpMandatoryCourses[$year]) || isset($tdpWorkAreaMandatoryCourses[$year]))
                        <li><a href="#tdp_{{$year}}" style="font-size: 15px;">Technical Development Program (TDP)</a></li>
                    @endif
                    @if (!empty($mdpMandatoryCourses[$year]))
                        <li><a href="#mdp_{{$year}}" style="font-size: 15px;">Management Development Program (MDP)</a></li>
                    @endif
                </ul>
                <div class="tabContainer">
                    @if(isset($tdpMandatoryCourses[$year]) || isset($tdpWorkAreaMandatoryCourses[$year]))
                        <div id="tdp_{{$year}}"  class="tabtrackContent p-0 m-0">
                            <div class="category p-0 m-0">
                                <ul class="m-0">
                                    @if(isset($tdpMandatoryCourses[$year]))
                                    @if($year == '2024' )   
                                    <li><a href="#mandatory" >Mandatory Courses</a></li>
                                    @elseif($year == '2025')
                                    <li><a href="#mandatory" style="font-size: 17px;">Mandatory Courses</a></li>
                                    @else
                                    <li><a href="#mandatory">Register for Mandatory Courses</a></li>
                                    @endif

                                    @endif
                                    @if(isset($tdpWorkAreaMandatoryCourses[$year]) || isset($tdpWorkAreaMandatoryCourses2021))                                    
                                    @if($year == '2024')
                                    <li><a href="#workarea">Courses for Selection</a></li>
                                    @elseif($year == '2025')
                                    <li><a href="#workarea" style="font-size: 17px;">Selective Courses</a></li>
                                    @else
                                    <li><a href="#workarea">Register for courses as per Work Area (Mandatory Upto Scientist-E)</a></li>
                                    @endif
                                    @endif
                                </ul>
                                @if(isset($tdpMandatoryCourses[$year]))
                                <div id="mandatory"  class="tabtrackContent m-0">
                                    <div class="card">
                                        <div class="card-body px-4 pt-2">
                                            <div style="display: flex;">
                                                {{-- 2025 --}}
                                                {{-- STA to C --}}
                                                @if($year == '2025' && in_array($designation_id, [1, 2, 3, 4, 5]))
                                                <h4>List of Mandatory Courses</h4>&nbsp;&nbsp;&nbsp;<p style="color: #da2d29;margin-top: 4px;">(40+ hours of learning) </p>

                                                @elseif($year == '2025' && in_array($designation_id, [6, 7]))
                                                <h4>List of Mandatory Courses</h4>&nbsp;&nbsp;&nbsp;<p style="color: #da2d29;margin-top: 4px;">(30+ hours of learning) </p>

                                                {{-- 2024 --}}
                                                @elseif($year == '2024')
                                                <h4>List of Mandatory Courses</h4>&nbsp;&nbsp;&nbsp;<p style="color: #da2d29;margin-top: 4px;">(37 hours approximately) </p>

                                                @else
                                                <h4>List of Mandatory Courses Under TDP (Mandatory Upto Scientist-F)</h4>
                                                @endif
                                                {{-- 2025 --}}
                                                @if($year == '2025' && in_array($designation_id, [1, 2, 3, 4, 5]))
                                                <button class="btn btn-primary float-right ml-auto" >
                                                    <a href="{{asset('course_list/TDP_Courses_STAtoC.pdf')}}"  style="text-decoration:none; color: white;" download="TDP Mandatory Courses {{$year}}" class="dnldbtn">
                                                        <i class="fas fa-download"></i>  Download Mandatory Courses List
                                                    </a>
                                                </button>

                                                @elseif($year == '2025' && in_array($designation_id, [6, 7]))
                                                <button class="btn btn-primary float-right ml-auto" >
                                                    <a href="{{asset('course_list/TDP_Courses_ScientistDtoE.pdf')}}"  style="text-decoration:none; color: white;" download="TDP Mandatory Courses {{$year}}" class="dnldbtn">
                                                        <i class="fas fa-download"></i>  Download Mandatory Courses List
                                                    </a>
                                                </button>

                                                {{-- 2024 --}}
                                                @elseif($year == '2024')
                                                <button class="btn btn-primary float-right ml-auto" >
                                                    <a href="{{asset('course_list/TDP_mandatory_courses_2024.pdf')}}"  style="text-decoration:none; color: white;" download="TDP Mandatory Courses {{$year}}" class="dnldbtn">
                                                        <i class="fas fa-download"></i>  Download Courses List PDF
                                                    </a>
                                                </button>
                                                @else
                                                <button class="btn btn-primary float-right ml-auto" >
                                                    <a href="{{asset('course_list/mandatory_courses_'.$year.'.pdf')}}"  style="text-decoration:none; color: white;" download="TDP Mandatory Courses {{$year}}" class="dnldbtn">
                                                        <i class="fas fa-download"></i>  Download Courses List PDF
                                                    </a>
                                                </button>
                                                @endif
                                            </div>
                                            @if($year == '2024')
                                            <h6 class="my-4 font-weight-bold" style="color: #da2d29">Note : You have to complete All {{count($tdpMandatoryCourses[$year])}} Mandatory Courses for year {{$year}}</h6>
                                            @endif
                                            @if($year == '2025')
                                            <h6 class="my-4 font-weight-bold" style="color: green">Note : You are required to complete all assigned mandatory courses for the year {{$year}}</h6>
                                            @endif
                                            <table class="table table-striped table-bordered mandatoryCourses" id="mandatoryTable" style="margin-top: 20px; font-size:13px;">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 8%;">Sr.no</th>
                                                        <th style="width: 15%;">Course</th>
                                                        <th style="width: 10%;">Difficulty Level</th>
                                                        <th style="width: 40%;">Lessons</th>
                                                        <th style="width: 15%;">Duration (in hrs)</th>
                                                        <th>Validity for Year</th>
                                                        <th>Completed in Year</th>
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
                                                                <td class="getCourseDura" style="width:9%">{{ number_format($manCourse->duration / 60, 2) }}</td>
                                                               @php
                                                                    if (!isset($allocated_courses[$manCourse->course_model->id])) {
                                                                        $output = "-";
                                                                    } else {
                                                                        $validityYear = $allocated_courses[$manCourse->course_model->id]->allocated_year;
                                                                         $output =$allocated_courses[$manCourse->course_model->id]->financial_year;
                                                                        $lastTwoDigitsNextYear = intval(substr($validityYear, -2)) + 1;
                                                                        $lastTwoDigitsNextYearFormatted = str_pad($lastTwoDigitsNextYear, 2, '0', STR_PAD_LEFT);
                                                                        $validityYear . ' - ' . $lastTwoDigitsNextYearFormatted;
                                                                    }
                                                                    
                                                                @endphp

                                                                <td style="width:9%">{{ $output }}</td>

                                                                 <td>{{ isset($completed_courses[$manCourse->course_model->id]) ? $completed_courses[$manCourse->course_model->id]->completed_year : '-' }}</td>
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
                                            @if($year == '2024')
                                            @elseif($year == '2025')
                                            @else
                                            <h4 style="font-weight: bold;">Note : You have to complete any 4 courses out of {{count($tdpMandatoryCourses[$year])}} Mandatory Courses (for year {{$year}})</h4>
                                            @endif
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
                                            @if($year == '2024')
                                                <h4>Courses for Selection</h4>
                                            @elseif($year == '2025')

                                             @else
                                                <h4>Courses as per work area of Officers (Mandatory Upto Scientist-E)</h4>
                                            @endif

                                            @if ($year == '2025')
                                                <div class="card-title">
                                                        <h4>Courses as per your work area</h4>
                                                    @if (in_array($designation_id, [1, 2, 3, 4, 5]))
                                                        <p style="font-weight: bold;">Note : Officer has to opt courses as per his/her work area (40+ hrs of learning ) out of below mentioned courses (for year {{$year}})</p>
                                                    @elseif (in_array($designation_id, [6, 7]))
                                                        <p style="font-weight: bold;">Note : Officer has to opt courses as per his/her work area (30+ hrs of learning ) out of below mentioned courses (for year {{$year}})</p>
                                                    @elseif (in_array($designation_id, [8]))
                                                        <p style="font-weight: bold;">Note : Officer has to opt courses as per his/her work area (20+ hrs of learning ) out of below mentioned courses (for year {{$year}})</p>
                                                    @else
                                                        <h4>Courses as per your work area for Scientist-E</h4>
                                                    
                                                    @endif
                                                </div>
                                            @endif

                                                @if($year == '2024')
                                                <button class="btn btn-primary float-right ml-auto">
                                                    <a href="{{asset('course_list/TDP_courses_for_selection_2024.pdf')}}"  style="text-decoration:none; color: white;" download="TDP Mandatory Courses as per Work-Area {{$year}}" class="dnldbtn">
                                                        <i class="fas fa-download"></i>  Download Courses List
                                                    </a>
                                                </button>
                                                @elseif ($year == '2025')

                                                @else
                                                <button class="btn btn-primary float-right ml-auto">
                                                    <a href="{{asset('course_list/tdp_mandatory_as_per_work_area_'.$year.'.pdf')}}"  style="text-decoration:none; color: white;" download="TDP Mandatory Courses as per Work-Area {{$year}}" class="dnldbtn">
                                                        <i class="fas fa-download"></i>  Download Courses List
                                                    </a>
                                                </button>

                                                @endif

                                            </div>
                                            @if($year == '2024')
                                            <h6 style="color: #da2d29">Note : <br/>
                                            i. Scientific/Technical Assistant - A to Scientist - C - Select Courses of total Learning Duration of 53 hours or more<br/>
                                                ii. Scientist-D to Scientist-F - Select Courses of total Learning Duration of 23 hours or more</h6>
                                                @endif
                                                @if ($year == 2021)
                                                <table class="table table-striped table-bordered workareaCourses" data-for-year="{{$year}}" id="workareaTable{{$year}}" style="margin-top: 20px; font-size:13px;">
                                                    <thead>
                                                    <tr>
                                                        <th>Sr.no</th>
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
                                                                                        $allocated_courses[$courses[0]->course_model->id]->validity_year;
                                                                                        echo $allocated_courses[$courses[0]->course_model->id]->financial_year;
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
                                            {{-- @if ($year != '2025') --}}
                                                 <table class="table table-striped table-bordered workareaCourses" data-for-year="{{$year}}" id="workareaTable{{$year}}" style="margin-top: 20px; font-size:13px;">
                                                <thead>
                                                <tr>
                                                    <th>Sr.no</th>
                                                    <th style="width: 15%;">Domain</th>
                                                    <th style="width: 35%;">Courses</th>
                                                    <th>Duration(in hrs)</th>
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
                                                                        <td class="courseDur table-rows">{{ isset($courses[0]->duration) ? number_format($courses[0]->duration / 60, 2) : '-'}}</td>
                                                                        <td class="alottedYr table-rows">
                                                                            {{-- Alotted Year --}}
                                                                            @php
                                                                                if ($courses[0]->courses->count() > 1 || !isset($allocated_courses[$courses[0]->course_model->id])) {
                                                                                    echo "-";
                                                                                } else {
                                                                                    // $validityYear = $allocated_courses[$courses[0]->course_model->id]->validity_year;
                                                                                    $validityYear = $allocated_courses[$courses[0]->course_model->id]->validity_year;
                                                                                    $financial_year = $allocated_courses[$courses[0]->course_model->id]->financial_year;
                                                                                    if (date('Y') <  $validityYear) {
                                                                                        $validityYear = $validityYear -1;
                                                                                    }
                                                                                    $lastTwoDigitsNextYear = substr($validityYear, -2) + 1;
                                                                                     $validityYear . ' - ' . $lastTwoDigitsNextYear;
                                                                                     echo $financial_year;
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
                                                                             //echo $courses[0]->courses->count();
                                                                       //dump($courses[0]->course_model->id,$completed_courses);
                                                                            //dump($years->toArray()); 
                                                                              //  if ($courses[0]->courses->count() > 1 || !isset($completed_courses[$courses[0]->course_model->id]) ||!in_array($completed_courses[$courses[0]->course_model->id]->completed_year, $years->toArray())) {
                                                                              //      echo '<input type="checkbox" name="courseList[]" value="'.$courses[0]->id.'" class="form-check-input position-relative m-0 unregWA" data-coursename="'.$courses[0]->display_title.'" data-workArea="'.$courses[0]->category->name.'">';
                                                                              //  } else {
                                                                              //      echo '<input type="checkbox" value="'.$courses[0]->id.'" class="form-check-input position-relative m-0" checked disabled>';
                                                                               // }
                                                                            @endphp
                                                                                                                                                        @php
    $courseModelId = $courses[0]->course_model->id;
    $completedCourse = $completed_courses[$courseModelId] ?? null;
@endphp

@if (
    $courses[0]->courses->count() > 1 ||
    is_null($completedCourse)
)
    <input
        type="checkbox"
        name="courseList[]"
        value="{{ $courses[0]->id }}"
        class="form-check-input position-relative m-0 unregWA"
        data-coursename="{{ $courses[0]->display_title }}"
        data-workArea="{{ $courses[0]->category->name }}"
    >
@else
    <input
        type="checkbox"
        value="{{ $courses[0]->id }}"
        class="form-check-input position-relative m-0"
        checked
        disabled
    >
@endif
                                                                        </td>
                                                                    @endif
                                                                </tr>
                                                            @endforeach
                                                        @endforeach
                                                    </form>
                                                </tbody>
                                            </table>
                                            {{-- @endif --}}
                                           
                                            @if($year == '2024')
                                            {{-- <h4 style="font-weight: bold;">Note :  84 Courses for Selection  (for year {{$year}})</h4> --}}
                                            @else
                                                @if($year != '2025')
                                                <h4 style="font-weight: bold;">Note : Officer has to opt any 5 courses out of 29 mandatory Courses  (for year {{$year}})</h4>
                                                 @endif
                                            {{-- @endif --}}

                                            @endif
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
                                                <h4 class="my-4 font-weight-bold">Note : You have to complete all mandatory courses and {{ isset($count_of_selection_courses_2023) ? $count_of_selection_courses_2023 : 'No' }}&nbsp;Selection courses (for year 2023)</h4>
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
                        @if($year == 2024 || $year == 2025)
                        <div id="mdp_{{$year}}"  class="tabtrackContent">
                            <div class="tabtrackContent">
                                <div class="card" style="padding-left: 3%;padding-right: 3%;padding-top: 1%;">
                                    <div class="card-title">
                                        <h3></h3>
                                    </div>

                                    @php

                                    if ($year == 2025) {
                                        if (in_array($designation_id, [6, 7])) {
                                            $number = 'and selective courses';
                                            $title = 'Scientist-D to Scientist-E';
                                            $courespdf = asset('course_list/List_of_Mandatory_Courses_ MDP_(Scientist-D to Scientist-E).pdf');
                                            $mdpMandatory ='(20+ hours of learning)';
                                        }

                                        else if(in_array($designation_id, [1, 2, 3, 4, 5])){
                                            $number = ''; 
                                            $title = 'Scientific/Technical Assistant A to Scientist-C';
                                            $courespdf = asset('course_list/List_of_Mandatory_Courses_ MDP_(STA -A to Scientist-C ).pdf');
                                            $mdpMandatory = '(10+ hours of learning)';
                                        }

                                        else if(in_array($designation_id, [8])){
                                            $number = ''; 
                                            $title = 'Scientist-F';
                                            $courespdf = asset('course_list/List_of_Mandatory_Courses_ MDP_(ScientistF).pdf');
                                            $mdpMandatory = '(30+ hours of learning)';
                                        }
                                        else if(in_array($designation_id, [15,17,16,39])){
                                            $number = ''; 
                                            $title = 'Administrative Officers/Officials';
                                            $courespdf = asset('course_list/MDP_(Administrative Officers).pdf');
                                            $mdpMandatory = '(10+ hours of learning)';
                                        } else {
                                            $number = ''; 
                                            $title = 'Administrative Officers/Officials';
                                            $courespdf = asset('course_list/List_of_Mandatory_Courses_ MDP_(Administrative Officer).pdf');
                                            $mdpMandatory = '(10+ hours of learning)';
                                        }
                                        
                                        # code...
                                    } else {

                                        if (auth()->user()->userDetails->designation_id == 6 || (auth()->user()->userDetails->designation_id == 8) || (auth()->user()->userDetails->designation_id == 7)){
                                        $number = 'and 5 Selection courses';
                                        $title = 'Scientist-D to Scientist-F';
                                     $courespdf = asset('course_list/MDP_courses_for_scientist_D_to_F_Year2024.pdf');
                                     $mdpMandatory ='(Total learning duration is 17 hours approximately)';
                                    }else if(auth()->user()->userDetails->designation_id == 9){
                                        $courespdf = asset('course_list/mdp_mandatory_courses_scientist_G_2024.pdf');
                                        $number = '';
                                        $mdpMandatory ='';
                                    }
                                    else{
                                   $number = ''; 
                                   $title = 'Scientific/Technical Assistant A to Scientist-C';
                                   $courespdf = asset('course_list/MDP_courses_STA_to_scientist_C_Year 2024.pdf');
                                   $mdpMandatory = '(Total learning duration is 10 hours approximately)';
                                    }

                                    }
                                    
                                    @endphp

                                    <div class="card-body" style="padding-left: 3%;padding-right: 3%;padding-top: 1%;">
                                        <div style="display: flex;">
                                            @if (auth()->user()->userDetails->designation_id == 9)
                                            <h4>List of MDP Courses (for year {{ $year }})</h4>
                                            @else
                                            <h4>List of mandatory and selective courses under MDP <span style="color: #c51919;font-size: 19px;">({{$title}})<span> </h4>
                                            @endif
                                                <button class="btn btn-primary float-right" style="margin-left:auto;">
                                                <a href="{{$courespdf}}"  style="text-decoration:none; color: white;" download="{{$courespdf}}" class="dnldbtn">
                                                    <i class="fas fa-download"></i>  Download Courses List
                                                </a>
                                            </button>
                                        </div>
                                        
                                        @if (auth()->user()->userDetails->designation_id == 9)
                                            
                                        @else
                                       @if ($year != 2025)
                                           
                                       <h4 class="my-4 font-weight-bold">Note : You have to complete all mandatory courses  {{ $number }} (for year {{ $year }})</h4>
                                       @endif
                                        @endif
                                        <form action="{{route('admin.mandatory.enroll')}}" method="post" id="mdpCourseCheck{{$year}}" autocomplete="off">
                                        @csrf
                                        
                                        @if (auth()->user()->userDetails->designation_id != 9)  
                                        <div class="d-flex mt-4 fs-4">
                                            <h5>Part I. Mandatory Courses</h3>&nbsp;&nbsp;&nbsp;  <p style="color: #da2d29;">{{$mdpMandatory}} </p>
                                        </div>
                                        <table class="table table-striped table-bordered MDPcoursesMandatory2023" style="margin-top: 10px; font-size:13px;">
                                            <thead>
                                                <tr>
                                                    {{-- <th>Level</th> --}}
                                                    <th>Category</th>
                                                    <th>Courses</th>
                                                    <th>Duration (in hrs)</th>
                                                    <th>Validity for Year</th>
                                                    <th>Completed in Year</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                
                                                @foreach ($mdpMandatoryCourses[$year] as $designation => $category)
                                                {{-- @if(in_array(auth()->user()->userDetails->designation_id,$category->first()->first()->designations_array) || auth()->user()->userDetails->designation_id == 9) --}}
                                                    
                                                @if(in_array(auth()->user()->userDetails->designation_id,$category->first()->first()->designations_array))
                                                        @foreach ($category as $courses)
                                                            @foreach ($courses as $course)
                                                            @php
                                                                $desigArr = $course->designations_array;
                                                                $firstDesig = reset($desigArr);
                                                                $lastDesig = end($desigArr);
                                                            @endphp
                                                            <tr>
                                                                @if ($loop->first)
                                                                    <td class="getCourseCatMDP child-rowspan" rowspan="{{$courses->count()}}">{{$course->category->name}}</td> 
                                                                @endif
                                                                <td class="getCourseNameMDP table-rows">{{$course->courses[0]->title}}</td>
                                                                <td class="getCourseDuraMDP table-rows">{{ number_format($course->duration / 60, 2) }} </td>
                                                                 @php
                                                                    if (!isset($allocated_courses[$course->courses[0]->id])) {
                                                                        $output = "-";
                                                                    } else {
                                                                        $validityYear = $allocated_courses[$course->courses[0]->id]->allocated_year;
                                                                        $output  = $allocated_courses[$course->courses[0]->id]->financial_year;
                                                                        $lastTwoDigitsNextYear = intval(substr($validityYear, -2)) + 1;
                                                                        $lastTwoDigitsNextYearFormatted = str_pad($lastTwoDigitsNextYear, 2, '0', STR_PAD_LEFT);
                                                                         $validityYear . ' - ' . $lastTwoDigitsNextYearFormatted;
                                                                    }
                                                                    
                                                                @endphp
                                                                <td class="table-rows">{{ $output }}</td>
                                                                <td>{{ isset($completed_courses[$course->courses[0]->id]) ? $completed_courses[$course->courses[0]->id]->completed_year : '-' }}</td>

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
                                        @endif
                                        @if($year != '2025' & (auth()->user()->userDetails->designation_id == 1 || auth()->user()->userDetails->designation_id == 2 || auth()->user()->userDetails->designation_id == 3 || auth()->user()->userDetails->designation_id == 4 || auth()->user()->userDetails->designation_id == 5 ))
                                        @else
                                        @if (isset($count_of_selection_courses_2023) || auth()->user()->userDetails->designation_id == 9 || $year == '2025')    
                                        <div class="d-flex mt-3 fs-4">
                                            @if (auth()->user()->userDetails->designation_id == 9)
                                            <h5>Courses for Selection</h3>
                                                @else
                                                    @if ($year == '2025')
                                                        @if(in_array($designation_id, [1, 2, 3, 4, 5]))
                                                        <h5>Part II. Courses for Selection</h3>&nbsp;&nbsp;&nbsp;<p style="color: #da2d29;">(Select courses for 10+ hours of learning) </p>
                                                        @elseif (in_array($designation_id, [6, 7,15,17,16,39]))
                                                            <h5>Part II. Courses for Selection</h3>&nbsp;&nbsp;&nbsp;<p style="color: #da2d29;">(Select courses for 20+ hours of learning) </p>
                                                        @elseif (in_array($designation_id, [8]))
                                                            <h5>Part II. Courses for Selection</h3>&nbsp;&nbsp;&nbsp;<p style="color: #da2d29;">(Select courses for 15+ hours of learning) </p>
                                                        @else
                                                        <h5>Part II. Courses for Selection</h3>&nbsp;&nbsp;&nbsp;<p style="color: #da2d29;">(Select courses for 10+ hours of learning) </p>
                                                        @endif
                                                    @else
                                                        <h5>Part II. Courses for Selection</h3>&nbsp;&nbsp;&nbsp;<p style="color: #da2d29;">(Select courses for total learning duration of 23 hours or more) </p>
                                                    @endif
                                                
                                                @endif
                                                
                                            </div>
                                            <table class="table table-striped table-bordered MDPcoursesSelected2023" style="margin-top: 10px; font-size:13px;">
                                                <thead>
                                                    <tr>
                                                        {{-- <th>Level</th> --}}
                                                        <th>Category</th>
                                                        <th>Courses</th>
                                                        <th>Duration (in hrs)</th>
                                                        <th>Validity for Year</th>
                                                        <th>Completed in Year</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                  
                                                    
                                                        @foreach ($mdpSelectionCourses[$year] as $designation => $category)
                                                            {{-- @if(in_array( auth()->user()->userDetails->designation_id, $category->first()->first()->designations_array ) || auth()->user()->userDetails->designation_id == 9) --}}
                                                            
                                                            @if(in_array( auth()->user()->userDetails->designation_id, $category->first()->first()->designations_array ))
                                                            @foreach ($category as $courses)
                                                                    @foreach ($courses as $course)
                                                                    @php
                                                                        $desigArr = $course->designations_array;
                                                                        $firstDesig = reset($desigArr);
                                                                        $lastDesig = end($desigArr);
                                                                    @endphp
                                                                    <tr>
                                                                       
                                                                        <td class="getCourseCatMDP child-rowspan" >{{$course->category->name}}</td> 
                                                                        <td class="getCourseNameMDP table-rows">{{$course->courses[0]->title}}</td>
                                                                        <td class="getCourseDuraMDP table-rows">{{ number_format($course->duration / 60, 2) }}</td>
                                                                        @php
                                                                            if (!isset($allocated_courses[$course->courses[0]->id])) {
                                                                                $output = "-";
                                                                            } else {
                                                                                $validityYear = $allocated_courses[$course->courses[0]->id]->allocated_year;
                                                                                $output = $allocated_courses[$course->courses[0]->id]->financial_year;
                                                                                $lastTwoDigitsNextYear = intval(substr($validityYear, -2)) + 1;
                                                                                $lastTwoDigitsNextYearFormatted = str_pad($lastTwoDigitsNextYear, 2, '0', STR_PAD_LEFT);
                                                                                 $validityYear . ' - ' . $lastTwoDigitsNextYearFormatted;
                                                                            }
                                                                            
                                                                        @endphp
                                                                        <td class="table-rows">{{ $output }}</td>
                                                                        <td>{{ isset($completed_courses[$course->courses[0]->id]) ? $completed_courses[$course->courses[0]->id]->completed_year : '-' }}</td>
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