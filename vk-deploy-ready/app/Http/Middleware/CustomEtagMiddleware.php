<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CustomEtagMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Set a custom ETag header
        // dd(md5('12345'));
        $response->headers->set('ETag', '');
        $response->headers->set('Server', '');
        return $response;
    }
}
