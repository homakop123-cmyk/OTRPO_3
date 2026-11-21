<?php

use App\Http\Controllers\LocomotiveController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LocomotiveController::class, 'index']);

Route::resource('locomotives', LocomotiveController::class);
