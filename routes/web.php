<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

Route::prefix('portfolio')->group(function () {
    Route::get('/', [PortfolioController::class, 'home']);
    Route::get('/projects', [PortfolioController::class, 'projects']);
    Route::get('/contact', [PortfolioController::class, 'contact']);
});
