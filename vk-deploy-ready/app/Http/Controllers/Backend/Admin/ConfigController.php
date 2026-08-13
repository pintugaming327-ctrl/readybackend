<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\FileUploadTrait;
use App\Models\Locale;
use App\Models\Config;
use App\Models\SettingManage;
use App\Models\Ministry;
use App\Models\Departments;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\UserFeedbacks;

class ConfigController extends Controller
{
    use FileUploadTrait;

    public function getGeneralSettings()
    {
        
        $type = config('theme_layout');
        $sections = Config::where('key', '=', 'layout_' . $type)->first();
        $footer_data = Config::where('key', '=', 'footer_data')->first();
        $footer_data = json_decode($footer_data->value);
        $sections = json_decode($sections->value);
        $app_locales = Locale::get();
        return view('backend.settings.general', compact('sections', 'footer_data','app_locales'));
    }

    public function saveGeneralSettings(Request $request)
    {

        $requests = $this->saveLogos($request);
        if ($request->get('access_registration') == null) {
            $requests['access_registration'] = 0;
        }
        if ($request->get('access_users_change_email') == null) {
            $requests['access_users_change_email'] = 0;
        }
        if ($request->get('access_users_confirm_email') == null) {
            $requests['access_users_confirm_email'] = 0;
        }
        if ($request->get('access_captcha_registration') == null) {
            $requests['access_captcha_registration'] = 0;
        }
        if ($request->get('access_users_requires_approval') == null) {
            $requests['access_users_requires_approval'] = 0;
        }
        if ($request->get('services__stripe__active') == null) {
            $requests['services__stripe__active'] = 0;
        }
        if ($request->get('paypal__active') == null) {
            $requests['paypal__active'] = 0;
        }
        if ($request->get('payment_offline_active') == null) {
            $requests['payment_offline_active'] = 0;
        }
        if ($request->get('backup__status') == null) {
            $requests['backup__status'] = 0;
        }
        if ($request->get('access__captcha__registration') == null) {
            $requests['access__captcha__registration'] = 0;
        }
        if ($request->get('retest') == null) {
            $requests['retest'] = 0;
        }
        if ($request->get('lesson_timer') == null) {
            $requests['lesson_timer'] = 0;
        }
        if ($request->get('show_offers') == null) {
            $requests['show_offers'] = 0;
        }
        if ($request->get('onesignal_status') == null) {
            $requests['onesignal_status'] = 0;
        }
        foreach ($requests->all() as $key => $value) {
            if ($key != '_token') {
                $key = str_replace('__', '.', $key);
                $config = Config::firstOrCreate(['key' => $key]);
                $config->value = $value;
                $config->save();

                if($key === 'app.locale'){
                    Locale::where('short_name','!=',$value)->update(['is_default' => 0]);
                    $locale = Locale::where('short_name','=',$value)->first();
                    $locale->is_default = 1;
                    $locale->save();
                }
            }
        }

        return back()->withFlashSuccess(__('alerts.backend.general.updated'));
    }

    public function getSocialSettings()
    {
        
        return view('backend.settings.social');
    }
	
	
    public function userManual()
    {
        
        return view('backend.settings.usermanual');
    }
	
	public function faq()
    {   
        return view('backend.settings.faq');
    }
    public function contactUs()
    {
        return view('backend.settings.contactus');
    }

    public function saveSocialSettings(Request $request)
    {
        $requests = request()->all();
        if ($request->get('services__facebook__active') == null) {
            $requests['services__facebook__active'] = 0;
        }
        if ($request->get('services__google__active') == null) {
            $requests['services__google__active'] = 0;
        }
        if ($request->get('services__twitter__active') == null) {
            $requests['services__twitter__active'] = 0;
        }
        if ($request->get('services__linkedin__active') == null) {
            $requests['services__linkedin__active'] = 0;
        }
        if ($request->get('services__github__active') == null) {
            $requests['services__github__active'] = 0;
        }
        if ($request->get('services__bitbucket__active') == null) {
            $requests['services__bitbucket__active'] = 0;
        }

        foreach ($requests as $key => $value) {
            if ($key != '_token') {
                $key = str_replace('__', '.', $key);
                $config = Config::firstOrCreate(['key' => $key]);
                $config->value = $value;
                $config->save();


            }
        }

        return back()->withFlashSuccess(__('alerts.backend.general.updated'));
    }

    public function getContact()
    {
        
        $contact_data = config('contact_data');
        return view('backend.settings.contact', compact('contact_data'));
    }

    public function getFooter()
    {
        
        $footer_data = config('footer_data');
        return view('backend.settings.footer', compact('footer_data'));
    }


    public function troubleshoot()
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 1000);
        
        if(app()->environment() == 'production'){
            
            \Illuminate\Support\Facades\Artisan::call('optimize:clear');
            // \Illuminate\Support\Facades\Artisan::call('cache:clear');
            // \Illuminate\Support\Facades\Artisan::call('config:cache');
            // \Illuminate\Support\Facades\Artisan::call('route:cache');
            // \Illuminate\Support\Facades\Artisan::call('view:cache');
        }else{
            \Illuminate\Support\Facades\Artisan::call('cache:clear');
            \Illuminate\Support\Facades\Artisan::call('config:clear');
            \Illuminate\Support\Facades\Artisan::call('route:clear');
            \Illuminate\Support\Facades\Artisan::call('view:clear');
        }
    
        return back();
    }
	
///////////////////////////////////////////////////////////////////////addtional Default Setting


	
    public function getDefaultSettings()
    {
	 $ministry = Ministry::where('status', '=', 1)->pluck('ministry_name', 'id')->prepend('Please select', '');
     $department = Departments::where('status', '=', 1)->pluck('department_name', 'id')->prepend('Please select', '');
     $siteManager = SettingManage::first();
     //dd($siteManager->ministry_id);
     $ministryid = isset($siteManager) ? $siteManager->ministry_id : '';
     $departmentid = isset($siteManager) ? $siteManager->department_id : '';
     return view('backend.settings.default',compact('ministry', 'department', 'ministryid', 'departmentid'));
    }
	
	
	public function saveDefaultSettings(Request $request)
    {
      $settingManager = SettingManage::where('id', 1)->count();
      if($settingManager > 0){
        $siteData['ministry_id'] = $request->ministry_id;
        $siteData['department_id'] = $request->department_id;
        $siteData['status'] = 1;
        SettingManage::where('id', 1)->update($siteData);
      }else{
        //$settingmanage = SettingManage::create($request->all());
        $settingmanage = new SettingManage;
        $settingmanage->id = 1;
        $settingmanage->ministry_id = $request->ministry_id;
        $settingmanage->department_id = $request->department_id;
        $settingmanage->status = 1;
        $settingmanage->save();  
      }
      
     return back()->withFlashSuccess(__('alerts.backend.general.updated'));
    }
	
	
    public function departmentFilter($id)
    {
      $departments = DB::table("departments")
                    ->where("ministry_id",$id)
					 ->where("status",1)
                    ->select("department_name","id")
                    ->pluck('department_name','id');
                return json_encode($departments);
    }
   
	public function feedback()
	{
	    
		$UserFeedbacks = DB::table('UserFeedbacks')->get();
		return view('backend.userfeedback.index',compact('UserFeedbacks'));
	}
	
////////////////////////////////////////////////////////////////////////////////	
	
	public function selfCourse()
    {
	 	$expirydate = DB::table('course_expiry_date')->select('day')->get();
		 $day="";
		 foreach($expirydate as $e){
			$day=$e->day;
		}	
	 	return view('backend.settings.course-expiry',compact('day'));
    }
	
	public function expiryDayCourse(Request $request)
    {
		$day=$request->input('day');
	 	$expiryday = DB::table('course_expiry_date')->count();
		if($expiryday>0){
			$expirydays = DB::table('course_expiry_date')->first();
			$id=$expirydays->id;
			DB::table('course_expiry_date')
            ->where('id', $id)
            ->update(['day' => $day]);
		}else{
			DB::table('course_expiry_date')->insert(['day' => $day]);
		}
		$expirydate = DB::table('course_expiry_date')->select('day')->get();
		 $day="";
		 foreach($expirydate as $e){
			$day=$e->day;
		}
		return back()->withErrors(['Data Update Successfully']);
    }
	

}
