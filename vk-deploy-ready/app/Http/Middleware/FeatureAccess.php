<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class FeatureAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $feature)
    {
        if (! featureEnabled($feature)) {
            abort(403, 'This feature has expired or is disabled.');
        }
        return $next($request);
    }
}
