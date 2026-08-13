<?php
   
namespace App\Http\Controllers\Backend\Api;
   
use Illuminate\Http\Request;
use App\Http\Controllers\API\BaseController as BaseController;
use App\Http\Controllers\Backend\Api\BaseController as ApiBaseController;
use Illuminate\Support\Facades\Auth;
use Validator;
use App\Models\Api\Apps;
use App\Models\Auth\User;
use Illuminate\Support\Facades\Hash;

class AuthApiController extends ApiBaseController
{
    // public function signin(Request $request)
    // {
    //     if(Auth::attempt(['id' => $request->id, 'private_key' => $request->private_key])){ 
    //         $authUser = Auth::apps(); 
    //         $success['token'] =  $authUser->createToken('MyAuthApps')->plainTextToken; 
    //         $success['name'] =  $authUser->name;
   
    //         return $this->sendResponse($success, 'User signed in');
    //     } 
    //     else{ 
    //         return $this->sendError('Unauthorised.', ['error'=>'Unauthorised']);
    //     } 
    // }
    // public function signup(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'name' => 'required',
    //         // 'email' => 'required|email',
    //          'private_key' => 'private_key',
    //         // 'confirm_password' => 'required|same:password',
    //     ]);
   
    //     if($validator->fails()){
    //         return $this->sendError('Error validation', $validator->errors());       
    //     }
   
    //     $input = $request->all();
    //     $input['private_key'] = bcrypt($input['private_key']);
    //     $user = Apps::create($input);
    //     //$success['token'] =  $user->createToken('MyAuthApp')->plainTextToken;
    //     $success['name'] =  $user->name;
   
    //     return $this->sendResponse($success, 'Api User created successfully.');
    // }
    /**
     * Login and return Sanctum Token
     */
    public function login(Request $request)
    {
        // Validate request
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Find user by email
        $user = User::where('email', $request->email)->first();
        // Check user and password
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                "status"  => false,
                "message" => "Invalid credentials"
            ], 401);
        }

        // Create token
        $token = $user->createToken('mobile')->plainTextToken;

        return response()->json([
            "status"  => true,
            "message" => "Login successful",
             //"user"    => $user,
            "token"   => $token
        ]);
    }

    /**
     * Logout (Revoke current token)
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            "status"  => true,
            "message" => "Logged out successfully"
        ]);
    }

    /**
     * Logout from all devices (optional)
     */
    public function logoutAll(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            "status"  => true,
            "message" => "Logged out from all devices"
        ]);
    }
   
}