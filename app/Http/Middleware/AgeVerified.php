<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AgeVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    // public function handle(Request $request, Closure $next)
    // {
    //     return $next($request);
    // }



     public function handle(Request $request,Closure $next)
     {

        $verified = $request->session()->get(
            'age_verified',
            false
        );

        $expiry = $request->session()->get(
            'age_verified_until',
            0
        );

        if (
            $verified !== true ||
            $expiry <= now()->timestamp
        ) {
            $request->session()->forget([
                'age_verified',
                'age_verification_method',
                'age_verified_at',
                'age_verified_until',
                'age_google_identity',
            ]);

            return redirect()
                ->route('age.verification')
                ->with('error', 'Please verify your age to continue.');
        }

        return $next($request);
    }

}
