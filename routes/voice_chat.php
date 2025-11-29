<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoiceChatController;

Route::prefix('api')->group(function () {
    Route::post('/voice-chat', [VoiceChatController::class, 'handle']);
});
