@extends('frontend.layouts.app' . config('theme_layout'))

@section('title', $course->meta_title ? $course->meta_title : app_name())
@section('meta_description', $course->meta_description)
@section('meta_keywords', $course->meta_keywords)

@push('after-styles')
    <style>
        /* Rating Star Widgets Style */
        .rating-stars ul {
            list-style-type: none;
            padding: 0;

            -moz-user-select: none;
            -webkit-user-select: none;
        }

        .rating-stars ul>li.star {
            display: inline-block;

        }

        /* Idle State of the stars */
        .rating-stars ul>li.star>i.fa {
            font-size: 1.1em;
            /* Change the size of the stars */
            color: #ccc;
            /* Color on idle state */
        }

        /* Hover state of the stars */
        .rating-stars ul>li.star.hover>i.fa {
            color: #FFCC36;
        }

        /* Selected state of the stars */
        .rating-stars ul>li.star.selected>i.fa {
            color: #FF912C;
        }

        .leanth-course.go {
            right: 0;
        }

        .plyr {
            max-width: 80% !important;
        }

        p {
            line-height: 20px;
        }

        section>.container,
        section>.container-fluid {
            padding-top: 17px;
            padding-bottom: 5px;
        }

        .alert.alert-dismissable.alert-success.fade.show {
            padding: 5px 15px;
            margin-top: 25px;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('assets/css/plyr.css') }}" />
@endpush

@section('content')


    <!-- ================================
                                                START banner AREA
                                            ================================= -->
    <section class="breadcrumb-area breadcrumb-area2" style="height: 220px;">
        <div class="inner_home_icon">
            <a href="{{ url('/') }}">
                <i class="fa fa-home"></i>
            </a>
        </div>
       
        @if (auth()->check())
            <div class="inner_home_icon coursesBtn">
                <a href="{{ route('admin.mycourse.index') }}">My Courses</a>
            </div>
        @else
            <div class="inner_home_icon coursesBtn">
                <a href="{{ url('courses') }}"> Courses</a>
            </div>
        @endif
        
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-content">
                        <p class="breadcrumb__meta"><span class="seller-badge">E-LEARNING </span></p>
                        <h2 class="breadcrumb__title">{{ $course->title }}</h2>
                        <!--<h3>{!! $course->description !!}</h3>-->
                        <ul class="breadcrumb__list">
                            <li><b>@lang('labels.frontend.course.ratings')</b></li>
                            <li>
                                <div class="starMarking">
                                    @for ($i = 1; $i <= (int) $course->rating; $i++)
                                        <span class="fa fa-star"></span>
                                    @endfor
                                </div>
                                ({{ $course->reviews_count }} @lang('labels.frontend.course.ratings'))
                            </li>
                            <li>{{ $course->students_count }} @lang('labels.frontend.course.enrolled') </li>

                        </ul>
                    </div><!-- end breadcrumb-content -->
                </div><!-- end col-lg-12 -->
            </div><!-- end row -->
        </div><!-- end container -->
    </section><!-- end breadcrumb-area -->
    <!-- ================================
                                                END banner AREA
                                            ================================= -->

    <!--======================================
                                                    START COURSE DETAIL
                                            ======================================-->
    <section class="course-detail">
        <div class="container">
            <div class="row course-item-wrap">
                <div class="col-lg-8">
                    <div class="course-item-content">
                        <div class="iconMoveBox">
                            <ul id="myNavbar">
                                <li><a href="#CourseFeatures"> <i class="la la-user feature__icon"></i>
                                        <span>Course Description</span></a>
                                </li>
                                <li><a href="#CourseContent"> <i class="la la-graduation-cap feature__icon"></i>
                                        <span>Course Lessons</span></a>
                                </li>
                                <li><a href="#RelatedCourses"> <i class="fa fa-file-text-o" aria-hidden="true"></i>
                                        <span>Related courses</span></a>
                                </li>
                                <li><a href="#ReviewsContent"> <i class="fa fa-comments-o" aria-hidden="true"></i>
                                        <span>Reviews</span></a>
                                </li>
                            </ul>
                        </div>

                        @if (session()->has('success'))
                            <div class="alert alert-dismissable alert-success fade show">
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                                {{ session('success') }}
                            </div>
                        @endif
                        
                        <div class="description-wrap mt-4">
                            <h3 class="description__title course-detail__title">Description </h3>
                            <!-- <p> {{ isset($course->description) ? nl2br($course->description) : '' }}</p> -->
                            <p> {!! isset($course->description) ? $course->description : '' !!}</p>
                        </div><!-- end description-wrap -->
                        @if ($course->mediaVideo && $course->mediavideo->count() > 0)
                            <div class="course-single-text">
                                @if ($course->mediavideo != '')
                                    <div class="course-details-content mt-3">
                                        <div class="video-container mb-5" data-id="{{ $course->mediavideo->id }}">
                                            @if ($course->mediavideo->type == 'youtube')
                                                <div id="player" class="js-player" data-plyr-provider="youtube"
                                                    data-plyr-embed-id="{{ $course->mediavideo->file_name }}"></div>
                                            @elseif($course->mediavideo->type == 'vimeo')
                                                <div id="player" class="js-player" data-plyr-provider="vimeo"
                                                    data-plyr-embed-id="{{ $course->mediavideo->file_name }}"></div>
                                            @elseif($course->mediavideo->type == 'upload')
                                                <video poster="" id="player" class="js-player" playsinline controls>
                                                    <source src="{{ $course->mediavideo->url }}" type="video/mp4" />
                                                </video>
                                            @elseif($course->mediavideo->type == 'embed')
                                                {!! $course->mediavideo->url !!}
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if($course->course_mod_type != '3')
                        <div class="curriculum-wrap" id="CourseContent">
                            <div class="curriculum-header d-flex align-items-center">
                                <div class="curriculum-header-left">
                                    <h3 class="requirements__title course-detail__title">Course Lessons</h3>
                                </div>
                                <div class="curriculum-header-right ml-auto">
                                    <span class="curriculum-total__text"><strong>Total: </strong>
                                        @if ($course->course_timeline_count > 0)
                                            {{ $course->course_timeline_count }} Lessons
                                        @else
                                            0 Lesson
                                        @endif
                                </div>
                            </div><!-- end curriculum-header -->
                          
                            <div class="curriculum-content">
                                <div class="accordion course-accordion" id="accordionExample">
                                    @if ($course->course_timeline_count > 0)
                                   
                                        @foreach ($course->courseTimeline as $key => $lesson)
                                        
                                            @if ($lesson->model && $lesson->model->published == 1 && $lesson->practicetype == 1)
                                                <div class="card">
                                                    <div class="card-header" id="headingOne">
                                                        <h2 class="mb-0">
                                                            <button class="btn btn-link" type="button"
                                                                data-toggle="collapse"
                                                                data-target="#collapseOne{{ $loop->iteration }}"
                                                                aria-expanded="true" aria-controls="collapseOne"
                                                                style="cursor: auto;">

                                                                <i class="la la-angle-up"></i>
                                                                <i class="la la-angle-down"></i>
                                                                {{ sprintf('%02d', $loop->iteration) }}
                                                                {{ $lesson->model->short_name }}
                                                                <span class="course-duration">
                                                                    @if (auth()->check())
                                                                        @if ($purchased_course)
                                                                            <div class="pull-right df">
                                                                                <a href="{{ route('lessons-preview.lessonPreview', ['course_id' => base64_encode($lesson->course_id), 'slug' => $lesson->model->slug]) }}"
                                                                                    target="_blank">
                                                                                    <span class="content-summary"
                                                                                        style="color:#da2d29;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;View</span>
                                                                                </a>
                                                                            </div>
                                                                        @endif
                                                                    @endif
                                                                </span>
                                                                <?php $testscore = $lesson->model->test_score; ?>
                                                                <span>
                                                                    @if ($lesson->model_type == 'App\Models\Test')
                                                                    @endif
                                                                </span>

                                                                @if (auth()->check())

                                                              		@php

											//dump($lesson->model->id,$aicc_lesson_complated_status,$lesson->model->id,$completedLessons_modelId);
								         @endphp		
                                                                    @if (in_array($lesson->model->id,$completedLessons_modelId))
                                                                        <span class="btn-text">
   											
                                                                            @if ($lesson->model->lesson_type == 2 && isset($lessons_completed_status[$lesson->model->id]))
                                                                                {{-- If the lesson has a test and the test has a valid score --}} 
                                                                                     
                                                                                 @if (
                                                                                    $lessons_completed_status[$lesson->model->id]->scrom_test == 1 &&
                                                                                        !empty($lessons_completed_status[$lesson->model->id]->score))
                                                                                    @if ($lessons_completed_status[$lesson->model->id]->score >= $lesson->model->lesson_score)
                                                                                        Score :
                                                                                        {{ $lessons_completed_status[$lesson->model->id]->score }}%
                                                                                        <span
                                                                                            style="color:green !important">(Pass)</span>
                                                                                        /
                                                                                    @else
                                                                                        Score :
                                                                                        {{ $lessons_completed_status[$lesson->model->id]->score }}%
                                                                                        <span
                                                                                            style="color:red !important">(Fail)</span>
                                                                                        /
                                                                                    @endif
                                                                                @endif
                                                                                @if ($lessons_completed_status[$lesson->model->id]->c_status == 0)
                                                                                    Inprogress
                                                                                @else
                                                                                    @lang('labels.frontend.course.completed')
                                                                                @endif
                                                                            @elseif($lesson->model->lesson_type == 3)
                                                                                       @php
										   $scoreArr=explode(",",$aicc_lesson_complated_status[$lesson->model->id]->score);
												
													 
                                                    $aiccScore=(int) App\Helpers\General\HtmlHelper::getFirstWord($aicc_lesson_complated_status[$lesson->model->id]->score);
                                                 
											@endphp
                                                                                @if(isset($aicc_lesson_complated_status[$lesson->model->id]))
                                                                                    @if ($aicc_lesson_complated_status[$lesson->model->id]->scrom_test == 1 && !empty($aicc_lesson_complated_status[$lesson->model->id]->score))
                                                                                       {{--  @if ($aicc_lesson_complated_status[$lesson->model->id]->score >= $lesson->model->lesson_score) --}}
                                                                                        @if ($aiccScore >= $lesson->model->lesson_score)
                                                                                            Score :
                                                                                            {{ $scoreArr[0] }}%
                                                                                            <span
                                                                                                style="color:green !important">(Pass)</span>
                                                                                            /
                                                                                        @else
                                                                                        @if ($aicc_lesson_complated_status[$lesson->model->id]->c_status != 1 )
                                                                                        @if ($aicc_lesson_complated_status[$lesson->model->id]->c_status == 0 )

                                                                                        @else
                                                                                        Score :
                                                                                                {{ $scoreArr[0] }}%
                                                                                                <span
                                                                                                    style="color:red !important">(Fail) </span>
                                                                                                /
                                                                                        @endif
                                                                                               
                                                                                            @endif
                                                                                        @endif
											 @endif
                                                                                        @if ($aicc_lesson_complated_status[$lesson->model->id]->c_status == 0 )
                                                                                            Inprogress
                                                                                        @else
                                                                                            @lang('labels.frontend.course.completed')
                                                                                        @endif
                                                                                   
                                                                                @endif
                                                                            @elseif($lesson->model_type == 'App\Models\Test')
                                                                                @if (isset($tests_completed_status[$lesson->model->id]))
                                                                                    @php
                                                                                        $passingmarks = isset($tests_completed_status[$lesson->model->id]->test_score) ? $tests_completed_status[$lesson->model->id]->test_score : 0;
                                                                                    @endphp
                                                                                    Score :
                                                                                    {{ round(($tests_completed_status[$lesson->model->id]->test_result / 100) * 100) }}
                                                                                    %
                                                                                    @if ($tests_completed_status[$lesson->model->id]->test_result > $passingmarks)
                                                                                        <span
                                                                                            style="color:green !important">
                                                                                            (Pass)
                                                                                        </span> /
                                                                                    @else
                                                                                        <span style="color:red !important">
                                                                                            (Fail) </span> /
                                                                                    @endif
                                                                                    @if (isset($tests_completed_status[$lesson->model->id]->c_status) &&
                                                                                            $tests_completed_status[$lesson->model->id]->c_status == 0)
                                                                                        Inprogress
                                                                                    @else
                                                                                        @lang('labels.frontend.course.completed')
                                                                                    @endif
                                                                                @endif
                                                                            @else
                                                                                @lang('labels.frontend.course.completed')
                                                                            @endif
                                                                        </span>
                                                                    @endif
                                                                
                                                                    @endif
                                                            </button>
                                                        </h2>
                                                    </div><!-- end card-header -->
                                                </div><!-- end card -->
                                            @endif
                                        @endforeach
                                    @endif
                                </div><!-- end accordion $lesson->model->practice_type-->
                                <div class="accordion course-accordion">
                                    @if ($course->course_timeline_count > 0)
                                        @foreach ($course->courseTimeline as $key => $lesson)
                                            @if ($lesson->practicetype == 0 && $lesson->published == 1)
                                                <h3 class="view-more-courses__title course-detail__title">Practice Lesson
                                                </h3>
                                            @endif
                                        @endforeach
                                        @if ($course->course_timeline_count > 0)
                                            @php $count = 0; @endphp
                                            @foreach ($course->courseTimeline as $key => $lesson)
                                                @if ($lesson->model && $lesson->model->published == 1 && $lesson->practicetype == 0)
                                                    @php $count++ @endphp

                                                    <div class="card">
                                                        <div class="card-header" id="headingOne">
                                                            <h2 class="mb-0">
                                                                <button class="btn btn-link" type="button"
                                                                    data-toggle="collapse"
                                                                    data-target="#collapseOne{{ $count }}" aria-
                                                                    expanded="true" aria-controls="collapseOne"
                                                                    style="cursor: auto;">

                                                                    <i class="la la-angle-up"></i>
                                                                    <i class="la la-angle-down"></i>
                                                                    {{ sprintf('%02d', $count) }}
                                                                    {{ $lesson->model->short_name }}



                                                                    <span class="course-duration">
                                                                        @if (auth()->check())
                                                                            @if ($purchased_course)
                                                                                <div class="pull-right df">
                                                                                    <a href="{{ route('lessons.show', ['course_id' => base64_encode($lesson->course_id), 'slug' => $lesson->model->slug]) }}"
                                                                                        target="_blank"> <span
                                                                                            class="content-summary"
                                                                                            style="color:#da2d29;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;View</span></a>
                                                                                    <!-- @lang('labels.frontend.course.go') -->
                                                                                </div>
                                                                            @endif
                                                                        @endif
                                                                    </span>

                                                                    <?php $testscore = $lesson->model->test_score; ?>
                                                                    <span>
                                                                        @if ($lesson->model_type == 'App\Models\Test')
                                                                        @endif
                                                                    </span>
                                                                    @if (auth()->check())
                                                                        @if (in_array($lesson->model->id, $completed_lessons))
                                                                            <span class="btn-text">
                                                                                @if ($lesson->model->lesson_type == '2' && isset($lessons_completed_status[$lesson->model->id]))
                                                                                    {{-- If the lesson has a test and the test has a valid score --}}
                                                                                    @if (
                                                                                        $lessons_completed_status[$lesson->model->id]->scrom_test == 1 &&
                                                                                            !empty($lessons_completed_status[$lesson->model->id]->score))
                                                                                        @if ($lessons_completed_status[$lesson->model->id]->score >= $lesson->model->lesson_score)
                                                                                            Score :
                                                                                            {{ $lessons_completed_status[$lesson->model->id]->score }}%
                                                                                            <span
                                                                                                style="color:green !important">(Pass)</span>
                                                                                            /
                                                                                        @else
                                                                                            Score :
                                                                                            {{ $lessons_completed_status[$lesson->model->id]->score }}%
                                                                                            <span
                                                                                                style="color:red !important">(Fail)</span>
                                                                                            /
                                                                                        @endif
                                                                                    @endif
                                                                                    @if ($lessons_completed_status[$lesson->model->id]->c_status == 0)
                                                                                        Inprogress
                                                                                    @else
                                                                                        @lang('labels.frontend.course.completed')
                                                                                    @endif
                                                                                @elseif($lesson->model_type == 'App\Models\Test')
                                                                                    @if (isset($tests_completed_status[$lesson->model->id]))
                                                                                        @php
                                                                                            $passingmarks = isset($tests_completed_status[$lesson->model->id]->test_score) ? $tests_completed_status[$lesson->model->id]->test_score : 0;
                                                                                        @endphp
                                                                                        Score :
                                                                                        {{ round(($tests_completed_status[$lesson->model->id]->test_result / 100) * 100) }}
                                                                                        %
                                                                                        @if ($tests_completed_status[$lesson->model->id]->test_result > $passingmarks)
                                                                                            <span
                                                                                                style="color:green !important">
                                                                                                (Pass)
                                                                                            </span> /
                                                                                        @else
                                                                                            <span
                                                                                                style="color:red !important">
                                                                                                (Fail) </span> /
                                                                                        @endif
                                                                                        @if (isset($tests_completed_status[$lesson->model->id]->c_status) &&
                                                                                                $tests_completed_status[$lesson->model->id]->c_status == 0)
                                                                                            Inprogress
                                                                                        @else
                                                                                            @lang('labels.frontend.course.completed')
                                                                                        @endif
                                                                                    @endif
                                                                                @else
                                                                                    @lang('labels.frontend.course.completed')
                                                                                @endif
                                                                            </span>
                                                                        @endif
                                                                    @endif
                                                                </button>
                                                            </h2>
                                                        </div><!-- end card-header -->
                                                    </div><!-- end card -->
                                                @endif
                                            @endforeach
                                        @endif
                                    @endif
                                </div><!-- end accordion -->
                            </div><!-- end curriculum-content -->
                        </div><!-- end curriculum-wrap -->
                         @endif
                        <div class="view-more-courses" id="RelatedCourses">
                            <h3 class="view-more-courses__title course-detail__title">Related Courses</h3>
                            <div class="course-block" id="relatedCoursesSd">
                                @foreach ($relatedCourse as $subcoursedata)
                                    <div class="col-12">
                                        <div class="course-item">

                                            <div class="course-img">
                                                <a href="{{ route('courses.show', [$subcoursedata->slug]) }}"
                                                    class="course__img">
                                                    @if ($subcoursedata->course_image != '')
                                                        <img src="{{ asset('storage/uploads/' . $subcoursedata->course_image) }}"
                                                            alt="">
                                                    @else
                                                        <img src="{{ asset('email/Sample-Course.png') }}" alt="">
                                                    @endif

                                                </a>
                                                <div class="course-tooltip">
                                                    <span class="tooltip-label">E-learning</span>
                                                </div>
                                            </div><!-- end course-img -->

                                            <div class="course-content">
                                                <p class="course__label">
                                                    <span class="course__label-text">{{ $subcoursedata->name }}</span>
                                                    <!--  <a href="#" class="course__collection-icon" data-toggle="tooltip" data-placement="top" title="Add to Wishlist"><span class="la la-heart-o"></span></a> -->
                                                </p>
                                                <h3 class="course__title">
                                                    <a href="{{ route('courses.show', [$subcoursedata->slug]) }}"
                                                        class="customtooltip" title="{{ $subcoursedata->title }}">
                                                        {{ $subcoursedata->trimmed_name }}
                                                    </a>
                                                </h3>
                                                <div class="course-description">
                                                    <span class="cat-link"><a
                                                            href="{{ route('courses.show', [$course->slug]) }}">
                                                            <a href="{{ route('courses.show', [$subcoursedata->slug]) }}">
                                                                @if (!empty($subcoursedata->description) && strlen($subcoursedata->description) >= 25)
                                                                    {{ substr(strip_tags($subcoursedata->description), 0, 65) }}...
                                                                @elseif(!empty($subcoursedata->description))
                                                                    {{ strip_tags($subcoursedata->description) }}
                                                                @endif
                                                            </a>
                                                        </a></span>
                                                </div>
                                                <div
                                                    class="course-footer d-flex justify-content-between align-items-center">
                                                    <div class="course-meta">
                                                        <div class="starbase">
                                                            @for ($i = 1; $i <= 5; $i++)
                                                                <span class="star"> <i class="fa fa-star-o"></i> </span>
                                                            @endfor
                                                        </div>
                                                        <div class="overlaystar">
                                                            @for ($i = 1; $i <= $course->rating; $i++)
                                                                <span class="star"> <i class="fa fa-star"></i> </span>
                                                            @endfor
                                                        </div>
                                                    </div>
                                                    <div class="course-meta">
                                                        <span class="player"><i class="fa fa-play-circle"></i>
                                                            {{ $course->course_timeline_count }}Lessons</span>
                                                    </div>
                                                </div>
                                                <div
                                                    class="course-footer d-flex justify-content-between align-items-center">
                                                    <div class="course-meta">
                                                        <span class="course__price"><span class="StudentsNo">
                                                                {{ $course->students_count }}
                                                            </span> <span
                                                                class="course__before-price">Enrolled</span></span>
                                                    </div>
                                                    <div class="course-meta">
                                                        <a href="{{ route('courses.show', [$subcoursedata->slug]) }}"
                                                            class="ReadMore">Read More</a>
                                                    </div><!-- end course-price-wrap -->
                                                </div><!-- end course-content -->
                                            </div>
                                        </div><!-- end course-item -->
                                    </div>
                                @endforeach
                            </div><!-- end view-more-carousel -->
                        </div><!-- end view-more-courses -->
                        <!-- end instructor-wrap -->
                        <div class="review-wrap" id="ReviewsContent">
                            <h3 class="review-wrap__title course-detail__title">@lang('labels.frontend.course.course_reviews')</h3>
                            <div class="review-content d-flex">
                                <div class="review-rating-summary" style="width:560px;">
                                    <div class="review-rating-summary-inner d-flex align-items-end">
                                        <div class="stats-average__count">
                                            <span class="stats-average__count-count">{{ $course->reviews_count }} </span>
                                        </div><!-- end stats-average__count -->
                                        <div class="stats-average__rating d-flex">
                                            <ul class="d-flex ratingsColor">
                                                @for ($r = 1; $r <= $course->rating; $r++)
                                                    <li><i class="fa fa-star"></i></li>
                                                @endfor
                                            </ul>
                                            <p class="stats-average__rating-rating">{{ $course->reviews_count }}
                                                @lang('labels.frontend.course.ratings')</p>
                                        </div><!-- end stats-average__rating -->
                                    </div><!-- end review-rating-summary-inner -->
                                    <div class="course-rating-text">
                                        <p class="course-rating-text__text">@lang('labels.frontend.course.average_rating')</p>
                                    </div><!-- end course-rating-text -->
                                </div><!-- end review-rating-summary -->
                                <div class="review-rating-widget">
                                    <div class="review-rating-rate">
                                        <ul>
                                            @for ($r = 5; $r >= 1; $r--)
                                                @if (isset($reviews[$r]))
                                                    <li class="review-rating-rate__items">
                                                        <div class="review-rating-inner__item">
                                                            <div class="review-rating-rate__item-text">{{ $r }}
                                                                {{ $r > 1 ? 'STARS' : 'STAR' }} </div>
                                                            <div class="review-rating-rate__item-fill">
                                                                <span
                                                                    class="review-rating-rate__item-fill__fill rating-fill-width1"
                                                                    style="width:{{ ($reviews[$r]->count() / $course->reviews_count) * 100 }}% !important"></span>
                                                            </div>
                                                            <div class="review-rating-rate__item-percent-text">
                                                                {{ $reviews[$r]->count() }}</div>
                                                        </div>
                                                    </li>
                                                @else
                                                    <li class="review-rating-rate__items">
                                                        <div class="review-rating-inner__item">
                                                            <div class="review-rating-rate__item-text">{{ $r }}
                                                                {{ $r > 1 ? 'STARS' : 'STAR' }} </div>
                                                            <div class="review-rating-rate__item-fill">
                                                                <span
                                                                    class="review-rating-rate__item-fill__fill rating-fill-width1"
                                                                    style="width:0% !important"></span>
                                                            </div>
                                                            <div class="review-rating-rate__item-percent-text">0</div>
                                                        </div>
                                                    </li>
                                                @endif
                                            @endfor
                                        </ul>
                                    </div><!-- end review-rating-rate -->
                                </div><!-- end review-rating-widget -->
                            </div><!-- end review-content -->
                            <div class="comments-wrapper">
                                <h3 class="comments-title">Reviews</h3>
                                <ul class="comments-list" style="height: 450px;overflow: scroll;">
                                    @forelse ($course->reviews as $item)
                                        <li>
                                            <div class="comment">
                                                <img class="avatar__img" alt=""
                                                    src="{{ $item->user->getPicture() }}">
                                                <div class="comment-body">
                                                    <div class="meta-data">
                                                        <h3 class="comment__author">@lang('labels.frontend.course.by') :
                                                            {{ $item->user->full_name }}</h3>
                                                        <p class="comment__date">{{ $item->created_at->diffforhumans() }}
                                                        </p>
                                                        <ul class="review-stars review-stars1">
                                                            @for ($i = 1; $i <= (int) $item->rating; $i++)
                                                                <li><i class="fa fa-star"></i></li>
                                                            @endfor
                                                        </ul>
                                                    </div>
                                                    <p class="comment-content">
                                                        {{ $item->content }}
                                                    </p>
                                                    <div class="comment-reply">
                                                        @if (auth()->check() && $item->user_id == auth()->user()->id)
                                                            <p class="helpful__action">
                                                                <a href="{{ route('courses.review.edit', ['id' => $item->id]) }}"
                                                                    class="mr-2">@lang('labels.general.edit')</a>
                                                                <a href="{{ route('courses.review.delete', ['id' => $item->id]) }}"
                                                                    class="text-danger">@lang('labels.general.delete')</a>
                                                            </p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    @empty
                                        <h4> @lang('labels.frontend.course.no_reviews_yet')</h4>
                                    @endforelse
                                </ul>
                                @if ($purchased_course)
                                    @if (isset($review) || $is_reviewed == false)
                                        <div class="reply-comment-box">
                                            <div class="review-option">
                                                <div class="section-title-2  headline text-left float-left">
                                                    <h2>@lang('labels.frontend.course.add_reviews')</h2>
                                                </div>
                                                <div class="review-stars-item float-right mt15">
                                                    <span>@lang('labels.frontend.course.your_rating'): </span>
                                                    <div class='rating-stars text-center'>
                                                        <ul id='stars'>
                                                            <li class='star' title='Poor' data-value='1'>
                                                                <i class='fa fa-star fa-fw'></i>
                                                            </li>
                                                            <li class='star' title='Fair' data-value='2'>
                                                                <i class='fa fa-star fa-fw'></i>
                                                            </li>
                                                            <li class='star' title='Good' data-value='3'>
                                                                <i class='fa fa-star fa-fw'></i>
                                                            </li>
                                                            <li class='star' title='Excellent' data-value='4'>
                                                                <i class='fa fa-star fa-fw'></i>
                                                            </li>
                                                            <li class='star' title='WOW!!!' data-value='5'>
                                                                <i class='fa fa-star fa-fw'></i>
                                                            </li>
                                                        </ul>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="teacher-faq-form">
                                                @php
                                                    if (isset($review)) {
                                                        $route = route('courses.review.update', ['id' => $review->id]);
                                                    } else {
                                                        $route = route('courses.review', ['id' => $course->id]);
                                                    }
                                                @endphp
                                                <form method="POST" action="{{ $route }}"
                                                    data-lead="Residential" id="reviewsubmit">
                                                    @csrf
                                                    <input type="hidden" name="rating" id="rating" value=""
                                                        required>
                                                    <label for="review">@lang('labels.frontend.course.message')</label>
                                                    <textarea name="review" class="mb-2" id="review" rows="2" cols="20">
@if (isset($review))
{{ $review->content }}
@endif
</textarea>
                                                    <span
                                                        class="help-block text-danger">{{ $errors->first('review', ':message') }}</span>

                                                    <button type="submit" value="Submit" class="theme-btn"
                                                        id="reviewbutton">@lang('labels.frontend.course.add_review_now')
                                                    </button>

                                                </form>
                                            </div>
                                        </div>
                                    @endif
                                @endif
                            </div><!-- end comments-wrapper -->
                        </div><!-- end review-wrap -->
                    </div><!-- end course-item-content -->
                </div><!-- end col-lg-8 -->
                <div class="col-lg-4">
                    <div class="sidebar-component">
                        <div class="sidebar">
                            <div class="sidebar-widget sidebar-preview">
                                <!--<div class="sidebar-preview-titles">
                                                                           <h3 class="widget__title">Preview this course</h3>
                                                                           <span class="section__divider"></span>
                                                                       </div>-->
                                <div class="preview-video-and-details">
                                    <div class="preview-course-video">
                                        @if ($course->course_image != '')
                                            <img src="{{ asset('storage/uploads/' . $course->course_image) }}"
                                                alt="{{ $course->title }}">
                                        @else
                                            <img src="{{ asset('email/Sample-Course.png') }}"
                                                alt="{{ $course->title }}">
                                        @endif
                                    </div>
                                    <?php
                                    $officeLocation = 1;
                                    if (isset($logged_in_user->id)) {
                                        $user = DB::table('user_details')
                                            ->where('user_id', $logged_in_user->id)
                                            ->select('office_id')
                                            ->get();
                                        if (count($user) > 0) {
                                            $location = DB::table('locations')
                                                ->where('id', $user[0]->office_id)
                                                ->select('parent_office_id')
                                                ->first();
                                            $officeLocation = $location->parent_office_id;
                                        }
                                    }
                                    ?>
                                    @if ($course->course_mod_type == '3')
                                         <div class="preview-course-content" style="margin-top: 11px;">
                                            <a href="{{$course->igot_course_url }}" class="theme-btn w-100 text-center" target="_blank">Get Course </a>
                                         </div>
                                    @else
                                    <div class="preview-course-content">
                                        @if (isset($logged_in_user->id))
                                            @if ($logged_in_user->is_admin == 1 && $officeLocation == 0)
                                                @if ($purchased_course != '1')
                                                    <br>
                                                    @foreach ($course->courseTimeline as $key => $lesson)
                                                        @php $count++ @endphp
                                                        @if ($count == 1)
                                                            <a href="{{ route('lessons-preview.lessonPreview', ['course_id' => base64_encode($lesson->model->course_id), 'slug' => $lesson->model->slug]) }}"
                                                                class="theme-btn w-100 text-center">Course Preview</a>
                                                        @endif
                                                    @endforeach
                                                @endif
                                            @endif
                                        @endif
                                        <div class="course-side-bar-widget">
                                            @if (!$purchased_course)
                                                <h3>
                                                    @if ($course->free == 1)
                                                        <!-- <span> {{ trans('labels.backend.courses.fields.free') }}</span> -->
                                                    @else
                                                        @lang('labels.frontend.course.price')<span>
                                                            {{ $appCurrency['symbol'] . ' ' . $course->price }}</span>
                                                    @endif
                                                </h3>
                                                @if (auth()->check() &&
                                                        auth()->user()->hasRole('student') &&
                                                        Cart::session(auth()->user()->id)->get($course->id))
                                                    <button class="theme-btn w-100 text-center"
                                                        type="submit">@lang('labels.frontend.course.added_to_cart')
                                                    </button>
                                                @elseif(!auth()->check())
                                                    @if ($course->free == 1 && $course->course_enrollment_type_id == 1)
                                                        <a id="doubleLoginModal" class="theme-btn w-100 text-center"
                                                            data-target="#myModal" href="#">@lang('labels.frontend.course.get_now') <i
                                                                class="fa fa-caret-right"></i></a>
                                                    @else
                                                    @endif
                                                @elseif(auth()->check() &&
                                                        auth()->user()->hasRole('student'))
                                                    @if ($course->free == 1 && $course->course_enrollment_type_id == 1)
                                                        <form action="{{ route('cart.getnow') }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="course_id"
                                                                value="{{ $course->id }}" />
                                                            <input type="hidden" name="amount"
                                                                value="{{ $course->free == 1 ? 0 : $course->price }}" />
                                                            <button class="theme-btn w-100 text-center"
                                                                href="#">@lang('labels.frontend.course.get_now') <i
                                                                    class="fa fa-caret-right"></i></button>
                                                        </form>

                                                        {{-- @if ($logged_in_user->is_admin == 1 && $officeLocation == 0)
                                                            @if ($course->course_timeline_count > 0)
                                                                @foreach ($course->courseTimeline as $key => $lesson)
                                                                    @if ($lesson->model && $lesson->model->published == 1)
                                                                        @if ($loop->iteration == 1)
                                                                            <a href="{{ route('lessons-preview.lessonPreview', ['course_id' => base64_encode($lesson->model->course_id), 'slug' => $lesson->model->slug]) }}"
                                                                                class="theme-btn w-100 text-center">Course
                                                                                Preview</a>
                                                                        @endif
                                                                    @endif
                                                                @endforeach
                                                            @endif
                                                        @endif --}}
                                                    @endif
                                                @else
                                                    @if ($logged_in_user->is_admin == 1 && $officeLocation == 0)
                                                        @if ($course->course_timeline_count > 0)
                                                            @foreach ($course->courseTimeline as $key => $lesson)
                                                                @if ($lesson->model && $lesson->model->published == 1)
                                                                    @if ($loop->iteration == 1)
                                                                        <a href="{{ route('lessons-preview.lessonPreview', ['course_id' => base64_encode($lesson->model->course_id), 'slug' => $lesson->model->slug]) }}"
                                                                            class="theme-btn w-100 text-center">Course
                                                                            Preview</a>
                                                                    @endif
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    @endif
                                                    <h6 class="alert alert-danger">@lang('labels.frontend.course.buy_note') </h6>
                                                @endif
                                            @else
                                                @if ($course->course_type_id == 1)
                                                    <h3></h3>
                                                    <a href="http://companydemo.in/apps/moodle/autologin.php?userid={{ auth()->user()->id }}&course={{ $course->id }}"
                                                        class="theme-btn w-100 text-center" target="_blank">
                                                        Moodle Course
                                                        <i class="fa fa-arow-right"></i></a>
                                                @else
                                                    <h3></h3>
                                                    <p class="theme-btn w-100 text-center">@lang('labels.frontend.course.course_detail')<i
                                                            class="fa fa-arow-right"></i></p>
                                                    @if ($logged_in_user->is_admin == 1 && $officeLocation == 0)
                                                        @if ($course->course_timeline_count > 0)
                                                            @foreach ($course->courseTimeline as $key => $lesson)
                                                                @if ($lesson->model && $lesson->model->published == 1)
                                                                    @if ($loop->iteration == 1)
                                                                        <a href="{{ route('lessons-preview.lessonPreview', ['course_id' => base64_encode($lesson->model->course_id), 'slug' => $lesson->model->slug]) }}"
                                                                            class="theme-btn w-100 text-center">Course
                                                                            Preview</a>
                                                                    @endif
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    @endif
                                                @endif
                                            @endif
                                        </div>
                                        <!-- end preview-course-incentives -->
                                    </div><!-- end preview-course-content -->
                                     @endif
                                </div><!-- end preview-video-and-details -->
                            </div><!-- end sidebar-widget -->
                            <div class="sidebar-widget sidebar-feature" id="CourseFeatures">
                                <h3 class="widget__title">Course Features</h3>
                                <span class="section__divider"></span>
                                <ul class="widget__list">
                                    {{-- <li>
                                    <span class="fa fa-clock-o course-feature__icon"></span>Duration
                                    <span class="course-feature__meta">2.5 hours</span>
                                </li> --}}
                                    <li>
                                        <span class="fa fa-list-alt course-feature__icon"></span>@lang('labels.frontend.course.category')
                                        <span class="course-feature__meta">
                                            {{-- <a href="{{route('courses.category',['category'=>$course->category->slug])}}" target="_blank">{{$course->category->name}}</a> --}}
                                            <span class="course-feature__meta">{{ $course->category->name }}</span>
                                        </span>
                                    </li>
                                    <li>
                                        <span class="fa fa-play-circle-o course-feature__icon"></span>Lessons
                                        <span class="course-feature__meta">
                                            {{ $course->course_timeline_count }} Lessons</span>
                                    </li>
                                    {{-- <li>
                                    <span class="la la-puzzle-piece course-feature__icon"></span>Quizzes
                                    <span class="course-feature__meta">26</span>
                                </li> --}}
                                    {{-- <li>
                                    <span class="fa fa-eye course-feature__icon"></span>Preview Lessons
                                    <span class="course-feature__meta">4</span>
                                </li> --}}
                                    <li>
                                        <span class="fa fa-language course-feature__icon"></span>Language
                                        <span class="course-feature__meta">English</span>
                                    </li>
                                    <li>
                                        <span class="la la-level-up course-feature__icon"></span>Skill level
                                        <span class="course-feature__meta">{{ $course->difficultyCourse->name }}</span>
                                    </li>
                                    <li>
                                        <span class="la la-users course-feature__icon"></span>Trainees
                                        <span class="course-feature__meta">{{ $course->students_count }}</span>
                                    </li>
                                    <li>
                                        <span class="la la-certificate course-feature__icon"></span>Certificate
                                        <span class="course-feature__meta">Yes</span>
                                    </li>
                                    <li>
                                        <span class="la la-television course-feature__icon"></span>Access to any Device
                                        <span class="course-feature__meta">Yes</span>
                                    </li>
                                </ul>
                            </div><!-- end sidebar-widget -->
                        </div><!-- end sidebar -->
                    </div><!-- end sidebar-component -->
                </div><!-- end col-lg-4 -->
            </div><!-- end row -->
        </div><!-- end container -->
    </section><!-- end course-detail -->
    <!--======================================
                                                    END COURSE DETAIL
                                            ======================================-->

    <!-- End of course details section
                                                    ============================================= -->
    {{-- @foreach ($course->courseTimeline as $key => $lesson)
        <div class="modal fade" id="myModal12" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body">
                        <p><?= $lesson->model->full_text ?></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </div>

            </div>
        </div>
    @endforeach --}}
    @include('frontend.layouts.partials.footer')
@endsection

@push('after-scripts')

    <script>
        $(document).ready(function() {
            const player = new Plyr('#player');

            $(document).on('change', 'input[name="stars"]', function() {
                $('#rating').val($(this).val());
            })
            @if (isset($review))
                var rating = "{{ $review->rating }}";
                $('input[value="' + rating + '"]').prop("checked", true);
                $('#rating').val(rating);
            @endif
        });
    </script>


    <script src="{{ asset('plugins/sticky-kit/sticky-kit.js') }}"></script>
    <script src="{{ asset('assets/js/plyr.polyfilled.js') }}"></script>
    <script src="{{ asset('plugins/touchpdf-master/pdf.compatibility.js') }}"></script>
    <script src="{{ asset('plugins/touchpdf-master/pdf.js') }}"></script>
    <script src="{{ asset('plugins/touchpdf-master/jquery.touchSwipe.js') }}"></script>
    <script src="{{ asset('plugins/touchpdf-master/jquery.touchPDF.js') }}"></script>
    <script src="{{ asset('plugins/touchpdf-master/jquery.panzoom.js') }}"></script>
    <script src="{{ asset('plugins/touchpdf-master/jquery.mousewheel.js') }}"></script>
    <script src="{{ asset('assets/js/js.cookie.min.js') }}"></script>
    @if (auth()->check())
        <script>
            $(document).ready(function() {
                @if ($course->course_timeline_count > 0)
                    @php $count = 0; @endphp
                    @foreach ($course->courseTimeline as $key => $lesson)
                        var storedDuration = 0;
                        var storedLesson;
                        storedDuration = Cookies.get("duration_" + "{{ auth()->user()->id }}" + "_" +
                            "{{ $lesson->id }}" + "_" + "{{ $lesson->course_id }}");
                        storedLesson = Cookies.get("lesson" + "{{ auth()->user()->id }}" + "_" +
                            "{{ $lesson->id }}" + "_" + "{{ $lesson->course_id }}");
                        var user_lesson;

                        if (parseInt(storedLesson) != parseInt("{{ $lesson->id }}")) {
                            Cookies.set('lesson', parseInt('{{ $lesson->id }}'));
                        }


                        @if ($lesson->mediaVideo && $lesson->mediaVideo->type != 'embed')
                            var current_progress = 0;


                            @if ($lesson->mediaVideo->getProgress(auth()->user()->id) != '')
                                current_progress =
                                    "{{ $lesson->mediaVideo->getProgress(auth()->user()->id)->progress }}";
                            @endif

                            @if ($lesson->mediaPDF)
                                $(function() {
                                    $("#myPDF").pdf({
                                        source: "{{ asset('storage/uploads/' . $lesson->mediaPDF->name) }}",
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
                                    Cookies.set("duration_" + "{{ auth()->user()->id }}" + "_" +
                                        "{{ $lesson->id }}" + "_" + "{{ $lesson->course_id }}",
                                        duration);
                                }

                            });

                            {{-- if (!storedDuration || (parseInt(storedDuration) === 0)) { --}}
                            {{-- Cookies.set("duration_" + "{{auth()->user()->id}}" + "_" + "{{$lesson->id}}" + "_" + "{{$lesson->course_id}}", player.duration); --}}
                            {{-- } --}}


                            setInterval(function() {
                                player.on('timeupdate', event => {
                                    if ((parseInt(current_progress) > 0) && (parseInt(
                                            current_progress) < parseInt(event.detail.plyr
                                            .currentTime))) {
                                        progress = current_progress;
                                    } else {
                                        progress = parseInt(event.detail.plyr.currentTime);
                                    }
                                });

                                saveProgress(video_id, duration, parseInt(progress));
                            }, 10000);


                            function saveProgress(id, duration, progress) {

                                $.ajax({
                                    url: "{{ route('update.videos.progress') }}",
                                    method: "POST",
                                    data: {
                                        "_token": "{{ csrf_token() }}",
                                        'video': parseInt(id),
                                        'duration': parseInt(duration),
                                        'progress': parseInt(progress)
                                    },
                                    success: function(result) {
                                        if (progress === duration) {
                                            location.reload();
                                        }
                                    }
                                });
                            }


                            $('#notice').on('hidden.bs.modal', function() {
                                location.reload();
                            });
                        @endif

                        $("#sidebar").stick_in_parent();


                        @if ((int) config('lesson_timer') != 0)
                            //Next Button enables/disable according to time

                            var readTime, totalQuestions, testTime;
                            user_lesson = Cookies.get("user_lesson_" + "{{ auth()->user()->id }}" + "_" +
                                "{{ $lesson->id }}" + "_" + "{{ $lesson->course_id }}");

                            @if ($test_exists)
                                totalQuestions = '{{ count($lesson->questions) }}'
                                readTime = parseInt(totalQuestions) * 30;
                            @else
                                readTime = parseInt("{{ $lesson->readTime() }}") * 60;
                            @endif

                            @if (!$lesson->isCompleted())
                                storedDuration = Cookies.get("duration_" + "{{ auth()->user()->id }}" + "_" +
                                    "{{ $lesson->id }}" + "_" + "{{ $lesson->course_id }}");
                                storedLesson = Cookies.get("lesson" + "{{ auth()->user()->id }}" + "_" +
                                    "{{ $lesson->id }}" + "_" + "{{ $lesson->course_id }}");


                                var totalLessonTime = readTime + (parseInt(storedDuration) ? parseInt(storedDuration) :
                                    0);
                                var storedCounter = (Cookies.get("storedCounter_" + "{{ auth()->user()->id }}" + "_" +
                                    "{{ $lesson->id }}" + "_" + "{{ $lesson->course_id }}")) ? Cookies.get(
                                    "storedCounter_" + "{{ auth()->user()->id }}" + "_" +
                                    "{{ $lesson->id }}" + "_" + "{{ $lesson->course_id }}") : 0;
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
                                var interval = setInterval(function() {
                                    counter--;
                                    // Display 'counter' wherever you want to display it.
                                    if (counter >= 0) {
                                        // Display a next button box
                                        $('#nextButton').html(
                                            "<a class='btn btn-block bg-danger font-weight-bold text-white' href='#'>@lang('labels.frontend.course.next') (in " +
                                            counter + " seconds)</a>")
                                        Cookies.set("duration_" + "{{ auth()->user()->id }}" + "_" +
                                            "{{ $lesson->id }}" + "_" + "{{ $lesson->course_id }}",
                                            counter);

                                    }
                                    if (counter === 0) {
                                        Cookies.set("user_lesson_" + "{{ auth()->user()->id }}" + "_" +
                                            "{{ $lesson->id }}" + "_" + "{{ $lesson->course_id }}",
                                            'true');
                                        Cookies.remove('duration');

                                        @if ($test_exists && is_null($test_result))
                                            $('#nextButton').html(
                                                "<a class='btn btn-block bg-danger font-weight-bold text-white' href='#'>@lang('labels.frontend.course.complete_test')</a>"
                                            )
                                        @else
                                            @if ($next_lesson)
                                                $('#nextButton').html(
                                                    "<a class='btn btn-block gradient-bg font-weight-bold text-white'" +
                                                    " href='{{ route('lessons.show', [$next_lesson->course_id, $next_lesson->model->slug]) }}'>@lang('labels.frontend.course.next')<i class='fa fa-angle-double-right'></i> </a>"
                                                );
                                            @else
                                                $('#nextButton').html(
                                                    "<form method='post' action='{{ route('admin.certificates.generate') }}'>" +
                                                    "<input type='hidden' name='_token' id='csrf-token' value='{{ Session::token() }}' />" +
                                                    "<input type='hidden' value='{{ $lesson->course_id }}' name='course_id'> " +
                                                    "<button class='btn btn-success btn-block text-white mb-3 text-uppercase font-weight-bold' id='finish'>@lang('labels.frontend.course.finish_course')</button></form>"
                                                );
                                            @endif

                                            @if (!$lesson->isCompleted())
                                                courseCompleted("{{ $lesson->id }}",
                                                    "{{ get_class($lesson) }}");
                                            @endif
                                        @endif
                                        clearInterval(counter);
                                    }
                                }, 1000);
                            @endif
                        @endif
                    @endforeach
                @endif

                function courseCompleted(id, type) {
                    $.ajax({
                        url: "{{ route('update.course.progress') }}",
                        method: "POST",
                        data: {
                            "_token": "{{ csrf_token() }}",
                            'model_id': parseInt(id),
                            'model_type': type,
                        },
                    });
                }
                // 
                function PopupCenter(pageURL, title, w, h) {
                    var left = (screen.width / 2) - (w / 2);
                    var top = (screen.height / 2) - (h / 2);
                    var targetWin = window.open(pageURL, title,
                        'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width=' +
                        w + ', height=' + h + ', top=' + top + ', left=' + left);
                }

                function popup(url) {
                    params = 'width=' + screen.width;
                    params += ', height=' + screen.height;
                    params += ', top=0, left=0'
                    params += ', fullscreen=yes';
                    newwin = window.open(url, 'windowname4', params);
                    if (window.focus) {
                        newwin.focus()
                    }
                    return false;
                }

                function PopUpWindows(url, id) {
                    window.open(url, id, 'fullscreen=yes, scrollbars=yes');
                    return false;
                }
                // 
            });
        </script>
    @endif

    <script>
        $(document).ready(function() {
            $('#fsearch').attr('action', '../search');
        });
    </script>
    <script>
        $(document).ready(function() {

            /* 1. Visualizing things on Hover - See next part for action on click */
            $('#stars li').on('mouseover', function() {
                var onStar = parseInt($(this).data('value'), 10); // The star currently mouse on

                // Now highlight all the stars that's not after the current hovered star
                $(this).parent().children('li.star').each(function(e) {
                    if (e < onStar) {
                        $(this).addClass('hover');
                    } else {
                        $(this).removeClass('hover');
                    }
                });

            }).on('mouseout', function() {
                $(this).parent().children('li.star').each(function(e) {
                    $(this).removeClass('hover');
                });
            });


            /* 2. Action to perform on click */
            $('#stars li').on('click', function() {
                var onStar = parseInt($(this).data('value'), 10); // The star currently selected
                var stars = $(this).parent().children('li.star');

                for (i = 0; i < stars.length; i++) {
                    $(stars[i]).removeClass('selected');
                }

                for (i = 0; i < onStar; i++) {
                    $(stars[i]).addClass('selected');
                }

                // JUST RESPONSE (Not needed)
                var ratingValue = parseInt($('#stars li.selected').last().data('value'), 10);
                $("#rating").val(ratingValue);
            });


        });
    </script>
    <script>
        $('#reviewbutton').click(function() {
            var review = $('#rating').val();
            if (review != "") {

                $('#reviewsubmit').submit();
            } else {
                alert("Please Select Valuable Rating");
                return false;
            }
        });
    </script>
@endpush
