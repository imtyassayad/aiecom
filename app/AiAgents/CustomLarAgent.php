<?php

namespace App\AiAgents;

use App\AiAgents\Drivers\CustomOllamaDriver;
use LarAgent\Core\Contracts\ChatHistory as ChatHistoryInterface;
use LarAgent\History\InMemoryChatHistory;

class CustomLarAgent
{
    protected $driver;
    protected ChatHistoryInterface $chatHistory;
    protected string $sessionId;

    public function __construct($sessionId, $driverConfig = [])
    {
        $this->sessionId = $sessionId;
        $this->driver = new CustomOllamaDriver($driverConfig);
        $this->chatHistory = new InMemoryChatHistory($sessionId);
    }

    public function send($message)
    {
        // Add user message to history
        $this->chatHistory->addMessage([
            'role' => 'user',
            'content' => $message
        ]);

        // Get chat history as array for the LLM
        $messages = $this->chatHistory->toArray();

        // Send to driver
        $response = $this->driver->sendMessage($messages, [
            'model' => $driverConfig['model'] ?? 'hermes3:latest'
        ]);

        // Add AI response to history
        $this->chatHistory->addMessage([
            'role' => 'assistant',
            'content' => $response->getContent()
        ]);

        return $response->getContent();
    }

    public function getChatHistory()
    {
        return $this->chatHistory;
    }
}