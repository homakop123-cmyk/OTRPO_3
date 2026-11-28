<?php

use App\Http\Controllers\LocomotiveController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FriendController;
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

    Route::post('/users/{user}/friend', [FriendController::class, 'store'])->name('friends.store');
    Route::delete('/users/{user}/friend', [FriendController::class, 'destroy'])->name('friends.destroy');

    Route::get('/feed', [LocomotiveController::class, 'feed'])->name('feed');

    Route::post('/locomotives/{locomotive}/comments', [CommentController::class, 'store'])->name('comments.store');    
});

Route::resource('locomotives', LocomotiveController::class)->only(['index', 'show']);
