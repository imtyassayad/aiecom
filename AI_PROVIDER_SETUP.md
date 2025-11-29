# AI Provider Configuration Guide

This application supports multiple AI providers for powering the intelligent agents. You can choose between **Ollama** (local/self-hosted) or **OpenAI** (cloud-based).

## Supported Providers

### 1. Ollama (Default)
- **Type**: Local/Self-hosted
- **Cost**: Free
- **Privacy**: High (data stays on your machine)
- **Requirements**: Ollama must be installed and running locally

### 2. OpenAI
- **Type**: Cloud-based API
- **Cost**: Pay-per-use (API credits)
- **Privacy**: Data sent to OpenAI servers
- **Requirements**: Valid OpenAI API key

## Configuration

### Environment Variables

Add the following to your `.env` file:

```env
# Select your AI provider (ollama or openai)
AI_PROVIDER=ollama

# Ollama Configuration
OLLAMA_API_KEY=ollama
OLLAMA_API_URL=http://localhost:11434
OLLAMA_MODEL=hermes3:latest
OLLAMA_TEMPERATURE=0.7

# OpenAI Configuration
OPENAI_API_KEY=sk-your-actual-api-key-here
OPENAI_MODEL=gpt-4o-mini
OPENAI_TEMPERATURE=0.7
```

### Switching between Providers

#### Method 1: Environment Variable (Global)
Change the `AI_PROVIDER` in your `.env` file:
```env
AI_PROVIDER=openai  # or 'ollama'
```

#### Method 2: Per Instance (Dynamic)
You can also specify the provider when creating an agent instance:

```php
// Use Ollama
$agent = StandaloneEcomAgent::for('session123', 'ollama');

// Use OpenAI
$agent = StandaloneEcomAgent::for('session123', 'openai');

// Use default from .env
$agent = StandaloneEcomAgent::for('session123');
```

## OpenAI Setup

### 1. Get an API Key
1. Go to [OpenAI Platform](https://platform.openai.com/)
2. Sign up or log in
3. Navigate to **API Keys** section
4. Create a new API key
5. Copy the key (it starts with `sk-`)

### 2. Add to .env
```env
OPENAI_API_KEY=sk-proj-your-actual-key-here
AI_PROVIDER=openai
```

### 3. Choose a Model
Available models (as of 2024):
- `gpt-4o-mini` - **Recommended** - Fast, cost-effective, great for most use cases
- `gpt-4o` - Most capable, higher cost
- `gpt-4-turbo` - Previous generation, still very capable
- `gpt-3.5-turbo` - Fastest, cheapest, less capable

Update in `.env`:
```env
OPENAI_MODEL=gpt-4o-mini
```

## Ollama Setup

### 1. Install Ollama
Download from [ollama.com](https://ollama.com)

### 2. Pull a Model
```bash
ollama pull hermes3:latest
# or
ollama pull aria-analyst:latest
```

### 3. Configure .env
```env
AI_PROVIDER=ollama
OLLAMA_API_URL=http://localhost:11434
OLLAMA_MODEL=hermes3:latest
```

### 4. Verify Ollama is Running
```bash
curl http://localhost:11434/api/tags
```

## Usage Examples

### Basic Usage with Default Provider

```php
use App\AiAgents\StandaloneEcomAgent;

// Uses provider from AI_PROVIDER env variable
$agent = StandaloneEcomAgent::for();
$response = $agent->respond("Tell me about your products");
echo $response;
```

### Using LaraAgent for Dashboard

```php
use App\AiAgents\LaraAgent;

// With Ollama
$agent = new LaraAgent('session-id', 'ollama');
$response = $agent->send("Show me revenue chart");

// With OpenAI
$agent = new LaraAgent('session-id', 'openai');
$response = $agent->send("Show me revenue chart");
```

### Dynamic Provider Selection

```php
// Based on user preference or feature flag
$provider = auth()->user()->preferred_ai_provider ?? 'ollama';
$agent = StandaloneEcomAgent::for('session-'.auth()->id(), $provider);
```

## Cost Comparison

### Ollama
- **Setup Cost**: Free
- **Usage Cost**: $0 (just electricity/compute)
- **Best For**: Development, privacy-sensitive applications, high-volume usage

### OpenAI
- **Setup Cost**: Free (just API key)
- **Usage Cost**: Pay per token
  - GPT-4o-mini: ~$0.15 per 1M input tokens, ~$0.60 per 1M output tokens
  - GPT-4o: ~$5.00 per 1M input tokens, ~$15.00 per 1M output tokens
- **Best For**: Production with moderate usage, when you need best-in-class performance

## Troubleshooting

### OpenAI Issues

**Error: Invalid API Key**
- Verify your API key is correct in `.env`
- Check if the key has been revoked
- Ensure there are no extra spaces

**Error: Rate Limit Exceeded**
- You've hit your usage tier limit
- Add credits to your OpenAI account
- Wait for the rate limit to reset

**Error: Model Not Found**
- Check the model name spelling
- Verify you have access to that model
- Try using `gpt-4o-mini` instead

### Ollama Issues

**Error: Connection Refused**
- Ensure Ollama is running: `ollama serve`
- Check the port (default: 11434)
- Verify `OLLAMA_API_URL` in `.env`

**Error: Model Not Found**
- Pull the model: `ollama pull hermes3`
- Check available models: `ollama list`
- Update `OLLAMA_MODEL` in `.env`

## Performance Tips

### For Ollama
1. Use faster models for development
2. Increase timeouts for large models
3. Consider GPU acceleration for better performance

### For OpenAI
1. Use `gpt-4o-mini` for cost-effective operations
2. Implement caching for repeated queries
3. Set appropriate temperature values (0.7 is balanced)

## Security Best Practices

1. **Never commit API keys** to version control
2. Use environment variables for all sensitive data
3. Rotate API keys regularly
4. Monitor API usage for unexpected patterns
5. Set spending limits in OpenAI dashboard

## Additional Resources

- [OpenAI API Documentation](https://platform.openai.com/docs)
- [Ollama Documentation](https://ollama.com/docs)
- [OpenAI Pricing](https://openai.com/pricing)
- [Ollama Models Library](https://ollama.com/library)
