<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Auth\User;
use App\Models\Blog;
use App\Models\Bundle;
use App\Models\Config;
use App\Models\Course;
use App\Models\CourseTimeline;
use App\Models\Faq;
use App\Models\Lesson;
use App\Models\Page;
use App\Models\Reason;
use App\Models\Sponsor;
use App\Models\System\Session;
use App\Models\Tag;
use App\Models\Ministry; 
use App\Models\Departments;
use App\Models\NewsFlash;
use App\Models\Category;
use App\Models\SubCategories;
use App\Models\Testimonial;
use App\Models\Crttraining;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Newsletter;
use DB;
use App\Models\SettingManage;
use App\Models\CourseDepartment;
use App\Models\CourseMinistry;
use Cookie;
use Auth; 
use App\Models\DepartmentCategories;
use Carbon\Carbon;
use App\Models\Track;
use App\Models\Designations;
use App\Models\GuestUserLogin;
use Mail;
use Redirect;
use App\Models\Tracker;
use App\Models\UpdateBanner;
use GuzzleHttp;
use Exception;


/**
 * Class HomeController.
 */ 
class HomeController extends Controller
{
    
    /**
     * @return \Illuminate\View\View
     */

    private $path;

    public function __construct()
    {

        $path = 'frontend';
        if (session()->has('display_type')) {
            if (session('display_type') == 'rtl') {
                $path = 'frontend-rtl';
            } else {
                $path = 'frontend';
            }
        } else if (config('app.display_type') == 'rtl') {
            $path = 'frontend-rtl';
        }
        $this->path = $path;
    }

   public function getdptname(Request $request)
   {
    $department = $request->department;
    $departmentdata  = Departments::where('department_name',$department)->where('status',1)->limit('1')->get();
    if(count($departmentdata)>0){
        $department_id = $departmentdata[0]->id;
        $request->session()->put('department_id', $department_id);
    }else{
        session()->flash('error', "You try a wrong format!");
        return back();
    }
     

   }

    public function loginUrl(Request $request)
    {        
        
        if(isset($_REQUEST['string'])){
                $encrypt_string = $_REQUEST['string'];
        
                $return_response = $_REQUEST['string'];
                //'EA0bVvoZeoFml694noHEHo2uKm71fnJB';
               
                $sSecretKey = 'HYpVZyctZS5k7Awu0Gokwr7bQNQl2FuR';//'LOLeTrBT07QrDAUdaeltQM4Q/TKjrUG2';//
                function m_decrypt($sSecretKey, $return_response) 
                {           
                    $data = $return_response;
                    //syslog(LOG_INFO, $data);
                    $sSecretKey_new = $sSecretKey; //nextcloud 32 bit working/supported with PHP covide19 Secret key
                    $hex2bin = pack("H*", $data);
                //     //$plaintext = mcrypt_decrypt(MCRYPT_RIJNDAEL_128, $sSecretKey_new, $hex2bin, MCRYPT_MODE_ECB);//mcrypt_decrypt not working/supported with PHP 7+ version
                    $plaintext = openssl_decrypt($hex2bin, 'aes-256-ecb',$sSecretKey_new,OPENSSL_RAW_DATA);
                    $plaintext = substr($plaintext, 0, strripos($plaintext, '}') + 1);
                    //$user_rec = json_decode($plaintext);//When User need json
                    $user_rec = json_decode($plaintext);
                //     syslog(LOG_INFO,"key: ".$sSecretKey_new." encrypted: ".$data." decrypted: ".$plaintext);                
                //     #echo '['.$plaintext.']';<br>       
                    return $plaintext;      
                }
                

                $string_param=null;
                if(isset($_SESSION["sessionId"]))
                {
                    $sessionId = trim($_SESSION["sessionId"]);
                }
                if(isset($_REQUEST["string"]))
                {
                      $string_param = trim($_REQUEST["string"]);
                }
                if(isset($_COOKIE["sessionId"]))
                {
                    $cookie_sessionId = trim($_COOKIE["sessionId"]);
                }
                //die;
                
               

                //echo $string_param;
                if(!isset($_SESSION["sessionId"]) || (strcmp($cookie_sessionId, $sessionId)!=0))
                {

                    if($string_param)
                    {
                        $handshake_url = "https://parichay.nic.in/Accounts/openam/login/validateClientToken/".$string_param."/vidyakosh";
                        //$handshake_url = "https://parichay.staging.nic.in:8080/Accounts/openam/login/validateClientToken/".$string_param."/vidyakosh";
                        $ch = curl_init();
                        curl_setopt($ch, CURLOPT_URL, $handshake_url);
                        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
                        //curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);


                        $handshake_response = curl_exec ($ch); // Send the request & save response to $server_output
                       	
					   $err = curl_error($ch);  //if you need
					// dd($err,$handshake_response);
                        curl_close ($ch); // close cURL resource, and free up system resources
                        //echo "\n\n";
						
                      //  echo "handshaking response: ".$handshake_response."\n";
                        
                        
                        if(strcmp($handshake_response,$encrypt_string)==0)
                        {
                            /*echo $logger = $env."Parichay Post Authentication Handshaking Successfull, Decrypting String and Starting Client Service Session Variables"."</br>";
                            syslog(LOG_INFO, $logger);*/
                            
                            $decrypted_data = m_decrypt($sSecretKey, $handshake_response);
                        
                            #echo '<pre>';print_r($decrypted_data);die;
                            if(!$decrypted_data)
                            {
                               /* echo $logger = $env."String Decryption Error";
                                die;*/
                            }
                        
                            //$response = array(json_decode($decrypted_data));
                            
                            //$tokenId = $response[0]->localTokenId;
                            //$browserId = $response[0]->browserId; //Returns First Name
                            //$user_name = $response[0]->userName;
                            // $P_sessionId = $response[0]->sessionId;
                            // $fullName = $response[0]->fullName; //return Email ID           
                            // $email = $response[0]->email;
                            // $firstName = $response[0]->firstName;   //return            
                            // $lastName = $response[0]->lastName; //return            
                            // $_SESSION["email"] = $email;
                            // $_SESSION["fullName"] = $fullName;          
                            // $_SESSION["firstName"] = $firstName;
                            // $_SESSION["lastName"] = $lastName;
                            // $user_name = $response[0]->userName;
                            
                             /*$_SESSION['last_action'] = time();
                             $_SESSION['parameters'] = $response[0];
                             $_SESSION['tokenId'] = $tokenId;
                             $_SESSION['browserId'] = $browserId;*/


                            // $sessionId = $_SESSION["sessionId"] = session_id();
                            // $_SESSION["user_name"] = $user_name;
                            // $_SESSION["P_sessionId"] = $P_sessionId;
                            // $_SESSION['session_timeout'] = time();
                            
                            // $token = md5(uniqid());
                            // $_SESSION["_token"] = $token;
                            $employee_data = m_decrypt($sSecretKey, $return_response);
                            $emploee_detail = json_decode($employee_data);
                            // print_r($emploee_detail);
                            // die();
                            // dd($emploee_detail);
                            $useremail = $emploee_detail->email;
                            $email = $emploee_detail->userName;
                            $sessionId = $emploee_detail->sessionId;
                            $userName = $emploee_detail->userName;
                            $user_id = $emploee_detail->user_id;
                            $browserId = $emploee_detail->browserId;
                            $localTokenId = $emploee_detail->localTokenId;
                            $employeeCode = $emploee_detail->employeeCode;

                            $alternateEmailArray = $emploee_detail->mailAlternateAddress;
                            $equivalentEmailArray = $emploee_detail->mailEquivalentAddress;

                            $totalEmailArray = array_merge($alternateEmailArray,$equivalentEmailArray);
                            $totalEmailArray = array_diff($totalEmailArray,array("",null));
                            $totalEmailArray[] = $useremail;
                            
                            $employeeCode = ltrim($employeeCode, '0');
                            /*if(strlen($employeeCode)=='3'){
                                $employeeCode = "0".$employeeCode;
                            }else{
                                $employeeCode = $employeeCode;
                            }*/
                    
                            // if($employeeCode == 3582 || $useremail == 'rajani@nic.in')
                            // {  
                            //     $alternateEmailArray[] = 'abc@gmail.com';
                            //     $totalEmailArray = array_merge($alternateEmailArray,$equivalentEmailArray);
                            //     $totalEmailArray = array_diff($totalEmailArray,array("",null));
                            //     $userLogin = User::where('email','harminder.singh90@nic.in')->orWhere('emp_code','')->where('active',1)->orderBy('created_at','desc')->first();

                            //     dd($employeeCode,$useremail,$emploee_detail,$totalEmailArray,$alternateEmailArray,$equivalentEmailArray,$user_id,$userLogin);
                            // }

                            session()->put('sessionId', $sessionId);
                            session()->put('userName', $userName);
                            session()->put('tokenId', $localTokenId);
                            session()->put('browserId', $browserId);

                            $minutes = 240;
                            $time=time() + (86400 * 30);
                            Cookie::queue('name', $sessionId, $minutes);
                            Cookie::queue('sessionId', $sessionId, $time);
                            
                            //setcookie("sessionId", $sessionId, time() + (86400 * 30), "/");
                            /*echo $logger = $env."All Session Variable Set, redirecting user to Client Application"."</br>";
                            syslog(LOG_INFO, $logger);*/
                            
                            //header('Location: '.$clientServiceURL2.'/dashboard.php');die;
                            $password = "123456";
                            $response = app('App\Http\Controllers\Frontend\Auth\LoginController')->parichayloginredirect($employeeCode,$user_id,$useremail,$totalEmailArray);
                            
                            if($response=="user/admin-dashboard"){
                               // return redirect('https://vidyakosh.nic.in/public/user/mycourse');
                                return redirect('https://vidyakosh.nic.in/user/mycourse');
                            }elseif($response=="dashboard"){
                               //return redirect('https://vidyakosh.nic.in/public/user/dashboard');
                                return redirect('https://vidyakosh.nic.in/user/dashboard');
                            }elseif($response=="user/superadmin-dashboard"){
                              //return redirect('https://vidyakosh.nic.in/public/user/superadmin-dashboard');
                                return redirect('https://vidyakosh.nic.in/user/superadmin-dashboard');
                            }elseif($response=="user-not-found"){
                               
                                return view('errors.user-not-found');
                            }else{
                               // return redirect('https://vidyakosh-v2.nic.in/public/user/mycourse');
                                return redirect('https://vidyakosh.nic.in/user/mycourse');
                            }
                                
                        }
                        else
                        {
                            //syslog(LOG_INFO, $logger);
                            //header('Location: '.$ParichayURL."/Accounts/Services?service=".$ServiceName);die;
                            header('Location: https://vidyakosh.nic.in/public/');
                        }
                    }
                    else
                    {
                        echo "Client Service Session Doesn't Exist. Redirecting User to Parichay Application for Authentication"."</br>";
                        //syslog(LOG_INFO, $logger);
                        #header('Location: '.$ParichayURL."/Accounts/Services?service=".$ServiceName);die;
                        header('Location: https://vidyakosh.nic.in/public/');
                    }
                }
                
                
            
            
        }else{
            
            
            if(Auth::check() ){
               // return redirect('https://vidyakosh.nic.in/public/user/mycourse');
            
                return redirect('https://vidyakosh.nic.in/user/mycourse');
                        
			}else{
                $value = $request->cookie('name');
               
                if($value!=""){
                    return redirect('https://parichay.nic.in/Accounts/ClientManagement?sessionTimeOut=true&service=vidyakosh');
                    //return redirect('https://parichay.staging.nic.in:8080/Accounts/ClientManagement?sessionTimeOut=true&service=vidyakosh');
                }else{
                   
                	return redirect('https://parichay.nic.in/Accounts/Services?service=vidyakosh');
                   // return redirect('https://parichay.pp.nic.in/Accounts/Services?service=vidyakosh');
                    //return redirect('https://parichay.staging.nic.in:8080/Accounts/Services?service=vidyakosh');
                }
                
            }
        }
        
        
    }

    public function index(Request $request)
    { 
    
        if (request('page')) {
            $page = Page::where('slug', '=', request('page'))
                ->where('published', '=', 1)->first();
            if ($page != "") {
                return view($this->path . '.pages.index', compact('page'));
            }
            abort(404);
        }
        
        $department_id = '0';
        $newsflash = array();
        $news = array();
        $items = array();
        $SubCategories = array();
        if(Auth::check())
        {
            $id = Auth::user()->id;
              $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();
            if($user_details){
                $department_id = $user_details->department_id;          
            }
        }
        if($department_id == 0){
            $department_id = $request->session()->get('department_id');
        }
        if(isset($department_id))
        {
            $departmentdata  = Departments::where('id',$department_id)->where('status',1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $request->session()->put('department_id', $department_id);
            $ministry = Ministry::where('id',$ministry_id)->where('status',1)->first();
            $allministry = Ministry::where('status',1)->get(); 
            $alldepartments = Departments::where('ministry_id',$ministry_id)->where('status',1)->get(); 
            $departments = Departments::where('id',$department_id)->where('status',1)->first(); 
        }
        else
        {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id',$ministry_id)->where('status',1)->first();
            $allministry = Ministry::where('status',1)->get();
            $request->session()->put('department_id', $department_id);
            $alldepartments = Departments::where('ministry_id',$ministry_id)->where('status',1)->get();
            $departments = Departments::where('id',$department_id)->where('status',1)->first();
        }

        $trendingcourse = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                        ->withCount(['lessons','students2'])
                        ->with('ratingCourse')
                        ->where('course_department.department_id',$department_id)
                        ->where('published', '1')
                        ->orderBy('students2_count','desc')
                        ->limit(10)
                        ->get();

        $details = DB::table("course_student")
             ->join('courses','courses.id','=','course_student.course_id')
             ->join('course_department','courses.id','=','course_department.course_id')
             ->select('courses.title as label')
             ->where('course_department.department_id',$department_id)
             ->groupBy('courses.title')
            ->get();
            $chartcourse = "";
            foreach ($details as $detailsdata) {
             $chartcourse .= $detailsdata->label.", ";
            }
		$coursescount = Course::count();
        $crttrainingcount = Crttraining::where('training_type','=', 6)->where('status','=', 1)->where('department_id',$department_id)->count();
        $seminarcount = Crttraining::where('training_type','=', 5)->where('status','=', 1)->where('department_id',$department_id)->count();
        $executivebrifing = Crttraining::where('training_type','=', 3)->where('status','=', 1)->where('department_id',$department_id)->count();
        $designations = Designations::where('status',1)->where('department_id',$department_id)->get();
              
   
        $visitor = DB::table('visitor_count')->count();
        
        $guestUserIPaddress = GuestUserLogin::where('status',1)->pluck('ip_address')->toArray();

        $ongoingTraining = Crttraining::
                join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->join('office_orders', 'crttrainings.id', '=', 'office_orders.training_id')
                ->join('states', 'crttrainings.venue_state_id', '=', 'states.id')
                ->where('crttrainings.status', '=', 1)
                ->whereDate('crttrainings.start_date', '<=', Carbon::now())
                ->where(function ($query) {
                    $query->whereDate('crttrainings.end_date', '>=', Carbon::now())
                        ->orWhereNull('crttrainings.end_date');
                })
                ->select('title', 'start_date', 'end_date', 'tier', 'batch', 'venues.address', 'states.state')
                ->orderBy('start_date', 'asc')
                ->get()
                ->toArray();       

                $upcomingTraining  = Crttraining::
			join('venues', 'crttrainings.venue_id', '=', 'venues.id')
			->join('states', 'crttrainings.venue_state_id', '=', 'states.id')
			->whereDate('crttrainings.start_date', '>', Carbon::now())
            ->where('crttrainings.status', '!=', 0)
			->select(
				DB::raw("CASE WHEN crttrainings.status != 1 THEN CONCAT(title, ' (Tentative)') ELSE title END as title"),
				'start_date',
				'end_date',
				'tier',
				'batch',
				'venues.address',
				'states.state'
			)
			->orderBy('start_date', 'asc')
			->get()
			->toArray();

            $currenthour= date_format(Carbon::now(),"H");
            if($currenthour>=14){
            $webinars = DB::table("webinar_speakers_tbl")
            ->select('present_date','present_by','desg_desc', 'emp_code','email_id','Subject')
            ->whereDate('present_date', '<', Carbon::now()->addDays(1))
            ->count(); 
            }else{
                $webinars = DB::table("webinar_speakers_tbl")
            ->select('present_date','present_by','desg_desc', 'emp_code','email_id','Subject')
            ->whereDate('present_date', '<', Carbon::now())
            ->count();   
            }

            $banners = UpdateBanner::active()->latest()->get();
		   
        return view($this->path . '.index-' . config('theme_layout'), compact('banners','ongoingTraining','upcomingTraining','guestUserIPaddress','ministry','departments','newsflash','items','allministry','alldepartments','SubCategories','logo', 'trendingcourse','coursescount','crttrainingcount','seminarcount','executivebrifing','designations','visitor','webinars'));
    }
    
    public function getFaqs()
    {
        $faq_categories = Category::has('faqs', '>', 0)->get();
        return view($this->path . '.faq', compact('faq_categories'));
    }



    public function getTeachers()
    {
        $recent_news = Blog::orderBy('created_at', 'desc')->take(2)->get();
        $teachers = User::role('teacher')->paginate(12);
        return view($this->path . '.teachers.index', compact('teachers', 'recent_news'));
    }

    public function showTeacher(Request $request)
    {
        $recent_news = Blog::orderBy('created_at', 'desc')->take(2)->get();
        $teacher = User::role('teacher')->where('id', '=', $request->id)->first();
        $courses = NULL;
        if (count($teacher->courses) > 0) {
            $courses = $teacher->courses()->paginate(12);
        }
        return view($this->path . '.teachers.show', compact('teacher', 'recent_news', 'courses'));
    }

    public function getDownload(Request $request)
    {
        if (auth()->check()) {
            $lesson = Lesson::findOrfail($request->lesson);
            $course_id = $lesson->course_id;
            $course = Course::findOrfail($course_id);
            $purchased_course = \Auth::check() && $course->students()->where('user_id', \Auth::id())->count() > 0;
            if ($purchased_course) {
                $file = public_path() . "/storage/uploads/" . $request->filename;

                return Response::download($file);
            }
            return abort(404);

        }
        return abort(404);

    }

    public function searchCourse(Request $request)
    {

        $department_id = '0';
        $subcategory="";
	    $popular="";
        $track="";
	    $categoryname="";
        $subcategoryname="";
        $sortbytrend="";
        $courselevels="";
        $designation="";
        $designations="";
	    $coursetype="";
        $search="";

        if(Auth::check())
        {
            $id = Auth::user()->id;
              $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();

            if($user_details){
                $department_id = $user_details->department_id;          
            }
        }

        if($department_id == 0){
            session('department_id');
            $department_id = session('department_id');
        }
        if(isset($department_id))
        {
            $departmentdata  = Departments::where('id',$department_id)->where('status',1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $ministry = Ministry::where('id',$ministry_id)->where('status',1)->first();
            $allministry = Ministry::where('status',1)->get(); 
             $departments = Departments::where('id',$department_id)->where('status',1)->first();
             $alldepartments = Departments::where('ministry_id',$ministry_id)->where('status',1)->get();  
        }
        else
        {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id',$ministry_id)->where('status',1)->first();
            $allministry = Ministry::where('status',1)->get();
            $request->session()->put('department_id', $department_id);
             $departments = Departments::where('id',$department_id)->where('status',1)->first();
             $alldepartments = Departments::where('ministry_id',$ministry_id)->where('status',1)->get();
        }

       
		if(is_array($request->selecttrack)){
                session()->flash('error', "You try a wrong format!");
                return back();
            }else{
                $trackid = (int)htmlspecialchars(base64_decode($request->selecttrack));
            }

            if(is_array($request->category)){
                session()->flash('error', "You try a wrong format!");
                return back();
            }else{
                $categoryid = (int)htmlspecialchars(base64_decode($request->category));
            }

            if(is_array($request->subcategory)){
                session()->flash('error', "You try a wrong format!");
                return back();
            }else{
                $subcategoryid = (int)htmlspecialchars(base64_decode($request->subcategory));
            }

            if(is_array($request->sortbyrating)){
                session()->flash('error', "You try a wrong format!");
                return back();
            }else{
                $sortbyrating = (int)htmlspecialchars(base64_decode($request->sortbyrating));
            }

            if(is_array($request->sortbytrend)){
                session()->flash('error', "You try a wrong format!");
                return back();
            }else{
                $sortbytrend = htmlspecialchars(base64_decode($request->sortbytrend));
            }

            if(is_array($request->courselevel)){
                session()->flash('error', "You try a wrong format!");
                return back();
            }else{
                $courselevels = (int)htmlspecialchars(base64_decode($request->courselevel));
            }

            if(is_array($request->designation)){
                session()->flash('error', "You try a wrong format!");
                return back();
            }else{
                $designation = (int)htmlspecialchars(base64_decode($request->designation));
            }

            if(is_array($request->coursetype)){
                session()->flash('error', "You try a wrong format!");
                return back();
            }else{
                $coursetype = (int)htmlspecialchars(base64_decode($request->coursetype));
            }

        if ($request->selecttrack != null) {
            
            //$track =DB::table('tracks')Track::find((int)$request->selecttrack);
            
            
            
            
    
            $subcategory_arraydata = array();
            $category_arraydata = array();
            $courses = array();
            
            if($request->category != null){
                $category = Category::find((int)$categoryid);
            } else {
                $category = Category::all();
				
			}
			
			
            //$courses = DB::table('courses') ->where('published', '=', 1)->get();
            
            
            if($request->subcategory != null){
                if(DB::table('sub_categories')->where('status', '=', 1)->where('id','=',$subcategoryid)->count()>0){
                    $subcategory_arraydata = DB::table('sub_categories')->where('status', '=', 1)->where('id','=',$subcategoryid)->first();
                    $subcategoryid= $subcategory_arraydata->id;
                }else{
                    session()->flash('error', "You try a wrong format!");
                    return back();
                }
                
                $courses = $category->courses()->where(function ($query) use ($request) {
                        $query->where('title', 'LIKE', '%' . $request->q . '%');
                        $query->orWhere('description', 'LIKE', '%' . $request->q . '%');
                       
                    })
                        ->where('published', '=', 1)
                        ->orderBy('title')
                        ->where('sub_cat_id', '=', $subcategoryid)
                        ->where('published', '=', 1)
						
                        //->where($type, '=', 1)
                        ->when($courselevels, function ($query, $courselevels) {
                            if($courselevels != null){
                                return $query->where('difficulty_id', $courselevels);

                            }
                        })
                        ->when($sortbytrend, function ($query, $sortbytrend) {
                            $types = ['popular', 'trending', 'featured'];
                            if(in_array($sortbytrend, $types)){
                                return $query->where($sortbytrend, '1');
                            }
                        })
                    ->when($coursetype, function ($query, $coursetype) {
                            if($coursetype != null){
                                return $query->where('course_type_id', $coursetype);
                            }
                        })
                    ->when($designation, function($query, $designation){
                    if($designation != null){
                        return $query->join('course_designation','courses.id','=','course_designation.course_id')->where('course_designation.designation_id',$designation);
                    }
                    })
                    ->paginate(12);
            
                
                
                $coursecountt = $category->courses()->where(function ($query) use ($request) {
                        $query->where('title', 'LIKE', '%' . $request->q . '%');
                        $query->orWhere('description', 'LIKE', '%' . $request->q . '%');
                       
                    })
                        ->where('published', '=', 1)
                        ->orderBy('title')
                        ->where('sub_cat_id', '=', $subcategoryid)
                        ->where('published', '=', 1)
                        
                        //->where($type, '=', 1)
                        ->when($courselevels, function ($query, $courselevels) {
                            if($courselevels != null){
                                return $query->where('difficulty_id', $courselevels);

                            }
                        })
                        ->when($sortbytrend, function ($query, $sortbytrend) {
                            $types = ['popular', 'trending', 'featured'];
                            if(in_array($sortbytrend, $types)){
                                return $query->where($sortbytrend, '1');
                            }
                        })
                    ->when($coursetype, function ($query, $coursetype) {
                            if($coursetype != null){
                                return $query->where('course_type_id', $coursetype);
                            }
                        })
                    ->when($designation, function($query, $designation){
                    if($designation != null){
                        return $query->join('course_designation','courses.id','=','course_designation.course_id')->where('course_designation.designation_id',$designation);
                    }
                    })
                    ->count();

                $track = DB::table('tracks')->where('id',$trackid)->first();
                $categoryname = Category::where('id',$categoryid)->first();
                $subcategoryname = SubCategories::where('id',$subcategoryid)->first();
                $sortbytrend = $sortbytrend;
                $courselevel = DB::table('course_difficulty')->where('id',$courselevels)->first();
                $designations = Designations::where('id',$designation)->first();
                $coursetype = $coursetype;
                
            }
            else if($request->category != null){
                if(DB::table('categories')->where('status', '=', 1)->where('id','=',$categoryid)->count()>0){
                    $category_arraydata = DB::table('categories')->where('status', '=', 1)->where('id','=',$categoryid)->first();
                    $categoryid= $category_arraydata->id;
                }else{
                    session()->flash('error', "You try a wrong format!");
                    return back();
                }

                $courses = $category->courses()->where(function ($query) use ($request) {
                        $query->where('title', 'LIKE', '%' . $request->q . '%');
                        $query->orWhere('description', 'LIKE', '%' . $request->q . '%');
                        
                       
                        })
                        ->where('published', '=', 1)
                    
                        //->where($type, '=', 1)
                        ->when($courselevels, function ($query, $courselevels) {
                            if($courselevels != null){
                                return $query->where('difficulty_id', $courselevels);
                            }
                        })
                    
                        ->when($sortbytrend, function ($query, $sortbytrend) {
                            $types = ['popular', 'trending', 'featured'];
                            if(in_array($sortbytrend, $types)){
                                return $query->where($sortbytrend, '1');
                            }
                        })
                    ->when($coursetype, function ($query, $coursetype) {
                            if($coursetype != null){
                                return $query->where('course_enrollment_type_id', $coursetype);
                            }
                        })
                    ->when($designation, function($query, $designation){
                    if($designation != null){
                        return $query->join('course_designation','courses.id','=','course_designation.course_id')->where('course_designation.designation_id',$designation);
                    }
                    })
                        ->where('category_id', '=', $categoryid)
                        ->orderBy('title')
                        ->paginate(12);
                
                
                $coursecountt = $category->courses()->where(function ($query) use ($request) {
                        $query->where('title', 'LIKE', '%' . $request->q . '%');
                        $query->orWhere('description', 'LIKE', '%' . $request->q . '%');
                        
                       
                        })
                        ->where('published', '=', 1)
                    
                        //->where($type, '=', 1)
                        ->when($courselevels, function ($query, $courselevels) {
                            if($courselevels != null){
                                return $query->where('difficulty_id', $courselevels);
                            }
                        })
                    
                        ->when($sortbytrend, function ($query, $sortbytrend) {
                            $types = ['popular', 'trending', 'featured'];
                            if(in_array($sortbytrend, $types)){
                                return $query->where($sortbytrend, '1');
                            }
                        })
                    ->when($coursetype, function ($query, $coursetype) {
                            if($coursetype != null){
                                return $query->where('course_enrollment_type_id', $coursetype);
                            }
                        })
                    ->when($designation, function($query, $designation){
                    if($designation != null){
                        return $query->join('course_designation','courses.id','=','course_designation.course_id')->where('course_designation.designation_id',$designation)->groupBy('course_designation.designation_id');
                    }
                    })
                        ->where('category_id', '=', $categoryid)
                        ->orderBy('title')
                        ->count();
                        $track = DB::table('tracks')->where('id',$trackid)->first();
                        $categoryname = Category::where('id',$categoryid)->first();
                        $sortbytrend = $sortbytrend;
                        $courselevel = DB::table('course_difficulty')->where('id',$courselevels)->first();
                        $designations = Designations::where('id',$designation)->first();
                        $coursetype = $coursetype;
                    
                
            } else if($request->selecttrack){
                $courses = Course::join('categories', 'categories.id', '=', 'courses.category_id')
							->join('tracks', 'tracks.id', '=', 'categories.track_id')
							->where('categories.track_id',$trackid)
                        	
						
				//->where('title', 'LIKE', '%' . $request->q . '%')
                        //->orWhere('description', 'LIKE', '%' . $request->q . '%')
                    
                    
                        //->where($type, '=', 1)
                        ->when($courselevels, function ($query, $courselevels) {
                            if($courselevels != null){
                                return $query->where('difficulty_id', $courselevels);
                            }
                        })
                    
                        ->when($sortbytrend, function ($query, $sortbytrend) {
                            $types = ['popular', 'trending', 'featured'];
                            if(in_array($sortbytrend, $types)){
                                return $query->where($sortbytrend, '1');
                            }
                        }) 
                        ->when($coursetype, function ($query, $coursetype) {
                            if($coursetype != null){
                                return $query->where('course_enrollment_type_id', $coursetype);
                            }
                        })
                        ->when($designation, function($query, $designation){
                            if($designation != null){
                                return $query->join('course_designation','courses.id','=','course_designation.course_id')->where('course_designation.designation_id',$designation);
                            }
                        })
                        ->where('courses.published', '=', 1)
                        ->orderBy('title')
                        ->paginate(12);
               //dd($courses);
                        $coursecountt  = Course::join('categories', 'categories.id', '=', 'courses.category_id')
                        ->where('categories.track_id',$trackid)
                        //->where('title', 'LIKE', '%' . $request->q . '%')
                        //->orWhere('description', 'LIKE', '%' . $request->q . '%')
                    
                    
                        //->where($type, '=', 1)
                        ->when($courselevels, function ($query, $courselevels) {
                            if($courselevels != null){
                                return $query->where('difficulty_id', $courselevels);
                            }
                        })
                    
                        ->when($sortbytrend, function ($query, $sortbytrend) {
                            $types = ['popular', 'trending', 'featured'];
                            if(in_array($sortbytrend, $types)){
                                return $query->where($sortbytrend, '1');
                            }
                        }) 
                        ->when($coursetype, function ($query, $coursetype) {
                            if($coursetype != null){
                                return $query->where('course_enrollment_type_id', $coursetype);
                            }
                        })
                        ->when($designation, function($query, $designation){
                            if($designation != null){
                                return $query->join('course_designation','courses.id','=','course_designation.course_id')->where('course_designation.designation_id',$designation)->groupBy('course_designation.designation_id');
                            }
                        })
                        ->where('published', '=', 1)
                        ->orderBy('title')
                        ->count();
				
                $track = DB::table('tracks')->where('id',$trackid)->first();
                $sortbytrend = $sortbytrend;
                $courselevel = DB::table('course_difficulty')->where('id',$courselevels)->first();
                $designations = Designations::where('id',$designation)->first();
                $coursetype = $coursetype;
                        
            }else {
                $courses = $category->courses()->where(function ($query) use ($request) {
                        $query->where('title', 'LIKE', '%' . htmlspecialchars($request->q) . '%');
                        $query->orWhere('description', 'LIKE', '%' . htmlspecialchars($request->q) . '%');
                       
        
                        })
                        ->where('published', '=', 1)
                        ->orderBy('title')
						
                        ->paginate(12); 
                $coursecountt  = $category->courses()->where(function ($query) use ($request) {
                        $query->where('title', 'LIKE', '%' . htmlspecialchars($request->q) . '%');
                        $query->orWhere('description', 'LIKE', '%' . htmlspecialchars($request->q) . '%');
                       
        
                        })
                        ->where('published', '=', 1)
                        ->orderBy('title')
                        ->count();  
            }
            
                    
            /*$subcategory = SubCategories::where('cat_id','=', $request->category)->get();
            $types = ['popular', 'trending', 'featured'];
            if ($category) {
                if (in_array(request('type'), $types)) {
                    $type = request('type');
                    $courses = $category->courses()->where(function ($query) use ($request) {
                        $query->where('title', 'LIKE', '%' . $request->q . '%');
                        $query->orWhere('description', 'LIKE', '%' . $request->q . '%');
                    })
                        ->whereIn('id', $ids)
                        ->where('published', '=', 1)
                        ->where($type, '=', 1)
                        ->paginate(12);
                } else {
                    $courses = $category->courses()
                        ->where(function ($query) use ($request) {
                            $query->where('title', 'LIKE', '%' . $request->q . '%');
                            $query->orWhere('description', 'LIKE', '%' . $request->q . '%');
                        })
                        ->where('published', '=', 1)
                        ->whereIn('id', $ids)
                        ->paginate(12);
                }

            }*/

        }else if($request->sortbytrend == "cG9wdWxhcg=="){
            $course = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
            			->where('course_department.department_id',$department_id)
                        ->where('courses.published', '=', 1)
                        ->where('courses.popular', '=', 1);
            			if(request('coursetype') != ""){
                                $courses=$course->where('course_enrollment_type_id', '=', $coursetype)->orderBy('title')->paginate(12);
                                $coursetype = base64_decode($coursetype);
                        }if(request('courselevels') != ""){
                        	$courses=$course->where('difficulty_id', '=', $courselevels)
                        					->orderBy('title')
                                            ->paginate(12);
                            $courselevel = DB::table('course_difficulty')->where('id',$courselevels)->first();
                        }if(request('designation') != ""){
                        	$courses=$course->join('course_designation', 'courses.id', '=', 'course_designation.course_id')
                                            ->where('course_designation.designation_id', '=', $designation)->orderBy('title')->paginate(12);
                            $designations = Designations::where('id',$designation)->first();
                        }else{
                                $courses=$course->orderBy('title')
                                                ->paginate(12);
                        }
                        $sortbytrend="popular"; 
            $coursecount = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                        ->where('course_department.department_id',$department_id)
                        ->where('courses.published', '=', 1)
                        ->where('courses.popular', '=', 1);
		            			if(request('coursetype') != ""){
                                $coursecountt=$coursecount->where('course_enrollment_type_id', '=', $coursetype)->orderBy('title')->count();
                                
                                }if(request('courselevel') != ""){
                                    $coursecountt=$coursecount->where('difficulty_id', '=', $courselevels)
                                                    ->orderBy('title')
                                                    ->count();
                                }if(request('designation') != ""){
                                    $coursecountt=$coursecount->join('course_designation', 'courses.id', '=', 'course_designation.course_id')
                                            ->where('course_designation.designation_id', '=', $designation)
                                            ->orderBy('title')->count();
                                }else{
                                        $coursecountt=$coursecount->orderBy('title')
                                                        ->count();
                                       
                                }
                               
        }else if($request->sortbytrend == "dHJlbmRpbmc="){
            $course = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                        ->where('course_department.department_id',$department_id)
                        ->where('courses.published', '=', 1)
                        ->where('courses.trending', '=', 1);
                        if(request('coursetype') != ""){
                                $courses=$course->where('course_enrollment_type_id', '=', $coursetype)->orderBy('title')->paginate(12);
                                $coursetype = $coursetype;
                        }if(request('courselevel') != ""){
                            $courses=$course->where('difficulty_id', '=', $courselevels)
                                            ->orderBy('title')
                                            ->paginate(12);
                            $courselevel = DB::table('course_difficulty')
                                            ->where('id',$courselevels)->first();
                        }if(request('designation') != ""){
                            $courses=$course->join('course_designation', 'courses.id', '=', 'course_designation.course_id')
                                            ->where('course_designation.designation_id', '=', $designation)->orderBy('title')->paginate(12);
                            $designations = Designations::where('id',$designation)->first();
                        }else{
                                $courses=$course->orderBy('title')
                                                ->paginate(12);
                        }
                        $sortbytrend="trending"; 
            $coursecount = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                        ->where('course_department.department_id',$department_id)
                        ->where('courses.published', '=', 1)
                        ->where('courses.trending', '=', 1);
                                if(request('coursetype') != ""){
                                $coursecountt=$coursecount->where('course_enrollment_type_id', '=', $coursetype)->orderBy('title')->count();
                                
                                }if(request('courselevel') != ""){
                                    $coursecountt=$coursecount->where('difficulty_id', '=', $courselevels)
                                                    ->orderBy('title')
                                                    ->count();
                                }if(request('designation') != ""){
                                    $coursecountt=$coursecount->join('course_designation', 'courses.id', '=', 'course_designation.course_id')
                                            ->where('course_designation.designation_id', '=', $designation)->orderBy('title')->count();
                                }else{
                                        $coursecountt=$coursecount->orderBy('title')->count();
                                }
        }else if($request->sortbytrend == "ZmVhdHVyZWQ="){
            $course = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                        ->where('course_department.department_id',$department_id)
                        ->where('courses.published', '=', 1)
                        ->where('courses.featured', '=', 1);
                        if(request('coursetype') != ""){
                                $courses=$course->where('course_enrollment_type_id', '=', $coursetype)
                                                ->orderBy('title')->paginate(12);
                                $coursetype = $coursetype;
                        }if(request('courselevel') != ""){
                            $courses=$course->where('difficulty_id', '=', $courselevels)
                                            ->orderBy('title')
                                            ->paginate(12);
                            $courselevel = DB::table('course_difficulty')
                                            ->where('id',$courselevels)->first();
                        }if(request('designation') != ""){
                            $courses=$course->join('course_designation', 'courses.id', '=', 'course_designation.course_id')
                                            ->where('course_designation.designation_id', '=', $designation)->orderBy('title')->paginate(12);
                            $designations = Designations::where('id',$designation)->first();
                        }else{
                                $courses=$course->orderBy('title')->paginate(12);
                        }
                        $sortbytrend="featured"; 
            $coursecount = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                        ->where('course_department.department_id',$department_id)
                        ->where('courses.published', '=', 1)
                        ->where('courses.featured', '=', 1);
                                if(request('coursetype') != ""){
                                $coursecountt=$coursecount->where('course_enrollment_type_id', '=', $coursetype)->orderBy('title')->count();
                                
                                }if(request('courselevel') != ""){
                                    $coursecountt=$coursecount->where('difficulty_id', '=', $courselevels)
                                                    ->orderBy('title')
                                                    ->count();
                                }if(request('designation') != ""){
                                    $coursecountt=$coursecount->join('course_designation', 'courses.id', '=', 'course_designation.course_id')
                                            ->where('course_designation.designation_id', '=', $designation)->orderBy('title')->count();
                                }else{
                                        $coursecountt=$coursecount->orderBy('title')
                                                        ->count();
                                       
                                }
        }else if($request->courselevel != ""){

            $course =  Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                        ->where('course_department.department_id',$department_id)
                        ->where('courses.difficulty_id', $courselevels)
                        
                        ->where('courses.published', '=', 1);
                        if(request('coursetype') != ""){
                                $courses=$course->where('course_enrollment_type_id', '=', $coursetype)->paginate(12);
                                $coursetype=$coursetype;
                        }if(request('designation') != ""){
                                $courses=$course->join('course_designation', 'courses.id', '=', 'course_designation.course_id')
                                                ->where('course_designation.designation_id', '=', $designation)
                                                ->paginate(12);
                                $designations = Designations::where('id',$designation)->first();
                        }else{
                                $courses=$course->orderBy('title')
                                                ->paginate(12);
                        }
                       $courselevel = DB::table('course_difficulty')->where('id',$courselevels)->first();
            $coursecount = DB::table('courses')
                            ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                            ->where('courses.difficulty_id', $courselevels)
                            ->where('course_department.department_id',$department_id)
                            ->where('courses.published', '=', 1);
                            if(request('coursetype') != ""){
                                $coursecountt=$coursecount->where('course_enrollment_type_id', '=', $coursetype)->count();
                            }if(request('designation') != ""){
                                $coursecountt=$coursecount->join('course_designation', 'courses.id', '=', 'course_designation.course_id')
                                                            ->where('course_designation.designation_id', '=', $designation)
                                                            ->count();
                            }else{
                                $coursecountt=$coursecount->orderBy('title')
                                                ->count();
                            }
                           //dd($coursecountt); 
        }else if($request->designation != ""){
            $course = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                        ->where('course_department.department_id',$department_id)
                        ->join('course_designation', 'courses.id', '=', 'course_designation.course_id')
            			->where('course_designation.designation_id', '=', $designation)
                        ->groupBy('course_designation.course_id')
                        ->where('published', 1);
            			if(request('coursetype') != ""){
                                $courses=$course->where('course_enrollment_type_id', '=', $coursetype)->orderBy('title')->paginate(12);
                                $coursetype=base64_decode(request('coursetype'));
                        }else{
                                $courses=$course->orderBy('title')
                                				 ->paginate(12);
                        }
                        $designations = Designations::where('id',$designation)->first();
            $coursecount = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                            ->where('course_department.department_id',$department_id)
                            ->join('course_designation', 'courses.id', '=', 'course_designation.course_id')
           					->where('course_designation.designation_id', '=', $designation)
                            ->where('published', 1);
           					if(request('coursetype') != ""){
                                $coursecountt=$coursecount->where('course_enrollment_type_id', '=', $coursetype)->orderBy('title')->count();
                            }else{
                                $coursecountt=$coursecount->orderBy('title')
                                				->count();
                            }
        }else if($request->coursetype != ""){

            $courses = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                        ->where('course_department.department_id',$department_id)
                        ->where('course_enrollment_type_id', $coursetype)
                        ->where('published', '=', 1)
                        ->orderBy('title')
                        ->paginate(12);
                        $coursetype=base64_decode(request('coursetype'));
                       
            $coursecountt = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                        ->where('course_department.department_id',$department_id)
                        ->where('course_enrollment_type_id', $coursetype)
                        ->where('published', '=', 1)
                        ->orderBy('title')
                        ->count(); 
        }else {

            $s = ctype_alnum($request->q);
            if($s == "true"){
                if(isset($request->q) && !empty($request->q)){
                $courses = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                            ->join('tracks','tracks.id','courses.track_id')->where('tracks.published',1)->where('status', '=', 1)
                            ->where('course_department.department_id',$department_id)
                	        //->Where('title', 'RLIKE', '[[:<:]]'.$request->q.'[[:>:]]')
                	        //->orWhere('description', 'RLIKE', '[[:<:]]'.$request->q.'[[:>:]]')
                            //->where(function ($query) use($request) { $query->where('title', 'RLIKE', '[[:<:]]'.htmlspecialchars($request->input('q')).'[[:>:]]')->orwhere('description', 'RLIKE', '[[:<:]]'.htmlspecialchars($request->input('q')).'[[:>:]]'); })
                            ->where(function ($query) use($request) { $query->where('title', 'RLIKE', '[[:<:]]'.htmlspecialchars($request->input('q')).'[[:>:]]'); })
                            ->where('courses.published', '=', 1)
                            ->orderBy('title')
                            ->paginate(12);
    						
                $coursecountt  = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                                ->join('tracks','tracks.id','courses.track_id')->where('tracks.published',1)->where('status', '=', 1)
                                ->where('course_department.department_id',$department_id)
                                //->Where('title', 'RLIKE', '[[:<:]]'.$request->q.'[[:>:]]')
                	            //->orWhere('description', 'RLIKE', '[[:<:]]'.$request->q.'[[:>:]]')
                                ->where(function ($query) use($request) { $query->where('title', 'RLIKE', '[[:<:]]'.htmlspecialchars($request->q).'[[:>:]]'); })
                                ->where('courses.published', '=', 1)
                                ->orderBy('title')
                                ->count();
                    $search=htmlspecialchars($request->q);
                }else{
                    return Redirect::back()->with('error', 'You try a wrong format!');
                }
            }else{
                return Redirect::back()->with('error', 'You try a wrong format!');
            }

        }
        
        

        $categories = Category::join('tracks','tracks.id','categories.track_id')->where('tracks.published',1)->where('categories.status', '=', 1)->get();
        $coursescount = Course::count();
        $q = htmlspecialchars($request->q);
        $recent_news = Blog::orderBy('created_at', 'desc')->take(2)->get();


        $usercount = User::join('user_details','users.id','=','user_details.user_id')->where('user_details.department_id',$department_id)->count();;
        $crttrainingcount = Crttraining::count();
        $crtcurrentcount = Crttraining::whereYear('created_at','=', now()->year)->count();
        $executivebrifing = Crttraining::where('training_type','=', 2)->count();
        $tracks = DB::table('tracks')->where('department_id','=',$department_id)->where('status','=',1)->where('published',1)->get();
        $designation = Designations::where('status',1)->where('department_id','=',$department_id)->get();
        $usercreated = DB::table('user_details')->select('created_at')->latest('created_at');
        $lastupdateddate = DB::table('courses')->select('created_at')->latest('created_at')->union($usercreated)->first();
        $visitor = DB::table('visitor_count')->count();
        $level = DB::table('course_difficulty')->where('status','=',1)->select('id','name')->get();

        $guestUserIPaddress = GuestUserLogin::where('status',1)->pluck('ip_address')->toArray();
        
        return view($this->path . '.search-result.courses', compact('guestUserIPaddress','courses', 'q', 'recent_news', 'categories','ministry','departments','allministry','alldepartments','logo','coursescount','usercount','crttrainingcount','crtcurrentcount','executivebrifing','subcategory','tracks','designation','level','coursecountt','popular','track','categoryname','subcategoryname','track','sortbytrend','courselevels','designations','coursetype','lastupdateddate','visitor','search'));
    }


    public function searchBundle(Request $request)
    {

        if (request('type') == 'popular') {
            $bundles = Bundle::withoutGlobalScope('filter')->where('published', 1)->where('popular', '=', 1)->orderBy('id', 'desc')->paginate(12);

        } else if (request('type') == 'trending') {
            $bundles = Bundle::withoutGlobalScope('filter')->where('published', 1)->where('trending', '=', 1)->orderBy('id', 'desc')->paginate(12);

        } else if (request('type') == 'featured') {
            $bundles = Bundle::withoutGlobalScope('filter')->where('published', 1)->where('featured', '=', 1)->orderBy('id', 'desc')->paginate(12);

        } else {
            $bundles = Bundle::withoutGlobalScope('filter')->where('published', 1)->orderBy('id', 'desc')->paginate(12);
        }


        if ($request->category != null) {
            $category = Category::find((int)$request->category);
            $ids = $category->bundles->pluck('id')->toArray();
            $types = ['popular', 'trending', 'featured'];
            if ($category) {

                if (in_array(request('type'), $types)) {
                    $type = request('type');
                    $bundles = $category->bundles()->where(function ($query) use ($request) {
                        $query->where('title', 'LIKE', '%' . $request->q . '%');
                        $query->orWhere('description', 'LIKE', '%' . $request->q . '%');
                    })
                        ->whereIn('id', $ids)
                        ->where('published', '=', 1)
                        ->where($type, '=', 1)
                        ->paginate(12);
                } else {
                    $bundles = $category->bundles()
                        ->where(function ($query) use ($request) {
                            $query->where('title', 'LIKE', '%' . $request->q . '%');
                            $query->orWhere('description', 'LIKE', '%' . $request->q . '%');
                        })
                        ->where('published', '=', 1)
                        ->whereIn('id', $ids)
                        ->paginate(12);
                }

            }

        } else {
            $bundles = Bundle::where('title', 'LIKE', '%' . $request->q . '%')
                ->orWhere('description', 'LIKE', '%' . $request->q . '%')
                ->where('published', '=', 1)
                ->paginate(12);

        }

        $categories = Category::where('status', '=', 1)->get();


        $q = $request->q;
        $recent_news = Blog::orderBy('created_at', 'desc')->take(2)->get();
        $guestUserIPaddress = GuestUserLogin::where('status',1)->pluck('ip_address')->toArray();

        return view($this->path . '.search-result.bundles', compact('guestUserIPaddress','bundles', 'q', 'recent_news', 'categories'));
    }

    public function searchBlog(Request $request)
    {
        $blogs = Blog::where('title', 'LIKE', '%' . $request->q . '%')
            ->paginate(12);
        $categories = Category::has('blogs')->where('status', '=', 1)->paginate(10);
        $popular_tags = Tag::has('blogs', '>', 4)->get();


        $q = $request->q;
        return view($this->path . '.search-result.blogs', compact('blogs', 'q', 'categories', 'popular_tags'));
    }


    public function pilofselflearning(Request $request)
    { 
        $department_id = '0';
        $items = array();
        $SubCategories = array();
        $crtcount="";
        if(Auth::check())
        {
            $id = Auth::user()->id;
              $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();
            if($user_details){
                $department_id = $user_details->department_id;          
            }
        }
        if($department_id == 0){
            $department_id = session('department_id');;
        }
        if(isset($department_id))
        {
            $departmentdata  = Departments::where('id',$department_id)->where('status',1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $ministry = Ministry::where('id',$ministry_id)->where('status',1)->first();
            $allministry = Ministry::where('status',1)->get(); 
            $alldepartments = Departments::where('ministry_id',$ministry_id)->where('status',1)->get(); 
            $departments = Departments::where('id',$department_id)->where('status',1)->first(); 
        }
        else
        {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id',$ministry_id)->where('status',1)->first();
            $allministry = Ministry::where('status',1)->get();
            $request->session()->put('department_id', $department_id);
            $alldepartments = Departments::where('ministry_id',$ministry_id)->where('status',1)->get();
            $departments = Departments::where('id',$department_id)->where('status',1)->first();
        }
            $coursescount = Course::join('course_department','courses.id','=','course_department.course_id')->where('course_department.department_id',$department_id)->count();
          $crttrainingcount = Crttraining::where('training_type','=', 6)->where('department_id',$department_id)->count();
          $seminarcount = Crttraining::where('training_type','=', 5)->where('department_id',$department_id)->where('status','=', 1)->count();
          $executivebrifing = Crttraining::where('training_type','=', 3)->where('department_id',$department_id)->where('status','=', 1)->count();
        $usercreated = DB::table('user_details')->select('created_at')->latest('created_at');
        $lastupdateddate = DB::table('courses')->select('created_at')->latest('created_at')->union($usercreated)->first();
        $visitor = DB::table('visitor_count')->count();
        
        return view($this->path . '.banner.pilofselflearning',compact('ministry','departments','allministry','alldepartments','logo','coursescount','crtcount','crttrainingcount','seminarcount','executivebrifing','lastupdateddate','visitor'));
    }

    public function beneficiaries(Request $request)
    {
        $department_id = '0';
        $items = array();
        $SubCategories = array();
        if(Auth::check())
        {
            $id = Auth::user()->id;
              $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();
            if($user_details){
                $department_id = $user_details->department_id;          
            }
        }
        if($department_id == 0){
            $department_id = session('department_id');;
        }
        if(isset($department_id))
        {
            $departmentdata  = Departments::where('id',$department_id)->where('status',1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $ministry = Ministry::where('id',$ministry_id)->where('status',1)->first();
            $allministry = Ministry::where('status',1)->get(); 
            $alldepartments = Departments::where('ministry_id',$ministry_id)->where('status',1)->get(); 
            $departments = Departments::where('id',$department_id)->where('status',1)->first(); 
        }
        else
        {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id',$ministry_id)->where('status',1)->first();
            $allministry = Ministry::where('status',1)->get();
            $request->session()->put('department_id', $department_id);
            $alldepartments = Departments::where('ministry_id',$ministry_id)->where('status',1)->get();
            $departments = Departments::where('id',$department_id)->where('status',1)->first();
        }
        $coursescount = Course::count();
        $usercreated = DB::table('user_details')->select('created_at')->latest('created_at');
        $lastupdateddate = DB::table('courses')->select('created_at')->latest('created_at')->union($usercreated)->first();
        $visitor = DB::table('visitor_count')->count();
        
        /*!!!!!!!!*/
        
        return view($this->path . '.banner.beneficiaries',compact('ministry','departments','allministry','alldepartments','logo','coursescount','lastupdateddate','visitor'));
    }
    
    public function beneficiaries_ajax(){
        $attendedCrt = DB::table('tab_training_status')
                       ->select('crt_id')
                       ->where('status',1)
                       ->groupBy('crt_id')
                       ->get();
        
        $divisionArr = array();
        foreach ($attendedCrt as $key => $value) {
            $getUser = DB::table('tab_training_status')->select('user_id')->where('status',1)->where('crt_id',$value->crt_id)->get();
            foreach ($getUser as $ukey => $uval) {
                $getDivision = DB::table('user_details')
                        ->join('organization_departments','user_details.organisationaldept_id','organization_departments.id')
                        ->select('organisationaldept_id')
                        ->where('user_details.user_id',$uval->user_id)
                        ->where('organization_departments.is_group',0)
                        ->get();
                if(count($getDivision) > 0){
                $divisionArr[] = $getDivision[0]->organisationaldept_id;
            }
        }
        }
        $divisions = array_count_values( $divisionArr );
        arsort($divisions);
        $divisions = array_slice($divisions, 0, 10,TRUE);
        $chartDIvisionArr = array();
        foreach ($divisions as $division => $divisionCnt) {
            $crtTraining = 0;
            $seminar = 0;
            $executiveBriefing = 0;
            $eLearning = 0;
            
            $getDivUser = DB::table('user_details')
                    ->join('tab_training_status','user_details.user_id','tab_training_status.user_id')
                    ->select('tab_training_status.user_id','tab_training_status.crt_id')
                    ->where('user_details.organisationaldept_id',$division)
                    ->where('tab_training_status.status',1)
                    ->get();
            
            $userArr = array();
            foreach ($getDivUser as $crtkey => $crtval) {
                $crt = DB::table('crttrainings')
                        ->where('id',$crtval->crt_id)
                        ->select('training_type')->first();
                $userArr[]=$crtval->user_id;
                
                /*For CRT Training*/
                if($crt->training_type == 6){
                    $crtTraining = $crtTraining + 1;
                }
                /*For Executive Briefing*/
                if($crt->training_type == 3){
                    $executiveBriefing = $executiveBriefing + 1;
                }
                /*For Seminars*/
                if($crt->training_type == 5){
                    $seminar = $seminar + 1;
                }
            }
            
            $userArr = array_unique($userArr);
            foreach ($userArr as $uid) {
            //                $completed_course = \DB::table('chapter_students')->select("course_id")->where('user_id',$uid)->groupBy('course_id')->get();
                $orders = Order::where('status', '=', 1)
                        ->where('user_id', '=', $uid)
                        ->pluck('id');
                
                $courses_id = OrderItem::whereIn('order_id', $orders)
                        ->where('item_type', '=', "App\Models\Course")
                        ->pluck('item_id');
                
                $purchased_courses = Course::whereIn('id', $courses_id)->get();
                if(count($purchased_courses)>0){
                    foreach($purchased_courses as $item){
                        /*For Course Progress*/
                        $completed_lessons = DB::table('chapter_students')->where('course_id', $item->id)->where('user_id', $uid)->get()->pluck('model_id')->toArray();
                       
                        if (count($completed_lessons) > 0) {
                            if(count($completed_lessons)>1){
                                $progress = intval(count($completed_lessons) / $item->courseTimeline->count() * 100);
                            }
                            else
                            {
                                $progress = 100;
                            }

                        } else {
                            $progress = 0;
                        }
                        /*isUserCertified*/
                        $certifiedStatus = 0;
                        $certified = DB::table('certificates')->where('course_id', '=', $item->id)->where('user_id', $uid)->first();
                        if ($certified != null) {
                            $certifiedStatus = 1;
                        }
                        if($progress == 100 && $certifiedStatus == 1){
                    $eLearning = $eLearning + 1;
        }
            }
                }
            }
            $chartDIvisionArr[$division] = array($crtTraining, $executiveBriefing, $seminar, $eLearning);
        }
        $labelArr = array();
        $dataArr = array(
                            array("label"=>"CRT Training","backgroundColor"=>"#1a2b4a","data"=>array()),
                            array("label"=>"Executive Briefing","backgroundColor"=>"#dfc32a","data"=>array()),
                            array("label"=>"Seminars","backgroundColor"=>"#ec5252","data"=>array()),
                            array("label"=>"Elearning Course","backgroundColor"=>"#75de41","data"=>array())
                        );
        foreach ($chartDIvisionArr as $divkey => $divval) {
            $getDiv = DB::table('organization_departments')->where('id',$divkey)->select('department_name')->first();
            $labelArr[]=$getDiv->department_name;
            
            foreach ($divval as $k => $v) {
                if($k == 0){
                    $dataArr[$k]['data'][] = $v; 
                }
                if($k == 1){
                    $dataArr[$k]['data'][] = $v;
                }
                if($k == 2){
                    $dataArr[$k]['data'][] = $v;
                }
                if($k == 3){
                    $dataArr[$k]['data'][] = $v;
            }
        }
        }
        $returnArr = array();
        $returnArr['label'] = $labelArr;
        $returnArr['data'] = $dataArr;
        return json_encode($returnArr, TRUE);
    }
    
    public function analytics()
    {
        
        $department_id = '0';
        $items = array();
        $SubCategories = array();
        $chart_category_names = "";
        $trending_headings="";
        if(Auth::check())
        {
            $id = Auth::user()->id;
              $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();
            if($user_details){
                $department_id = $user_details->department_id;          
            }
        }
        if($department_id == 0){
            $department_id = session('department_id');;
        }
        if(isset($department_id))
        {
            $departmentdata  = Departments::where('id',$department_id)->where('status',1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $ministry = Ministry::where('id',$ministry_id)->where('status',1)->first();
            $allministry = Ministry::where('status',1)->get(); 
            $alldepartments = Departments::where('ministry_id',$ministry_id)->where('status',1)->get(); 
            $departments = Departments::where('id',$department_id)->where('status',1)->first(); 
        }
        else
        {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id',$ministry_id)->where('status',1)->first();
            $allministry = Ministry::where('status',1)->get();
            $request->session()->put('department_id', $department_id);
            $alldepartments = Departments::where('ministry_id',$ministry_id)->where('status',1)->get();
            $departments = Departments::where('id',$department_id)->where('status',1)->first();
        }

        $designations = Designations::where('status',1)->where('department_id',$department_id)->get();
        $category = DB::table('categories')
            ->join('department_categories', 'categories.id', '=', 'department_categories.cat_id')
            ->select('categories.*')
            ->where('department_categories.department_id', $department_id)
            ->where('categories.status',1)
            ->get();
         $elementsdata = array();
        $i = 0;
        $chart_category = array();
        $chart_category_data = array();
        $trending_courses = array();
        $trending_courses_data = array();
        $classroom_trainings_chart_data = array();
        $seminar_trainings_chart_data = array();
        $exec_trainings_chart_data = array();
        foreach ($category as $categorydata) {
            $catid = $categorydata->id;
            $elementsdata[$i]['category']['id'] = $catid;
            $elementsdata[$i]['category']['category_name'] = $categorydata->name;
            $count = DB::table('courses')->where('courses.category_id', $catid)->count();
            $elementsdata[$i]['category']['count'] = $count;
            $SubCategories = SubCategories::where('cat_id',$catid)->get();
            $j = 0;
            $elementsdata[$i]['category']['subcategory'] = array();
            foreach ($SubCategories as $SubCategoriesdata) {
                $subcatid = $SubCategoriesdata->id;
                $elementsdata[$i]['category']['subcategory'][$j]['id'] = $subcatid;
                $subcount = DB::table('courses')->where('courses.sub_cat_id', $subcatid)->count();
                $elementsdata[$i]['category']['subcategory'][$j]['subcount'] = $subcount;
                $elementsdata[$i]['category']['subcategory'][$j]['subcategory_name'] = $SubCategoriesdata->name;
                $course = Course::where('sub_cat_id',$subcatid)->where('popular',1)->get();
                $elementsdata[$i]['category']['subcategory'][$j]['courses'] = $course;
                $elementsdata[$i]['category']['subcategory'][$j]['categoryname'] = $categorydata->name;
            $j++;
            }

            $classroom_trainings_chart_data[] = array((($categorydata->short_name!='' || $categorydata->short_name != null)?$categorydata->short_name:$categorydata->name), Crttraining::where('category_id',$catid)->where('crttrainings.status','=','1')->where('crttrainings.department_id',$department_id)->where('crttrainings.training_type','=','6')->count());
            

            $seminar_trainings_chart_data[] = array((($categorydata->short_name!='' || $categorydata->short_name != null)?$categorydata->short_name:$categorydata->name), Crttraining::where('category_id',$catid)->where('crttrainings.status','=','1')->where('crttrainings.department_id',$department_id)->where('crttrainings.training_type','=','5')->count());
            

            $exec_trainings_chart_data[] = array((($categorydata->short_name!='' || $categorydata->short_name != null)?$categorydata->short_name:$categorydata->name), Crttraining::where('category_id',$catid)->where('crttrainings.status','=','1')->where('crttrainings.department_id',$department_id)->where('crttrainings.training_type','=','3')->count());
            
            
        $i++;
        }
    
        //$chart_category_names = '['.implode(",", $chart_category).']';
        //$chart_category_data_count = '['.implode(",", $chart_category_data).']';
        
        
        
        /*
        $course_graph_datas = DB::select("select courses.title as title,course_department.course_id as courseid, count(order_items.item_id) as count_order, order_items.item_id from courses left join order_items on courses.id = order_items.item_id join course_department on courses.id= course_department.course_id where course_department.department_id = $department_id  group by course_department.course_id,order_items.item_id, courses.title order by count_order desc limit 2");
        */
        $certificat = DB::table('certificates')->select('course_id')->groupBy('course_id')->where('status','1')->limit(10)->get();
            $trcourse_ids = array();
            foreach ($certificat as $val) {
                $trcourse_ids[]=$val->course_id;
            }


            $course_graph_data = DB::table('courses')
                                
            //Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                            ->join('order_items','order_items.item_id','=','courses.id')
                            ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                            ->select(DB::raw('COUNT(order_items.item_id) as count_order'),'courses.title as title','course_department.course_id as courseid','order_items.item_id')
                            ->groupBy('order_items.item_id')
                            ->groupBy('course_department.course_id')
                            ->groupBy('courses.title')
                            ->whereIn('courses.id', $trcourse_ids)
                            ->where('course_department.department_id',$department_id)
                            ->where('courses.published', '1')
                            ->get();
            //dd($course_graph_data);
        
        $trending_courses = array();
        $trending_courses_data = array();
         $trending_courses = array();
        $trending_courses_data = array();
        foreach($course_graph_data as $cgd){
            $trending_courses[] = '"' . $cgd->title . '"';
            $trending_courses_data[] = $cgd->count_order;
        }
        $trending_courses = '['.implode(",", $trending_courses).']';
        $trending_courses_data = '['.implode(",", $trending_courses_data).']';
        

        $elementcourse = array();
        $details = DB::table("course_student")
             ->join('courses','courses.id','=','course_student.course_id')
             ->join('course_department','courses.id','=','course_department.course_id')
             ->select('courses.title as label')
             ->where('course_department.department_id',$department_id)
             ->groupBy('courses.title')
            ->get();
            $chartcourse = "";
            foreach ($details as $detailsdata) {
             $chartcourse .= $detailsdata->label.", ";
            }
        $coursescount = Course::count();
        

        $usercreated = DB::table('user_details')->select('created_at')->latest('created_at');
        $lastupdateddate = DB::table('courses')->select('created_at')->latest('created_at')->union($usercreated)->first();
        $visitor = DB::table('visitor_count')->count();
        
        return view($this->path . '.banner.analytics',compact('ministry','departments','allministry','alldepartments','chart_category_names','chartcourse','classroom_trainings_chart_data','trending_headings','trending_courses','trending_courses_data', 'exec_trainings_chart_data', 'seminar_trainings_chart_data','logo', 'coursescount', 'designations','lastupdateddate','visitor'));
    }
    
    public function designationid($id)
    {
     return $id;
    }

    
    public function training_charts(Request $request, $charttype, $id, $designationid){
        
        $department_id = $request->session()->get('department_id');
        if($charttype == "classroom"){
            $charttype ='6';
        } else if ($charttype == "seminar"){
            $charttype ='5';
        } else if ($charttype == "execbrf"){
            $charttype ='3';
        }
        //die($charttype);
        if($id==2){

            $current_year = date('Y');
             $next_year = $current_year+1;

            $startdate = date('Y') + 1 . '-03-31';
            $month_array = array(1,2,3);
            if(in_array(date('m'), $month_array)){
                $startdate = date('Y') . '-03-31';
            }

            $years = DB::table('crttrainings')
            ->select(DB::raw('YEAR(start_date) yearnumber'), DB::raw('count(title) totaltraining'))->where('start_date','<=',$startdate)->where('crttrainings.training_type','=',$charttype)->where('department_id', '=', $department_id)
            ->groupBy('yearnumber')
            ->get();
            $yearscounterdata = array();
            foreach($years as $yrs){
                $yearscounterdata[] = array($yrs->yearnumber, $yrs->totaltraining);
            }

             return json_encode($yearscounterdata);
        }   
        else if($id==1){
            $startdate_value = date('Y') . '-04-01';
            $enddate_value = date('Y') + 1 . '-03-31';
            $month_array = array(1,2,3);
            if(in_array(date('m'), $month_array)){
                $startdate_value = date('Y') - 1 . '-04-01';
                $enddate_value = date('Y') . '-03-31';
            }
            //echo $charttype;die;
            $months = DB::table('crttrainings')
                ->select(DB::raw('MONTH(start_date) month'), DB::raw('count(title) totaltraining'))->where('start_date','>=',$startdate_value)->where('end_date','<=',$enddate_value)->where('crttrainings.training_type','=',$charttype)->where('department_id', '=', $department_id)
                ->groupBy('month')
                ->get();
            $monthname = array(
                "4" => 'April',
                "5" => 'May',
                "6" => 'June',
                "7" => 'July ',
                "8" => 'August',
                "9" => 'September',
                "10" => 'October',
                "11" => 'November',
                "12" => 'December',
                "1" => 'January',
                "2" => 'February',
                "3" => 'March'
            );
            $monthdata = array(
                "4" => 0,
                "5" => 0,
                "6" => 0,
                "7" => 0,
                "8" => 0,
                "9" => 0,
                "10" => 0,
                "11" => 0,
                "12" => 0,
                "1" => 0,
                "2" => 0,
                "3" => 0
            );
            foreach($months as $mdata){
                $monthdata[$mdata->month] = $mdata->totaltraining;
            }

            $monthcounter_data = array();
            foreach($monthname as $key => $value){
                $monthcounter_data[] = array($monthname[$key], $monthdata[$key]);
            }

             return json_encode($monthcounter_data);
         }
        else if($id==4){
            
            $category = DB::table('categories')
                ->join('department_categories', 'categories.id', '=', 'department_categories.cat_id')
                ->select('categories.*')
                ->where('department_categories.department_id', $department_id)
                ->where('categories.status',1)
                ->get();
            $classroom_trainings_chart_data = array();
            foreach ($category as $categorydata) {
                $catid = $categorydata->id;
                $classroom_trainings_chart_data[] = array((($categorydata->short_name!='' || $categorydata->short_name != null)?$categorydata->short_name:$categorydata->name), Crttraining::where('category_id',$catid)->where('crttrainings.training_type','=',$charttype)->count());
            }

             return json_encode($classroom_trainings_chart_data);
        }
        else if($id==3){
            
            $category = DB::table('categories')
                ->join('department_categories', 'categories.id', '=', 'department_categories.cat_id')
                ->select('categories.*')
                ->where('department_categories.department_id', $department_id)
                ->where('categories.status',1)
                ->get();
            $classroom_trainings_chart_data = array();
            foreach ($category as $categorydata) {
                $catid = $categorydata->id;
                if($designationid == '0'){
                    $classroom_trainings_chart_data[] = array((($categorydata->short_name!='' || $categorydata->short_name != null)?$categorydata->short_name:$categorydata->name), Crttraining::where('category_id',$catid)->where('crttrainings.training_type','=',$charttype)->count());
                } else {
                    $classroom_trainings_chart_data[] = array((($categorydata->short_name!='' || $categorydata->short_name != null)?$categorydata->short_name:$categorydata->name), Crttraining::join('crt_designations','crttrainings.id','=','crt_designations.crt_id')->where('crttrainings.training_type','=',$charttype)->where('crt_designations.designation_id',$designationid)->where('category_id',$catid)->count());
                }
                
            }

             return json_encode($classroom_trainings_chart_data);
        }
    }
    
    public function visitorcount()
    {
        $ip = $_SERVER['REMOTE_ADDR'];
		$count=DB::table('visitor_count')->where('ip',$ip)->count();
		if($count>0){
			
		}else{
			$insert =   DB::table('visitor_count')->insert(['ip' =>$ip]);
		}
    }

public function newhomepage(Request $request){
	
	 $teachers="";
       $faqs="";
       $course_categories="";
       $reasons="";
       $sections="";
       $chart_course_title="";
        if (request('page')) {
            $page = Page::where('slug', '=', request('page'))
                ->where('published', '=', 1)->first();
            if ($page != "") {
                return view($this->path . '.pages.index', compact('page'));
            }
            abort(404);
        }
        
        $rating = DB::table('reviews')
               ->select('reviewable_id', DB::raw('AVG(rating) as rating'))
                ->groupBy('reviewable_id')->get();
        $enroll = DB::table('course_student')
               ->select('course_id', DB::raw('count(user_id) as totalstudent'))
                ->groupBy('course_id')->get();
        $department_id = '0';
        $newsflash = array();
        $news = array();
        $items = array();
        $SubCategories = array();
        if(Auth::check())
        {
            $id = Auth::user()->id;
              $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();
            if($user_details){
                $department_id = $user_details->department_id;          
            }
        }
        if($department_id == 0){
            $department_id = $request->session()->get('department_id');
        }
        if(isset($department_id))
        {
            $departmentdata  = Departments::where('id',$department_id)->where('status',1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $request->session()->put('department_id', $department_id);
            $ministry = Ministry::where('id',$ministry_id)->where('status',1)->first();
            $allministry = Ministry::where('status',1)->get(); 
            $alldepartments = Departments::where('ministry_id',$ministry_id)->where('status',1)->get(); 
            $departments = Departments::where('id',$department_id)->where('status',1)->first(); 
        }
        else
        {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id',$ministry_id)->where('status',1)->first();
            $allministry = Ministry::where('status',1)->get();
            $request->session()->put('department_id', $department_id);
            $alldepartments = Departments::where('ministry_id',$ministry_id)->where('status',1)->get();
            $departments = Departments::where('id',$department_id)->where('status',1)->first();
        }
        $news1 = DB::table('crttrainings')
            ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
            ->where('status',1)
            ->where('crttrainings.start_date', '<=', Carbon::now())
            ->where('crttrainings.end_date', '>=', Carbon::now())
            ->where('crttrainings.department_id', $department_id);
        $news = DB::table('departments_newsflash')
            ->select('departments_newsflash.*')
            ->where('departments_newsflash.department_id', $department_id)
            ->get();
        $news_data = array();
            foreach ($news as $newsdata) {
        $news_data[] = $newsdata->news_id;
            }
        $news = NewsFlash::select('title','start_date','end_date')->whereIn('id', $news_data)->where('status',1)->where('start_date','<=', Carbon::now())->where('end_date','>=', Carbon::now())->union($news1)->orderBy('start_date','asc')->get();
            $newsflash = array($news);   
        $banner = DB::table('banners')
            ->join('departments_banner', 'departments_banner.banner_id', '=', 'banners.id')
            ->select('banners.*')
        
            ->where('departments_banner.department_id', $department_id)
            ->where('banners.status',1)
            ->first();



            $certificat = DB::table('certificates')->select('course_id')->groupBy('course_id')->where('status','1')->limit(10)->get();
            $trcourse_ids = array();
            foreach ($certificat as $val) {
                $trcourse_ids[]=$val->course_id;
            }
            
            $trendingcourse = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                            ->join('order_items','order_items.item_id','=','courses.id')
                            ->groupBy('order_items.item_id')
                            ->whereIn('courses.id', $trcourse_ids)
                            ->where('course_department.department_id',$department_id)
                            ->where('published', '1')
                            ->get();
      
            $lessons = DB::table('lessons')
                     ->select(DB::raw('count(*) as lessoncount, course_id'))
                     ->groupBy('course_id')
                     ->get();
    
        
        
       
        
        
            
        
        $category = DB::table('categories')
            ->join('department_categories', 'categories.id', '=', 'department_categories.cat_id')
            ->select('categories.*')
            ->where('department_categories.department_id', $department_id)
            ->where('categories.status',1)
            ->get();
        $elementsdata = array();
        $i = 0;
        $chart_category = array();
        $chart_category_data = array();
        $trending_courses = array();
        $trending_courses_data = array();
        $classroom_trainings_chart_data = array();
        foreach ($category as $categorydata) {
            $catid = $categorydata->id;
            $elementsdata[$i]['category']['id'] = $catid;
            $elementsdata[$i]['category']['category_name'] = $categorydata->name;
            $count = DB::table('courses')->where('courses.category_id', $catid)->count();
            $elementsdata[$i]['category']['count'] = $count;
            $SubCategories = SubCategories::where('cat_id',$catid)->get();
            $j = 0;
            $elementsdata[$i]['category']['subcategory'] = array();
            foreach ($SubCategories as $SubCategoriesdata) {
                $subcatid = $SubCategoriesdata->id;
                $elementsdata[$i]['category']['subcategory'][$j]['id'] = $subcatid;
                $subcount = DB::table('courses')->where('courses.sub_cat_id', $subcatid)->count();
                $elementsdata[$i]['category']['subcategory'][$j]['subcount'] = $subcount;
                $elementsdata[$i]['category']['subcategory'][$j]['subcategory_name'] = $SubCategoriesdata->name;
                $course = Course::where('sub_cat_id',$subcatid)->where('popular',1)->get();
                $elementsdata[$i]['category']['subcategory'][$j]['courses'] = $course;
                $elementsdata[$i]['category']['subcategory'][$j]['categoryname'] = $categorydata->name;
            $j++;
            }
            $classroom_trainings_chart_data[] = array((($categorydata->short_name!='' || $categorydata->short_name != null)?$categorydata->short_name:$categorydata->name), Crttraining::where('category_id',$catid)->where('crttrainings.training_type','=','6')->count());
            //$chart_category[$i] = '"'.(($categorydata->short_name!='' || $categorydata->short_name != null)?$categorydata->short_name:$categorydata->name).'"';
            //$chart_category_data[$i] = Crttraining::where('category_id',$catid)->count();
        $i++;
        } 
        //dd($classroom_trainings_chart_data);
        /*'['.implode(",", $chart_category).']';
        $chart_category_data_count = '['.implode(",", $chart_category_data).']';*/

        //$hit = Tracker::hit();
        /*$course_graph_data = DB::select("select courses.title as title, courses.short_name, count(order_items.item_id) as count_order, order_items.item_id from courses left join order_items on courses.id = order_items.item_id inner join course_department on courses.id = course_department.course_id 
            where course_department.department_id = '$department_id' group by order_items.item_id, courses.title,courses.short_name  order by count_order desc limit 10");
            */
            $course_graph_data = DB::table('courses')
                                
            //Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                            ->join('order_items','order_items.item_id','=','courses.id')
                            ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                            ->select(DB::raw('COUNT(order_items.item_id) as count_order'),'courses.short_name','courses.title as title','course_department.course_id as courseid','order_items.item_id')
                            ->groupBy('order_items.item_id','course_department.course_id','courses.title')
                            ->whereIn('courses.id', $trcourse_ids)
                            ->where('course_department.department_id',$department_id)
                            ->where('courses.published', '1')
                            ->get();
        

        $trending_courses = array();
        $trending_courses_data = array();
        foreach($course_graph_data as $cgd){
            $trending_courses[] = '"' . (($cgd->short_name != '' || $cgd->short_name != null)?$cgd->short_name:$cgd->title) . '"';
            $trending_courses_data[] = $cgd->count_order;
        }
        $trending_courses = '['.implode(",", $trending_courses).']';
        $trending_courses_data = '['.implode(",", $trending_courses_data).']';

       

        $elementcourse = array();

        $details = DB::table("course_student")
             ->join('courses','courses.id','=','course_student.course_id')
             ->join('course_department','courses.id','=','course_department.course_id')
             ->select('courses.title as label')
             ->where('course_department.department_id',$department_id)
             ->groupBy('courses.title')
            ->get();
            $chartcourse = "";
            foreach ($details as $detailsdata) {
             $chartcourse .= $detailsdata->label.", ";
            }
		$coursescount = Course::count();
        $usercount = User::join('user_details','users.id','=','user_details.user_id')->where('user_details.department_id',$department_id)->count();
        $crttrainingcount = Crttraining::where('training_type','=', 6)->where('status','=', 1)->where('department_id',$department_id)->count();
        $seminarcount = Crttraining::where('training_type','=', 5)->where('status','=', 1)->where('department_id',$department_id)->count();
        $executivebrifing = Crttraining::where('training_type','=', 3)->where('status','=', 1)->where('department_id',$department_id)->count();
        $designations = Designations::where('status',1)->where('department_id',$department_id)->get();
        $level = DB::table('course_difficulty')
               ->select('id','name')
                ->get();
        $usercreated = DB::table('user_details')
                ->select('created_at')
                ->latest('created_at');
              
        $lastupdateddate = DB::table('courses')
                ->select('created_at')
                ->latest('created_at')
                ->union($usercreated)
               ->first();
        $visitor = DB::table('visitor_count')->count();
	return view($this->path . '.newpage.newpage', compact('news', 'trending_courses', 'teachers', 'faqs', 'course_categories', 'reasons', 'sections','ministry','departments','newsflash','items','allministry','alldepartments','category','SubCategories','course','logo', 'elementsdata','trendingcourse', 'trending_courses','trending_courses_data','banner','rating','count','enroll','chartcourse','chart_course_title','coursescount','usercount','crttrainingcount','seminarcount','executivebrifing','designations','lessons', 'classroom_trainings_chart_data','level','lastupdateddate','visitor'));
}
	public function newhomepage1(Request $request)
	{
	 $teachers="";
       $faqs="";
       $course_categories="";
       $reasons="";
       $sections="";
       $chart_course_title="";
        if (request('page')) {
            $page = Page::where('slug', '=', request('page'))
                ->where('published', '=', 1)->first();
            if ($page != "") {
                return view($this->path . '.pages.index', compact('page'));
            }
            abort(404);
        }
        
        $rating = DB::table('reviews')
               ->select('reviewable_id', DB::raw('AVG(rating) as rating'))
                ->groupBy('reviewable_id')->get();
        $enroll = DB::table('course_student')
               ->select('course_id', DB::raw('count(user_id) as totalstudent'))
                ->groupBy('course_id')->get();
        $department_id = '0';
        $newsflash = array();
        $news = array();
        $items = array();
        $SubCategories = array();
        if(Auth::check())
        {
            $id = Auth::user()->id;
              $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();
            if($user_details){
                $department_id = $user_details->department_id;          
            }
        }
        if($department_id == 0){
            $department_id = $request->session()->get('department_id');
        }
        if(isset($department_id))
        {
            $departmentdata  = Departments::where('id',$department_id)->where('status',1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $request->session()->put('department_id', $department_id);
            $ministry = Ministry::where('id',$ministry_id)->where('status',1)->first();
            $allministry = Ministry::where('status',1)->get(); 
            $alldepartments = Departments::where('ministry_id',$ministry_id)->where('status',1)->get(); 
            $departments = Departments::where('id',$department_id)->where('status',1)->first(); 
        }
        else
        {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id',$ministry_id)->where('status',1)->first();
            $allministry = Ministry::where('status',1)->get();
            $request->session()->put('department_id', $department_id);
            $alldepartments = Departments::where('ministry_id',$ministry_id)->where('status',1)->get();
            $departments = Departments::where('id',$department_id)->where('status',1)->first();
        }
        $news1 = DB::table('crttrainings')
            ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
            ->where('status',1)
            ->where('crttrainings.start_date', '<=', Carbon::now())
            ->where('crttrainings.end_date', '>=', Carbon::now())
            ->where('crttrainings.department_id', $department_id);
        $news = DB::table('departments_newsflash')
            ->select('departments_newsflash.*')
            ->where('departments_newsflash.department_id', $department_id)
            ->get();
        $news_data = array();
            foreach ($news as $newsdata) {
        $news_data[] = $newsdata->news_id;
            }
        $news = NewsFlash::select('title','start_date','end_date')->whereIn('id', $news_data)->where('status',1)->where('start_date','<=', Carbon::now())->where('end_date','>=', Carbon::now())->union($news1)->orderBy('start_date','asc')->get();
            $newsflash = array($news);   
        $banner = DB::table('banners')
            ->join('departments_banner', 'departments_banner.banner_id', '=', 'banners.id')
            ->select('banners.*')
        
            ->where('departments_banner.department_id', $department_id)
            ->where('banners.status',1)
            ->first();



            $certificat = DB::table('certificates')->select('course_id')->groupBy('course_id')->where('status','1')->limit(10)->get();
            $trcourse_ids = array();
            foreach ($certificat as $val) {
                $trcourse_ids[]=$val->course_id;
            }
            
            $trendingcourse = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                            ->join('order_items','order_items.item_id','=','courses.id')
                            ->groupBy('order_items.item_id')
                            ->whereIn('courses.id', $trcourse_ids)
                            ->where('course_department.department_id',$department_id)
                            ->where('published', '1')
                            ->get();
      
            $lessons = DB::table('lessons')
                     ->select(DB::raw('count(*) as lessoncount, course_id'))
                     ->groupBy('course_id')
                     ->get();
    
        
        
       
        
        
            
        
        $category = DB::table('categories')
            ->join('department_categories', 'categories.id', '=', 'department_categories.cat_id')
            ->select('categories.*')
            ->where('department_categories.department_id', $department_id)
            ->where('categories.status',1)
            ->get();
        $elementsdata = array();
        $i = 0;
        $chart_category = array();
        $chart_category_data = array();
        $trending_courses = array();
        $trending_courses_data = array();
        $classroom_trainings_chart_data = array();
        foreach ($category as $categorydata) {
            $catid = $categorydata->id;
            $elementsdata[$i]['category']['id'] = $catid;
            $elementsdata[$i]['category']['category_name'] = $categorydata->name;
            $count = DB::table('courses')->where('courses.category_id', $catid)->count();
            $elementsdata[$i]['category']['count'] = $count;
            $SubCategories = SubCategories::where('cat_id',$catid)->get();
            $j = 0;
            $elementsdata[$i]['category']['subcategory'] = array();
            foreach ($SubCategories as $SubCategoriesdata) {
                $subcatid = $SubCategoriesdata->id;
                $elementsdata[$i]['category']['subcategory'][$j]['id'] = $subcatid;
                $subcount = DB::table('courses')->where('courses.sub_cat_id', $subcatid)->count();
                $elementsdata[$i]['category']['subcategory'][$j]['subcount'] = $subcount;
                $elementsdata[$i]['category']['subcategory'][$j]['subcategory_name'] = $SubCategoriesdata->name;
                $course = Course::where('sub_cat_id',$subcatid)->where('popular',1)->get();
                $elementsdata[$i]['category']['subcategory'][$j]['courses'] = $course;
                $elementsdata[$i]['category']['subcategory'][$j]['categoryname'] = $categorydata->name;
            $j++;
            }
            $classroom_trainings_chart_data[] = array((($categorydata->short_name!='' || $categorydata->short_name != null)?$categorydata->short_name:$categorydata->name), Crttraining::where('category_id',$catid)->where('crttrainings.training_type','=','6')->count());
            //$chart_category[$i] = '"'.(($categorydata->short_name!='' || $categorydata->short_name != null)?$categorydata->short_name:$categorydata->name).'"';
            //$chart_category_data[$i] = Crttraining::where('category_id',$catid)->count();
        $i++;
        } 
        //dd($classroom_trainings_chart_data);
        /*'['.implode(",", $chart_category).']';
        $chart_category_data_count = '['.implode(",", $chart_category_data).']';*/

        //$hit = Tracker::hit();
        /*$course_graph_data = DB::select("select courses.title as title, courses.short_name, count(order_items.item_id) as count_order, order_items.item_id from courses left join order_items on courses.id = order_items.item_id inner join course_department on courses.id = course_department.course_id 
            where course_department.department_id = '$department_id' group by order_items.item_id, courses.title,courses.short_name  order by count_order desc limit 10");
            */
            $course_graph_data = DB::table('courses')
                                
            //Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                            ->join('order_items','order_items.item_id','=','courses.id')
                            ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                            ->select(DB::raw('COUNT(order_items.item_id) as count_order'),'courses.short_name','courses.title as title','course_department.course_id as courseid','order_items.item_id')
                            ->groupBy('order_items.item_id','course_department.course_id','courses.title')
                            ->whereIn('courses.id', $trcourse_ids)
                            ->where('course_department.department_id',$department_id)
                            ->where('courses.published', '1')
                            ->get();
        

        $trending_courses = array();
        $trending_courses_data = array();
        foreach($course_graph_data as $cgd){
            $trending_courses[] = '"' . (($cgd->short_name != '' || $cgd->short_name != null)?$cgd->short_name:$cgd->title) . '"';
            $trending_courses_data[] = $cgd->count_order;
        }
        $trending_courses = '['.implode(",", $trending_courses).']';
        $trending_courses_data = '['.implode(",", $trending_courses_data).']';

       

        $elementcourse = array();

        $details = DB::table("course_student")
             ->join('courses','courses.id','=','course_student.course_id')
             ->join('course_department','courses.id','=','course_department.course_id')
             ->select('courses.title as label')
             ->where('course_department.department_id',$department_id)
             ->groupBy('courses.title')
            ->get();
            $chartcourse = "";
            foreach ($details as $detailsdata) {
             $chartcourse .= $detailsdata->label.", ";
            }
		$coursescount = Course::count();
        $usercount = User::join('user_details','users.id','=','user_details.user_id')->where('user_details.department_id',$department_id)->count();
        $crttrainingcount = Crttraining::where('training_type','=', 6)->where('status','=', 1)->where('department_id',$department_id)->count();
        $seminarcount = Crttraining::where('training_type','=', 5)->where('status','=', 1)->where('department_id',$department_id)->count();
        $executivebrifing = Crttraining::where('training_type','=', 3)->where('status','=', 1)->where('department_id',$department_id)->count();
        $designations = Designations::where('status',1)->where('department_id',$department_id)->get();
        $level = DB::table('course_difficulty')
               ->select('id','name')
                ->get();
        $usercreated = DB::table('user_details')
                ->select('created_at')
                ->latest('created_at');
              
        $lastupdateddate = DB::table('courses')
                ->select('created_at')
                ->latest('created_at')
                ->union($usercreated)
               ->first();
        $visitor = DB::table('visitor_count')->count();
	return view($this->path . '.newpage.newpage1', compact('news', 'trending_courses', 'teachers', 'faqs', 'course_categories', 'reasons', 'sections','ministry','departments','newsflash','items','allministry','alldepartments','category','SubCategories','course','logo', 'elementsdata','trendingcourse', 'trending_courses','trending_courses_data','banner','rating','count','enroll','chartcourse','chart_course_title','coursescount','usercount','crttrainingcount','seminarcount','executivebrifing','designations','lessons', 'classroom_trainings_chart_data','level','lastupdateddate','visitor'));
	}

    public function changePassword(Request $request)
    {
        if(Auth::check()){
            return view($this->path . '.quicklinks.change-password');
        }else{
            return abort(404);
        }
        
    }

        public function trainingApply($crt_id){
        $crt_idd = $crt_id;

        $error = null;
        $data = null;
        $guestUserIPaddress = [];
    
        if (is_string($crt_idd)) {
            try {
                // Decrypt
               $decrypted =base64_decode($crt_idd);
                $crt_id = (int)$decrypted;

                $data = Crttraining::find($crt_id);
                $guestUserIPaddress = GuestUserLogin::where('status',1)->pluck('ip_address')->toArray(); 

            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                // Decryption failed
                $error = "Decryption failed: Invalid Training";
            }
        } else {
            $error = "Invalid input.";
        }
        return view('frontend.training-apply', compact('data','guestUserIPaddress','crt_idd', 'error'));
    }

    
   public function CrtOtpApply(Request $request){
       
       
        $now = Carbon::now()->format('Y-m-d H:i:s');
        $crt_idd = $request->crt_id;
        $decrypted =base64_decode($crt_idd);
        $crt_id = (int)$decrypted;
      

        $user_email = $request->email;

        $crtData = DB::table('crttrainings')
            ->select(
                'status','category_id','subcategory_id','start_date','end_date'
                )
            ->where('id',$crt_id)
            ->first();
        if(!empty($crtData)){
            $crt_status = $crtData->status;
            if($crt_status != 0){
                $userData = DB::table('users')
                            ->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->select('user_details.designation_id','users.id','users.first_name','users.last_name')
                            ->where('users.email',$user_email)
                            ->first();

                if(!empty($userData)){

                    $designation = $userData->designation_id;
                    $user_id = $userData->id;

                    $crtApplyCheck = DB::table('tab_training_status')
                                    ->select('tab_training_status.crt_id')
                                    ->where('tab_training_status.crt_id',$crt_id)
                                    ->where('tab_training_status.user_id',$user_id)
                                    ->first();

                    if($crtApplyCheck){
                        return response()->json(['status_2' => false,'message_2' => "You have already applied for this training."]);
                    }else{
                        $startDate = $crtData->start_date;
                        $endDate = $crtData->end_date;
                        $crtDataSameDateCondition =  DB::table('tab_training_status')
                            ->join('crttrainings','crttrainings.id','=','tab_training_status.crt_id')
                            ->select('tab_training_status.user_id','crttrainings.start_date')
                            ->where(function ($query_1) use ($startDate, $endDate) {
                                $query_1->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$startDate, $endDate])
                                ->orWhereBetween(DB::raw("DATE_FORMAT(crttrainings.end_date, '%Y-%m-%d')"), [$startDate, $endDate]);
                            })
                            ->where('tab_training_status.user_id',$user_id)
                            ->where('crttrainings.status',1)
                            ->count();    
                        if($crtDataSameDateCondition > 0){
                            return response()->json(['status_2' => false,'message_2' => "You can not register for multiple trainings within 30 days."]);
                        }else{
                            // emp Attendees 1 months any Training not Apply  
                            $dates = Carbon::now()->subMonths(1)->format('Y-m-d');  
                            $dateslastmonths = DB::table('tab_training_status')
                                ->join('crttrainings', 'crttrainings.id', '=', 'tab_training_status.crt_id')
                                ->where('crttrainings.mode_of_training', 0)
                                ->where('tab_training_status.role_id', '2')
                                ->where('tab_training_status.status', '1')
                                ->wheredate('crttrainings.start_date', '>=', $dates)
                                ->where('tab_training_status.user_id', $user_id)
                                ->count();
                            if($dateslastmonths > 0){
                                return response()->json(['status_2' => false,'message_2' => "You can apply for the next training only after one month from the date you attended your last training."]);
                            }else{
                                $threeYearsAgo = Carbon::now()->subYears(1)->format('Y-m-d');
                                $crt_category_id = $crtData->category_id;
                                $crt_subcategory_id = $crtData->subcategory_id;
                                $crttrainingssame =  DB::table('attendances')->join('crttrainings', 'crttrainings.id', '=', 'attendances.training_id')
                                    ->join('attendances_history', 'attendances_history.attendance_id', '=', 'attendances.id')
                                    ->where('attendances_history.present', 1)
                                    ->where('crttrainings.category_id', $crt_category_id)
                                    ->where('crttrainings.mode_of_training', 0)
                                    ->where('crttrainings.subcategory_id', $crt_subcategory_id)
                                    ->where('attendances_history.user_id', $user_id)
                                    ->where('crttrainings.start_date', '>=', $threeYearsAgo)
                                    ->get();
                                $crttrainingssames = $crttrainingssame->count();
                                if($crttrainingssames > 0){
                                    return response()->json(['status_2' => false,'message_2' => "You can not register in this training."]);
                                }else{
                                    $crtData = Crttraining::find($crt_id);

                                    if($crtData->designationid == 1){
                                        $crt_designationsId = DB::table('crt_designations')
                                            ->where('crt_designations.crt_id',$crt_id)
                                            ->select('crt_designations.designation_id')
                                            ->get()
                                            ->toArray();
                                        // extract designation_ids as array of integers
                                        $designationIds = array_column($crt_designationsId, 'designation_id');
                                        $fun_role_desin_TableData = DB::table('designations')
                                                                ->select('designations.id')
                                                                ->where('designations.id',$designation)
                                                                ->first();
                                    }
                                    if($crtData->designationid == 0){
                                        $crt_fintonalsId = DB::table('fn_role_id')
                                            ->where('fn_role_id.crt_id',$crt_id)
                                            ->select('fn_role_id.role_id')
                                            ->get()
                                            ->toArray();
                                        $designationIds = array_column($crt_fintonalsId, 'role_id');
                                        $fun_role_desin_TableData = DB::table('functional_role')
                                            ->select('functional_role.function_id')
                                            ->where('functional_role.function_id',$designation)
                                            ->first();    
                                    }
                                    if (in_array($fun_role_desin_TableData->id, $designationIds)){
                                        $otp = rand(100000,999999);
                                        $name = $userData->first_name . " " . $userData->last_name;
                                        $subject = 'Your One-Time Password (OTP) for Training Application Verification.';
                                        $html = '<!DOCTYPE html>
                                                <html>
                                                    <body>
                                                            <p>Dear  ' . $name . ',</p>

                                                            <p>Your One-Time Password (OTP) is:</p>

                                                            🔐 OTP:  <b>' . $otp .  '</b>

                                                            <p>This OTP is valid for the next 15 minutes. Please do not share it with anyone for security reasons.</p>

                                                            <p>If you did not request this OTP, please ignore this email or contact our support team.</p>

                                                            <p><b>Regards,</b><br>  
                                                            <b>VidyaKosh Team</b></p>
                                                    </body>
                                                </html>';
                                        $mail_sent = Mail::send([], [], function ($message) use ($user_email, $subject, $html) {
                                            $message->to($user_email)->cc("vidya.kosh@nic.in")->subject($subject)->html($html);
                                        });
                                        $sent_flag = $mail_sent ? 1 : 0;  
                                        if($sent_flag){
                                            try {
                                                $otp_save = DB::table('user_otp')
                                                ->updateOrInsert(
                                                    [
                                                        'user_id' => $user_id,
                                                        'user_email' => $user_email
                                                    ],
                                                    [
                                                        'otp' => $otp,
                                                        'expired' => 1,
                                                        'otp_expiry' => $now,
                                                        'mail_sent' => 1,
                                                    ]
                                                );
                                                if($otp_save){
                                                    return response()->json(['status_3' => true, 'message_3'=> "OTP send sucessfully and This otp is expired after 15 minutes."]);
                                                }
                                            } catch (Exception $e) {
                                                return response()->json([
                                                    'message' => 'Something went wrong. Please try again.',
                                                    'error' => $e->getMessage(),
                                                ], 500);
                                            }       
                                        }else{
                                            return response()->json(['status_2' => false, 'message_2'=> "Something went wrong. Please try again."]); 
                                        }
                                    }else{
                                        return response()->json(['status_2' => false,'message_2' => "You are not eligible for this training."]);
                                    }
                                }    
                            }
                        }
                    }
                }else{
                    return response()->json(['status_1' => false,'message_1' => "Wrong mail id. Please enter the correct mail id."]);
                }
            }else{
                return response()->json(['status_2' => false,'message_2' => "NOMINATION ARE NOT ALLOWED. IT IS TENTATIVE TRAINING."]);
            }     
        }else{
            return response()->json(['status_2' => false,'message_2' => "Invalid Training."]);
        } 

    }



       





    public function particularCrtApply(Request $request){
        

        $now = Carbon::now()->format('Y-m-d H:i:s');
        $crt_idd = $request->crt_id;
        $user_email = $request->email;
        $user_otp = $request->otp;
        $selectedradioButton = $request->pre_requisite;

     
       $decrypted =base64_decode($crt_idd);
     $crt_id = (int)$decrypted;

        $crtData = DB::table('crttrainings')
                    ->select('status')
                    ->where('id',$crt_id)
                    ->first();
                    
        if(!empty($crtData)){
            $crt_status = $crtData->status;
            if($crt_status != 0){

                
                $userData = DB::table('users')
                            ->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->select('user_details.designation_id','users.id')
                            ->where('users.email',$user_email)
                            ->first();

                if(!empty($userData)){

                    $designation = $userData->designation_id;
                    $user_id = $userData->id;

                    $crtData = Crttraining::find($crt_id);

                    if($crtData->designationid == 1){
                        $crt_designationsId = DB::table('crt_designations')
                        ->where('crt_designations.crt_id',$crt_id)
                        ->select('crt_designations.designation_id')
                        ->get()
                        ->toArray();
                        
                        $designationIds = array_column($crt_designationsId, 'designation_id');


                        $fun_role_desin_TableData = DB::table('designations')
                        ->select('designations.id')
                        ->where('designations.id',$designation)
                        ->first();
                    }

                    if($crtData->designationid == 0){
                        $crt_fintonalsId = DB::table('fn_role_id')
                        ->where('fn_role_id.crt_id',$crt_id)
                        ->select('fn_role_id.role_id')
                        ->get()
                        ->toArray();

                        $designationIds = array_column($crt_fintonalsId, 'role_id');

                        $fun_role_desin_TableData = DB::table('functional_role')
                        ->select('functional_role.function_id')
                        ->where('functional_role.function_id',$designation)
                        ->first();
                    }
                
                    if (in_array($fun_role_desin_TableData->id, $designationIds)){

                        $reportingmanager_id = DB::table('user_details')
                            ->join('users', 'users.emp_code', '=', 'user_details.reportingmanager_id')
                            ->select('users.id')
                            ->where('user_details.user_id',$user_id)
                            ->first();
                        
                        $reportingmanager_id = $reportingmanager_id->id;
                    

                        $dataBaseOTP = DB::table('user_otp')
                            ->select('otp_expiry')
                            ->where('user_email',$user_email)
                            ->where('otp',$user_otp)
                            ->where('user_id',$user_id)
                            ->first();

                        if(!empty($dataBaseOTP)){
                            $otp_expiry = $dataBaseOTP->otp_expiry;
                            $newExpiry = date('Y-m-d H:i:s', strtotime($otp_expiry . ' +15 minutes'));
                            $newExpiry = Carbon::parse($newExpiry); 
                            if($newExpiry->greaterThan($now)){
                                $crtApplyCheck = DB::table('tab_training_status')
                                    ->select('tab_training_status.crt_id')
                                    ->where('tab_training_status.crt_id',$crt_id)
                                    ->where('tab_training_status.user_id',$user_id)
                  
                                    ->first();

                                if($crtApplyCheck){
                                    return response()->json(['status' => false,'message' => "You have already applied for this training."]);
                                }else{
                                    if($selectedradioButton == 1){
                                        try {
                                            $tab_training_status_save = DB::table('tab_training_status')->insert([
                                            'crt_id' => $crt_id,
                                            'user_id' => $user_id,
                                            'reportingmanager_id' => $reportingmanager_id,
                                            'role_id' => 4,
                                            'status' => 3,
                                            'nominate_date' => $now,
                                            'action_on' => $now,
                                            'category' => 0,
                                            'withdraw_status' => 0,
                                            'withdraw_reason' => 0,
                                            'withdraw_mode' => 0,
                                            'prerequisite' => $selectedradioButton,
                                            'created_at' => $now,
                                            ]);

                                            if($tab_training_status_save){
                                                return response()->json(['status' => true,'message' => "You have registered provisionally. Final registration is subject to verification of completion of the pre-requisite courses."]);
                                            }
                                        } catch (Exception $e) {
                                            return response()->json([
                                                'message' => 'Failed to register. Please try again.',
                                                'error' => $e->getMessage(),
                                            ], 500);
                                        }
                                    }else{
                                        return response()->json(['status' => false,'message' => "Not registered, Please complete pre-requisite courses."]);
                                    }    
                                }
                            }else{
                                try {
                                    $data = DB::table('user_otp')
                                        ->where('user_id', $user_id)
                                        ->where('user_email', $user_email)
                                    ->update([
                                        'expired' => 0,
                                        'mail_sent' => 0,
                                    ]);

                                    if($data){
                                        return response()->json(['status' => false,'message' => "Your otp is expired. Resend the otp and Try again."]);
                                    }
                                } catch (Exception $e) {
                                    return response()->json([
                                        'message' => 'Something went wrong. Please try again.',
                                        'error' => $e->getMessage(),
                                    ], 500);
                                }
                            }
                        }else{
                            return response()->json(['status' => false,'message' => "Wrong otp enter. Please enter the correct otp."]);
                        }    
                    }else{
                        return response()->json(['status' => false,'message' => "You are not eligible for this training."]);
                    }
                }else{
                    return response()->json(['status' => false,'message' => "Wrong mail id. Please enter the correct mail id."]);
                }
            }else{
                return response()->json(['status' => false,'message' => "NOMINATION ARE NOT ALLOWED. IT IS TENTATIVE TRAINING."]);
            }     
        }else{
            return response()->json(['status' => false,'message' => "Invalid Training."]);
        }     
    }





}

