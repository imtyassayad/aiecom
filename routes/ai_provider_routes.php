<?php

/*
|--------------------------------------------------------------------------
| AI Provider API Routes
|--------------------------------------------------------------------------
|
| Add these routes to your routes/api.php file to enable
| AI provider management via HTTP API
|
*/

use App\Http\Controllers\AiProviderController;

// AI Provider Management Routes
Route::prefix('ai')->group(function () {
    // List all available providers
    Route::get('/providers', [AiProviderController::class, 'list'])
        ->name('ai.providers.list');
    
    // Get status of all providers
    Route::get('/providers/status', [AiProviderController::class, 'status'])
        ->name('ai.providers.status');
    
    // Test a provider connection
    Route::post('/providers/test', [AiProviderController::class, 'test'])
        ->name('ai.providers.test');
    
    // Get specific provider details
    Route::get('/providers/{provider}', [AiProviderController::class, 'show'])
        ->name('ai.providers.show');
});

/*
|--------------------------------------------------------------------------
| Example API Calls
|--------------------------------------------------------------------------
|
| GET  /api/ai/providers
|      Returns: ["ollama", "openai"]
|
| GET  /api/ai/providers/status
|      Returns: Full status of all providers with configuration
|
| GET  /api/ai/providers/openai
|      Returns: Configuration and status of OpenAI provider
|
| POST /api/ai/providers/test
|      Body: {"provider": "ollama"}
|      Returns: Test result with response time
|
*/
