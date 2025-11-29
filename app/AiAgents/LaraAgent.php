<?php

namespace App\AiAgents;

use App\AiAgents\Drivers\DriverFactory;
use LarAgent\Core\Contracts\ChatHistory as ChatHistoryInterface;
use LarAgent\History\InMemoryChatHistory;
use LarAgent\Messages\UserMessage;
use LarAgent\Messages\AssistantMessage;

class LaraAgent
{
    protected $driver;
    protected ChatHistoryInterface $chatHistory;
    protected string $sessionId;
    protected string $provider;

    public function __construct($sessionId, $provider = null)
    {
        $this->sessionId = $sessionId;
        $this->provider = $provider ?? env('AI_PROVIDER', 'ollama');
        
        // Use factory to create the appropriate driver
        $this->driver = DriverFactory::create($this->provider);
        $this->chatHistory = new InMemoryChatHistory($sessionId);
    }

    public function send($message)
    {
        // Add user message to history
        $this->chatHistory->addMessage(new UserMessage($message));

        // Get chat history as array for the LLM
        $messages = $this->chatHistory->toArray();

        // Prepare instructions for dashboard interactions
        $systemMessage = [
            'role' => 'system',
            'content' => $this->getSystemInstructions()
        ];

        // Prepend system message to the conversation
        array_unshift($messages, $systemMessage);

        // Send to driver
        $response = $this->driver->sendMessage($messages, [
            'model' => $this->driver->getSettings()['model']
        ]);

        // Add AI response to history
        $this->chatHistory->addMessage(new AssistantMessage($response->getContent()));

        return $response->getContent();
    }

    private function getSystemInstructions()
    {
        return "You are LaraAgent, a specialized dashboard assistant for an e-commerce platform. Your role is to interpret user requests about charts, graphs, and tables on the dashboard and provide structured responses that can be used to update the dashboard visualizations.

When a user asks about:
- Charts/graphs: Understand what type of chart they want (line, bar, pie/doughnut) and what data they're interested in (revenue, sales, customers, products, etc.)
- Tables: Understand what data they want to see (orders, customers, products, etc.)
- Specific time ranges: Pay attention to time references like 'last month', 'this year', 'past 6 months', etc.
- IMPORTANT DISTINCTION:
  * **Product Categories**: When user asks about 'categories', 'category sales', 'sales by category' - they want grouped data by category (Electronics, Clothing, etc.)
  * **Individual Products**: When user asks about 'products', 'product sales', 'top selling products', 'specific products' - they want individual product names (iPhone 13, Samsung TV, etc.)

Your response should be helpful but concise. Focus on understanding the user's intent rather than providing raw data in your response text, as the system will automatically detect the need to update dashboard elements based on the user's request.

For example:
- If someone asks 'Show revenue chart', you can respond with 'Here's the revenue chart for the last 6 months' and the system will automatically update the revenue chart
- If someone asks 'Show top selling products', respond with 'Here are the top selling individual products' and the system will show specific product names
- If someone asks 'Show sales by category', respond with 'Here are sales grouped by product categories' and the system will show category data

Always be helpful and confirm that you've processed their request to update the dashboard.";
    }

    public function getChatHistory()
    {
        return $this->chatHistory;
    }
}