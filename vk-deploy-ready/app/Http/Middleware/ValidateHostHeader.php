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
        $hostHeader = strtolower($request->header('Host'));
        $trustedDomains = ['vidyakosh.nic.in', 'www.vidyakosh.nic.in','10.246.72.35'];

        if (!in_array($hostHeader, $trustedDomains)) {
            auth()->logout();
            return abort(403, 'Access Denied');
        }

        return $next($request);
    }

}


