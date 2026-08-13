<?php

namespace App\Http\Controllers\Backend;


use Auth;
use App\Models\Auth\User;

//use App\Helpers\Auth\Auth;
use Illuminate\Http\Request;
use App\Exceptions\GeneralException;
use App\Http\Controllers\Controller;
use App\Helpers\Frontend\Auth\Socialite;
use App\Events\Frontend\Auth\UserLoggedIn;
use App\Events\Frontend\Auth\UserLoggedOut;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Repositories\Frontend\Auth\UserSessionRepository;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Input;
use App\Models\Departments;
use DB;
use Session;
use Encryption;
use Illuminate\Support\Facades\Hash;
use Illuminate\Session\TokenMismatchException;

class LoginAnyUserController extends Controller
{
    use AuthenticatesUsers;

    public function loginAnyUser(Request $request){

        $userPrivArr = DB::table('user_tracks')->where('state_id',44)->pluck('user_id')->toArray();
        if (in_array(auth()->user()->id,$userPrivArr)) {

        $tracks = DB::table('tracks')->where('tracks.status',1)->where('tracks.department_id',1)->get();

        $users = DB::table('users')->where('active',1)->get();

        return view('backend.anyUserLogin',compact('tracks','users'));

        }else{
            return abort('401');
        }

        
    }

    public function loginAsUser(Request $request){

  
        $userPrivArr = DB::table('user_tracks')->where('state_id',44)->pluck('user_id')->toArray();

        if (in_array(auth()->user()->id,$userPrivArr)) {

            $current_user = auth()->user()->id;

            $user_to_login = base64_decode($request->userID);

            $sessionId = session()->get('sessionId');
            $userName = session()->get('userName');

            $studentid = auth()->user()->id;
            DB::table('users')->where('id',$studentid)->update(['user_login'=>'0']);
            event(new UserLoggedOut(auth()->user()));

            Session::forget('user_session');

            Auth::logout();

            Session::invalidate();
            //============================Login Start=========================//

            $userLogin = User::find($user_to_login);
            Auth::login($userLogin);
            Session::put('user_session',Session::getId());
            DB::table('users')->where('id',$user_to_login)->update(['session_id'=>Session::getId()]);

            $studentid = auth()->user()->id;
            DB::table('users')->where('id',$studentid)->update(['user_login'=>'1']);

            $userdetails = DB::table('users')
                                    ->leftjoin('user_details', 'user_details.user_id', '=', 'users.id')
                                    ->leftjoin('emp_user_function', 'user_details.organisationaldept_role', '=', 'emp_user_function.empcode')
                                    ->leftjoin('department_role', 'emp_user_function.function_as', '=', 'department_role.role_name')
                                    ->leftjoin('locations', 'user_details.office_id', '=', 'locations.id')
                                    ->leftjoin('designations', 'designations.id', '=', 'user_details.designation_id')
                                    ->select('user_details.reportingmanager_id','designations.designation','locations.office_name', 'department_role.role_name','user_details.department_id')
                                    ->where('users.id',$user_to_login)
                                    ->first();
            $reportid = $userdetails->reportingmanager_id;
            $repusername="";
            if($reportid!="" && $reportid!="0"){
                
                $repuser = DB::table('users')->where('emp_code',$reportid)->select('first_name','last_name')->first();

                $repusername=$repuser->first_name." ".$repuser->last_name;  
            }
            $deptId = $userdetails->department_id;
            $desi = $userdetails->designation;
            $oname = $userdetails->office_name;
            $rname = $userdetails->role_name;
            Session::put('department_id', $deptId);
            Session::put('desi', $desi);
            Session::put('reporting', $repusername);
            Session::put('oname', $oname);
            Session::put('rname', $rname);


        
            return redirect('/user/mycourse');

        }else{
            return abort('401');
        }
 
    }
 
}
