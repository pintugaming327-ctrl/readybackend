<?php

namespace App\Http\Controllers\Frontend\Auth;

use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Foundation\Auth\ResetsPasswords;
use App\Repositories\Frontend\Auth\UserRepository;
use App\Http\Requests\Frontend\Auth\ResetPasswordRequest;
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
use Illuminate\Http\Request;
use Encryption;
use DB;
/**
 * Class ResetPasswordController.
 */
class ResetPasswordController extends Controller
{
    use ResetsPasswords;

    /**
     * @var UserRepository
     */
    protected $userRepository;

    /**
     * ChangePasswordController constructor.
     *
     * @param UserRepository $userRepository
     */
    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Display the password reset view for the given token.
     *
     * If no token is present, display the link request form.
     *
     * @param string|null $token
     *
     * @return \Illuminate\Http\Response
     */
    public function showResetForm($token = null)
    {
		$setting = SettingManage::latest()->first();
		$category = '';
		$course = '';
		$courses = '';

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
		
        if (! $token) {
            return redirect()->route('frontend.auth.password.email');
        }

        $user = $this->userRepository->findByPasswordResetToken($token);

        if ($user && app()->make('auth.password.broker')->tokenExists($user, $token)) {
            return view('frontend.auth.passwords.reset',compact('categories','ministry','departments','allministry','alldepartments','category','course','logo','usercount','crttrainingcount','crtcurrentcount','courses','coursescount','executivebrifing','lastupdateddate','visitor'))
                ->withToken($token)
                ->withEmail($user->email);
        }

        return redirect()->route('frontend.auth.password.email')
            ->withFlashDanger(__('exceptions.frontend.auth.password.reset_problem'));
    }

    /**
     * Reset the given user's password.
     *
     * @param  ResetPasswordRequest  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function reset(Request $request)
    {
        require 'js/encryption/Encryption.php';
        $nonceValue=$_POST['enckey'];
        $Encryption = new Encryption();
        $user = $request->email;
        $token = $request->token;
        $password = $Encryption->decrypt($_POST['password'], $nonceValue);
        $password_confirmation = $Encryption->decrypt($_POST['password_confirmation'], $nonceValue);
        
        if($password!=$password_confirmation){
            return back()->withErrors(['Confirm password does not match']);
        }
        
        //ResetPasswordRequest
        // Here we will attempt to reset the user's password. If it is successful we
        // will update the password on an actual user model and persist it to the
        // database. Otherwise we will parse the error and return the response.
        
        $response = $this->broker()->reset(
            $this->credentials($user,$password,$password_confirmation,$token),
            function ($user, $password) {
                $this->resetPassword($user, $password);
            }
        );
        
        
        //dd($response);
        // If the password was successfully reset, we will redirect the user back to
        // the application's home authenticated view. If there is an error we can
        // redirect them back to where they came from with their error message.
        return $response == Password::PASSWORD_RESET
            ? $this->sendResetResponse($response)
            : $this->sendResetFailedResponse($request, $response);
    }

    /**
     * Reset the given user's password.
     *
     * @param  \Illuminate\Contracts\Auth\CanResetPassword  $user
     * @param  string  $password
     * @return void
     */
    protected function resetPassword($user, $password)
    {

        $user->password = $password;

        $user->setRememberToken(Str::random(60));

        $user->save();

        event(new PasswordReset($user));

        $this->guard()->login($user);
    }

    /**
     * Get the response for a successful password reset.
     *
     * @param  string  $response
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function sendResetResponse($response)
    {
		
        return redirect()->route(home_route())->withFlashSuccess(trans($response));
    }
}
