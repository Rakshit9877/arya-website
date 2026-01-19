<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class StudioSignupCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(auth()->check() && auth()->user()->role == 2 && auth()->user()->studio_signup == 6){
            return redirect()->route('explores');
        }elseif(auth()->user()->studio_signup == 0){
            // dd('working');
            return redirect()->route('studio.studioDetails');
        }elseif(auth()->user()->studio_signup == 1){
            return redirect()->route('studio.studioAddress');
        }elseif(auth()->user()->studio_signup == 2){
            return redirect()->route('studio.studiotime');
        }elseif(auth()->user()->studio_signup == 3){
            return redirect()->route('studio.workplaceImages');
        }elseif(auth()->user()->studio_signup == 4){
            return redirect()->route('studio.addArtist');
        }elseif(auth()->user()->studio_signup == 5){
            return redirect()->route('studio.tattoo');
        }
        return $next($request);
    }
}
