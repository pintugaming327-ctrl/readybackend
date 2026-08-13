<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Closure;
use Auth;
use Session;
use Redirect;

class SingleSession
{

    public function handle($request, Closure $next)
    {
    	if(Auth::Check()){
	    	$previous_session = Auth::User()->session_id;
	        if ($previous_session!=Session::getId()) {
	            Session::flush();
	            return redirect(route('frontend.auth.logout'));
	        }
	        
	        return $next($request);
    	}else{
			return redirect('/');
    	}
    }
}    
