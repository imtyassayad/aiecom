<?php

namespace App\AiAgents;

use App\AiAgents\Drivers\DriverFactory;
use LarAgent\History\InMemoryChatHistory;
use LarAgent\Messages\UserMessage;
use LarAgent\Messages\AssistantMessage;

class StandaloneEcomAgent
{
    private $driver;
    private $chatHistory;
    private $sessionId;
    private $instructions;
    private $provider;

    public function __construct($sessionId, $provider = null)
    {
        $this->sessionId = $sessionId;
        $this->provider = $provider ?? env('AI_PROVIDER', 'ollama');
        $this->chatHistory = new InMemoryChatHistory($sessionId);
        
        // Use factory to create the appropriate driver
        $this->driver = DriverFactory::create($this->provider);
        
        $this->instructions = "You are an e-commerce AI assistant specialized in helping users with product recommendations, order tracking, and general inquiries related to online shopping. Provide clear and concise responses, and always aim to enhance the customer's shopping experience.";
    }

    public static function for($key = null, $provider = null)
    {
        $key = $key ?? uniqid();
        return new self($key, $provider);
    }

    public function respond($message)
    {
        // Add user message to history
        $this->chatHistory->addMessage(new UserMessage($message));

        // Include instructions as system message if it's the first message
        // Note: InMemoryChatHistory might return objects now, not arrays
        // Let's rely on toArray() if available or build messages carefully
        
        // For simplicity and compatibility, let's get messages and convert if needed
        // But wait, the driver expects an array of messages usually.
        // Let's see how LaraAgent does it: $messages = $this->chatHistory->toArray();
        
        // Let's check if chatHistory has toArray()
        // Assuming it does based on LaraAgent usage
        
        $messages = [];
        if (method_exists($this->chatHistory, 'toArray')) {
             $messages = $this->chatHistory->toArray();
        } else {
             // Fallback if toArray doesn't exist (unlikely given LaraAgent uses it)
             $historyMessages = $this->chatHistory->getMessages();
             foreach ($historyMessages as $msg) {
                 if (is_object($msg) && method_exists($msg, 'toArray')) {
                     $messages[] = $msg->toArray();
                 } elseif (is_array($msg)) {
                     $messages[] = $msg;
                 }
             }
        }

        $messageArray = [];
        
        // Add system message if this is the first interaction (or just prepend it)
        // It's better to always prepend system instructions for the LLM context
        $messageArray[] = [
            'role' => 'system',
            'content' => $this->instructions
        ];
        
        // Merge history
        foreach ($messages as $msg) {
            // Ensure format is correct
            if (is_array($msg)) {
                $messageArray[] = $msg;
            } elseif ($msg instanceof \LarAgent\Core\Abstractions\Message) {
                 $messageArray[] = [
                     'role' => $msg->getRole(),
                     'content' => $msg->getContent()
                 ];
            }
        }

        // Send to driver
        $response = $this->driver->sendMessage($messageArray, [
            'model' => $this->driver->getSettings()['model'],
            'temperature' => 0.7
        ]);

        // Add AI response to history
        $aiResponse = $response->getContent();
        $this->chatHistory->addMessage(new AssistantMessage($aiResponse));

        return $aiResponse;
    }

    public function chatHistory()
    {
        return $this->chatHistory;
    }
}