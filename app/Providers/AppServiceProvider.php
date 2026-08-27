<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Fix key length cho MySQL cũ
        Schema::defaultStringLength(191);
        // Force HTTPS trong production
        if (config('app.env') === 'production') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // Sử dụng Bootstrap pagination
        Paginator::useBootstrap();

        // Share settings và dữ liệu chung ra tất cả view
        View::composer('*', function ($view) {
            // Chỉ load khi đã có DB connection
            try {
                // Cache system settings
                $settings = cache()->remember('system_settings', 3600, function () {
                    return DB::table('system_settings')
                        ->where('is_public', true)
                        ->pluck('value', 'key')
                        ->toArray();
                });

                // Năm học hiện hành
                $currentAcademicYear = cache()->remember('current_academic_year', 3600, function () {
                    return DB::table('academic_years')
                        ->where('is_current', true)
                        ->first();
                });

                // Học kỳ hiện hành
                $currentSemester = cache()->remember('current_semester', 3600, function () {
                    return DB::table('semesters')
                        ->where('is_current', true)
                        ->first();
                });

                $view->with('systemSettings', $settings);
                $view->with('currentAcademicYear', $currentAcademicYear);
                $view->with('currentSemester', $currentSemester);
            } catch (\Exception $e) {
                // DB chưa sẵn sàng (chạy migrate lần đầu)
                $view->with('systemSettings', []);
                $view->with('currentAcademicYear', null);
                $view->with('currentSemester', null);
            }
        });
    }
}
