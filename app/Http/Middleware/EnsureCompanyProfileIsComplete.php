<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCompanyProfileIsComplete
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle($request, Closure $next)
    {
        if ($request->routeIs('company.profile.complete')) {
            return $next($request);
        }
        $user = Auth::user();

        if ($user && $user->company && !$user->company->profile_completed) {
            return redirect()->route('company.profile.complete');
        }

        return $next($request);
    }
}
