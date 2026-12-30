<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;

// 公開ルート（誰でもアクセス可能）
Route::middleware('web')->group(function () {
    Route::view('/', 'home')->name('home');
});

// ゲスト専用ルート（未認証のみ）
Route::middleware('guest')->group(function () {
    
});

// 認証済みルート
Route::middleware('auth')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::patch('/profile/{user}', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/{profile}/file', [ProfileController::class, 'file'])->name('profile.file');
});