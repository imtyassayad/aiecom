<?php

namespace App\Livewire\Components;

use App\Services\DashboardChatService;
use App\Models\DashboardWidget;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Chat extends Component
{
    public $message;
    public $response = [];
    public $title = "LaraAgent";
    
    // Store the last generated visualization to allow pinning
    public $lastVisualization = null;

    public function mount()
    {
        // Load chat history from session if it exists
        $chatHistory = session('chat_history', []);
        
        if (empty($chatHistory)) {
            // Initialize with a welcome message only if no history exists
            $this->response[] = [
                'role' => 'AI',
                'message' => 'Hello! I\'m your LaraAgent. I can help you update charts, graphs, and tables on your dashboard. Try asking me to show revenue charts, top products, or recent orders!'
            ];
            
            // Save the welcome message to session
            session(['chat_history' => $this->response]);
        } else {
            // Load existing history
            $this->response = $chatHistory;
        }
    }

    public function sendMessage()
    {
        $this->validate([
            'message' => 'required',
        ]);

        // Add user's message to the response array
        $this->response[] = ['role' => 'User', 'message' => $this->message];
        
        // Save updated chat history to session
        session(['chat_history' => $this->response]);

        try {
            // Process the message using the DashboardChatService through dependency injection
            $dashboardChatService = app(DashboardChatService::class);
            $result = $dashboardChatService->processMessage($this->message);

            // Check if the response contains chart/table update instructions
            if ($result['updateData']) {
                // Store the visualization data in session for the insights page
                session()->put('ai_visualization', $result['updateData']);
                session()->save();
                
                \Log::info('Visualization data stored in session', ['data' => $result['updateData']]);
                
                // Store the visualization for potential pinning
                $this->lastVisualization = $result['updateData'];
                
                // Dispatch event for real-time update if already on the insights page
                $this->dispatch('insight-generated', data: $result['updateData']);
                
                // Detect if user wants to VIEW/SEE the data
                $viewKeywords = ['show', 'display', 'visualize', 'see', 'view', 'chart', 'graph', 'table'];
                $userIntent = strtolower($this->message);
                $shouldRedirect = false;
                
                foreach ($viewKeywords as $keyword) {
                    if (str_contains($userIntent, $keyword)) {
                        $shouldRedirect = true;
                        break;
                    }
                }
                
                \Log::info('Redirect decision', [
                    'shouldRedirect' => $shouldRedirect,
                    'currentRoute' => request()->path(),
                    'hasUpdateData' => !is_null($result['updateData'])
                ]);
                
                // Auto-redirect to AI insights page to show the visualization
                // BUT only if we are not already there!
                $currentRoute = request()->route()->getName();
                
                if ($shouldRedirect && $currentRoute !== 'ai-insights') {
                    // Use JavaScript to navigate after a brief moment to ensure session is saved
                    $this->dispatch('navigate-to-insights');
                } elseif ($currentRoute === 'ai-insights') {
                    // We are already here, just ensure the component updates
                    // The 'insight-generated' event dispatched above should handle it
                    \Log::info('Already on insights page, skipping redirect');
                }
            } else {
                $this->lastVisualization = null;
            }

            // Clean the response by removing think tags in all formats
            $cleaned = $result['response'];
            
            // Remove <think>...</think> tags
            $cleaned = preg_replace('/<think>.*?<\/think>/s', '', $cleaned);
            
            // Remove self-closing <think/> tags
            $cleaned = preg_replace('/<think\s*\/>/s', '', $cleaned);
            
            // Remove any remaining think tag variations
            $cleaned = preg_replace('/<\/?think[^>]*>/i', '', $cleaned);
            
            // Normalize whitespace
            $cleaned = trim(preg_replace('/\s+/', ' ', $cleaned));

            // Generate Audio for the response
            try {
                $elevenLabs = app(\App\Services\ElevenLabsService::class);
                $speechText = $this->cleanTextForSpeech($cleaned);
                
                // Only generate audio if text is not too long (to save credits/time)
                if (strlen($speechText) < 1000) {
                    $audioContent = $elevenLabs->textToSpeech($speechText);
                    
                    if ($audioContent) {
                        $audioBase64 = base64_encode($audioContent);
                        $this->dispatch('play-audio', audio: $audioBase64);
                    }
                }
            } catch (\Exception $e) {
                \Log::error('Audio generation failed: ' . $e->getMessage());
            }

            // Add AI's response to the response array
            $this->response[] = [
                'role' => 'AI', 
                'message' => $cleaned,
                'hasVisual' => !is_null($result['updateData'])
            ];
            
            // Save updated chat history to session
            session(['chat_history' => $this->response]);
        } catch (\Exception $e) {
            // Handle any errors from the AI agent
            $this->response[] = ['role' => 'AI', 'message' => 'Sorry, I encountered an error: ' . $e->getMessage()];
            
            // Save updated chat history to session
            session(['chat_history' => $this->response]);
        }

        $this->message = ''; // Clear the input field after submission
    }

    /**
     * Clean text for better speech synthesis
     */
    private function cleanTextForSpeech($text)
    {
        // Remove markdown bold/italic
        $text = preg_replace('/[*_]{1,3}([^*_]+)[*_]{1,3}/', '$1', $text);
        
        // Remove code blocks
        $text = preg_replace('/```[\s\S]*?```/', 'Code block omitted.', $text);
        
        // Remove inline code
        $text = preg_replace('/`([^`]+)`/', '$1', $text);
        
        // Remove links
        $text = preg_replace('/\[([^\]]+)\]\([^)]+\)/', '$1', $text);
        
        return trim($text);
    }
    
    public function pinVisual()
    {
        if (!$this->lastVisualization) {
            return;
        }
        
        // Create a new widget
        DashboardWidget::create([
            'user_id' => Auth::id() ?? 1, // Fallback to 1 for dev if not auth
            'title' => ucfirst($this->lastVisualization['data']['type'] ?? 'Widget'),
            'type' => $this->lastVisualization['type'],
            'config' => $this->lastVisualization['data'],
            'position_x' => 0,
            'position_y' => 0, // Logic to find next available position could be added here
            'width' => 4, // Default width
            'height' => 4 // Default height
        ]);
        
        $this->dispatch('widgetPinned');
        
        // Notify user
        $this->response[] = [
            'role' => 'AI',
            'message' => 'I\'ve pinned that visualization to your dashboard!'
        ];
    }


    public function suggestMessage($message)
    {
        $this->message = $message;
        $this->sendMessage();
    }

    public function quickAction($action)
    {
        $message = '';
        switch($action) {
            case 'revenue':
                $message = "Show revenue chart for the last 6 months";
                break;
            case 'orders':
                $message = "Show recent orders table";
                break;
            case 'products':
                $message = "Show top selling products chart";
                break;
            case 'customers':
                $message = "Show customer acquisition chart";
                break;
        }

        $this->message = $message;
        $this->sendMessage();
    }
    
    public function clearHistory()
    {
        // Clear session history
        session()->forget('chat_history');
        
        // Reset response array with welcome message
        $this->response = [
            [
                'role' => 'AI',
                'message' => 'Chat history cleared! How can I help you today?'
            ]
        ];
        
        // Save the fresh state to session
        session(['chat_history' => $this->response]);
    }

    public function render()
    {
        return view('livewire.components.chat');
    }
}