<?php

/*
|--------------------------------------------------------------------------
| AI Provider Test Script
|--------------------------------------------------------------------------
|
| This script demonstrates how to use both Ollama and OpenAI providers
| Run with: php artisan tinker
| Then paste the code from this file
|
*/

use App\AiAgents\StandaloneEcomAgent;
use App\AiAgents\LaraAgent;

// Example 1: Using default provider from .env
echo "=== Example 1: Default Provider ===\n";
$agent1 = StandaloneEcomAgent::for();
$response1 = $agent1->respond("Hello! What can you help me with?");
echo "Response: {$response1}\n\n";

// Example 2: Explicitly using Ollama
echo "=== Example 2: Ollama Provider ===\n";
$agent2 = StandaloneEcomAgent::for('session-ollama', 'ollama');
$response2 = $agent2->respond("Tell me about your services");
echo "Response: {$response2}\n\n";

// Example 3: Explicitly using OpenAI (requires OPENAI_API_KEY in .env)
echo "=== Example 3: OpenAI Provider ===\n";
try {
    $agent3 = StandaloneEcomAgent::for('session-openai', 'openai');
    $response3 = $agent3->respond("What are your top products?");
    echo "Response: {$response3}\n\n";
} catch (Exception $e) {
    echo "Error: {$e->getMessage()}\n";
    echo "Make sure OPENAI_API_KEY is set in your .env file\n\n";
}

// Example 4: Using LaraAgent with different providers
echo "=== Example 4: LaraAgent with Ollama ===\n";
$laraAgent1 = new LaraAgent('dashboard-session', 'ollama');
$dashResponse1 = $laraAgent1->send("Show me revenue data");
echo "Response: {$dashResponse1}\n\n";

echo "=== Example 5: LaraAgent with OpenAI ===\n";
try {
    $laraAgent2 = new LaraAgent('dashboard-session-2', 'openai');
    $dashResponse2 = $laraAgent2->send("Show me top selling products");
    echo "Response: {$dashResponse2}\n\n";
} catch (Exception $e) {
    echo "Error: {$e->getMessage()}\n";
    echo "Make sure OPENAI_API_KEY is set in your .env file\n\n";
}

// Example 6: Dynamic provider selection based on condition
echo "=== Example 6: Dynamic Provider Selection ===\n";
$useOpenAI = false; // Change this to true to use OpenAI
$provider = $useOpenAI ? 'openai' : 'ollama';
echo "Using provider: {$provider}\n";

$agent6 = StandaloneEcomAgent::for('dynamic-session', $provider);
$response6 = $agent6->respond("What's your return policy?");
echo "Response: {$response6}\n\n";

echo "=== All Examples Complete ===\n";
