<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsBoarder
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::check()) {
            return redirect()->route('boarder.login')->with('error', 'Please login first.');
        }

        if (Auth::user()->role !== 'boarder') {
            return redirect()->route('home')->with('error', 'Access denied. Boarder access required.');
        }

        return $next($request);
    }
}