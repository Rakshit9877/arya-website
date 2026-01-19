<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

class AuthCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || auth()->user()->status !== 1) {
            $prefix = auth()->user()->role == 1 ? 'artist' : 'studio';
            Route::group(['prefix' => $prefix], function () {
            });
            auth()->logout();
            return redirect()->route('login');
        }
        return $next($request);
    }
}
