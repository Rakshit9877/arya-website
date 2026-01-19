<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class IsArtist
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if(auth()->user())
        if (auth()->user()->role == 1 || auth()->user()->role == 2) {
            $request->merge(['user_data' => auth()->user()]);

            return $next($request);
        }
        return redirect('/')->with('error', 'Unable to sccess');
    }
}
