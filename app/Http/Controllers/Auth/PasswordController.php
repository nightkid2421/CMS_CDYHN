<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Hiển thị form đổi mật khẩu
     */
    public function showChangeForm()
    {
        $mustChange = auth()->user()->must_change_password;
        return view('auth.change-password', compact('mustChange'));
    }

    /**
     * Xử lý đổi mật khẩu
     */
    public function changePassword(Request $request)
    {
        $user = $request->user();

        $rules = [
            'new_password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ];

        // Nếu không phải đổi lần đầu → yêu cầu mật khẩu cũ
        if (!$user->must_change_password) {
            $rules['current_password'] = ['required', 'string'];
        }

        $request->validate($rules, [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'new_password.required' => 'Vui lòng nhập mật khẩu mới.',
            'new_password.confirmed' => 'Xác nhận mật khẩu không khớp.',
            'new_password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
        ]);

        // Kiểm tra mật khẩu cũ (nếu không phải đổi lần đầu)
        if (!$user->must_change_password) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng.']);
            }
        }

        // Không cho đặt mật khẩu mới giống mật khẩu cũ
        if (Hash::check($request->new_password, $user->password)) {
            return back()->withErrors(['new_password' => 'Mật khẩu mới không được trùng với mật khẩu hiện tại.']);
        }

        // Cập nhật mật khẩu
        $wasForced = $user->must_change_password;
        $user->update([
            'password' => $request->new_password,
            'must_change_password' => false,
        ]);

        AuditLog::log('change_password', 'CORE', [
            'description' => $wasForced
                ? 'Đổi mật khẩu lần đầu đăng nhập'
                : 'Đổi mật khẩu',
            'entity_type' => \App\Models\User::class,
            'entity_id' => $user->id,
        ]);

        return redirect()->route('dashboard')->with('success', 'Đổi mật khẩu thành công!');
    }
}
