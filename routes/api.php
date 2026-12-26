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

Route::get('/protected/profile', function (Request $request) {
    if (! preg_match('/^Bearer\s+(\S+)$/i', $request->header('Authorization', ''), $matches)) {
        return response()->json(['error' => 'Access token required'], 401);
    }
    $token = $matches[1];

    return response()->json(['message' => 'Token received']);
});
