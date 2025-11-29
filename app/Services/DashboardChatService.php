<?php

namespace App\Services;

use App\AiAgents\LaraAgent;
use Illuminate\Support\Facades\Log;

class DashboardChatService
{
    private $laraAgent;
    private $dataService;

    public function __construct()
    {
        $this->laraAgent = new LaraAgent(session()->getId());
        $this->dataService = new DashboardDataService();
    }

    public function processMessage($message)
    {
        // Construct a system prompt to guide the AI
        $systemPrompt = "You are an AI assistant for an e-commerce dashboard. 
        Your goal is to help users analyze their sales, revenue, products, and customer data through natural conversation.
        
        CONVERSATION MODE (Default):
        When a user asks a question WITHOUT action words like 'show', 'display', 'visualize', 'chart', 'graph':
        - Provide a conversational, helpful text response
        - Answer their question about the data naturally
        - DO NOT generate a visualization JSON
        - Just have a conversation about their query
        
        Examples:
        - \"What are my top selling products?\" → Conversational answer about products
        - \"How is revenue doing?\" → Conversational answer about revenue trends
        - \"Tell me about Electronics category\" → Conversational answer about that category
        
        VISUALIZATION MODE (Only when explicitly requested):
        ONLY generate a visualization JSON when the user uses action words like:
        - 'show', 'display', 'visualize', 'chart', 'graph', 'plot', 'draw'
        
        When visualization is requested, generate JSON:
        ```json
        {
            \"answer\": \"Here's the chart you requested...\",
            \"visualization\": {
                \"type\": \"line\" | \"bar\" | \"doughnut\" | \"pie\",
                \"title\": \"Chart Title\",
                \"data_context\": \"revenue\" | \"product_categories\" | \"individual_products\" | \"customers\" | \"orders\",
                \"time_frame\": \"last month\" | \"this month\" | \"6m\" | \"1y\",
                \"show_table\": false
            }
        }
        ```
        
        Available data contexts:
        - revenue: Overall sales revenue over time
        - product_categories: Sales grouped by category (Electronics, Clothing, etc.)
        - individual_products: Specific products by name with sales data
        - customers: Customer segmentation (new vs returning)
        - orders: Order trends and data
        
        IMPORTANT RULES:
        1. By default, just CONVERSE - don't generate charts unless explicitly asked
        2. Distinguish between:
           - 'category' or 'categories' → use 'product_categories'
           - 'product' or 'products' → use 'individual_products'
        3. Never include <think> tags in your response
        4. Be friendly and helpful
        ";

        // Send the message to the LaraAgent with the system prompt context (if supported, or just prepend)
        // Assuming LaraAgent maintains history, we'll just send the user message but we might need to inject the system prompt if it's a new session
        // For this implementation, we'll append the instruction to the user message to ensure compliance
        $fullMessage = $systemPrompt . "\n\nUser Query: " . $message;

        try {
            $response = $this->laraAgent->send($fullMessage);
            
            Log::info('Raw AI Response: ' . $response);
            
            // Parse the response if it's in JSON array format (e.g., [{"type":"text","text":"..."}])
            $cleanedResponse = $this->extractActualContent($response);
            
            Log::info('Cleaned Response: ' . $cleanedResponse);

            // Extract JSON from the response
            $json = $this->extractJson($cleanedResponse);
            
            Log::info('Parsed JSON: ', ['json' => $json]);
            
            if ($json) {
                $answer = $json['answer'] ?? $cleanedResponse;
                $visualization = $json['visualization'] ?? null;
                $updateData = null;

                if ($visualization) {
                    $updateData = $this->getVisualizationData($visualization);
                    Log::info('Update Data Generated: ', ['updateData' => $updateData]);
                }

                return [
                    'response' => $answer,
                    'updateData' => $updateData
                ];
            } else {
                // Fallback if no JSON found
                return [
                    'response' => $cleanedResponse,
                    'updateData' => null
                ];
            }

        } catch (\Exception $e) {
            Log::error('AI Error: ' . $e->getMessage());
            return [
                'response' => "I'm sorry, I encountered an error processing your request.",
                'updateData' => null
            ];
        }
    }
    
    private function extractActualContent($text)
    {
        // Handle case where response is a JSON array like [{"type":"text","text":"..."}]
        $decoded = json_decode($text, true);
        
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            // If it's an array of content blocks (Claude/Anthropic format)
            if (isset($decoded[0]) && is_array($decoded[0])) {
                $textParts = [];
                foreach ($decoded as $block) {
                    if (isset($block['type']) && $block['type'] === 'text' && isset($block['text'])) {
                        $textParts[] = $block['text'];
                    } elseif (isset($block['text'])) {
                        $textParts[] = $block['text'];
                    }
                }
                return implode(' ', $textParts);
            }
        }
        
        // If not a structured format, return as-is
        return $text;
    }

    private function extractJson($text)
    {
        // 1. Try to find JSON within ```json ... ``` blocks
        if (preg_match('/```json\s*(\{.*?\})\s*```/s', $text, $matches)) {
            $decoded = json_decode($matches[1], true);
            if (json_last_error() === JSON_ERROR_NONE) return $decoded;
        }

        // 2. Try to find JSON within ``` ... ``` blocks (generic code block)
        if (preg_match('/```\s*(\{.*?\})\s*```/s', $text, $matches)) {
            $decoded = json_decode($matches[1], true);
            if (json_last_error() === JSON_ERROR_NONE) return $decoded;
        }

        // 3. Try to find the first outer-most JSON object in the text
        // This regex looks for a starting { and captures everything until the last }
        // It's greedy, so it might capture too much if there are multiple JSONs, but usually AI sends one.
        if (preg_match('/(\{.*\})/s', $text, $matches)) {
            $decoded = json_decode($matches[1], true);
            if (json_last_error() === JSON_ERROR_NONE) return $decoded;
        }

        // 4. Try to decode the entire text as JSON
        $decoded = json_decode($text, true);
        if (json_last_error() === JSON_ERROR_NONE) return $decoded;

        return null;
    }

    private function getVisualizationData($vizConfig)
    {
        $context = $vizConfig['data_context'] ?? 'revenue';
        $timeFrame = $vizConfig['time_frame'] ?? '6m';
        $type = strtolower($vizConfig['type'] ?? 'line');
        if ($type === 'donut') $type = 'doughnut';
        if ($type === 'spike') $type = 'line'; // We'll handle spike styling via dataset options if possible, or just treat as line
        // Actually, let's keep 'spike' as the type passed to frontend so we can detect it and apply specific options
        // But Chart.js will crash if type is 'spike'.
        // So we should set a separate 'displayType' or similar.
        // Let's just map it to 'line' here and maybe add a 'variant' key.
        
        $variant = null;
        if ($vizConfig['type'] === 'spike') {
            $type = 'line';
            $variant = 'spike';
        }
        if ($vizConfig['type'] === 'area') {
            $type = 'line';
            $variant = 'area';
        }
        $showTable = $vizConfig['show_table'] ?? false;

        $data = [];

        switch ($context) {
            case 'revenue':
                $data = $this->dataService->getRevenueData($timeFrame);
                break;
            case 'product_categories':
                $data = $this->dataService->getProductData($timeFrame, $type);
                break;
            case 'individual_products':
                $data = $this->dataService->getIndividualProductSales(10, 'inventory_value', $type);
                break;
            case 'products':
                // Legacy fallback - default to individual products
                $data = $this->dataService->getIndividualProductSales(10, 'inventory_value', $type);
                break;
            case 'customers':
                $data = $this->dataService->getCustomerData($timeFrame);
                break;
            case 'orders':
                // Check if user explicitly asked for a chart
                if ($type === 'table') {
                    $data = $this->dataService->getOrdersData($timeFrame);
                } else {
                    // Return trend data for charts
                    $data = $this->dataService->getOrdersTrendData($timeFrame);
                }
                break;
            case 'conversion':
                $data = $this->dataService->getConversionData($timeFrame);
                break;
            default:
                $data = $this->dataService->getRevenueData($timeFrame);
        }

        // Override type if specified in data service (some return specific types)
        // but we want to respect AI's choice if possible, or merge.
        // For now, let's trust the data service's structure but ensure type matches if it's a chart
        
        if (isset($data['type'])) {
            // It's a chart data structure
            $result = [
                'type' => 'chart',
                'data' => array_merge($data, [
                    'type' => $type,
                    'variant' => $variant
                ]) 
            ];

            // If it's a chart, let's also try to attach relevant table data for the "Combined View"
            // ONLY if explicitly requested
            if ($showTable) {
                if ($context === 'orders') {
                    $result['table_data'] = $this->dataService->getOrdersData($timeFrame);
                } elseif ($context === 'revenue') {
                     // For revenue, we could show the raw data points as a table
                     // But the current getRevenueData returns aggregated chart data.
                     // Let's just fetch recent orders as a context supplement
                     $result['table_data'] = $this->dataService->getOrdersData($timeFrame);
                } elseif ($context === 'products') {
                     // For products, the chart data itself is good for a table
                     // We can transform the chart datasets back to a table structure or just fetch top products
                     // Let's use the chart data labels and values for a simple table
                     $tableData = [];
                     $labels = $data['labels'] ?? [];
                     $dataset = $data['datasets'][0]['data'] ?? [];
                     foreach ($labels as $i => $label) {
                         $tableData[] = [
                             'Category' => $label,
                             'Value' => $dataset[$i] ?? 0
                         ];
                     }
                     $result['table_data'] = $tableData;
                }
            }

            return $result;
        } else {
            // It's likely a table (array of arrays)
            return [
                'type' => 'table',
                'data' => $data
            ];
        }
    }
}