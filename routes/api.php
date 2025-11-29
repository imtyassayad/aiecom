<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/orders', [DashboardController::class, 'getOrders']);
Route::get('/chart-data', [DashboardController::class, 'getChartData']);

// Include AI Provider Routes
require base_path('routes/ai_provider_routes.php');

// Include Voice Chat Routes
require base_path('routes/voice_chat.php');