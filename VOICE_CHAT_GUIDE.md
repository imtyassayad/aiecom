# 🎙️ Voice Chat Setup Guide

This feature allows users to talk to the AI assistant using their voice and hear the response back.

## 🔧 Configuration

### 1. Get API Keys
- **ElevenLabs API Key**: [Get it here](https://elevenlabs.io/subscription)
- **OpenAI API Key**: [Get it here](https://platform.openai.com/api-keys) (Required for transcription)

### 2. Update .env
Add these to your `.env` file:

```env
# ElevenLabs (Text-to-Speech)
ELEVENLABS_API_KEY=your-elevenlabs-key
ELEVENLABS_VOICE_ID=21m00Tcm4TlvDq8ikWAM

# OpenAI (Speech-to-Text)
OPENAI_API_KEY=sk-your-openai-key
```

## 🚀 How It Works

1. **User speaks** → Audio recorded by frontend
2. **Upload** → Sent to `/api/voice-chat`
3. **Transcription** → OpenAI Whisper converts Audio to Text
4. **AI Processing** → Text sent to your AI Agent (Ollama or OpenAI)
5. **Response** → AI generates text response
6. **Synthesis** → ElevenLabs converts AI text to Audio
7. **Playback** → Frontend plays the audio response

## 📡 API Endpoint

**POST** `/api/voice-chat`

**Body (FormData):**
- `audio`: File (mp3, wav, webm, etc.)

**Response:**
```json
{
    "success": true,
    "user_text": "Show me revenue for last month",
    "ai_text": "Here is the revenue chart...",
    "audio_base64": "SUQzBAAAAAAAI1RTU0U...",
    "update_data": { ... } // Dashboard update data if applicable
}
```

## 💻 Frontend Implementation Example

Here's a simple JavaScript snippet to test it:

```javascript
async function sendVoiceMessage(audioBlob) {
    const formData = new FormData();
    formData.append('audio', audioBlob);

    const response = await fetch('/api/voice-chat', {
        method: 'POST',
        body: formData
    });

    const data = await response.json();
    
    if (data.success) {
        // Play audio response
        const audio = new Audio('data:audio/mpeg;base64,' + data.audio_base64);
        audio.play();
        
        // Show text
        console.log('User said:', data.user_text);
        console.log('AI said:', data.ai_text);
    }
}
```

## 🔍 Troubleshooting

- **Transcription Failed**: Check your `OPENAI_API_KEY`.
- **No Audio Response**: Check your `ELEVENLABS_API_KEY`.
- **500 Error**: Check `storage/logs/laravel.log` for details.
