<?php

namespace App\Http\Controllers\Frontend\Auth;

use Mail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Carbon\Carbon;
use DB;


class OtpController extends Controller
{
    use AuthenticatesUsers;

    public function sendOtp(Request $request)
    {
		//dd(config('mail'));
		
        $email = $request->email;
        $expiryTime = Carbon::now()->addMinutes(5)->format('Y-m-d H:i');
        $randomNo = random_int(100000, 999999);
        $currentTime = Carbon::now();


        $responseData = array();
        $user = DB::table('users')->where('email',$email)->first();
        if($user != null){
            //Existing Otp
            $otpExpiry = DB::table('user_otp')
                        ->where('user_id',$user->id)
                        ->first();


            //resending Mail Only for Un-Expired OTP 
            if((!empty($otpExpiry) && $otpExpiry->otp_expiry >= $currentTime && $otpExpiry->expired == 1)){

                $data = array(
                        'toemail'=> 'vidya.kosh@nic.in',
                        'subject'=> 'Vidyakosh Login Otp for '.$otpExpiry->user_email,
                        'otp' => $otpExpiry->otp,
                        'till_time' => $otpExpiry->otp_expiry,
                        'otpmail'=>$otpExpiry->user_email,
                    );
                      
					  
                  
                    Mail::send('backend.email.otpEmail', $data, function($message) use ($data)
                    {
                        $message->to($data['toemail'])->subject( $data['subject'] );
                    });

                    DB::table('user_otp')->where('user_id',$user->id)->update(['mail_sent' => 1]);

            }// If Otp Has Expired Via Duration, Then Generate new Otp and then send mail
            else if(!empty($otpExpiry) && $otpExpiry->otp_expiry < $currentTime){

                DB::table('user_otp')->where('user_id',$user->id)->update(array(
                    'otp' => $randomNo,
                    'otp_expiry' => $expiryTime,
                    'expired' => 1,
                    'mail_sent' => 0,
                ));

            }
            //If OTP never Generated before 
            else if(empty($otpExpiry)){
                DB::table('user_otp')->insert(array(
                    'user_id' => $user->id,
                    'user_email' => $user->email,
                    'otp' => $randomNo,
                    'expired' => 1,
                    'otp_expiry' => $expiryTime,
                ));
            }//OTP is Used but Not Expired by time
            else if(!empty($otpExpiry) && $otpExpiry->expired == 0){
                DB::table('user_otp')->where('user_id',$user->id)->update(array(
                    'otp' => $randomNo,
                    'otp_expiry' => $expiryTime,
                    'expired' => 1,
                    'mail_sent' => 0,
                ));
            }

            $otpMail = DB::table('user_otp')
                        ->where('user_id',$user->id)
                        ->first();

            if($otpMail->mail_sent != 1){
                $data = array(
                    'toemail'=> 'vidya.kosh@nic.in',
                    'subject'=> 'Vidyakosh Login Otp for '.$otpMail->user_email,
                    'otp' => $otpMail->otp,
                    'till_time' => $otpMail->otp_expiry,
                    'otpmail'=>$otpMail->user_email,
                );


                Mail::send('backend.email.otpEmail', $data, function($message) use ($data)
                {
                    $message->to($data['toemail'])->subject( $data['subject'] );
                });

                DB::table('user_otp')->where('user_id',$user->id)->update(['mail_sent' => 1]);
            }

            $responseData['message'] = "OTP sent to email address";
            $responseData['status'] = 1;

        }else{
            $responseData['message'] = "Invalid credentials or password";
            $responseData['status'] = 0;
        }
        return $responseData;

    }

}
