<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;



Route::get('/', [DashboardController::class, 'index']);
Route::post('/send-content', [DashboardController::class, 'send']);