<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use DB;
use File;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mail;
use PDF;
use Session;

class InternshipController extends Controller
{

    public function getregistraion(Request $request)
    {
        if (isset(auth('internship_users')->user()->id)) {
            return redirect()->route('internship.dashboard');
        }
        $request->session()->flush();
        $request->session()->regenerate();

        $formsubmitid = false;
        $formsumitemailvalue = 0;
        $formsumitmobilevalue = 0;
        return view('backend.internship.login-registration', compact(['formsubmitid', 'formsumitemailvalue', 'formsumitmobilevalue']));
    }

    public function register(Request $request)
    {

        $request->validate([
            'fullname' => 'required|string|max:255',
            'useremail' => 'required|email|max:255|unique:internship_users,email',
            'password' => 'required|string|min:6',
            'cpassword' => 'required|same:password',
            'txtEmpPhone' => 'required|numeric|digits_between:0,10',
            'gender' => 'required|between:0,3',
             'mathcaptcha' => (config('access.captcha.registration') ? 'required|mathcaptcha' : ''),
            'email_otp' => 'required|numeric',
        ], [
            'useremail.unique' => 'User Already Exists',
        ]);

        $status = $this->verifyOtp($request);

        if ($status) {
            DB::table('internship_users')->insert([
                'fname' => ucwords($request->fullname),
                'email' => strtolower($request->useremail),
                'password' => Hash::make($request->password),
                'mobile' => $request->txtEmpPhone,
                'gender' => $request->gender,
            ]);

            return json_encode(['message' => 'success']);

        } else {
            return json_encode(['message' => 'otp mismatch']);
        }

        // return view('backend.internship.login-registration', compact(['formsubmitid', 'formsumitemailvalue', 'formsumitmobilevalue']));
    }

    public function authenticate(Request $request)
    {

        /******************************************    New       ******************************************************/
        $request->validate([
            'email' => 'required|string|email|exists:internship_users,email',
            'password' => 'required|string',
            'mathcaptcha' => (config('access.captcha.registration') ? 'required|mathcaptcha' : ''),
	/*		 ], [
            'email.exists' => 'you are no longer allowed to access this site as DII Summer 2022 registration is closed.' */

        ]);
		
		

        if (Auth::guard('internship_users')->attempt($request->only(['email', 'password', 'active']))) {
            return redirect()->route('internship.dashboard');
        } else {
            return redirect()->back()->withErrors(['msg' => 'Invalid Login Details']);
        }

        /******************************************    New  End     ******************************************************/

        // $request->validate([
        //     'email' => 'required|string|email|exists:internship_users,email',
        //     'password' => 'required|string',
        // ]);

        //$password = Hash::make($request->password);
        //  DB::enableQueryLog();

        //$credentials =

        //$bool = Auth::guard('internship_users')->attempt($request->only(['email','password']));
        //$user_session=$request->session()->regenerate();

        // $iuser = DB::select("SELECT password,email from internship_users where email='$request->email'  and active=1");
        //  dd(DB::getQueryLog());

        // if (Hash::check($request->password, $iuser[0]->password)) {
        //     $request->session()->put('iloginid', $iuser[0]->email);
        //     return redirect('internshipdashboard');
        // }

        // return redirect()->intended('home');
    }

    public function dashboardView()
    {

        // return   view('backend.internship.internship_ack');
        $formsubmitval = auth('internship_users')->user()->form_submit_value;
        $bankflag = auth('internship_users')->user()->bank_details_flag;

        if ($formsubmitval == 1) {

            return view('backend.internship.user_dashboard');

        }
        if ($formsubmitval == 3 && $bankflag == 0) {

            return view('backend.internship.user_dashboard');

        }
        if ($formsubmitval == 4) {

            return view('backend.internship.user_dashboard');

        }
        if ($formsubmitval == 5) {

            return view('backend.internship.user_dashboard');

        }
        if ($formsubmitval == 2 || $bankflag == 1) {

            $userdetails = DB::table('internship_user_staus')->select('pref_id', 'pref_state_id')->where('iuser_id', auth('internship_users')->user()->id)->get();

            $preferencename = DB::table('internship_division')->select('division_name', 'division')->where('division_id', $userdetails[0]->pref_id)->get();

            $preferencestate = DB::table('internship_pref_state')->select('state_name')->where('state_id', $userdetails[0]->pref_state_id)->get();
            $preferencestate = $preferencestate[0]->state_name;
            $division_name = $preferencename[0]->division_name;
            $division = $preferencename[0]->division;
            return view('backend.internship.bankdetails', compact('preferencestate', 'division_name', 'division'));

        } else {
            /******************************************    New     ******************************************************/
            $stateid = auth('internship_users')->user()->state_id;

            $state = DB::table('state')->select('state_id', 'state_title')->get();

            $district = DB::table('district')->select('districtid', 'district_title')->where('state_id', $stateid)->orderBy('districtid', 'ASC')->get();

            $degree = DB::table('internship_degree')->get();
            $edupattern = DB::table('internship_edupattern')->get();
            $currently_selected = date('Y');
            // Year to start available options at
            $earliest_year = 1950;
            // Set your latest year you want in the range, in this case we use PHP to just set it to the current year.
            $latest_year = date('Y');
            return view('backend.internship.internship-step-1', compact('state', 'district', 'degree', 'edupattern', 'currently_selected', 'earliest_year', 'latest_year'));
        }
        /******************************************    New  End     ******************************************************/

    }

    public function intlogout()
    {
        /******************************************    New     ******************************************************/
        Auth::guard('internship_users')->logout();

        return redirect()->route('internship');

        /******************************************    New  End     ******************************************************/

        // if (session::has('iloginid')) {
        //     session::pull('iloginid');
        // }
        // return redirect('reglogin');
    }

    // public function mobileotpcheck(Request $request)
    // {
    //     $mobotp = $request->mobotp;
    //     $verifyid = $request->verifyid;
    //     // DB::enableQueryLog();
    //     $courses_list = DB::table('internship_users')
    //         ->select('id')
    //         ->where('mobile_otp', '=', $mobotp)
    //         ->where('id', '=', $verifyid)
    //         ->get();

    //     return json_encode($courses_list);
    // }

    // public function emailotpcheck(Request $request)
    // {
    //     $mobotp = $request->mobotp;
    //     $verifyid = $request->verifyid;
    //     // DB::enableQueryLog();
    //     $courses_list = DB::table('internship_users')
    //         ->select('id')
    //         ->where('email_otp', '=', $mobotp)
    //         ->where('id', '=', $verifyid)
    //         ->get();

    //     return json_encode($courses_list);
    // }

    public function sendEmailOTP(Request $request)
    {

        // $rules = [
        //      'email' => 'required|email|max:255|unique:internship_users,email',
        //  ];

        //  $request->validate($rules);

        $otpExpiry = DB::table('internship_email_otp')->where('user_email', $request->email)->first();
        $currentTime = Carbon::now()->format('Y-m-d H:i');

        if (!empty($otpExpiry)) {

            if ($otpExpiry->email_otp_expiry < $currentTime || $otpExpiry->email_otp_expired == 0) {
                //Generate Fresh and Send
                $randomNo = random_int(100000, 999999);
                $expiryTime = Carbon::now()->addMinutes(15)->format('Y-m-d H:i');

                $data = array(
                    'toemail' => $request->email,
                    'subject' => 'Digital India Internship Verification Otp',
                    'otp' => $randomNo,
                    'till_time' => $expiryTime,
                    'otpmail' => $request->email,
                );

                $updatedEmail = $request->email;
                $updatedOtp = $randomNo;
                $updatedExpiry = $expiryTime;

            } else {
                //Resend Mail
                $data = array(
                    'toemail' => $otpExpiry->user_email,
                    'subject' => 'Digital India Internship Verification Otp',
                    'otp' => $otpExpiry->email_otp,
                    'till_time' => $otpExpiry->email_otp_expiry,
                    'otpmail' => $otpExpiry->user_email,
                );

                $updatedEmail = $otpExpiry->user_email;
                $updatedOtp = $otpExpiry->email_otp;
                $updatedExpiry = $otpExpiry->email_otp_expiry;
            }

        } else {
            //first time send
            $randomNo = random_int(100000, 999999);
            $expiryTime = Carbon::now()->addMinutes(15)->format('Y-m-d H:i');

            $data = array(
                'toemail' => $request->email,
                'subject' => 'Digital India Internship Verification Otp',
                'otp' => $randomNo,
                'till_time' => $expiryTime,
                'otpmail' => $request->email,
            );

            $updatedEmail = $request->email;
            $updatedOtp = $randomNo;
            $updatedExpiry = $expiryTime;
        }

        Mail::send('backend.email.internshipOtpEmail', $data, function ($message) use ($data) {
            $message->to($data['toemail'])->subject($data['subject']);
            $message->from("internship-nic@nic.in");
        });

        DB::table('internship_email_otp')->updateOrInsert(['user_email' => $request->email], array(
            'user_email' => $updatedEmail,
            'email_otp' => $updatedOtp,
            'email_otp_expiry' => $updatedExpiry,
        ));

    }

    public function sendMobileOTP(Request $request)
    {

        // $rules = [
        //     'mobile' => 'required|numeric|digits_between:0,10|unique:internship_users,mobile',
        // ];

        // $request->validate($rules);

        $otpExpiry = DB::table('internship_mobile_otp')->where('user_mobile', $request->mobile)->first();
        $currentTime = Carbon::now()->format('Y-m-d H:i');

        if (!empty($otpExpiry)) {

            if ($otpExpiry->mobile_otp_expiry > $currentTime || $otpExpiry->mobile_otp_expired == 0) {
                //Generate Fresh and Send
                $randomNo = random_int(100000, 999999);
                $expiryTime = Carbon::now()->addMinutes(15)->format('Y-m-d H:i');

                $updatedmobile = $otpExpiry->user_mobile;
                $updatedOtp = $randomNo;
                $updatedExpiry = $expiryTime;

            } else {
                //Resend Mobile OTP Code HERE

                $updatedmobile = $otpExpiry->user_mobile;
                $updatedOtp = $otpExpiry->mobile_otp;
                $updatedExpiry = $otpExpiry->mobile_otp_expiry;

            }

        } else {
            //first time send
            $randomNo = random_int(100000, 999999);
            $expiryTime = Carbon::now()->addMinutes(15)->format('Y-m-d H:i');

            $updatedmobile = $request->mobile;
            $updatedOtp = $randomNo;
            $updatedExpiry = $expiryTime;
        }

        /* Add Mobile OTP Functionality HERE */

        DB::table('internship_mobile_otp')->updateOrInsert(['user_mobile' => $updatedmobile], array(
            'user_mobile' => $updatedmobile,
            'mobile_otp' => $updatedOtp,
            'mobile_otp_expiry' => $updatedExpiry,
        ));

    }

    private function verifyOtp(Request $request)
    {

        $email_otp = DB::table('internship_email_otp')->where('user_email', $request->useremail)->first();
        // $mobile_otp = DB::table('internship_mobile_otp')->where('user_mobile',$request->txtEmpPhone)->first();

        if (!empty($email_otp)) {
            if ($request->email_otp == $email_otp->email_otp) {
                return true;
            } else {
                return false;
            }
        }
    }

// public function verifyotp(Request $request)
    // {
    //     $request->validate([
    //         'otpmobile' => 'required|string|max:6',
    //         'otpemail' => 'required|string|max:6',
    //     ]);

    //     $otpmobile = $request->otpmobile;
    //     $otpemail =  $request->otpemail;
    //     $verifyid =  $request->verifyid;

    //     $formsubmitid =   DB::select("select email_otp,mobile_otp from internship_users where id=$verifyid");

    //     if ($formsubmitid[0]->email_otp == $otpemail && $formsubmitid[0]->mobile_otp == $otpmobile) {
    //         DB::table('internship_users')->where('id', $verifyid)->update(array(
    //             'active' => 1,
    //         ));
    //         return redirect('reglogin');
    //     } else {
    //         return redirect('reglogin', [$verifyid]);
    //     }
    // }

    // public function alldetails(Request $request)
    // {

    //     $request->validate([
    //         'fathername' => 'required|string|max:100',

    //         'gender' => 'required|in:Male,Female',
    //         // 'dob' => 'required|string|max:100',
    //         // 'state' => 'required',
    //         // // 'district' => 'required',
    //         // 'adress1' => 'required|string|max:200',
    //         // 'adress2' => 'required|string|max:200',
    //         // 'pincode' => 'required|max:6',
    //         // 'photograph' => 'required|image|mimes:jpg,png,jpeg|max:200',
    //         // 'sign' => 'required|image|mimes:jpg,png,jpeg|max:200',
    //         // // 'photograph' => 'required|image|mimes:jpg,png,jpeg|max:200|dimensions:min_width=100,min_height=100,max_width=1000,max_height=1000',
    //         // // 'sign' => 'required|image|mimes:jpg,png,jpeg|max:200|dimensions:min_width=100,min_height=100,max_width=1000,max_height=1000',
    //         // 'scales' =>  'required|max:2',
    //         // 'techdetails' =>  'required',
    //         // 'academic' =>  'required',
    //         // 'institutename' => 'required|string|max:200',
    //         // 'instituteaddress' => 'required|string|max:200',
    //         // 'insttel' => 'required|min:11|numeric',
    //         // 'instemail' => 'required|string|email',
    //         // 'ref1name' => 'required|string|max:200',
    //         // 'ref1desig' => 'required|string|max:200',
    //         // 'ref1mob' => 'required|min:11|numeric',
    //         // 'ref1email' => 'required|string|email',
    //         // 'ref2name' => 'required|string|max:200',
    //         // 'ref2desig' => 'required|string|max:200',
    //         // 'ref2mob' => 'required|min:11|numeric',
    //         // 'ref2email' => 'required|string|email',

    //         // 'session' => 'required|string|max:100',
    //         // 'image' => 'mimes:jpeg,jpg,png,gif|required|max:10000'
    //         // 'selType' => 'required|in:Business,Company,Personal,Online Shopping,Others'
    //         // 'image' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:2048|dimensions:min_width=100,min_height=100,max_width=1000,max_height=1000',

    //     ]);

    //     $userid = $request->userid;
    //     $fathername = $request->fathername;
    //     $session = 'Summer';
    //     $sessionyear = 2021;
    //     $gender = $request->gender;
    //     $dob = $request->dob;

    //     $state = $request->state;
    //     $district = $request->district;
    //     $adress1 = $request->adress1;
    //     $adress2 = $request->adress2;
    //     $pincode = $request->pincode;
    //     $techdetails = $request->techdetails;
    //     $academic = $request->academic;
    //     $institutename = $request->institutename;
    //     $instituteaddress = $request->instituteaddress;
    //     $insttel = $request->insttel;

    //     $ref1name = $request->ref1name;
    //     $ref1desig = $request->ref1desig;
    //     $ref1mob = $request->ref1mob;
    //     $ref1email = $request->ref1email;
    //     $ref2name = $request->ref2name;
    //     $ref2desig = $request->ref2desig;
    //     $ref2mob = $request->ref2mob;
    //     $ref2email = $request->ref2email;
    //     $scales = $request->scales;

    //     foreach ($request->scales as $projpreferences) {
    //         if ($projpreferences != "") {
    //             $faculty_subject = DB::table('internship_prferences')->insert(
    //                 [
    //                     'internship_u_id' => $userid,
    //                     'preference_head_id' => $projpreferences,
    //                 ]
    //             );
    //         }
    //     }

    //     for($count=0;$count< count($request->year);$count++) {

    //         $faculty_subject = DB::table('internship_academic_details')->insert(
    //             [
    //                 'cert_year' => $request->year[$count],
    //                 'degree' => $request->degree[$count],
    //                 'stream' => $request->stream[$count],
    //                 'institute_name' => $request->nameofinst[$count],
    //                 'passing_year' => $request->passyear[$count],
    //                 'marks_category' => $request->cgpa[$count],
    //                 'marks' =>$request->marks[$count],
    //             ]
    //         );

    //     }

    //     if ($request->hasFile('sign')) {
    //         $image = $request->file('sign');
    //         $sname = time() . '.' . $image->getClientOriginalExtension();

    //         $path = public_path() . '/storage/uploads/sign/';
    //         if (!file_exists($path)) {
    //             mkdir($path, 0777, true);
    //         }
    //         $image->move($path, $sname);
    //     }
    //     if ($request->hasFile('photograph')) {
    //         $image = $request->file('photograph');
    //         $photoname = time() . '.' . $image->getClientOriginalExtension();

    //         $path = public_path() . '/storage/uploads/photograph/';
    //         if (!file_exists($path)) {
    //             mkdir($path, 0777, true);
    //         }
    //         $image->move($path, $photoname);
    //     }

    //     DB::table('internship_users')
    //         ->where('id', $userid)->update(
    //             ['father_name' => $fathername, 'session' => $session, 's_year' => $sessionyear, 'gender' => $gender, 'dob' => $dob, 'sign' => $sname, 'photo' => $photoname]
    //         );

    //     //      $mobotp=$request->mobotp;
    //     //      $verifyid=$request->verifyid;
    //     //   // DB::enableQueryLog();
    //     //      $courses_list = DB::table('internship_users')
    //     //              ->select('id')
    //     //              ->where('email_otp', '=',$mobotp)
    //     //              ->where('id', '=', $verifyid)
    //     //              ->get();

    //     //      return json_encode($courses_list);
    // }

    public function districtdata($id)
    {
        $id = base64_decode($id);

        $district = array();

        if ($id != "0") {

            $district = DB::table('district')->select('districtid', 'district_title')->where('state_id', $id)->orderBy('district_title', 'ASC')->get();
        }
        $ajaxdata['district'] = $district;

        return json_encode($ajaxdata);
    }

    public function alldetails(Request $request)
    {
        $request->validate([
            'fathername' => 'required_without:mothername|max:255',
            'mothername' => 'required_without:fathername|max:255',

            'dob' => 'required|string|max:100',
            'state' => 'required|exists:state,state_id',
            'district' => 'required|exists:district,districtid',
            'adress1' => 'required|string|max:255',
            'address2' => 'max:255',
            'pincode' => 'required|max:6|min:6',
            'stattementofpurpose' => 'required|string|max:2000|min:400',
            'photograph' => 'required_without:hidphotograph|image|mimes:jpg,png,jpeg|max:30',
            'sign' => 'required_without:hidsign|image|mimes:jpg,png,jpeg|max:30',
        ], [
            'sign.required_without' => 'Please Upload Signature',
            'photograph.required_without' => 'Please Upload Photograph',
            'hidphotograph' => 'exists:internship_users,photo',
            'hidsign' => 'exists:internship_users,sign',
            'stattementofpurpose.min' => 'Please enter at least 400 characters in statement of purpose',
            'stattementofpurpose.max' => 'Please enter the statement of purpose within 2000 characters only ',

            // 'photograph' => 'required|image|mimes:jpg,png,jpeg|max:200|    dimensions:min_width=100,min_height=100,max_width=1000,max_height=1000',
            // 'sign' => 'required|image|mimes:jpg,png,jpeg|max:200|dimensions:min_width=100,min_height=100,max_width=1000,max_height=1000',
        ]);
        if (auth('internship_users')->user()->id != base64_decode($request->userid)) {
            abort('401');
        }
        $userid = base64_decode($request->userid);
        $fathername = ucwords($request->fathername);
        $mothername = ucwords($request->mothername);
        $session = 'Summer';
        $sessionyear = 2022;
        $dob = $request->dob;
        $state = $request->state;
        $district = $request->district;
        $adress1 = $request->adress1;
        $address2 = $request->address2;
        $stattementofpurpose = $request->stattementofpurpose;
        $pincode = $request->pincode;

        if ($request->hasFile('sign')) {
            $image = $request->file('sign');
            $sname = time() . $userid . 'sign' . '.' . $image->getClientOriginalExtension();
            $path = storage_path() . '/internship/photograph/';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $image->move($path, $sname);
        }
        if ($request->hasFile('photograph')) {
            $image = $request->file('photograph');
            $photoname = time() . $userid . 'photo' . '.' . $image->getClientOriginalExtension();

            $path = storage_path() . '/internship/photograph/';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $image->move($path, $photoname);
        }

        if (isset($sname)) {
            DB::table('internship_users')
                ->where('id', $userid)->update(
                ['sign' => $sname]
            );

        }
        if (isset($photoname)) {
            DB::table('internship_users')
                ->where('id', $userid)->update(
                ['photo' => $photoname]
            );

        }
        DB::table('internship_users')
            ->where('id', $userid)->update(
            ['father_name' => $fathername, 'mother_name' => $mothername, 'session' => $session, 's_year' => $sessionyear, 'state_id' => $state, 'dist_id' => $district, 'dob' => $dob, 'pin' => $pincode, 'adress1' => $adress1, 'adress2' => $address2, 'statement_purpose' => $stattementofpurpose]
        );

        return redirect()->route('internship.step2');

    }
    public function dashboardViewstep2()
    {
        $photo = auth('internship_users')->user()->photo;
        if (auth('internship_users')->user()->form_submit_value != 0 || $photo == "") {
            return abort(401);
        }
        /******************************************    New     ******************************************************/

        $degree = DB::table('internship_degree')->get();
        $edupattern = DB::table('internship_edupattern')->get();
        $currently_selected = date('Y');
        // Year to start available options at
        $earliest_year = 2010;
        // Set your latest year you want in the range, in this case we use PHP to just set it to the current year.
        $latest_year = date('Y');
        return view('backend.internship.internship-step-2', compact('degree', 'edupattern', 'currently_selected', 'earliest_year', 'latest_year'));

        /******************************************    New  End     ******************************************************/

    }

    public function dashboardViewstep3()
    {
        $academic = DB::table('internship_academic_details')->where('user_id', auth('internship_users')->user()->id)->get()->count();
        if (auth('internship_users')->user()->form_submit_value != 0 || $academic < 1) {
            return abort(401);
        }

        return view('backend.internship.internship-step-3');

    }

    public function dashboardViewstep4()
    {
        $preferences = DB::table('internship_prferences')->where('internship_u_id', auth('internship_users')->user()->id)->get()->count();
        if (auth('internship_users')->user()->form_submit_value != 0 || $preferences < 1) {
            return abort(401);
        }

        return view('backend.internship.internship-step-4');

    }
    public function viewdetails()
    {
        return view('backend.internship.viewdetails');
    }

    public function alldetailsstep2(Request $request)
    {

        $request->validate([
            'academic' => 'required|between:1,7',
            'year.*' => 'required|string',
            'degree.*' => 'required|exists:internship_degree,id',
            'stream.*' => 'required|string',
            'nameofinst.*' => 'required|string|max:255',
            'passyear.*' => 'required|integer',
            'cgpa.*' => 'required|in:0,1,2',
            'marks.*' => 'required',
            // 'certpdf.*' => 'required|mimes:pdf|max:250',
            // 'cgpafile.*' => 'required|mimes:pdf|max:250',
            'techdetails' => 'required|integer|in:1,2,3',
            'institutename' => 'required|string|max:255',
            'instituteaddress' => 'required|string|max:255',
            //'insttel' => 'required',
            'instemail' => 'required|string|email',
            'refname.*' => 'required|string|max:255',
            'refdesig.*' => 'required|string|max:255',
            'refmob.*' => 'required|min:10|numeric',
            'refemail.*' => 'required|string|email',

            'certpdf0' => 'required_if:academic,1,2,3,4,5,6,7|mimes:pdf|max:250',
            'certpdf1' => 'required_if:academic,1,3,4,5,6,7|mimes:pdf|max:250',
            'certpdf2' => 'sometimes|required|mimes:pdf|max:250',
            'certpdf3' => 'required_if:academic,2|mimes:pdf|max:250',
            'certpdf4' => 'required_if:academic,5,6,7|mimes:pdf|max:250',
            'certpdf5' => 'sometimes|required|mimes:pdf|max:250',
            'certpdf6' => 'sometimes|required|mimes:pdf|max:250',
            'certpdf7' => 'sometimes|required|mimes:pdf|max:250',
            'certpdf8' => 'required_if:academic,5|mimes:pdf|max:250',

            'certpdf9' => 'required_if:academic,1|mimes:pdf|max:250',
            'certpdf10' => 'required_if:academic,1,2:pdf|max:250',
            'certpdf11' => 'sometimes|required|mimes:pdf|max:250',
            'certpdf12' => 'sometimes|required|mimes:pdf|max:250',
            'certpdf13' => 'sometimes|required|mimes:pdf|max:250',
            'certpdf14' => 'sometimes|required|mimes:pdf|max:250',
            'certpdf15' => 'sometimes|required|mimes:pdf|max:250',
            'certpdf16' => 'sometimes|required|mimes:pdf|max:250',
            'certpdf17' => 'sometimes|required|mimes:pdf|max:250',
            'certpdf18' => 'sometimes|required|mimes:pdf|max:250',
            'certpdf19' => 'sometimes|required|mimes:pdf|max:250',

        ]);

        if (auth('internship_users')->user()->id == base64_decode($request->userid)) {
            $academic = $request->academic;
            $userid = base64_decode($request->userid);
            $techdetails = $request->techdetails;

            $institutename = $request->institutename;
            $instituteaddress = $request->instituteaddress;
            $insttel = $request->insttel;

            $ref1name = ucwords($request->ref1name);
            $ref1desig = $request->ref1desig;
            $ref1mob = $request->ref1mob;
            $ref1email = strtolower($request->ref1email);
            $ref2name = ucwords($request->ref2name);
            $ref2desig = $request->ref2desig;
            $ref2mob = $request->ref2mob;
            $ref2email = strtolower($request->ref2email);

            $refernced = DB::table('internship_refrences')->where('user_id', $userid)->pluck('id');
            if (!empty($refernced)) {
                DB::table('internship_refrences')->where('user_id', $userid)->delete();
            }
            for ($k = 0; $k < count($request->refname); $k++) {
                $faculty_subject = DB::table('internship_refrences')->insert(
                    [
                        'user_id' => $userid,
                        'ref_name' => $request->refname[$k],
                        'ref_email' => $request->refemail[$k],
                        'ref_mobile' => $request->refmob[$k],
                        'ref_designation' => $request->refdesig[$k],

                    ]
                );

            }

            $checkedupattern = DB::table('internship_academic_details')->where('user_id', $userid)->pluck('certificates');
            $cgpacheck = DB::table('internship_academic_details')->where('user_id', $userid)->pluck('cgpatopercent');

            if (!empty($checkedupattern)) {
                foreach ($checkedupattern as $cername) {
                    $destpath = storage_path() . '/internship/internshipcertificates/';
                    File::delete($destpath . $cername);
                }
                DB::table('internship_academic_details')->where('user_id', $userid)->delete();
            }
            if (!empty($cgpacheck)) {
                foreach ($cgpacheck as $cgpacheck) {
                    $destpath = storage_path() . '/internship/internshipcertificates/';
                    File::delete($destpath . $cgpacheck);
                }

            }

            for ($count = 0; $count < count($request->year); $count++) {
                $certid = $request->degree[$count];
                $certid = $certid - 1;
                $certificatename = 'certpdf' . $certid;

                if ($request->hasFile($certificatename)) {
                    $image = $request->file($certificatename);
                    // $image=  $image[$count];
                    $filenamename = time() . rand(111, 999) . rand(1111, 9999) . $userid . '.' . $image->getClientOriginalExtension();

                    $path = storage_path() . '/internship/internshipcertificates/';
                    if (!file_exists($path)) {
                        mkdir($path, 0777, true);
                    }
                    $image->move($path, $filenamename);
                } else {
                    $filenamename = '';
                }
                $cgpafilename = 'cgpafile' . $certid;
                if ($request->hasFile($cgpafilename)) {
                    $image = $request->file($cgpafilename);

                    $filenamename1 = time() . rand(111, 999) . rand(1111, 9999) . $userid . '.' . $image->getClientOriginalExtension();

                    $path = storage_path() . '/internship/internshipcertificates/';
                    if (!file_exists($path)) {
                        mkdir($path, 0777, true);
                    }
                    $image->move($path, $filenamename1);
                } else {
                    $filenamename1 = '';
                }

                $faculty_subject = DB::table('internship_academic_details')->insert(
                    [
                        'user_id' => $userid,
                        'cert_year' => $request->year[$count],
                        'degree' => $request->degree[$count],
                        'stream' => $request->stream[$count],
                        'institute_name' => $request->nameofinst[$count],
                        'passing_year' => $request->passyear[$count],
                        'marks_category' => $request->cgpa[$count],
                        'marks' => $request->marks[$count],
                        'certificates' => $filenamename,
                        'cgpatopercent' => $filenamename1,
                        'edu_pattern' => $academic,
                    ]
                );

            }

            if ($request->hasFile('sponsringinstitutefile')) {
                $image = $request->file('sponsringinstitutefile');

                $filenamename = time() . rand(111, 999) . 'sponsring' . $userid . '.' . $image->getClientOriginalExtension();

                $path = storage_path() . '/internship/internshipcertificates/';
                if (!file_exists($path)) {
                    mkdir($path, 0777, true);
                }
                $image->move($path, $filenamename);
            }

            $faculty_subject = DB::table('internship_academic_details')->insert(
                [
                    'user_id' => $userid,
                    'cert_year' => 'sponsring institute',
                    'degree' => "19",
                    'stream' => "",
                    'institute_name' => "",
                    'passing_year' => "",
                    'marks_category' => "",
                    'marks' => "",
                    'certificates' => $filenamename,
                    'edu_pattern' => $academic,
                ]
            );

            DB::table('internship_users')
                ->where('id', $userid)->update(
                ['pursuing_year' => $request->current_year,
                    'institute_category' => $techdetails,
                    'institute_name' => $institutename,
                    'institute_adress' => $instituteaddress,
                    'institue_telephone' => $insttel,
                    'institute_email' => $request->instemail,
                    'education_pattern' => $academic,
                ]
            );

            return redirect()->route('internship.step3');
        } else {
            abort('401');
        }
    }

    public function alldetailsstep3(Request $request)
    {

        $request->validate([
            'prefname.*' => 'required',
            'prefstate.*' => 'required',

        ]);
        if (auth('internship_users')->user()->id == base64_decode($request->userid)) {
            $scales = $request->prefname;
            $userid = base64_decode($request->userid);
            $prefenceschk = DB::table('internship_prferences')->where('internship_u_id', $userid)->pluck('id');
            if (!empty($prefenceschk)) {
                DB::table('internship_prferences')->where('internship_u_id', $userid)->delete();
            }

            for ($count = 0; $count < count($request->prefname); $count++) {

                $faculty_subject = DB::table('internship_prferences')->insert(
                    [
                        'internship_u_id' => $userid,
                        'preference_head_id' => $request->prefname[$count],
                        'pref_state_id' => $request->prefstate[$count],
                    ]
                );

            }

            return redirect()->route('internship.step4');
        } else {
            abort('401');
        }
    }

    public function alldetailsstep4(Request $request)
    {
        $request->validate([
            'selfdeclaration' => 'required',
        ]);

        $userid = $request->userid;

        $arnno = "DII22-S-$userid";

        DB::table('internship_users')
            ->where('id', $userid)->update(
            ['arn_no' => $arnno, 'form_submit_value' => 1]
        );

        return redirect()->route('internship.dashboard');

        $data = ['arnno' => $arnno];
        $pdf = PDF::loadView('backend.email.internship_ack', $data);
        $path = public_path('pdf_docs/');
        $fileName = time() . '.' . 'arn' . $userid . 'pdf';
        $pdf->save($path . '/' . $fileName);
        $generated_pdf_link = url('pdf_docs/' . $fileName);
        $useremail = auth('internship_users')->user()->email;

        $fulpath = public_path('pdf_docs') . '/' . $fileName;

        $data = array(
            'toemail' => $useremail,
            'ccemail' => "vidya.kosh@nic.in",
            'subject' => "Internship Acknowledgement Letter",
            'fullpath' => $fulpath,

        );

        Mail::send('backend.email.internship_ackemail', $data, function ($message) use ($data) {
            $message->to($data['toemail'])->subject($data['subject']);
            $message->cc($data['ccemail']);
            $message->attach($data['fullpath']);

            $message->from("internship-nic@nic.in");

        });

        return redirect()->route('internship.dashboard');
    }

    public function bankdetails(Request $request)
    {
	if (auth('internship_users')->user()->id != base64_decode($request->userid)) {
            abort('401');
        }
        $request->validate([
            'declaration' => 'required',
            'bankaccno' => 'required',
            'rebankaccno' => 'required',
            'bankname' => 'required|string',
            'ifsc_code' => 'required|max:100',
            'branchname' => 'required|max:100',
            'bankbook' => 'required|image|mimes:jpg,png,jpeg|max:30',

        ], [
            'bankbook.required' => 'Please Upload Proof of Bank Account No.',
        ]);
        $userid = auth('internship_users')->user()->id;
        $bankaccno = $request->bankaccno;
        $bankname = $request->bankname;
        $ifsc_code = $request->ifsc_code;
        $branchname = $request->branchname;

        if ($request->hasFile('bankbook')) {
            $image = $request->file('bankbook');
            $photoname = time() . $userid . 'bankbook' . '.' . $image->getClientOriginalExtension();

            $path = storage_path() . '/internship/bankbook/';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $image->move($path, $photoname);
        }

        DB::table('internship_users')
            ->where('id', $userid)->update(
            ['bank_ac_no' => $bankaccno, 'bank_name' => $bankname, 'ifsc_code' => $ifsc_code, 'branch_name' => $branchname, 'form_submit_value' => 3, 'bank_details_flag' => 0, 'bankpdf' => $photoname]
        );

        DB::table('internship_user_staus')
            ->where('iuser_id', $userid)
            ->where('status', 2)
            ->update(
                ['status' => 3]
            );

        return redirect()->route('internship.dashboard');

    }

    public function finalsubmit(Request $request)
    {
        if (auth('internship_users')->user()->id != base64_decode($request->userid) || auth('internship_users')->user()->active != 1) {
            abort('401');
        }

        $userid = base64_decode($request->userid);

        $useridwithdigit = str_pad($userid, 4, 0, STR_PAD_LEFT);

        $arnno = "DII22-S-$useridwithdigit";

        DB::table('internship_users')
            ->where('id', $userid)->update(
            ['arn_no' => $arnno, 'form_submit_value' => 1, 'updated_on' => now()]
        );

        $data = ['arnno' => $arnno];
        $pdf = PDF::loadView('backend.email.internship_ack', $data);
        $path = public_path('pdf_docs/');
        $pathToFile = storage_path('internship/ack_2022/');
        $fileName = 'DII22-S' . $userid . '.' . 'pdf';
        $pdf->save($path . '/' . $fileName);
        $pdf->save($pathToFile . '/' . $fileName);

        $generated_pdf_link = url('pdf_docs/' . $fileName);
        $useremail = auth('internship_users')->user()->email;

        $fulpath = public_path('pdf_docs') . '/' . $fileName;

        $data = array(
            'toemail' => $useremail,
            //'ccemail'=>"vidya.kosh@nic.in",
            'subject' => "Internship Acknowledgement Letter",
            'fullpath' => $fulpath,

        );

        Mail::send('backend.email.internship_ackemail', $data, function ($message) use ($data) {
            $message->to($data['toemail'])->subject($data['subject']);
            // $message->cc($data['ccemail']);
            $message->attach($data['fullpath']);

            $message->from("internship-nic@nic.in");
        });

        return json_encode(['message' => 'success']);

    }

    public function userdetails(Request $request)
    {

        $userid = base64_decode($request->userid);
        if (auth('internship_users')->user()->id == $userid) {
            $userstab = DB::table('internship_users')
                ->where('id', $userid)->get();

            return json_encode(['message' => $userstab]);
        } else {
            abort('401');
        }
    }

    public function prefnamedata($id)
    {
        $id = base64_decode($id);
        $prefstate = array();
        if ($id != "0") {
            $prefstate = DB::table('internship_pref_state')->select('state_id', 'state_name')->where('pref_id', $id)->orderBy('state_name', 'ASC')->get();
        }
        $ajaxdata['prefstate'] = $prefstate;

        return json_encode($ajaxdata);
    }

    public function dublicateemailcheck($id)
    {

        $emailcheck = DB::table('internship_users')->where('email', $id)->get()->count();

        return json_encode($emailcheck);
    }

    public function passingyear($id)
    {

        $earliest_year = $id + 1;
        $years = array_replace_recursive(
            array('' => 'Please Select'),
            $year = range(date("Y"), $earliest_year)
        );

        return json_encode($year);

    }

    public function viewfile(Request $request)
    {
        $id = base64_decode($request->id);
        if (isset($request->id)) {

            $certificate = DB::table('internship_academic_details')->where('certificates', $id)->orWhere('cgpatopercent', $id)->first();

            if (!empty($certificate)) {

                if (auth('internship_users')->user()->id == $certificate->user_id) {
                    $pathToFile = storage_path('internship/internshipcertificates/' . $id);

                    return response()->file($pathToFile);
                } else {
                    abort('401');
                }
            } else {
                abort('404');
            }
        } else {
            abort('404');
        }

    }

    public function viewimage(Request $request)
    {
        $id = base64_decode($request->id);
        if (isset($request->id)) {

            $certificate = DB::table('internship_users')->where('photo', $id)->orWhere('sign', $id)->first();
            if (!empty($certificate)) {

                if (auth('internship_users')->user()->id == $certificate->id) {
                    $pathToFile = storage_path('internship/photograph/' . $id);

                    return response()->file($pathToFile);

                } else {
                    abort('401');
                }
            } else {
                abort('404');
            }
        } else {
            abort('404');
        }

    }

    public function viewpdffile(Request $request)
    {
        if (auth('internship_users')->user()->id != base64_decode($request->id)) {
            abort('401');
        }
        $id = base64_decode($request->id);
        if (isset($id)) {
            $certificate = 'DII22-S' . $id . '.pdf';
            if (!empty($certificate)) {
                $pathToFile = storage_path('internship/ack_2022/' . $certificate);

                return response()->file($pathToFile);
            } else {
                abort('401');
            }
        } else {
            abort('404');
        }

    }

    public function viewofferletter(Request $request)
    {

        if (auth('internship_users')->user()->offerletter != base64_decode($request->id)) {
            abort('401');
        }

        $id = base64_decode($request->id);

        if (isset($id)) {
            $certificate = 'DII22-S' . $id . '.pdf';
            if (!empty($certificate)) {
                $pathToFile = storage_path('internship/offerletter/' . $id);

                return response()->file($pathToFile);
            } else {
                abort('401');
            }
        } else {
            abort('404');
        }

    }

    public function viewconfirmation(Request $request)
    {

        if (auth('internship_users')->user()->confirmationletter != base64_decode($request->id)) {
            abort('401');
        }

        $id = base64_decode($request->id);

        if (isset($id)) {
            $certificate = 'DII22-S' . $id . '.pdf';
            if (!empty($certificate)) {
                $pathToFile = storage_path('internship/offerletter/' . $id);

                return response()->file($pathToFile);
            } else {
                abort('401');
            }
        } else {
            abort('404');
        }

    }

    
public function viewpfms(Request $request){
  
  
    if(auth('internship_users')->user()->pfms != base64_decode($request->id)){
        abort('401');
    }
	
    $id=base64_decode($request->id);
	
    if(isset($id)){
        $certificate='DII22-S'.$id.'.pdf';
        if(!empty($certificate))
            {   
                $pathToFile = storage_path('internship/pfms/'.$id);

                return response()->file($pathToFile);
            }else{
                abort('401');
            }
        }else{
            abort('404');
        }

}

    public function dashboardviewdetails()
    {

        return view('backend.internship.dashboardview');

    }

    public function track()
    {

        return view('backend.internship.track');

    }


    public function pfmsform(Request $request)
    {
		
		if (auth('internship_users')->user()->id != base64_decode($request->userid) || auth('internship_users')->user()->active != 1) {
            abort('401');
        }
      
        $request->validate([
            'pfms' => 'required|mimes:pdf|max:250', 
        ],[
            
            'pfms.required' => 'Please Upload Scanned Pfms form',
          
       
        ]);

        $userid = base64_decode($request->userid);
        if ($request->hasFile('pfms')) {
            $image = $request->file('pfms');
            $sname = time().$userid.'pfms'.'.' . $image->getClientOriginalExtension();
            
            $path = storage_path() . '/internship/pfms/';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $image->move($path, $sname);
        }
       


if(isset($sname)){
    DB::table('internship_users')
    ->where('id', $userid)->update(
        [ 'pfms' => $sname,'pfms_status'=>1]
    );
}
            return redirect()->route('internship.dashboard');
			


    }

}
