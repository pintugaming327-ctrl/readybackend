<?php
$datetime1 = new DateTime($course['expiry']);
date_default_timezone_set('Asia/Kolkata');
$datetime2 = new DateTime(date('Y-m-d H:i:s'));
$interval = date_diff($datetime2,$datetime1);
$difftim = $interval->format('%R%a%h%i%s');
$diff = $interval->format('%R%a');
$remain = $diff;
$remain2 = $difftim;
//minified version for faster loading
?>
<div class="course-card-wrapper col-12 col-md-6 col-lg-4 col-xl-3 p-4 p-md-6" data-track="{{$course['track']}}" data-progress="{{$course['progress']}}"> <div class="card rounded-bottom pt-0"> <a @if($remain2 <=0) href="javascript:void(0)" href="{{route('courses.show',$course['slug'])}}" @else href="{{route('courses.show',$course['slug'])}}" @endif> <div class="container d-flex flex-column justify-content-between best-course-pic rounded-top p-0" style="background-image: url({{$course['image']}})"> <div class="top-row"> <div class="tooltip-container rounded-right rounded-top float-left"> <span class="tooltip-css">{{$course['track']}}/ @if(strlen(strip_tags($course['category']))>14){{substr(strip_tags(ucwords($course['category'])), 0, 11)}}...@else{{strip_tags(ucwords($course['category']))}}@endif</span> </div><div class="tooltip-container rounded-left rounded-top float-right"> <span class="tooltip-css">{{$course['difficulty']}}</span> </div></div><div class="bottom-row"> <div class="tooltip-container rounded-right float-left"> <span class="tooltip-css">Allocated Year :{{date("Y", strtotime($course['created']))}}</span> </div>@if($course['course_type']==1) <div class="tooltip-container rounded-left float-right"> <span class="tooltip-css">In-House</span> </div>@endif </div></div></a> <div class="best-course-text d-inline-block w-100 p-2"> <div class="course-title headline relative-position d-flex justify-content-between" style="margin-top: 2px;"> <h5><a class="customtooltip" title="{{$course['name']}}" @if($remain2 <=0) href="javascript:void(0)" @else href="{{route('courses.show',$course['slug'])}}" @endif> @if(strlen(strip_tags($course['name']))>25){{substr(strip_tags(ucwords($course['name'])), 0, 22)}}...@else{{strip_tags(ucwords($course['name']))}}@endif</a></h5> <a href="javascript:void(0)" data-toggle="modal" data-target="{{$modalTarget}}" data-courseName="{{$course['name']}}" data-courseId="{{$course['id']}}" >View Details</a> </div><div class="course-meta d-inline-block w-100"> <div class="d-inline-block w-100 0 mt-2"> <div class="row"> <div class="col-md-12"> <span class="course-category" style="display: flex;"> <h6 style="flex: 1;">Average Rating</h6> @if(isset($course['rating'])) <ul class="ratingStar"> @for($i=1; $i<=(int)$course['rating']; $i++) <li><i class="fa fa-star"></i></li>@endfor </ul> @else <ul class="ratingStar unselectable invisible"> <li><i class="fa fa-star"></i></li></ul> @endif </span> </div></div><div class="row"> <div class="col-md-12"> <span class="course-author float-right">{{$course['students']}}&nbsp;Trainees</span><span> @if($remain2 <=0) <p style="margin-bottom: auto;font-size: 13px;" class="courseexpired">Expired <a style="color: black">|</a><a class="renewal" data-id="{{$course['id']}}" id="date_{{$course['id']}}" href="#" data-course="{{$course['id']}}" style="color: green" data-toggle="popover" title="" data-content="<div id=&quot;popover-content&quot;> <form role=&quot;form&quot; method=&quot;post&quot; action=&quot;{{url("user/renewCourse")}}&quot;> <input type=&quot;hidden&quot; name=&quot;_token&quot; value=&quot;{{csrf_token()}}&quot;> <div class=&quot;form-group&quot;> <label>Select Extension Date</label> <div class=&quot;input-group dateP&quot; id=&quot;datetimepicker1&quot;> <input disabled type=&quot;text&quot; id=&quot;datepicker123&quot; class=&quot;form-control &quot; placeholder=&quot;Select Date&quot;/> <i class=&quot;fas fa-calendar&quot; style=&quot;scale: 2;&quot; aria-hidden=&quot;true&quot;></i> </div><input type=&quot;hidden&quot; name=&quot;course_year&quot; id=&quot;datepicker1&quot; class=&quot;form-control&quot;> <input type=&quot;hidden&quot; name=&quot;course_code&quot; value=&quot;{{$course['id']}}&quot;/> <div id=&quot;datepicker_{{$course['id']}}&quot; style=&quot;display: none;&quot;></div></div><div class=&quot;form-group&quot;> <button class=&quot;btn btn-primary btn-block renewal_button&quot; id=&quot;submit_{{$course['id']}}&quot; onClick=&quot;processingLoader()&quot;disabled>Renew Course</button> </div></form> </div>" data-original-title="<div style=&quot;flex: 1;&quot;>{{$course['name']}}</div><div class=&quot;close_popover&quot;>×</div>"> RENEW COURSE</a></p>@else <p class="coursesuccess"> <?php $remain1=str_replace("+"," ",$remain); ?>{{$remain1}}&nbsp;Days Remaining @endif </span> </div></div></div><div class="progress my-2"> @if ($course['progress'] >=100) <div class="progress-bar" style="width:100%">100% @lang('labels.backend.dashboard.completed')</div>@else <div class="progress-bar" style="width:{{$course['progress']}}%">{{$course['progress']}}% @lang('labels.backend.dashboard.completed')</div>@endif </div>@if($course['progress'] >=100) @if (in_array($course['id'],$completed_courses)) <div class="alert alert-success px-1 text-center mb-0" style="margin-top: 0.2rem;"> You're Certified for this course on&nbsp;{{$course['completion_date']}}</div>@else <form method="post" action="{{route('admin.certificates.generate')}}"> @csrf <input type="hidden" value="{{$course['id']}}" name="course_id"> <button class="btn btn-success btn-block text-white mb-3 text-uppercase font-weight-bold" id="finish">@lang('labels.frontend.course.finish_course')</button> </form> @endif @else <div class="alert alert-success px-1 text-center mb-0 unselectable invisible"> You're not Certified for this course </div>@endif </div></div></div></div>
@php
/*
<div class="course-card-wrapper col-12 col-md-6 col-lg-4 col-xl-3 p-4 p-md-6" data-track="{{$course['track']}}" data-progress="{{$course['progress']}}">
    <div class="card rounded-bottom pt-0">
        <a @if($remain2 <= 0) href="javascript:void(0)" href="{{ route('courses.show',$course['slug'])}}" @else href="{{ route('courses.show',$course['slug'])}}" @endif>
            <div class="container d-flex flex-column justify-content-between best-course-pic rounded-top p-0" style="background-image: url({{$course['image']}})">
                <div class="top-row">
                    <div class="tooltip-container rounded-right rounded-top float-left">
                        <span class="tooltip-css">{{$course['track']}} / @if(strlen(strip_tags($course['category']))>14){{substr(strip_tags(ucwords($course['category'])), 0, 11)}}...@else{{strip_tags(ucwords($course['category']))}}@endif</span>
                    </div>
                    <div class="tooltip-container rounded-left rounded-top float-right">
                        <span class="tooltip-css">{{$course['difficulty']}}</span>
                    </div>
                </div>
                <div class="bottom-row">
                    <div class="tooltip-container rounded-right float-left">
                        <span class="tooltip-css">Allocated Year : {{date("Y", strtotime($course['created'])) }}</span>
                    </div>
                    @if($course['course_type']==1)
                    <div class="tooltip-container rounded-left float-right">
                        <span class="tooltip-css">In-House</span>
                    </div>
                    @endif
                </div>
            </div>
        </a>
        <div class="best-course-text d-inline-block w-100 p-2">
            <div class="course-title headline relative-position d-flex justify-content-between" style="margin-top: 2px;">
                <h5><a class="customtooltip" title="{{$course['name']}}" @if($remain2 <= 0) href="javascript:void(0)" @else href="{{ route('courses.show',$course['slug'])}}" @endif> @if(strlen(strip_tags($course['name']))>25){{substr(strip_tags(ucwords($course['name'])), 0, 22)}}...@else{{strip_tags(ucwords($course['name']))}}@endif</a></h5>
                <a href="javascript:void(0)" data-toggle="modal" data-target="{{$modalTarget}}" data-courseName="{{$course['name']}}" data-courseId="{{$course['id']}}" >View Details</a>
            </div>
            <div class="course-meta d-inline-block w-100">
                <div class="d-inline-block w-100 0 mt-2">
                    <div class="row">
                        <div class="col-md-12">
                            <span class="course-category" style="display: flex;">
                                <h6 style="flex: 1;">Average Rating</h6>
                                @if(isset($course['rating']))
                                <ul class="ratingStar">
                                    @for($i=1; $i<=(int)$course['rating']; $i++)
                                        <li><i class="fa fa-star"></i></li>
                                    @endfor
                                </ul>
                                @else
                                <ul class="ratingStar unselectable invisible">
                                        <li><i class="fa fa-star"></i></li>
                                </ul>
                                @endif
                            </span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <span class="course-author float-right">{{$course['students']}}&nbsp;Trainees</span><span>
                                @if($remain2 <= 0)
                                <p style="margin-bottom: auto;font-size: 13px;" class="courseexpired">Expired <a style="color: black">|</a><a class="renewal" data-id="{{$course['id']}}" id="date_{{$course['id']}}" href="#" data-course="{{$course['id']}}" style="color: green" data-toggle="popover" title="" data-content="<div id=&quot;popover-content&quot;>
                                                <form role=&quot;form&quot; method=&quot;post&quot; action=&quot;{{url("user/renewCourse")}}&quot;>
                                                <input type=&quot;hidden&quot; name=&quot;_token&quot; value=&quot;{{csrf_token()}}&quot;>
                                                    <div class=&quot;form-group&quot;>
                                                        <label>Select Extension Date</label>
                                                        <div class=&quot;input-group dateP&quot; id=&quot;datetimepicker1&quot;>
                                                            <input disabled type=&quot;text&quot; id=&quot;datepicker123&quot; class=&quot;form-control &quot; placeholder=&quot;Select Date&quot; />
                                                            <i class=&quot;fas fa-calendar&quot; style=&quot;scale: 2;&quot; aria-hidden=&quot;true&quot;></i>
                                                        </div>
                                                            <input type=&quot;hidden&quot; name=&quot;course_year&quot; id=&quot;datepicker1&quot; class=&quot;form-control&quot;>
                                                            <input type=&quot;hidden&quot; name=&quot;course_code&quot; value=&quot;{{$course['id']}}&quot;/>
                                                        
                                                        <div id=&quot;datepicker_{{$course['id']}}&quot; style=&quot;display: none;&quot;></div>
                                                    </div>
                                                    <div class=&quot;form-group&quot;>
                                                        <button class=&quot;btn btn-primary btn-block renewal_button&quot; id=&quot;submit_{{$course['id']}}&quot; onClick=&quot;processingLoader()&quot;disabled>Renew Course</button>
                                                    </div>
                                                </form>
                                            </div>" data-original-title="<div style=&quot;flex: 1;&quot;>{{$course['name']}}</div><div class=&quot;close_popover&quot;>×</div>"> RENEW COURSE</a></p>
                                @else
                                <p class="coursesuccess">
                                    <?php $remain1 = str_replace("+"," ",$remain); ?>
                                    {{$remain1}}&nbsp;Days Remaining			
                                @endif	
                            </span>
                        </div>
                    </div>
                </div>
                <div class="progress my-2">
                    @if ($course['progress'] >= 100)
                        <div class="progress-bar" style="width:100%">100% @lang('labels.backend.dashboard.completed')</div>
                    @else
                        <div class="progress-bar" style="width:{{$course['progress']}}%">{{$course['progress']}}% @lang('labels.backend.dashboard.completed')</div>
                    @endif
                </div>
                @if($course['progress'] >= 100)
                    @if (in_array($course['id'],$completed_courses))
                        <div class="alert alert-success px-1 text-center mb-0" style="margin-top: 0.2rem;">
                            You're Certified for this course on&nbsp;
                            {{$course['completion_date']}}
                        </div>
                    @else
                        <form method="post" action="{{route('admin.certificates.generate')}}">
                            @csrf
                            <input type="hidden" value="{{$course['id']}}" name="course_id">
                            <button class="btn btn-success btn-block text-white mb-3 text-uppercase font-weight-bold" id="finish">@lang('labels.frontend.course.finish_course')</button>
                        </form>
                    @endif
                @else
                <div class="alert alert-success px-1 text-center mb-0 unselectable invisible">
                    You're not Certified for this course
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
*/
@endphp

