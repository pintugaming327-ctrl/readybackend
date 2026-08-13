@inject('request', 'Illuminate\Http\Request')
@extends('backend.layouts.app')
@section('title', __('Course List').' | '.app_name())

@push('after-styles')
<link rel="stylesheet" href="{{asset('assets/css/main.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/jquery-ui.css')}}">
@endpush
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
            background-color: #b6b9bb;
            height: 2em;
            font-weight: bold;
            font-size: 0.8rem;
            text-align: center; 
        }
 
        .best-course-pic {
            background-color: #333333;
            background-position: center;
            background-size: cover;
            height: 150px;
            width: 100%;
            background-repeat: no-repeat;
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
	    background-color: #FBEEEE;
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

    </style>
@endpush
@section('content')
<body>
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">Course List</h3>
        @if(Session::has('message'))
        <div class="alert {{ Session::get('alert-class', 'alert-info') }}" role="alert">
            {{ Session::get('message') }}
        </div>
        @endif
    </div>
    <div class="tracks" style="margin: 10px;">
	  	<ul>
	    	<li><a href="#tdp">TDP</a></li>
	    	<li><a href="#mdp">MDP</a></li>
	    </ul>
	    <div class="tabContainer">
    		<div id="tdp"  class="tabtrackContent">
                <div class="category" style="margin: 10px">
        			<ul>
                        <li><a href="#mandatory">Register for TDP Mandatory Courses</a></li>
                        <li><a href="#workarea">Register for courses as per Work Area (Mandatory Upto Scientist-E)</a></li>
                    </ul>
                    <div id="mandatory"  class="tabtrackContent">
                       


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
                                    <button type="Submit" class="btn btn-primary" form="mandatoryCourseCheck" onClick="processingLoader()">Enroll Courses</button>
                                </div>
                                </div>
                            </div>
                        </div>



                        <div class="card">
                        <div class="card-title">
                            <h3></h3>
                        </div>
                        <div class="card-body" style="padding-left: 3%;padding-right: 3%;padding-top: 1%;">

                            <!-- <div class="card notice">
                            <div class="card-body">
                                <h5>Note : You Have to opt any 4 courses out of 10 Mandatory Courses</h5>
                            </div>
                            </div> -->
                            <div style="display: flex;">
                                <h4>List of Mandatory Courses Under TDP (Mandatory Upto Scientist-F)</h4>
                                <button class="btn btn-primary float-right" style="margin-left:auto;"> 
                                    <a href="{{asset('course_list/mandatory_courses_2021.pdf')}}"  style="text-decoration:none; color: white;" download="mandatory_courses_2021" class="dnldbtn">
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
                            <form action="{{url('user/mandatory-submit')}}" method="post" id="mandatoryCourseCheck" autocomplete="off">
                            @csrf
                            <?php $TDPsno = 1; ?>
                            @foreach($lessonsArray as $name=>$value)
                            @if(in_array($designation,$value[8]))
                            <tr>
                                <td>{{$TDPsno}}</td>
                                <?php $TDPsno++; ?>
                                <td class="getCourseName">{{$name}}</td>
                                @if($value[1]==1)
                                <td class="getCourseDiff">Beginner</td>
                                @elseif($value[1]==1)
                                <td class="getCourseDiff">Intermediate</td>
                                @else($value[1]==1)
                                <td class="getCourseDiff">Expert</td>
                                @endif
                                <td style="padding: 0;"><table class="table lessonTable ">
                                @foreach($value[0] as $lessons)
                                <tr><td>
                                    {{$lessons->title}}
                                </tr></td>
                                @endforeach  
                                </td></table>
                                <td class="getCourseDura">{{$value[6]}}</td>
                                @if(!empty($value[7]))
                                <td class="getCourseDura">{{$value[7]}}</td>
                                @else
                                <td class="getCourseDura">-</td>
                                @endif
                                <td>
                                @if(empty($value[4]))
                                <div class="form-check">
                                    <input class="form-check-input  unreg" name="courseList[]" type="checkbox" value="{{$value[5]}}" style="width: 25px;height: 25px;">
                                </div>
                                @else
                                <div class="form-check">
                                    <input class="form-check-input" name="courseList[]" type="checkbox" value="{{$value[5]}}" style="width: 25px;height: 25px;" checked disabled>
                                </div>
                                @endif
                                </td>
                                </tr>
                            @endif
                            @endforeach
                            </form>
                            </tbody>
                            </table>
                            <!-- <div class="row"> -->
                            <h4 style="font-weight: bold;">Note : You have to complete any 4 courses out of 10 Mandatory Courses (for year 2021)</h4>
                            <button type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#CourseModal" style="width: 15%;font-size: large;" onClick="selectedCourses()">Self Enroll</button>
                            <!-- </div> -->
                        </div>
                        </div>
                    </div>



                <div id="workarea"  class="tabtrackContent">




                    <div class="modal fade bd-example-modal-lg" id="CourseModalWA" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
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
                                <table class="table table-striped table-bordered " id="selectedCoursesTableWA">
                                <thead>
                                    <tr>
                                    <th>Course Field</th>
                                    <th>Course Category</th>
                                    <th>Course Title</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                </table>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="Submit" class="btn btn-primary" form="workareaCourseCheck" onClick="processingLoader()">Enroll Courses</button>
                            </div>
                            </div>
                        </div>
                    </div>






                    
                            <div class="card">
                                <div class="card-title">
                                    <h3></h3>
                                </div>
                                <div class="card-body" style="padding-left: 3%;padding-right: 3%;padding-top: 1%;">

                                    <!-- <div class="card notice">
                                    <div class="card-body">
                                        <h5>Note : You Have to opt any 4 courses out of 10 Mandatory Courses</h5>
                                    </div>
                                    </div> -->
                                    <div style="display: flex;">
                                        <h4>Courses as per work area of Officers (Mandatory Upto Scientist-E)</h4>
                                        <button class="btn btn-primary float-right" style="margin-left:auto;"> 
                                            <a href="{{asset('course_list/tdp_mandatory_as_per_work_area_summary_23Dec-3-4-2.pdf')}}"  style="text-decoration:none; color: white;" download="workarea_mandatory_courses_2021" class="dnldbtn">
                                                <i class="fas fa-download"></i>  Download Courses List PDF
                                            </a>
                                        </button>   
                                    </div>
                                    <table class="table table-bordered workareaCourses" id="workareaTable" style="margin-top: 20px; font-size:13px;">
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
                                    <form action="{{url('user/mandatory-submit-wa')}}" method="post" id="workareaCourseCheck" autocomplete="off">
                                    <?php $totalWA = count($lessonsArrayWA); $serialNo = 1; $catIndex=0; $typIndex=0;?>
                                    @csrf
                                        @for($rno = 0; $rno < $totalWA; $rno++)
                                        <tr>
                                            @if(in_array($rno,$typePosArr) || $rno == 0)
                                                <td <?php if($catIndex%2==0){ ?> class="red CoursesWA" <?php }else{  ?> class="CoursesWA" <?php } ?> rowspan = "{{$typeLenArr[$catIndex]}}" style="text-align: center; vertical-align: middle;">{{$serialNo}}.</td>
                                                <td id="course_{{$lessonsArrayWA[$rno][6]}}" <?php if($catIndex%2==0){ ?> class="red CoursesWA" <?php }else{  ?> class="CoursesWA" <?php } ?> rowspan = "{{$typeLenArr[$catIndex]}}" style="text-align: center; vertical-align: middle;">{{$lessonsArrayWA[$rno][3]}}</td>
                                                <?php $catIndex++; $serialNo++; ?>
                                                
                                            @endif
                                            @if($rno == 0 || in_array($rno,$catPosArr))
                                                <td <?php if($typIndex%2==0){ ?> class="red CoursesWA" <?php }else{  ?> class="CoursesWA" <?php } ?> rowspan = "{{$catLenArr[$typIndex]}}" style="text-align: center; vertical-align: middle;">Category {{$lessonsArrayWA[$rno][1]}}</td>
                                                <?php $typIndex++; ?>
                                            @endif
                                            @if(empty($lessonsArrayWA[$rno][5]))
                                            <td <?php if($rno%2==0){ ?> class="red CoursesWA" <?php }else{  ?> class="CoursesWA" <?php } ?>>
                                                <?php echo $lessonsArrayWA[$rno][2];?>
                                                @if($lessonsArrayWA[$rno][1] == 1)
                                                    <div class="error validate_{{$lessonsArrayWA[$rno][6]}} cat_1" style="display:none; color:red;">*please select one of the following courses</div>
                                                @else
                                                    <div class="error validate_{{$lessonsArrayWA[$rno][6]}}" style="display:none; color:red;">*this course is mandatory</div>
                                                    <div class="validate2" style="display:none; color:red;">*you have already completed this course in another year, <br>please select a different Work-Area</div>
                                                @endif
                                            </td>
                                            @else
                                            <td <?php if($rno%2==0){ ?> class="red CoursesWA" <?php }else{  ?> class="CoursesWA" <?php } ?>>
                                            <select class="form-select alternates" style="width: 100%;">
                                            <option selected value="" data-completedYR="-" data-cname="">Select a Course</option>
                                            @for($l = 0; $l < count($lessonsArrayWA[$rno][0]); $l++)
                                                @if($lessonsArrayWA[$rno][7][$l] != 2021 && $lessonsArrayWA[$rno][7][$l] != '-')
                                                    <option disabled value="<?php echo serialize($lessonsArrayWA[$rno][0][$l]) ?>"data-alottedYR="{{$lessonsArrayWA[$rno][7][$l]}}" data-completedYR="{{$lessonsArrayWA[$rno][8][$l]}}" data-cname="{{$lessonsArrayWA[$rno][2][$l]}}">{{$lessonsArrayWA[$rno][2][$l]}}</option>
                                                @else
                                                    <option value="<?php echo serialize($lessonsArrayWA[$rno][0][$l]) ?>" data-alottedYR="{{$lessonsArrayWA[$rno][7][$l]}}" data-completedYR="{{$lessonsArrayWA[$rno][8][$l]}}" data-cname="{{$lessonsArrayWA[$rno][2][$l]}}">{{$lessonsArrayWA[$rno][2][$l]}}</option>
                                                @endif
                                            @endfor
                                            </select>
                                            <div class="error validate_{{$lessonsArrayWA[$rno][6]}}" style="display:none; color:red;">*please select a course from the dropdown</div>
                                            <div class="validate2" style="display:none; color:red;">*you have already completed this course in another year, <br>please select a different course</div>
                                            </td>
                                            @endif
                                            @if(empty($lessonsArrayWA[$rno][5]))
                                            <td <?php if($rno%2==0){ ?> class="red CoursesWA" <?php }else{  ?> class="CoursesWA" <?php } ?>>{{$lessonsArrayWA[$rno][7]}}</td>
                                            @else
                                            <td <?php if($rno%2==0){ ?> class="red CoursesWA alottedYr" <?php }else{  ?> class="CoursesWA alottedYr" <?php } ?>>-</td>
                                            @endif
                                            @if(empty($lessonsArrayWA[$rno][5]))
                                            <td <?php if($rno%2==0){ ?> class="red CoursesWA" <?php }else{  ?> class="CoursesWA" <?php } ?>>{{$lessonsArrayWA[$rno][8]}}</td>
                                            @else
                                            <td <?php if($rno%2==0){ ?> class="red CoursesWA completedYR" <?php }else{  ?> class="CoursesWA completedYR" <?php } ?>>-</td>
                                            @endif
                                            <td <?php if($rno%2==0){ ?> class="red CoursesWA" <?php }else{  ?> class="CoursesWA" <?php } ?>>
                                            @if(empty($lessonsArrayWA[$rno][5]) && $lessonsArrayWA[$rno][8] == 'Yet to Complete' || $lessonsArrayWA[$rno][8] == '2021' ||  $lessonsArrayWA[$rno][8] == '-')
                                            <div class="form-check">
                                                <input class="form-check-input unregWA type_{{$lessonsArrayWA[$rno][6]}} cat_{{$lessonsArrayWA[$rno][1]}} fresh" data-fieldname="{{$lessonsArrayWA[$rno][3]}}" data-coursename="<?php if(empty($lessonsArrayWA[$rno][5])){echo $lessonsArrayWA[$rno][2];}else{ echo "";} ?>" data-type="{{$lessonsArrayWA[$rno][6]}}" data-cat="{{$lessonsArrayWA[$rno][1]}}" name="courseList[]" type="checkbox" style="width: 20px;height: 20px; position:unset;" value="<?php if(empty($lessonsArrayWA[$rno][5])){ echo serialize($lessonsArrayWA[$rno][0]);}else{echo "";} ?>" >
                                            </div>
                                            @elseif(!empty($lessonsArrayWA[$rno][5]))
                                            <div class="form-check">
                                                <input class="form-check-input unregWA type_{{$lessonsArrayWA[$rno][6]}} cat_{{$lessonsArrayWA[$rno][1]}} fresh" data-fieldname="{{$lessonsArrayWA[$rno][3]}}" data-coursename="<?php if(empty($lessonsArrayWA[$rno][5])){echo $lessonsArrayWA[$rno][2];}else{ echo "";} ?>" data-type="{{$lessonsArrayWA[$rno][6]}}" data-cat="{{$lessonsArrayWA[$rno][1]}}" name="courseList[]" type="checkbox" style="width: 20px;height: 20px; position:unset;" value="<?php if(empty($lessonsArrayWA[$rno][5])){ echo serialize($lessonsArrayWA[$rno][0]);}else{echo "";} ?>" >
                                            </div>
                                            @else
                                            <div class="form-check">
                                                <input class="form-check-input type_{{$lessonsArrayWA[$rno][6]}} cat_{{$lessonsArrayWA[$rno][1]}} completed_old" data-fieldname="{{$lessonsArrayWA[$rno][3]}}" data-coursename="<?php if(empty($lessonsArrayWA[$rno][5])){echo $lessonsArrayWA[$rno][2];}else{ echo "";} ?>" data-type="{{$lessonsArrayWA[$rno][6]}}" data-cat="{{$lessonsArrayWA[$rno][1]}}" name="courseList[]" type="checkbox" style="width: 20px;height: 20px; position:unset;" value="" checked disabled>
                                            </div>
                                            @endif
                                            </td>
                                            

                                        </tr>
                                        @endfor
                                      
                                    </form>
                                    </tbody>
                                    </table>
                                    <button id="waButton" type="button" data-field="" data-category="" class="btn btn-primary float-right" style="width: 15%;font-size: large;" onClick="selectedCoursesWA()">Self Enroll</button>
                                </div>
                            </div>
                    </div>
                </div>
    		</div>






    	<div id="mdp"  class="tabtrackContent">





            <div class="modal fade bd-example-modal-lg" id="CourseModalMDP" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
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
                        <table class="table table-striped table-bordered " id="selectedCoursesTableMDP">
                        <thead>
                            <tr>
                            <th>Course Category</th>
                            <th>Course Name</th>
                            <th>Duration (in minutes)</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="Submit" class="btn btn-primary" form="mdpCourseCheck" onClick="processingLoader()">Enroll Courses</button>
                    </div>
                    </div>
                </div>
            </div>










                <div class="card">
                    <div class="card-title">
                        <h3></h3>
                    </div>
                    <div class="card-body" style="padding-left: 3%;padding-right: 3%;padding-top: 1%;">

                        <!-- <div class="card notice">
                        <div class="card-body">
                            <h5>Note : You Have to opt any 4 courses out of 10 Mandatory Courses</h5>
                        </div>
                        </div> -->
                        <div style="display: flex;">
                            <h4>List of Mandatory Courses Under MDP</h4>
                            <button class="btn btn-primary float-right" style="margin-left:auto;"> 
                                <a href="{{asset('course_list/mdp_mandatory_courses_2021-converted.pdf')}}"  style="text-decoration:none; color: white;" download="mdp_mandatory_courses_2021" class="dnldbtn">
                                    <i class="fas fa-download"></i>  Download Courses List PDF
                                </a>
                            </button>   
                        </div>
                        <table class="table table-bordered MDPcourses" id="mdpTable" style="margin-top: 20px; font-size:13px;">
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
                        <form action="{{url('user/mandatory-submit')}}" method="post" id="mdpCourseCheck" autocomplete="off">
                        @csrf
                        <?php
                            $CategoryCount = 0; $coursesCountTab=0; ?>
                           
                        @for($levelCount = 0; $levelCount < $courseCount; $levelCount++)
                            <tr>
                                @if($levelCount==0)
                                    @if($designation == 9)
                                        <td class="red" rowspan="{{$courseCount}}" style="text-align: center; vertical-align: middle;">Scientist-G</td>
                                    @elseif($designation == 8)
                                        <td class="red" rowspan="{{$courseCount}}" style="text-align: center; vertical-align: middle;">Scientist-F</td>
                                    @elseif(in_array($designation,[1,2,3,4,5,6,7]))
                                        <td class="red" rowspan="{{$courseCount}}" style="text-align: center; vertical-align: middle;">Scientific/Technical Assistant A <br>to<br>Scientist-E</td>
                                    @endif
                                @endif
                                @if($levelCount==0 || in_array($levelCount,$courseCountArray))
                                    <td <?php if($CategoryCount%2==0){ ?> class="red getCourseCatMDP" <?php }else{  ?> class="getCourseCatMDP" <?php } ?> rowspan="{{$categoryCountArray[$CategoryCount]}}">{{$mandatoryCategoriesMDP[$CategoryCount]}}</td>
                                    <?php $CategoryCount++;?>
                                @endif
                                <td <?php if($levelCount%2==0){ ?> class="red getCourseNameMDP" <?php }else{  ?> class="getCourseNameMDP" <?php } ?>>{{$lessonsArrayMDP[$levelCount][0]}}</td>
                                <td <?php if($levelCount%2==0){ ?> class="red getCourseDuraMDP" <?php }else{  ?> class="getCourseDuraMDP" <?php } ?>>{{$lessonsArrayMDP[$levelCount][1]}}</td>
                                @if(!empty($lessonsArrayMDP[$levelCount][2]))
                                    <td <?php if($levelCount%2==0){ ?> class="red" <?php }  ?>>{{$lessonsArrayMDP[$levelCount][3]}}</td>
                                @else
                                    <td <?php if($levelCount%2==0){ ?> class="red" <?php }  ?>>-</td>
                                @endif
                                <td <?php if($levelCount%2==0){ ?> class="red" <?php }  ?>>
                                    @if(!empty($lessonsArrayMDP[$levelCount][2]))
                                    <div class="form-check">
                                        <input class="form-check-input" name="courseList[]" type="checkbox" style="width: 20px;height: 20px;" value="" checked disabled>
                                    </div>
                                    @else
                                    <div class="form-check">
                                        <input class="form-check-input unregMDP" name="courseList[]" type="checkbox" style="width: 20px;height: 20px;" value="{{$lessonsArrayMDP[$levelCount][4]}}" >
                                    </div>
                                    @endif
                                </td>
                            </tr>
                        @endfor
                        </form>
                        </tbody>
                        </table>
                        <!-- <div class="row"> -->
                        <h4 style="font-weight: bold;">Note : You have to complete all these Courses (for year 2021)</h4>
                        <button type="button" class="btn btn-primary float-right" onClick="selectedCoursesMDP()" data-toggle="modal" data-target="#CourseModalMDP" style="width: 15%;font-size: large;" >Self Enroll</button>
                        <!-- </div> -->
                    </div>
                </div>
    		</div>
    	</div>			
	</div>    
</div>  
</body>
<script src="{{asset('assets/js/jquery-ui.js')}}"></script>
<script src="{{asset('assets/js/jquery-1.12.4.js')}}"></script>
<script>
  	$( function() {
    	$( ".tracks" ).tabs({
            collapsible: true,
            active: localStorage.getItem("currentIdx"),
            activate: function(event, ui) {
                localStorage.setItem("currentIdx", $(this).tabs('option', 'active'));
            }                      
    	});
    	$( ".category" ).tabs({
      		collapsible: true,
            active: localStorage.getItem("currentIdx1"),
            activate: function(event, ui) {
                localStorage.setItem("currentIdx1", $(this).tabs('option', 'active'));
            }       
    	});
    	$( ".subcategory" ).tabs({
      		collapsible: true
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
</script>
<script>
$(".unreg").click(function(){
  if($(this).is(':checked')){
    $(this).attr("data-chk",true);
  }else{
    $(this).removeAttr("data-chk");
  }
});
$(".unregMDP").change(function(){
    var checkboxes = $(this).closest('table').find('.unregMDP');
  if($(this).is(':checked')) {
      checkboxes.prop('checked',true);
      checkboxes.attr("data-chk",true);
  } else {
      checkboxes.prop('checked',false);
      checkboxes.removeAttr("data-chk");
  }
});
function selectedCourses(){
    $("#selectedCoursesTable > tbody").html("");
    var courseName;
    var courseDifficulty;
    var courseDuration;
    var tbody = "";
  $("#mandatoryTable > tbody > tr").each(function(){
    //console.log($(this).find("input"));

    if($(this).find("input").attr("data-chk")){
      courseName = $(this).find(".getCourseName").html();
      courseDifficulty = $(this).find(".getCourseDiff").html();
      courseDuration = $(this).find(".getCourseDura").html();
      tbody = '<tr><td>'+courseName+'</td><td>'+courseDifficulty+'</td><td>'+courseDuration+'</td></tr>';
      $(tbody).appendTo($("#selectedCoursesTable"));
      //console.log(courseName,courseDifficulty,courseDuration);
    }
        
  });
}
function selectedCoursesMDP(){
    $("#selectedCoursesTableMDP > tbody").html("");
    var courseName;
    var courseCategory;
    var courseDuration;
    var courseCategoryCopy;
    var tbody = "";
  $("#mdpTable > tbody > tr").each(function(){
    //console.log($(this).find("input"));
    //console.log(1);
    if($(this).find("input").attr("data-chk")){
        //debugger;
        //console.log($(this).find('.getCourseNameMDP').html());
        courseName = $(this).find(".getCourseNameMDP").html();
        courseDuration = $(this).find(".getCourseDuraMDP").html();
        courseCategory = $(this).find(".getCourseCatMDP").html();
        console.log(courseDuration);
        if(courseCategory){
            tbody = '<tr><td>'+courseCategory+'</td><td>'+courseName+'</td><td>'+courseDuration+'</td></tr>';
            courseCategoryCopy = courseCategory;
        }else{
            tbody = '<tr><td>'+courseCategoryCopy+'</td><td>'+courseName+'</td><td>'+courseDuration+'</td></tr>';
        }

      $(tbody).appendTo($("#selectedCoursesTableMDP"));
      //console.log(courseName,courseDifficulty,courseDuration);
    }
        
  });
}
function selectedCoursesWA(){
    $("#selectedCoursesTableWA > tbody").html("");
    var type = $('#waButton').attr('data-field');
    var cat = $('#waButton').attr('data-category');

    //var check_boxes1 = $('.unregWA').closest('table').find('.type_'+type+'.cat_1');        //cat1 checkboxes
    var check_boxes1 = $('#workareaTable').find('.type_'+type+'.cat_1').not(':disabled');        //cat1 checkboxes
    var check_boxes2 = $('#workareaTable').find('.type_'+type+'.cat_2');        //cat2 checkboxes
    //var check_boxes2 = $('.unregWA').closest('table').find('.type_'+type+'.cat_2');        //cat2 checkboxes

    var validated1 = 0;
    var validated2 = 0;
    var cat1_validate;

    if(cat == ""){
        alert('Please Select A Course')
    }else{
        console.log(check_boxes1,check_boxes2);        
        check_boxes1.each(function(){
            //validated1 = 0;
            if($(this).is(':checked') && $(this).attr('data-coursename') !=""){

                    var Cname = $(this).attr('data-coursename');
                    var Fname = $(this).attr('data-fieldname');
                    var cat =  'Category ' + $(this).attr('data-cat');

                    tbody = '<tr><td>'+Fname+'</td><td>'+cat+'</td><td>'+Cname+'</td></tr>';

                    $(tbody).appendTo($("#selectedCoursesTableWA > tbody"));
                    validated1 = 1;
            }else{
                validated1 = 0;
            }
        });
        check_boxes2.each(function(){
            //validated2 = 0;
            if($(this).is(':checked') && $(this).attr('data-coursename') !=""){

                    var Cname = $(this).attr('data-coursename');
                    var Fname = $(this).attr('data-fieldname');
                    var cat =  'Category ' + $(this).attr('data-cat');

                    tbody = '<tr><td>'+Fname+'</td><td>'+cat+'</td><td>'+Cname+'</td></tr>';

                    $(tbody).appendTo($("#selectedCoursesTableWA > tbody"));
                    validated2 = 1;
            }else{
                validated2 = 0;
                return false;
            }
            if($(this).is(':checked') && $(this).is(':disabled')){
                validated2 = 0;
                return false;
            }
            
        });
        if(check_boxes1.length == 0){
                validated1 = 1;
            }
        if(check_boxes2.length == 0){
            validated2 = 1;
        }
        console.log(validated1,validated2);
        if(validated1 == 1 && validated2 ==1){
            $('.validate_'+type).hide();
            $('#CourseModalWA').modal().show();
        }
        else{
            $('.validate_'+type).hide();
            check_boxes1.each(function(){
                if($(this).is(':checked') && $(this).attr('data-coursename') != ""){
                    cat1_validate = 1;
                    return false;
                }else{
                    cat1_validate = 0;
                }   
            });
            if(cat1_validate == 0){
                check_boxes1.each(function(){
                    $(this).closest('tr').find('.validate_'+type+'.cat_1').show();
                });
                //console.log('.validate_'+type);
            }
            check_boxes2.each(function(){
                if($(this).is(':checked') && $(this).attr('data-coursename') == ""){
                    $(this).closest('tr').find('.validate_'+type).show();
                }                
                if($(this).is(':checked') && $(this).is(':disabled')){
                    $(this).closest('tr').find('.validate2').show();
                }

            });


            location.href = "#";
            location.href = "#course_"+type;
            var scrollLocation = $(".app-body").scrollTop();
            $(".app-body").scrollTop(scrollLocation - 150);
            
            
        }
    }
}
</script>
<script>
//checkbox javascript Work Area-----------------
$(".unregWA").click(function(){
    
    var type = $(this).attr('data-type');
    var cat = $(this).attr('data-cat');

    //console.log(type,cat);

    var checkboxes2;
    var checkboxes2unreg;
    var checkboxes1;
    var checkboxes1unreg;
    var checkboxes3;
    var checkboxes3unreg;

    var checkboxes3 = $(this).closest('table').find('.form-check-input');
    var checkboxes3unreg = $(this).closest('table').find('.unregWA');

    
    checkboxes1 = $(this).closest('table').find('.type_'+type+'.cat_1');
    checkboxes1unreg = $(this).closest('table').find('.unregWA.type_'+type+'.cat_1');

    checkboxes2 = $(this).closest('table').find('.type_'+type+'.cat_2');
    checkboxes2unreg = $(this).closest('table').find('.unregWA.type_'+type+'.cat_2');

    $('#waButton').attr('data-field',type);
    $('#waButton').attr('data-category',cat);

    if(cat == 2){

        if($(this).is(':checked')){
            checkboxes3.attr('disabled',true);
            checkboxes1unreg.attr('disabled',false);
            checkboxes2unreg.attr('disabled',false);

            checkboxes2.prop('checked',true);
        }else{

            $('.validate_'+type).hide();
            $('.validate2').hide();

            checkboxes3unreg.attr('disabled',false);

            checkboxes2unreg.prop('checked',false);
            checkboxes1unreg.prop('checked',false);
            
        }

    }else{

        if($(this).is(':checked')){
            checkboxes3.attr('disabled',true);
            checkboxes1unreg.attr('disabled',true);
            $(this).attr('disabled',false);
            checkboxes2unreg.attr('disabled',false);
            checkboxes2.prop('checked',true);
        }else{
            $(this).closest('table').find('select').val('');

            //reset checkbox values of alternates
            $(this).closest('table').find('.unregWA.type_'+type+'.cat_2').closest('tr').find('select').closest('tr').find('input').attr('data-coursename','');
            $(this).closest('table').find('.unregWA.type_'+type+'.cat_2').closest('tr').find('select').closest('tr').find('input').val(''); 
            //reset table values of alternates
            $(this).closest('table').find('.unregWA.type_'+type+'.cat_2').closest('tr').find('select').closest('tr').find('.alottedYr').text('-');
            $(this).closest('table').find('.unregWA.type_'+type+'.cat_2').closest('tr').find('select').closest('tr').find('.completedYR').text('-');

            console.log($(this).closest('table').find('.unregWA.type_'+type+'.cat_2').closest('tr').find('select').closest('tr').find('input'));
            $('.validate_'+type).hide();
            $('.validate2').hide();

            checkboxes3unreg.attr('disabled',false);
            checkboxes2unreg.prop('checked',false)
        }
    }
    //console.log(checkboxes2,checkboxes2unreg);        
});
</script>
<script>
$('.alternates').on('change',function(){
    $(this).closest('tr').find('.unregWA').attr('data-coursename',$(this).find('option:selected').attr('data-cname'));
    $(this).closest('tr').find('.unregWA').val($(this).val());

    $(this).closest('tr').find('.completedYR').text('');
    $(this).closest('tr').find('.completedYR').text($(this).find('option:selected').attr('data-completedYR'));

    $(this).closest('tr').find('.alottedYr').text('');
    $(this).closest('tr').find('.alottedYr').text($(this).find('option:selected').attr('data-alottedYR'));

    if($(this).find('option:selected').attr('data-cname') != ""){
        $(this).closest('td').find('.error').hide();
    }else{
        if($(this).closest('tr').find('input').attr('data-chk')){
            $(this).closest('td').find('.error').show();
        }
    }
    if($(this).find('option:selected').attr('data-completedYR') == '2021' || $(this).find('option:selected').attr('data-completedYR') == 'Yet to Complete' || $(this).find('option:selected').attr('data-completedYR') == '-'){
        $(this).closest('tr').find('input').attr('disabled',false);
        $(this).closest('td').find('.validate2').hide();

    }else{
        $(this).closest('tr').find('input').attr('disabled',true);
        $(this).closest('td').find('.validate2').show();
    }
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