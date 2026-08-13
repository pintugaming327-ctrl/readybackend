<?php 

  

namespace App\Http\Controllers\Backend;

  

use App\Http\Controllers\Controller;

use Illuminate\Http\Request; 

use DB; 

use Carbon\Carbon; 

use App\Models\Internship; 

use Mail; 

use Hash;

use Illuminate\Support\Str;

  

class ForgotPasswordController extends Controller

{

     
      public function showForgetPasswordForm()

      {
        return   view('backend.internship.forgetPassword');
        

      }

  


      public function submitForgetPasswordForm(Request $request)

      {

          $request->validate([

              'email' => 'required|email|exists:internship_users',

          ]);

  

          $token = Str::random(64);

  

          DB::table('password_resets')->insert([

              'email' => $request->email, 

              'token' => $token, 

              'created_at' => Carbon::now()

            ]);

  
  
  
    
		$data = array(
            'token' => $token,
			  'toemail'=>$request->email,
			   'subject'=>'Reset Password',
        );


                
				
           Mail::send('backend.email.forgetPassword', $data, function($message) use($data){
              $message->to($data['toemail'])->subject( $data['subject'] );
             $message->from("vidya.kosh@nic.in");
           });

  

          return redirect()->route('forget-passwordmsg')->with('message', 'Reset link has been sent to registered email');

      }
	  
	    public function ForgetPasswordFormmsg() { 
        return   view('backend.internship.forgetPasswordmsg');
        

      }

      /**

       * Write code on Method

       *

       * @return response()

       */

      public function showResetPasswordForm($token) { 
        return   view('backend.internship.forgetPasswordLink', ['token' => $token]);
        

      }

  

      /**

       * Write code on Method

       *

       * @return response()

       */

      public function submitResetPasswordForm(Request $request)

      {
		 

          $request->validate([

              'email' => 'required|email|exists:internship_users',

              'password' => 'required|string|min:6|confirmed',

              'password_confirmation' => 'required'

          ]);

  

          $updatePassword = DB::table('password_resets')

                              ->where([

                                'email' => $request->email, 

                                'token' => $request->token

                              ])

                              ->first();

  

          if(!$updatePassword){

              return back()->withInput()->with('error', 'Invalid token!');

          }

  

          $user = DB::table('internship_users')->where('email', $request->email)

                      ->update(['password' => Hash::make($request->password)]);

 

          DB::table('password_resets')->where(['email'=> $request->email])->delete();
		  // return view('backend.internship.login-registration')->with('message', 'Your password has been changed!');
      session()->flash('message','Your password has been changed!');
		  return view('backend.internship.login-registration');
		  // return redirect()->route('internship')->with('message', 'Your password has been changed!');
      //    return redirect('/login')->with('message', 'Your password has been changed!');

      }

}