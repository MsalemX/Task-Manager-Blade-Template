<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Ensure views rendered during tests have an `$errors` variable
        // to match Laravel's default `web` middleware behavior.
        View::share('errors', session()->get('errors', new ViewErrorBag()));

        // بالعربية: نضمن توافر المتغير `$errors` داخل الـ views حتى
        // عندما يتم تشغيل أجزاء من التطبيق خلال الاختبارات بدون
        // تشغيل كامل مجموعة الـ middleware الخاصة بـ web.
    }
}
