<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\LeaveRequestController;
use App\Http\Controllers\Api\LeaveCreditsController;
use App\Http\Controllers\HR\LeaveApprovalController;
use App\Http\Controllers\HR\UndertimeRequestController;
use App\Http\Controllers\EmployeeController;

Route::post('/register', [RegisterController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/leave-request/vacation', [LeaveRequestController::class, 'store']);
    Route::get('/leave-credits', [LeaveCreditsController::class, 'index']);
});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/employees', [EmployeeController::class, 'index']);
    Route::get('/leave-requests', [LeaveApprovalController::class, 'index']);
    Route::post('/leave-requests/{id}/approve', [LeaveApprovalController::class, 'approve']);
    Route::post('/leave-requests/{id}/reject', [LeaveApprovalController::class, 'reject']);
    Route::post('/leave-requests/{id}/comment', [LeaveApprovalController::class, 'comment']);
    Route::get('/undertime-requests', [UndertimeRequestController::class, 'index']);
    Route::post('/undertime-requests', [UndertimeRequestController::class, 'store']);
});