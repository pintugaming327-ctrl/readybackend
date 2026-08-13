@extends('frontend.layouts.app'.config('theme_layout'))

@push('after-styles')

    {{--<link rel="stylesheet" href="{{asset('plugins/YouTube-iFrame-API-Wrapper/css/main.css')}}">--}}
<link href="{{asset('assets/css/learnnow_css/wow_book.css')}}" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.plyr.io/3.5.3/plyr.css"/>
    <link href="{{asset('plugins/touchpdf-master/jquery.touchPDF.css')}}" rel="stylesheet">
	
	<script src="{{asset('assets/js/learnnow_js/jquery.js')}}"></script> 
     <script src="{{asset('assets/js/learnnow_js/wow.min.js')}}"></script> 
     <script src="{{asset('assets/js/learnnow_js/pdf.combined.min.js')}}"></script> 
     <script src="{{asset('assets/js/learnnow_js/wow_book.min.js')}}"></script> 
     <script src="{{asset('assets/js/learnnow_js/jquery.easing.min.js')}}"></script> 
     <script src="{{asset('assets/js/learnnow_js/jquery.fittext.js')}}"></script> 

    <style>
        .test-form {
            color: #333333;
        }

      .course-details-category ul li {
               width: 100%;
        }
        .sidebar.is_stuck {
            top: 15% !important;
        }
        .course-timeline-list {
            max-height: 300px;
            overflow: auto;
        }

       

        .options-list li {
            list-style-type: none;
        }

        .options-list li.correct {
            color: green;

        }

        .options-list li.incorrect {
            color: red;

        }

        .options-list li.correct:before {
            content: "\f058"; /* FontAwesome Unicode */
            font-family: FontAwesome;
            display: inline-block;
            color: green;
            margin-left: -1.3em; /* same as padding-left set on li */
            width: 1.3em; /* same as padding-left set on li */
        }

        .options-list li.incorrect:before {
            content: "\f057"; /* FontAwesome Unicode */
            font-family: FontAwesome;
            display: inline-block;
            color: red;
            margin-left: -1.3em; /* same as padding-left set on li */
            width: 1.3em; /* same as padding-left set on li */
        }

        .options-list li:before {
            content: "\f111"; /* FontAwesome Unicode */
            font-family: FontAwesome;
            display: inline-block;
            color: black;
            margin-left: -1.3em; /* same as padding-left set on li */
            width: 1.3em; /* same as padding-left set on li */
        }

        .touchPDF {
            border: 1px solid #e3e3e3;
        }

        .touchPDF > .pdf-outerdiv > .pdf-toolbar {
            height: 0;
            color: black;
            padding: 5px 0;
            text-align: right;
        }

        .pdf-tabs {
            width: 100% !important;
        }

        .pdf-outerdiv {
            width: 100% !important;
            left: 0 !important;
            padding: 0px !important;
            transform: scale(1) !important;
        }

        .pdf-viewer {
            left: 0px;
            width: 100% !important;
        }

        .pdf-drag {
            width: 100% !important;
        }

        .pdf-outerdiv {
            left: 0px !important;
        }

        .pdf-outerdiv {
            padding-left: 0px !important;
            left: 0px;
        }

        .pdf-toolbar {
            left: 0px !important;
            width: 99% !important;
            height: 30px;
        }

        .pdf-viewer {
            box-sizing: border-box;
            left: 0 !important;
            margin-top: 10px;
        }
 
        .pdf-title {
            display: none !important;
        }

        @media screen  and  (max-width: 768px) {

        }
html { scroll-behavior: smooth; } 
		
/** Custom Code **/
.breadcrumb-area2 .breadcrumb-content .breadcrumb__list {
    margin-top: -15px;
    float: right;
}
.breadcrumb-area2 .breadcrumb-content .breadcrumb__title {
    float: left;
	margin-top: 4px;
	font-size: 26px;
}
section > .container, section > .container-fluid {
    padding-top: 15px;
    padding-bottom: 40px;
}
.breadcrumb-area2 .breadcrumb-content {
    padding-right: 0;
}
section.course-details-section {
    padding: 0;
}
.course-details-item .course-single-text .course-title h2 {
    font-size: 22px;
    font-weight: 800;
    margin: 0;
	display: inline-block;
	/**background: #dedede;**/
	padding: 10px 10px 6px 0;
	width: 85%;
}
.course-details-content {
    background: #efefef;
    padding: 20px 25px;
	    max-height: 400px;
    overflow-y: auto;
}
.course-details-item .course-single-text .course-title .arrowDiv {
    float:right;
	padding: 5px 0 5px 20px;
}
.course-details-item .course-single-text .course-title .arrowDiv a {
   width:32px;
   height:32px;
   line-height:32px;
   text-align:center;
   background: #da2d29;
   display: inline-block;
   color: #fff;
   font-size: 15px;
   border-radius: 4px;
}		
.course-details-content p {
    margin-bottom: 10px;
}
.course-title {
    margin-bottom: 10px;
}
.side-bar {
    margin-top: 10px;
}
.mb10 {
	margin-bottom:10px
}
.course-details-category a.btn.gradient-bg.btn-block.text-white {
    padding: 5px;
	background: #da2d29;
    font-size: 14px;
	margin-top: 5px;
    margin-bottom: 15px;
    display: inline-block;
}
.hdText {
    padding: 0;
    margin: 0px 0 10px;
}
.course-details-category ul.course-timeline-list li a {
    font-size: 14px !important;
    color: #5c5b5b;
}
.course-details-category ul.course-timeline-list li{
	border-bottom: 1px dashed;
}
.course-details-content ul {
    margin-bottom: 10px;
}
.couse-feature.ul-li-block {
    background: #efefef;
    padding: 10px 10px 15px 15px;
}
.couse-feature li {
    font-size: 13px !important;
    color: #5c5b5b !important;
	    padding: 4px 0;
}
.course-details-category ul.course-timeline-list li .fa-check-square {
    top: 12px !important;
}
.couse-feature ul li span {
    float: right;
}
.mb-4 {
    margin-bottom: 30px!important;
}
.course-details-content.videoSec {
    background: none;
    padding: 0;
	overflow: unset;
	    margin-bottom: 105px;
}
.course-details-content p {
    margin-bottom: 0px;
    padding: 7px 0;
    font-size: 14px;
}
.test-form h4, .course-details-item h4 {
    font-weight: 600;
    font-size: 18px;
    margin-bottom: 10px !important;
}
.test-form input.btn.gradient-bg.text-white.font-weight-bold, .course-details-item button.btn.gradient-bg.font-weight-bold.text-white {
    background: #da2d29;
    padding: 8px;
    font-size: 13px;
}
.test-form input.btn.gradient-bg.text-white.font-weight-bold {    
    margin: 15px 0 25px;
}
.course-details-item button.btn.gradient-bg.font-weight-bold.text-white {
    float: right;
    position: absolute;
    top: 55px;
    right: 15px;
}
.test-form .radio input[type="radio"] {
    top: 2px;
    position: relative;
    margin-right: 3px;
}
.course-details-item ul.options-list p {
    margin-bottom: 0;
}
.course-details-category.ul-li h4.breadcrumb__title {
    margin: 0;
	font-size: 18px;
    font-weight: 700;
}
.course-details-category.ul-li ul.breadcrumb__list {
    text-align: left;
}
.starMarking {
    padding-bottom: 0;
}
.course-single-pic span.seller-badge {
    position: absolute;
    top: 0;
    right: 0;
    background: #da2d29;
    color: #fff;
    font-size: 13px;
    padding: 2px 8px;
}
ul.breadcrumb__list li {
    width: 100%;
    float: left;
}
.panelsbBox {
    margin-bottom: 10px;
}
.inner_home_icon {
    right: 2%;
    margin-top: 25px;
    position: relative;
    float: right;
}
.inner_home_icon a {
    border: 1px solid #da2d29;
    color: #da2d29;
}
ul.breadcrumb__list .starMarking span {
    color: #f3c124;
}
#bs-example-navbar-collapse-1 {
            display: none;
        }

        .wowbook {
            font-family: "Open Sans","Helvetica Neue",Arial,sans-serif;
        }
        .wowbook-page-content {
            padding: 1.5em;
        }
        .wowbook ul {
            padding-left: 1em;
        }
        .book-thumb {
            height: 150px;
            box-shadow: 0 0 3px rgba(0, 0, 0, 0.5)
        }

        #book1-trigger, #book2-trigger, #book3-trigger {
            cursor: pointer;
        }
        #book1-trigger:hover, #book2-trigger:hover, #book3-trigger:hover {
            background: #f8f8f8;
        }
     
        .wowbook-lightbox > .wowbook-close {
            background: transparent !important;
            border: none !important;
            color: #222 !important;
            font-size: 2.5em;
        }
        .wowbook-lightbox > .wowbook-close:hover {
            background: #444 !important;
            color: white !important;
            border-radius: 3px;
        }


        .lightbox-images1 .wowbook-book-container {
            background: #6d6b92; /* Old browsers */
            background: -moz-radial-gradient(center, ellipse cover, #ffffff 0%, #6d6b92 100%); /* FF3.6-15 */
            background: -webkit-radial-gradient(center, ellipse cover, #ffffff 0%,#6d6b92 100%); /* Chrome10-25,Safari5.1-6 */
            background: radial-gradient(ellipse at center, #ffffff 0%,#6d6b92 100%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
        }
        .lightbox-images1 > .wowbook-close,
        .lightbox-images2 > .wowbook-close {
            color: #ccc !important;
        }
        .lightbox-images2 .wowbook-book-container {
            background: #1E2831; /* Old browsers */
            background: -moz-radial-gradient(center, ellipse cover, #ffffff 0%, #1E2831 100%); /* FF3.6-15 */
            background: -webkit-radial-gradient(center, ellipse cover, #ffffff 0%,#1E2831 100%); /* Chrome10-25,Safari5.1-6 */
            background: radial-gradient(ellipse at center, #ffffff 0%,#1E2831 100%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
        }



        .lightbox-pdf  .wowbook-book-container {
            background: #e5e5e5 url(./img/bg-lightbox-pdf.png); /* Old browsers */
            background: #e5e5e5 -moz-radial-gradient(center, ellipse cover, #ffffff 20%, #bbbbbb 100%); /* FF3.6-15 */
            background: #e5e5e5 -webkit-radial-gradient(center, ellipse cover, #ffffff 20%,#bbbbbb 100%); /* Chrome10-25,Safari5.1-6 */
            background: #e5e5e5 radial-gradient(ellipse at center, #ffffff 20%,#bbbbbb 100%); /* W3C, IE10+, FF16+, Chrome26+,Opera12+, Safari7+*/
        }


        .lightbox-html  .wowbook-book-container {
            /*background: url(img/book_html/wood.jpg);*/
        }
        .lightbox-html .wowbook-toolbar {
            margin-top: 1em; /* FIXME */
            box-sizing: content-box !important;
        }

        .lightbox-html .wowbook-controls {
            border-radius: 6px;
            width: auto;
        }

        .lightbox-html.wowbook-mobile .wowbook-toolbar {
            margin: 0;
        }

        .lightbox-html.wowbook-mobile .wowbook-controls {
            border-radius: 0;
            width: 100%;
        }

/** Own Custom **/
.wowbook-lightbox {
    width: 62.8% !important;
    height: 460px !important;
    left: 105px !important;
    position: relative;
   /** margin-top: -740px !important;**/
	    top: 0 !important;
	bottom:0;
	z-index: 1;
}
   .wowbook-lightbox {position:absolute !important; top: 200px !important;}
		.height-180{height:480px; overflow:hidden;}
.wowbook-lightbox .wowbook-toolbar {
    bottom: 15px !important;
}
.wowbook-lightbox > .wowbook-close {
    display: none;
}
.course-single-text p {    
	overflow-y: auto;
   
}
@media only screen and (max-width: 1366px) {
.wowbook-lightbox {
    width: 62.8% !important;
    left: 105px !important;
	/**margin-top: -740px !important;**/
}
}
@media only screen and (max-width: 1280px) {
.wowbook-lightbox {
    width: 66.2% !important;
    left: 71px !important;
	/**margin-top: -695px !important;**/
}
}
@media only screen and (max-width: 1024px) {
.wowbook-lightbox {
    width: 67.2% !important;
    left: 48px !important;
	top: 208px !important;
}
.course-details-content.videoSec {
    margin-bottom: 30px;
}
}
@media only screen and (max-width: 991px) {
.courselessonBlade .col-md-9, .courselessonBlade .col-md-3 {
	flex: 100%;
    max-width: 100%;
}
.wowbook-lightbox {
    width: 70.2% !important;
    left: 146px !important;
   /** margin-top: -1265px !important;**/
}
}
@media only screen and (max-width: 768px) {
.wowbook-lightbox {
    width: 85.7% !important;
    left: 55px !important;
}
}
@media (max-width: 640px) {
.wowbook-lightbox {
    width: 79.6% !important;
    left: 66px !important;
    /**margin-top: -1292px !important;**/
	    top: 260px !important;
}
.course-details-item .course-single-text .course-title h2 {
    width: 80%;
}
.wowbook-control {   
    font-size: 25px;   
    width: 30px;
    min-width: 35px;
}
}
@media (max-width: 480px) {
.wowbook-lightbox {
    width: 82.6% !important;
    left: 30px !important;
}
.wowbook-control {
    font-size: 20px;
    width: 30px;
    min-width: 30px;
}
.course-details-item .course-single-text .course-title h2 {
    width: 70%;
}
}
@media (max-width: 360px) {
.course-details-item .course-single-text .course-title h2 {
    width: 65%;
}
.wowbook-lightbox {
  width: 91.5% !important;
    left: 15px !important;
	height: 370px !important;
    top: 308px !important;
}
.height-180 {
    height: 390px;
}
.course-single-text.mb-5 {    
	height: unset !important;
	margin-bottom: 0 !important;
}
.wowbook-control {
    font-size: 15px;
    width: 20px;
    min-width: 20px;
}
.inner_home_icon {
    right: unset;
    margin-top: unset;
    float: unset;
    display: table;
    margin: 20px auto 0;
}
.course-single-text iframe {
    height: 250px !important;
}
div#download {
    padding: 5px 6px !important;
}
.test-form input.btn.gradient-bg.text-white.font-weight-bold, .course-details-item button.btn.gradient-bg.font-weight-bold.text-white {
    float: unset;
    position: relative;
    top: unset;
    right: unset;
    margin-bottom: 5px;
    margin: 10px auto;
    display: table;
}
}
.btn-fullscreen{ 
    border: 1px solid #b8b2bc;
    padding: 3px 5px;
    border-radius: 5px;
    margin-right:0px;
    cursor: pointer; background: #fff; font-size: 16px; line-height: 19px; float: right; margin-top: 8px;}
.box-fullscreen {
    position: fixed; background: #fff; padding:0px 0px;
    top: -10px;
    left: 0;
    right: 0;
    bottom: 0;
    margin: 0;
    margin-bottom: 0;
    z-index: 9999;
}

.viframe{
    height:580px;
}
.box-fullscreen .course-single-text .course-title h2,.box-fullscreen .course-single-text .course-title .arrowDiv{ display: none; }

/* .box-fullscreen iframe { height: -webkit-fill-available !important; } */
/* .box-fullscreen iframe { height: 100vh !important; } */

video[name="media"] {
        width: 100%;
    }

 .box-fullscreen .btn-fullscreen   {position: absolute;
    right: 1px;
    top: 1px;}


/* 
========================
      BUTTON THREE
========================

.BackLink---link---nhXpt
*/
.BackLink{
  color: #FFF;
  transition: all 0.5s;
  position: relative;
}
.BackLink::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: 1;
  background-color: rgba(255,255,255,0.1);
  transition: all 0.3s;
}
.BackLink:hover::before {
  opacity: 0 ;
  transform: scale(0.5,0.5);
}
.BackLink::after {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: 1;
  opacity: 0;
  transition: all 0.3s;
  border: 1px solid rgba(255,255,255,0.5);
  transform: scale(1.2,1.2);
}
.BackLink:hover::after {
  opacity: 1;
  transform: scale(1,1);
}

    </style>
@endpush


@section('content')
    <!-- Start of breadcrumb section
        ============================================= -->
   <!-- <section class="breadcrumb-area breadcrumb-area2" style="height: 130px;">
	<div class="inner_home_icon">
                        <a href="{{url('/')}}">
                        <i class="fa fa-home"></i>
                    </a>
                    </div>
    <div class="container" style="padding-bottom: 0;padding-top: 15px;">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-content">
                    <p class="breadcrumb__meta"><span class="seller-badge">E-LEARNING</span></p>
                    <h2 class="breadcrumb__title">{{$lesson->course->title}}</h2>
                    <!--<h3>{!! $lesson->course->description !!}</h3>
                    <ul class="breadcrumb__list">
                        <li><b>@lang('labels.frontend.course.ratings')</b></li>
                        <li>
                            <div class="starMarking">
                            	@for($i=1; $i<=(int)$lesson->course->rating; $i++)
                            		<span class="fa fa-star"></span>
                            	@endfor
                        	</div>
                            ({{(int)$lesson->course->rating}} @lang('labels.frontend.course.ratings'))
                        </li>
                        <li>{{$lesson->course->students()->count() }}  @lang('labels.frontend.course.enrolled') </li>
                       
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section> -->

        <!--banner section-->



    <!-- End of breadcrumb section
        ============================================= -->


    <!-- Start of course details section
        ============================================= -->
    <section id="course-details" class="course-details-section courselessonBlade">
		<div class="inner_home_icon">
                        <a href="{{url('/')}}">
                        <i class="fa fa-home"></i>
                    </a>
                    </div>
        <div class="container" style="padding-bottom: 30px;">
            <div class="row main-content">
                <div class="col-md-9">
                    @if(session()->has('success'))
                        <div class="alert alert-dismissable alert-success fade show">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            {{session('success')}}
                        </div>
                    @endif
                    @include('includes.partials.messages')

                    <div class="course-details-item border-bottom-0 mb-0 fullBox">
						<!--
                        @if($lesson->lesson_image != "")
                            <div class="course-single-pic mb30">
                                <img src="{{asset('storage/uploads/'.$lesson->lesson_image)}}"
                                     alt="">
                            </div>
                        @endif
						-->

                        @if ($test_exists)
                            <div class="course-single-text">
                                <div class="course-title mt10 headline relative-position">
                                    <h2> 
                                        @lang('labels.frontend.course.test')
                                            : {{$lesson->title}}
                                    </h2>
                                  
									<div class="arrowDiv">
										 @if ($previous_lesson)
										<a href="{{ route('lessons-preview.lessonPreview', [base64_encode($previous_lesson->course_id), $previous_lesson->model->slug]) }}"><i class="fa fa-chevron-left" aria-hidden="true"></i></a>
										 @endif
										 @if($next_lesson)
                                    @if((int)config('lesson_timer') == 1 && $lesson->isCompleted() )
										<a href="{{ route('lessons-preview.lessonPreview', [base64_encode($next_lesson->course_id), $next_lesson->model->slug]) }}"><i class="fa fa-chevron-right" aria-hidden="true"></i></a>
										 @else
										<a href="{{ route('lessons-preview.lessonPreview', [base64_encode($next_lesson->course_id), $next_lesson->model->slug]) }}"><i class="fa fa-chevron-right" aria-hidden="true"></i></a>
										 @endif
                                @endif
								
									</div>
                                </div>
                                <!--<div class="course-details-content">
                                    <p class="boxAreaPanel"> {!! $lesson->full_text !!} </p>
                                </div>-->
                            </div>
                       
						
                            @if (!is_null($test_result))
                                <?php
	$percentage="0";	$round="0";			
	$getmarks = $test_result->test_result;
	$totalmarks = $test_result->totalmarks;
	if($getmarks!="" && $totalmarks!=""){
		$percentage = $getmarks*100/$totalmarks;
		$round = round($percentage, 0);
	}				
	
	$testscore = $test_result->test_score;
?>
<!--
@if($testscore < $round)
<div class="alert alert-info" style="padding: 7px 15px;margin-bottom: 5px;">
@lang('labels.frontend.course.your_test_score'): {{$round}} % (Pass)
</div>
@else
<div class="alert alert-danger" style="padding: 7px 15px;margin-bottom: 5px;">
@lang('labels.frontend.course.your_test_score'): {{$round}} % (Fail)
</div>
@endif
                                @if($test_result->attempt < $lesson->test_attempt)
                                    <form action="{{route('lessons.retest',[$test_result->test->slug])}}" method="post">
                                        @csrf
                                        <input type="hidden" name="result_id" value="{{$test_result->id}}">
                                        <button type="submit" class="btn gradient-bg font-weight-bold text-white"
                                                href="">
                                            @lang('labels.frontend.course.give_test_again')
                                        </button>
                                    </form>
                                @endif
								-->
                                @if(count($lesson->questions) > 0  )
                                    <hr style="border-top: 1px dashed #ccc;">

                                    @foreach ($lesson->questions as $question)

                                        <h4 class="mb-0">{{ $loop->iteration }}
                                            . {{ $question->question }} @if(!$question->isAttempted($test_result->id))
                                                <small class="badge badge-danger"> @lang('labels.frontend.course.not_attempted')  </small> @endif
                                        </h4>
                                        <ul class="options-list pl-4">
                                            @foreach ($question->options as $option)

                                                <li class="@if(($option->answered($test_result->id) != null && $option->answered($test_result->id) == 1) || ($option->correct == true)) correct @elseif($option->answered($test_result->id) != null && $option->answered($test_result->id) == 2) incorrect  @endif"> {{ $option->option_text }}

                                                    @if($option->correct == 1 && $option->explanation != null)
                                                        <p class="text-dark">
                                                            <b>@lang('labels.frontend.course.explanation')</b><br>
                                                            {{$option->explanation}}
                                                        </p>
                                                    @endif
                                                </li>

                                            @endforeach
                                        </ul>
                                        <hr style="border-top: 1px dashed #ccc;">
                                    @endforeach

                                @else
                                    <h3>@lang('labels.general.no_data_available')</h3>

                                @endif
                            @else
                                <div class="test-form">
                                    @if(count($lesson->questions) > 0  )
                                        <form action="{{ route('lessons.test', [$lesson->slug]) }}" method="post">
                                            {{ csrf_field() }}
                                            @foreach ($lesson->questions as $question)
                                                <h4 class="mb-0">{{ $loop->iteration }}. {{ $question->question }}</h4>
                                                
                                                @foreach ($question->options as $option)
                                                    <div class="radio">
                                                        <label>
                                                            <input type="radio" name="questions[{{ $question->id }}]"
                                                                   value="{{ $option->id }}"/>
                                                           <!-- <span class="cr"><i class="cr-icon fa fa-circle"></i></span> -->
                                                            {{ $option->option_text }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            
                                            @endforeach
                                            <input class="btn gradient-bg text-white font-weight-bold" type="submit"
                                                   value=" @lang('labels.frontend.course.submit_results') "/>
                                        </form>
                                    @else
                                        <h3>@lang('labels.general.no_data_available')</h3>

                                    @endif
                                </div>
                            @endif
                           
                        @else
                            <div class="course-single-text">
                                <div class="course-title mt10 headline relative-position">
                                    <h2>
                                        {{$lesson->title}}
                                    </h2>
                                    <br>
                                    <!-- <span style="background-color: yellow;font-size: 14px">Note : Please Press <b>"Save And Exit Button Or Exit Training Link"  For Capturing Course Progress.</b></span> -->
                                                            <span style="background-color: yellow; font-size:14px;">
    <span style="color:red;"><b>Kindly Note :</b></span> 
    Press <b>"Save And Exit Button Or Exit Training Link"</b> For Capturing Course Progress.
</span>
									<div class="arrowDiv">
										 @if ($previous_lesson)
										<a href="{{ route('lessons-preview.lessonPreview', [base64_encode($previous_lesson->course_id), $previous_lesson->model->slug]) }}"><i class="fa fa-chevron-left" aria-hidden="true"></i></a>
										 @endif
										 @if($next_lesson)
                                    @if((int)config('lesson_timer') == 1 && $lesson->isCompleted() )
										<a href="{{ route('lessons-preview.lessonPreview', [base64_encode($next_lesson->course_id), $next_lesson->model->slug]) }}"><i class="fa fa-chevron-right" aria-hidden="true"></i></a>
										 @else
										<a href="{{ route('lessons-preview.lessonPreview', [base64_encode($next_lesson->course_id), $next_lesson->model->slug]) }}"><i class="fa fa-chevron-right" aria-hidden="true"></i></a>
										 @endif
                                @endif
									</div>
                                    <i class="fa fa-arrows-alt btn-fullscreen" aria-hidden="true"></i>
                                </div>
                                
                            </div>
                            
                            @if ($video_url != '')
                            <iframe src="{{$video_url}}" frameborder="0" height="500" width="100%" style="height:480px;" class="otheriframe"  allow="fullscreen"> </iframe>
                            @else

						 	@if($lesson->scorm_lesson == 1)
                            <div class="course-single-text">
                                    <!--a href="javascript:;" onClick="PopUpWindows('{{config('app.scorm_url')}}launch/index.php?cid={{$lesson->lessoncode}}&lid={{Auth::user()->id}}&type=lesson','Launcher');"  title="Launch Course" class="text-black mb-3 text-uppercase font-weight-bold"><i class="la la-play-circle-o course-play__icon"></i> {{$lesson->title}}</a-->
									<iframe src="{{config('app.scorm_url')}}launch/index.php?cid={{$lesson->lessoncode}}&lid={{Auth::user()->id}}&type=lesson"  frameborder="0" height="500" width="100%" class="viframe" allow="fullscreen"> </iframe>
                                    {{-- <a href="{{config('app.scorm_url')}}launch/index.php?cid={{$lesson->lessoncode}}&lid={{Auth::user()->id}}&type=lesson">@lang('labels.backend.courses.scorm_lesson')</a> --}}
                            </div>
                            @elseif ($lesson->lesson_type == 3 && isset($lesson->aiccCourseDescription))
                            @php
                            
                                $aiccQueryParams = array('aicc_url' => config('app.aicc_url'),'aicc_sid' => $aicc_session->session_id);
                               
                                $au = $lesson->aiccCourseDescription->assignableUnits->first();
                               
                               

                            @endphp
                               {{-- <a class="btn btn-success" href="{{$au->file_name . '?'. $au->web_launch. '&' . http_build_query($aiccQueryParams)}}" target="__blank">Launch Course</a>
                             --}}
                               <iframe src="{{$au->file_name . '?'. $au->web_launch. '&' . http_build_query($aiccQueryParams)}}" frameborder="0" height="500" width="100%" style="height:480px;" allow="fullscreen"> </iframe>
                        
                            @endif
                        @endif
                        @endif
                        
						
					
					@if($lesson->mediaPDF !="")
                            <div class="course-single-text height-180" id="pdf" style="position:relative;">
                                <script type="text/javascript">
                                    var wb=$.noConflict();
                                        wb(function(){

                                    function fullscreenErrorHandler(){
                                        if (self!=top) return "The frame is blocking full screen mode. Click on 'remove frame' button above and try to go full screen again."
                                        }

                                            var optionsBook2 = {
                                                 height   : 840
                                                ,width    : 360
                                                // ,maxWidth : 800
                                                // ,maxHeight : 400
                                                ,pageNumbers: false

                                                ,pdf: "{{asset('storage/uploads/'.$lesson->mediaPDF->name)}}"
                                                ,pdfFind: true
                                                ,pdfTextSelectable: true

                                                ,lightbox : "#book2-trigger"
                                                ,lightboxClass : "lightbox-pdf"
                                                ,centeredWhenClosed : true
                                                ,hardcovers : true
                                                ,curl: false
                                                ,toolbar: "lastLeft, left, currentPage, right, lastRight, find, toc, zoomin, zoomout, download, flipsound, fullscreen, thumbnails"
                                                ,thumbnailsPosition : 'bottom'
                                                ,responsiveHandleWidth : 50
                                                ,onFullscreenError: fullscreenErrorHandler
                                            };
											
                                            var books = {
                                              
                                                "#book2" : optionsBook2
                                            };
											
											
                                             buildBook("#book2");

                                            function buildBook( elem ){
                                                var book=wb.wowBook(elem);
                                                if (!book) {
                                                    wb(elem).wowBook( books[elem] );
                                                    book=wb.wowBook(elem);
                                                }
                                                
                                                book.showLightbox();
                                            }

                                            });
                                        </script>
                                    <div id="myPDF"></div>
									<div class="course-single-text">
										<div id='book2'></div>
									</div>
                                </div>
								
                        @endif
						
					
                        @if($lesson->mediaVideo && $lesson->mediavideo->count() > 0)
                            <div class="course-single-text mb-4" id="video">
                                @if($lesson->mediavideo != "")
                                    <div class="course-details-content videoSec">
                                        <div class="video-container" data-id="{{$lesson->mediavideo->id}}">
                                            @if($lesson->mediavideo->type == 'youtube')


                                                <div id="player" class="js-player" data-plyr-provider="youtube"
                                                     data-plyr-embed-id="{{$lesson->mediavideo->file_name}}"></div>
                                            @elseif($lesson->mediavideo->type == 'vimeo')
                                                <div id="player" class="js-player" data-plyr-provider="vimeo"
                                                     data-plyr-embed-id="{{$lesson->mediavideo->file_name}}"></div>
                                            @elseif($lesson->mediavideo->type == 'upload')
                                                <video poster="" id="player" class="js-player" playsinline controls>
                                                    <source src="{{$lesson->mediavideo->url}}" type="video/mp4"/>
                                                </video>
                                            @elseif($lesson->mediavideo->type == 'embed')
											<p style="height: 400px;">{!! $lesson->mediavideo->url !!}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if($lesson->mediaAudio)
                            <div class="course-single-text mb-3" id="audio">
                                <audio id="audioPlayer" controls style="width: 100%;">
                                    <source src="{{$lesson->mediaAudio->url}}" type="audio/mp3"/>
                                </audio>
                            </div>
                        @endif


                        @if(($lesson->downloadableMedia != "") && ($lesson->downloadableMedia->count() > 0))
                            <div class="course-single-text px-3 py-1 gradient-bg text-white mb-4" style="background: #da2d29;">
                                <div class="course-title mt10 headline relative-position" style="margin-bottom: 0;">
                                    <h4 class="text-white" style="margin: 0;font-size: 18px;">
                                        @lang('labels.frontend.course.download_files')
                                    </h4>
                                </div>

                                @foreach($lesson->downloadableMedia as $media)
                                    <div class="course-details-content text-white" id="download" style="padding: 5px 15px;max-height: 45px; overflow-y: unset;">
                                        <p class="form-group" style="border-bottom: none">
                                            <a href="{{ route('download',['filename'=>$media->name,'lesson'=>$lesson->id]) }}"
                                               class="text-black font-weight-bold"><i
                                                        class="fa fa-download"></i> {{ $media->name }}
                                                ({{ number_format((float)$media->size / 1024 , 2, '.', '')}} @lang('labels.frontend.course.mb')
                                                )</a>
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        @endif
						@if($lesson->full_text=="")
						
						@else
						<!-- <div class="course-details-content">
							{!! $lesson->full_text !!}
						</div> -->
						
						@endif
                    </div>
                    <!-- /course-details -->

                    <!-- /market guide -->

                    <!-- /review overview -->
                </div>

                <div class="col-md-3" style="z-index:5; background:#fff;">

                <div class="side-bar" id="sidebar">
 <!-- <div class="course-single-pic mb10" style="position:relative;height: 130px;overflow: hidden;">
   <!--<img src="http://192.168.1.16/vidyakosh/public/storage/uploads/1575720592-slider1.jpg" alt="">-->
                          <!--  @foreach($course as $c)
                                <img src="{{asset('storage/uploads/'.$c->course_image)}}"
                                     alt="">
                            @endforeach
	  <span class="seller-badge">E-LEARNING</span>
    </div> -->

                        <div class="course-details-category ul-li">
							<div class="col p-0">
							  <h4 class="breadcrumb__title">{{$lesson->course->title}}</h4>
							   <ul class="breadcrumb__list">
                       <!--<li><b>@lang('labels.frontend.course.ratings')</b></li>-->
                        <li>
                            <span class="starMarking">
                            	@for($i=1; $i<=(int)$lesson->course->rating; $i++)
                            		<span class="fa fa-star"></span>
                            	@endfor
                        	</span>
                            ({{round($lesson->course->rating, 1)}} @lang('labels.frontend.course.ratings'))
                        </li>
                        <li><i class="fa fa-user" aria-hidden="true"></i> ({{$lesson->course->students()->count() }} @lang('labels.frontend.course.enrolled')) </li>
                       
                    </ul>
							</div>
                            <div class="col p-0">
                                @foreach($course as $c)
                                <a href="{{ route('courses.show', $c->slug) }}" class="btn gradient-bg btn-block text-white">Course Details</a>
                                @endforeach
                            </div>
                           
                            @if($lesson->course->progress() == 100)
                                @if(!$lesson->course->isUserCertified())
                                    <form method="post" action="{{route('admin.certificates.generate')}}">
                                        @csrf
                                        <input type="hidden" value="{{$lesson->course->id}}" name="course_id">
                                        <button class="btn btn-block text-white mb-3 text-uppercase font-weight-bold"
                                                id="finish">@lang('labels.frontend.course.finish_course')</button>
                                    </form>
                                @else
                                    <div class="panelsbBox">
                                        @lang('labels.frontend.course.certified')
                                    </div>
                                @endif
                            @endif


                            <h3 class="hdText">@lang('labels.frontend.course.course_timeline')</h3>
                            <ul class="course-timeline-list">
                                @foreach($lesson->course->courseTimeline()->orderBy('sequence')->get() as $key=>$item)
                                    @if($item->model && $item->model->published == 1)
                                        {{--@php $key++; @endphp--}}
                                        <li class="@if($lesson->id == $item->model->id) active @endif ">
                                            <a @if(in_array($item->model->id,$completed_lessons))href="{{route('lessons.show',['id' => base64_encode($lesson->course->id),'slug'=>$item->model->slug])}}"@endif>
                                                {{$item->model->title}}
                                                @if($item->model_type == 'App\Models\Test')
                                                    <p class="mb-0 text-white">
                                                        - @lang('labels.frontend.course.test')</p>
                                                @endif
                                                @if(in_array($item->model->id,$completed_lessons))<i
                                                        class="fa float-right fa-check-square"></i> @endif
                                            </a>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                        <div class="couse-feature ul-li-block">
                            <ul>
                                <li>@lang('labels.frontend.course.chapters')
                                    <span> {{$lesson->course->chapterCount()}} </span></li>
                                    <!--{{route('courses.category',['category'=>$lesson->course->category->slug])}} -->
                                <li>@lang('labels.frontend.course.category') <span><a
                                                href="#"
                                                target="_blank">{{$lesson->course->category->name}}</a> </span></li>
                              <!--  <li>@lang('labels.frontend.course.author') <span>

                   @foreach($lesson->course->teachers as $key=>$teacher)
                                            @php $key++ @endphp
                                            <a href="{{route('teachers.show',['id'=>$teacher->id])}}" target="_blank">
                           {{$teacher->full_name}}@if($key < count($lesson->course->teachers )), @endif
                       </a>
                                        @endforeach
                                    </span>
                                </li> 
                                <li>@lang('labels.frontend.course.progress') <span> <b>{{ $lesson->course->progress()  }} 
                                            % @lang('labels.frontend.course.completed')</b></span></li>-->
                            </ul>

                        </div>
   </div>

                    
                </div>
            </div>
        </div>
    </section>
    <!-- End of course details section
    ============================================= -->

@endsection

@push('after-scripts')
    {{--<script src="//www.youtube.com/iframe_api"></script>--}}
    <script src="{{asset('plugins/sticky-kit/sticky-kit.js')}}"></script>
    <script src="https://cdn.plyr.io/3.5.3/plyr.polyfilled.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/js-cookie@2/src/js.cookie.min.js"></script>
    <script src="{{asset('duplicate/Duplicate.js')}}"></script>


    <script>
        var storedDuration = 0;
        var storedLesson;
        storedDuration = Cookies.get("duration_" + "{{auth()->user()->id}}" + "_" + "{{$lesson->id}}" + "_" + "{{$lesson->course->id}}");
        storedLesson = Cookies.get("lesson" + "{{auth()->user()->id}}" + "_" + "{{$lesson->id}}" + "_" + "{{$lesson->course->id}}");
        var user_lesson;

        if (parseInt(storedLesson) != parseInt("{{$lesson->id}}")) {
            Cookies.set('lesson', parseInt('{{$lesson->id}}'));
        }


                @if($lesson->mediaVideo && $lesson->mediaVideo->type != 'embed')
        var current_progress = 0;


        @if($lesson->mediaVideo->getProgress(auth()->user()->id) != "")
            current_progress = "{{$lesson->mediaVideo->getProgress(auth()->user()->id)->progress}}";
        @endif

        @if($lesson->mediaPDF)
        $(function () {
            $("#myPDF").pdf({
                source: "{{asset('storage/uploads/'.$lesson->mediaPDF->name)}}",
                loadingHeight: 800,
                loadingWidth: 800,
                loadingHTML: ""
            });

        });
                @endif

        const player2 = new Plyr('#audioPlayer');

        const player = new Plyr('#player');
        duration = 10;
        var progress = 0;
        var video_id = $('#player').parents('.video-container').data('id');
        player.on('ready', event => {
            player.currentTime = parseInt(current_progress);
            duration = event.detail.plyr.duration;


            if (!storedDuration || (parseInt(storedDuration) === 0)) {
                Cookies.set("duration_" + "{{auth()->user()->id}}" + "_" + "{{$lesson->id}}" + "_" + "{{$lesson->course->id}}", duration);
            }

        });

        {{--if (!storedDuration || (parseInt(storedDuration) === 0)) {--}}
        {{--Cookies.set("duration_" + "{{auth()->user()->id}}" + "_" + "{{$lesson->id}}" + "_" + "{{$lesson->course->id}}", player.duration);--}}
        {{--}--}}


        setInterval(function () {
            player.on('timeupdate', event => {
                if ((parseInt(current_progress) > 0) && (parseInt(current_progress) < parseInt(event.detail.plyr.currentTime))) {
                    progress = current_progress;
                } else {
                    progress = parseInt(event.detail.plyr.currentTime);
                }
            });

            saveProgress(video_id, duration, parseInt(progress));
        }, 10000);


        function saveProgress(id, duration, progress) {
            
            $.ajax({
                url: "{{route('update.videos.progress')}}",
                method: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    'video': parseInt(id),
                    'duration': parseInt(duration),
                    'progress': parseInt(progress)
                },
                success: function (result) {
                    if (progress === duration) {
                       // location.reload();
                    }
                }
            });
        }


        $('#notice').on('hidden.bs.modal', function () {
           // location.reload();
        });

        @endif

        $("#sidebar").stick_in_parent();


        @if((int)config('lesson_timer') != 0)
        //Next Button enables/disable according to time

        var readTime, totalQuestions, testTime;
        user_lesson = Cookies.get("user_lesson_" + "{{auth()->user()->id}}" + "_" + "{{$lesson->id}}" + "_" + "{{$lesson->course->id}}");

        @if ($test_exists )
            totalQuestions = '{{count($lesson->questions)}}'
        readTime = parseInt(totalQuestions) * 30;
        @else
            readTime = parseInt("{{$lesson->readTime()}}") * 60;
        @endif

                @if(!$lesson->isCompleted())
            storedDuration = Cookies.get("duration_" + "{{auth()->user()->id}}" + "_" + "{{$lesson->id}}" + "_" + "{{$lesson->course->id}}");
        storedLesson = Cookies.get("lesson" + "{{auth()->user()->id}}" + "_" + "{{$lesson->id}}" + "_" + "{{$lesson->course->id}}");


        var totalLessonTime = readTime + (parseInt(storedDuration) ? parseInt(storedDuration) : 0);
        var storedCounter = (Cookies.get("storedCounter_" + "{{auth()->user()->id}}" + "_" + "{{$lesson->id}}" + "_" + "{{$lesson->course->id}}")) ? Cookies.get("storedCounter_" + "{{auth()->user()->id}}" + "_" + "{{$lesson->id}}" + "_" + "{{$lesson->course->id}}") : 0;
        var counter;
        if (user_lesson) {
            if (user_lesson === 'true') {
                counter = 1;
            }
        } else {
            if ((storedCounter != 0) && storedCounter < totalLessonTime) {
                counter = storedCounter;
            } else {
                counter = totalLessonTime;
            }
        }
        var interval = setInterval(function () {
            counter--;
            // Display 'counter' wherever you want to display it.
            if (counter >= 0) {
                // Display a next button box
                $('#nextButton').html("<a class='btn btn-block bg-danger font-weight-bold text-white' href='#'>@lang('labels.frontend.course.next') (in " + counter + " seconds)</a>")
                Cookies.set("duration_" + "{{auth()->user()->id}}" + "_" + "{{$lesson->id}}" + "_" + "{{$lesson->course->id}}", counter);

            }
            if (counter === 0) {
                Cookies.set("user_lesson_" + "{{auth()->user()->id}}" + "_" + "{{$lesson->id}}" + "_" + "{{$lesson->course->id}}", 'true');
                Cookies.remove('duration');

                @if ($test_exists && (is_null($test_result)))
                $('#nextButton').html("<a class='btn btn-block bg-danger font-weight-bold text-white' href='#'>@lang('labels.frontend.course.complete_test')</a>")
                @else
                @if($next_lesson)
                $('#nextButton').html("<a class='btn btn-block gradient-bg font-weight-bold text-white'" +
                    " href='{{ route('lessons-preview.lessonPreview', [$next_lesson->course_id, $next_lesson->model->slug]) }}'>@lang('labels.frontend.course.next')<i class='fa fa-angle-double-right'></i> </a>");
                @else
                $('#nextButton').html("<form method='post' action='{{route("admin.certificates.generate")}}'>" +
                    "<input type='hidden' name='_token' id='csrf-token' value='{{ Session::token() }}' />" +
                    "<input type='hidden' value='{{$lesson->course->id}}' name='course_id'> " +
                    "<button class='btn btn-success btn-block text-white mb-3 text-uppercase font-weight-bold' id='finish'>@lang('labels.frontend.course.finish_course')</button></form>");

                @endif

                @if(!$lesson->isCompleted())
                courseCompleted("{{$lesson->id}}", "{{get_class($lesson)}}");
                @endif
                @endif
                clearInterval(counter);
            }
        }, 1000);

        @endif
        @endif

        function courseCompleted(id, type) {
           
            $.ajax({
                url: "{{route('update.course.progress')}}",
                method: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    'model_id': parseInt(id),
                    'model_type': type,
                },
            });
        }
// 
        function PopupCenter(pageURL, title,w,h) {
			var left = (screen.width/2)-(w/2);
			var top = (screen.height/2)-(h/2);
			var targetWin = window.open (pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width='+w+', height='+h+', top='+top+', left='+left);
		}
		 function popup(url)
		 {
			params = 'width='+screen.width;
			params += ', height='+screen.height;
			params += ', top=0, left=0'
			params += ', fullscreen=yes';
			newwin=window.open(url,'windowname4', params);
			if (window.focus) {newwin.focus()}
			return false;
		 }
		 function PopUpWindows(url,id)
		 {
			window.open(url, id, 'fullscreen=yes, scrollbars=yes' );
			return false;
		 }
					// 
    </script>

<script>
	$(document).ready(function(){	
		$('#fsearch').attr('action', '../../search');
	});	
</script>
<script>
  // Fullscreen
$(document).on('click', '.btn-fullscreen', function(){
$(this).parents('.fullBox').toggleClass('box-fullscreen');
window.dispatchEvent(new Event('resize'));
});  

</script>
@endpush