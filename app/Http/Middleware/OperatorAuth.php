<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Auth;

class OperatorAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        
        $request->merge([
            'impersonatedId' => 0,
            'isImpersonated' => false,
        ]);

        if (session()->has('parent_user_id') && session('switch_for') == 'admin_to_any' && session('is_impersonated') === true) {
            $request->merge([
                'impersonatedId' => session('parent_user_id'),
                'isImpersonated' => true,

            ]);
        }
       
        if(!$user = auth()->user()) {
            //return redirect()->route('operator.login');
            return redirect('/');
        }
        $response = $next($request);


        if (session()->has('parent_operator_id') && session('switch_for') == 'operato_to_agent' && session('is_impersonated') === true) {
              return $response;
        }
        

         // dd($user->type);

        if($user->type != 9) {
            return redirectToValidDashboard($user->type);
        }
       
        return $response;
    }
}
