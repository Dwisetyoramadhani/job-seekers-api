<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\SessionsController;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::get('/me', [AuthController::class, 'me'])->middleware('auth:sanctum');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::get('/public/events', [EventController::class, 'index']);
Route::get('/public/events/{id}', [EventController::class, 'show']);
Route::get('/events', [EventController::class, 'myEvent'])->middleware('auth:sanctum');
Route::get('/events/{id}', [EventController::class, 'show'])->middleware('auth:sanctum');
Route::post('/events/{id}/sessions', [SessionsController::class, 'createSession'])->middleware('auth:sanctum');
Route::put('/sessions/{id}', [SessionsController::class, 'updateSession'])->middleware('auth:sanctum');
Route::delete('/sessions/{id}', [SessionsController::class, 'deleteSession'])->middleware('auth:sanctum');
Route::post('/sessions/{id}/tickets', [SessionsController::class, 'createTicket'])->middleware('auth:sanctum');

Route::resource('orders', OrderController::class)->except('destroy')->middleware('auth:sanctum');
Route::post('/orders/{id}/cancel', [OrderController::class, 'destroy'])->middleware('auth:sanctum');

Route::post('payments/orders/{id}/confirm', [PaymentController::class, 'confirm'])->middleware('auth:sanctum');
Route::get('registrations/my', [RegistrationController::class, 'myRegis'])->middleware('auth:sanctum');
Route::post('registrations/{id}/check-in', [RegistrationController::class, 'cekIn'])->middleware('auth:sanctum');
