<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class BoarderMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('boarder.login')->with('error', 'Please login first.');
        }

        if (Auth::user()->role !== 'boarder') {
            // send non-boarders to the home page instead of admin dashboard
            return redirect()->route('home')->with('error', 'Access denied. Boarder access required.');
        }

        return $next($request);
    }
}
