<?php

namespace App\AiAgents\Helpers;

use App\AiAgents\Drivers\DriverFactory;

class ProviderHelper
{
    /**
     * Get the current default AI provider
     *
     * @return string
     */
    public static function getDefaultProvider(): string
    {
        return env('AI_PROVIDER', 'ollama');
    }

    /**
     * Check if a provider is properly configured
     *
     * @param string $provider
     * @return array ['configured' => bool, 'message' => string]
     */
    public static function checkProviderConfiguration(string $provider): array
    {
        $provider = strtolower($provider);

        switch ($provider) {
            case 'openai':
                $apiKey = env('OPENAI_API_KEY');
                if (empty($apiKey)) {
                    return [
                        'configured' => false,
                        'message' => 'OPENAI_API_KEY is not set in .env file'
                    ];
                }
                if (strlen($apiKey) < 20 || !str_starts_with($apiKey, 'sk-')) {
                    return [
                        'configured' => false,
                        'message' => 'OPENAI_API_KEY appears to be invalid'
                    ];
                }
                return [
                    'configured' => true,
                    'message' => 'OpenAI is properly configured'
                ];

            case 'ollama':
                $apiUrl = env('OLLAMA_API_URL', 'http://localhost:11434');
                try {
                    $response = @file_get_contents($apiUrl . '/api/tags', false, stream_context_create([
                        'http' => ['timeout' => 2]
                    ]));
                    if ($response === false) {
                        return [
                            'configured' => false,
                            'message' => 'Cannot connect to Ollama at ' . $apiUrl
                        ];
                    }
                    return [
                        'configured' => true,
                        'message' => 'Ollama is running and accessible'
                    ];
                } catch (\Exception $e) {
                    return [
                        'configured' => false,
                        'message' => 'Error connecting to Ollama: ' . $e->getMessage()
                    ];
                }

            default:
                return [
                    'configured' => false,
                    'message' => "Unknown provider: {$provider}"
                ];
        }
    }

    /**
     * Get available providers
     *
     * @return array
     */
    public static function getAvailableProviders(): array
    {
        return DriverFactory::getAvailableProviders();
    }

    /**
     * Get provider configuration details
     *
     * @param string $provider
     * @return array
     */
    public static function getProviderConfig(string $provider): array
    {
        $provider = strtolower($provider);

        switch ($provider) {
            case 'openai':
                return [
                    'provider' => 'openai',
                    'name' => 'OpenAI',
                    'api_key' => env('OPENAI_API_KEY') ? '***' . substr(env('OPENAI_API_KEY'), -4) : 'Not Set',
                    'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
                    'temperature' => env('OPENAI_TEMPERATURE', 0.7),
                    'type' => 'cloud',
                ];

            case 'ollama':
                return [
                    'provider' => 'ollama',
                    'name' => 'Ollama',
                    'api_url' => env('OLLAMA_API_URL', 'http://localhost:11434'),
                    'model' => env('OLLAMA_MODEL', 'hermes3:latest'),
                    'temperature' => env('OLLAMA_TEMPERATURE', 0.7),
                    'type' => 'local',
                ];

            default:
                return [];
        }
    }

    /**
     * Get all providers status
     *
     * @return array
     */
    public static function getProvidersStatus(): array
    {
        $status = [];
        
        foreach (self::getAvailableProviders() as $provider) {
            $config = self::getProviderConfig($provider);
            $check = self::checkProviderConfiguration($provider);
            
            $status[$provider] = array_merge($config, [
                'configured' => $check['configured'],
                'status_message' => $check['message'],
                'is_default' => $provider === self::getDefaultProvider(),
            ]);
        }

        return $status;
    }

    /**
     * Validate and get provider
     *
     * @param string|null $provider
     * @param bool $throwOnError
     * @return string
     * @throws \Exception
     */
    public static function validateProvider(?string $provider = null, bool $throwOnError = true): string
    {
        $provider = $provider ?? self::getDefaultProvider();
        $provider = strtolower($provider);

        if (!DriverFactory::isProviderAvailable($provider)) {
            if ($throwOnError) {
                throw new \Exception("Invalid provider: {$provider}. Available providers: " . implode(', ', self::getAvailableProviders()));
            }
            return self::getDefaultProvider();
        }

        $check = self::checkProviderConfiguration($provider);
        if (!$check['configured'] && $throwOnError) {
            throw new \Exception("Provider {$provider} is not properly configured: " . $check['message']);
        }

        return $provider;
    }
}
