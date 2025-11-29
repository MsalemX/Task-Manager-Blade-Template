<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

/*
| توضيح باللّغة العربية:
| هذا الملف يحتوي على تعريف مسارات الويب للتطبيق.
| - المسارات العامة (مثل `/`) تعرض صفحات عامة.
| - تم تعريف مسارات التسجيل والدخول والخروج في قسم Auth.
| - المسارات المحمية بميدلوير `auth` تشمل لوحة المستخدم وموارد المهام.
*/

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Auth routes
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('tasks', TaskController::class)->except(['show']);
});
