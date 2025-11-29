<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ElevenLabsService;
use App\Services\AudioTranscriptionService;
use App\Services\DashboardChatService;
use Illuminate\Support\Facades\Log;

class VoiceChatController extends Controller
{
    protected $elevenLabs;
    protected $transcription;
    protected $chatService;

    public function __construct(
        ElevenLabsService $elevenLabs,
        AudioTranscriptionService $transcription,
        DashboardChatService $chatService
    ) {
        $this->elevenLabs = $elevenLabs;
        $this->transcription = $transcription;
        $this->chatService = $chatService;
    }

    /**
     * Handle voice interaction
     * 
     * Flow:
     * 1. Audio Input -> Transcription (STT)
     * 2. Text -> AI Agent -> AI Response
     * 3. AI Response -> Audio (TTS)
     */
    public function handle(Request $request)
    {
        try {
            // 1. Validate Input
            $request->validate([
                'audio' => 'required|file|mimes:wav,mp3,webm,m4a,ogg',
            ]);

            $audioFile = $request->file('audio');

            // 2. Transcribe Audio (STT)
            $transcribedText = $this->transcription->transcribe($audioFile);

            if (!$transcribedText) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to transcribe audio. Please try again.'
                ], 400);
            }

            // 3. Get AI Response
            // We use the existing DashboardChatService which handles context and tools
            $aiResult = $this->chatService->processMessage($transcribedText);
            $aiTextResponse = $aiResult['response'] ?? "I didn't understand that.";

            // 4. Convert AI Response to Audio (TTS)
            // Strip any markdown or code blocks for better speech
            $cleanText = $this->cleanTextForSpeech($aiTextResponse);
            $audioContent = $this->elevenLabs->textToSpeech($cleanText);

            if (!$audioContent) {
                // Fallback: Return text only if TTS fails
                return response()->json([
                    'success' => true,
                    'user_text' => $transcribedText,
                    'ai_text' => $aiTextResponse,
                    'audio_base64' => null,
                    'update_data' => $aiResult['updateData'] ?? null
                ]);
            }

            // 5. Return Response
            return response()->json([
                'success' => true,
                'user_text' => $transcribedText,
                'ai_text' => $aiTextResponse,
                'audio_base64' => base64_encode($audioContent),
                'update_data' => $aiResult['updateData'] ?? null
            ]);

        } catch (\Exception $e) {
            Log::error('Voice Chat Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred processing your voice request.'
            ], 500);
        }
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
}
