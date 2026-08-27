<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * CORE-01: Hiển thị trang đăng nhập
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * CORE-01: Xử lý đăng nhập
     * - Xác thực bằng username/email/mã CB
     * - Khóa tạm sau 5 lần sai
     * - Ghi log thành công/thất bại
     */
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ], [
            'login.required' => 'Vui lòng nhập tên đăng nhập',
            'password.required' => 'Vui lòng nhập mật khẩu',
        ]);

        $loginField = $request->input('login');
        $password = $request->input('password');

        // Tìm user theo username, email hoặc mã CB
        $user = User::where('username', $loginField)
            ->orWhere('email', $loginField)
            ->orWhere('staff_code', $loginField)
            ->first();

        // Không tìm thấy → thông báo chung (không lộ tài khoản)
        if (!$user) {
            AuditLog::log('login_failed', 'CORE', [
                'description' => "Đăng nhập thất bại: tài khoản '{$loginField}' không tồn tại",
            ]);
            return back()->withInput($request->only('login'))
                ->withErrors(['login' => 'Tên đăng nhập hoặc mật khẩu không đúng.']);
        }

        // Kiểm tra tài khoản bị khóa vĩnh viễn
        if ($user->status !== 'active') {
            AuditLog::log('login_failed', 'CORE', [
                'description' => "Đăng nhập thất bại: tài khoản '{$loginField}' đang bị {$user->status}",
                'entity_type' => User::class,
                'entity_id' => $user->id,
            ]);
            return back()->withInput($request->only('login'))
                ->withErrors(['login' => 'Tài khoản đã bị khóa. Vui lòng liên hệ quản trị viên.']);
        }

        // Kiểm tra khóa tạm thời (sau 5 lần sai)
        if ($user->isTemporarilyLocked()) {
            $minutes = $user->locked_until->diffInMinutes(now());
            return back()->withInput($request->only('login'))
                ->withErrors(['login' => "Tài khoản bị khóa tạm thời. Vui lòng thử lại sau {$minutes} phút."]);
        }

        // Kiểm tra hết hiệu lực
        if ($user->isExpired()) {
            return back()->withInput($request->only('login'))
                ->withErrors(['login' => 'Tài khoản đã hết hiệu lực. Vui lòng liên hệ quản trị viên.']);
        }

        // Xác thực mật khẩu
        if (!Hash::check($password, $user->password)) {
            $user->recordFailedLogin();

            $remaining = 5 - $user->failed_login_count;
            $msg = 'Tên đăng nhập hoặc mật khẩu không đúng.';
            if ($remaining > 0 && $remaining <= 3) {
                $msg .= " Còn {$remaining} lần thử.";
            }

            AuditLog::log('login_failed', 'CORE', [
                'description' => "Đăng nhập thất bại: sai mật khẩu lần {$user->failed_login_count}",
                'entity_type' => User::class,
                'entity_id' => $user->id,
            ]);

            return back()->withInput($request->only('login'))
                ->withErrors(['login' => $msg]);
        }

        // ✅ Đăng nhập thành công
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        $user->recordSuccessfulLogin($request->ip());

        AuditLog::log('login', 'CORE', [
            'description' => 'Đăng nhập thành công',
            'entity_type' => User::class,
            'entity_id' => $user->id,
        ]);

        // CORE-03: Điều hướng tự động
        if ($user->must_change_password) {
            return redirect()->route('password.change');
        }

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Đăng xuất — CORE-16
     */
    public function logout(Request $request)
    {
        AuditLog::log('logout', 'CORE', [
            'description' => 'Đăng xuất',
        ]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
