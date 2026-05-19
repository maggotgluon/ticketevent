<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CouponController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/event/{slug}', [\App\Http\Controllers\EventDetailController::class, 'show'])->name('events.show_detail');

// Auth Routes
Route::get('/login', [\App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [\App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
Route::get('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'register']);

// Social Auth
Route::get('/auth/{provider}', [\App\Http\Controllers\Auth\LoginController::class, 'redirectToProvider'])->name('social.login');
Route::get('/auth/{provider}/callback', [\App\Http\Controllers\Auth\LoginController::class, 'handleProviderCallback']);

// Client Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\Client\ProfileController::class, 'index'])->name('profile');
});

Route::get('/tickets/view/{token}', [\App\Http\Controllers\Client\OrderController::class, 'show'])->name('order.show_customer');

Route::prefix('admin')->middleware(['auth', 'can:access-admin'])->name('admin.')->group(function () {
    Route::get('scanner', function () {
        return view('admin.scanner');
    })->name('scanner');
    Route::resource('events', EventController::class);
    Route::resource('coupons', CouponController::class);
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    // For MVP, simple GET for approval
    Route::get('orders/{order}/approve', [OrderController::class, 'approve'])->name('orders.approve');

    Route::get('users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::post('users/{user}/promote', [\App\Http\Controllers\Admin\UserController::class, 'promote'])->name('users.promote');
    Route::post('users/{user}/demote', [\App\Http\Controllers\Admin\UserController::class, 'demote'])->name('users.demote');
});
