<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\HolidayController;
use App\Http\Controllers\HR\LeaveApprovalController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'can:admin'])->prefix('admin')->group(function () {
    Route::get('/holidays', [HolidayController::class, 'index'])->name('holidays.index');
    Route::post('/holidays', [HolidayController::class, 'store'])->name('holidays.store');
    Route::delete('/holidays/{id}', [HolidayController::class, 'destroy'])->name('holidays.destroy');
});

    Route::post('/leave-requests/{id}/approve', [LeaveApprovalController::class, 'approve'])->middleware('auth');
    Route::post('/leave-requests/{id}/reject', [LeaveApprovalController::class, 'reject'])->middleware('auth');
    Route::post('/leave-requests/{id}/comment', [LeaveApprovalController::class, 'comment'])->middleware('auth');