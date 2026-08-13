<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Models\Userdetail;
use App\Models\Crttraining;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\MandatoryCoursesExpireDate;
use Illuminate\Support\Facades\Response;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Lang;

use DateTime;
use App\Models\Order;
use Illuminate\Support\Facades\Session;
use App\Models\Course;
use App\Models\MandatoryCoursesFresh;
//use App\Models\Bundle;


use App\Models\SubCategories;
use App\Models\Review;
use Cache;
use Courses;
use Illuminate\Support\Str;

class LearningController extends Controller
{
    /**
     * Get invoice list of current user
     *
     * @param Request $request
     */
    public function getIndex()
    {

        $user_id = auth()->user()->id;
        $userDetails = auth()->user()->userDetails;
        /**
         * How it Works
         * 
         * 1.Get Mandatory Courses from Table
         * 
         * 2. separate and structre tdp,mdp and work-area collections 
         *    from main collection into separate variables
         * 
         */

        // $mandatoryCourses = MandatoryCoursesFresh::with([
        //                     'alotted_for_designations' => function($query) use($userDetails) {
        //                         $query->select('designations.id','designations.designation');
        //                         $query->where('designations.id',$userDetails->designation_id);
        //                     },
        //                     'category',
        //                     'courses' => function($query) {
        //                         $query->select('courses.title','courses.id','courses.track_id');
        //                     },
        //                     'difficulty',
        //                     'alternates_title',
        //                     'courses.publishedLessons' => function($query) {
        //                         $query->select('lessons.title','lessons.published','lessons.course_id');
        //                     }])

        //                     ->orderBy('mandatory_year','desc')
        //                     ->orderBy('mandatory_category')
        //                     ->get();
        // ->toSql();


        // New Query Designation Wise
        $mandatoryCourses = MandatoryCoursesFresh::with([
                'alotted_for_designations' => function ($query) use ($userDetails) {
                    $query->select('designations.id', 'designations.designation');
                    $query->where('designations.id', $userDetails->designation_id);
                },
                'category',
                'courses' => function ($query) {
                    $query->select('courses.id', 'courses.title', 'courses.track_id');
                },
                'difficulty',
                'alternates_title',
                'courses.lessons' => function ($query) {
                    $query->select('lessons.id', 'lessons.title', 'lessons.published', 'lessons.course_id');
                }
            ])
            ->whereHas('alotted_for_designations', function ($query) use ($userDetails) {
                $query->where('designations.id', $userDetails->designation_id);
            })
            ->orderBy('mandatory_year', 'desc')
            ->orderBy('mandatory_category')
            ->get();


        
        $years = $mandatoryCourses->pluck('mandatory_year')->unique();
        
        /**
         * Filter TDP mandatory courses and group by year.
         */
        //         echo"<pre>";
        // print_r($mandatoryCourses);
        // die();

        $tdpMandatoryCourses = $mandatoryCourses
            ->filter(function ($value, $key) {
                $value->course_model = $value->courses->first();
                return $value->work_area == 1 && $value->course_model['track_id'] === 1;
            })
            ->groupBy('mandatory_year');


        // $tdpMandatoryCourses = $mandatoryCourses
        //         ->filter(function($value,$key) use($userDetails){
        //             $value->designations_serial = serialize($value->alotted_for_designations->pluck('id')->toArray());
        //             $value->designations_array = $value->alotted_for_designations->pluck('id')->toArray();
        //             return $value->courses->first()->track_id == 1 && $value->work_area == 1;
        //         })
        //         ->groupBy('mandatory_year')
        //         ->transform(function($value,$key){
        //             return $value->groupBy('designations_serial')->transform(function($cat,$index){
        //                 return $cat->groupBy('mandatory_category');
        //             });
        //         });





        /**
         * Filter TDP Work-Area mandatory courses courses and group by year.
         * 
         * 1. 2021 is an Exception Year
         * 2. All other Years provided the pattern and the logic remains the same
         */

        $tdpWorkAreaMandatoryCourses2021 = $mandatoryCourses
            ->filter(function ($value, $key) {
                return $value->work_area == 2 && in_array(1, $value->courses->pluck('track_id')->toarray()) && $value->mandatory_year == 2021;
            })
            ->groupBy('mandatory_year')
            ->transform(function ($value, $key) {
                return $value->groupBy('mandatory_category')->transform(function ($cat, $index) {
                    return $cat->groupBy('category_grouping')->transform(function ($alt, $id) {
                        return $alt->groupBy('alternates_grouping');
                    });
                });
            });

        $tdpWorkAreaMandatoryCourses = $mandatoryCourses
            ->filter(function ($value, $key) {
                return $value->work_area == 2 && in_array(1, $value->courses->pluck('track_id')->toarray()) && $value->mandatory_year > 2021;
            })
            ->groupBy('mandatory_year')
            ->transform(function ($value, $key) {
                return $value->groupBy('mandatory_category')->transform(function ($cat, $index) {
                    return $cat->groupBy('alternates_grouping');
                });
            });
        /**
         * Filter Courses bases on the users designation and group by year.
         * 1. Logic of 2021 is different from 2023
         */
        $mdpMandatoryCourses = $mandatoryCourses
            ->filter(function ($value, $key) use ($userDetails) {
                $value->designations_serial = serialize($value->alotted_for_designations->pluck('id')->toArray());
                $value->designations_array = $value->alotted_for_designations->pluck('id')->toArray();
                return $value->courses->first()->track_id == 2 && $value->work_area == 1;
            })
            ->groupBy('mandatory_year')
            ->transform(function ($value, $key) {
                return $value->groupBy('designations_serial')->transform(function ($cat, $index) {
                    return $cat->groupBy('mandatory_category');
                });
            });

        /**
         * 2023 has selecion courses which are stored in this variable
         * 
         */


        



        
        $mdpSelectionCourses = $mandatoryCourses
            ->filter(function ($value, $key) use ($userDetails) {
                $value->designations_serial = serialize($value->alotted_for_designations->pluck('id')->toArray());
                $value->designations_array = $value->alotted_for_designations->pluck('id')->toArray();
                return $value->courses->first()->track_id == 2 && $value->work_area == 3;
            })
            ->groupBy('mandatory_year')
            ->transform(function ($value, $key) {
                return $value->groupBy('designations_serial')->transform(function ($cat, $index) {
                    return $cat->groupBy('mandatory_category');
                });
            });

        //              echo"<pre>";
        // print_r($mdpSelectionCourses);
        // die();

        // $allocated_courses = DB::table('orders')->join('order_items', 'orders.id', 'order_items.order_id')
        //     ->where('orders.user_id', auth()->user()->id)
        //     ->select('order_items.item_id', DB::raw('year(order_items.created_at) as allocated_year, year(order_items.expiry_date) as validity_year'))->get()->keyBy('item_id')->toArray();
               
            $allocated_courses = DB::table('orders')
    ->join('order_items', 'orders.id', '=', 'order_items.order_id')
    ->where('orders.user_id', auth()->user()->id)
    ->select(
        'order_items.item_id',
        DB::raw('YEAR(order_items.created_at) as allocated_year'),
        DB::raw('YEAR(order_items.expiry_date) as validity_year'),
        DB::raw("
            CASE 
                WHEN MONTH(order_items.created_at) >= 4 
                THEN CONCAT(YEAR(order_items.created_at), '-', YEAR(order_items.created_at) + 1)
                ELSE CONCAT(YEAR(order_items.created_at) - 1, '-', YEAR(order_items.created_at))
            END as financial_year
        ")
    )
    ->get()
    ->keyBy('item_id')
    ->toArray();
        $completed_courses = DB::table('certificates')
            ->where('certificates.user_id', auth()->user()->id)
            ->select('certificates.course_id', DB::raw('year(certificates.created_at) as completed_year'))->get()->keyBy('course_id')->toArray();

        // 2023 Mandatory selection count---------------------
        $count_of_selection_courses_2023 = [
            'a:7:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;i:5;i:6;i:6;i:7;}' => 1,
            'a:1:{i:0;i:8;}' => 5,
        ];
        foreach ($count_of_selection_courses_2023 as $key => $value) {
            if (in_array($userDetails->designation_id, unserialize($key))) {
                $count_of_selection_courses_2023 = $value;
                break;
            } else {
                $count_of_selection_courses_2023 = null;
            }
        }
        //-------------------------------------


        return view('backend.learnings.course_list_rework', compact('tdpMandatoryCourses', 'mdpMandatoryCourses', 'mdpSelectionCourses', 'tdpWorkAreaMandatoryCourses', 'tdpWorkAreaMandatoryCourses2021', 'years', 'allocated_courses', 'completed_courses', 'count_of_selection_courses_2023'));
    }

    public function enrollMandatoryCourses(Request $request)
    {


        $request->validate([
            'courseList' => 'required|array',
            'courseList.*' => 'exists:mandatory_courses_fresh,id'
        ], [
            'courseList.required' => 'No Courses Selected for Enroll',
            'courseList.*.exists' => 'Invalid Course Details Entered',
        ]);
        // $currentdate = Carbon::now();
        // $currentdate->hour = 23;
        // $currentdate->minute = 59;
        // $currentdate->second = 50;
        // $date = $currentdate->addDays(180);//$currentdate->addDays($day);

        //  Extend one month for Expire Course
        $extendOneMonth = Carbon::now()->addMonth()->format('Y-m-d H:i:s');
        $CurruntYear = (int) Carbon::now()->format('Y');

        ///  Get Expire date from Master
        $ExpireDateFromAdmin = MandatoryCoursesExpireDate::where('status', 1)->pluck('expire_date')->first();

        $date = "2024-12-31 23:59:59";
        $user = auth()->user();


        $enrolledCourses = DB::table('orders')->join('order_items', 'orders.id', 'order_items.order_id')
            ->where('orders.user_id', auth()->user()->id)
            ->pluck('item_id')->toArray();

        $mandatoryCourses = MandatoryCoursesFresh::whereIn('id', $request->courseList)->with('courses')->get();

        foreach ($mandatoryCourses as $mandatoryCourse) {
            foreach ($mandatoryCourse->courses as $course) {

                // check year old from current year 
                $date = ($mandatoryCourse->mandatory_year == $CurruntYear) ? $ExpireDateFromAdmin : $extendOneMonth;

                if (in_array($course->id, $enrolledCourses)) {

                    $user->userItems->where('item_id', $course->id)->first()->update(['expiry_date' => $date]);
                } else {
                    $order = new Order();
                    $order->user_id = $user->id;
                    $order->reference_no = Str::random(8);
                    $order->amount = 0;
                    $order->status = 1;
                    $order->payment_type = 0;
                    $order->save();

                    $order->items()->create([
                        'item_id' => $course->id,
                        'item_type' => Course::class,
                        'price' => 0,
                        'expiry_date' => $date,
                        'enroll_status' => 2
                    ]);

                    foreach ($order->items as $orderItem) {
                        $orderItem->item->students()->attach($order->user_id);
                    }
                }
            }
        }

        Session::flash('flash_success', trans('labels.frontend.cart.purchase_successful'));
        Session::flash('alert-class', 'alert-success');

        return redirect()->route('admin.mycourse.index');
    }

    public function selfEnrolled()
    {

        $trainings = "";
        $item = "";
        $purchased_bundles = "";
        $rating = DB::table('reviews')
            ->select('reviewable_id', DB::raw('AVG(rating) as rating'))
            ->groupBy('reviewable_id')->get();

        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $department_id =  $studentdetail->department_id;

        $track = DB::table('tracks')
            ->select('tracks.*')
            ->where('tracks.department_id', $department_id)
            ->where('status', '1')->take(2)
            ->get();

        $k = 0;
        $elementsdata = array();
        $subCatTrack = 0;

        $noCourseSubCat = DB::table('courses')->groupBy('sub_cat_id')->pluck('sub_cat_id')->toArray();

        // dd($noCourseSubCat);

        foreach ($track as $trackdata) {
            $trackid = $trackdata->id;
            $elementsdata[$k]['track']['id'] = $trackid;
            $elementsdata[$k]['track']['name'] = $trackdata->name;

            $category = DB::table('categories')
                ->join('department_categories', 'categories.id', '=', 'department_categories.cat_id')
                ->select('categories.*')
                ->where('categories.track_id', $trackid)
                ->where('department_categories.department_id', $department_id)
                ->where('categories.status', '1')
                ->orderBy('categories.name', 'asc')
                ->get();

            $i = 0;

            foreach ($category as $categorydata) {
                $catTrack = 0;
                $catid = $categorydata->id;
                $elementsdata[$k]['track']['categories'][$i]['category']['id'] = $catid;
                $elementsdata[$k]['track']['categories'][$i]['category']['category_name'] = $categorydata->name;
                $SubCategories = SubCategories::where('cat_id', $catid)->where('status', '1')
                    ->orderBy('name', 'asc')->get();
                $j = 0;
                $elementsdata[$k]['track']['categories'][$i]['category']['subcategory'] = array();
                foreach ($SubCategories as $SubCategoriesdata) {
                    // $subCatTrack = 0;
                    $subcatid = $SubCategoriesdata->id;
                    $elementsdata[$k]['track']['categories'][$i]['category']['subcategory'][$j]['id'] = $subcatid;
                    $elementsdata[$k]['track']['categories'][$i]['category']['subcategory'][$j]['subcategory_name'] = $SubCategoriesdata->name;
                    // if($subCatTrack == 0){
                    //     $course = Course::where('sub_cat_id',$subcatid)->where('course_enrollment_type_id','1')->where('published','1')->orderBy('difficulty_id','ASC')->get();
                    //     $subCatTrack = 1;
                    // }
                    // if(count($course) == 0){
                    //     $subCatTrack = 1;
                    // }else{
                    //     $catTrack = 1;
                    // }
                    $course = array();
                    if ($subCatTrack == 0 || $subCatTrack == 1) {
                        $elementsdata[$k]['track']['categories'][$i]['category']['subcategory'][$j]['courses'] = $course;
                        $elementsdata[$k]['track']['categories'][$i]['category']['subcategory'][$j]['categoryname'] = $categorydata->name;
                        $j++;
                    }
                }
                //$i++;
                if (!in_array($subcatid, $noCourseSubCat) || $SubCategories->count() == 0) {
                    unset($elementsdata[$k]['track']['categories'][$i]);
                } else {
                    $i++;
                }
            }
            $k++;
        }
        $level = DB::table('course_difficulty')
            ->select('id', 'name')
            ->get();
        $year = DB::table('years')->where('department_id', $department_id)->where('current_year', '1')->select('id', 'year', 'name')->get();
        $allotedCourses = DB::table('orders')
            ->join('order_items', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.user_id', $studentid)->get();
        //dd($category,$trainings,$item,$elementsdata,$purchased_bundles,$rating,$level,$year,$allotedCourses);
        return view('backend.learnings.index', compact('trainings', 'item', 'elementsdata', 'purchased_bundles', 'rating', 'level', 'year', 'allotedCourses'));
    }

    public function getSelfEnrollCourses(Request $request)
    {
        $track_id = $request->track;
        $category = $request->cat;
        $subcatId = $request->subcat;

        $alottedCourses = DB::table('orders')->join('order_items', 'orders.id', 'order_items.order_id')
            ->select('order_items.item_id', 'order_items.expiry_date')
            ->where('orders.user_id', auth()->user()->id)
            ->get()
            ->keyBy('item_id')
            ->toArray();

        $courses = Course::where('sub_cat_id', $subcatId)
            ->where('course_mod_type', '1')
            // ->where('course_id',365)
            ->where('course_enrollment_type_id', '1')
            ->where('published', '1')->orderBy('difficulty_id', 'ASC')
            ->with(['courseTimeline' => function ($query) {
                $query->where('practicetype', 1);
            }, 'courseTimeline.model' => function ($query) {
                $query->select('id');
                $query->where('published', 1);
            }])
            ->withCount('students2')
            ->get();

        $course_progress = \Auth::user()->chapters()->whereIn('course_id', $courses->pluck('id'))
            ->select(DB::raw('count(*) as completed'), 'course_id')->where('c_status', '1')
            ->groupBy('course_id')
            ->get()->keyBy('course_id')->toArray();

        // dd($courses->first()->courseTimeline->count(),$course_progress);
        $difficulty = DB::table('course_difficulty')->select('id', 'name')->where('status', 1)->get()->keyBy('id')->toArray();

        $rating = DB::table('reviews')
            ->select('reviewable_id', DB::raw('AVG(rating) as rating'))
            ->groupBy('reviewable_id')->get()->keyBy('reviewable_id')->toArray();



        $courseHtmlArray = array();

        $courseHtml = "";
        foreach ($courses as $course) {
            //headers
            $courseHtml = $courseHtml . '<div class="col-md-4 courseCard courseCat_' . $course->sub_cat_id . '" data-difficulty="' . $course->difficulty_id . '">
                <div class="best-course-pic-text position-relative border">';
            //$courseHtml = $courseHtml.
            if (isset($alottedCourses[$course->id])) {
                //expired or not calculation
                $datetime1 = new DateTime($alottedCourses[$course->id]->expiry_date);
                date_default_timezone_set('Asia/Kolkata');
                $now = date('Y-m-d H:i:s');
                $datetime2 = new DateTime($now);
                $interval = date_diff($datetime2, $datetime1);
                $difftim = $interval->format('%R%a%h%i%s');
                $diff = $interval->format('%R%a');
                $remain = $diff;
                $remain2 = $difftim;

                if ($remain2 <= 0) {
                    $htmlLink = "
                    <a href='#'>";
                    $htmlLink2 = '<a class="customtooltip" title="' . $course->title . '"href="#">';

                    $expireSpan = '<span>
                    <p style="margin-bottom: auto;font-size: 13px;" class="courseexpired">Expired <a style="color: black">|</a><a class="renewal" data-iD="' . $course->id . '" id="date_' . $course->id . '" href="#" data-course="' . $course->id . '" style="color: green" data-toggle="popover" title=\'<div style="flex: 1;">' . $course->title . ' </div><div class="close_popover">&times</div>\' data-content=\'<div id="popover-content">
                                            <form role="form" method="post" action="' . url("user/renewCourse") . '">
                                            <input type="hidden" name="_token" value="' . $request->_token . '">
                                                <div class="form-group">
                                                    <label>Select Extension Date</label>
                                                    <div class="input-group dateP" id="datetimepicker1">
                                                        <input disabled type="text" id="datepicker123" class="form-control " placeholder="Select Date" />
                                                        <i class="fas fa-calendar" style="scale: 2;" aria-hidden="true"></i>
                                                    </div>
                                                        <input type="hidden" name="course_year" id="datepicker1" class="form-control">
                                                        <input type="hidden" name="idx1" id="index1" class="form-control">
                                                        <input type="hidden" name="idx2" id="index2" class="form-control">
                                                        <input type="hidden" name="idx3" id="index3" class="form-control">
                                                        <input type="hidden" name="course_code" value="' . $course->id . '"/>
                                                    
                                                     <div id="datepicker_' . $course->id . '" style="display: none;"></div>
                                                </div>
                                                <div class="form-group">
                                                    <button class="btn btn-primary btn-block renewal_button" id="submit_' . $course->id . '" onClick="processingLoader()"disabled>Renew Course</button>
                                                </div>
                                            </form>
                                        </div>\'> RENEW COURSE</a></p>
                    </span>';
                } else {

                    $htmlLink = '
                    <a href="' . route('courses.show', $course->slug) . '">';
                    $htmlLink2 = '
                    <a class="customtooltip" title="' . $course->title . '"href="' . route('courses.show', $course->slug) . '">';

                    $expireSpan = '<span>
                                    <p style="margin-bottom: auto;font-size: 13px; color: green;" class=" unselectable">ACTIVE</p>
                                    </span>';
                }
            } else {

                $htmlLink = '
                <a href="' . route('courses.show', $course->slug) . '">';
                $htmlLink2 = '
                <a class="customtooltip" title="' . $course->title . '"href="' . route('courses.show', $course->slug) . '">';

                $expireSpan = '<span>
                                <p style="margin-bottom: auto;font-size: 13px; color: #fff0;" class="courseexpired unselectable">|</p>
                                </span>';
            }
            if ($course->course_image != "") {
                //if Course Has Image
                $htmlImage = '
                <div class="best-course-pic position-relative overflow-hidden" style="background-image: url(' . url(asset("storage/uploads/" . $course->course_image)) . ')">';
            } else {
                $htmlImage = '
                <div class="best-course-pic position-relative overflow-hidden" style="background-image: url(' . url(asset('email/Sample-Course.png')) . ')">';
            }
            if (isset($difficulty[$course->difficulty_id])) {
                $tooltip1 = '
                <div class="course-tooltip1"><span class="tooltip-label1 float-right">' . $difficulty[$course->difficulty_id]->name . '</span></div>';
            } else {
                $tooltip1 = '';
            }
            if (isset($alottedCourses[$course->id])) {
                //Asigned or not Tooltip
                $tooltip2 = '<div class="course-tooltip1">
                                <span class="tooltip-label1 float-left">Assigned</span>
                            </div>';
            } else {
                $tooltip2 = '';
            }
            if ($course->course_type == 1) {
                $tooltip3 = '<div class="course-tooltip1 allocated">
                                <span class="tooltip-label1 float-right">In-House</span>
                            </div>';
            } else {
                $tooltip3 = '';
            }
            $courseHtml = $courseHtml . $htmlLink . $htmlImage . $tooltip1 . $tooltip2 . $tooltip3;

            if (strlen(strip_tags($course->title)) > 25) {
                $htmlLink2 = $htmlLink2 . substr(strip_tags(ucwords($course->title)), 0, 22) . '...</a>';
            } else {
                $htmlLink2 = $htmlLink2 . strip_tags(ucwords($course->title)) . '</a>';
            }



            $courseHtml = $courseHtml . '</div></a>
                            <div class="best-course-text d-inline-block w-100 p-2">
                            <div class="course-title headline relative-position" style="margin-top: 2px;">
                            <h5>' . $htmlLink2 . '</h5></div>
                            <div class="course-meta d-inline-block w-100 ">
                            <div class="d-inline-block w-100 0 mt-2">
                            <div class="row">
                            <div class="col-md-12">
                            <span class="course-category" style="display: flex;">
                                <!-- <div class="course-rate ul-li"> -->
                                <h6 style="flex: 1;">Average Rating</h6><ul class="ratingStar">
                                ';

            if (isset($rating[$course->id])) {
                for ($i = 1; $i <= $rating[$course->id]->rating; $i++) {
                    $courseHtml = $courseHtml . '<li><i class="fa fa-star"></i></li>';
                }
            } else {
                $courseHtml = $courseHtml . '<li>-NA-</li>';
            }
            $courseHtml = $courseHtml . '</ul></span></div></div>
                                        <div class="row">    
                                        <div class="col-md-12">
                                        <span class="course-author float-right">';

            $trainees = $course->students2_count;

            $courseHtml = $courseHtml . $trainees . ' ' . Lang::get('labels.backend.dashboard.students') . '</span>' . $expireSpan . '</div></div></div><div class="progress my-2">';
            isset($course_progress[$course->id]) ? round($courseProgress = $course_progress[$course->id]['completed'] / $course->courseTimeline->count() * 100) : $courseProgress = 0;
            if ($courseProgress > 100) {
                $progressBar = '<div class="progress-bar" style="width:100%">100 % ' . Lang::get('labels.backend.dashboard.completed') . '</div>';
            } else {
                $progressBar = '<div class="progress-bar" style="width:' . $course->progress() . '%">' . $course->progress() . ' % ' . Lang::get('labels.backend.dashboard.completed') . '</div>';
            }

            $courseHtml = $courseHtml . $progressBar . '</div>';

            if ($courseProgress >= 100) {

                if (!$course->isUserCertified()) {
                    $CertificateGen = '<form method="post"
                        action="' . route('admin.certificates.generate') . '">
                    <input type="hidden" name="_token" value="' . $request->_token . '">
                    <input type="hidden" value="' . $course->id . '"
                            name="course_id">
                    <button class="btn btn-success btn-block text-white mb-3 text-uppercase font-weight-bold"
                            id="finish">' . Lang::get('labels.frontend.course.finish_course') . '</button>
                </form>';
                } else {
                    $CertificateGen = '<div class="alert alert-success px-1 text-center mb-0" style="margin-top: 0.2rem;">
                    ' . Lang::get('labels.frontend.course.certified') . '</div>';
                }
            } else {
                $CertificateGen = '<div class="alert alert-success px-1 text-center mb-0 unselectable" style="display:block; margin-top: 0.2rem; display:block;color: #fff0;background-color: #fff0;border-color: #fff0;">
                Please Complete the course for Certification
                    </div>';
            }
            $courseHtml = $courseHtml . $CertificateGen . '</div></div></div></div>';


            $courseHtmlArray[] = $courseHtml;
            $courseHtml = "";
        }
        //return abort('404');
        return json_encode($courseHtmlArray);
    }

    public function aspireJourney()
    {

        $trainings = "";
        $item = "";
        $purchased_bundles = "";
        $rating = DB::table('reviews')
            ->select('reviewable_id', DB::raw('AVG(rating) as rating'))
            ->groupBy('reviewable_id')->get();

        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $department_id =  $studentdetail->department_id;

        $track = DB::table('tracks')
            ->select('tracks.*')
            ->where('tracks.department_id', $department_id)
            ->where('status', '1')->take(1)
            ->get();

        $k = 0;
        $elementsdata = array();
        $subCatTrack = 0;

        $noCourseSubCat = DB::table('courses')->groupBy('sub_cat_id')->pluck('sub_cat_id')->toArray();

        foreach ($track as $trackdata) {
            $trackid = $trackdata->id;
            $elementsdata[$k]['track']['id'] = $trackid;
            $elementsdata[$k]['track']['name'] = $trackdata->name;

            $category = DB::table('categories')
                ->join('department_categories', 'categories.id', '=', 'department_categories.cat_id')
                ->select('categories.*')
                ->where('categories.track_id', $trackid)
                ->where('department_categories.department_id', $department_id)
                ->where('categories.status', '1')
                ->orderBy('categories.name', 'asc')
                ->get();

            $i = 0;

            foreach ($category as $categorydata) {
                $catTrack = 0;
                $catid = $categorydata->id;
                $elementsdata[$k]['track']['categories'][$i]['category']['id'] = $catid;
                $elementsdata[$k]['track']['categories'][$i]['category']['category_name'] = $categorydata->name;
                $SubCategories = SubCategories::where('cat_id', $catid)->where('status', '1')
                    ->orderBy('name', 'asc')->get();
                $j = 0;
                $elementsdata[$k]['track']['categories'][$i]['category']['subcategory'] = array();
                foreach ($SubCategories as $SubCategoriesdata) {
                    // $subCatTrack = 0;
                    $subcatid = $SubCategoriesdata->id;
                    $elementsdata[$k]['track']['categories'][$i]['category']['subcategory'][$j]['id'] = $subcatid;
                    $elementsdata[$k]['track']['categories'][$i]['category']['subcategory'][$j]['subcategory_name'] = $SubCategoriesdata->name;
                    $course = array();
                    if ($subCatTrack == 0 || $subCatTrack == 1) {
                        $elementsdata[$k]['track']['categories'][$i]['category']['subcategory'][$j]['courses'] = $course;
                        $elementsdata[$k]['track']['categories'][$i]['category']['subcategory'][$j]['categoryname'] = $categorydata->name;
                        $j++;
                    }
                }
                //$i++;
                if (!in_array($subcatid, $noCourseSubCat) || $SubCategories->count() == 0) {
                    unset($elementsdata[$k]['track']['categories'][$i]);
                } else {
                    $i++;
                }
            }
            $k++;
        }
        $level = DB::table('course_difficulty')
            ->select('id', 'name')
            ->get();
        $year = DB::table('years')->where('department_id', $department_id)->where('current_year', '1')->select('id', 'year', 'name')->get();
        $allotedCourses = DB::table('orders')
            ->join('order_items', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.user_id', $studentid)->get();
        return view('backend.learnings.aspire-journey', compact('trainings', 'item', 'elementsdata', 'purchased_bundles', 'rating', 'level', 'year', 'allotedCourses'));
    }

    public function getAspireJourney(Request $request)
    {
        $track_id = $request->track;
        $category = $request->cat;
        $subcatId = $request->subcat;

        $alottedCourses = DB::table('orders')->join('order_items', 'orders.id', 'order_items.order_id')
            ->select('order_items.item_id', 'order_items.expiry_date')
            ->where('orders.user_id', auth()->user()->id)
            ->get()
            ->keyBy('item_id')
            ->toArray();

        $courses = Course::where('sub_cat_id', $subcatId)
            ->where('course_mod_type', '2')
            // ->where('course_id',365)
            ->where('course_enrollment_type_id', '1')
            ->where('published', '1')->orderBy('difficulty_id', 'ASC')
            ->with(['courseTimeline' => function ($query) {
                $query->where('practicetype', 1);
            }, 'courseTimeline.model' => function ($query) {
                $query->select('id');
                $query->where('published', 1);
            }])
            ->withCount('students2')
            ->get();

        $course_progress = \Auth::user()->chapters()->whereIn('course_id', $courses->pluck('id'))
            ->select(DB::raw('count(*) as completed'), 'course_id')->where('c_status', '1')
            ->groupBy('course_id')
            ->get()->keyBy('course_id')->toArray();

        // dd($courses->first()->courseTimeline->count(),$course_progress);
        $difficulty = DB::table('course_difficulty')->select('id', 'name')->where('status', 1)->get()->keyBy('id')->toArray();

        $rating = DB::table('reviews')
            ->select('reviewable_id', DB::raw('AVG(rating) as rating'))
            ->groupBy('reviewable_id')->get()->keyBy('reviewable_id')->toArray();



        $courseHtmlArray = array();

        $courseHtml = "";
        foreach ($courses as $course) {
            //headers
            $courseHtml = $courseHtml . '<div class="col-md-4 courseCard courseCat_' . $course->sub_cat_id . '" data-difficulty="' . $course->difficulty_id . '">
                <div class="best-course-pic-text position-relative border">';
            //$courseHtml = $courseHtml.
            if (isset($alottedCourses[$course->id])) {
                //expired or not calculation
                $datetime1 = new DateTime($alottedCourses[$course->id]->expiry_date);
                date_default_timezone_set('Asia/Kolkata');
                $now = date('Y-m-d H:i:s');
                $datetime2 = new DateTime($now);
                $interval = date_diff($datetime2, $datetime1);
                $difftim = $interval->format('%R%a%h%i%s');
                $diff = $interval->format('%R%a');
                $remain = $diff;
                $remain2 = $difftim;

                if ($remain2 <= 0) {
                    $htmlLink = "
                    <a href='#'>";
                    $htmlLink2 = '<a class="customtooltip" title="' . $course->title . '"href="#">';

                    $expireSpan = '<span>
                    <p style="margin-bottom: auto;font-size: 13px;" class="courseexpired">Expired <a style="color: black">|</a><a class="renewal" data-iD="' . $course->id . '" id="date_' . $course->id . '" href="#" data-course="' . $course->id . '" style="color: green" data-toggle="popover" title=\'<div style="flex: 1;">' . $course->title . ' </div><div class="close_popover">&times</div>\' data-content=\'<div id="popover-content">
                                            <form role="form" method="post" action="' . url("user/renewCourse") . '">
                                            <input type="hidden" name="_token" value="' . $request->_token . '">
                                                <div class="form-group">
                                                    <label>Select Extension Date</label>
                                                    <div class="input-group dateP" id="datetimepicker1">
                                                        <input disabled type="text" id="datepicker123" class="form-control " placeholder="Select Date" />
                                                        <i class="fas fa-calendar" style="scale: 2;" aria-hidden="true"></i>
                                                    </div>
                                                        <input type="hidden" name="course_year" id="datepicker1" class="form-control">
                                                        <input type="hidden" name="idx1" id="index1" class="form-control">
                                                        <input type="hidden" name="idx2" id="index2" class="form-control">
                                                        <input type="hidden" name="idx3" id="index3" class="form-control">
                                                        <input type="hidden" name="course_code" value="' . $course->id . '"/>
                                                    
                                                     <div id="datepicker_' . $course->id . '" style="display: none;"></div>
                                                </div>
                                                <div class="form-group">
                                                    <button class="btn btn-primary btn-block renewal_button" id="submit_' . $course->id . '" onClick="processingLoader()"disabled>Renew Aspire Journey</button>
                                                </div>
                                            </form>
                                        </div>\'> RENEW Aspire Journey</a></p>
                    </span>';
                } else {

                    $htmlLink = '
                    <a href="' . route('courses.show', $course->slug) . '">';
                    $htmlLink2 = '
                    <a class="customtooltip" title="' . $course->title . '"href="' . route('courses.show', $course->slug) . '">';

                    $expireSpan = '<span>
                                    <p style="margin-bottom: auto;font-size: 13px; color: green;" class=" unselectable">ACTIVE</p>
                                    </span>';
                }
            } else {

                $htmlLink = '
                <a href="' . route('courses.show', $course->slug) . '">';
                $htmlLink2 = '
                <a class="customtooltip" title="' . $course->title . '"href="' . route('courses.show', $course->slug) . '">';

                $expireSpan = '<span>
                                <p style="margin-bottom: auto;font-size: 13px; color: #fff0;" class="courseexpired unselectable">|</p>
                                </span>';
            }
            if ($course->course_image != "") {
                //if Course Has Image
                $htmlImage = '
                <div class="best-course-pic position-relative overflow-hidden" style="background-image: url(' . url(asset("storage/uploads/" . $course->course_image)) . ')">';
            } else {
                $htmlImage = '
                <div class="best-course-pic position-relative overflow-hidden" style="background-image: url(' . url(asset('email/Sample-Course.png')) . ')">';
            }
            if (isset($difficulty[$course->difficulty_id])) {
                $tooltip1 = '
                <div class="course-tooltip1"><span class="tooltip-label1 float-right">' . $difficulty[$course->difficulty_id]->name . '</span></div>';
            } else {
                $tooltip1 = '';
            }
            if (isset($alottedCourses[$course->id])) {
                //Asigned or not Tooltip
                $tooltip2 = '<div class="course-tooltip1">
                                <span class="tooltip-label1 float-left">Assigned</span>
                            </div>';
            } else {
                $tooltip2 = '';
            }
            if ($course->course_type == 1) {
                $tooltip3 = '<div class="course-tooltip1 allocated">
                                <span class="tooltip-label1 float-right">In-House</span>
                            </div>';
            } else {
                $tooltip3 = '';
            }
            $courseHtml = $courseHtml . $htmlLink . $htmlImage . $tooltip1 . $tooltip2 . $tooltip3;

            if (strlen(strip_tags($course->title)) > 25) {
                $htmlLink2 = $htmlLink2 . substr(strip_tags(ucwords($course->title)), 0, 22) . '...</a>';
            } else {
                $htmlLink2 = $htmlLink2 . strip_tags(ucwords($course->title)) . '</a>';
            }



            $courseHtml = $courseHtml . '</div></a>
                            <div class="best-course-text d-inline-block w-100 p-2">
                            <div class="course-title headline relative-position" style="margin-top: 2px;">
                            <h5>' . $htmlLink2 . '</h5></div>
                            <div class="course-meta d-inline-block w-100 ">
                            <div class="d-inline-block w-100 0 mt-2">
                            <div class="row">
                            <div class="col-md-12">
                            <span class="course-category" style="display: flex;">
                                <!-- <div class="course-rate ul-li"> -->
                                <h6 style="flex: 1;">Average Rating</h6><ul class="ratingStar">
                                ';

            if (isset($rating[$course->id])) {
                for ($i = 1; $i <= $rating[$course->id]->rating; $i++) {
                    $courseHtml = $courseHtml . '<li><i class="fa fa-star"></i></li>';
                }
            } else {
                $courseHtml = $courseHtml . '<li>-NA-</li>';
            }
            $courseHtml = $courseHtml . '</ul></span></div></div>
                                        <div class="row">    
                                        <div class="col-md-12">
                                        <span class="course-author float-right">';

            $trainees = $course->students2_count;

            $courseHtml = $courseHtml . $trainees . ' ' . Lang::get('labels.backend.dashboard.students') . '</span>' . $expireSpan . '</div></div></div><div class="progress my-2">';
            isset($course_progress[$course->id]) ? round($courseProgress = $course_progress[$course->id]['completed'] / $course->courseTimeline->count() * 100) : $courseProgress = 0;
            if ($courseProgress > 100) {
                $progressBar = '<div class="progress-bar" style="width:100%">100 % ' . Lang::get('labels.backend.dashboard.completed') . '</div>';
            } else {
                $progressBar = '<div class="progress-bar" style="width:' . $course->progress() . '%">' . $course->progress() . ' % ' . Lang::get('labels.backend.dashboard.completed') . '</div>';
            }

            $courseHtml = $courseHtml . $progressBar . '</div>';

            if ($courseProgress >= 100) {

                if (!$course->isUserCertified()) {
                    $CertificateGen = '<form method="post"
                        action="' . route('admin.certificates.generate') . '">
                    <input type="hidden" name="_token" value="' . $request->_token . '">
                    <input type="hidden" value="' . $course->id . '"
                            name="course_id">
                    <button class="btn btn-success btn-block text-white mb-3 text-uppercase font-weight-bold"
                            id="finish">' . Lang::get('labels.frontend.course.finish_course') . '</button>
                </form>';
                } else {
                    $CertificateGen = '<div class="alert alert-success px-1 text-center mb-0" style="margin-top: 0.2rem;">
                    ' . Lang::get('labels.frontend.course.certified') . '</div>';
                }
            } else {
                $CertificateGen = '<div class="alert alert-success px-1 text-center mb-0 unselectable" style="display:block; margin-top: 0.2rem; display:block;color: #fff0;background-color: #fff0;border-color: #fff0;">
                Please Complete the Aspire Journey for Certification
                    </div>';
            }
            $courseHtml = $courseHtml . $CertificateGen . '</div></div></div></div>';


            $courseHtmlArray[] = $courseHtml;
            $courseHtml = "";
        }
        //return abort('404');
        return json_encode($courseHtmlArray);
    }


    public function getIndexigotmandatory(){

        
        $user_id = auth()->user()->id;
        // $userDetails = auth()->user()->userDetails;
        $designation_id = auth()->user()->userDetails->designation_id;
        
        $years  = DB::table('years')->where('year','>=','2025')->pluck('year');
       $coursesmandatory =  DB::table('courses')
                            ->join('course_designation','course_designation.course_id','=','courses.id')
                            ->select('courses.title','courses.igot_course_url')->where('courses.course_mod_type','=',3)->where('courses.published','=',1)
                            ->where('course_designation.designation_id',$designation_id)->get();
        
        return view('backend.learnings.igotmandatory_course_list', compact('years','coursesmandatory'));
    }

    
}
