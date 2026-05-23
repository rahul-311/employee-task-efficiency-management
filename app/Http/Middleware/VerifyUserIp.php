<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\Ip;

class VerifyUserIp
{
    public function handle(Request $request, Closure $next): mixed
    {
        // Skip check if user is not logged in
        if (!Auth::check()) {
            return $next($request);
        }

        // Get user's current public IP using ipify
        $ip = Http::get('https://api.ipify.org')->body();

        // Check if it's in the `ips` table
        $isAllowed = Ip::where('ip_address', $ip)->exists();

        if (!$isAllowed) {
            Auth::logout(); // force logout
            return redirect()->route('login')->with('error','Access denied: Unauthorized network IP.');
        }

        return $next($request);
    }
}

