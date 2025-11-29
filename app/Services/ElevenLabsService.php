<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ElevenLabsService
{
    protected $apiKey;
    protected $voiceId;
    protected $baseUrl = 'https://api.elevenlabs.io/v1';

    public function __construct()
    {
        $this->apiKey = env('ELEVENLABS_API_KEY');
        $this->voiceId = env('ELEVENLABS_VOICE_ID', '21m00Tcm4TlvDq8ikWAM'); // Default to Rachel
    }

    /**
     * Convert text to speech
     *
     * @param string $text
     * @return string|null Binary audio data or null on failure
     */
    public function textToSpeech(string $text)
    {
        if (empty($this->apiKey)) {
            Log::error('ElevenLabs API key is missing');
            return null;
        }

        try {
            $response = Http::withHeaders([
                'xi-api-key' => $this->apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'audio/mpeg',
            ])->post("{$this->baseUrl}/text-to-speech/{$this->voiceId}", [
                'text' => $text,
                'model_id' => 'eleven_flash_v2_5',
                'voice_settings' => [
                    'stability' => 0.5,
                    'similarity_boost' => 0.5,
                ],
            ]);

            if ($response->successful()) {
                return $response->body();
            }

            Log::error('ElevenLabs API Error: ' . $response->body());
            return null;

        } catch (\Exception $e) {
            Log::error('ElevenLabs Exception: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get available voices
     */
    public function getVoices()
    {
        if (empty($this->apiKey)) {
            return [];
        }

        $response = Http::withHeaders([
            'xi-api-key' => $this->apiKey,
        ])->get("{$this->baseUrl}/voices");

        if ($response->successful()) {
            return $response->json()['voices'] ?? [];
        }

        return [];
    }
}
