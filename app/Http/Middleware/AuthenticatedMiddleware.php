<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticatedMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {


        // 1 before login=> login-,register ->call
        // 1 after login=> admin,superadmin can access || login,register -> cannot call

        //after login
        // if (Auth::user()) {
        //     if (Auth::user()->role == "admin" || Auth::user()->role == "superAdmin") {

        //         if ($request->route()->getName() == "login" || $request->route()->getName() == "register") {
        //             return back(); //
        //         } else {
        //             return $next($request);
        //         }
        //     } else {
        //         // return  abort(404);
        //         return back(); //for simple user cannot access
        //     }
        // } else {
        //     return $next($request);
        // }


        if (Auth::user()) {
            return $request->route()->getName() == 'login' || $request->route()->getName() == 'register' ?  back() :  $next($request);
        }else{
             return $next($request);
        }
    }
}
