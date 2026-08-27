<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckModuleAccess
{
    /**
     * CORE-06: Kiểm tra quyền truy cập module
     * Middleware dùng trong route group của từng module
     * VD: Route::middleware('module:TCHC_HSSV')
     * Hỗ trợ nhiều code: Route::middleware('module:TCHC,TCHC_HSSV,HSSV')
     */
    public function handle(Request $request, Closure $next, string ...$moduleCodes)
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Super admin luôn có quyền
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        // Kiểm tra: user có quyền BẤT KỲ module nào trong danh sách
        foreach ($moduleCodes as $code) {
            if ($user->hasModuleAccess($code)) {
                return $next($request);
            }
        }

        abort(403, 'Bạn không có quyền truy cập module này.');
    }
}
