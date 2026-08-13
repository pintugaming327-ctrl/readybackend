<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Auth\User;
use App\Models\Userdetail;
use App\Models\Bundle;
use App\Models\Contact;
use App\Models\Course;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Review;
use App\Models\Category;
use App\Models\States;

use Carbon\Carbon;
use App\Models\Crttraining;
use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;

/**
 * Class DashboardController.
 */
class DashboardController extends Controller
{
    /**
     * @return \Illuminate\View\View
     */

    public function index()
    {

        $purchased_courses = null;
        $students_count = null;
        $recent_reviews = null;
        $threads = null;
        $teachers_count = null;
        $courses_count = null;
        $pending_orders = null;
        $recent_orders = null;
        $recent_contacts = null;
        $purchased_bundles = null;
        $category_count = null;
        $departments = null;
        $ministry = null;
        $courses_list = null;
        $course_student_count = null;
        $earning = null;
        $years = null;
        if (\Auth::check()) {

            $purchased_courses = auth()->user()->purchasedCourses();
            $purchased_bundles = auth()->user()->purchasedBundles();
            $pending_orders = auth()->user()->pendingOrders();

            if (auth()->user()->hasRole('teacher')) {
                //IF logged in user is teacher
                $students_count = Course::whereHas('teachers', function ($query) {
                    $query->where('user_id', '=', auth()->user()->id);
                })
                    ->withCount('students')
                    ->get()
                    ->sum('students_count');

                $courses_id = auth()->user()->courses()->has('reviews')->pluck('id')->toArray();
                $recent_reviews = Review::where('reviewable_type', '=', 'App\Models\Course')
                    ->whereIn('reviewable_id', $courses_id)
                    ->orderBy('created_at', 'desc')
                    ->take(10)
                    ->get();

                $unreadThreads = [];
                $threads = [];
                if (auth()->user()->threads) {
                    foreach (auth()->user()->threads as $item) {
                        if ($item->unreadMessagesCount > 0) {
                            $unreadThreads[] = $item;
                        } else {
                            $threads[] = $item;
                        }
                    }
                    $threads = Collection::make(array_merge($unreadThreads, $threads))->take(10);

                }

            } elseif (auth()->user()->hasRole('administrator')) {

                $ministries_id = Input::get('ministries_id');
                $department_id = Input::get('department_id');
                $start_date = Input::get('start_date');
                $end_date = Input::get('end_date');

                $ministry = \DB::table('ministry')->select('*')->get();
                $departments = \DB::table('departments')->select('*')->get();
                $courses_lists = \DB::table('categories')->select('name')->orderBy('id', 'ASC')->get();
                $courses_list = $courses_lists->pluck('name');
                $course_student = \DB::table('categories')->leftJoin('courses', 'categories.id', '=', 'courses.category_id')->leftJoin('chapter_students', 'chapter_students.course_id', '=', 'courses.id')->select(\DB::raw("count(chapter_students.course_id) as count"))->groupBy('chapter_students.course_id')->groupBy('categories.id')->orderBy('categories.id', 'ASC')->get();
                $course_student_count = $course_student->pluck('count');

                //echo $course_student_count;
                $order_by_years = \DB::table('orders')->select(\DB::raw(" SUM(amount) as total_earn"), \DB::raw('YEAR(created_at) year'))->groupBy('year')->get();
                //echo '<pre>';print_r($order_by_years);echo '</pre>';
                $years = $order_by_years->pluck('year');
                $earning = $order_by_years->pluck('total_earn');
                if (isset($ministries_id) && !empty($ministries_id)) {
                    $departments_id = \DB::table('departments')->select('id')->where('ministry_id', $ministries_id)->get();
                    $departments_id = $departments_id->pluck('id');
                    $category_count = \DB::table('categories')->whereIn('department_id', $departments_id)->count();

                    $category_data = \DB::table('categories')->select('id')->whereIn('department_id', $departments_id)->get();
                    $category_data = $category_data->pluck('id');

                    $students_count = \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('ministry_id', $ministries_id)->where('role_id', '3')->count();
                    $teachers_count = \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('ministry_id', $ministries_id)->where('role_id', '2')->count();

                    $courses_count = \App\Models\Course::all()->whereIn('category_id', $category_data)->count()+\App\Models\Bundle::all()->whereIn('category_id', $category_data)->count();

                    if (isset($start_date) && !empty($start_date) && isset($end_date) && !empty($end_date)) {
                        $start_date = date('Y-m-d', strtotime($start_date));
                        $end_date = date('Y-m-d', strtotime($end_date));
                        $departments_id = \DB::table('departments')->select('id')->where('ministry_id', $ministries_id)->whereBetween('created_at', [$end_date, $start_date])->get();

                        $departments_id = $departments_id->pluck('id');
                        $category_count = \DB::table('categories')->whereIn('department_id', $departments_id)->whereBetween('created_at', [$end_date, $start_date])->count();

                        $category_data = \DB::table('categories')->select('id')->whereIn('department_id', $departments_id->whereBetween('created_at', [$end_date, $start_date]))->get();
                        $category_data = $category_data->pluck('id');

                        $students_count = \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('ministry_id', $ministries_id)->where('role_id', '3')->whereBetween('users.created_at', [$end_date, $start_date])->count();
                        $teachers_count = \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('ministry_id', $ministries_id)->where('role_id', '2')->whereBetween('users.created_at', [$end_date, $start_date])->count();

                        $courses_count = \App\Models\Course::all()->whereIn('category_id', $category_data)->count()+\App\Models\Bundle::all()->whereIn('category_id', $category_data)->whereBetween('created_at', [$end_date, $start_date])->count();
                    }

                } elseif (isset($ministries_id) && !empty($ministries_id) && isset($department_id) && !empty($department_id)) {
                    $departments_id = \DB::table('departments')->select('id')->where('ministry_id', $ministries_id)->get();
                    $departments_id = $departments_id->pluck('id');
                    $category_count = \DB::table('categories')->whereIn('department_id', $departments_id)->count();

                    $category_data = \DB::table('categories')->select('id')->whereIn('department_id', $departments_id)->get();
                    $category_data = $category_data->pluck('id');

                    $students_count = \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('ministry_id', $ministries_id)->where('department_id', $department_id)->where('role_id', '3')->count();
                    $teachers_count = \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('ministry_id', $ministries_id)->where('department_id', $department_id)->where('role_id', '2')->count();
                    $courses_count = \App\Models\Course::all()->whereIn('category_id', $category_data)->count()+\App\Models\Bundle::all()->whereIn('category_id', $category_data)->count();

                    if (isset($start_date) && !empty($start_date) && isset($end_date) && !empty($end_date)) {
                        $start_date = date('Y-m-d', strtotime($start_date));
                        $end_date = date('Y-m-d', strtotime($end_date));
                        $departments_id = \DB::table('departments')->select('id')->where('ministry_id', $ministries_id)->whereBetween('created_at', [$end_date, $start_date])->get();

                        $departments_id = $departments_id->pluck('id');
                        $category_count = \DB::table('categories')->whereIn('department_id', $departments_id)->whereBetween('created_at', [$end_date, $start_date])->count();

                        $category_data = \DB::table('categories')->select('id')->whereIn('department_id', $departments_id->whereBetween('created_at', [$end_date, $start_date]))->get();
                        $category_data = $category_data->pluck('id');

                        $students_count = \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('ministry_id', $ministries_id)->where('department_id', $department_id)->where('role_id', '3')->whereBetween('users.created_at', [$end_date, $start_date])->count();
                        $teachers_count = \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('ministry_id', $ministries_id)->where('department_id', $department_id)->where('role_id', '2')->whereBetween('users.created_at', [$end_date, $start_date])->count();

                        $courses_count = \App\Models\Course::all()->whereIn('category_id', $category_data)->count()+\App\Models\Bundle::all()->whereIn('category_id', $category_data)->whereBetween('created_at', [$end_date, $start_date])->count();
                    }

                } elseif (isset($department_id) && !empty($department_id)) {

                    $category_count = \DB::table('categories')->whereIn('department_id', $department_id)->count();

                    $category_data = \DB::table('categories')->select('id')->whereIn('department_id', $departments_id)->get();
                    $category_data = $category_data->pluck('id');

                    $students_count = \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('department_id', $department_id)->where('role_id', '3')->count();
                    $teachers_count = \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('department_id', $department_id)->where('role_id', '2')->count();

                    $courses_count = \App\Models\Course::all()->whereIn('category_id', $category_data)->count()+\App\Models\Bundle::all()->whereIn('category_id', $category_data)->count();

                    if (isset($start_date) && !empty($start_date) && isset($end_date) && !empty($end_date)) {
                        $start_date = date('Y-m-d', strtotime($start_date));
                        $end_date = date('Y-m-d', strtotime($end_date));
                        $departments_id = \DB::table('departments')->select('id')->where('ministry_id', $ministries_id)->whereBetween('created_at', [$end_date, $start_date])->get();

                        $departments_id = $departments_id->pluck('id');
                        $category_count = \DB::table('categories')->whereIn('department_id', $departments_id)->whereBetween('created_at', [$end_date, $start_date])->count();

                        $category_data = \DB::table('categories')->select('id')->whereIn('department_id', $departments_id->whereBetween('created_at', [$end_date, $start_date]))->get();
                        $category_data = $category_data->pluck('id');

                        $students_count = \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('department_id', $department_id)->where('role_id', '3')->whereBetween('users.created_at', [$end_date, $start_date])->count();
                        $teachers_count = \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('department_id', $department_id)->where('role_id', '2')->whereBetween('users.created_at', [$end_date, $start_date])->count();

                        $courses_count = \App\Models\Course::all()->whereIn('category_id', $category_data)->count()+\App\Models\Bundle::all()->whereIn('category_id', $category_data)->whereBetween('created_at', [$end_date, $start_date])->count();
                    }
                } else {
                    $students_count = User::role('student')->count();
                    $teachers_count = User::role('teacher')->count();
                    $courses_count = \App\Models\Course::all()->count()+\App\Models\Bundle::all()->count();
                    $category_count = \DB::table('categories')->count();
                }

                $recent_orders = Order::orderBy('created_at', 'desc')->take(10)->get();
                $recent_contacts = Contact::orderBy('created_at', 'desc')->take(10)->get();
            }

            $studentid = auth()->user()->id;
            $departmentid = 0;
            $designation_id = 0;
            $studentdetail = Userdetail::where('user_id', $studentid)->first();

            if ($studentdetail != "") {
                $departmentid = $studentdetail->department_id;
                $designation_id = $studentdetail->designation_id;
            }

            /*For Office Location*/
            $officeLocation = 1;
            $stateId = 0;
            if (isset(auth()->user()->id)) {
                $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
                if (count($user) > 0) {
                    $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id', 'state_id')->get();
                    $officeLocation = $location[0]->parent_office_id;
                    $stateId = $location[0]->state_id;
                }
            }

            if ($officeLocation == 0) {
                /* For Weeks */
                $nextweek = strtotime("+1 week -1 day");
                $enddate = date("Y-m-d", $nextweek);
                $trainings = DB::table("crttrainings")
                    ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                    ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                    ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                    ->join('locations', 'user_details.office_id', '=', 'locations.id')
                    ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id')
                    ->where('crttrainings.department_id', $departmentid)
//                        ->where('crttrainings.training_for', "HQ Office")
                    ->whereIn('crttrainings.training_for', ["HQ Office", "All Office"])
                    ->where('crt_designations.designation_id', $designation_id)
                    ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                    ->whereDate('crttrainings.start_date', '<=', $enddate)
                    ->whereNOTIn('crttrainings.id', function ($query) {
                        $query->select('crt_id')->from('tab_training_status')->where('user_id', auth()->user()->id);
                    })
                    ->get();

                if (count($trainings) == 0) {
                    /* For Month */
                    $nextMonth = strtotime('+1 month');
                    $enddate = date("Y-m-d", $nextMonth);
                    $trainings = DB::table("crttrainings")
                        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                        ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                        ->join('locations', 'user_details.office_id', '=', 'locations.id')
                        ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id')
                        ->where('crttrainings.department_id', $departmentid)
//                        ->where('crttrainings.training_for', "HQ Office")
                        ->whereIn('crttrainings.training_for', ["HQ Office", "All Office"])
                        ->where('crt_designations.designation_id', $designation_id)
                        ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                        ->whereDate('crttrainings.start_date', '<=', $enddate)
                        ->whereNOTIn('crttrainings.id', function ($query) {
                            $query->select('crt_id')->from('tab_training_status')->where('user_id', auth()->user()->id);
                        })
                        ->get();

                    if (count($trainings) == 0) {
                        /* For Quarter */
                        $current_quarter = ceil(date('n') / 3);
                        $enddate = date('Y-m-t', strtotime(date('Y') . '-' . (($current_quarter * 3)) . '-1'));
                        $trainings = DB::table("crttrainings")
                            ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id')
                            ->where('crttrainings.department_id', $departmentid)
//                        ->where('crttrainings.training_for', "HQ Office")
                            ->whereIn('crttrainings.training_for', ["HQ Office", "All Office"])
                            ->where('crt_designations.designation_id', $designation_id)
                            ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                            ->whereDate('crttrainings.start_date', '<=', $enddate)
                            ->whereNOTIn('crttrainings.id', function ($query) {
                                $query->select('crt_id')->from('tab_training_status')->where('user_id', auth()->user()->id);
                            })
                            ->get();
                    }
                }
            } else {
                /* For Weeks */
                $nextweek = strtotime("+1 week -1 day");
                $enddate = date("Y-m-d", $nextweek);
                $all_trainings = DB::table("crttrainings")
                    ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                    ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                    ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                    ->join('locations', 'user_details.office_id', '=', 'locations.id')
                    ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id')
                    ->where('crttrainings.department_id', $departmentid)
                    ->where('crt_designations.designation_id', $designation_id)
                    ->where('crttrainings.training_for', "All Office")
                    ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                    ->whereDate('crttrainings.start_date', '<=', $enddate)
                    ->whereNOTIn('crttrainings.id', function ($query) {
                        $query->select('crt_id')->from('tab_training_status')->where('user_id', auth()->user()->id);
                    })
                    ->distinct()
                    ->get();
                $state_trainings = DB::table("crttrainings")
                    ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                    ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                    ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                    ->join('locations', 'user_details.office_id', '=', 'locations.id')
                    ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id')
                    ->where('crttrainings.department_id', $departmentid)
                    ->where('crt_designations.designation_id', $designation_id)
                    ->where('crttrainings.state_id', $stateId)
                    ->where('crttrainings.training_for', "State Office")
                    ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                    ->whereDate('crttrainings.start_date', '<=', $enddate)
                    ->whereNOTIn('crttrainings.id', function ($query) {
                        $query->select('crt_id')->from('tab_training_status')->where('user_id', auth()->user()->id);
                    })
                    ->distinct()
                    ->get();

                $trainings = collect(array_merge($all_trainings->toArray(), $state_trainings->toArray()));
                if (count($trainings) == 0) {
                    /* For Month */
                    $nextMonth = strtotime('+1 month');
                    $enddate = date("Y-m-d", $nextMonth);
                    $all_trainings = DB::table("crttrainings")
                        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                        ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                        ->join('locations', 'user_details.office_id', '=', 'locations.id')
                        ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id')
                        ->where('crttrainings.department_id', $departmentid)
                        ->where('crt_designations.designation_id', $designation_id)
                        ->where('crttrainings.training_for', "All Office")
                        ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                        ->whereDate('crttrainings.start_date', '<=', $enddate)
                        ->whereNOTIn('crttrainings.id', function ($query) {
                            $query->select('crt_id')->from('tab_training_status')->where('user_id', auth()->user()->id);
                        })
                        ->distinct()
                        ->get();
                    $state_trainings = DB::table("crttrainings")
                        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                        ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                        ->join('locations', 'user_details.office_id', '=', 'locations.id')
                        ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id')
                        ->where('crttrainings.department_id', $departmentid)
                        ->where('crt_designations.designation_id', $designation_id)
                        ->where('crttrainings.state_id', $stateId)
                        ->where('crttrainings.training_for', "State Office")
                        ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                        ->whereDate('crttrainings.start_date', '<=', $enddate)
                        ->whereNOTIn('crttrainings.id', function ($query) {
                            $query->select('crt_id')->from('tab_training_status')->where('user_id', auth()->user()->id);
                        })
                        ->distinct()
                        ->get();

                    $trainings = collect(array_merge($all_trainings->toArray(), $state_trainings->toArray()));
                    if (count($trainings) == 0) {
                        /* For Quarter */
                        $current_quarter = ceil(date('n') / 3);
                        $enddate = date('Y-m-t', strtotime(date('Y') . '-' . (($current_quarter * 3)) . '-1'));
                        $all_trainings = DB::table("crttrainings")
                            ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id')
                            ->where('crttrainings.department_id', $departmentid)
                            ->where('crt_designations.designation_id', $designation_id)
                            ->where('crttrainings.training_for', "All Office")
                            ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                            ->whereDate('crttrainings.start_date', '<=', $enddate)
                            ->whereNOTIn('crttrainings.id', function ($query) {
                                $query->select('crt_id')->from('tab_training_status')->where('user_id', auth()->user()->id);
                            })
                            ->distinct()
                            ->get();
                        $state_trainings = DB::table("crttrainings")
                            ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id')
                            ->where('crttrainings.department_id', $departmentid)
                            ->where('crt_designations.designation_id', $designation_id)
                            ->where('crttrainings.state_id', $stateId)
                            ->where('crttrainings.training_for', "State Office")
                            ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                            ->whereDate('crttrainings.start_date', '<=', $enddate)
                            ->whereNOTIn('crttrainings.id', function ($query) {
                                $query->select('crt_id')->from('tab_training_status')->where('user_id', auth()->user()->id);
                            })
                            ->distinct()
                            ->get();

                        $trainings = collect(array_merge($all_trainings->toArray(), $state_trainings->toArray()));
                    }
                }
            }
            $trainingArr = array();
            $cnt = 0;
            foreach ($trainings as $key => $value) {
                $trArr = array();
                $trArr['id'] = $value->id;
                $trArr['title'] = $value->title;
                $trArr['start_date'] = $value->start_date;
                $trArr['end_date'] = $value->end_date;
                $trArr['lastnominne'] = $value->lastnominne;
                $trArr['address'] = $value->address;
                if ($value->parent_office_id == 0) {
                    $trArr['parent_office_id'] = "Head Office";
                } else {
                    $trArr['parent_office_id'] = "State Office";
                }
                $trainingArr[$cnt] = (object) $trArr;
                $cnt++;
            }
            $trainings = collect($trainingArr);

        }

        //code created by sudhir 20/02/20 //

        //date_default_timezone_set('Asia/Kolkata');
        //$date=date('Y-m-d');

        $departmentid = "";

        if (isset(auth()->user()->id)) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('department_id')->get();
            if (count($user) > 0) {

                $departmentid = $user[0]->department_id;

            }
        }

        $nicfunctionalrole = DB::table("department_role")->where('department_id', $departmentid)->where('status', '1')->select('role_name', 'id')->get();

        $nicdivision = DB::table("organization_departments")->where('department_id', $departmentid)->where('status', '1')->pluck('department_name', 'id')->prepend('All', '');

        $nicstates = States::where('status', '=', 1)->pluck('state', 'id')->prepend('All', '')->get();

        $nicdesignation = DB::table("designations")->where('department_id', $departmentid)->where('status', '1')->pluck('designation', 'id')->prepend('All', '');

        $nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->where('user_details.department_id', $departmentid)->where('active', '=', 1)->pluck('users.first_name', 'users.id')->prepend('All', '');

        $niclivetraining = DB::table("crttrainings")->whereDate('start_date', '<', Carbon::now())->whereDate('end_date', '>', Carbon::now())->where('department_id', $departmentid)->where('training_type', '6')->where('status', '1')->count();

        $niccompletedtraining = DB::table("crttrainings")->wheredate('end_date', '<', Carbon::now())->where('training_type', '6')->where('status', '1')->count();

        $nicupcomingtraining = DB::table("crttrainings")->whereDate('start_date', '>', Carbon::now())->where('training_type', '6')->where('department_id', $departmentid)->where('status', '1')->count();

        $nicliveseminar = DB::table("crttrainings")->whereDate('start_date', '<', Carbon::now())->whereDate('end_date', '>', Carbon::now())->where('department_id', $departmentid)->where('training_type', '5')->where('status', '1')->count();

        $niccompletedseminar = DB::table("crttrainings")->wheredate('end_date', '<', Carbon::now())->where('training_type', '5')->where('status', '1')->count();

        $nicupcomingseminar = DB::table("crttrainings")->whereDate('start_date', '>=', Carbon::now())->where('training_type', '5')->where('department_id', $departmentid)->where('status', '1')->count();

        $nicliveexecutive = DB::table("crttrainings")->whereDate('start_date', '<', Carbon::now())->whereDate('end_date', '>', Carbon::now())->where('department_id', $departmentid)->where('training_type', '3')->where('status', '1')->count();

        $niccompletedexecutive = DB::table("crttrainings")->wheredate('end_date', '<', Carbon::now())->where('training_type', '3')->where('status', '1')->count();

        $nicupcomingexecutive = DB::table("crttrainings")->whereDate('start_date', '>=', Carbon::now())->where('training_type', '3')->where('department_id', $departmentid)->where('status', '1')->count();

        $nicelearncourse = DB::table("courses")->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('courses.published', '1')->where('department_id', $departmentid)->count();

        $livetrainings = DB::table("crttrainings")
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->whereDate('crttrainings.start_date', '<', Carbon::now())
            ->whereDate('crttrainings.end_date', '>', Carbon::now())
            ->where('crttrainings.department_id', $departmentid)

            ->where('crttrainings.status', '1')
            ->get();

        $nicetotaluser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
            ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
            ->select('users.id')
            ->where('users.active', '1')->where('user_details.department_id', $departmentid)->groupBy('users.id')->get();

        $nicetotaluser = count($nicetotaluser);

        $niceactiveuser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
            ->join('certificates', 'users.id', '=', 'certificates.user_id')
            ->where('users.active', '1')->where('user_details.department_id', $departmentid)->groupBy('users.id')->get();

        $niceactiveuser = count($niceactiveuser);

        //$nictopcoursecompleted = DB::table("certificates")->join('courses', 'certificates.course_id', '=', 'courses.id')->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('courses.published','1')->groupBy('certificates.course_id')->limit('10')->count();

        $certificat = DB::table('certificates')->select('course_id')->groupBy('course_id')->where('status', '1')->limit(10)->get();
        $trcourse_ids = array();
        foreach ($certificat as $val) {
            $trcourse_ids[] = $val->course_id;
        }

        $nictopcoursecompleteds = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
            ->join('order_items', 'order_items.item_id', '=', 'courses.id')
            ->select('courses.title', 'courses.id')
            ->groupBy('order_items.item_id')
            ->whereIn('courses.id', $trcourse_ids)
            ->where('course_department.department_id', $departmentid)
            ->where('published', '1')
            ->get();

        $nictopcoursecompleted = count($nictopcoursecompleteds);

        date_default_timezone_set('Asia/Kolkata');
        $currentDate = date('Y-m-d');

        $divisionid = "0";
        $stateid = "0";
        $designationid = "0";
        $userid = "0";

        $startdate = $currentDate;
        $enddate = $currentDate;

        $functionalroleid = "0";

        $nicfunctionalroleArr = DB::table("department_role")->where('department_id', $departmentid)->where('status', '1')->select('role_name', 'id')->get();

        $nicdivisionArr = DB::table("organization_departments")->where('department_id', $departmentid)->where('status', '1')->pluck('department_name', 'id')->prepend('All', '');

        $nicstatesArr = States::where('status', '=', 1)->pluck('state', 'id')->prepend('All', '');

        $nicdesignationArr = DB::table("designations")->where('department_id', $departmentid)->where('status', '1')->pluck('designation', 'id')->prepend('All', '');

        $nicuserArr = User::join('user_details', 'users.id', '=', 'user_details.user_id')->where('user_details.department_id', $departmentid)->where('active', '=', 1)->pluck('users.first_name', 'users.id')->prepend('All', '');

        //For graph process
        $nicgraphuserlist = User::join('user_details', 'users.id', '=', 'user_details.user_id')->where('user_details.department_id', $departmentid)->where('active', '=', 1)->get();

        $nicgraphcategorylist = DB::table("categories")->select('name', 'id')->where('department_id', $departmentid)->where('track_id', '1')->where('status', '1')->groupBy('name')->get();

        $categories_ids = array();
        foreach ($nicgraphcategorylist as $val) {
            $categories_ids[] = $val->id;
        }

        $nicgraphcourselist = DB::table("courses")->select('title', 'id')->whereIn('category_id', $categories_ids)->where('published', '1')->get();

        $courses_ids = array();
        foreach ($nicgraphcourselist as $val) {
            $courses_ids[] = $val->id;
        }

        $user_ids = array();
        foreach ($nicgraphuserlist as $val) {
            $user_ids[] = $val->id;
        }
        //echo "completed<br><br>";
        foreach ($nicgraphcategorylist as $val) {
            $nicgraphcourselist = DB::table("courses")
                ->join('certificates', 'courses.id', '=', 'certificates.course_id')
                ->select('courses.title', 'courses.id', DB::raw("count(certificates.course_id) as count"))
                ->where('courses.category_id', $val->id)
                ->where('courses.published', '1')
                ->get();
            $cat = $val->name;

            foreach ($nicgraphcourselist as $course) {
                //echo $cat."==>".$course->count."<br><br>";
            }
        }
//die();
        //echo "Not started<br><br>";
        foreach ($nicgraphcategorylist as $val) {
            $nicgraphcourselist = DB::table("courses")
                ->join('chapter_students', 'courses.id', '=', 'chapter_students.course_id')
                ->select('courses.title', 'courses.id', DB::raw("count(chapter_students.course_id) as count"))
                ->where('courses.category_id', $val->id)
                ->where('courses.published', '1')
                ->get();
            $cat = $val->name;

            foreach ($nicgraphcourselist as $course) {
                //echo $cat."==>".DB::table("chapter_students")->where('course_id',$course->id)->select(DB::raw("count(chapter_students.course_id)"))->count();echo "<br><br>";
            }
        }

        $graphcertificat = DB::table('certificates')->select(DB::raw("count(course_id) as count"))->whereIn('course_id', $courses_ids)->whereIn('user_id', $user_ids)->groupBy('course_id')->where('status', '1')->count();

        //dd();

        $catlist = json_encode($nicgraphcategorylist);

        $completed = array();
        $completed_count = array();

        $completedcourse = DB::table('categories')->join('courses', 'categories.id', '=', 'courses.category_id')->leftjoin('certificates', 'courses.id', '=', 'certificates.course_id')->select(DB::raw("count(certificates.course_id) as count"), 'categories.name as name')->groupBy('categories.id')->get();

        foreach ($completedcourse as $cgd) {
            $completed[] = '"' . $cgd->name . '"';
            $completed_count[] = $cgd->count;
        }

        $course_progress_completed = '[' . implode(",", $completed) . ']';
        $course_progress_completed_count = '[' . implode(",", $completed_count) . ']';

        $completedprocess = DB::table('categories')
            ->join('courses', 'categories.id', '=', 'courses.category_id')
            ->join('chapter_students', 'courses.id', '=', 'chapter_students.course_id')
        //->leftjoin('certificates', 'courses.id', '=', 'certificates.course_id')
            ->join('order_items', 'order_items.item_id', '=', 'courses.id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->select(DB::raw("count(chapter_students.course_id) as count"), 'categories.name as name')
            ->where('chapter_students.c_status', '1')
            ->groupBy('categories.id', 'courses.id', 'orders.id')
            ->get();
        //dd($completedprocess);

        return view('backend.dashboard', compact('category_count', 'purchased_courses', 'students_count', 'recent_reviews', 'threads', 'purchased_bundles', 'teachers_count', 'courses_count', 'recent_orders', 'recent_contacts', 'pending_orders', 'ministry', 'departments', 'courses_list', 'course_student_count', 'years', 'earning', 'trainings', 'nicfunctionalrole', 'nicdivision', 'nicstates', 'nicdesignation', 'nicuser', 'niclivetraining', 'niccompletedtraining', 'nicupcomingtraining', 'nicliveseminar', 'niccompletedseminar', 'nicupcomingseminar', 'nicliveexecutive', 'niccompletedexecutive', 'nicupcomingexecutive', 'nicelearncourse', 'nicetotaluser', 'niceactiveuser', 'nictopcoursecompleted', 'divisionid', 'stateid', 'designationid', 'userid', 'startdate', 'enddate', 'functionalroleid', 'nicfunctionalroleArr', 'nicdivisionArr', 'nicstatesArr', 'nicdesignationArr', 'nicuserArr', 'livetrainings', 'nictopcoursecompleteds', 'catlist', 'course_progress_completed', 'course_progress_completed_count'));
    }

    public function index2()
    {

        if (auth()->user()->isAdmin()) {
            return redirect('/user/superadmin-dashboard');
        } else {
            $id = auth()->user()->id;
            $dgcount = DB::table('user_details')
                ->join('designations', 'designations.id', '=', 'user_details.designation_id')
                ->where('user_details.user_id', $id)->where('designations.parent_designation_id', '0')
                ->count();
            if ($dgcount > 0) {
                $departmentid = "";
                if (isset(auth()->user()->id)) {
                    $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('department_id')->get();
                    if (count($user) > 0) {

                        $departmentid = $user[0]->department_id;

                    }
                }
                $dgdashboarddata = DB::table("training_details")->first();
             

                $nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')
                    ->join('emp_user_function', 'emp_user_function.empcode', '=', 'users.emp_code')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->where('user_details.department_id', $departmentid)
                    ->where('active', '=', 1)
                    ->select('users.first_name', 'users.last_name', 'users.emp_code', 'users.id', 'locations.state_id', 'user_details.designation_id', 'user_details.organisationaldept_role', 'user_details.organisationaldept_id', 'user_details.office_id', 'emp_user_function.function_as_id')
                    ->groupby('emp_user_function.empcode')
                    ->orderBy('users.emp_code', 'asc')->get();

                $nichquser = User::join('user_details', 'users.id', '=', 'user_details.user_id')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->join('emp_user_function', 'emp_user_function.empcode', '=', 'users.emp_code')
                    ->join('designations', 'designations.id', '=', 'user_details.designation_id')
                    ->join('states', 'states.id', '=', 'locations.state_id')
                    ->where('user_details.department_id', $departmentid)
                    ->where('active', '=', 1)
                    ->where('states.id', '=', 44)
                    ->where('locations.parent_office_id', '=', 0)
                    ->where('designations.parent_designation_id', '!=', 0)
                    ->select('users.first_name', 'users.last_name', 'users.emp_code', 'users.id', 'locations.state_id', 'user_details.designation_id', 'emp_user_function.function_as_id', 'organisationaldept_role', 'user_details.organisationaldept_id', 'user_details.office_id', 'user_details.id')
                    ->orderBy('users.emp_code', 'asc')
                    ->groupby('user_details.user_id')
                    ->get();

                $hqnicfunctionalrole = DB::table("functional_role")->select('role_name', 'function_id as id')
                    ->groupby('function_id')->orderBy('role_name', 'asc')->get();

                $hqnicdivision = DB::table("organization_departments")->where('status', '1')->select('department_name', 'id')->get();

                $hqnicdesignation = DB::table("designations")->where('status', '1')->select('designation', 'id')->get();

                $nicstates = States::where('status', '=', 1)->select('state', 'id')->orderBy('state', 'asc')->get();

                $nicfunctionalrole = DB::table("functional_role")->select('role_name', 'function_id as id')
                    ->groupby('function_id')->orderBy('role_name', 'asc')->get();

                $nicdivision = DB::table("organization_departments")->where('status', '1')->select('department_name', 'id')->orderBy('department_name', 'asc')->get();

                $nicdesignation = DB::table("designations")->where('status', '1')->select('designation', 'id')->get();

                $snicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id', $departmentid)->where('active', '=', 1)->select('users.first_name', 'users.last_name', 'users.emp_code', 'users.id', 'locations.state_id', 'user_details.designation_id', 'user_details.organisationaldept_role', 'user_details.organisationaldept_id', 'user_details.office_id')->where('locations.parent_office_id', '!=', 0)->orderBy('users.emp_code', 'asc')->get();

                date_default_timezone_set('Asia/Kolkata');

                $currentDate = date('Y');
                $startdate = $currentDate;
                $enddate = $currentDate;

                $snicstates = States::where('status', '=', 1)

                    ->select('state', 'id')
                    ->orderBy('state', 'ASC')
                    ->get();

                $snicfunctionalrole = DB::table("department_role")

                    ->where('status', '1')
                    ->select('role_name', 'id')
                    ->get();

                $snicdivision = DB::table("organization_departments")

                    ->where('status', '1')
                    ->select('department_name', 'id')
                    ->orderBy('department_name', 'ASC')
                    ->get();

                $snicdesignation = DB::table("designations")

                    ->where('status', '1')
                    ->select('designation', 'id')->get();

                $livetrainingrole = 0;

                $niclivecoursesrole = 0;
                $niclivecourses = 0;
                $niclivetraining = 0;
                $nicliveexecutive = 0;
                $nicliveseminar = 0;
                $coursescount = DB::table("courses")->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('course_department.department_id', $departmentid)->where('courses.published', '1')->count();

                $nicetotaluser = DB::table("user_details_2022")->count();
				$nicetotaluser=3944;

                $niceactiveuser = DB::select("SELECT count(*) as tot FROM `user_details_2022` where (mdp_courses_compl + tdp_courses_compl) >=1");
                $niceactiveuser = $niceactiveuser[0]->tot;
                $niceactiveuser = 1052;

                $nictopcoursecompleted = 10;
                $nictopperformer = 10;

               $coursesarray = DB::table("courses")->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('course_department.department_id', $departmentid)->where('courses.published', '1')->groupby('courses.id')->pluck('courses.id')->toArray();

                // $coursesaccess = DB::table("order_items")
                //     ->join('orders', 'orders.id', '=', 'order_items.order_id')
                //     ->whereIn('item_id', $coursesarray)
                //     ->whereIn('user_id', $nicuser)
                //     ->groupBy('item_id')->pluck('item_id');
                // $coursesaccessedby = count($coursesaccess);
$coursesaccessedby=0;
                $totalnicheareacat = DB::table("sub_categories")->where('niche_area', 1)->where('status', 1)->pluck('id')->toArray();

                $totalnicheareauserlist = DB::table("courses")->whereIn('sub_cat_id', $totalnicheareacat)->where('published', '1')->pluck('id')->toArray();

                $niccompletedexecutive = 0;
                $executivebrifing = 0;
                $nictotalexecutive = 0;
                $niconlineexecutive = 0;
                $nicclassroomexecutive = 0;
                $nictotalseminar = 0;
                $niccompletedseminar = 0;
                $nicupcomingseminar = 0;
                $nicupcomingexecutive = 0;

                $seminarcount = $niccompletedseminar + $nicupcomingseminar;
                $niconlineseminar = 0;
                $nicclassroomseminar = 0;

                $niclivetraininghq = 0;
                $nicliveseminarhq = 0;
                $nicliveexecutivehq = 0;

                $coursescounthq = DB::table("courses")->join('course_department', 'course_department.course_id', '=', 'courses.id')
                    ->where('course_department.department_id', $departmentid)->where('courses.published', '1')->count();

                $nicetotaluserhq = count($nichquser);

                $niceactiveuserhq = DB::select("SELECT count(*) as tot FROM `user_details_2021` where (mdp_courses_compl + tdp_courses_compl) >=1 and state_id=44");

                $niceactiveuserhq = $niceactiveuserhq[0]->tot;

                $niceactiveuserhq = 81;

                $nictopcoursecompletedhq = 10;

                $nictopperformerhq = 10;

                $nictotalexecutivehq = 0;
                $executivebrifinghq = 0;
                $niccompletedexecutivehq = 0;
                $nicupcomingexecutivehq = 0;
                $niconlineexecutivehq = 0;
                $nicclassroomexecutivehq = 0;
                $nictotalseminarhq = 0;
                $seminarcounthq = 0;
                $niccompletedseminarhq = 0;
                $nicupcomingseminarhq = 0;
                $niconlineseminarhq = 0;
                $nicclassroomseminarhq = 0;

                $niclivecrttrainingbystate = 0;

                $nicliveexcutivetrainingbystate = 0;

                $nicliveseminartrainingbystate = 0;

                $coursescountstate = DB::table("courses")->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('course_department.department_id', $departmentid)->where('courses.published', '1')->count();

                $nicetotaluserstate = DB::select("SELECT count(*) as tot FROM `user_details_2021` where state_id !=44");
                $nicetotaluserstate = $nicetotaluserstate[0]->tot;

                $niceactiveuserstate = DB::select("SELECT count(*) as tot FROM `user_details_2021` where (mdp_courses_compl + tdp_courses_compl) >=1 and state_id !=44");
                $niceactiveuserstate = $niceactiveuserstate[0]->tot;
                $niceactiveuserstate = 332;
                $nictopperformerstate = 10;

                $nicexecutivebystate = 0;
                $niccompletedexecutivebystate = 0;
                $nicupcomingexecutivebystate = 0;
                $niconlineexcutivetrainingbystate = 0;
                $nicclassroomexcutivetrainingbystate = 0;

                $nicseminarbystate = 0;
                $niccompletedseminarbystate = 0;
                $nicupcomingseminarbystate = 0;
                $niconlineseminartrainingbystate = 0;
                $nicclassroomseminartrainingbystate = 0;

                $years = \DB::table('years')->where('department_id', $departmentid)->where('status', 1)->where('current_year', 1)->first();
                $allyears = \DB::table('years')->where('department_id', $departmentid)->where('status', 1)->orderBy('year', 'desc')->get();

                $nichecategory = DB::table("categories")
                    ->join('sub_categories', 'categories.id', '=', 'sub_categories.cat_id')
                    ->where('sub_categories.niche_area', '1')
                    ->pluck('categories.id')
                    ->toArray();

                $currenthour = date_format(Carbon::now(), "H");
                $totalpanwebinars = DB::table("webinar_speakers_tbl")
                    ->select('present_date', 'present_by', 'desg_desc', 'emp_code', 'email_id', 'Subject')
				//	->whereYear('present_date',$currentDate)
					->whereDate('present_date', '<=', Carbon::now())
                    ->count();
                if ($currenthour >= 14) {
                    $upcomingpanwebinars = DB::table("webinar_speakers_tbl")
                        ->select('present_date', 'present_by', 'desg_desc', 'emp_code', 'email_id', 'Subject')
                        ->whereDate('present_date', '>', Carbon::now())
                        ->count();
                } else {
                    $upcomingpanwebinars = DB::table("webinar_speakers_tbl")
                        ->select('present_date', 'present_by', 'desg_desc', 'emp_code', 'email_id', 'Subject')
						->whereYear('present_date',$currentDate)
                        ->whereDate('present_date', '>=', Carbon::now())
                        ->count();
                }
                if ($currenthour >= 14) {
                    $presentedpanwebinars = DB::table("webinar_speakers_tbl")
                        ->select('present_date', 'present_by', 'desg_desc', 'emp_code', 'email_id', 'Subject')
						->whereYear('present_date',$currentDate)
                        ->whereDate('present_date', '<', Carbon::now()->addDays(1))
                        ->count();
                } else {
                    $presentedpanwebinars = DB::table("webinar_speakers_tbl")
                        ->select('present_date', 'present_by', 'desg_desc', 'emp_code', 'email_id', 'Subject')
                        ->whereDate('present_date', '<', Carbon::now())
						->whereYear('present_date',$currentDate)
                        ->count();
                }

                $totalstatewebinars = DB::table("webinar_speakers_tbl")
                    ->join('digital_user_details', 'webinar_speakers_tbl.emp_code', '=', 'digital_user_details.empcode')
                    ->where('state', '!=', 'delhi')
                    ->select('present_date', 'present_by', 'desg_desc', 'emp_code', 'email_id', 'Subject')
                    ->count();
                if ($currenthour >= 14) {
                    $presentedstatewebinars = DB::table("webinar_speakers_tbl")
                        ->join('digital_user_details', 'webinar_speakers_tbl.emp_code', '=', 'digital_user_details.empcode')
                        ->select('present_date', 'present_by', 'desg_desc', 'emp_code', 'email_id', 'Subject')
                        ->whereDate('present_date', '<', Carbon::now()->addDays(1))

                        ->where('state', '!=', 'delhi')
                        ->count();
                } else {
                    $presentedstatewebinars = DB::table("webinar_speakers_tbl")
                        ->join('digital_user_details', 'webinar_speakers_tbl.emp_code', '=', 'digital_user_details.empcode')
                        ->select('present_date', 'present_by', 'desg_desc', 'emp_code', 'email_id', 'Subject')
                        ->whereDate('present_date', '<', Carbon::now())
                        ->where('state', '!=', 'delhi')
                        ->count();
                }
                if ($currenthour >= 14) {
                    $upcomingstatewebinars = DB::table("webinar_speakers_tbl")
                        ->join('digital_user_details', 'webinar_speakers_tbl.emp_code', '=', 'digital_user_details.empcode')
                        ->select('present_date', 'present_by', 'desg_desc', 'emp_code', 'email_id', 'Subject')
                        ->whereDate('present_date', '>', Carbon::now())
                        ->where('state', '!=', 'delhi')
                        ->count();
                } else {
                    $upcomingstatewebinars = DB::table("webinar_speakers_tbl")
                        ->join('digital_user_details', 'webinar_speakers_tbl.emp_code', '=', 'digital_user_details.empcode')
                        ->select('present_date', 'present_by', 'desg_desc', 'emp_code', 'email_id', 'Subject')
                        ->whereDate('present_date', '>=', Carbon::now())
                        ->where('state', '!=', 'delhi')
                        ->count();
                }

                $totalhqwebinars = DB::table("webinar_speakers_tbl")
                    ->join('digital_user_details', 'webinar_speakers_tbl.emp_code', '=', 'digital_user_details.empcode')
                    ->where('place_of_posting', '!=', 'NCT of Delhi')
                    ->where('state', '=', 'delhi')
                    ->select('present_date', 'present_by', 'desg_desc', 'emp_code', 'email_id', 'Subject')
                    ->orderBy('present_date', 'desc')->count();

                if ($currenthour >= 14) {
                    $presentedhqwebinars = DB::table("webinar_speakers_tbl")
                        ->join('digital_user_details', 'webinar_speakers_tbl.emp_code', '=', 'digital_user_details.empcode')
                        ->select('present_date', 'present_by', 'desg_desc', 'emp_code', 'email_id', 'Subject')
                        ->whereDate('present_date', '<', Carbon::now()->addDays(1))
                        ->where('place_of_posting', '!=', 'NCT of Delhi')
                        ->where('state', '=', 'delhi')
                        ->orderBy('present_date', 'desc')->count();
                } else {
                    $presentedhqwebinars = DB::table("webinar_speakers_tbl")
                        ->join('digital_user_details', 'webinar_speakers_tbl.emp_code', '=', 'digital_user_details.empcode')
                        ->select('present_date', 'present_by', 'desg_desc', 'emp_code', 'email_id', 'Subject')
                        ->whereDate('present_date', '<', Carbon::now())
                        ->where('place_of_posting', '!=', 'NCT of Delhi')
                        ->where('state', '=', 'delhi')
                        ->orderBy('present_date', 'desc')
                        ->count();
                }
                if ($currenthour >= 14) {
                    $upcominghqwebinars = DB::table("webinar_speakers_tbl")
                        ->join('digital_user_details', 'webinar_speakers_tbl.emp_code', '=', 'digital_user_details.empcode')
                        ->select('present_date', 'present_by', 'desg_desc', 'emp_code', 'email_id', 'Subject')
                        ->whereDate('present_date', '>', Carbon::now())
                        ->where('place_of_posting', '!=', 'NCT of Delhi')
                        ->where('state', '=', 'delhi')
                        ->orderBy('present_date', 'asc')
                        ->count();
                } else {
                    $upcominghqwebinars = DB::table("webinar_speakers_tbl")
                        ->join('digital_user_details', 'webinar_speakers_tbl.emp_code', '=', 'digital_user_details.empcode')
                        ->select('present_date', 'present_by', 'desg_desc', 'emp_code', 'email_id', 'Subject')
                        ->whereDate('present_date', '>=', Carbon::now())
                        ->where('place_of_posting', '!=', 'NCT of Delhi')
                        ->where('state', '=', 'delhi')
                        ->orderBy('present_date', 'asc')
                        ->count();
                }

                $tracks = DB::table("tracks")->where('department_id', $departmentid)->where('status', '1')->where('published', '1')->get();
                $functionalroleid = "";
                $divisionid = "";
                $stateid = "";
                $designationid = "";
                $userid = "";

                $sfunctionalroleid = "";
                $sdivisionid = "";
                $sstateid = "";
                $sdesignationid = "";
                $suserid = "";

                $ffunctionalroleid = "";
                $fstartdate = $currentDate;
                $fenddate = $currentDate;

                $sstartdate = $currentDate;
                $senddate = $currentDate;

                $trainingyears = DB::table('crttrainings')
                    ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                    ->selectRaw('YEAR(crttrainings.start_date) as year')
                    ->groupBy(DB::raw('YEAR(crttrainings.start_date)'))->get();
                $states = DB::table("states")->select('states.id', 'states.state')->get();

                $statedesigcount = DB::table("user_details_2021")->select('state_name')->groupBy('state_name')->get();
                $statedesigcount = $statedesigcount->count();

                return view('backend.newdashboard', compact('dgdashboarddata','statedesigcount', 'states', 'trainingyears', 'nicfunctionalrole', 'nicstates', 'nicdesignation', 'nicuser', 'nicdivision', 'snicfunctionalrole',

                    'hqnicfunctionalrole', 'hqnicdesignation', 'hqnicdivision',

                    'snicstates', 'snicdesignation', 'snicuser', 'snicdivision', 'executivebrifing', 'seminarcount', 'niclivetraining', 'nicliveseminar', 'nicliveexecutive',  'nicetotaluser', 'niceactiveuser', 'nictopcoursecompleted', 'niccompletedexecutive', 'nicupcomingexecutive', 'niccompletedseminar', 'nicupcomingseminar', 'nicseminarbystate', 'niccompletedseminarbystate', 'nicupcomingseminarbystate', 'nicexecutivebystate', 'niccompletedexecutivebystate', 'nicupcomingexecutivebystate', 'niclivecrttrainingbystate', 'nicliveseminartrainingbystate', 'nicliveexcutivetrainingbystate', 'nicetotaluserstate', 'niceactiveuserstate', 'startdate', 'enddate', 'tracks', 'functionalroleid', 'divisionid', 'stateid', 'designationid', 'userid', 'sfunctionalroleid', 'sdivisionid', 'sstateid', 'sdesignationid', 'suserid', 'sstartdate', 'senddate', 'ffunctionalroleid', 'fstartdate', 'fenddate', 'nicupcomingseminarhq', 'niccompletedseminarhq', 'nicupcomingexecutivehq', 'niccompletedexecutivehq', 'nictopcoursecompletedhq', 'niceactiveuserhq', 'nicetotaluserhq',   'nicliveexecutivehq', 'nicliveseminarhq', 'niclivetraininghq', 'seminarcounthq', 'executivebrifinghq', 'niclivecoursesrole', 'coursescounthq', 'nictopperformer', 'nictopperformerstate', 'nictopperformerhq', 'nictotalseminarhq', 'nictotalexecutivehq',  'niconlineseminarhq', 'niconlineexecutivehq', 'nicclassroomseminarhq', 'nicclassroomexecutivehq', 'niconlineseminar', 'niconlineexecutive',  'niconlineseminartrainingbystate', 'niconlineexcutivetrainingbystate', 'nicclassroomseminartrainingbystate', 'nicclassroomexcutivetrainingbystate', 'nictotalexecutive', 'niconlineexecutive', 'nicclassroomexecutive', 'nictotalseminar', 'niconlineseminar', 'nicclassroomseminar',  'coursesaccessedby', 'nichquser', 'coursescountstate', 'years', 'allyears', 'totalpanwebinars', 'upcomingpanwebinars', 'presentedpanwebinars', 'totalstatewebinars', 'presentedstatewebinars', 'upcomingstatewebinars', 'totalhqwebinars', 'presentedhqwebinars', 'upcominghqwebinars'));
            } else {
                abort("404");
            }
	}
	}

    public function tdpCourseShow()
    {
        $track_id=base64_encode(1);
        
        return view('backend.tdpcourses',compact('track_id'));
         
	}
    public function mdpCourseShow()
    {
        $track_id=base64_encode(2);
        return view('backend.mdpcourses',compact('track_id'));
         
	}




    public function searchDashboard(Request $request)
    {
        

        $purchased_courses = NULL;
        $students_count = NULL;
        $recent_reviews = NULL;
        $threads = NULL;
        $teachers_count = NULL;
        $courses_count = NULL;
        $pending_orders = NULL;
        $recent_orders = NULL;
        $recent_contacts = NULL;
        $purchased_bundles = NULL;
        $category_count = NULL;
        $departments=NULL;
        $ministry=NULL;
        $courses_list=NULL;
        $course_student_count=NULL;
        $earning=NULL;
        $years=NULL;

       



        if (\Auth::check()) {

            $purchased_courses = auth()->user()->purchasedCourses();
            $purchased_bundles = auth()->user()->purchasedBundles();
            $pending_orders = auth()->user()->pendingOrders();

            if(auth()->user()->hasRole('teacher')){
                //IF logged in user is teacher
                $students_count = Course::whereHas('teachers', function ($query) {
                    $query->where('user_id', '=', auth()->user()->id);
                })
                    ->withCount('students')
                    ->get()
                    ->sum('students_count');


                $courses_id = auth()->user()->courses()->has('reviews')->pluck('id')->toArray();
                $recent_reviews = Review::where('reviewable_type','=','App\Models\Course')
                    ->whereIn('reviewable_id',$courses_id)
                    ->orderBy('created_at', 'desc')
                    ->take(10)
                    ->get();



                $unreadThreads = [];
                $threads = [];
                if(auth()->user()->threads){
                    foreach(auth()->user()->threads as $item){
                        if($item->unreadMessagesCount > 0){
                            $unreadThreads[] = $item;
                        }else{
                            $threads[] = $item;
                        }
                    }
                    $threads = Collection::make(array_merge($unreadThreads,$threads))->take(10) ;

                }

            }elseif(auth()->user()->hasRole('administrator')){

                $ministries_id = Input::get('ministries_id');
                $department_id = Input::get('department_id');
                $start_date = Input::get('start_date');
                $end_date = Input::get('end_date');


                $ministry = \DB::table('ministry')->select('*')->get();
                $departments = \DB::table('departments')->select('*')->get();
                $courses_lists = \DB::table('categories')->select('name')->orderBy('id','ASC')->get();
                $courses_list = $courses_lists->pluck('name');
                $course_student = \DB::table('categories')->leftJoin('courses', 'categories.id', '=', 'courses.category_id')->leftJoin('chapter_students', 'chapter_students.course_id', '=', 'courses.id')->select( \DB::raw("count(chapter_students.course_id) as count"))->groupBy('chapter_students.course_id')->groupBy('categories.id')->orderBy('categories.id','ASC')->get();
                $course_student_count = $course_student->pluck('count');

                
                //echo $course_student_count;
                $order_by_years = \DB::table('orders')->select( \DB::raw(" SUM(amount) as total_earn"), \DB::raw('YEAR(created_at) year'))->groupBy('year')->get();
                //echo '<pre>';print_r($order_by_years);echo '</pre>';
                $years = $order_by_years->pluck('year');
                $earning = $order_by_years->pluck('total_earn');
                if(isset($ministries_id) && !empty($ministries_id))
                {
                    $departments_id = \DB::table('departments')->select('id')->where('ministry_id',$ministries_id)->get();
                    $departments_id = $departments_id->pluck('id');
                    $category_count = \DB::table('categories')->whereIn('department_id', $departments_id)->count();

                    $category_data = \DB::table('categories')->select('id')->whereIn('department_id', $departments_id)->get();
                    $category_data = $category_data->pluck('id');

                     $students_count =  \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('ministry_id', $ministries_id)->where('role_id', '3')->count();
                    $teachers_count =  \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('ministry_id', $ministries_id)->where('role_id', '2')->count();

                    $courses_count = \App\Models\Course::all()->whereIn('category_id', $category_data)->count() + \App\Models\Bundle::all()->whereIn('category_id', $category_data)->count();

                    if(isset($start_date) && !empty($start_date) && isset($end_date) && !empty($end_date))
                    {
                        $start_date=date('Y-m-d', strtotime($start_date));
                        $end_date=date('Y-m-d', strtotime($end_date));
                        $departments_id = \DB::table('departments')->select('id')->where('ministry_id',$ministries_id)->whereBetween('created_at', [$end_date, $start_date])->get();

                        $departments_id = $departments_id->pluck('id');
                        $category_count = \DB::table('categories')->whereIn('department_id', $departments_id)->whereBetween('created_at', [$end_date, $start_date])->count();

                        $category_data = \DB::table('categories')->select('id')->whereIn('department_id', $departments_id->whereBetween('created_at', [$end_date, $start_date]))->get();
                        $category_data = $category_data->pluck('id');

                         $students_count =  \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('ministry_id', $ministries_id)->where('role_id', '3')->whereBetween('users.created_at', [$end_date, $start_date])->count();
                        $teachers_count =  \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('ministry_id', $ministries_id)->where('role_id', '2')->whereBetween('users.created_at', [$end_date, $start_date])->count();

                        $courses_count = \App\Models\Course::all()->whereIn('category_id', $category_data)->count() + \App\Models\Bundle::all()->whereIn('category_id', $category_data)->whereBetween('created_at', [$end_date, $start_date])->count();
                    }

                }
                elseif(isset($ministries_id) && !empty($ministries_id) && isset($department_id) && !empty($department_id))
                {
                    $departments_id = \DB::table('departments')->select('id')->where('ministry_id',$ministries_id)->get();
                    $departments_id = $departments_id->pluck('id');
                    $category_count = \DB::table('categories')->whereIn('department_id', $departments_id)->count();

                    $category_data = \DB::table('categories')->select('id')->whereIn('department_id', $departments_id)->get();
                    $category_data = $category_data->pluck('id');

                    $students_count =  \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('ministry_id', $ministries_id)->where('department_id', $department_id)->where('role_id', '3')->count();
                    $teachers_count =  \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('ministry_id', $ministries_id)->where('department_id', $department_id)->where('role_id', '2')->count();
                    $courses_count = \App\Models\Course::all()->whereIn('category_id', $category_data)->count() + \App\Models\Bundle::all()->whereIn('category_id', $category_data)->count();

                    if(isset($start_date) && !empty($start_date) && isset($end_date) && !empty($end_date))
                    {
                        $start_date=date('Y-m-d', strtotime($start_date));
                        $end_date=date('Y-m-d', strtotime($end_date));
                        $departments_id = \DB::table('departments')->select('id')->where('ministry_id',$ministries_id)->whereBetween('created_at', [$end_date, $start_date])->get();

                        $departments_id = $departments_id->pluck('id');
                        $category_count = \DB::table('categories')->whereIn('department_id', $departments_id)->whereBetween('created_at', [$end_date, $start_date])->count();

                        $category_data = \DB::table('categories')->select('id')->whereIn('department_id', $departments_id->whereBetween('created_at', [$end_date, $start_date]))->get();
                        $category_data = $category_data->pluck('id');

                         $students_count =  \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('ministry_id', $ministries_id)->where('department_id', $department_id)->where('role_id', '3')->whereBetween('users.created_at', [$end_date, $start_date])->count();
                        $teachers_count =  \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('ministry_id', $ministries_id)->where('department_id', $department_id)->where('role_id', '2')->whereBetween('users.created_at', [$end_date, $start_date])->count();

                        $courses_count = \App\Models\Course::all()->whereIn('category_id', $category_data)->count() + \App\Models\Bundle::all()->whereIn('category_id', $category_data)->whereBetween('created_at', [$end_date, $start_date])->count();
                    }

                }
                elseif(isset($department_id) && !empty($department_id))
                {
                    
                    $category_count = \DB::table('categories')->whereIn('department_id', $department_id)->count();

                    $category_data = \DB::table('categories')->select('id')->whereIn('department_id', $departments_id)->get();
                    $category_data = $category_data->pluck('id');

                    $students_count =  \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('department_id', $department_id)->where('role_id', '3')->count();
                    $teachers_count =  \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('department_id', $department_id)->where('role_id', '2')->count();

                    $courses_count = \App\Models\Course::all()->whereIn('category_id', $category_data)->count() + \App\Models\Bundle::all()->whereIn('category_id', $category_data)->count();

                    if(isset($start_date) && !empty($start_date) && isset($end_date) && !empty($end_date))
                    {
                        $start_date=date('Y-m-d', strtotime($start_date));
                        $end_date=date('Y-m-d', strtotime($end_date));
                        $departments_id = \DB::table('departments')->select('id')->where('ministry_id',$ministries_id)->whereBetween('created_at', [$end_date, $start_date])->get();

                        $departments_id = $departments_id->pluck('id');
                        $category_count = \DB::table('categories')->whereIn('department_id', $departments_id)->whereBetween('created_at', [$end_date, $start_date])->count();

                        $category_data = \DB::table('categories')->select('id')->whereIn('department_id', $departments_id->whereBetween('created_at', [$end_date, $start_date]))->get();
                        $category_data = $category_data->pluck('id');

                         $students_count =  \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('department_id', $department_id)->where('role_id', '3')->whereBetween('users.created_at', [$end_date, $start_date])->count();
                        $teachers_count =  \DB::table('users')->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')->leftJoin('user_details', 'user_details.user_id', '=', 'users.id')->where('department_id', $department_id)->where('role_id', '2')->whereBetween('users.created_at', [$end_date, $start_date])->count();

                        $courses_count = \App\Models\Course::all()->whereIn('category_id', $category_data)->count() + \App\Models\Bundle::all()->whereIn('category_id', $category_data)->whereBetween('created_at', [$end_date, $start_date])->count();
                    }
                }
                else
                {
                    $students_count = User::role('student')->count();
                    $teachers_count = User::role('teacher')->count();
                    $courses_count = \App\Models\Course::all()->count() + \App\Models\Bundle::all()->count();
                    $category_count = \DB::table('categories')->count();
                }
                

                $recent_orders = Order::orderBy('created_at','desc')->take(10)->get();
                $recent_contacts = Contact::orderBy('created_at','desc')->take(10)->get();
            }
            
            $studentid = auth()->user()->id;
            $departmentid = 0;
            $designation_id =  0;
            $studentdetail  = Userdetail::where('user_id', $studentid)->first();

            if($studentdetail != ""){
            $departmentid =  $studentdetail->department_id;
            $designation_id =  $studentdetail->designation_id;  
            }
            
            
           
            /*For Office Location*/
        $officeLocation = 1;
        $stateId = 0;
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('office_id')->get();
            if(count($user) > 0){
                $location = DB::table('locations')->where('id',$user[0]->office_id)->select('parent_office_id','state_id')->get();
                $officeLocation = $location[0]->parent_office_id;
                $stateId = $location[0]->state_id;
            }
        }
        
        if($officeLocation == 0){
                /* For Weeks */
            $nextweek = strtotime("+1 week -1 day"); 
                $enddate = date("Y-m-d", $nextweek);
                $trainings = DB::table("crttrainings")
                ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                ->select('crttrainings.id','crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id')
                ->where('crttrainings.department_id', $departmentid)
//                        ->where('crttrainings.training_for', "HQ Office")
                ->whereIn('crttrainings.training_for', ["HQ Office", "All Office"])
                ->where('crt_designations.designation_id', $designation_id)
                        ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                        ->whereDate('crttrainings.start_date', '<=', $enddate)
                        ->whereNOTIn('crttrainings.id', function($query) {
                                    $query->select('crt_id')->from('tab_training_status')->where('user_id', auth()->user()->id);
                                })
                        ->get();
           
                if (count($trainings) == 0) {
                    /* For Month */
                    $nextMonth = strtotime('+1 month');
                    $enddate = date("Y-m-d", $nextMonth);
            $trainings = DB::table("crttrainings")
                        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                    ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                    ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                    ->join('locations', 'user_details.office_id', '=', 'locations.id')
                    ->select('crttrainings.id','crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id')
                        ->where('crttrainings.department_id', $departmentid)
//                        ->where('crttrainings.training_for', "HQ Office")
                    ->whereIn('crttrainings.training_for', ["HQ Office", "All Office"])
                        ->where('crt_designations.designation_id', $designation_id)
                        ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                        ->whereDate('crttrainings.start_date', '<=', $enddate)
                            ->whereNOTIn('crttrainings.id', function($query) {
                                        $query->select('crt_id')->from('tab_training_status')->where('user_id', auth()->user()->id);
                                    })
                            ->get();

                    if (count($trainings) == 0) {
                        /* For Quarter */
                        $current_quarter = ceil(date('n') / 3);
                        $enddate = date('Y-m-t', strtotime(date('Y') . '-' . (($current_quarter * 3)) . '-1'));
                        $trainings = DB::table("crttrainings")
                        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                        ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                        ->join('locations', 'user_details.office_id', '=', 'locations.id')
                        ->select('crttrainings.id','crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id')
                        ->where('crttrainings.department_id', $departmentid)
//                        ->where('crttrainings.training_for', "HQ Office")
                        ->whereIn('crttrainings.training_for', ["HQ Office", "All Office"])
                        ->where('crt_designations.designation_id', $designation_id)
                                ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                                ->whereDate('crttrainings.start_date', '<=', $enddate)
                                ->whereNOTIn('crttrainings.id', function($query) {
                                            $query->select('crt_id')->from('tab_training_status')->where('user_id', auth()->user()->id);
                                        })
                                ->get();
                    }
                }
            }else  {
                /* For Weeks */
                $nextweek = strtotime("+1 week -1 day");
                $enddate = date("Y-m-d", $nextweek);
                $all_trainings = DB::table("crttrainings")
                        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                        ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                        ->join('locations', 'user_details.office_id', '=', 'locations.id')
                        ->select('crttrainings.id','crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id')
                        ->where('crttrainings.department_id', $departmentid)
                        ->where('crt_designations.designation_id', $designation_id)
                        ->where('crttrainings.training_for', "All Office")
                        ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                        ->whereDate('crttrainings.start_date', '<=', $enddate)
                        ->whereNOTIn('crttrainings.id', function($query) {
                                    $query->select('crt_id')->from('tab_training_status')->where('user_id', auth()->user()->id);
                                })
                        ->distinct()
                        ->get();
                $state_trainings = DB::table("crttrainings")
                        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                        ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                        ->join('locations', 'user_details.office_id', '=', 'locations.id')
                        ->select('crttrainings.id','crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id')
                        ->where('crttrainings.department_id', $departmentid)
                        ->where('crt_designations.designation_id', $designation_id)
                        ->where('crttrainings.state_id', $stateId)
                        ->where('crttrainings.training_for', "State Office")
                        ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                        ->whereDate('crttrainings.start_date', '<=', $enddate)
                        ->whereNOTIn('crttrainings.id', function($query) {
                                    $query->select('crt_id')->from('tab_training_status')->where('user_id', auth()->user()->id);
                                })
                        ->distinct()
                        ->get();
                           
                $trainings = collect(array_merge($all_trainings->toArray(), $state_trainings->toArray()));
                if (count($trainings) == 0) {
                    /* For Month */
                $nextMonth = strtotime('+1 month');
                    $enddate = date("Y-m-d", $nextMonth);
                    $all_trainings = DB::table("crttrainings")
                        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->select('crttrainings.id','crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id')
                        ->where('crttrainings.department_id', $departmentid)
                        ->where('crt_designations.designation_id', $designation_id)
                            ->where('crttrainings.training_for', "All Office")
                        ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                        ->whereDate('crttrainings.start_date', '<=', $enddate)
                            ->whereNOTIn('crttrainings.id', function($query) {
                                        $query->select('crt_id')->from('tab_training_status')->where('user_id', auth()->user()->id);
                                    })
                        ->distinct()
                        ->get();
                    $state_trainings = DB::table("crttrainings")
                            ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->select('crttrainings.id','crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id')
                            ->where('crttrainings.department_id', $departmentid)
                            ->where('crt_designations.designation_id', $designation_id)
                            ->where('crttrainings.state_id', $stateId)
                            ->where('crttrainings.training_for', "State Office")
                            ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                            ->whereDate('crttrainings.start_date', '<=', $enddate)
                            ->whereNOTIn('crttrainings.id', function($query) {
                                        $query->select('crt_id')->from('tab_training_status')->where('user_id', auth()->user()->id);
                                    })
                            ->distinct()
                            ->get();

                    $trainings = collect(array_merge($all_trainings->toArray(), $state_trainings->toArray()));
                    if (count($trainings) == 0) {
                        /* For Quarter */
                    $current_quarter = ceil(date('n') / 3);
                    $enddate = date('Y-m-t', strtotime(date('Y') . '-' . (($current_quarter * 3)) . '-1'));
                        $all_trainings = DB::table("crttrainings")
                        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                                ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                                ->select('crttrainings.id','crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id')
                        ->where('crttrainings.department_id', $departmentid)
                        ->where('crt_designations.designation_id', $designation_id)
                                ->where('crttrainings.training_for', "All Office")
                        ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                        ->whereDate('crttrainings.start_date', '<=', $enddate)
                                ->whereNOTIn('crttrainings.id', function($query) {
                                            $query->select('crt_id')->from('tab_training_status')->where('user_id', auth()->user()->id);
                                    })
                        ->distinct()
                        ->get();
                        $state_trainings = DB::table("crttrainings")
                                ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                                ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                                ->select('crttrainings.id','crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id')
                                ->where('crttrainings.department_id', $departmentid)
                                ->where('crt_designations.designation_id', $designation_id)
                                ->where('crttrainings.state_id', $stateId)
                                ->where('crttrainings.training_for', "State Office")
                                ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                                ->whereDate('crttrainings.start_date', '<=', $enddate)
                                ->whereNOTIn('crttrainings.id', function($query) {
                                            $query->select('crt_id')->from('tab_training_status')->where('user_id', auth()->user()->id);
                                        })
                                ->distinct()
                                ->get();
                            
                        $trainings = collect(array_merge($all_trainings->toArray(), $state_trainings->toArray()));
                }           
            }
            }
            $trainingArr = array();
            $cnt = 0;
            foreach ($trainings as $key => $value) {
                $trArr = array();
                $trArr['id'] = $value->id;
                $trArr['title'] = $value->title;
                $trArr['start_date'] = $value->start_date;
                $trArr['end_date'] = $value->end_date;
                $trArr['lastnominne'] = $value->lastnominne;
                $trArr['address'] = $value->address;
                if($value->parent_office_id == 0){
                    $trArr['parent_office_id'] = "Head Office";
                }else{
                    $trArr['parent_office_id'] = "State Office";
                }
                $trainingArr[$cnt] = (object) $trArr;
                $cnt++;
            }
            $trainings = collect($trainingArr);
                            
        } 

        $departmentids="";

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentids = $user[0]->department_id;
                
            }
        }

            $sdate=$request->input('startdate');
            $sdates=explode('/',$sdate);
            $month=$sdates[0];
            $date=$sdates[1];
            $year=$sdates[2];

            $startdate=$year."/".$month."/".$date;
            
            $edate=$request->input('enddate');
            $edates=explode('/',$edate);
            $month=$edates[0];
            $date=$edates[1];
            $year=$edates[2];

            $enddate=$year."/".$month."/".$date;



        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }




        $nicfunctionalrole=DB::table("department_role")->select('id','role_name')->where('department_id',$departmentid)->where('status','1')->get();

        $nicdivision=DB::table("organization_departments")->where('department_id',$departmentids)->where('status','1')->pluck('department_name', 'id')->prepend('All', '');
        $nicstates = States::where('status', '=', 1)->pluck('state', 'id')->prepend('All', '');
        $nicdesignation = DB::table("designations")->where('department_id',$departmentids)->where('status','1')->pluck('designation', 'id')->prepend('All', ''); 
        $nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->where('user_details.department_id',$departmentids)->where('active', '=', 1)->pluck('users.first_name', 'users.id')->prepend('All', '');

        //For filter use get data in selected
        $nicfunctionalroleArr=DB::table("department_role")->where('id',$functionalroleid)->where('department_id',$departmentid)->where('status','1')->select('role_name','id')->get();

        $nicdivisionArr=DB::table("organization_departments")->where('id',$divisionid)->where('department_id',$departmentids)->where('status','1')->pluck('department_name', 'id');
        $nicstatesArr = States::where('status', '=', 1)->where('id',$stateid)->pluck('state', 'id');
        $nicdesignationArr = DB::table("designations")->where('id',$designationid)->where('department_id',$departmentids)->where('status','1')->pluck('designation', 'id'); 
        $nicuserArr = User::join('user_details', 'users.id', '=', 'user_details.user_id')->where('users.id',$userid)->where('user_details.department_id',$departmentids)->where('active', '=', 1)->pluck('users.first_name', 'users.id');



        $query1 = DB::table("crttrainings")
        					->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->join('states', 'crttrainings.state_id', '=', 'states.id')
                            ->join('years', 'crttrainings.year_id', '=', 'years.id')
                            ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                            ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                            ->whereDate('crttrainings.start_date', '<', $startdate)
                            ->whereDate('crttrainings.end_date', '>', $enddate)
                            ->where('crttrainings.department_id',$departmentids)
                            ->where('crttrainings.training_type','6')
                            ->where('crttrainings.status','1')
                            ->groupBy('crt_designations.crt_id');
                            if(!empty($request->input('state_id'))){
                                $niclivetraining=$query1->Where('state_id',$stateid)
                                						->get();
                            }if(!empty($request->input('division_id'))){
                                $niclivetraining=$query1->Where('user_details.organisationaldept_id',$divisionid)
                                                        ->get();
                            }if(!empty($request->input('designation_id'))){
                                $niclivetraining=$query1->Where('crt_designations.designation_id',$designationid)
                                                        ->get();
                            
                            }if(!empty($request->input('user_id'))){
                                $niclivetraining=$query1->Where('user_details.user_id',$userid)
                                                        ->get();
                            
                            }
                            if(!empty($request->input('functionalrole_id'))){
                                $niclivetraining=$query1->Where('user_details.organisationaldept_role',$functionalroleid)
                                                        ->get();
                            
                            }else{
                                $niclivetraining=$query1->get();
                            }
        
        					$niclivetraining=count($niclivetraining);

        $query = DB::table("crttrainings")
        					->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                			->join('states', 'crttrainings.state_id', '=', 'states.id')
                			->join('years', 'crttrainings.year_id', '=', 'years.id')
        					->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                            ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                            ->wheredate('crttrainings.end_date', '<', $enddate)
                            ->where('crttrainings.training_type','6')
                            ->where('crttrainings.department_id',$departmentids)
                            ->where('crttrainings.status','1')
                            ->groupBy('crt_designations.crt_id');
                            if(!empty($request->input('state_id'))){
                                $niccompletedtrainings=$query->Where('crttrainings.state_id',$stateid)
                                                    ->get();
                            }if(!empty($request->input('division_id'))){
                                $niccompletedtrainings=$query->Where('user_details.organisationaldept_id',$divisionid)
                                                        	->get();
                            }if(!empty($request->input('designation_id'))){
                                $niccompletedtrainings=$query->Where('crt_designations.designation_id',$designationid)
                                                        	->get();
                            }if(!empty($request->input('user_id'))){
                                $niccompletedtrainings=$query->Where('user_details.user_id',$userid)
                                                        	->get();
                            }if(!empty($request->input('functionalrole_id'))){
                                $niccompletedtrainings=$query->Where('user_details.organisationaldept_role',$functionalroleid)
                                                        	->get();
                            }else{
                                $niccompletedtrainings=$query->get();
                            }
                               
                            $niccompletedtraining=count($niccompletedtrainings);

        $query2 = DB::table("crttrainings")
        					->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->join('states', 'crttrainings.state_id', '=', 'states.id')
                            ->join('years', 'crttrainings.year_id', '=', 'years.id')
                            ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                            ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                            ->whereDate('crttrainings.start_date', '>', $startdate)
                            ->where('crttrainings.training_type','6')
                            ->where('crttrainings.department_id',$departmentids)
                            ->where('crttrainings.status','1')
                            ->groupBy('crt_designations.crt_id');

                            if(!empty($request->input('state_id'))){
                                $nicupcomingtraining=$query2->Where('crttrainings.state_id',$stateid)
                                				    ->get();
                            }if(!empty($request->input('division_id'))){
                                $nicupcomingtraining=$query2->Where('user_details.organisationaldept_id',$divisionid)
                                                        	->get();
                            }if(!empty($request->input('designation_id'))){
                                $nicupcomingtraining=$query2->Where('crt_designations.designation_id',$designationid)
                                                        	->get();
                            }if(!empty($request->input('user_id'))){
                                $nicupcomingtraining=$query2->Where('user_details.user_id',$userid)
                                                        	->get();
                            }if(!empty($request->input('functionalrole_id'))){
                                $nicupcomingtraining=$query2->Where('user_details.organisationaldept_role',$functionalroleid)
                                                        	->get();
                            }else{
                                $nicupcomingtraining=$query2->get();
                            }

                           

                            $nicupcomingtraining=count($nicupcomingtraining);

        $query3 = DB::table("crttrainings")
        				->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
        				->whereDate('start_date', '<', $startdate)
        				->whereDate('end_date', '>', $enddate)
        				->where('crttrainings.department_id',$departmentids)
        				->where('training_type','5')
        				->where('status','1')
        				->groupBy('crt_designations.crt_id');
        				if(!empty($request->input('state_id'))){
                                $nicliveseminar=$query3->Where('state_id',$stateid)
                                				->get();
                        }if(!empty($request->input('division_id'))){
                                $nicliveseminar=$query3->Where('user_details.organisationaldept_id',$divisionid)
                                                       ->get();
                        }if(!empty($request->input('designation_id'))){
                                $nicliveseminar=$query3->Where('crt_designations.designation_id',$designationid)
                                                        ->get();
                        }if(!empty($request->input('user_id'))){
                                $nicliveseminar=$query3->Where('user_details.user_id',$userid)
                                                       ->get();
                        }if(!empty($request->input('functionalrole_id'))){
                                $nicliveseminar=$query3->Where('user_details.organisationaldept_role',$functionalroleid)
                                                        	->get();
                        }else{
                                $nicliveseminar=$query3->get();
                        }

                        $nicliveseminar=count($nicliveseminar);
        
        $query4 = DB::table("crttrainings")
        					->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                            ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
        					->wheredate('end_date', '<', $enddate)
        					->where('training_type','5')
        					->where('crttrainings.department_id',$departmentids)
        					->where('status','1')
        					->groupBy('crt_designations.crt_id');
        					if(!empty($request->input('state_id'))){
                                $niccompletedseminar=$query4->Where('state_id',$stateid)
                                				->get();
                            }if(!empty($request->input('division_id'))){
                                $niccompletedseminar=$query4->Where('user_details.organisationaldept_id',$divisionid)
                                                        	->get();
                            }if(!empty($request->input('designation_id'))){
                                $niccompletedseminar=$query4->Where('crt_designations.designation_id',$designationid)
                                                        	->get();
                            }if(!empty($request->input('user_id'))){
                                $niccompletedseminar=$query4->Where('user_details.user_id',$userid)
                                                        	->get();
                            }if(!empty($request->input('functionalrole_id'))){
                                $niccompletedseminar=$query4->Where('user_details.organisationaldept_role',$functionalroleid)
                                                        ->get();
                        	}else{
                                $niccompletedseminar=$query4->get();
                            }
        					
        					$niccompletedseminar=count($niccompletedseminar);

        $query5 = DB::table("crttrainings")
        						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
	                            ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
        						->whereDate('start_date', '>=', $startdate)
        						->where('training_type','5')
        						->where('crttrainings.department_id',$departmentids)
        						->where('status','1')
        						->groupBy('crt_designations.crt_id');
        						if(!empty($request->input('state_id'))){
                                	$nicupcomingseminar=$query5->Where('state_id',$stateid)
                                					->get();
                            	}if(!empty($request->input('division_id'))){
	                                $nicupcomingseminar=$query5->Where('user_details.organisationaldept_id',$divisionid)
	                                                        	->get();
	                            }if(!empty($request->input('designation_id'))){
	                                $nicupcomingseminar=$query5->Where('crt_designations.designation_id',$designationid)
	                                                        	->get();
	                            
	                            }if(!empty($request->input('user_id'))){
	                                $nicupcomingseminar=$query5->Where('user_details.user_id',$userid)
	                                                        	->get();
	                            }if(!empty($request->input('functionalrole_id'))){
                                	$nicupcomingseminar=$query5->Where('user_details.organisationaldept_role',$functionalroleid)
                                                        	->get();
                        		}else{
	                                $nicupcomingseminar=$query5->get();
	                            }
        						
	                            $nicupcomingseminar=count($nicupcomingseminar);

        $query6 = DB::table("crttrainings")
        					->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
	                        ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
	                        ->whereDate('start_date', '<', $startdate)
        					->whereDate('end_date', '>', Carbon::now())
        					->where('crttrainings.department_id',$departmentids)
        					->where('training_type','3')
        					->where('status','1')
        					->groupBy('crt_designations.crt_id');
        					if(!empty($request->input('state_id'))){
                                $nicliveexecutive=$query6->Where('state_id',$stateid)
                                				->get();
                            }if(!empty($request->input('division_id'))){
	                                $nicliveexecutive=$query6->Where('user_details.organisationaldept_id',$divisionid)
	                                                        ->get();
	                        }if(!empty($request->input('designation_id'))){
	                                $nicliveexecutive=$query6->Where('crt_designations.designation_id',$designationid)
	                                                        ->get();
	                        }if(!empty($request->input('user_id'))){
	                                $nicliveexecutive=$query6->Where('user_details.user_id',$userid)
	                                                        ->get();
	                        }if(!empty($request->input('functionalrole_id'))){
                                	$nicliveexecutive=$query6->Where('user_details.organisationaldept_role',$functionalroleid)
                                                        	->get();
                        	}else{
	                                $nicliveexecutive=$query6->get();
	                        }
        					
        					$nicliveexecutive=count($nicliveexecutive);

        $query7 = DB::table("crttrainings")
        						->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->join('states', 'crttrainings.state_id', '=', 'states.id')
                ->join('years', 'crttrainings.year_id', '=', 'years.id')
                ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','years.year','crttrainings.start_date','crttrainings.end_date' )
        						->wheredate('crttrainings.end_date', '<', $enddate)
        						->where('crttrainings.training_type','3')
        						->where('crttrainings.department_id',$departmentids)
        						->where('crttrainings.status','1')
        						->groupBy('crt_designations.crt_id');
        						if(!empty($request->input('state_id'))){
                                	$niccompletedexecutive=$query7->Where('state_id',$stateid)
                                					->get();
                            	}if(!empty($request->input('division_id'))){
	                                $niccompletedexecutive=$query7->Where('user_details.organisationaldept_id',$divisionid)
	                                                        	->get();
	                            }else if(!empty($request->input('designation_id'))){
	                                $niccompletedexecutive=$query7->Where('crt_designations.designation_id',$designationid)
	                                                        	->get();
	                            
	                            }else if(!empty($request->input('user_id'))){
	                                $niccompletedexecutive=$query7->Where('user_details.user_id',$userid)
	                                                        	->get();
	                            
	                            }if(!empty($request->input('functionalrole_id'))){
                                	$niccompletedexecutive=$query7->Where('user_details.organisationaldept_role',$functionalroleid)
                                                        	->get();
                        		}else{
	                                $niccompletedexecutive=$query7->get();
	                            }
        						
        						$niccompletedexecutive=count($niccompletedexecutive);

        $query8 = DB::table("crttrainings")
                                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                                ->join('states', 'crttrainings.state_id', '=', 'states.id')
                                ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                                ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
        						->whereDate('crttrainings.start_date', '>', $startdate)
        						->where('crttrainings.training_type','3')
        						->where('crttrainings.department_id',$departmentids)
        						->where('crttrainings.status','1')
        						->groupBy('crt_designations.crt_id');
        						if(!empty($request->input('state_id'))){
                                	$nicupcomingexecutive=$query8->Where('state_id',$stateid)
                                					->get();
                            	}if(!empty($request->input('division_id'))){
	                                $nicupcomingexecutive=$query8->Where('user_details.organisationaldept_id',$divisionid)
                                                        ->get();
	                            }if(!empty($request->input('designation_id'))){
	                                $nicupcomingexecutive=$query8->Where('crt_designations.designation_id',$designationid)
	                                                        	->get();
	                            
	                            }if(!empty($request->input('user_id'))){
	                                $nicupcomingexecutive=$query8->Where('user_details.user_id',$userid)
	                                                        	->get();
	                            
	                            }if(!empty($request->input('functionalrole_id'))){
                                	$nicupcomingexecutive=$query8->Where('user_details.organisationaldept_role',$functionalroleid)
                                                        	->get();
                        		}else{
	                                $nicupcomingexecutive=$query8->get();
	                            }
        						
        						$nicupcomingexecutive=count($nicupcomingexecutive);

       $nicelearncourse = DB::table("courses")
       					->join('course_department', 'course_department.course_id', '=', 'courses.id')
       					->where('courses.published','1')
       					->where('course_department.department_id',$departmentids)
       					->count();

       $nicetotalquery = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id')
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)->groupBy('users.id');
                            if(!empty($request->input('state_id'))){
                                    $nicetotaluser=$nicetotalquery->Where('state_id',$stateid)
                                                    ->get();
                            }if(!empty($request->input('division_id'))){
	                                $nicetotaluser=$nicetotalquery->Where('user_details.organisationaldept_id',$divisionid)
                                                        ->get();
	                        }if(!empty($request->input('user_id'))){
	                                $nicetotaluser=$nicetotalquery->Where('user_details.user_id',$userid)
	                                                        	->get();
	                            
	                        }if(!empty($request->input('designation_id'))){
	                                $nicetotaluser=$nicetotalquery->Where('user_details.designation_id',$designationid)
	                                                        	->get();
	                            
	                        }if(!empty($request->input('functionalrole_id'))){
                                	$nicetotaluser=$nicetotalquery->Where('user_details.organisationaldept_role',$functionalroleid)
                                                        	->get();
                        	}else{
	                        	$nicetotaluser=$nicetotalquery->get();
                            }
                            
                            

        $nicetotaluser=count($nicetotaluser); 

       	$niceactivequery = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)->groupBy('users.id');
                            if(!empty($request->input('state_id'))){
                                    $niceactiveuser=$niceactivequery->Where('state_id',$stateid)
                                                    ->get();
                            }if(!empty($request->input('division_id'))){
	                                $niceactiveuser=$niceactivequery->Where('user_details.organisationaldept_id',$divisionid)
                                                        ->get();
	                        }if(!empty($request->input('user_id'))){
	                                $niceactiveuser=$niceactivequery->Where('user_details.user_id',$userid)
	                                                        	->get();
	                            
	                        }if(!empty($request->input('designation_id'))){
	                                $niceactiveuser=$niceactivequery->Where('user_details.designation_id',$designationid)
	                                                        	->get();
	                            
	                        }if(!empty($request->input('functionalrole_id'))){
                                	$niceactiveuser=$niceactivequery->Where('user_details.organisationaldept_role',$functionalroleid)
                                                        	->get();
                        	}else{
	                        	$niceactiveuser=$niceactivequery->get();
                            }

        $niceactiveuser=count($niceactiveuser);

        $livetrainingsquery = DB::table("crttrainings")
                        ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                        ->whereDate('crttrainings.start_date', '<', Carbon::now())
                        ->whereDate('crttrainings.end_date', '>', Carbon::now())
                        ->where('crttrainings.department_id',$departmentid)
                        
                        ->where('crttrainings.status','1')
                        ->groupBy('crt_designations.crt_id');
                            if(!empty($request->input('state_id'))){
                                $livetrainings=$livetrainingsquery->Where('state_id',$stateid)
                                                ->get();
                            }if(!empty($request->input('division_id'))){
                                $livetrainings=$livetrainingsquery->Where('user_details.organisationaldept_id',$divisionid)
                                                            ->get();
                            }if(!empty($request->input('designation_id'))){
                                $livetrainings=$livetrainingsquery->Where('crt_designations.designation_id',$designationid)
                                                            ->get();
                            }if(!empty($request->input('user_id'))){
                                $livetrainings=$livetrainingsquery->Where('user_details.user_id',$userid)
                                                            ->get();
                            }if(!empty($request->input('functionalrole_id'))){
                                $livetrainings=$livetrainingsquery->Where('user_details.organisationaldept_role',$functionalroleid)
                                                            ->get();
                            }else{
                                $livetrainings=$livetrainingsquery->get();
                            }
                        
       $certificat = DB::table('certificates')->select('course_id')->groupBy('course_id')->where('status','1')->limit(10)->get();
            $trcourse_ids = array();
            foreach ($certificat as $val) {
                $trcourse_ids[]=$val->course_id;
            }
            
            $nictopcoursecompleteds  = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                            ->join('order_items','order_items.item_id','=','courses.id')
                            ->select('courses.title','courses.id')
                            ->groupBy('order_items.item_id')
                            ->whereIn('courses.id', $trcourse_ids)
                            ->where('course_department.department_id',$departmentid)
                            ->where('published', '1')
                            ->get();

            $nictopcoursecompleted = count($nictopcoursecompleteds ); 

        $completed = array();
        $completed_count = array();

        $completedcourse=DB::table('categories')->join('courses', 'categories.id', '=', 'courses.category_id')->leftjoin('certificates', 'courses.id', '=', 'certificates.course_id')->select(DB::raw("count(certificates.course_id) as count"),'categories.name as name')->groupBy('categories.id')->get();

        foreach($completedcourse as $cgd){
            $completed[] = '"' . $cgd->name . '"';
            $completed_count[] = $cgd->count;
        }
        $course_progress_completed = '['.implode(",", $completed).']';
        $course_progress_completed_count = '['.implode(",", $completed_count).']';



       return view('backend.dashboard',compact('category_count','purchased_courses','students_count','recent_reviews','threads','purchased_bundles','teachers_count','courses_count','recent_orders','recent_contacts','pending_orders','ministry','departments','courses_list','course_student_count','years','earning','trainings','nicdivision','nicstates','nicdesignation','nicuser','niclivetraining','niccompletedtraining','nicupcomingtraining','nicliveseminar','niccompletedseminar','nicupcomingseminar','nicliveexecutive','niccompletedexecutive','nicupcomingexecutive','nicelearncourse','nicetotaluser','niceactiveuser','nictopcoursecompleted','divisionid','stateid','designationid','userid','startdate','enddate','nicfunctionalrole','functionalroleid','nicfunctionalroleArr','nicdivisionArr','nicstatesArr','nicdesignationArr','nicuserArr','livetrainings','nictopcoursecompleteds','course_progress_completed','course_progress_completed_count'));

    }
    


    public function getCompletedTrainingData(Request $request)
    {


		$departmentid="1";

        $has_view = false;
        $has_delete = false;
        $has_edit = false;
        $has_publish = false;
        $has_unpublish = false;
        $training = "";
        $training =DB::table("crttrainings")->join('venues', 'crttrainings.venue_id', '=', 'venues.id')->join('states', 'crttrainings.state_id', '=', 'states.id')->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'ct.training_for', 'venues.address', 'states.state' )->whereDate('crttrainings.end_date', '<', Carbon::now())->where('crttrainings.department_id',$departmentid)->where('crttrainings.training_type','6')->where('crttrainings.status','1')->get();
	
        /*For Office Location*/
        $officeLocation = 1;
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('office_id')->get();
            if(count($user) > 0){
                $location = DB::table('locations')->where('id',$user[0]->office_id)->select('parent_office_id')->get();
                $officeLocation = $location[0]->parent_office_id;
            }
        }
        
        if (auth()->user()->isAdmin() || (auth()->user()->is_admin == 1 && $officeLocation == 0)) {
            $has_view = true;
            $has_edit = true;
            $has_delete = true;
            $has_publish = true;
            $has_unpublish = true;
        }


        return DataTables::of($training)
            ->addIndexColumn()
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request){})
          
            ->rawColumns(['actions', 'image'])
            ->make();
    }












	
    public function loginUserDesignation($id){
        
        $designationArr = array();
        $userDetails =  DB::table("user_details")->where('user_id',$id)->select("designation_id","organisationaldept_role")->get();
        $getChilds =  DB::select("SELECT GROUP_CONCAT(lv SEPARATOR ',') FROM (
                                    SELECT @pv:=(SELECT GROUP_CONCAT(id SEPARATOR ',') FROM designations WHERE parent_designation_id IN (@pv)) AS lv FROM designations
                                    JOIN
                                    (SELECT @pv:=".$userDetails[0]->designation_id.")tmp
                                    WHERE parent_designation_id IN (@pv)) a; 
                                    ");
        foreach ($getChilds[0] as $key => $value) {
            $childs = explode(",", $value);
            foreach ($childs as $childKey => $childVal) {
                $designation = DB::table("designations")->where('id',$childVal)->select("id","designation")->get();
                $designationArr[$designation[0]->id] = $designation[0]->designation;
            }
        }
        
        $deptRoleArr = array();
        $dept_role = DB::table("department_role")->where('parent_id',$userDetails[0]->organisationaldept_role)->select("id","role_name")->get();
        
        foreach ($dept_role as $DrKey => $DrVal) {
            
            $deptRoleArr[$DrVal->id] = $DrVal->role_name;
            $deptRoleChild =  DB::select("SELECT GROUP_CONCAT(lv SEPARATOR ',') FROM (
                                    SELECT @pv:=(SELECT GROUP_CONCAT(id SEPARATOR ',') FROM department_role WHERE parent_id IN (@pv)) AS lv FROM department_role
                                    JOIN
                                    (SELECT @pv:=".$DrVal->id.")tmp
                                    WHERE parent_id IN (@pv)) a;");
            
            foreach ($deptRoleChild[0] as $DrcKey => $DrcVal) {
                $DRchilds = explode(",", $DrcVal);
                foreach ($DRchilds as $DRchildKey => $DRchildVal) {
                    $deptRole = DB::table("department_role")->where('id',$DRchildVal)->select("id","role_name")->get();
                    if(!in_array($deptRole[0]->id, $deptRoleArr)){
                        $deptRoleArr[$deptRole[0]->id] = $deptRole[0]->role_name;
                    }
                }
            }
           
        }
        $returnArr = array();
        $returnArr['designation'] = $designationArr;
        $returnArr['department_role'] = $deptRoleArr;
        
        return json_encode($returnArr);
        
    }
    
    public function loginUsertabs($id){
        
        $userDetails =  DB::table("user_details")->where('user_id',$id)->select("department_id")->get();
        
        $trainings = DB::table("crttrainings")->where('department_id',$userDetails[0]->department_id)->count();
        
        $institutes = DB::table("institute_industry")->where('department_id',$userDetails[0]->department_id)->where('type_id',1)->count();
        
        $industries = DB::table("institute_industry")->where('department_id',$userDetails[0]->department_id)->where('type_id',2)->count();
        
        $instituteFaculties = DB::table("faculty")->where('department_id',$userDetails[0]->department_id)->where('institute_industry_id',1)->count();
        
        $industrieFaculties = DB::table("faculty")->where('department_id',$userDetails[0]->department_id)->where('institute_industry_id',2)->count();
        
        $getInnerUsers = DB::table("user_details")->where('reportingmanager_id',$id)->select("user_id")->get();
        
        $userArr = array($id);
        
        if(count($getInnerUsers) > 0){
            foreach ($getInnerUsers as $key => $value) {
                array_push($userArr,$value->user_id);
            }
        }
//        $completed_course = DB::select('select count(*) AS completedCources FROM chapter_students WHERE user_id IN ('.implode(",",$userArr).')');
        $completed_course = DB::select('select count(*) AS completedCources FROM orders WHERE user_id IN ('.implode(",",$userArr).') AND status=1');
        
        $course_inprogress = DB::select('select count(*) AS course_inprogress FROM orders WHERE user_id IN ('.implode(",",$userArr).') AND status=0');
        
        $getcources = DB::select('select o.id, oi.item_id, c.course_type_id, o.status, c.id AS courseId, c.category_id FROM orders AS o 
                                        JOIN order_items AS oi ON (o.id = oi.order_id)
                                        JOIN courses AS c ON (oi.item_id = c.id)WHERE o.user_id IN ('.implode(",",$userArr).')');
        
        $inhouseCount = 0;
        $inhouseCountCompleted = 0;
		$categoryArr = array();
        foreach ($getcources as $gckey => $gcvalue) {
            if($gcvalue->course_type_id == 2){
                $inhouseCount = $inhouseCount + $gcvalue->course_type_id;
            }
            if($gcvalue->course_type_id == 2 && $gcvalue->status == 1){
                $inhouseCountCompleted = $inhouseCount + $gcvalue->course_type_id;
            }
             $category = DB::table("categories")->where('id',$gcvalue->category_id)->select("short_name")->get();
            $categoryArr[] = $category[0]->short_name;
        }
        
        $crtAttended = DB::select('SELECT count(*) AS totCrtAttended FROM users AS u JOIN tab_training_status AS tts ON (tts.user_id = u.id) WHERE tts.status = 1 AND u.id IN('.implode(",",$userArr).')');
        
        $getRating = DB::select('select rating FROM course_student WHERE user_id IN ('.implode(",",$userArr).')');
        
        $yetToStartCount = 0;
        foreach ($getRating as $ratingkey => $ratingval) {
            if($ratingval->rating > 0 && $ratingval->rating <= 99){
                $yetToStartCount = $yetToStartCount + 1;
            }
        }
		/*Charts*/
        $crtTrainingCharts = DB::table("crttrainings")
                                ->join("states", 'crttrainings.state_id', '=', 'states.id')
                                ->where('department_id',$userDetails[0]->department_id)
                                ->select('crttrainings.id','states.state')
                                ->get();
        $crtChartArr = array();
        foreach ($crtTrainingCharts as $crtChartkey => $crtChartval) {
            $crtChartArr[] = $crtChartval->state;
        }
        /*Dashboard Chart*/
        $crt_chart_arr = array();
        $seminar_chart_arr = array();
        $executiveBriefing_chart_arr = array();
        $eLearning_chart_arr = array();
        $category = DB::table('categories')->where('status', 1)->select('short_name','id', 'name')->get();
        foreach ($category as $catKey => $catVal) {
            $seminarCnt = 0;
            $executiveBriefingCnt = 0;
            $attendedCrt = 0;
            $eLearning = 0;

            $crts = DB::table('tab_training_status')
                            ->join('crttrainings', 'tab_training_status.crt_id', 'crttrainings.id')
                            ->where('tab_training_status.status', 1)
                            ->where('tab_training_status.user_id', $id)
                            ->where('crttrainings.category_id', $catVal->id)
                            ->select('training_type')->get();

            foreach ($crts as $ck => $crtvalue) {
                /* Seminar Count */
                if ($crtvalue->training_type == 5) {
                    $seminarCnt = $seminarCnt + 1;
                }
                /* Executive Briefing Count */
                if ($crtvalue->training_type == 3) {
                    $executiveBriefingCnt = $executiveBriefingCnt + 1;
                }
                /* CRT Training Count */
                if ($crtvalue->training_type == 6) {
                    $attendedCrt = $executiveBriefingCnt + 1;
                }
            }
            
            /* For E-Learning */
            $orders = Order::where('status', '=', 1)
                    ->where('user_id', $id)
                    ->pluck('id');

            $courses_id = OrderItem::whereIn('order_id', $orders)
                    ->where('item_type', '=', "App\Models\Course")
                    ->pluck('item_id');

            $purchased_courses = Course::whereIn('id', $courses_id)->where('category_id', $catVal->id)->get();
            if (count($purchased_courses) > 0) {
                foreach ($purchased_courses as $item) {
                    /* For Course Progress */
                    $completed_lessons = DB::table('chapter_students')->where('course_id', $item->id)->where('user_id', $id)->get()->pluck('model_id')->toArray();

                    if (count($completed_lessons) > 0) {
                        if (count($completed_lessons) > 1) {
                            $progress = intval(count($completed_lessons) / $item->courseTimeline->count() * 100);
                        } else {
                            $progress = 100;
                        }
                    } else {
                        $progress = 0;
                    }
                    /* isUserCertified */
                    $certifiedStatus = 0;
                    $certified = DB::table('certificates')->where('course_id', '=', $item->id)->where('user_id', $id)->first();
                    if ($certified != null) {
                        $certifiedStatus = 1;
                    }
                    if ($progress == 100 && $certifiedStatus == 1) {
                        $eLearning = $eLearning + 1;
                    }
                }
            }
            if ($catVal->short_name != "") {
                $crt_chart_arr[$catVal->short_name]['cat_id'] = $catVal->id;
                $crt_chart_arr[$catVal->short_name]['count'] = $attendedCrt;
                $seminar_chart_arr[$catVal->short_name]['cat_id'] = $catVal->id;
                $seminar_chart_arr[$catVal->short_name]['count'] = $seminarCnt;
                $executiveBriefing_chart_arr[$catVal->short_name]['cat_id'] = $catVal->id;
                $executiveBriefing_chart_arr[$catVal->short_name]['count'] = $executiveBriefingCnt;
                $eLearning_chart_arr[$catVal->short_name]['cat_id'] = $catVal->id;
                $eLearning_chart_arr[$catVal->short_name]['count'] = $eLearning;
            } else {
                $crt_chart_arr[$catVal->name]['cat_id'] = $catVal->id;
                $crt_chart_arr[$catVal->name]['count'] = $attendedCrt;
                $seminar_chart_arr[$catVal->name]['cat_id'] = $catVal->id;
                $seminar_chart_arr[$catVal->name]['count'] = $seminarCnt;
                $executiveBriefing_chart_arr[$catVal->name]['cat_id'] = $catVal->id;
                $executiveBriefing_chart_arr[$catVal->name]['count'] = $executiveBriefingCnt;
//                $eLearning_chart_arr[$catVal->name] = $eLearning;
                $eLearning_chart_arr[$catVal->name]['cat_id'] = $catVal->id;
                $eLearning_chart_arr[$catVal->name]['count'] = $eLearning;
            }
        }
        
        $tabsArr = array();
        $tabsArr['trainings'] = $trainings;
        $tabsArr['institutes'] = $institutes;
        $tabsArr['industries'] = $industries;
        $tabsArr['instituteFaculties'] = $instituteFaculties;
        $tabsArr['industrieFaculties'] = $industrieFaculties;
        $tabsArr['completed_cources'] = $completed_course[0]->completedCources;
        $tabsArr['course_inprogress'] = $course_inprogress[0]->course_inprogress;
        $tabsArr['course_yet_to_start'] = $yetToStartCount;
        $tabsArr['in_house_courses_accepted'] = $inhouseCount;
        $tabsArr['in_house_courses_completed'] = $inhouseCountCompleted;
        $tabsArr['total_assigned_cources'] = count($getcources);
        $tabsArr['crt_attended'] = $crtAttended[0]->totCrtAttended;
//		$tabsArr['crt_chart'] = json_encode(array_count_values($crtChartArr), TRUE);
        $tabsArr['crt_chart'] = json_encode($crt_chart_arr, TRUE);
        $tabsArr['seminar_chart'] = json_encode($seminar_chart_arr, TRUE);
        $tabsArr['executiveBriefing_chart'] = json_encode($executiveBriefing_chart_arr, TRUE);
        $tabsArr['eLearning_chart'] = json_encode($eLearning_chart_arr, TRUE);
//        $tabsArr['eLearning_chart'] = json_encode(array_count_values($categoryArr), TRUE);
        return json_encode($tabsArr);
        
    }
    
    public function crtDetails($param){
        $params = explode(",", $param);
        $uid = $params[0];
        $catId = $params[1];
        $chart = $params[2];
        $returnArr = array();
        if($chart == "e_learning"){
            /* For E-Learning */
            $orders = Order::where('status', '=', 1)
                    ->where('user_id', $uid)
                    ->pluck('id');

            $courses_id = OrderItem::whereIn('order_id', $orders)
                    ->where('item_type', '=', "App\Models\Course")
                    ->pluck('item_id');

            $purchased_courses = Course::whereIn('id', $courses_id)->where('category_id', $catId)->get();
            if (count($purchased_courses) > 0) {
                foreach ($purchased_courses as $item) {
                    /* For Course Progress */
                    $completed_lessons = DB::table('chapter_students')->where('course_id', $item->id)->where('user_id', $uid)->get()->pluck('model_id')->toArray();

                    if (count($completed_lessons) > 0) {
                        if (count($completed_lessons) > 1) {
                            $progress = intval(count($completed_lessons) / $item->courseTimeline->count() * 100);
                        } else {
                            $progress = 100;
                        }
                    } else {
                        $progress = 0;
                    }
                    /* isUserCertified */
                    $certifiedStatus = 0;
                    $certified = DB::table('certificates')->where('course_id', '=', $item->id)->where('user_id', $uid)->first();
                    if ($certified != null) {
                        $certifiedStatus = 1;
                    }
                    if ($progress == 100 && $certifiedStatus == 1) {
                        $elArr = array();
                        $elArr['name'] = $item->title;
                        $returnArr[] = $elArr;
                    }
                }
            }
        }elseif($chart == "crt_training"){
            $crts = DB::table('tab_training_status')
                            ->join('crttrainings', 'tab_training_status.crt_id', 'crttrainings.id')
                            ->join('venues', 'crttrainings.venue_id', 'venues.id')
                            ->where('tab_training_status.status', 1)
                            ->where('tab_training_status.user_id', $uid)
                            ->where('crttrainings.category_id', $catId)
                            ->where('crttrainings.training_type', 6)
                            ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date','venues.address')->get();
        }elseif($chart == "seminar"){
            $crts = DB::table('tab_training_status')
                            ->join('crttrainings', 'tab_training_status.crt_id', 'crttrainings.id')
                            ->join('venues', 'crttrainings.venue_id', 'venues.id')
                            ->where('tab_training_status.status', 1)
                            ->where('tab_training_status.user_id', $uid)
                            ->where('crttrainings.category_id', $catId)
                            ->where('crttrainings.training_type', 5)
                            ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date','venues.address')->get();
        }elseif($chart == "executing_briefing"){
            $crts = DB::table('tab_training_status')
                            ->join('crttrainings', 'tab_training_status.crt_id', 'crttrainings.id')
                            ->join('venues', 'crttrainings.venue_id', 'venues.id')
                            ->where('tab_training_status.status', 1)
                            ->where('tab_training_status.user_id', $uid)
                            ->where('crttrainings.category_id', $catId)
                            ->where('crttrainings.training_type', 3)
                            ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date','venues.address')->get();
        }
        
        if($chart == "e_learning"){
            return json_encode($returnArr);
        }else{
            foreach ($crts as $ck => $crtvalue) {
                $crtArr = array();
                $crtArr['name'] = $crtvalue->title;
                $crtArr['duration'] = $crtvalue->start_date." - ".$crtvalue->end_date;
                $crtArr['venue'] = $crtvalue->address;
                $returnArr[] = $crtArr;
            }
            return json_encode($returnArr);
        }
        
    }
    public function adminDashboard()
    {
        $departmentid = "";

        if (isset(auth()->user()->id)) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('department_id')->get();
            if (count($user) > 0) {

                $departmentid = $user[0]->department_id;

            }
        }

        return view('backend.admin-dashboard', compact('departmentid'));

    }

    public function superAdminDashboard()
    {
        $departmentid = "";

        if (isset(auth()->user()->id)) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('department_id')->get();
            if (count($user) > 0) {

                $departmentid = $user[0]->department_id;

            }
        }

        return view('backend.superadmin-dashboard', compact('departmentid'));

    }

}
