# Quick Start: Dual AI Provider Setup

## 🚀 3-Minute Setup Guide

### Step 1: Choose Your Provider

#### Option A: Use Ollama (Free, Local)
1. Make sure Ollama is installed and running
2. Pull a model: `ollama pull hermes3:latest`
3. Add to `.env`:
```env
AI_PROVIDER=ollama
OLLAMA_API_URL=http://localhost:11434
OLLAMA_MODEL=hermes3:latest
```

#### Option B: Use OpenAI (Cloud, Paid)
1. Get API key from https://platform.openai.com/api-keys
2. Add to `.env`:
```env
AI_PROVIDER=openai
OPENAI_API_KEY=sk-your-actual-key-here
OPENAI_MODEL=gpt-4o-mini
```

### Step 2: Test Your Configuration

Run this command:
```bash
php artisan ai:provider status
```

You should see a green checkmark (✓) for your configured provider.

### Step 3: Test the Connection

```bash
php artisan ai:provider test
```

This sends a test message and shows the response.

### Step 4: Use in Your Code

That's it! Your existing code will now use the provider you selected in `.env`:

```php
// This will use whichever provider you set as AI_PROVIDER
$agent = StandaloneEcomAgent::for();
$response = $agent->respond("Hello!");
```

## 🔄 Switching Providers

### Switch Globally
Change in `.env`:
```env
AI_PROVIDER=openai  # Change from 'ollama' to 'openai'
```

### Switch Per Request
```php
// Use OpenAI for this specific request
$agent = StandaloneEcomAgent::for('session-1', 'openai');

// Use Ollama for this specific request
$agent = StandaloneEcomAgent::for('session-2', 'ollama');
```

## ⚡ Common Commands

```bash
# Check status of all providers
php artisan ai:provider status

# Check specific provider
php artisan ai:provider status --provider=openai

# Test connection
php artisan ai:provider test --provider=ollama

# List available providers
php artisan ai:provider list
```

## 📝 All Environment Variables

Copy these to your `.env` file:

```env
# === AI PROVIDER CONFIGURATION ===

# Choose your provider: 'ollama' or 'openai'
AI_PROVIDER=ollama

# --- Ollama Settings ---
OLLAMA_API_URL=http://localhost:11434
OLLAMA_MODEL=hermes3:latest
OLLAMA_TEMPERATURE=0.7

# --- OpenAI Settings ---
OPENAI_API_KEY=sk-your-key-here
OPENAI_MODEL=gpt-4o-mini
OPENAI_TEMPERATURE=0.7
```

## ✅ Verification Checklist

- [ ] Added provider settings to `.env`
- [ ] Ran `php artisan ai:provider status` (shows green ✓)
- [ ] Ran `php artisan ai:provider test` (got a response)
- [ ] Tested in your application

## 🆘 Quick Troubleshooting

### "Cannot connect to Ollama"
```bash
# Start Ollama
ollama serve

# In another terminal, verify it's running
curl http://localhost:11434/api/tags
```

### "OpenAI API key is invalid"
- Check for typos in your API key
- Ensure no extra spaces in `.env`
- Verify key starts with `sk-`
- Check if key is active at https://platform.openai.com/api-keys

### "Provider not configured"
- Make sure you added all required variables to `.env`
- Clear config cache: `php artisan config:clear`
- Restart your Laravel server

## 📚 More Information

- **Full Setup Guide**: See `AI_PROVIDER_SETUP.md`
- **Implementation Details**: See `AI_PROVIDER_IMPLEMENTATION.md`
- **Code Examples**: See `tests/ai_provider_examples.php`

## 💡 Pro Tips

1. **Development**: Use Ollama (free, fast for testing)
2. **Production**: Use OpenAI (better quality, more reliable)
3. **Per-User**: Let users choose their preferred provider
4. **Cost Management**: Monitor OpenAI usage in their dashboard

---

That's it! You're ready to use dual AI providers in your application. 🎉
