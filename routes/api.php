<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionController;


Route::post('/auth/login', [AuthController::class, 'login']);


Route::middleware('auth:sanctum')->prefix('transactions')->group(function () {
    Route::post('/create', [TransactionController::class, 'create']);
    Route::get('/status', [TransactionController::class, 'status']);
});
