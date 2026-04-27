<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\BcController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PropertiesController;
use Illuminate\Support\Facades\Route;

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/ajax', [ApplicationController::class, 'ajaxApplications'])->name('applications.ajax');
    Route::get('/applications/{id}/details', [ApplicationController::class, 'getDetails'])->name('applications.details');
    Route::post('/applications/{id}/update-status', [ApplicationController::class, 'updateStatus'])->name('applications.update-status');
    Route::get('/applications/export/excel', [ApplicationController::class, 'exportExcel'])->name('applications.export');
    // Admin Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/properties/import', [PropertiesController::class, 'importPropertiesPost'])->name('properties.import.post');
        Route::get('/properties', [PropertiesController::class, 'index'])->name('properties.index');
        Route::post('/properties', [PropertiesController::class, 'store'])->name('properties.store');
        Route::get('/properties/{id}', [PropertiesController::class, 'show'])->name('properties.show');
        Route::put('/properties/{id}', [PropertiesController::class, 'update'])->name('properties.update');
        Route::delete('/properties/{id}', [PropertiesController::class, 'destroy'])->name('properties.destroy');
        Route::post('/properties/bulk-delete', [PropertiesController::class, 'bulkDelete'])->name('properties.bulk-delete');

        // Application management
        // Route::get('/applications', [ApplicationController::class, 'index'])->name('applications');
        // Route::get('/applications/{id}', [ApplicationController::class, 'show'])->name('applications.show');
        // Route::post('/applications/{id}/update-status', [ApplicationController::class, 'updateStatus'])->name('applications.update-status');

    });
    Route::prefix('bc')->name('bc.')->group(function () {
        Route::get('/dashboard', [BcController::class, 'dashboard'])->name('dashboard');

    });
});
// Web Routes
Route::get('/', [HomeController::class, 'index']);

Route::prefix('citizen')->name('citizen.')->group(function () {
   Route::post('/sendOtp', [HomeController::class, 'sendOtp'])->name('sendOtp');
   Route::get('/getproperties', [PropertiesController::class, 'getproperties'])->name('getproperties');
   Route::post('/searchProperty', [PropertiesController::class, 'searchProperty'])->name('searchProperty');
   Route::post('/verify-otp', [HomeController::class, 'verifyOtp'])->name('verifyOtp');
   Route::post('/name-transfer-submit', [HomeController::class, 'nameTransferSubmit'])->name('nameTransfer.submit');
   Route::post('/track-application', [HomeController::class, 'trackApplication'])
    ->name('trackApplication');

});
