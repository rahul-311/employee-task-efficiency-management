<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;


class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Check if the user is logged in
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }
    
        // Check if the user's role_id is in the allowed roles
        if (!in_array(Auth::user()->role_id, $roles)) {
            return redirect()->route('dashboard')->with('error', 'You do not have permission to access this page.');
        }
    
        return $next($request);
    }
}
