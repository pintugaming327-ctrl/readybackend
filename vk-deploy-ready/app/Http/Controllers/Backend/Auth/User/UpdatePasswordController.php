<?php

namespace App\Http\Controllers\Backend\Auth\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\User\UpdatePasswordRequest;
use App\Repositories\Frontend\Auth\UserRepository;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Encryption;
use Redirect;
use Session;

/**
 * Class UpdatePasswordController.
 */
class UpdatePasswordController extends Controller
{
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
     * @param UpdatePasswordRequest $request
     *
     * @return mixed
     * @throws \App\Exceptions\GeneralException
     */
    public function update(Request $request)
    {
        
        require 'js/encryption/Encryption.php';
        $nonceValue=$_POST['enckey'];
        $Encryption = new Encryption();
        $old_password = $Encryption->decrypt($_POST['old_password'], $nonceValue);
        $password = $Encryption->decrypt($_POST['password'], $nonceValue);
        $password_confirmation = $Encryption->decrypt($_POST['password_confirmation'], $nonceValue);
       
        $request->request->add(['password' => $password]);
        $request->request->add(['password_confirmation' => $password_confirmation]);

        $validator = Validator::make($request->all(), [
            'password' => 'required|string|min:8|max:20|regex:/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{6,}$/',
            'password_confirmation' => 'required|string|min:8|max:20|regex:/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{6,}$/',
        ]);

        if($validator->passes()){
            if($password!=$password_confirmation){
                return back()->withFlashDanger(trans('Confirm password does not match'));
            }else{
                $this->userRepository->updatePassword(array('old_password' => $old_password , 'password' => $password));
                return redirect()->route('admin.account')->withFlashSuccess(__('strings.frontend.user.password_updated'));
            }
        }else{
            return back()->with('errors',$validator->errors());  
            //return Redirect::back()->withErrors(['msg', $validator->errors()]);
            //return redirect()->route('admin.account')->withFlashError(__($validator->errors()));
        }
    }


    public function updatePassword(Request $request)
    {
        
        require 'js/encryption/Encryption.php';
        $nonceValue=$_POST['enckey'];
        $Encryption = new Encryption();
       /* $old_password = $Encryption->decrypt($_POST['old_password'], $nonceValue);
        $password = $Encryption->decrypt($_POST['password'], $nonceValue);
        $password_confirmation = $Encryption->decrypt($_POST['password_confirmation'], $nonceValue);*/
       
        $request->request->add(['password' => $_POST['password']]);
        $request->request->add(['password_confirmation' => $_POST['password_confirmation']]);

        $validator = Validator::make($request->all(), [
            'password' => 'required|string|min:8|max:20|regex:/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{6,}$/',
            'password_confirmation' => 'required|string|min:8|max:20|regex:/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{6,}$/',
        ]);
        
        if($validator->passes()){
            if($_POST['password']!=$_POST['password_confirmation']){
                return back()->with('message','Confirm password does not match');
            }else{
                $this->userRepository->updatePassword(array('old_password' => $_POST['old_password'] , 'password' => $_POST['password']));
                return redirect('user/mycourse')->withFlashSuccess(__('strings.frontend.user.password_updated'));
            }
        }else{
            return back()->with('errors',$validator->errors());  
            //return Redirect::back()->withErrors(['msg', $validator->errors()]);
            //return redirect()->route('admin.account')->withFlashError(__($validator->errors()));
        }
    }
}
