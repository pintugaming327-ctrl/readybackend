<?php

namespace App\Http\Controllers\Frontend\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use App\Models\Ministry;
use App\Models\Departments;
use App\Models\SettingManage;
use App\Models\Category;
use App\Models\Course;
use App\Models\Blog;
use App\Models\Bundle;
use App\Models\Auth\User;
use App\Models\Crttraining;
use App\Models\Track;
use App\Models\Designations;
use App\Models\UserFeedback;
use DB;
/**
 * Class ForgotPasswordController.
 */
class ForgotPasswordController extends Controller
{
    use SendsPasswordResetEmails;
 
    /**
     * Display the form to request a password reset link.
     *
     * @return \Illuminate\Http\Response
     */
    public function showLinkRequestForm() 
    {   

        
        $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id',$ministry_id)->where('status',1)->first();
            $allministry = Ministry::where('status',1)->get();
            //$request->session()->put('department_id', $department_id);
            //session(['department_id' => $department_id]);
             $departments = Departments::where('id',$department_id)->where('status',1)->first();
             $alldepartments = Departments::where('ministry_id',$ministry_id)->where('status',1)->get();

		
		$categories = Category::where('status', '=', 1)->get();
        $coursescount = Course::count();
        $recent_news = Blog::orderBy('created_at', 'desc')->take(2)->get();
        $usercount = User::join('user_details','users.id','=','user_details.user_id')->where('user_details.department_id',$department_id)->count();
        $crttrainingcount = Crttraining::count();
        $crtcurrentcount = Crttraining::whereYear('created_at','=', now()->year)->count();
		$executivebrifing = Crttraining::where('training_type','=', 2)->count();
		$usercreated = DB::table('user_details')->select('created_at')->latest('created_at');
		$lastupdateddate = DB::table('courses')->select('created_at')->latest('created_at')->union($usercreated)->first();
		$visitor = DB::table('visitor_count')->count();
        return view('frontend.auth.passwords.email',compact('categories','ministry','departments','allministry','alldepartments','logo','crttrainingcount','crtcurrentcount','coursescount','executivebrifing','lastupdateddate','visitor'));
    }
}
