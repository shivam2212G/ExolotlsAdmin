<?php

use App\Http\Controllers\Api\AppUserAuthController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return response()->json([
        'message' => 'API works',
    ]);
});

Route::post('/register', [AppUserAuthController::class, 'register']);
Route::post('/login', [AppUserAuthController::class, 'login']);
Route::post('/logout', [AppUserAuthController::class, 'logout']);

Route::get('/dashboard', [TransactionController::class, 'dashboard']);
Route::get('/transactions', [TransactionController::class, 'index']);
Route::post('/transactions', [TransactionController::class, 'store']);
Route::delete('/transactions/{transaction}', [TransactionController::class, 'destroy']);
