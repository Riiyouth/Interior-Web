<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // If user is not logged in, redirect to login with error
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        // If user is logged in but not admin, redirect to home with error
        if (!Auth::user()->is_admin) {
            return back()->with('error', 'Unauthorized access');
        }

        return $next($request);
    }
}
