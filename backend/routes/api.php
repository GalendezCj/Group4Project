<?php

use App\Http\Controllers\admin\AdminDashboardController;
use App\Http\Controllers\AuthenticationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ✅ Public routes (no authentication needed)
Route::post('/authenticates', [AuthenticationController::class, 'authenticate']);
Route::post('/register', [AuthenticationController::class, 'register']);

// ✅ Protected routes (require Sanctum token)
Route::group(['middleware' => ['auth:sanctum']], function () { 
    Route::get('/dashboard', [AdminDashboardController::class, 'index']);
    Route::get('/logout', [AuthenticationController::class, 'logout']);
});
