<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class MemberIsLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if( !Auth::check() )
        {
            return $next($request);// chua login thi moi cho login hoac register
        }
        else
        {
            Auth::logout();
            return redirect()->route('index')->with('error', 'Đã đăng xuất để Login hoặc Register!!!');
        } 
    }
}
