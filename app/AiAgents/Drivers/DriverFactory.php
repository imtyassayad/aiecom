<?php

namespace App\AiAgents\Drivers;

use LarAgent\Core\Contracts\LlmDriver as LlmDriverInterface;

class DriverFactory
{
    /**
     * Create a driver instance based on the provider name
     *
     * @param string $provider The provider name ('ollama' or 'openai')
     * @param array $config Configuration array for the driver
     * @return LlmDriverInterface
     * @throws \Exception
     */
    public static function create(string $provider = null, array $config = []): LlmDriverInterface
    {
        // Default to the provider from .env or 'ollama'
        $provider = $provider ?? env('AI_PROVIDER', 'ollama');
        
        // Normalize provider name
        $provider = strtolower(trim($provider));

        switch ($provider) {
            case 'openai':
                return self::createOpenAI($config);
            
            case 'ollama':
                return self::createOllama($config);
            
            default:
                throw new \Exception("Unsupported AI provider: {$provider}. Supported providers are 'ollama' and 'openai'.");
        }
    }

    /**
     * Create an OpenAI driver instance
     *
     * @param array $config
     * @return OpenAIDriver
     */
    protected static function createOpenAI(array $config = []): OpenAIDriver
    {
        $defaultConfig = [
            'api_key' => env('OPENAI_API_KEY'),
            'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
            'temperature' => env('OPENAI_TEMPERATURE', 0.7),
        ];

        $mergedConfig = array_merge($defaultConfig, $config);

        return new OpenAIDriver($mergedConfig);
    }

    /**
     * Create an Ollama driver instance
     *
     * @param array $config
     * @return CustomOllamaDriver
     */
    protected static function createOllama(array $config = []): CustomOllamaDriver
    {
        $defaultConfig = [
            'api_key' => env('OLLAMA_API_KEY', 'ollama'),
            'api_url' => env('OLLAMA_API_URL', 'http://localhost:11434'),
            'model' => env('OLLAMA_MODEL', 'agent:latest'),
            'temperature' => env('OLLAMA_TEMPERATURE', 0.7),
        ];

        $mergedConfig = array_merge($defaultConfig, $config);

        return new CustomOllamaDriver($mergedConfig);
    }

    /**
     * Get available providers
     *
     * @return array
     */
    public static function getAvailableProviders(): array
    {
        return ['ollama', 'openai'];
    }

    /**
     * Check if a provider is available
     *
     * @param string $provider
     * @return bool
     */
    public static function isProviderAvailable(string $provider): bool
    {
        return in_array(strtolower($provider), self::getAvailableProviders());
    }
}
