<?php

namespace App\Http\Middleware\Admin;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(FacadesAuth::check()){
            if(strtolower(Auth::user()->type)=='superadmin'){
                return $next($request);
                
            }else{
                return redirect()->back();
            }
        }else{
            return redirect('/');
        }
        
    }
}
