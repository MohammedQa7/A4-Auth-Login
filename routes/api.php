<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return ['status' => 'OK'];
});

Route::post('/auth/signup', [AuthController::class, 'signup']);
Route::post('/auth/login', [AuthController::class, 'login']);


Route::get('/public/info', fn () => response()->json([
    'message' => 'Welcome stranger! This info is public.',
]));

Route::get('/protected/profile', [AuthController::class, 'profile']);

