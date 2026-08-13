<?php
namespace App\Http\Middleware;

use Closure,Session;
use Request;
use App\Helpers\MiscHelper;

class SetUserSession
{

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = null)
    {
        
        //if(!request()->ajax()){
        if (!Session::has('user_session')) {
            //$ip=\Request::getClientIp(true);
			$ip=$_SERVER['HTTP_CLIENT_IP'];;
            Session(['user_session'=>$ip."-".time()]);
        }else{
            Session(['user_session'=>session('user_session')]);
            
        }

        
       // }
        return $next($request);    
    }

    
}