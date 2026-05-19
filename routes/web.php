<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\OrderController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('scanner', function () {
        return view('admin.scanner');
    })->name('scanner');
    Route::resource('events', EventController::class);
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    // For MVP, simple GET for approval
    Route::get('orders/{order}/approve', [OrderController::class, 'approve'])->name('orders.approve');
});
