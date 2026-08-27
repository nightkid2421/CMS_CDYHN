<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    public const HOME = '/';

    public function boot(): void
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::middleware('web')->group(base_path('routes/web.php'));
        });
    }

    /**
     * Cấu hình Rate Limiting cho ứng dụng
     */
    protected function configureRateLimiting(): void
    {
        // CORE-01: Giới hạn đăng nhập — 5 lần/phút theo IP
        // Khi vượt quá → redirect về trang login kèm thông báo lỗi
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)
                ->by($request->ip())
                ->response(function (Request $request, array $headers) {
                    $retryAfter = $headers['Retry-After'] ?? 60;

                    return redirect()->route('login')
                        ->withInput($request->only('login'))
                        ->withErrors([
                            'login' => "Bạn đã thử đăng nhập quá nhiều lần. Vui lòng đợi {$retryAfter} giây rồi thử lại.",
                        ]);
                });
        });
    }
}
