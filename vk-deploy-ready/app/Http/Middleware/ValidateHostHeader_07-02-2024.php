<?php

namespace App\Http\Middleware;
use App\Repositories\Frontend\Auth\UserRepository;
use Closure;
use Illuminate\Http\Request;

class ValidateHostHeader
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle($request, Closure $next)
    {
        // Get the "Host" header from the request.
        $hostHeader1 = $request->header('Host');
        // $hostHeader='10.1.02.203';
        $hostHeader = 'https://'.$hostHeader1;
        
        // List of trusted domains
        //$trustedDomains = [config('app.url')]; 
        $link = url('/');
        $trustedDomains = [$link]; 

        
        // Use your configuration key
        // Check if the "Host" header matches a trusted domain.
        if (!in_array($hostHeader, $trustedDomains)) {
            auth()->logout();
            abort(404, 'custom_error_page');
            return response('Access Denied', 403); // Reject the request.
        }

        return $next($request);
    }


}


