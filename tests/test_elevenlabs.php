<?php

use App\Services\ElevenLabsService;

$service = new ElevenLabsService();

echo "Testing ElevenLabs API...\n";

// 1. Check Voices (verifies API Key)
echo "Fetching voices...\n";
$voices = $service->getVoices();

if (empty($voices)) {
    echo "❌ Failed to fetch voices. Check your API Key.\n";
    exit(1);
} else {
    echo "✅ Successfully fetched " . count($voices) . " voices.\n";
    echo "First voice: " . $voices[0]['name'] . " (" . $voices[0]['voice_id'] . ")\n";
}

// 2. Test TTS
echo "\nTesting Text-to-Speech...\n";
$audio = $service->textToSpeech("Hello, this is a test.");

if ($audio) {
    echo "✅ TTS Successful! Audio size: " . strlen($audio) . " bytes\n";
} else {
    echo "❌ TTS Failed. Check laravel.log for details.\n";
}
