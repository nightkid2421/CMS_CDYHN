<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ForcePasswordChange
{
    /**
     * CORE-01: Buộc đổi mật khẩu lần đầu
     * Nếu must_change_password = true → redirect về trang đổi MK
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->user() && $request->user()->must_change_password) {
            if (!$request->routeIs('password.change', 'password.update', 'logout')) {
                return redirect()->route('password.change')
                    ->with('warning', 'Vui lòng đổi mật khẩu trước khi tiếp tục.');
            }
        }

        return $next($request);
    }
}
