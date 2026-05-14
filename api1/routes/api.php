<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DomainController;
use App\Http\Controllers\Api\ContentController;

Route::get('/domains', [DomainController::class, 'index']);

Route::post('/content', [ContentController::class, 'store']);


