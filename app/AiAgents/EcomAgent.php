<?php

namespace App\AiAgents;

use LarAgent\Agent;
use App\AiAgents\Drivers\CustomOllamaDriver;

class EcomAgent extends Agent
{
    protected $model = 'hermes3:latest';

    protected $history = 'in_memory';

    protected $provider = 'ollama';

    protected $tools = [];

    // Add default values for properties that might cause typed property errors
    protected $maxCompletionTokens = 1000;
    protected $contextWindowSize = 50000;
    protected $temperature = 1.0;
    protected $reinjectInstructionsPer = 0;
    protected $useDeveloperForInstructions = false;

    public function instructions()
    {
        return "You are an e-commerce AI assistant specialized in helping users with product recommendations, order tracking, and general inquiries related to online shopping. Provide clear and concise responses, and always aim to enhance the customer\'s shopping experience.";
    }

    public function prompt($message)
    {
        return $message;
    }

    protected function setupProviderData(): void
    {
        // Define our custom provider configuration
        $provider = [
            'driver' => CustomOllamaDriver::class,
            'api_key' => env('OLLAMA_API_KEY', 'ollama'),
            'api_url' => env('OLLAMA_API_URL', 'http://localhost:11435'),
            'model' => $this->model,
        ];

        // Set up the driver if not already set
        if (! isset($this->driver)) {
            $this->driver = $provider['driver'];
        }

        if (! isset($this->history)) {
            $this->history = config('laragent.default_chat_history', 'in_memory');
        }

        $this->providerName = $this->provider;
        $this->setupDriverConfigs($provider);

        // Build settings and initialize the driver
        $settings = array_merge($provider, $this->buildConfigsFromAgent());
        $this->initDriver($settings);
    }
}
