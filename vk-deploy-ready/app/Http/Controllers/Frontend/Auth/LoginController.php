<?php

namespace App\Http\Controllers\Frontend\Auth;


use Mail;
use Illuminate\Validation\Rule;
use App\Helpers\Auth\Auth;
use Illuminate\Http\Request;
use App\Exceptions\GeneralException;
use App\Http\Controllers\Controller;
use App\Helpers\Frontend\Auth\Socialite;
use App\Events\Frontend\Auth\UserLoggedIn;
use App\Events\Frontend\Auth\UserLoggedOut;
use App\Models\Auth\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Repositories\Frontend\Auth\UserSessionRepository;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Input;
use App\Models\Departments;
use App\Models\GuestUserLogin;
use Carbon\Carbon;
use DateTime;
use DB;
use Session;
use Encryption;
use Illuminate\Support\Facades\Hash;
use Illuminate\Session\TokenMismatchException;
use Storage;

/**
 * Class LoginController.
 */
class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @return string
     */
    public function redirectPath()
    {
        return route(home_route());
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function showLoginForm()
    {
        if(request()->ajax()){
            return ['socialLinks' => (new Socialite)->getSocialLinks()];
        }
          $department_id = session('department_id');
          $departmentdata  = Departments::where('id',$department_id)->where('status',1)->first();
		 if(isset($departmentdata)){
		  $logo = $departmentdata->logo;
		  }
		else
		{
			$logo = 'govt.png';
			
		}
    //dd(Session::get('message'));
    $popupmessage = (Session::get('message') != null)? Session::get('message') : '';
		
    return redirect('/')->with('show_login', $popupmessage, true);
    }

    /**
     * Get the login username to be used by the controller.
     *
     * @return string
     */
    public function usernames()
    {
        return config('access.users.username');
    }

    public function username()
    {
        return 'emp_code';
    }

    public function empcode()
    {
        return 'emp_code';
    }
    public function email()
    {
        return 'email';
    }

   


    public function parichayloginredirect($empcode,$email,$useremail,$totalEmailArray)
    {   
	//dd($empcode,$email,$useremail,$totalEmailArray);
        $useremail= strtok($useremail,'@');
		$useremail = strtolower($useremail);
		$email = strtolower($email);

        //----------------------------------------------------------------------NEW LOGIN WITH EXPLANATIONS ---------------------------------------------------------//

        /**
         * 
         * Rishabh 25-04-2022
         * 
         * 1.parichay hits our webservice with a get request with a param('string') to route parichay-login
         * 
         * 2.The string is encrypted version of user's details and current parichay session as a json
         * 
         * 3.incoming string encrypted value is compared via CURL to parichay-verify token api end point (also a get request)
         * String is a huge encrypted(JSON encrypted as a string) string which is decrypted in the homecontroller, and calls this function for force auth and redirect
         * 
         * 4.If the str == string as verified by parichay then json decode the string and come here with relevant attributes
         *  
         */

        $userLogin = User::where('active',1)->where(function($query) use($totalEmailArray,$empcode,$email){
                                                    $query->WhereIn('email',$totalEmailArray);
                                                    $query->orWhere('emp_code',$empcode);
                                                    $query->orWhere(\DB::raw("SUBSTRING_INDEX(email,'@', 1)"),$email);
                                                })->orderBy('created_at','desc')->first();
        
        if(!empty($userLogin))
        {
            \Illuminate\Support\Facades\Auth::login($userLogin);

            /**
             * Mandatory (Legacy) Tasks implemented by the person who created the site
             * 
             * 1.update user attempt to 0 on succesful attempts and increase it by one every fail, does not server any purpose now.
             * 2. update session_id field to check session in the SingleSession Middleware
             */

            auth()->user()->update([
                                    'user_attempt' => 0,
                                    'session_id' => Session::getId(),
                                    'user_login' => 1,
                                    ]);

            $userDetail = auth()->user()->userDetails()->first();

            Session::put('user_session', Session::getId());
            Session::put('desi', !empty($userDetail->designation) ? $userDetail->designation->designation : "");
            Session::put('reporting', !empty($userDetail->reportingManager) ? $userDetail->reportingManager->full_name : "");
            Session::put('oname', !empty($userDetail->location) ? $userDetail->location->office_name : "");
            Session::put('rname', !empty($userDetail->role->first()) ? $userDetail->role->first()->role_name : "");

            if($userDetail->location->parent_office_id == 0 && $userDetail->designation->id == 10){
            //For DG
                $redirect = 'dashboard';

            }else if( auth()->user()->is_admin == 1){
            //Admins, HQ/State
                $redirect = 'user/admin-dashboard';

            }else if(auth()->user()->is_admin != 1){
            //Non-Admins / Provision for more
                $redirect = '/user/mycourse';

            }else if(auth()->user()->isAdmin() && Storage::disk('framework')->exists('/down')) {
                $redirect = '/user/mycourse';
            }else {

                $redirect = '/user/mycourse';

            }

            return $redirect;


        }else{

            if(count($totalEmailArray) > 1){
                foreach($totalEmailArray as $emails){
                    //insert statement
                    DB::table('parichay_failed_login_credentials')->insert([
                        'email' => $emails,
                        'emp_code' => $empcode,
                        'username' => $email,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]);
                };
            }else{
                DB::table('parichay_failed_login_credentials')->insert([
                    'email' => null,
                    'emp_code' => $empcode,
                    'username' => $email,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }

           Session::flush();
           Session::flash('message', 'Login Failed, Account is Inactive or Does not Exist'); 
           Session::flash('alert-class', 'alert-danger');
           app('mathcaptcha')->reset();

           $redirect = 'user-not-found';

           return $redirect;

        }

    //----------------------------------------------------------------------NEW LOGIN END ---------------------------------------------------------//


    }

    public function login(Request $request)
    {   

        $whiteIps = GuestUserLogin::where('status',1)->pluck('ip_address')->toArray();
       
        // $whiteIps = ['10.1.39.117', '10.1.39.111','10.1.39.110','10.1.39.115','10.1.39.116','10.1.39.113','10.1.39.114'];
       
      if(in_array($request->ip(), $whiteIps)){

        require 'js/encryption/Encryption.php';
        // $nonceValue=$_POST['enckey'];
        $nonceValue= csrf_token();
        $Encryption = new Encryption();
        $password = $Encryption->decrypt($_POST['password'], $nonceValue);
        // $captcha_inp = $Encryption->decrypt($request->captcha_inp, $nonceValue);
        // $captcha_mst = $request->captcha_mst;
        
        foreach($request->all() as $key => $requestItem)
        {
            if ($key != 'enckey'){
                $request["$key"] = $Encryption->decrypt($requestItem,$nonceValue); 
            }
        }
        
        // $otp_check = DB::table('user_otp')->where('user_email',$request->email)
        //             ->where('otp_expiry','>',Carbon::now())
        //             ->where('expired',1)
        //             ->first();
        
        // if(empty($otp_check)){
        //     $otp_check_val = null; 
        // }else{
        //     $otp_check_val = $otp_check->otp;
        // }

        // $validator = Validator::make($request->all(), [
        //     'email' => 'required|email|max:255',
        //     'password' => 'required',
        //     'captcha_inp' => ('required'),
        //     'otp'       => ['required', 
        //                     Rule::in([$otp_check_val]),
        //                     ]
        // ]);

        // if($captcha_inp != $captcha_mst){
        //     return response([
        //         'success' => false,
        //         'message' => 'Invalid Captcha Code'
        //     ], Response::HTTP_FORBIDDEN);
        // }
        
        if(isset($password)){
            $request->password = $password;

            $credentials = array($this->usernames() => $request->email, 'password' => $password,'active'=>1);

            $authSuccess = \Illuminate\Support\Facades\Auth::attempt($credentials, $request->has('remember'));
            if($authSuccess) {

                if(auth()->user()->active > 0){
                	
                    $user_session=$request->session()->regenerate();
                    Session::put('user_session', $user_session);
                    DB::table('users')->where('email',$request->input('email'))->update(['session_id'=>Session::getId()]);
                    DB::table('user_otp')->where('user_email',$request->input('email'))->update(['expired'=>0,'mail_sent' => 0]);
                    //For user login success then user_attempt set 0
                    $emailcount=DB::table('users')->where('id',auth()->user()->id)->count();
                    if($emailcount>0){

                        //=========start chnage password query ==========//
                        $changedata=DB::table('users')->where('id',auth()->user()->id)->select('c_password')->first();
                        if($changedata->c_password==0){
                            DB::table('users')->where('id',auth()->user()->id)->update(['c_password'=>'1']);
                        }elseif($changedata->c_password==1){
                            DB::table('users')->where('id',auth()->user()->id)->update(['c_password'=>'2']);
                        }
                        //=========end chnage password query ==========//
                        
                        DB::table('users')->where('id',auth()->user()->id)->update(['user_attempt'=>'0']);
                        DB::table('users')->where('id',auth()->user()->id)->update(['user_login'=>'1']);
                    }
                    $studentid=auth()->user()->id;
                
                      $dgcount = DB::table('user_details')->join('designations', 'designations.id', '=', 'user_details.designation_id')->where('user_details.user_id', $studentid)->where('designations.parent_designation_id', '0')->count(); 
                    if(!auth()->user()->isAdmin()){
                        $userdetails = DB::table('users')
                                    ->leftjoin('user_details', 'user_details.user_id', '=', 'users.id')
                                    ->leftjoin('emp_user_function', 'user_details.organisationaldept_role', '=', 'emp_user_function.empcode')
                                    ->leftjoin('department_role', 'emp_user_function.function_as', '=', 'department_role.role_name')
                                    ->leftjoin('locations', 'user_details.office_id', '=', 'locations.id')
                                    ->leftjoin('designations', 'designations.id', '=', 'user_details.designation_id')
                                    ->select('user_details.reportingmanager_id','designations.designation','locations.office_name', 'department_role.role_name')
                                    ->where('users.id',$studentid)
                                    ->first();
                        
                        $reportid = $userdetails->reportingmanager_id;
                        $repusername="";
                        if($reportid!="" && $reportid!="0"){
                            $repuser = DB::table('users')->where('emp_code',$reportid)->select('first_name','last_name')->first();
                            $repusername=$repuser->first_name." ".$repuser->last_name;  
                        }
                        $desi = $userdetails->designation;
                        $oname = $userdetails->office_name;
                        $rname = $userdetails->role_name;
                        Session::put('desi', $desi);
                        Session::put('reporting', $repusername);
                        Session::put('oname', $oname);
                        Session::put('rname', $rname);
                    
                    }else{
                        $userdetails = DB::table('users')
                                ->where('users.id',$studentid)
                                ->first();

                        auth()->user()->userDetails->load('role','designation','reportingManager','location');

                        Session::put('desi', auth()->user()->userDetails->designation->designation);
                        Session::put('reporting', auth()->user()->userDetails->reportingManager->getNameAttribute());
                        Session::put('oname', auth()->user()->userDetails->location->office_name);
                        Session::put('rname',  auth()->user()->userDetails->role->first()->role_name);

                        if(Storage::disk('framework')->exists('/down'))
                        {
                            $redirect = route('admin.maintainance.index');
                            return response(['success' => true,'redirect' => $redirect], Response::HTTP_OK);
                        }
                    }

                    if($dgcount>0){
                        $change_data = "";
                            $changedata=DB::table('users')->where('id',auth()->user()->id)->select('c_password')->first();
                            $change_data = $changedata->c_password;
                            if($change_data == "2"){
                                $redirect = 'dashboard';
                                return response(['success' => true,'redirect' => $redirect], Response::HTTP_OK);
                            }else{
                                $redirect = 'change-password';
                                return response(['success' => true,'redirect' => $redirect], Response::HTTP_OK);
                            }
                        //$redirect = 'dashboard';
                        //return response(['success' => true,'redirect' => $redirect], Response::HTTP_OK);
                    }else{
                        
                        if(auth()->user()->is_admin == 1){
                            $change_data = "";
                            $changedata=DB::table('users')->where('id',auth()->user()->id)->select('c_password')->first();
                            $change_data = $changedata->c_password;

                            if($change_data == "2"){
                                $redirect = 'user/admin-dashboard';
                                return response(['success' => true,'redirect' => $redirect], Response::HTTP_OK);
                            }else{
                                $redirect = 'change-password';
                                return response(['success' => true,'redirect' => $redirect], Response::HTTP_OK);
                            }
                            //$redirect = 'user/admin-dashboard';
                                //return response(['success' => true,'redirect' => $redirect], Response::HTTP_OK);
                        
                        }else if(!auth()->user()->isAdmin() && auth()->user()->is_admin != 1){
                           $change_data = "";
                            $changedata=DB::table('users')->where('id',auth()->user()->id)->select('c_password')->first();
                            $change_data = $changedata->c_password;
                            
                            if($change_data == "2"){
                                $redirect = '/user/mycourse';
                                return response(['success' => true,'redirect' => $redirect], Response::HTTP_OK);
                            }else{
                                $redirect = 'change-password';
                                return response(['success' => true,'redirect' => $redirect], Response::HTTP_OK);
                            }
                           //$redirect = '/user/mycourse';
                            //return response(['success' => true,'redirect' => $redirect], Response::HTTP_OK);
                        }else{
                            $ip_address=$_SERVER['REMOTE_ADDR'];
                            $fixed_ipaddress=DB::table('allow_admin_ipaddress')->where('ip_address',$ip_address)->count();
                            
                            if($fixed_ipaddress>0){
                                
                                $redirect = 'user/superadmin-dashboard';
                                return response(['success' => true,'redirect' => $redirect], Response::HTTP_OK);
                            }else{
                                //Session flush for user deactivate case
                                Session::flush();
                                Session::flash('test', $validator->errors()); 
                                Session::flash('message', 'You are not allowed to access application on your IP address.'); 
                                Session::flash('alert-class', 'alert-danger'); 
                                app('mathcaptcha')->reset();
                                return
                                    response([
                                        'success' => false,
                                        'message' => 'You are not allowed to access application on your IP address.'
                                    ], Response::HTTP_FORBIDDEN);
                            }
                        }
                    }
                    
                   
                }else{
                    //Session flush for user deactivate case
                    Session::flush();
                    Session::flash('message', 'Login failed. Account is not active'); 
                    Session::flash('alert-class', 'alert-danger'); 
                   
                    return
                        response([
                            'success' => false,
                            'message' => 'Login failed. Account is not active'
                        ], Response::HTTP_FORBIDDEN);
                }
            }else{
                 
                //For user attempt more then 3 times account will be deactivated active
                $emailcountDective=DB::table('users')->where('email',$request->input('email'))->where('active', 0)->count();
                if($emailcountDective > 0){
                    //Session flush for user deactivate case
                    Session::flush();
                    
                    Session::flash('message', 'Login failed. Account is not active'); 
                    Session::flash('alert-class', 'alert-danger'); 
                    return
                        response([
                            'success' => false,
                            'message' => 'Login failed. Account is not active'
                        ], Response::HTTP_FORBIDDEN);
                }
                $emailcount=DB::table('users')->where('email',$request->input('email'))->count();
                if($emailcount>0){
                    $userdata=DB::table('users')->where('email',$request->input('email'))->first();
                    $attempt=$userdata->user_attempt;
                    if($attempt>=3){
                        DB::table('users')->where('email',$request->input('email'))->update(['active'=>'0']);
                    }else{
                        $uattemt=$attempt+1;
                        DB::table('users')->where('email',$request->input('email'))->update(['user_attempt'=>$uattemt]);
                    }
                    
                }
                
                Session::flush();
                Session::flash('message', 'Login failed. Please check your email or password'); 
                Session::flash('alert-class', 'alert-danger'); 
                
                return
                    response([
                        'success' => false,
                        'message' => 'Login failed. Please check your email or password'
                        //'message' => 'Login failed. Account not found'
                    ], Response::HTTP_FORBIDDEN);
            }

        }
        Session::flush();
        Session::flash('message', 'Please Fill Correct Captcha/Otp'); 
        Session::flash('alert-class', 'alert-danger'); 
        return response(['success'=>false,'errors' => $validator->errors()]);
    }else{
        
        abort(403);
    }
    

    }





    /**
     * The user has been authenticated.
     *
     * @param Request $request
     * @param         $user
     *
     * @return \Illuminate\Http\RedirectResponse
     * @throws GeneralException
     */
    protected function authenticated(Request $request, $user)
    {
        /*
         * Check to see if the users account is confirmed and active
         */
        User::find(Auth::id())->update(['session_id'=>Session::getId()]);

        if (! $user->isConfirmed()) {
            auth()->logout();

            // If the user is pending (account approval is on)
            if ($user->isPending()) {
                throw new GeneralException(__('exceptions.frontend.auth.confirmation.pending'));
            }

            // Otherwise see if they want to resent the confirmation e-mail

            throw new GeneralException(__('exceptions.frontend.auth.confirmation.resend', ['url' => route('frontend.auth.account.confirm.resend', $user->{$user->getUuidName()})]));
        } elseif (! $user->isActive()) {
            auth()->logout();
            throw new GeneralException(__('exceptions.frontend.auth.deactivated'));
        }

        event(new UserLoggedIn($user));

        // If only allowed one session at a time
        if (config('access.users.single_login')) {
            resolve(UserSessionRepository::class)->clearSessionExceptCurrent($user);
        }

        return redirect()->intended($this->redirectPath());
    }

    /**
     * Log the user out of the application.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    {
        
        /*
         * Remove the socialite session variable if exists
         */

        $sessionId = session()->get('sessionId');
        $userName = session()->get('userName');
       
        //header("Location: https://parichay.staging.nic.in:8080/Accounts/openam/login/logoutAll?userName=".$userName."&service=vidyakosh&sessionId=".$sessionId);



        if (app('session')->has(config('access.socialite_session_name'))) {
            app('session')->forget(config('access.socialite_session_name'));
        }
		Session::forget('user_session');
        /*
         * Remove any session data from backend
         */
        app()->make(Auth::class)->flushTempSession();

        /*
         * Fire event, Log out user, Redirect
         */
        event(new UserLoggedOut($request->user()));

        /*
         * Laravel specific logic
         */
		$studentid = auth()->user()->id;
		DB::table('users')->where('id',$studentid)->update(['user_login'=>'0']);
		
        $this->guard()->logout();
        $request->session()->invalidate();
        return redirect("https://parichay.nic.in/Accounts/openam/login/logoutAll?userName=".$userName."&service=vidyakosh&sessionId=".$sessionId);
        //return redirect()->route('frontend.index');
		return redirect('/');
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logoutAs()
    {

        // If for some reason route is getting hit without someone already logged in
        if (! auth()->user()) {
            return redirect()->route('frontend.auth.login');
        }

        // If admin id is set, relogin
        if (session()->has('admin_user_id') && session()->has('temp_user_id')) {
            // Save admin id
            $admin_id = session()->get('admin_user_id');

            app()->make(Auth::class)->flushTempSession();

            // Re-login admin
            auth()->loginUsingId((int) $admin_id);

            // Redirect to backend user page
            return redirect()->route('admin.auth.user.index');
        } else {
            app()->make(Auth::class)->flushTempSession();

            // Otherwise logout and redirect to login
            auth()->logout();

            return redirect()->route('frontend.auth.login');
        }
    }
}
