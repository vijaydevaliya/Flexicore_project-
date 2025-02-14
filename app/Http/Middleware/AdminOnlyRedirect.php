<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminOnlyRedirect
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            // If the user is not logged in, allow them to access public routes.
            return $next($request);
        }

        if (Auth::user()->role_as == '0') {
            
            return $next($request);
        }
        return redirect('/admin/dashboard')->with('error', 'Admins cannot access public pages.');

    }
}
