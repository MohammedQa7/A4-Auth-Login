<?php

use App\Http\Controllers\AuthController;
use App\Http\Middleware\SupabaseAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return ['status' => 'OK'];
});

Route::get('/public/info', fn () => response()->json([
    'message' => 'Welcome stranger! This info is public.',
]));

Route::middleware(SupabaseAuth::class)->group(function () {
    Route::get('/protected/profile', [AuthController::class, 'profile']);
    Route::get('/protected/dashboard', [AuthController::class, 'dashboard']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
});
