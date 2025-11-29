<?php

namespace App\AiAgents\Drivers;

use LarAgent\Core\Contracts\LlmDriver as LlmDriverInterface;
use LarAgent\Core\Contracts\Tool as ToolInterface;
use LarAgent\Core\Contracts\ToolCall as ToolCallInterface;
use LarAgent\Messages\AssistantMessage;
use Illuminate\Support\Facades\Http;

class OpenAIDriver implements LlmDriverInterface
{
    protected string $default_api_url = 'https://api.openai.com/v1';
    protected string $default_model = 'gpt-4o-mini';

    protected mixed $client;
    protected array $lastResponse = [];
    protected array $config = [];
    protected array $registeredTools = [];
    protected ?array $responseSchema = null;
    protected array $settings = [];

    public function __construct(array $provider = [])
    {
        $this->settings = array_merge([
            'api_key' => env('OPENAI_API_KEY'),
            'api_url' => $this->default_api_url,
            'model' => $this->default_model
        ], $provider);

        // Validate API key
        if (empty($this->settings['api_key'])) {
            throw new \Exception('OpenAI API key is required. Please set OPENAI_API_KEY in your .env file.');
        }

        // Set the API key and URL from provider or defaults
        $apiKey = $provider['api_key'] ?? $this->settings['api_key'];
        $apiUrl = $provider['api_url'] ?? $this->default_api_url;

        // Store for later use
        $this->client = [
            'api_key' => $apiKey,
            'api_url' => rtrim($apiUrl, '/'),
        ];

        // Set default config
        $this->config = [
            'model' => $provider['model'] ?? $this->default_model,
            'temperature' => (float)($provider['temperature'] ?? 0.7),
        ];
    }

    public function sendMessage(array $messages, array $options = []): AssistantMessage
    {
        if (empty($this->client)) {
            throw new \Exception('OpenAI client is not configured properly.');
        }

        // Prepare the payload with common settings
        $payload = $this->preparePayload($messages, $options);

        // Format messages for OpenAI API
        $formattedMessages = [];
        foreach ($payload['messages'] as $message) {
            if (is_string($message)) {
                $formattedMessages[] = [
                    'role' => 'user',
                    'content' => $message
                ];
            } elseif (is_array($message)) {
                if (isset($message['content'])) {
                    $role = $message['role'] ?? 'user';
                    $content = $message['content'];

                    // Ensure content is a string
                    if (is_array($content)) {
                        $content = json_encode($content);
                    } elseif (!is_string($content)) {
                        $content = (string)$content;
                    }

                    $formattedMessages[] = [
                        'role' => $role,
                        'content' => $content
                    ];
                }
            }
        }

        // Make request to OpenAI API
        $response = Http::timeout(60)
            ->withHeaders([
                'Authorization' => 'Bearer ' . $this->client['api_key'],
                'Content-Type' => 'application/json',
            ])
            ->post($this->client['api_url'] . '/chat/completions', [
                'model' => $payload['model'],
                'messages' => $formattedMessages,
                'temperature' => (float)($payload['temperature'] ?? 0.7),
            ]);

        if (!$response->successful()) {
            throw new \Exception('OpenAI API request failed: ' . $response->body());
        }

        $data = $response->json();

        // Log the actual response structure for debugging
        \Log::info('OpenAI Response', ['data' => $data]);

        // Check for errors in OpenAI response
        if (isset($data['error'])) {
            throw new \Exception('OpenAI error: ' . ($data['error']['message'] ?? json_encode($data['error'])));
        }

        // OpenAI response structure
        if (!isset($data['choices'][0]['message']['content'])) {
            throw new \Exception('OpenAI response missing expected fields. Response: ' . json_encode($data));
        }

        // Store the response
        $this->lastResponse = $data;

        $content = $data['choices'][0]['message']['content'];
        $metaData = [
            'usage' => $data['usage'] ?? [],
            'model' => $data['model'] ?? $payload['model'],
            'finish_reason' => $data['choices'][0]['finish_reason'] ?? 'stop',
        ];

        return new AssistantMessage($content, $metaData);
    }

    public function sendMessageStreamed(array $messages, array $options = [], ?callable $callback = null): \Generator
    {
        throw new \Exception('Streaming not implemented for OpenAI Driver yet.');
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
            $options['model'] = $this->getSettings()['model'] ?? $this->default_model;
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
