<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasswordChangeController extends Controller
{
    public function show()
    {
        return view('auth.change-password');
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $rules = [
            'new_password' => 'required|string|min:8|confirmed',
        ];

        // Nếu không phải lần đầu thì cần nhập mật khẩu cũ
        if (!$user->must_change_password) {
            $rules['current_password'] = 'required|string';
        }

        $request->validate($rules, [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại',
            'new_password.required' => 'Vui lòng nhập mật khẩu mới',
            'new_password.min' => 'Mật khẩu mới tối thiểu 8 ký tự',
            'new_password.confirmed' => 'Xác nhận mật khẩu không khớp',
        ]);

        // Kiểm tra mật khẩu cũ
        if (!$user->must_change_password && !Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng']);
        }

        // Không cho đặt giống mật khẩu cũ
        if (Hash::check($request->new_password, $user->password)) {
            return back()->withErrors(['new_password' => 'Mật khẩu mới không được trùng mật khẩu cũ']);
        }

        $wasForced = $user->must_change_password;
        $user->update([
            'password' => $request->new_password,
            'must_change_password' => false,
        ]);

        AuditLog::log('change_password', 'CORE', [
            'description' => $wasForced ? 'Đổi mật khẩu lần đầu' : 'Đổi mật khẩu',
            'entity_type' => get_class($user),
            'entity_id' => $user->id,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Đổi mật khẩu thành công!');
    }
}
