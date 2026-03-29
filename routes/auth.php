<?php

use App\Http\Controllers\Auth\CustomLoginController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('login', [CustomLoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [CustomLoginController::class, 'destroy'])->name('logout');
});
