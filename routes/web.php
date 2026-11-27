<?php

use App\Http\Controllers\LocomotiveController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LocomotiveController::class, 'index']);

// Действия только для авторизованных пользователей
Route::middleware('auth')->group(function () {
    Route::resource('locomotives', LocomotiveController::class)->except(['index', 'show']);

    Route::patch('/locomotives/{locomotive}/restore', [LocomotiveController::class, 'restore'])
        ->withTrashed()->name('locomotives.restore');
    Route::delete('/locomotives/{locomotive}/force', [LocomotiveController::class, 'forceDelete'])
        ->withTrashed()->name('locomotives.force-delete');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
});

Route::resource('locomotives', LocomotiveController::class)->only(['index', 'show']);
