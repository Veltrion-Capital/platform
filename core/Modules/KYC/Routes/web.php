<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CustomKycController;
use App\Http\Controllers\User\CustomUserKycController;

Route::prefix('admin')->middleware(['web', 'adminLoginOtpCheck', 'adminAuthCheck'])->group(function () {
    Route::get('id', [CustomKycController::class, 'index'])->name('admin.id.index');
    Route::get('id/{id}', [CustomKycController::class, 'view'])->name('admin.id.view');
    Route::post('id/process', [CustomKycController::class, 'process'])->name('admin.id.process');
    Route::post('id/delete/{id}', [CustomKycController::class, 'delete'])->name('admin.id.delete');
});

Route::prefix('user')->middleware(['web', 'loginOtpCheck', 'onlyLoggedIn'])->group(function () {
    Route::get('id', [CustomUserKycController::class, 'status'])->name('user.id.status');
    Route::get('id/upload', [CustomUserKycController::class, 'upload'])->name('user.id.upload');
    Route::post('id/upload', [CustomUserKycController::class, 'uploadValidate'])->name('user.id.upload-validate');
});
