<?php

use App\Http\Controllers\Api\AlertController;
use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ModuleController;
use Illuminate\Support\Facades\Route;

// Public: connectivity check (open http://<host>:8000/api/ping in a phone browser to test the network).
Route::get('/ping', fn () => response()->json(['status' => 'ok', 'app' => config('app.name')]));

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:30,1');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:30,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);

    Route::get('/dashboard', DashboardController::class);
    Route::get('/appointments/{appointment}', [AppointmentController::class, 'show']);
    Route::post('/appointments', [AppointmentController::class, 'store']);
    Route::get('/notifications', [AlertController::class, 'index']);
    Route::post('/notifications/read-all', [AlertController::class, 'readAll']);

    Route::get('/chat/messages', [ChatController::class, 'index']);
    Route::post('/chat/messages', [ChatController::class, 'store']);

    Route::get('/patients', [ModuleController::class, 'patients']);
    Route::get('/doctors', [ModuleController::class, 'doctors']);
    Route::get('/invoices', [ModuleController::class, 'invoices']);
    Route::get('/prescriptions', [ModuleController::class, 'prescriptions']);
});
