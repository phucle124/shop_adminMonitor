<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureKhachHangAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->has('ma_khach_hang')) {
            return redirect()->route('login')->with('auth_message', 'Vui lòng đăng nhập tài khoản khách hàng');
        }
        return $next($request);
    }

}
