<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('utama');
});

/*
|--------------------------------------------------------------------------
| HALAMAN GAME
|--------------------------------------------------------------------------
*/

Route::get('/pubg', function () {
    return view('Game.tampilan_pubg');
})->name('pubg');

Route::get('/mobile_legend', function () {
    return view('Game.tampilan_ml');
})->name('mobile_legend');

Route::get('/freefire', function () {
    return view('Game.tampilan_freefire');
})->name('freefire');

Route::get('/roblox', function () {
    return view('Game.tampilan_roblox');
})->name('roblox');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

// LOGIN
Route::get(
    '/login',
    [AuthController::class, 'showLogin']
)->name('login');

// REGISTER
Route::get(
    '/sign_up',
    [AuthController::class, 'showRegister']
)->name('register');

// PROSES REGISTER
Route::post(
    '/register',
    [AuthController::class, 'register']
)->name('register.process');

// PROSES LOGIN
Route::post(
    '/login',
    [AuthController::class, 'login']
)->name('login.process');

// LOGOUT
Route::get(
    '/logout',
    [AuthController::class, 'logout']
)->name('logout');

/*
|--------------------------------------------------------------------------
| FORGOT PASSWORD
|--------------------------------------------------------------------------
*/

// FORM FORGOT PASSWORD
Route::get(
    '/forgot-password',
    [AuthController::class, 'showForgotPassword']
)->name('password.request');

// KIRIM LINK RESET
Route::post(
    '/forgot-password',
    [AuthController::class, 'sendResetLink']
)->name('password.email');

// FORM RESET PASSWORD
Route::get(
    '/reset-password/{token}',
    [AuthController::class, 'showResetPassword']
)->name('password.reset');

// UPDATE PASSWORD BARU
Route::post(
    '/reset-password',
    [AuthController::class, 'resetPassword']
)->name('password.update');

/*
|--------------------------------------------------------------------------
| ORDER
|--------------------------------------------------------------------------
*/

// SIMPAN ORDER
Route::post(
    '/order/store',
    [OrderController::class, 'store']
)->name('orders.store');

/*
|--------------------------------------------------------------------------
| ADMIN DASHBOARD
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ADMIN DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::middleware('auth')->group(function () {

        Route::get(
            '/admin/dashboard',
            [AdminController::class, 'dashboard']
        )->name('admin.dashboard');

        Route::post(
            '/admin/update-user',
            [AdminController::class, 'updateUser']
        )->name('admin.updateUser');

    });

    /*
    |--------------------------------------------------------------------------
    | SUPER ADMIN DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::middleware('auth')->group(function () {

        Route::get(
            '/superadmin/dashboard',
            [SuperAdminController::class, 'dashboard']
        )->name('superadmin.dashboard');

        Route::post(
            '/superadmin/change-role',
            [SuperAdminController::class, 'changeRole']
        )->name('superadmin.changeRole');

        Route::delete(
            '/superadmin/users/{id}',
            [SuperAdminController::class, 'destroy']
        )->name('superadmin.users.destroy');

        Route::get(
            '/superadmin/recycle-bin',
            [SuperAdminController::class, 'recycleBin']
        )->name('superadmin.recyclebin');

        Route::post(
            '/superadmin/users/{id}/restore',
            [SuperAdminController::class, 'restore']
        )->name('superadmin.users.restore');

        Route::delete(
            '/superadmin/users/{id}/force-delete',
            [SuperAdminController::class, 'forceDelete']
        )->name('superadmin.users.forceDelete');

    });
});