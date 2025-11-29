# AI Provider System - Documentation Index

Welcome to the AI Provider documentation! This system supports multiple AI providers (Ollama and OpenAI) for your Laravel application.

## 📚 Documentation Files

### Quick References
- **[QUICK_START.md](QUICK_START.md)** - ⚡ Start here! 3-minute setup guide
- **[MIGRATION_GUIDE.md](MIGRATION_GUIDE.md)** - 🔄 Upgrading from Ollama-only setup

### Detailed Guides
- **[AI_PROVIDER_SETUP.md](AI_PROVIDER_SETUP.md)** - 📖 Complete setup and configuration guide
- **[AI_PROVIDER_IMPLEMENTATION.md](AI_PROVIDER_IMPLEMENTATION.md)** - 🏗️ Technical implementation details

### Visual Resources
- **[ARCHITECTURE.txt](ARCHITECTURE.txt)** - 📐 System architecture diagrams

### Configuration Examples
- **[.env.ai.example](.env.ai.example)** - 📝 Environment variable examples

## 🚀 Quick Start

### For New Users

1. **Choose a provider** - Ollama (free, local) or OpenAI (paid, cloud)
2. **Configure .env** - Add provider settings
3. **Test it** - Run `php artisan ai:provider test`
4. **Start coding** - Use in your application

```php
$agent = StandaloneEcomAgent::for();
$response = $agent->respond("Hello!");
```

👉 See [QUICK_START.md](QUICK_START.md) for details

### For Existing Users

Your code still works! Just add this to `.env`:

```env
AI_PROVIDER=ollama
```

👉 See [MIGRATION_GUIDE.md](MIGRATION_GUIDE.md) for details

## 📖 Documentation Structure

```
Documentation/
├── QUICK_START.md              ← Start here (3 min read)
├── MIGRATION_GUIDE.md          ← For existing users
├── AI_PROVIDER_SETUP.md        ← Detailed setup (15 min read)
├── AI_PROVIDER_IMPLEMENTATION.md ← Technical details
├── ARCHITECTURE.txt            ← Visual diagrams
└── .env.ai.example            ← Config template
```

## 🎯 Find What You Need

### I want to...

| Goal | Document |
|------|----------|
| Get started quickly | [QUICK_START.md](QUICK_START.md) |
| Understand the architecture | [ARCHITECTURE.txt](ARCHITECTURE.txt) |
| Migrate from old version | [MIGRATION_GUIDE.md](MIGRATION_GUIDE.md) |
| Configure OpenAI | [AI_PROVIDER_SETUP.md](AI_PROVIDER_SETUP.md#openai-setup) |
| Configure Ollama | [AI_PROVIDER_SETUP.md](AI_PROVIDER_SETUP.md#ollama-setup) |
| Switch providers dynamically | [AI_PROVIDER_SETUP.md](AI_PROVIDER_SETUP.md#switching-between-providers) |
| Troubleshoot issues | [AI_PROVIDER_SETUP.md](AI_PROVIDER_SETUP.md#troubleshooting) |
| Understand implementation | [AI_PROVIDER_IMPLEMENTATION.md](AI_PROVIDER_IMPLEMENTATION.md) |
| See code examples | [tests/ai_provider_examples.php](tests/ai_provider_examples.php) |

## 🛠️ CLI Commands

```bash
# Check provider status
php artisan ai:provider status

# Test provider connection  
php artisan ai:provider test

# List available providers
php artisan ai:provider list

# Check specific provider
php artisan ai:provider status --provider=openai
```

## 🌐 API Endpoints

```
GET  /api/ai/providers         - List all providers
GET  /api/ai/providers/status  - Get status of all
GET  /api/ai/providers/{name}  - Get specific provider
POST /api/ai/providers/test    - Test a provider
```

See [routes/ai_provider_routes.php](routes/ai_provider_routes.php)

## 📦 Core Components

### Drivers
- `app/AiAgents/Drivers/CustomOllamaDriver.php` - Ollama integration
- `app/AiAgents/Drivers/OpenAIDriver.php` - OpenAI integration
- `app/AiAgents/Drivers/DriverFactory.php` - Provider factory

### Agents
- `app/AiAgents/StandaloneEcomAgent.php` - E-commerce agent
- `app/AiAgents/LaraAgent.php` - Dashboard agent

### Utilities
- `app/AiAgents/Helpers/ProviderHelper.php` - Helper functions
- `app/Console/Commands/AiProviderStatus.php` - CLI command
- `app/Http/Controllers/AiProviderController.php` - API controller

## 💻 Code Examples

### Basic Usage
```php
use App\AiAgents\StandaloneEcomAgent;

// Use default provider from .env
$agent = StandaloneEcomAgent::for();
$response = $agent->respond("What products do you have?");
```

### Specify Provider
```php
// Use OpenAI
$agent = StandaloneEcomAgent::for('session-123', 'openai');

// Use Ollama
$agent = StandaloneEcomAgent::for('session-123', 'ollama');
```

### Check Provider Status
```php
use App\AiAgents\Helpers\ProviderHelper;

$status = ProviderHelper::getProvidersStatus();
$isConfigured = ProviderHelper::checkProviderConfiguration('openai');
```

More examples: [tests/ai_provider_examples.php](tests/ai_provider_examples.php)

## 🔧 Configuration

### Required .env Variables

**For Ollama:**
```env
AI_PROVIDER=ollama
OLLAMA_API_URL=http://localhost:11434
OLLAMA_MODEL=hermes3:latest
```

**For OpenAI:**
```env
AI_PROVIDER=openai
OPENAI_API_KEY=sk-your-key-here
OPENAI_MODEL=gpt-4o-mini
```

See [.env.ai.example](.env.ai.example) for all options

## 🎓 Learning Path

### Beginner
1. Read [QUICK_START.md](QUICK_START.md)
2. Configure one provider
3. Run test command
4. Try basic code examples

### Intermediate
1. Read [AI_PROVIDER_SETUP.md](AI_PROVIDER_SETUP.md)
2. Configure both providers
3. Switch between providers
4. Use API endpoints

### Advanced
1. Read [AI_PROVIDER_IMPLEMENTATION.md](AI_PROVIDER_IMPLEMENTATION.md)
2. Understand architecture
3. Customize provider logic
4. Extend with new providers

## ❓ FAQ

### Which provider should I use?

- **Ollama**: Free, private, good for development
- **OpenAI**: Better quality, reliable, costs money

### Can I use both?

Yes! You can have both configured and switch as needed.

### Will my old code break?

No! The system is backward compatible.

### How do I switch providers?

Change `AI_PROVIDER` in `.env` or specify in code.

## 📞 Support & Resources

- **Documentation**: You're reading it!
- **OpenAI Docs**: https://platform.openai.com/docs
- **Ollama Docs**: https://ollama.com/docs
- **Issues**: Check troubleshooting sections in setup guide

## 🔄 Version History

- **v1.0** (2025-11-29) - Initial dual provider implementation
  - Added OpenAI support
  - Created DriverFactory
  - Backward compatible with existing Ollama setup
  - Added CLI commands and API endpoints

## 📝 License

Same as your Laravel application

---

**Need help?** Start with [QUICK_START.md](QUICK_START.md) or check the [troubleshooting section](AI_PROVIDER_SETUP.md#troubleshooting) in the setup guide.
