<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AudioTranscriptionService
{
    protected $apiKey;
    protected $baseUrl = 'https://api.openai.com/v1';

    public function __construct()
    {
        $this->apiKey = env('OPENAI_API_KEY');
    }

    /**
     * Transcribe audio file to text using OpenAI Whisper
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @return string|null Transcribed text or null on failure
     */
    public function transcribe($file)
    {
        if (empty($this->apiKey)) {
            Log::error('OpenAI API key is missing for transcription');
            return null;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
            ])->attach(
                'file', file_get_contents($file->getRealPath()), $file->getClientOriginalName()
            )->post("{$this->baseUrl}/audio/transcriptions", [
                'model' => 'whisper-1',
                'language' => 'en', // Optional: auto-detect if removed
            ]);

            if ($response->successful()) {
                return $response->json()['text'] ?? null;
            }

            Log::error('Whisper API Error: ' . $response->body());
            return null;

        } catch (\Exception $e) {
            Log::error('Transcription Exception: ' . $e->getMessage());
            return null;
        }
    }
}
