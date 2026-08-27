<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAccountStatus
{
    /**
     * Kiểm tra trạng thái tài khoản đang đăng nhập
     * - Tài khoản bị khóa/vô hiệu hóa → đăng xuất
     * - Tài khoản hết hiệu lực → đăng xuất
     * - Tài khoản bị khóa tạm → đăng xuất
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        // Kiểm tra tài khoản bị vô hiệu hóa
        if ($user->status !== 'active') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')
                ->withErrors(['login' => 'Tài khoản đã bị vô hiệu hóa. Vui lòng liên hệ quản trị viên.']);
        }

        // Kiểm tra tài khoản hết hiệu lực
        if ($user->isExpired()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')
                ->withErrors(['login' => 'Tài khoản đã hết hiệu lực.']);
        }

        // Kiểm tra khóa tạm
        if ($user->isTemporarilyLocked()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')
                ->withErrors(['login' => 'Tài khoản đang bị khóa tạm thời.']);
        }

        return $next($request);
    }
}
