@extends('backend.layouts.app')

@section('title', __('strings.backend.dashboard.title').' | '.app_name())

@push('after-styles')
<!--script src="http://demo.itsolutionstuff.com/plugin/jquery.js"></script-->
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

}.app-footer {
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
.ui-state-highlight, .ui-widget-content .ui-state-highlight, .ui-widget-header .ui-state-highlight {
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
</style>
@endpush

@section('content')

<div class="row">
    <div class="col">
		

        <form method="GET">
            <div class="filterPanelSt MyCourses">
                <div class="row">
                    <!--01-->
                    <div class="col-xs-12 col-md-1 filtBg" style="max-width:10%">Filter by</div>
                    <!--./01-->
                    <!--/01-->

                    <div class="col vMiddle" style="padding-right: 0px !important;">
                        <div class="form-group">
                            <select class="form-control" name="course_year" id="course_year">
                                @foreach($allyears as $all)
                                    @if(isset($_GET['course_year']))
                                        @if(base64_decode($_GET['course_year']) == $all->year)
                                            <option value="{{base64_encode($all->year)}}" selected >{{$all->year}} </option>
                                        @else
                                            <option value="{{base64_encode($all->year)}}">{{$all->year}} </option>
                                        @endif
                                    @else
                                        @if($all->id == $years->id)
                                            <option value="{{base64_encode($all->year)}}" >{{$all->year}} </option>
                                        @else
                                            <option value="{{base64_encode($all->year)}}">{{$all->year}} </option>
                                        @endif
                                    @endif
                                @endforeach
                                <!-- <option value="">Year Of Allocation</option> -->
                                <!-- <option value="1" {{isset($_GET['course_year']) && strip_tags($_GET['course_year']) =="1"? 'selected':''}}>Current Year Courses </option>
                                <option value="2" {{isset($_GET['course_year']) && strip_tags($_GET['course_year']) =="2"? 'selected':''}}>Previous Year Courses </option> -->
                            </select>   
                        </div>
                    </div>
                    <!--/01-->

                    <!-- <div class="col vMiddle " >
                        <div class="form-group">
                            <div class="input-group toText">
                                <div class="input-group date">
                                    <input class="form-control" id="start_date" type="text" readonly="" value="{{isset($_GET['start_date']) ? strip_tags(base64_decode($_GET['start_date'])):''}}">

                                    <input class="form-control" id="hstart_date" name="start_date" type="hidden" readonly="" value="{{isset($_GET['start_date']) ? strip_tags(base64_decode($_GET['start_date'])):''}}">

                                    <span class="input-group-addon"> <i class="fa fa-calendar dicion" style="padding: 10px;"></i>
                                    </span></div>
                            </div>
                        </div>
                    </div> -->
                    <!--/01--> 
                    <!--/01-->
                    <!-- <div class="col vMiddle" style="padding-right: 0px !important;">
                        <div class="form-group">  
                            <div class="input-group">
                                <div class="input-group date">
                                    <input class="form-control" type="text" readonly="" id="end_date" value="{{isset($_GET['end_date']) ? strip_tags(base64_decode($_GET['end_date'])):''}}">

                                    <input class="form-control" type="hidden" readonly="" name="end_date" id="hend_date" value="{{isset($_GET['end_date']) ? strip_tags(base64_decode($_GET['end_date'])):''}}">
                                    <span class="input-group-addon">
                                        <i class="fa fa-calendar dicion" style="padding: 10px;"></i></span>
                                </div>
                            </div>
                        </div>
                    </div> -->
                    <div class="col vMiddle" style="padding-right: 0px !important;">
                        <div class="form-group">
                            <select class="form-control" name="track_id" id="selecttrack">
                                <option value="">Select Track</option>
                                @foreach($track as $lev)
                                @if(isset($_GET['track_id']))
                                    @if(base64_encode($lev->id)==$_GET['track_id'])
                                        <option value="{{base64_encode($lev->id)}}" selected>{{$lev->name}} </option>
                                    @else
                                        <option value="{{base64_encode($lev->id)}}">{{$lev->name}} </option>
                                    @endif
                                @else
                                    <option value="{{base64_encode($lev->id)}}">{{$lev->name}} </option>
                                @endif
                                @endforeach
                            </select>   
                        </div>
                    </div>
                    <div class="col vMiddle" style="padding-right: 0px !important;">
                        <div class="form-group">
                            <!-- <select class="form-control" name="category">
                                <option value="">Select Category</option>
                                @foreach($category as $cat)
                                    @if(isset($_GET['category']))
                                    @if(base64_encode($cat->id)==$_GET['category'])
                                        <option value="{{base64_encode($cat->id)}}" selected="">{{$cat->name}} </option>
                                    @else
                                        <option value="{{base64_encode($cat->id)}}">{{$cat->name}} </option>
                                    @endif
                                    @else
                                        <option value="{{base64_encode($cat->id)}}">{{$cat->name}} </option>
                                    @endif
                                @endforeach
                            </select> -->   
                            <select class="form-control" name="category" id="category_id">
                                <option value="">Select Category</option>
                            </select>
                        </div>
                    </div>

                    <div class="col vMiddle" style="padding-right: 0px !important;">
                        <div class="form-group">
                            <select class="form-control" name="difficulty">
                                <option value="">Select Expertise</option>
                                @foreach($level as $lev)
                                @if(isset($_GET['difficulty']))
                                    @if(base64_encode($lev->id)==$_GET['difficulty'])
                                        <option value="{{base64_encode($lev->id)}}" selected>{{$lev->name}} </option>
                                    @else
                                        <option value="{{base64_encode($lev->id)}}">{{$lev->name}} </option>
                                    @endif
                                @else
                                    <option value="{{base64_encode($lev->id)}}">{{$lev->name}} </option>
                                @endif
                                @endforeach
                            </select>   
                        </div>
                    </div>

                    
                    <!--/01-->
                    <!--/01-->
                    <div class="col vMiddle text-left" style="padding-right: 0px !important;">
                        <button type="submit" class="btn  btn-success go">Go</button> &nbsp; &nbsp;
                        <a href="javascript:void(0);" onclick="reset();" class="btn btn-danger">Reset</a>
                    </div>
                    <!--/01-->

                </div>
            </div>
        </form>
        <!--  <div class="totalViewSection">
              <div class="row">
        <!--box 1-
        <div class="col">
            <div class="cardPanel">
                <i class="fa fa-file-text float-left"></i>{{ count($completed_course) }}
                <span>Total Completed Courses </span> 
            </div>
        </div>  
        <!--./box 1-
        <!--box 1-
        <div class="col">
        <div class="cardPanel">
            <i class="fa fa-university float-left"></i>@if(count($purchased_courses) > count($completed_course)) {{  count($purchased_courses) - count($completed_course)}} @else {{count($purchased_courses)}} @endif
            
            <span>Courses in Progress</span> 
        </div>  
        </div>  
        <!--./box 1
        <!--box 1
       <div class="col">
       <div class="cardPanel">
           <i class="fa fa-users float-left"></i> @if(count($purchased_courses) > count($completed_course)){{ count($purchased_courses) - count($completed_course) }}@else {{count($purchased_courses)}} @endif
           
           <span>Courses yet to be Started</span> 
       </div>  
       </div>  
        <!--./box 1
        <!--box 1
       <div class="col">
       <div class="cardPanel">
           <i class="fa fa-industry float-left"></i>
            {{count($in_house_purchased_courses)}}  
           <span>In House Courses Accepted</span> 
       </div>  
       </div>  
        <!--./box 1
        <!--box 1
       <div class="col">
       <div class="cardPanel">
           <i class="fa fa-user-plus float-left"></i>{{count($in_house_completed_course)}} 
         
           <span>In House Courses Completed</span> 
       </div>  
       </div>  
        <!--./box 1
       </div>
                   
                   
                    
   </div> -->



        <div class="card mt-4">  
            <div class="card-header">             
            <div class="card-tittle d-inline"> @lang('labels.backend.dashboard.my_courses') </div>
            <div class="float-right">
                
                        <p style="color:#000"><b>@lang('labels.backend.dashboard.current_year_label') :</b> {{$years->year}}</p>
                
                
            </div>
        </div>
            <!-- <div class="dropdown pull-right coursesStatusBox">
                                                       <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
                                                         Courses Status <span>({{count($purchased_courses)}})</span>
                                                       </button>
                                                       <div class="dropdown-menu">
                                                         <a class="dropdown-item" href="{{route('admin.mycourse.index')}}">Assigned ({{count($purchased_courses)}})</a>
                                                         <a class="dropdown-item" href="{{route('admin.mycourse.completedcourses')}}">Completed ({{count($completed_course)}})</a>
                                                         <a class="dropdown-item" href="{{route('admin.mycourse.ongoingcourses')}}">In Progress (@if(count($purchased_courses) > count($completed_course)){{ count($purchased_courses) - count($completed_course) }}@else {{count($purchased_courses)}} @endif)</a>
                                                         <a class="dropdown-item" href="{{route('admin.mycourse.ongoingcourses')}}">Yet to be Started (@if(count($purchased_courses) > count($completed_course)){{ count($purchased_courses) - count($completed_course) }}@else {{count($purchased_courses)}} @endif)</a>
                                                       </div>
                                               </div>  -->

            <!--filter Box-->
            <div class="filterPanel f-box-2">
                <div class="row totalViewSection" style="margin-bottom:0">
                    <!--box 1-->   
                    <div class="col showSingle" target="1">
                        <div class="cardPanel1">
                            <i class="fa fa-users float-left"></i>
                            {{$totAssign}}       
                            <span>Assigned</span> 
                        </div>  

                    </div>  
                    <!--./box 1-->    

                    <!--box 1-->   
                    <!--<div class="col">
                                        <a href="{{route('admin.mycourse.completedcourses')}}">
                    <div class="cardPanel">
                        <i class="fa fa-check float-left"></i>
                                {{count($completed_course)}}        
                        <span>Completed</span> 
                    </div>  
                                </a>
                    </div>  -->

                    <div class="col showSingle" target="2">
                        <div class="cardPanel1">
                            <i class="fa fa-check float-left"></i>
                            {{$totCompleted}}        
                            <span>Completed</span> 
                        </div> 
                    </div> 

                    <!--./box 1-->
                    <!--box 1-->   
                    <!--<div class="col">
                                <a href="{{route('admin.mycourse.ongoingcourses')}}">
                    <div class="cardPanel">
                        <i class="fa fa-spinner float-left"></i>
                      @if(count($purchased_courses) > count($completed_course)){{ count($purchased_courses) - count($completed_course) }}@else {{count($purchased_courses)}} @endif
                        <span>In Progress</span> 
                    </div>  
                                </a>
                    </div>-->  
                    <div class="col showSingle" target="3">
                        <div class="cardPanel1">
                            <i class="fa fa-spinner float-left"></i>
                            {{$totInProgress}}
                            <span>In Progress</span> 
                        </div>  

                    </div>
                    <!--./box 1-->
                    <!--box 1-->   
                    <div class="col showSingle" target="4">

                        <div class="cardPanel1">
                            <i class="fa fa-user-plus float-left"></i> 
                            {{$totYetToStart}}
                            <span>Yet to be Started</span> 
                        </div>  

                    </div>  
                    <!--./box 1-->	
                </div>
            </div>
            <!--filter Box-->

            <!--card-header-->
            <div class="card-body">
                <div id="div1" class="targetDiv" style="display:none;">
                    <div class="row">

                        @if(auth()->user()->hasRole('student'))


                        @if(count($pending_orders) > 0)
                        <div class="col-12">
                            <h4>@lang('labels.backend.dashboard.pending_orders')</h4>
                        </div>
                        <div class="col-12 text-center">

                            <table class="table table table-bordered table-striped">
                                <thead>
                                    <tr>

                                        <th>@lang('labels.general.sr_no')</th>
                                        <th>@lang('labels.backend.orders.fields.reference_no')</th>
                                        <th>@lang('labels.backend.orders.fields.items')</th>
                                        <th>@lang('labels.backend.orders.fields.amount')
                                            <small>(in {{$appCurrency['symbol']}})</small>
                                        </th>
                                        <th>@lang('labels.backend.orders.fields.payment_status.title')</th>
                                        <th>@lang('labels.backend.orders.fields.date')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pending_orders as $key=>$item)
                                    @php $key++ @endphp
                                    <tr>
                                        <td>
                                            {{$key}}
                                        </td>
                                        <td>
                                            {{$item->reference_no}}
                                        </td>
                                        <td>
                                            @foreach($item->items as $key=>$subitem)
                                            @php $key++ @endphp
                                            @if($subitem->item != null)
                                            {{$key.'. '.$subitem->item->title}} <br>
                                            @endif
                                            @endforeach
                                        </td>
                                        <td>
                                            {{$item->amount}}
                                        </td>
                                        <td>
                                            @if($item->status == 0)
                                            @lang('labels.backend.dashboard.pending')
                                            @elseif($item->status == 1)
                                            @lang('labels.backend.dashboard.success')
                                            @elseif($item->status == 2)
                                            @lang('labels.backend.dashboard.failed')
                                            @endif
                                        </td>
                                        <td>
                                            {{$item->created_at->format('d-m-Y h:i:s')}}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @endif

                        @if(count($assignCourses) > 0)
                            @foreach($assignCourses as $item)
                            @php
                                $item->progress=$item->progress();
                                if($item->progress()>100){
                                    $item->progress="100"; 
                                }
						
                                $moodle_course_ref_id=$item['moodle_course_ref_id'];
                                if($moodle_course_ref_id>0 && $item->progress < 100){
                                    $is_btn=1;
                                    $laravel_course_id=$item['id'];
                                    $course_id=$moodle_course_ref_id;
                                    $user_id=$logged_in_user['id'];
                                    //echo '<pre>'; print_r('user_id'. $user_id); print_r('course_id'.  $course_id);print_r('lcourse_id'.  $laravel_course_id );echo '</pre>';

                                    $ch = curl_init();
                                    curl_setopt($ch, CURLOPT_URL, "http://companydemo.in/apps/moodle/new-course-completion-status.php?userid=".$user_id."&course=".$course_id);
                                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
                                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

                                    $output = curl_exec($ch);
                                    curl_close($ch);
                                    $res = json_decode($output);
                                    //print_r($res);
                                    if(!empty($res))
                                    {
                                        $user_grade=$res->user_grade;
                                        //$user_grade=0;
                                        $item->progress=$user_grade;
                                    }else
                                    {
                                        $user_grade=0;
                                        $user_grade=$res->user_grade_cal;
                                        $item->progress=$user_grade;
                                    }

                                    }
                                    else
                                    {
                                        $is_btn=0;
                                    }
                            @endphp
                        <div class="col-md-3">
                            <div class="best-course-pic-text position-relative border">
								<?php
									$datetime1 = new DateTime($item->orderdates);
									date_default_timezone_set('Asia/Kolkata');
									$now = $currentTime = date('Y-m-d H:i:s');
									$datetime2 = new DateTime($now);
									$interval = date_diff($datetime2,$datetime1);
                                    $difftim = $interval->format('%R%a%h%i%s');
									$diff = $interval->format('%R%a');
									$remain = $diff;
									$remain2 = $difftim;
								?>
								
								@if($item->course_enrollment_type_id=="1" || $item->course_enrollment_type_id=="2")
								@if($remain2 <= 0)
                                <div class="best-course-pic position-relative overflow-hidden"
                                     @if($item->course_image != "") style="background-image: url({{asset('storage/uploads/'.$item->course_image)}})" @else style="background-image: url({{asset('email/Sample-Course.png')}})" @endif>

                                    @if(isset($level))
                                    @foreach($level as $leveldata)
                                    @if(($item->difficulty_id)==($leveldata->id))
                                    <div class="course-tooltip1">
                                        <span class="tooltip-label1 float-right">{{$leveldata->name}}</span>
                                    </div>
                                    @endif
                                    @endforeach
                                    @endif

                                    @if(isset($category) && isset($track))
	                                	@foreach($category as $categorydata)
	                                	@foreach($track as $trackdata)
	                                 		@if(($item->category_id)==($categorydata->id) && ($item->track_id)==($trackdata->id))
												<div class="course-tooltip1">
													<span class="tooltip-label1 float-left">{{$trackdata->name}} / <span data-toggle="tooltip" title="{{$categorydata->name}}">@if(strlen(strip_tags($categorydata->name))>14){{substr(strip_tags(ucwords($categorydata->name)), 0, 11)}}...@else{{strip_tags(ucwords($categorydata->name))}}@endif </span></span>
				                                </div>
											@endif
	                                	@endforeach
	                                	@endforeach
                                	@endif
                                    <div class="course-tooltip1 allocated">
                                        <span class="tooltip-label1">Allocated Year : {{date("Y", strtotime($item->createdat)) }}</span>
                                    </div>
                                    @if($item->course_type==1)
                                        <div class="course-tooltip1 allocated">
                                            <span class="tooltip-label1 float-right">In-House</span>
                                        </div>
                                    @endif
                                    <!-- <div class="course-rate ul-li">
                                        <ul>
                                            @for($i=1; $i<=(int)$item->rating; $i++)
                                                <li><i class="fas fa-star"></i></li>
                                            @endfor
                                        </ul>
                                    </div> -->
                                </div>
								@else
								<a href="{{ route('courses.show', [$item->slug]) }}">	
								<div class="best-course-pic position-relative overflow-hidden"
                                     @if($item->course_image != "") style="background-image: url({{asset('storage/uploads/'.$item->course_image)}})" @else style="background-image: url({{asset('email/Sample-Course.png')}})" @endif>

                                     @if(isset($level))
                                     @foreach($level as $leveldata)
                                     @if(($item->difficulty_id)==($leveldata->id))
                                     <div class="course-tooltip1">
                                        <span class="tooltip-label1 float-right">{{$leveldata->name}} </span>
                                    </div>
                                    @endif
                                    @endforeach
                                    @endif

                                    @if(isset($category) && isset($track))
	                                	@foreach($category as $categorydata)
	                                	@foreach($track as $trackdata)
	                                 		@if(($item->category_id)==($categorydata->id) && ($item->track_id)==($trackdata->id))
												<div class="course-tooltip1">
													<span class="tooltip-label1 float-left">{{$trackdata->name}} / <span data-toggle="tooltip"  title="{{$categorydata->name}}"> @if(strlen(strip_tags($categorydata->name))>14){{substr(strip_tags(ucwords($categorydata->name)), 0, 11)}}...@else{{strip_tags(ucwords($categorydata->name))}}@endif </span></span>
				                                </div>
											@endif
	                                	@endforeach
	                                	@endforeach
                                	@endif
                                    <div class="course-tooltip1 allocated">
                                        <span class="tooltip-label1">Allocated Year : {{date("Y", strtotime($item->createdat)) }}</span>
                                    </div>
                                    @if($item->course_type==1)
                                        <div class="course-tooltip1 allocated">
                                            <span class="tooltip-label1 float-right">In-House</span>
                                        </div>
                                    @endif
								</div>
								</a>
								@endif
								@else
								@if($completionArr[$item->id]['active'] < 0)
                                <div class="best-course-pic position-relative overflow-hidden"
                                     @if($item->course_image != "") style="background-image: url({{asset('storage/uploads/'.$item->course_image)}})" @else style="background-image: url({{asset('email/Sample-Course.png')}})" @endif>

                                     @if(isset($level))
                                     @foreach($level as $leveldata)
                                     @if(($item->difficulty_id)==($leveldata->id))
                                     <div class="course-tooltip1">
                                        <span class="tooltip-label1 float-right">{{$leveldata->name}}</span>
                                    </div>
                                    @endif
                                    @endforeach
                                    @endif

                                    @if(isset($category) && isset($track))
	                                	@foreach($category as $categorydata)
	                                	@foreach($track as $trackdata)
	                                 		@if(($item->category_id)==($categorydata->id) && ($item->track_id)==($trackdata->id))
												<div class="course-tooltip1">
													<span class="tooltip-label1 float-left">{{$trackdata->name}} / <span data-toggle="tooltip" title="{{$categorydata->name}}">@if(strlen(strip_tags($categorydata->name))>14){{substr(strip_tags(ucwords($categorydata->name)), 0, 11)}}...@else{{strip_tags(ucwords($categorydata->name))}}@endif </span></span>
				                                </div>
											@endif
	                                	@endforeach
	                                	@endforeach
                                	@endif

                                    <div class="course-tooltip1 allocated">
                                        <span class="tooltip-label1">Allocated Year : {{date("Y", strtotime($item->createdat)) }}</span>
                                    </div>
                                    @if($item->course_type==1)
                                        <div class="course-tooltip1 allocated">
                                            <span class="tooltip-label1 float-right">In-House</span>
                                        </div>
                                    @endif
								</div>
								@endif
                                @if($completionArr[$item->id]['completion_days'] > -1)
								<a href="{{ route('courses.show', [$item->slug]) }}">
								<div class="best-course-pic position-relative overflow-hidden"
                                     @if($item->course_image != "") style="background-image: url({{asset('storage/uploads/'.$item->course_image)}})" @else style="background-image: url({{asset('email/Sample-Course.png')}})" @endif>

                                     @if(isset($level))
                                     @foreach($level as $leveldata)
                                     @if(($item->difficulty_id)==($leveldata->id))
                                     <div class="course-tooltip1">
                                        <span class="tooltip-label1 float-right">{{$leveldata->name}}</span>
                                    </div>
                                    @endif
                                    @endforeach
                                    @endif

                                    @if(isset($category) && isset($track))
	                                	@foreach($category as $categorydata)
	                                	@foreach($track as $trackdata)
	                                 		@if(($item->category_id)==($categorydata->id) && ($item->track_id)==($trackdata->id))
												<div class="course-tooltip1">
													<span class="tooltip-label1 float-left">{{$trackdata->name}} / <span data-toggle="tooltip" title="{{$categorydata->name}}">@if(strlen(strip_tags($categorydata->name))>14){{substr(strip_tags(ucwords($categorydata->name)), 0, 11)}}...@else{{strip_tags(ucwords($categorydata->name))}}@endif </span></span>
				                                </div>
											@endif
	                                	@endforeach
	                                	@endforeach
                                	@endif

                                    <div class="course-tooltip1 allocated">
                                        <span class="tooltip-label1">Allocated Year : {{date("Y", strtotime($item->createdat)) }}</span>
                                    </div>
                                    @if($item->course_type==1)
                                        <div class="course-tooltip1 allocated">
                                            <span class="tooltip-label1 float-right">In-House</span>
                                        </div>
                                    @endif
								</div>
								</a>
								@endif
								@endif
                                                
								
                                <div class="best-course-text d-inline-block w-100 p-2">
                                    <div class="course-title mb20 headline relative-position">
										@if($item->course_enrollment_type_id=="1" || $item->course_enrollment_type_id=="2")
										@if($remain2 <= 0)
										
										<h5>
                                            <a href="javascript:void(0);" class="customtooltip" title="{{$item->title}}"> @if(strlen(strip_tags($item->title))>25){{substr(strip_tags(ucwords($item->title)), 0, 22)}}...@else{{strip_tags(ucwords($item->title))}}@endif</a>
                                        </h5>				
										@else
										<h5>
                                            <a class="customtooltip" title="{{$item->title}}" href="{{ route('courses.show', [$item->slug]) }}"> @if(strlen(strip_tags($item->title))>25){{substr(strip_tags(ucwords($item->title)), 0, 22)}}...@else{{strip_tags(ucwords($item->title))}}@endif</a>
                                        </h5>
                                       		
										@endif
										@else
										@if($completionArr[$item->id]['completion_days'] < 0 )
                                        <h5>
                                            <a href="javascript:void(0);"> @if(strlen(strip_tags($item->title))>25){{substr(strip_tags(ucwords($item->title)), 0, 22)}}...@else{{strip_tags(ucwords($item->title))}}@endif</a>
                                        </h5>
                                        @endif
                                        @if($completionArr[$item->id]['completion_days'] > -1)
                                        <h5>
                                            <a class="customtooltip" title="{{$item->title}}" href="{{ route('courses.show', [$item->slug]) }}"> @if(strlen(strip_tags($item->title))>25){{substr(strip_tags(ucwords($item->title)), 0, 22)}}...@else{{strip_tags(ucwords($item->title))}}@endif</a>
                                        </h5>
                                        @endif
										@endif
														
                                        
                                    </div>

                                    <div class="course-meta d-inline-block w-100 ">
                                        <div class="d-inline-block w-100 0 mt-2">

                                            <div class="row">
                                                <div class="col-md-12">
                                                    <span class="course-category">
                                                        <!-- <div class="course-rate ul-li"> -->
                                                        <h6>Average Rating</h6>        
                                                        @if(isset($item->rating))
                                                        <ul class="ratingStar" style="float: right;position: relative;margin-bottom: -20px;top: -25px;">
                                                            @for($i=1; $i<=(int)$item->rating; $i++)
                                                            <li><i class="fa fa-star"></i></li>
                                                            @endfor
                                                        </ul>
                                                        @endif
                                                        <!--  </div> -->
                                                        <!-- <a href="{{route('courses.category',['category'=>$item->category->slug])}}"
                                                           class="bg-success text-decoration-none px-2 p-1">{{$item->category->name}}</a> -->
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <span class="course-author float-right">
                                                        <?php $trainees=$item->students()->get(); ?>
                                                        {{ count($trainees) }}

                                                        @lang('labels.backend.dashboard.students') 
                                                    </span>
                                                    <span class="course-category">
														{{-- @if(!$item->isUserCertified()) --}}
														@if($item->course_enrollment_type_id=="1" || $item->course_enrollment_type_id=="2")
														@if($remain2 <= 0)
															<p class="courseexpired">Expired <a style="color: black">|</a><a class="renewal" data-iD="{{$item->id}}" id="date_{{$item->id}}" href="#" data-course="{{$item->id}}" style="color: green" data-toggle="popover" title="<div style='flex: 1;'>{{$item->title}} </div><div class='close_popover'>&times</div>" data-content='<div id="popover-content">
                                                                            <form role="form" method="post" action="{{url("user/renewCourse")}}">
                                                                                @csrf
                                                                                <div class="form-group">
                                                                                    <label>Select Extension Date</label>
                                                                                    <div class="input-group dateP" id="datetimepicker1">
                                                                                        <input disabled type="text" id="datepicker123" class="form-control " placeholder="Select Date" />
                                                                                        <i class="fas fa-calendar" style="scale: 2;" aria-hidden="true"></i>
                                                                                    </div>
                                                                                        <input type="hidden" name="course_year" id="datepicker1" class="form-control">
                                                                                        <input type="hidden" name="course_code" value="{{$item->id}}"/>
                                                                                    
                                                                                     <div id="datepicker_{{$item->id}}" style="display: none;"></div>
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <button class="btn btn-primary btn-block" id="submit_{{$item->id}}" disabled>Renew Course</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>'> RENEW COURSE</a></p>
														@else
															<p class="coursesuccess">
																<?php $remain1 = str_replace("+"," ",$remain); ?>
																{{$remain1}} Days Remaining			
														@endif	
														@else
                                                        @if($completionArr[$item->id]['completion_days'] > -1)
                                                        <p class="coursesuccess">{{$completionArr[$item->id]['completion_days']}} Days Remaining</p>
                                                        @endif
                                                        @if($completionArr[$item->id]['active'] < 0)
														<p class="courseexpired">EXPIRED</p>
                                                        @endif
														@endif
														{{-- @else
														<p class="courseexpired unselectable" style="color: white;">|</p>
														@endif --}}
                                                    </span>
                                                </div>
                                            </div>
											
                                        </div>
										@if($item->course_enrollment_type_id=="1" || $item->course_enrollment_type_id=="2")
										@if($remain2 <= 0)
                                        <div class="progress my-2">
											<div class="progress-bar"
                                                 style="width:{{$item->progress }}%">{{ $item->progress  }}
                                                %
                                                @lang('labels.backend.dashboard.completed')
                                            </div>
                                        </div>
										@else
										
										<div class="progress my-2">
											<div class="progress-bar"
                                                 style="width:{{$item->progress }}%">{{ $item->progress  }}
                                                %
                                                @lang('labels.backend.dashboard.completed')
                                            </div>
                                        </div>	
										
										@endif
										@else
										@if($completionArr[$item->id]['completion_days'] < 0 )
										<div class="progress my-2">
											<div class="progress-bar"
                                                 style="width:{{$item->progress }}%">{{ $item->progress  }}
                                                %
                                                @lang('labels.backend.dashboard.completed')
                                            </div>
                                        </div>
										@endif
                                        @if($completionArr[$item->id]['completion_days'] > -1)
                                       
										<div class="progress my-2">
											<div class="progress-bar"
                                                 style="width:{{$item->progress }}%">{{ $item->progress  }}
                                                %
                                                @lang('labels.backend.dashboard.completed')
                                            </div>
                                        </div>
										
                                        @endif
										@endif
										
                                        @if($item->progress() >= 100)
                                        @if(!$item->isUserCertified())
                                        <form method="post"
                                              action="{{route('admin.certificates.generate')}}">
                                            @csrf
                                            <input type="hidden" value="{{$item->id}}"
                                                   name="course_id">
                                            <button class="btn btn-success btn-block text-white mb-3 text-uppercase font-weight-bold"
                                                    id="finish">@lang('labels.frontend.course.finish_course')</button>
                                        </form>
                                        @else
                                        <div class="alert alert-success px-1 text-center mb-0">
                                            @lang('labels.frontend.course.certified')
                                        </div>
                                        @endif
                                        @else
                                        <div class="alert alert-success px-1 text-center mb-0 unselectable" style="color: white;background-color: white;border-color: white;">
                                        You're not Certified for this course
                                        </div>
                                        @endif
                                        @if($is_btn)
                                        <form method="post"
                                              action="{{route('admin.mycourse.completeMoodle')}}">
                                            @csrf
                                            <input type="hidden" value="{{$laravel_course_id}}"
                                                   name="course_id">
                                            <input type="hidden" value="{{$user_id}}"
                                                   name="user_id">
                                            <button class="btn btn-success btn-block text-white mb-3 text-uppercase font-weight-bold"
                                                    id="finish">Complete Course</button>
                                        </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div> 
                        @endforeach
                        @else
                        <div class="col-12 text-center">
                            <h4 class="text-center">@lang('labels.backend.dashboard.no_data')</h4>
                            <!--<a class="btn btn-primary"
                               href="{{route('courses.all')}}">@lang('labels.backend.dashboard.buy_course_now')
                                <i class="fa fa-arrow-right"></i></a>-->
                        </div>
                        @endif
                        @if(count($purchased_bundles) > 0)

                        <div class="col-12 mt-5">
                            <h4>@lang('labels.backend.dashboard.my_course_bundles')</h4>
                        </div>
                        @foreach($purchased_bundles as $key=>$bundle)
                        @php $key++ @endphp
                        <div class="col-12"><h5><a
                                    href="{{route('bundles.show',['slug'=>$bundle->slug ])}}">
                                    {{$key.'. '.$bundle->title}}</a></h5>
                        </div>
                        @if(count($bundle->courses) > 0)
                        @foreach($bundle->courses as $item)
                        <div class="col-md-3 mb-5">
                            <div class="best-course-pic-text position-relative border">
                                <div class="best-course-pic position-relative overflow-hidden"
                                     @if($item->course_image != "") style="background-image: url({{asset('storage/uploads/'.$item->course_image)}})" @else style="background-image: url({{asset('email/Sample-Course.png')}})" @endif>
                                     @if(isset($level))
                                     @foreach($level as $leveldata)
                                     @if(($item->difficulty_id)==($leveldata->id))
                                     <div class="course-tooltip1">
                                        <span class="tooltip-label1 float-right">{{$leveldata->name}}</span>
                                    </div>
                                    @endif
                                    @endforeach
                                    @endif

                                    <div class="course-rate ul-li">
                                        <ul>
                                            @for($i=1; $i<=(int)$item->rating; $i++)
                                            <li><i class="fas fa-star"></i></li>
                                            @endfor
                                        </ul>
                                    </div>
                                </div>
                                <div class="best-course-text d-inline-block w-100 p-2">
                                    <div class="course-title mb20 headline relative-position">
                                        <h5>
                                            <a href="{{ route('courses.show', [$item->slug]) }}">{{$item->title}}</a>
                                        </h5>
                                    </div>
                                    <div class="course-meta d-inline-block w-100 ">
                                        <div class="d-inline-block w-100 0 mt-2">
                                            <span class="course-category float-left">
                                                <a href="{{route('courses.category',['category'=>$item->category->slug])}}"
                                                   class="bg-success text-decoration-none px-2 p-1">{{$item->category->name}}</a>
                                            </span>
                                            <span class="course-author float-right">
                                                <?php $trainees=$item->students()->get(); ?>
                                                        {{ count($trainees) }}
                                                @lang('labels.backend.dashboard.students')
                                            </span>
                                        </div>

                                        <div class="progress my-2">
                                            <div class="progress-bar"
                                                 style="width:{{$item->progress() }}%">{{ $item->progress()  }}
                                                %
                                                @lang('labels.backend.dashboard.completed')
                                            </div>
                                        </div>
                                        @if($item->progress() >= 100)
                                        @if(!$item->isUserCertified())
                                        <form method="post"
                                              action="{{route('admin.certificates.generate')}}">
                                            @csrf
                                            <input type="hidden" value="{{$item->id}}"
                                                   name="course_id">
                                            <button class="btn btn-success btn-block text-white mb-3 text-uppercase font-weight-bold"
                                                    id="finish">@lang('labels.frontend.course.finish_course')</button>
                                        </form>
                                        @else
                                        <div class="alert alert-success px-1 text-center mb-0">
                                            @lang('labels.frontend.course.certified')
                                        </div>
                                        @endif
                                        @else
                                        <div class="alert alert-success px-1 text-center mb-0 unselectable" style="color: white;background-color: white;border-color: white;">
                                        You're not Certified for this course
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        @endif
                        @endforeach
                    </div>
                    @endif
                    @elseif(auth()->user()->hasRole('teacher'))
                    <div class="col-12">
                        <div class="row">
                            <div class="col-md-3 col-12 border-right">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card text-white bg-primary text-center">
                                            <div class="card-body">
                                                <h2 class="">{{count(auth()->user()->courses) + count(auth()->user()->bundles)}}</h2>
                                                <h5>@lang('labels.backend.dashboard.your_courses_and_bundles')</h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="card text-white bg-success text-center">
                                            <div class="card-body">
                                                <h2 class="">{{$students_count}}</h2>
                                                <h5>@lang('labels.backend.dashboard.students_enrolled')</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5 col-12 border-right">
                                <div class="d-inline-block form-group w-100">
                                    <h4 class="mb-0">@lang('labels.backend.dashboard.recent_reviews') <a
                                            class="btn btn-primary float-right"
                                            href="{{route('admin.reviews.index')}}">@lang('labels.backend.dashboard.view_all')</a>
                                    </h4>

                                </div>
                                <table class="table table-responsive-sm table-striped">
                                    <thead>
                                        <tr>
                                            <td>@lang('labels.backend.dashboard.course')</td>
                                            <td>@lang('labels.backend.dashboard.review')</td>
                                            <td>@lang('labels.backend.dashboard.time')</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(count($recent_reviews) > 0)
                                        @foreach($recent_reviews as $item)
                                        <tr>
                                            <td>
                                                <a target="_blank"
                                                   href="{{route('courses.show',[$item->reviewable->slug])}}">{{$item->reviewable->title}}</a>
                                            </td>
                                            <td>{{$item->content}}</td>
                                            <td>{{$item->created_at->diffforhumans()}}</td>
                                        </tr>
                                        @endforeach
                                        @else
                                        <tr>
                                            <td colspan="3">@lang('labels.backend.dashboard.no_data')</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-4 col-12">
                                <div class="d-inline-block form-group w-100">
                                    <h4 class="mb-0">@lang('labels.backend.dashboard.recent_messages') <a
                                            class="btn btn-primary float-right"
                                            href="{{route('admin.messages')}}">@lang('labels.backend.dashboard.view_all')</a>
                                    </h4>
                                </div>


                                <table class="table table-responsive-sm table-striped">
                                    <thead>
                                        <tr>
                                            <td>@lang('labels.backend.dashboard.message_by')</td>
                                            <td>@lang('labels.backend.dashboard.message')</td>
                                            <td>@lang('labels.backend.dashboard.time')</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(count($threads) > 0)
                                        @foreach($threads as $item)
                                        <tr>
                                            <td>
                                                <a target="_blank"
                                                   href="{{asset('/user/messages/?thread='.$item->id)}}">{{$item->title}}</a>
                                            </td>
                                            <td>{{$item->lastMessage->body}}</td>
                                            <td>{{$item->lastMessage->created_at->diffForHumans() }}</td>
                                        </tr>
                                        @endforeach
                                        @else
                                        <tr>
                                            <td colspan="3">@lang('labels.backend.dashboard.no_data')</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    @elseif(auth()->user()->hasRole('administrator'))
                    <div class="col-md-4 col-12">
                        <div class="card text-white bg-dark text-center py-3">
                            <div class="card-body">
                                <h1 class="">{{$courses_count}}</h1>
                                <h3>@lang('labels.backend.dashboard.course_and_bundles')</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 col-12">
                        <div class="card text-white bg-light text-dark text-center py-3">
                            <div class="card-body">
                                <h1 class="">{{$students_count}}</h1>
                                <h3>@lang('labels.backend.dashboard.students')</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-12">
                        <div class="card text-white bg-primary text-center py-3">
                            <div class="card-body">
                                <h1 class="">{{$teachers_count}}</h1>
                                <h3>@lang('labels.backend.dashboard.teachers')</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-12 border-right">
                        <div class="d-inline-block form-group w-100">
                            <h4 class="mb-0">@lang('labels.backend.dashboard.recent_orders') <a
                                    class="btn btn-primary float-right"
                                    href="{{route('admin.orders.index')}}">@lang('labels.backend.dashboard.view_all')</a>
                            </h4>

                        </div>
                        <table class="table table-responsive-sm table-striped">
                            <thead>
                                <tr>
                                    <td>@lang('labels.backend.dashboard.ordered_by')</td>
                                    <td>@lang('labels.backend.dashboard.amount')</td>
                                    <td>@lang('labels.backend.dashboard.time')</td>
                                    <td>@lang('labels.backend.dashboard.view')</td>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($recent_orders) > 0)
                                @foreach($recent_orders as $item)
                                <tr>
                                    <td>
                                        {{$item->user->full_name}}
                                    </td>
                                    <td>{{$item->amount.' '.$appCurrency['symbol']}}</td>
                                    <td>{{$item->created_at->diffforhumans()}}</td>
                                    <td><a class="btn btn-sm btn-primary"
                                           href="{{route('admin.orders.show', $item->id)}}" target="_blank"><i
                                                class="fa fa-arrow-right"></i></a></td>
                                </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="4">@lang('labels.backend.dashboard.no_data')</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-6 col-12">
                        <div class="d-inline-block form-group w-100">
                            <h4 class="mb-0">@lang('labels.backend.dashboard.recent_contact_requests') <a
                                    class="btn btn-primary float-right"
                                    href="{{route('admin.contact-requests.index')}}">@lang('labels.backend.dashboard.view_all')</a>
                            </h4>

                        </div>
                        <table class="table table-responsive-sm table-striped">
                            <thead>
                                <tr>
                                    <td>@lang('labels.backend.dashboard.name')</td>
                                    <td>@lang('labels.backend.dashboard.email')</td>
                                    <td>@lang('labels.backend.dashboard.message')</td>
                                    <td>@lang('labels.backend.dashboard.time')</td>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($recent_contacts) > 0)
                                @foreach($recent_contacts as $item)
                                <tr>
                                    <td>
                                        {{$item->name}}
                                    </td>
                                    <td>{{$item->email}}</td>
                                    <td>{{$item->message}}</td>
                                    <td>{{$item->created_at->diffforhumans()}}</td>
                                </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="4">@lang('labels.backend.dashboard.no_data')</td>

                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    @else
                    <div class="col-12">
                        <h1>@lang('labels.backend.dashboard.title')</h1>
                    </div>
                    @endif

                </div>	
            </div>
            <!----------------------------completed courses---------------------------------->
            <div id="div2" class="targetDiv" style="display:none;">
                <div class="row">
                    @if(count($cmptdcourse) > 0)
                    @foreach($cmptdcourse as $completeddata)
                    <div class="col-md-3">
                        <div class="best-course-pic-text position-relative border">
							@if($completionArr[$completeddata->id]['active'] == 0)
                            <div class="best-course-pic position-relative overflow-hidden"
                                 @if($completeddata->course_image != "") style="background-image: url({{asset('storage/uploads/'.$completeddata->course_image)}})" @else style="background-image: url({{asset('email/Sample-Course.png')}})" @endif>

                                 @if(isset($level))
                                 @foreach($level as $leveldata)
                                 @if(($completeddata->difficulty_id)==($leveldata->id))

                                 <div class="course-tooltip1">
                                    <span class="tooltip-label1 float-right">{{$leveldata->name}}</span>
                                </div>

                                @endif
                                @endforeach
                                @endif

                                	@if(isset($category) && isset($track))
	                                	@foreach($category->sortBy('name') as $categorydata)
	                                	@foreach($track as $trackdata)
	                                 		@if(($completeddata->category_id)==($categorydata->id) && ($completeddata->track_id)==($trackdata->id))
												<div class="course-tooltip1">
													<span class="tooltip-label1 float-left">{{$trackdata->name}} / <span data-toggle="tooltip" title="{{$categorydata->name}}">@if(strlen(strip_tags($categorydata->name))>14){{substr(strip_tags(ucwords($categorydata->name)), 0, 11)}}...@else{{strip_tags(ucwords($categorydata->name))}}@endif </span> </span>
				                                </div>
											@endif
	                                	@endforeach
	                                	@endforeach
                                	@endif

                                <!-- <div class="course-rate ul-li">
                                    <ul>
                                        @for($i=1; $i<=(int)$item->rating; $i++)
                                            <li><i class="fas fa-star"></i></li>
                                        @endfor
                                    </ul>
                                </div> -->
                                    <div class="course-tooltip1 allocated">
                                        <span class="tooltip-label1">Allocated Year : {{date("Y", strtotime($item->createdat)) }}</span>
                                    </div>
                                    @if($completeddata->course_type==1)
                                        <div class="course-tooltip1 allocated">
                                            <span class="tooltip-label1 float-right">In-House</span>
                                        </div>
                                    @endif
                            </div>
							@endif
                            @if($completionArr[$completeddata->id]['active'] > 0)
							<a href="{{ route('courses.show', [$completeddata->slug]) }}">	
							<div class="best-course-pic position-relative overflow-hidden"
                                 @if($completeddata->course_image != "") style="background-image: url({{asset('storage/uploads/'.$completeddata->course_image)}})" @else style="background-image: url({{asset('email/Sample-Course.png')}})" @endif>

                                 @if(isset($level))
                                 @foreach($level as $leveldata)
                                 @if(($completeddata->difficulty_id)==($leveldata->id))

                                <div class="course-tooltip1">
                                    <span class="tooltip-label1 float-right">{{$leveldata->name}} </span>
                                </div>

                                @endif
                                @endforeach
                                @endif

                                	@if(isset($category) && isset($track))
	                                	@foreach($category->sortBy('name') as $categorydata)
	                                	@foreach($track as $trackdata)
	                                 		@if(($completeddata->category_id)==($categorydata->id) && ($completeddata->track_id)==($trackdata->id))
												<div class="course-tooltip1">
													<span class="tooltip-label1 float-left">{{$trackdata->name}} / <span data-toggle="tooltip" title="{{$categorydata->name}}">@if(strlen(strip_tags($categorydata->name))>14){{substr(strip_tags(ucwords($categorydata->name)), 0, 11)}}...@else{{strip_tags(ucwords($categorydata->name))}}@endif </span> </span>
				                                </div>
											@endif
	                                	@endforeach
	                                	@endforeach
                                	@endif
                                    <div class="course-tooltip1 allocated">
                                        <span class="tooltip-label1">Allocated Year : {{date("Y", strtotime($item->createdat)) }}</span>
                                    </div>
                                    @if($completeddata->course_type==1)
                                        <div class="course-tooltip1 allocated">
                                            <span class="tooltip-label1 float-right">In-House</span>
                                        </div>
                                    @endif
							</div>	
							</a>
							@endif
                            <div class="best-course-text d-inline-block w-100 p-2">
                                <div class="course-title mb20 headline relative-position">
                                    @if($completionArr[$completeddata->id]['active'] == 0)
                                    <h5>

                                        <a class="customtooltip tooltipstered" title="{{$completeddata->title}}" href="javascript:void(0);"> @if(strlen(strip_tags($completeddata->title))>25){{substr(strip_tags(ucwords($completeddata->title)), 0, 22)}}...@else{{strip_tags(ucwords($completeddata->title))}}@endif</a>
                                    </h5>
                                    @endif
                                    @if($completionArr[$completeddata->id]['active'] > 0)
                                    <h5>
                                        <a class="customtooltip tooltipstered" title="{{$completeddata->title}}" href="{{ route('courses.show', [$completeddata->slug]) }}"> @if(strlen(strip_tags($completeddata->title))>25){{substr(strip_tags(ucwords($completeddata->title)), 0, 22)}}...@else{{strip_tags(ucwords($completeddata->title))}}@endif</a>
                                    </h5>
                                    @endif
                                </div>

                                <div class="course-meta d-inline-block w-100 ">
                                    <div class="d-inline-block w-100 0 mt-2">

                                        <div class="row">
                                            <div class="col-md-12">
                                                <span class="course-category">
                                                    <!-- <div class="course-rate ul-li"> -->
                                                    <h6>Average Rating</h6>        
                                                    @if(isset($completeddata->rating))
                                                    <ul class="ratingStar" style="float: right;position: relative;margin-bottom: -20px;top: -25px;">
                                                        @for($i=1; $i<=(int)$item->completeddata; $i++)
                                                        <li><i class="fa fa-star"></i></li>
                                                        @endfor
                                                    </ul>
                                                    @endif
                                                    <!--  </div> -->
                                                    <!-- <a href="{{route('courses.category',['category'=>$item->category->slug])}}"
                                                       class="bg-success text-decoration-none px-2 p-1">{{$item->category->name}}</a> -->
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <span class="course-author float-right">
                                                    <?php $trainees=$completeddata->students()->get(); ?>
                                                        {{ count($trainees) }}
                                                    @lang('labels.backend.dashboard.students')
                                                </span>
                                                
                                            </div>
                                        </div>
                                    </div>


                                    @if($completeddata->progress() == 100)
                                    @if(!$completeddata->isUserCertified())
                                    <form method="post"
                                          action="{{route('admin.certificates.generate')}}">
                                        @csrf
                                        <input type="hidden" value="{{$completeddata->id}}"
                                               name="course_id">
                                        <button class="btn btn-success btn-block text-white mb-3 text-uppercase font-weight-bold"
                                                id="finish">@lang('labels.frontend.course.finish_course')</button>
                                    </form>
                                    @else
                                    <div class="alert alert-success px-1 text-center mb-0">
                                        @lang('labels.frontend.course.certified')
                                    </div>
                                    @endif
                                    @else
                                    <div class="alert alert-success px-1 text-center mb-0 unselectable" style="color: white;background-color: white;border-color: white;">
                                    You're not Certified for this course
                                    </div>
                                    @endif
                                    @if($is_btn)
                                    <form method="post"
                                          action="{{route('admin.mycourse.completeMoodle')}}">
                                        @csrf
                                        <input type="hidden" value="{{$laravel_course_id}}"
                                               name="course_id">
                                        <input type="hidden" value="{{$user_id}}"
                                               name="user_id">
                                        <button class="btn btn-success btn-block text-white mb-3 text-uppercase font-weight-bold"
                                                id="finish">Complete Course</button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div> 
                    @endforeach
                    @else
                    <div class="col-12 text-center">
                        <h4 class="text-center">@lang('labels.backend.dashboard.no_data')</h4>
                        <!--<a class="btn btn-primary"
                           href="{{route('courses.all')}}">@lang('labels.backend.dashboard.buy_course_now')
                            <i class="fa fa-arrow-right"></i></a>-->
                    </div>   
                    @endif
                </div>
            </div>
            <!----------------------------end completed courses---------------------------------->
            <!----------------------------inprogress courses---------------------------------->
<!--            <div id="div3" class="targetDiv" style="display:none;">
                <div class="col-12 text-center">
                    <h4 class="text-center">@lang('labels.backend.dashboard.no_data')</h4>

                </div>
            </div>-->
            <div id="div3" class="targetDiv" style="display:none;">
                <div class="row">
                    @if(count($inProgCourse) > 0)
                    @foreach($inProgCourse as $inprogressdata)
                    <div class="col-md-3">
                        <div class="best-course-pic-text position-relative border">
								<?php
									$datetime1 = new DateTime($inprogressdata->orderdates);
									date_default_timezone_set('Asia/Kolkata');
									$now = $currentTime = date('Y-m-d H:i:s');
									$datetime2 = new DateTime($now);
									$interval = date_diff($datetime2,$datetime1);
                                    $difftim = $interval->format('%R%a%h%i%s');
									$diff = $interval->format('%R%a');
									$remain = $diff;
									$remain2 = $difftim;
									// $datetime1 = new DateTime($inprogressdata->orderdates);
									// date_default_timezone_set('Asia/Kolkata');
									// $now = $currentTime = date( 'Y-m-d');
									// $datetime2 = new DateTime($now);
									// $interval = $datetime2->diff($datetime1);
									// $diff = $interval->format('%R%a');
									// $remain = $diff;
								?>
							@if($item->course_enrollment_type_id=="1"  || $item->course_enrollment_type_id=="2")
							@if($remain2 <= 0)	
                            <div class="best-course-pic position-relative overflow-hidden"
                                 @if($inprogressdata->course_image != "") style="background-image: url({{asset('storage/uploads/'.$inprogressdata->course_image)}})" @else style="background-image: url({{asset('email/Sample-Course.png')}})" @endif>

                                 @if(isset($level))
                                 @foreach($level as $leveldata)
                                 @if(($inprogressdata->difficulty_id)==($leveldata->id))
								<div class="course-tooltip1">
                                    <span class="tooltip-label1 float-right">{{$leveldata->name}}</span>
                                </div>
								@endif
                                @endforeach
                                @endif

                                @if(isset($category) && isset($track))
                                	@foreach($category as $categorydata)
                                	@foreach($track as $trackdata)
                                 		@if(($inprogressdata->category_id)==($categorydata->id) && ($inprogressdata->track_id)==($trackdata->id))
											<div class="course-tooltip1">
												<span class="tooltip-label1 float-left">{{$trackdata->name}} / <span data-toggle="tooltip" title="{{$categorydata->name}}">@if(strlen(strip_tags($categorydata->name))>14){{substr(strip_tags(ucwords($categorydata->name)), 0, 11)}}...@else{{strip_tags(ucwords($categorydata->name))}}@endif </span> </span>
			                                </div>
										@endif
                                	@endforeach
                                	@endforeach
                                @endif
                                <div class="course-tooltip1 allocated">
                                    <span class="tooltip-label1">Allocated Year : {{date("Y", strtotime($item->createdat)) }}</span>
                                </div>
                                
                                @if($inprogressdata->course_type==1)
                                    <div class="course-tooltip1 allocated">
                                        <span class="tooltip-label1 float-right">In-House</span>
                                    </div>
                                @endif
							</div>
							@else
							<a href="{{ route('courses.show', [$inprogressdata->slug]) }}">
							<div class="best-course-pic position-relative overflow-hidden"
                                 @if($inprogressdata->course_image != "") style="background-image: url({{asset('storage/uploads/'.$inprogressdata->course_image)}})" @else style="background-image: url({{asset('email/Sample-Course.png')}})" @endif>

                                 @if(isset($level))
                                 @foreach($level as $leveldata)
                                 @if(($inprogressdata->difficulty_id)==($leveldata->id))
								<div class="course-tooltip1">
                                    <span class="tooltip-label1 float-right">{{$leveldata->name}}</span>
                                </div>
								@endif
                                @endforeach
                                @endif
                                @if(isset($category) && isset($track))
                                	@foreach($category as $categorydata)
                                	@foreach($track as $trackdata)
                                 		@if(($inprogressdata->category_id)==($categorydata->id) && ($inprogressdata->track_id)==($trackdata->id))
											<div class="course-tooltip1">
												<span class="tooltip-label1 float-left">{{$trackdata->name}} / <span data-toggle="tooltip" title="{{$categorydata->name}}">@if(strlen(strip_tags($categorydata->name))>14){{substr(strip_tags(ucwords($categorydata->name)), 0, 11)}}...@else{{strip_tags(ucwords($categorydata->name))}}@endif </span> 
												 </span>
			                                </div>
										@endif
                                	@endforeach
                                	@endforeach
                                @endif

                                <div class="course-tooltip1 allocated">
                                    <span class="tooltip-label1">Allocated Year : {{date("Y", strtotime($item->createdat)) }}</span>
                                </div>
                                @if($inprogressdata->course_type==1)
                                    <div class="course-tooltip1 allocated">
                                        <span class="tooltip-label1 float-right">In-House</span>
                                    </div>
                                @endif
							</div>
							</a>
							@endif
							@else
							@if($completionArr[$inprogressdata->id]['active'] < 0)
							<div class="best-course-pic position-relative overflow-hidden"
                                 @if($item->course_image != "") style="background-image: url({{asset('storage/uploads/'.$inprogressdata->course_image)}})" @else style="background-image: url({{asset('email/Sample-Course.png')}})" @endif>

                                 @if(isset($level))
                                 @foreach($level as $leveldata)
                                 @if(($inprogressdata->difficulty_id)==($leveldata->id))
								<div class="course-tooltip1">
                                    <span class="tooltip-label1 float-right">{{$leveldata->name}}</span>
                                </div>
								@endif
                                @endforeach
                                @endif

                                @if(isset($category) && isset($track))
                                	@foreach($category as $categorydata)
                                	@foreach($track as $trackdata)
                                 		@if(($inprogressdata->category_id)==($categorydata->id) && ($inprogressdata->track_id)==($trackdata->id))
											<div class="course-tooltip1">
												<span class="tooltip-label1 float-left">{{$trackdata->name}} / <span data-toggle="tooltip" title="{{$categorydata->name}}">@if(strlen(strip_tags($categorydata->name))>14){{substr(strip_tags(ucwords($categorydata->name)), 0, 11)}}...@else{{strip_tags(ucwords($categorydata->name))}}@endif </span> 
												</span>
			                                </div>
										@endif
                                	@endforeach
                                	@endforeach
                                @endif

                                <div class="course-tooltip1 allocated">
                                    <span class="tooltip-label1">Allocated Year : {{date("Y", strtotime($item->createdat)) }}</span>
                                </div>
                                @if($inprogressdata->course_type==1)
                                    <div class="course-tooltip1 allocated">
                                        <span class="tooltip-label1 float-right">In-House</span>
                                    </div>
                                @endif
							</div>	
							@endif
                            @if($completionArr[$inprogressdata->id]['completion_days'] > -1)
							<a href="{{ route('courses.show', [$inprogressdata->slug]) }}">	
							<div class="best-course-pic position-relative overflow-hidden"
                                 @if($item->course_image != "") style="background-image: url({{asset('storage/uploads/'.$inprogressdata->course_image)}})" @else style="background-image: url({{asset('email/Sample-Course.png')}})" @endif>

                                 @if(isset($level))
                                 @foreach($level as $leveldata)
                                 @if(($inprogressdata->difficulty_id)==($leveldata->id))
								<div class="course-tooltip1">
                                    <span class="tooltip-label1 float-right">{{$leveldata->name}}</span>
                                </div>
								@endif
                                @endforeach
                                @endif
							</div>			
							</a>
							@endif
							@endif	
                            <div class="best-course-text d-inline-block w-100 p-2">
								
                                <div class="course-title mb20 headline relative-position">
									@if($inprogressdata->course_enrollment_type_id=="1" || $item->course_enrollment_type_id=="2")
										@if($remain2 <= 0)
										<h5>
										<a class="customtooltip tooltipstered" title="{{$inprogressdata->title}}" href="javascript:void(0);"> @if(strlen(strip_tags($inprogressdata->title))>25){{substr(strip_tags(ucwords($inprogressdata->title)), 0, 22)}}...@else{{strip_tags(ucwords($inprogressdata->title))}}@endif</a>
                                    </h5>		   
									@else
									<h5>
                                        <a class="customtooltip tooltipstered" title="{{$inprogressdata->title}}" href="{{ route('courses.show', [$inprogressdata->slug]) }}"> @if(strlen(strip_tags($inprogressdata->title))>25){{substr(strip_tags(ucwords($inprogressdata->title)), 0, 22)}}...@else{{strip_tags(ucwords($inprogressdata->title))}}@endif</a>
                                    </h5>
                                    		   
									@endif	
									@else
									@if($completionArr[$inprogressdata->id]['active'] < 0)
                                    <h5>

                                        <a class="customtooltip tooltipstered" title="{{$inprogressdata->title}}" href="javascript:void(0);"> @if(strlen(strip_tags($inprogressdata->title))>25){{substr(strip_tags(ucwords($inprogressdata->title)), 0, 22)}}...@else{{strip_tags(ucwords($inprogressdata->title))}}@endif</a>
                                    </h5>
                                    @endif
                                    @if($completionArr[$inprogressdata->id]['completion_days'] > -1)
                                    <h5>
                                        <a class="customtooltip tooltipstered" title="{{$inprogressdata->title}}" href="{{ route('courses.show', [$inprogressdata->slug]) }}"> @if(strlen(strip_tags($inprogressdata->title))>25){{substr(strip_tags(ucwords($inprogressdata->title)), 0, 22)}}...@else{{strip_tags(ucwords($inprogressdata->title))}}@endif</a>
                                    </h5>
                                    	   
									@endif	
									@endif
											   
                                    
                                </div>

                                <div class="course-meta d-inline-block w-100 ">
                                    <div class="d-inline-block w-100 0 mt-2">

                                        <div class="row">
                                            <div class="col-md-12">
                                                <span class="course-category">
                                                    <!-- <div class="course-rate ul-li"> -->
                                                    <h6>Average Rating</h6>        
                                                    @if(isset($inprogressdata->rating))
                                                    <ul class="ratingStar" style="float: right;position: relative;margin-bottom: -20px;top: -25px;">
                                                        @for($i=1; $i<=(int)$item->completeddata; $i++)
                                                        <li><i class="fa fa-star"></i></li>
                                                        @endfor
                                                    </ul>
                                                    @endif
                                                    <!--  </div> -->
                                                    <!-- <a href="{{route('courses.category',['category'=>$item->category->slug])}}"
                                                       class="bg-success text-decoration-none px-2 p-1">{{$item->category->name}}</a> -->
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <span class="course-author float-right">
                                                    <?php $trainees=$inprogressdata->students()->get(); ?>
                                                        {{ count($trainees) }}
                                                    @lang('labels.backend.dashboard.students')
                                                </span>
                                                <span class="course-category">
													@if($item->course_enrollment_type_id=="1" || $item->course_enrollment_type_id=="2")
														@if($remain2 <= 0)
														<p class="courseexpired">Expired</p>
                                                        <!-- <button class="btn btn-success"> Renew Course </button>			 -->

														@else
														<p class="coursesuccess">
															<?php $remain1 = str_replace("+"," ",$remain); ?>
															{{$remain1}} Days Remaining</p>			
														@endif
													@else
													@if($completionArr[$inprogressdata->id]['completion_days'] > -1)
                                                    <p class="coursesuccess">{{$completionArr[$item->id]['completion_days']}} Days Remaining</p>
                                                    @endif
                                                    @if($completionArr[$inprogressdata->id]['active'] < 0)
													<p class="courseexpired">EXPIRED</p>
                                                    @endif
													@endif
                                                    
                                                </span>
                                            </div>
                                        </div>
											
                                    </div>
									@if($item->course_enrollment_type_id=="1" || $item->course_enrollment_type_id=="2")
									@if($remain2 <= 0)
                                    <div class="progress my-2">
                                            @if($inprogressdata->progress()>100)
                                            <div class="progress-bar"
                                                 style="width:100%">100 %
                                                @lang('labels.backend.dashboard.completed')
                                            </div>
                                            @else 
                                            <div class="progress-bar"
                                                 style="width:{{$inprogressdata->progress() }}%">{{ $inprogressdata->progress()  }} 
                                                %
                                                @lang('labels.backend.dashboard.completed')
                                            </div>
                                            @endif
                                    </div>
									@else
									<div class="progress my-2">
                                            @if($inprogressdata->progress()>100)
                                            <div class="progress-bar"
                                                 style="width:100%">100 %
                                                @lang('labels.backend.dashboard.completed')
                                            </div>
                                            @else 
                                            <div class="progress-bar"
                                                 style="width:{{$inprogressdata->progress() }}%">{{ $inprogressdata->progress()  }} 
                                                %
                                                @lang('labels.backend.dashboard.completed')
                                            </div>
                                            @endif
                                            
                                    </div>	
									@endif
									@else
									@if($completionArr[$inprogressdata->id]['active'] < 0)
									<div class="progress my-2">
                                            @if($inprogressdata->progress()>100)
                                            <div class="progress-bar"
                                                 style="width:100%">100 %
                                                @lang('labels.backend.dashboard.completed')
                                            </div>
                                            @else 
                                            <div class="progress-bar"
                                                 style="width:{{$inprogressdata->progress() }}%">{{ $inprogressdata->progress()  }} 
                                                %
                                                @lang('labels.backend.dashboard.completed')
                                            </div>
                                            @endif
                                            
                                    </div>	
									@endif
                                    @if($completionArr[$inprogressdata->id]['completion_days'] > -1)
									<div class="progress my-2">
                                            @if($inprogressdata->progress()>100)
                                            <div class="progress-bar"
                                                 style="width:100%">100 %
                                                @lang('labels.backend.dashboard.completed')
                                            </div>
                                            @else 
                                            <div class="progress-bar"
                                                 style="width:{{$inprogressdata->progress() }}%">{{ $inprogressdata->progress()  }} 
                                                %
                                                @lang('labels.backend.dashboard.completed')
                                            </div>
                                            @endif
                                            
                                    </div>
									@endif
									@endif
											
                                    @if($inprogressdata->progress() == 100)
                                    @if(!$inprogressdata->isUserCertified())
                                    <form method="post"
                                          action="{{route('admin.certificates.generate')}}">
                                        @csrf
                                        <input type="hidden" value="{{$inprogressdata->id}}"
                                               name="course_id">
                                        <button class="btn btn-success btn-block text-white mb-3 text-uppercase font-weight-bold"
                                                id="finish">@lang('labels.frontend.course.finish_course')</button>
                                    </form>
                                    @else
                                    <div class="alert alert-success px-1 text-center mb-0">
                                        @lang('labels.frontend.course.certified')
                                    </div>
                                    @endif
                                    @else
                                    <div class="alert alert-success px-1 text-center mb-0 unselectable" style="color: white;background-color: white;border-color: white;">
                                    You're not Certified for this course
                                    </div>
                                    @endif
                                    @if($is_btn)
                                    <form method="post"
                                          action="{{route('admin.mycourse.completeMoodle')}}">
                                        @csrf
                                        <input type="hidden" value="{{$laravel_course_id}}"
                                               name="course_id">
                                        <input type="hidden" value="{{$user_id}}"
                                               name="user_id">
                                        <button class="btn btn-success btn-block text-white mb-3 text-uppercase font-weight-bold"
                                                id="finish">Complete Course</button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div> 
                    @endforeach
                    @else
                    <div class="col-12 text-center">
                        <h4 class="text-center">@lang('labels.backend.dashboard.no_data')</h4>
                        <!--<a class="btn btn-primary"
                           href="{{route('courses.all')}}">@lang('labels.backend.dashboard.buy_course_now')
                            <i class="fa fa-arrow-right"></i></a>-->
                    </div>   
                    @endif
                </div>
            </div>
            <!--------------------end inprogress------------------------------>
            <div id="div4" class="targetDiv" style="display:none;">
                <div class="row">
                    @if(count($assignCourses) > 0)
                    @foreach($assignCourses as $item)
                    @php
                    $item->progress=$item->progress();
                    $moodle_course_ref_id=$item['moodle_course_ref_id'];
                    if($moodle_course_ref_id>0 && $item->progress < 100){
                    $is_btn=1;
                    $laravel_course_id=$item['id'];
                    $course_id=$moodle_course_ref_id;
                    $user_id=$logged_in_user['id'];
                    //echo '<pre>'; print_r('user_id'. $user_id); print_r('course_id'.  $course_id);print_r('lcourse_id'.  $laravel_course_id );echo '</pre>';

                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, "http://companydemo.in/apps/moodle/new-course-completion-status.php?userid=".$user_id."&course=".$course_id);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

                    $output = curl_exec($ch);
                    curl_close($ch);
                    $res = json_decode($output);
                    //print_r($res);
                    if(!empty($res))
                    {
                    $user_grade=$res->user_grade;
                    //$user_grade=0;
                    $item->progress=$user_grade;
                    }else
                    {
                    $user_grade=0;
                    $user_grade=$res->user_grade_cal;
                    $item->progress=$user_grade;
                    }

                    }
                    else
                    {
                    $is_btn=0;
                    }
                    @endphp
                    @if($item->progress < 1)
                    <div class="col-md-3">
                        <div class="best-course-pic-text position-relative border">
							<?php
                                    $datetime1 = new DateTime($item->orderdates);
									date_default_timezone_set('Asia/Kolkata');
									$now = $currentTime = date('Y-m-d H:i:s');
									$datetime2 = new DateTime($now);
									$interval = date_diff($datetime2,$datetime1);
                                    $difftim = $interval->format('%R%a%h%i%s');
									$diff = $interval->format('%R%a');
									$remain = $diff;
									$remain2 = $difftim;
									// $datetime1 = new DateTime($item->orderdates);
									// date_default_timezone_set('Asia/Kolkata');
									// $now = $currentTime = date( 'Y-m-d');
									// $datetime2 = new DateTime($now);
									// $interval = $datetime2->diff($datetime1);
									// $diff = $interval->format('%R%a');
									// $remain = $diff;
								?>
							@if($item->course_enrollment_type_id=="1" || $item->course_enrollment_type_id=="2")
							@if($remain2 <= 0)	
                            <div class="best-course-pic position-relative overflow-hidden"
                                 @if($item->course_image != "") style="background-image: url({{asset('storage/uploads/'.$item->course_image)}})" @else style="background-image: url({{asset('email/Sample-Course.png')}})" @endif>
								@if(isset($level))
                                 @foreach($level as $leveldata)
                                 @if(($item->difficulty_id)==($leveldata->id))
                                 <div class="course-tooltip1">
                                    <span class="tooltip-label1 float-right">{{$leveldata->name}}</span>
                                </div>
                                @endif
                                @endforeach
                                @endif

                                @if(isset($category) && isset($track))
                                	@foreach($category as $categorydata)
                                	@foreach($track as $trackdata)
                                 		@if(($item->category_id)==($categorydata->id) && ($item->track_id)==($trackdata->id))
											<div class="course-tooltip1">
												<span class="tooltip-label1 float-left">{{$trackdata->name}} / <span data-toggle="tooltip" title="{{$categorydata->name}}">@if(strlen(strip_tags($categorydata->name))>14){{substr(strip_tags(ucwords($categorydata->name)), 0, 11)}}...@else{{strip_tags(ucwords($categorydata->name))}}@endif </span> </span>
			                                </div>
										@endif
                                	@endforeach
                                	@endforeach
                                @endif
                                <div class="course-tooltip1 allocated">
                                    <span class="tooltip-label1">Allocated Year : {{date("Y", strtotime($item->createdat)) }}</span>
                                </div>
                                @if($item->course_type==1)
                                    <div class="course-tooltip1 allocated">
                                        <span class="tooltip-label1 float-right">In-House</span>
                                    </div>
                                @endif
							</div>
							@else
							<a href="{{ route('courses.show', [$item->slug]) }}">
							<div class="best-course-pic position-relative overflow-hidden"
                                 @if($item->course_image != "") style="background-image: url({{asset('storage/uploads/'.$item->course_image)}})" @else style="background-image: url({{asset('email/Sample-Course.png')}})" @endif>
								@if(isset($level))
                                 @foreach($level as $leveldata)
                                 @if(($item->difficulty_id)==($leveldata->id))
                                 <div class="course-tooltip1">
                                    <span class="tooltip-label1 float-right">{{$leveldata->name}}</span>
                                </div>
                                @endif
                                @endforeach
                                @endif

                                @if(isset($category) && isset($track))
                                    @foreach($category as $categorydata)
                                    @foreach($track as $trackdata)
                                        @if(($item->category_id)==($categorydata->id) && ($item->track_id)==($trackdata->id))
                                            <div class="course-tooltip1">
                                                <span class="tooltip-label1 float-left">{{$trackdata->name}} / <span data-toggle="tooltip" title="{{$categorydata->name}}">@if(strlen(strip_tags($categorydata->name))>14){{substr(strip_tags(ucwords($categorydata->name)), 0, 11)}}...@else{{strip_tags(ucwords($categorydata->name))}}@endif </span> </span>
                                            </div>
                                        @endif
                                    @endforeach
                                    @endforeach
                                @endif
                                <div class="course-tooltip1 allocated">
                                    <span class="tooltip-label1">Allocated Year:{{date("Y", strtotime($item->createdat)) }}</span>
                                </div>
                                @if($item->course_type==1)
                                    <div class="course-tooltip1 allocated">
                                        <span class="tooltip-label1 float-right">In-House</span>
                                    </div>
                                @endif
							</div>
							</a>
							@endif

							@else
							@if($completionArr[$item->id]['active'] < 0)
							<div class="best-course-pic position-relative overflow-hidden"
                                 @if($item->course_image != "") style="background-image: url({{asset('storage/uploads/'.$item->course_image)}})" @else style="background-image: url({{asset('email/Sample-Course.png')}})" @endif>
								@if(isset($level))
                                 @foreach($level as $leveldata)
                                 @if(($item->difficulty_id)==($leveldata->id))
                                 <div class="course-tooltip1">
                                    <span class="tooltip-label1 float-right">{{$leveldata->name}}</span>
                                </div>
                                @endif
                                @endforeach
                                @endif

                                @if(isset($category) && isset($track))
                                	@foreach($category as $categorydata)
                                	@foreach($track as $trackdata)
                                 		@if(($item->category_id)==($categorydata->id) && ($item->track_id)==($trackdata->id))
											<div class="course-tooltip1">
												<span class="tooltip-label1 float-left">{{$trackdata->name}} / <span data-toggle="tooltip" title="{{$categorydata->name}}">@if(strlen(strip_tags($categorydata->name))>14){{substr(strip_tags(ucwords($categorydata->name)), 0, 11)}}...@else{{strip_tags(ucwords($categorydata->name))}}@endif </span> </span>
			                                </div>
										@endif
                                	@endforeach
                                	@endforeach
                                @endif
                                <div class="course-tooltip1 allocated">
                                    <span class="tooltip-label1">Allocated Year : {{date("Y", strtotime($item->createdat)) }}</span>
                                </div>
                                @if($item->course_type==1)
                                    <div class="course-tooltip1 allocated">
                                        <span class="tooltip-label1 float-right">In-House</span>
                                    </div>
                                @endif
							</div>
							@endif
                            @if($completionArr[$item->id]['completion_days'] > -1)
							<a href="{{ route('courses.show', [$item->slug]) }}">	
							<div class="best-course-pic position-relative overflow-hidden"
                                 @if($item->course_image != "") style="background-image: url({{asset('storage/uploads/'.$item->course_image)}})" @else style="background-image: url({{asset('email/Sample-Course.png')}})" @endif>
								@if(isset($level))
                                 @foreach($level as $leveldata)
                                 @if(($item->difficulty_id)==($leveldata->id))
                                 <div class="course-tooltip1">
                                    <span class="tooltip-label1 float-right">{{$leveldata->name}}</span>
                                </div>
                                @endif
                                @endforeach
                                @endif

                                @if(isset($category) && isset($track))
                                	@foreach($category as $categorydata)
                                	@foreach($track as $trackdata)
                                 		@if(($item->category_id)==($categorydata->id) && ($item->track_id)==($trackdata->id))
											<div class="course-tooltip1">
												<span class="tooltip-label1 float-left">{{$trackdata->name}} / <span data-toggle="tooltip" title="{{$categorydata->name}}">@if(strlen(strip_tags($categorydata->name))>14){{substr(strip_tags(ucwords($categorydata->name)), 0, 11)}}...@else{{strip_tags(ucwords($categorydata->name))}}@endif </span> </span>
			                                </div>
										@endif
                                	@endforeach
                                	@endforeach
                                @endif
                                <div class="course-tooltip1 allocated">
                                    <span class="tooltip-label1">Allocated Year : {{date("Y", strtotime($item->createdat)) }}</span>
                                </div>
                                @if($item->course_type==1)
                                    <div class="course-tooltip1 allocated">
                                        <span class="tooltip-label1 float-right">In-House</span>
                                    </div>
                                @endif
							</div>
							@endif
							@endif
								
                            <div class="best-course-text d-inline-block w-100 p-2">
								
                                <div class="course-title mb20 headline relative-position">
									@if($item->course_enrollment_type_id=="1" || $item->course_enrollment_type_id=="2")
									@if($remain2 <= 0)
										<h5>
										<a class="customtooltip tooltipstered" title="{{$item->title}}" href="javascript:void(0);">@if(strlen(strip_tags($item->title))>25){{substr(strip_tags(ucwords($item->title)), 0, 22)}}...@else{{strip_tags(ucwords($item->title))}}@endif</a>
                                    	</h5>		   
									@else
									<h5>
                                        <a class="customtooltip tooltipstered" title="{{$item->title}}" href="{{ route('courses.show', [$item->slug]) }}">@if(strlen(strip_tags($item->title))>25){{substr(strip_tags(ucwords($item->title)), 0, 22)}}...@else{{strip_tags(ucwords($item->title))}}@endif</a>
                                    </h5>
                                    @endif
									@else
									@if($completionArr[$item->id]['active'] < 0)
                                    <h5>
										<a class="customtooltip tooltipstered" title="{{$item->title}}" href="javascript:void(0);">@if(strlen(strip_tags($item->title))>25){{substr(strip_tags(ucwords($item->title)), 0, 22)}}...@else{{strip_tags(ucwords($item->title))}}@endif</a>
                                    </h5>
                                    @endif
                                   @if($completionArr[$item->id]['completion_days'] > -1)
                                    <h5>
                                        <a class="customtooltip tooltipstered" title="{{$item->title}}" href="{{ route('courses.show', [$item->slug]) }}">@if(strlen(strip_tags($item->title))>25){{substr(strip_tags(ucwords($item->title)), 0, 22)}}...@else{{strip_tags(ucwords($item->title))}}@endif</a>
                                    </h5>
                                    @endif		   
									
									@endif
												   
                                    
                                </div>

                                <div class="course-meta d-inline-block w-100 ">
                                    <div class="d-inline-block w-100 0 mt-2">

                                        <div class="row">
                                            <div class="col-md-12">
                                                <span class="course-category">
                                                    <!-- <div class="course-rate ul-li"> -->
                                                    <h6>Average Rating</h6>        
                                                    @if(isset($completeddata->rating))
                                                    <ul class="ratingStar" style="float: right;position: relative;margin-bottom: -20px;top: -25px;">
                                                        @for($i=1; $i<=(int)$item->completeddata; $i++)
                                                        <li><i class="fa fa-star"></i></li>
                                                        @endfor
                                                    </ul>
                                                    @endif
                                                    <!--  </div> -->
                                                    <!-- <a href="{{route('courses.category',['category'=>$item->category->slug])}}"
                                                       class="bg-success text-decoration-none px-2 p-1">{{$item->category->name}}</a> -->
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <span class="course-author float-right">
                                                    
                                                    <?php $trainees=$item->students()->get(); ?>
                                                        {{ count($trainees) }}
                                                    @lang('labels.backend.dashboard.students')
                                                </span>
                                                <span class="course-category">
													@if($item->course_enrollment_type_id=="1" || $item->course_enrollment_type_id=="2")
													@if($remain2 <= 0)
															<p class="courseexpired">Expired</p>			
														@else
															<p class="coursesuccess">
																<?php $remain1 = str_replace("+"," ",$remain); ?>
																{{$remain1}} Days Remaining	</p>		
														@endif
													@else
													@if($completionArr[$item->id]['completion_days'] > -1)
                                                    <p class="coursesuccess"> {{$completionArr[$item->id]['completion_days']}} Days Remaining</p>
                                                    @endif
                                                    @if($completionArr[$item->id]['active'] < 0)
														<p class="courseexpired">EXPIRED</p>
                                                    @endif
													@endif
                                                    
                                                </span>
                                            </div>
                                        </div>
										
                                    </div>
									@if($item->course_enrollment_type_id=="1" || $item->course_enrollment_type_id=="2")
									@if($remain2 <= 0)	
                                    <div class="progress my-2">
										<div class="progress-bar"
                                            style="width:{{$item->progress }}%">{{ $item->progress  }} %
                                            @lang('labels.backend.dashboard.completed') 
                                        </div>
                                    </div>
									@else
									<div class="progress my-2">
										<div class="progress-bar"
                                            style="width:{{$item->progress }}%">{{ $item->progress  }} %
                                            @lang('labels.backend.dashboard.completed') 
                                        </div>
                                    </div>
									@endif
									@else
									@if($completionArr[$item->id]['active'] < 0)
									<div class="progress my-2">
										<div class="progress-bar"
                                            style="width:{{$item->progress }}%">{{ $item->progress  }} %
                                            @lang('labels.backend.dashboard.completed') 
                                        </div>
                                    </div>
									@endif
									@if($completionArr[$item->id]['completion_days'] > -1)
									<div class="progress my-2">
										<div class="progress-bar"
                                            style="width:{{$item->progress }}%">{{ $item->progress  }} %
                                            @lang('labels.backend.dashboard.completed') 
                                        </div>
                                    </div>
									@endif
									@endif
								
                                    @if($item->progress() >= 100)
                                    @if(!$item->isUserCertified())
                                    <form method="post"
                                          action="{{route('admin.certificates.generate')}}">
                                        @csrf
                                        <input type="hidden" value="{{$item->id}}"
                                               name="course_id">
                                        <button class="btn btn-success btn-block text-white mb-3 text-uppercase font-weight-bold"
                                                id="finish">@lang('labels.frontend.course.finish_course')</button>
                                    </form>
                                    @else
                                    <div class="alert alert-success px-1 text-center mb-0">
                                        @lang('labels.frontend.course.certified')
                                    </div>
                                    @endif
                                    @else
                                    <div class="alert alert-success px-1 text-center mb-0 unselectable" style="color: white;background-color: white;border-color: white;">
                                        You're not Certified for this course
                                    </div>
                                    @endif
                                    @if($is_btn)
                                    <form method="post"
                                          action="{{route('admin.mycourse.completeMoodle')}}">
                                        @csrf
                                        <input type="hidden" value="{{$laravel_course_id}}"
                                               name="course_id">
                                        <input type="hidden" value="{{$user_id}}"
                                               name="user_id">
                                        <button class="btn btn-success btn-block text-white mb-3 text-uppercase font-weight-bold"
                                                id="finish">Complete Course</button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div> 
                    @endif
                    @endforeach
                    @else
                    <div class="col-12 text-center">
                        <h4 class="text-center">@lang('labels.backend.dashboard.no_data')</h4>
                        <!--<a class="btn btn-primary"
                           href="{{route('courses.all')}}">@lang('labels.backend.dashboard.buy_course_now')
                            <i class="fa fa-arrow-right"></i></a>-->
                    </div>
                    @endif

                </div>
            </div>


        </div><!--card-body-->
    </div><!--card-->
</div><!--col-->
<?php 
	$yearData = array();
	$yearData = explode('-',$years->year);
	if($startDateOrder!=""){
        $startDateOrderYear = date('Y', strtotime($startDateOrder->created_at));
        $startDateOrderMonth = date('m', strtotime($startDateOrder->created_at));
        $startDateOrderDate = date('d', strtotime($startDateOrder->created_at));
    }else{
        $startDateOrderYear = "";
        $startDateOrderMonth = "";
        $startDateOrderDate = "";
    }
	
	//echo $startDateOrderYear; 
	//echo '<br>'; 
	//echo $startDateOrderMonth; 
	//echo '<br>';
	//echo $startDateOrderDate; die;
?>

<script type="text/javascript">
   $(document).ready(function () {
        var chyear = $("#course_year").val();
        if(chyear!=""){
            if(chyear == 1){
                var year = new Date();
                $("#start_date").datepicker("destroy");
                $("#end_date").datepicker("destroy");
                var y='{{ $years->name }}';
                    
                if(y == 'Calendar year'){
                    $( "#start_date" ).datepicker({
                        changeMonth: false,
                        changeYear: false,
                        dateFormat: "{{ config('app.date_format_js') }}",
                        minDate: new Date('{{ $yearData[0] }}', 0, 1),
                        maxDate: new Date('{{ $yearData[0] }}', 11, 31),
                        onSelect: function(selected) {
                            $("#end_date").datepicker("option","minDate",selected)
                        }
                    });
                    $( "#end_date" ).datepicker({
                        changeMonth: false,
                        changeYear: false,
                        dateFormat: "{{ config('app.date_format_js') }}",
                        minDate: new Date('{{ $yearData[0] }}', 0, 1),
                        maxDate: new Date('{{ $yearData[0] }}', 11, 31),
                        onSelect: function(selected) {
                            $("#start_date").datepicker("option","maxDate",selected)
                        }
                    });
                    }else{
                        $( "#start_date" ).datepicker({
                            changeMonth: false,
                            changeYear: false,
                            dateFormat: "{{ config('app.date_format_js') }}",
                            minDate: new Date('{{isset($yearData[0])?$yearData[0]:''}}', 3, 1),
                            maxDate: new Date('{{isset($yearData[1])?$yearData[1]:''}}', 2, 31),
                            onSelect: function(selected) {
                                $("#end_date").datepicker("option","minDate",selected)
                            }
                        });
                        $( "#end_date" ).datepicker({
                            changeMonth: false,
                            changeYear: false,
                            dateFormat: "{{ config('app.date_format_js') }}",
                            minDate: new Date('{{isset($yearData[0])?$yearData[0]:''}}', 3, 1),
                            maxDate: new Date('{{isset($yearData[1])?$yearData[1]:''}}', 2, 31),
                            onSelect: function(selected) {
                                $("#start_date").datepicker("option","maxDate",selected)
                            }
                        });
                    }
            }else{
                    $("#start_date").datepicker("destroy");
                    $("#end_date").datepicker("destroy");
                    var year = new Date();
                    var selectedYear = year.getFullYear() - 1;
                    //alert(new Date(year.getFullYear(), 0, 1));
                    var yr='{{ $years->name }}';
                    var yt='{{ $yearData[0] }}';
                    var yp=yt-1;

                    var t='{{ $startDateOrderMonth}}';
                    tt = t-1;
                    if(yr == 'Calendar year'){
                        $( "#start_date" ).datepicker({
                            changeMonth: false,
                            changeYear: false,
                            dateFormat: "{{ config('app.date_format_js') }}",
                            minDate: new Date({{ $startDateOrderYear }}, tt, {{$startDateOrderDate}}),
                            maxDate: new Date(yp, 11, 31),
                            onSelect: function(selected) {
                                $("#end_date").datepicker("option","minDate",selected)
                            }
                        });
                        $( "#end_date" ).datepicker({
                            changeMonth: false,
                            changeYear: false,
                            dateFormat: "{{ config('app.date_format_js') }}",
                            minDate: new Date({{ $startDateOrderYear }}, tt, {{$startDateOrderDate}}),
                            maxDate: new Date(yp, 11, 31),
                            onSelect: function(selected) {
                                $("#start_date").datepicker("option","maxDate",selected)
                            }
                        });
                    }else{
                        yt1 = '{{isset($yearData[0])?$yearData[0]:0}}';
                        yt2 = '{{isset($yearData[1])?$yearData[1]:0}}';
                        var t = '{{$startDateOrderMonth}}';
                        tt=t-1;
                        ytp1 = yt1 - 1;
                        ytp2 = yt2 - 1;
                        $( "#start_date" ).datepicker({
                            changeMonth: false,
                            changeYear: false,
                            dateFormat: "{{ config('app.date_format_js') }}",
                            minDate: new Date({{ $startDateOrderYear }}, tt, {{$startDateOrderDate}}),
                            maxDate: new Date(ytp2, 2, 31),
                            onSelect: function(selected) {
                                $("#end_date").datepicker("option","minDate",selected)
                            }
                        });

                        $( "#end_date" ).datepicker({
                            changeMonth: false,
                            changeYear: false,
                            dateFormat: "{{ config('app.date_format_js') }}",
                            minDate: new Date({{ $startDateOrderYear }}, tt, {{$startDateOrderDate}}),
                            maxDate: new Date(ytp2, 2, 31),
                            onSelect: function(selected) {
                                $("#start_date").datepicker("option","maxDate",selected)
                            }
                        });
                    }
                }
            
        }
    });
</script>
<script type="text/javascript">
    $(".go").click(function(){
    var sdate = $("#start_date").val();
    var edate = $("#end_date").val();

    $("#hstart_date").val(btoa(sdate));
    $("#hend_date").val(btoa(edate));
    

    });
</script>
<script>

	$(document).ready(function () {
		$('select[name="course_year"]').on('change', function() {  
                 $("#start_date").val("");
                $("#end_date").val("");

			    var chyear = $(this).val();
                
				//alert('{{ $years->name }}');
				//alert($( "#course_year" ).val());
				if(chyear == 1){
					var year = new Date();
					//alert(new Date(year, 11, 31));
					$("#start_date").datepicker("destroy");
                    $("#end_date").datepicker("destroy");
                    var y='{{ $years->name }}';
					
					if(y == 'Calendar year'){

						$( "#start_date" ).datepicker({
							changeMonth: false,
							changeYear: false,
							dateFormat: "{{ config('app.date_format_js') }}",
							minDate: new Date('{{ $yearData[0] }}', 0, 1),
							maxDate: new Date('{{ $yearData[0] }}', 11, 31),
							onSelect: function(selected) {
								$("#end_date").datepicker("option","minDate",selected)
							}
						});
                        $( "#end_date" ).datepicker({
                            changeMonth: false,
                            changeYear: false,
                            dateFormat: "{{ config('app.date_format_js') }}",
                            minDate: new Date('{{ $yearData[0] }}', 0, 1),
                            maxDate: new Date('{{ $yearData[0] }}', 11, 31),
                            onSelect: function(selected) {
                                $("#start_date").datepicker("option","maxDate",selected)
                            }
                        });
                        

					}else{
						$( "#start_date" ).datepicker({
							changeMonth: false,
							changeYear: false,
							dateFormat: "{{ config('app.date_format_js') }}",
							minDate: new Date('{{isset($yearData[0])?$yearData[0]:''}}', 3, 1),
							maxDate: new Date('{{isset($yearData[1])?$yearData[1]:''}}', 2, 31),
							onSelect: function(selected) {
								$("#end_date").datepicker("option","minDate",selected)
							}
						});
                        $( "#end_date" ).datepicker({
                            changeMonth: false,
                            changeYear: false,
                            dateFormat: "{{ config('app.date_format_js') }}",
                            minDate: new Date('{{isset($yearData[0])?$yearData[0]:''}}', 3, 1),
                            maxDate: new Date('{{isset($yearData[1])?$yearData[1]:''}}', 2, 31),
                            onSelect: function(selected) {
                                $("#start_date").datepicker("option","maxDate",selected)
                            }
                        });

					}
				}else{
					$("#start_date").datepicker("destroy");
                    $("#end_date").datepicker("destroy");
					var year = new Date();
					var selectedYear = year.getFullYear() - 1;
					//alert(new Date(year.getFullYear(), 0, 1));
                    var yr='{{ $years->name }}';
                    var yt='{{ $yearData[0] }}';
                    var yp=yt-1;

                    var t='{{ $startDateOrderMonth}}';
                    tt = t-1;
					if(yr == 'Calendar year'){
						$( "#start_date" ).datepicker({
							changeMonth: false,
							changeYear: false,
							dateFormat: "{{ config('app.date_format_js') }}",
							minDate: new Date({{ $startDateOrderYear }}, tt, {{$startDateOrderDate}}),
							maxDate: new Date(yp, 11, 31),
							onSelect: function(selected) {
								$("#end_date").datepicker("option","minDate",selected)
							}
						});
                        $( "#end_date" ).datepicker({
                            changeMonth: false,
                            changeYear: false,
                            dateFormat: "{{ config('app.date_format_js') }}",
                            minDate: new Date({{ $startDateOrderYear }}, tt, {{$startDateOrderDate}}),
                            maxDate: new Date(yp, 11, 31),
                            onSelect: function(selected) {
                                $("#start_date").datepicker("option","maxDate",selected)
                            }
                        });
					}else{
						yt1 = '{{isset($yearData[0])?$yearData[0]:0}}';
						yt2 = '{{isset($yearData[1])?$yearData[1]:0}}';
                        var t = '{{$startDateOrderMonth}}';
                        tt=t-1;
						ytp1 = yt1 - 1;
						ytp2 = yt2 - 1;
						$( "#start_date" ).datepicker({
							changeMonth: false,
							changeYear: false,
							dateFormat: "{{ config('app.date_format_js') }}",
							minDate: new Date({{ $startDateOrderYear }}, tt, {{$startDateOrderDate}}),
							maxDate: new Date(ytp2, 2, 31),
							onSelect: function(selected) {
								$("#end_date").datepicker("option","minDate",selected)
							}
						});

                        $( "#end_date" ).datepicker({
                            changeMonth: false,
                            changeYear: false,
                            dateFormat: "{{ config('app.date_format_js') }}",
                            minDate: new Date({{ $startDateOrderYear }}, tt, {{$startDateOrderDate}}),
                            maxDate: new Date(ytp2, 2, 31),
                            onSelect: function(selected) {
                                $("#start_date").datepicker("option","maxDate",selected)
                            }
                        });
					}
				}
			
		});
    });
	$(document).ready(function () {
        


                    var d = new Date();
                    var n = d.getFullYear();

                    var y='{{ $years->name }}';
                    var t='{{ $startDateOrderMonth}}';
                    tt = t-1;
                    if(y == 'Calendar year'){

                        $( "#start_date" ).datepicker({
                            changeMonth: false,
                            changeYear: false,
                            dateFormat: "{{ config('app.date_format_js') }}",
                            minDate: new Date('{{ $startDateOrderYear }}', tt, {{$startDateOrderDate}}),
                            maxDate: new Date(n, 11, 31),
                            onSelect: function(selected) {
                                $("#end_date").datepicker("option","minDate",selected)
                            }
                        });
                        $( "#end_date" ).datepicker({
                            changeMonth: false,
                            changeYear: false,
                            dateFormat: "{{ config('app.date_format_js') }}",
                            minDate: new Date('{{ $startDateOrderYear }}', tt, {{$startDateOrderDate}}),
                            maxDate: new Date(n, 11, 31),
                            onSelect: function(selected) {
                                $("#start_date").datepicker("option","maxDate",selected)
                            }
                        });
                        

                    }else{
                        $( "#start_date" ).datepicker({
                            changeMonth: false,
                            changeYear: false,
                            dateFormat: "{{ config('app.date_format_js') }}",
                            minDate: new Date('{{ $startDateOrderYear }}', tt, {{$startDateOrderDate}}),
                            maxDate: new Date('{{isset($yearData[1])?$yearData[1]:''}}', 2, 31),
                            onSelect: function(selected) {
                                $("#end_date").datepicker("option","minDate",selected)
                            }
                        });
                        $( "#end_date" ).datepicker({
                            changeMonth: false,
                            changeYear: false,
                            dateFormat: "{{ config('app.date_format_js') }}",
                            minDate: new Date('{{ $startDateOrderYear }}', tt, {{$startDateOrderDate}}),
                            maxDate: new Date('{{isset($yearData[1])?$yearData[1]:''}}', 2, 31),
                            onSelect: function(selected) {
                                $("#start_date").datepicker("option","maxDate",selected)
                            }
                        });

                    }



        $(".js-example-placeholder-single").select2({
            placeholder: "{{trans('labels.backend.courses.select_category')}}",
        });

        $(".js-example-placeholder-multiple").select2({
            placeholder: "{{trans('labels.backend.courses.select_teachers')}}",
        });
    });
		
    $(document).ready(function () {
		

        $(".js-example-placeholder-single").select2({
            placeholder: "{{trans('labels.backend.courses.select_category')}}",
        });

        $(".js-example-placeholder-multiple").select2({
            placeholder: "{{trans('labels.backend.courses.select_teachers')}}",
        });
		
		
        //------------------------in progress-----------------------------------//
        $('#inprg').click(function(){
            //alert('hello');
            $.ajax({
                type:'get',
                url:'inprogress',
                success:function(data) {
                    //$.each(data, function(a,b) {
                    	
                    //}); 
                    //$("#msg").html(data.msg);
                }
            });
        });
        //-----------------------------completed-----------------------------//
		
        $('#completed').click(function(){
            //alert('hello');
            $.ajax({
                type:'get',
                url:'completed',
                success:function(data) {
                    // $.each(data, function(a,b) {
                    
                    // $('.card-body').append('hello');
                    //}); 
                    //$("#msg").html(data.msg);
                }
            });
        });
		
		jQuery('#div1').show();
        jQuery('.showSingle').click(function(){
            
            jQuery('.targetDiv').hide();
            jQuery('#div'+$(this).attr('target')).show();
        });
    });
    
    function reset(){
        $('select[name="course_year"]').val("");
        $('select[name="course_type"]').val("");
        $("#start_date").val("");
        $("#end_date").val("");
    }
</script>

<script type="text/javascript">
    $(document).ready(function () {
            
            var selecttrack = $("#selecttrack").val();

            if(selecttrack) {
                $.ajax({
                    url: 'searchcategory/'+selecttrack,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        //  alert(data); exit;
                        
                        $('select[name="category"]').empty().append('<option value="">Select Category</option>');
                         //$('select[name="category_id"]').append('<option value= "">Select Category</option>');
                        $.each(data, function(key, value) {
                            @if(!empty($_GET['category']))
                                var selcat='{{$_GET['category']}}';
                                if(selcat==key){
                                    $('select[name="category"]').append('<option value="'+ key +'" selected>'+ value +'</option>');
                                }else{
                                    $('select[name="category"]').append('<option value="'+ key +'">'+ value +'</option>');
                                }
                            @else
                                 $('select[name="category"]').append('<option value="'+ key +'">'+ value +'</option>');
                            @endif




                        });


                    }
                });
            }else{
                $('select[name="category"]').empty().append('<option value="">Select Category</option>');
            }
        });

        $(document).on('change', '#selecttrack', function () {
                var selecttrack = $(this).val();

            if(selecttrack) {
                $.ajax({
                    url: 'searchcategory/'+selecttrack,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        //  alert(data); exit;
                        
                        $('select[name="category"]').empty().append('<option value="">Select Category</option>');
                         //$('select[name="category_id"]').append('<option value= "">Select Category</option>');
                        $.each(data, function(key, value) {
                            $('select[name="category"]').append('<option value="'+ key +'">'+ value +'</option>');
                        });


                    }
                });
            }else{
                $('select[name="category"]').empty().append('<option value="">Select Category</option>');
            }
        });
</script>

<script>
// $(".renewal").on('click',function(){
//     //var nam = $(this).parent().find("div[class ='date']").attr('id');
//     var nam = $(this).parent().next().attr('id');
//     //var nam = this.id;\
//     //console.log(this.next());
//     console.log(nam);

//    // $(this).closest('input',function(){
//         //$("div[id ="+nam+"]").toggle();
//         $("#"+nam).datepicker(
//             {   changeYear: true, 
//                 showButtonPanel: true,  
//                 minDate:'0' });
//         //$("input[id ="+nam+"]").show().focus();
//         //$('#' + nam).show();
//         //$('#' + nam).toggle();
//     //});
// })

    
</script>
<script>

$(document).ready(function () {
    $(".renewal").popover({                                         //Initiate content Text To HTML for all Popovers, once on Document Ready
            html: true
        });
    $(".renewal").on('click',function(){
        var nam = $(this).attr('data-iD');
        var elem = this;
        $(this).popover();
        $(".close_popover").on('click',function(){
                $(elem).popover('hide');
        });
        $(this).popover().on('shown.bs.popover', function () {
            $('.dateP').off().on('click',function(){
                if($("#datepicker_"+nam).css("display") == "none"){
                    console.log("hello");
                    $("#datepicker_"+nam).datepicker(
                    {   
                        onSelect: function(dateText, inst) {
                                $('#datepicker1').val(dateText);
                                $('#datepicker123').val(dateText);
                                $('#submit_'+nam).attr('disabled',false);
                                    },
                        minDate:'0',
                        maxDate: "2022-01-31",
                        dateFormat: 'yy-mm-dd',            
                    });
                    $("#datepicker_"+nam).css("display","flex");
                }else{
                    console.log("bye");
                    $("#datepicker_"+nam).css("display","none");
                }
            
            });
            
        });
    });

});


</script>
@endsection
