<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\OrderController;

Route::get('/events', [EventController::class, 'index']);
Route::get('/events/{event}', [EventController::class, 'show']);
Route::post('/orders', [OrderController::class, 'store']);
Route::get('/tickets/qr/{token}', [\App\Http\Controllers\Api\QrCodeController::class, 'show'])->name('tickets.qr');
Route::post('/verify-ticket', [\App\Http\Controllers\Api\TicketVerificationController::class, 'verify']);
