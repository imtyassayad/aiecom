<?php

namespace App\AiAgents\Drivers;

use LarAgent\Core\Contracts\LlmDriver as LlmDriverInterface;
use LarAgent\Core\Contracts\Tool as ToolInterface;
use LarAgent\Core\Contracts\ToolCall as ToolCallInterface;
use LarAgent\Messages\AssistantMessage;
use Illuminate\Support\Facades\Http;

class CustomOllamaDriver implements LlmDriverInterface
{
    protected string $default_api_url = 'http://localhost:11435';
    protected string $default_api_key = 'ollama';

    protected mixed $client;
    protected array $lastResponse = [];
    protected array $config = [];
    protected array $registeredTools = [];
    protected ?array $responseSchema = null;
    protected array $settings = [];

    public function __construct(array $provider = [])
    {
        $this->settings = array_merge([
            'api_key' => $this->default_api_key,
            'api_url' => $this->default_api_url,
            'model' => 'agent:latest'
        ], $provider);

        // Set the API key and URL from provider or defaults
        $apiKey = $provider['api_key'] ?? $this->default_api_key;
        $apiUrl = $provider['api_url'] ?? $this->default_api_url;

        // Store for later use
        $this->client = [
            'api_key' => $apiKey,
            'api_url' => rtrim($apiUrl, '/'),
        ];

        // Set default config
        $this->config = [
            'model' => $provider['model'] ?? 'agent:latest',
            'temperature' => (float)($provider['temperature'] ?? 0.7),
        ];
    }

    public function sendMessage(array $messages, array $options = []): AssistantMessage
    {
        if (empty($this->client)) {
            throw new \Exception('Ollama client is not configured properly.');
        }

        // Prepare the payload with common settings
        $payload = $this->preparePayload($messages, $options);

        // Make sure messages are properly formatted for Ollama
        $formattedMessages = [];
        foreach ($payload['messages'] as $message) {
            // Ensure each message has the required structure for Ollama
            if (is_string($message)) {
                $formattedMessages[] = [
                    'role' => 'user',
                    'content' => $message
                ];
            } elseif (is_array($message)) {
                // Handle different possible message formats
                if (isset($message['content'])) {
                    $role = $message['role'] ?? 'user';
                    $content = $message['content'];

                    // Ensure content is a string
                    if (is_array($content)) {
                        // If content is an array, convert it to string
                        $content = json_encode($content);
                    } elseif (!is_string($content)) {
                        // If content is not a string, convert it to string
                        $content = (string)$content;
                    }

                    // For tool results, Ollama uses 'tool' role but may need different handling
                    if ($role === 'tool') {
                        $formattedMessages[] = [
                            'role' => 'user', // Ollama often expects 'user' role for tool results
                            'content' => $content
                        ];
                    } else {
                        $formattedMessages[] = [
                            'role' => $role,
                            'content' => $content
                        ];
                    }
                } else {
                    // If message doesn't have content, skip or handle appropriately
                    continue;
                }
            }
        }

        // Make request to Ollama API with extended timeout for slower models
        $response = Http::timeout(300) // Increased timeout to 300 seconds for large models
            ->withHeaders([
            // Ollama typically doesn't require authentication header
        ])->post($this->client['api_url'].'/api/chat', [
            'model' => $payload['model'],
            'messages' => $formattedMessages,
            'stream' => false,
            'options' => [
                'temperature' => (float)($payload['temperature'] ?? 0.7),
            ]
        ]);

        if (!$response->successful()) {
            throw new \Exception('Ollama API request failed: ' . $response->body());
        }

        $data = $response->json();

        // Log the actual response structure for debugging (remove in production)
        \Log::info('Ollama Response', ['data' => $data]);

        // Check for errors in Ollama response
        if (isset($data['error'])) {
            throw new \Exception('Ollama error: ' . $data['error']);
        }

        // Ollama response structure has 'message' with 'role' and 'content'
        if (!isset($data['message']) || !isset($data['message']['content'])) {
            // If the expected structure isn't there, let's see what fields are available
            $available_fields = array_keys($data);
            throw new \Exception('Ollama response missing expected fields. Available fields: ' . implode(', ', $available_fields) . ' Response: ' . json_encode($data));
        }

        // Store the response for potential usage info
        $this->lastResponse = [
            'choices' => [
                [
                    'message' => [
                        'role' => $data['message']['role'] ?? 'assistant',
                        'content' => $data['message']['content'],
                    ],
                    'finishReason' => $data['done_reason'] ?? 'stop',
                ]
            ],
            'usage' => isset($data['total_duration']) ? [
                'prompt_eval_count' => $data['prompt_eval_count'] ?? 0,
                'eval_count' => $data['eval_count'] ?? 0,
                'total_duration' => $data['total_duration'] ?? 0,
            ] : [],
        ];

        $content = $this->lastResponse['choices'][0]['message']['content'];
        $metaData = [
            'usage' => $this->lastResponse['usage'],
        ];

        return new AssistantMessage($content, $metaData);
    }

    public function sendMessageStreamed(array $messages, array $options = [], ?callable $callback = null): \Generator
    {
        throw new \Exception('Streaming not implemented for Custom Ollama Driver yet.');
    }

    public function registerTool(ToolInterface $tool): self
    {
        $this->registeredTools[$tool->getName()] = $tool;
        return $this;
    }

    public function getRegisteredTools(): array
    {
        return $this->registeredTools;
    }

    public function getTool(string $name): ToolInterface
    {
        if (!isset($this->registeredTools[$name])) {
            throw new \Exception("Tool {$name} not found");
        }
        return $this->registeredTools[$name];
    }

    public function setResponseSchema(array $schema): self
    {
        $this->responseSchema = $schema;
        return $this;
    }

    public function getResponseSchema(): ?array
    {
        return $this->responseSchema;
    }

    public function setConfig(array $config): self
    {
        $this->config = array_merge($this->config, $config);
        return $this;
    }

    public function getConfig(): array
    {
        return $this->config;
    }

    public function getLastResponse(): ?array
    {
        return $this->lastResponse;
    }

    public function getSettings(): array
    {
        return $this->settings;
    }

    public function structuredOutputEnabled(): bool
    {
        return $this->responseSchema !== null;
    }

    public function toolResultToMessage(ToolCallInterface $toolCall, mixed $result): array
    {
        return [
            'role' => 'tool',
            'content' => json_encode([$toolCall->getToolName() => $result]),
            'tool_call_id' => $toolCall->getId(),
        ];
    }

    public function toolCallsToMessage(array $toolCalls): array
    {
        $toolCallsArray = [];
        foreach ($toolCalls as $tc) {
            $toolCallsArray[] = $this->toolCallToContent($tc);
        }

        return [
            'role' => 'assistant',
            'tool_calls' => $toolCallsArray,
        ];
    }

    protected function toolCallToContent(ToolCallInterface $toolCall): array
    {
        $this->validateJson($toolCall->getArguments());

        return [
            'id' => $toolCall->getId(),
            'type' => 'function',
            'function' => [
                'name' => $toolCall->getToolName(),
                'arguments' => $toolCall->getArguments(),
            ],
        ];
    }

    protected function validateJson(string $json): void
    {
        json_decode($json, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \JsonException('Invalid JSON provided for tool call arguments: ' . $json);
        }
    }

    /**
     * Prepare the payload for API request with common settings
     *
     * @param  array  $messages  The messages to send
     * @param  array  $options  Configuration options
     * @return array The prepared payload
     */
    protected function preparePayload(array $messages, array $options = []): array
    {
        // Add model if from provider data if not provided via options
        if (empty($options['model'])) {
            $options['model'] = $this->getSettings()['model'] ?? 'agent:latest';
        }

        $this->setConfig($options);

        $payload = array_merge($this->getConfig(), [
            'messages' => $messages,
        ]);

        // Set default temperature if not provided
        if (!isset($payload['temperature'])) {
            $payload['temperature'] = 0.7;
        }

        return $payload;
    }
}