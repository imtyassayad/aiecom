# Migration Guide: Upgrading to Dual AI Provider Support

## For Existing Applications Currently Using Ollama

If you're already using this application with Ollama, here's what you need to know:

### ✅ Good News: Backward Compatible!

**Your existing code will continue to work without any changes!**

The system defaults to Ollama if no provider is specified, so:
```php
// This still works exactly as before
$agent = StandaloneEcomAgent::for();
```

### 📝 Recommended Migration Steps

#### Step 1: Update Your .env File

Add these new variables (the old ones still work):

```env
# New: Specify your default provider
AI_PROVIDER=ollama

# Existing Ollama settings (keep these)
OLLAMA_API_URL=http://localhost:11434
OLLAMA_MODEL=hermes3:latest

# Optional: Add temperature setting
OLLAMA_TEMPERATURE=0.7
```

#### Step 2: (Optional) Add OpenAI Support

If you want to use OpenAI as well, add:

```env
OPENAI_API_KEY=sk-your-key-here
OPENAI_MODEL=gpt-4o-mini
OPENAI_TEMPERATURE=0.7
```

#### Step 3: Test Your Configuration

```bash
# This will show both providers and their status
php artisan ai:provider status

# Test your current setup
php artisan ai:provider test
```

#### Step 4: Update Code (Optional)

If you were creating agents manually, you can now simplify:

**Before:**
```php
use App\AiAgents\Drivers\CustomOllamaDriver;
use App\AiAgents\StandaloneEcomAgent;

$agent = new StandaloneEcomAgent('session-id');
```

**After:**
```php
use App\AiAgents\StandaloneEcomAgent;

// Uses default from .env
$agent = StandaloneEcomAgent::for('session-id');

// Or specify provider explicitly
$agent = StandaloneEcomAgent::for('session-id', 'ollama');
```

### 🔧 Changes to Existing Code

#### StandaloneEcomAgent

**Old Constructor:**
```php
public function __construct($sessionId)
```

**New Constructor:**
```php
public function __construct($sessionId, $provider = null)
```

**Impact:** Backward compatible - works with or without the provider parameter.

#### LaraAgent

**Old Constructor:**
```php
public function __construct($sessionId, $driverConfig = [])
```

**New Constructor:**
```php
public function __construct($sessionId, $provider = null)
```

**Impact:** If you were passing custom driver config, you may need to update. Most users won't be affected.

### 📦 What Changed Under the Hood

1. **DriverFactory Added**
   - Centralized driver creation
   - Automatic provider selection based on .env

2. **OpenAI Driver Added**
   - New alternative to Ollama
   - Compatible interface with existing driver

3. **Helper Classes Added**
   - ProviderHelper for utility functions
   - AiProviderController for API access
   - AiProviderStatus command for CLI

4. **Agent Classes Updated**
   - Now accept optional provider parameter
   - Use DriverFactory instead of direct instantiation

### ⚠️ Potential Breaking Changes

#### If You Were Using Custom Driver Config

**Before:**
```php
$agent = new LaraAgent('session-id', [
    'api_url' => 'http://custom-url:11434',
    'model' => 'custom-model'
]);
```

**After:**
Use environment variables instead:
```env
OLLAMA_API_URL=http://custom-url:11434
OLLAMA_MODEL=custom-model
```

Then:
```php
$agent = new LaraAgent('session-id', 'ollama');
```

### 🔄 Migration Checklist

- [ ] Add `AI_PROVIDER=ollama` to .env
- [ ] Run `php artisan config:clear`
- [ ] Run `php artisan ai:provider status` to verify
- [ ] Test your application's AI features
- [ ] (Optional) Add OpenAI configuration
- [ ] Update any code using custom driver configs
- [ ] Update team documentation

### 🆘 Rollback Plan

If you encounter issues, you can temporarily revert:

1. **Keep your old code** - It still works!
2. **Set AI_PROVIDER=ollama** - Ensures Ollama is used
3. **Check logs** - Look for any error messages
4. **Contact support** - Share error details

### 💡 Best Practices Going Forward

1. **Use Environment Variables**
   - Don't hardcode provider settings
   - Makes switching easier

2. **Test Both Providers**
   - Ensure your app works with both
   - Useful for failover scenarios

3. **Monitor Usage**
   - Track which provider is being used
   - Monitor costs if using OpenAI

4. **Document Your Choice**
   - Let your team know which provider is default
   - Document any provider-specific quirks

### 📊 Performance Comparison

| Metric | Before (Ollama Only) | After (Dual Support) |
|--------|---------------------|---------------------|
| Providers | 1 (Ollama) | 2 (Ollama + OpenAI) |
| Flexibility | Low | High |
| Code Changes | N/A | Minimal/None for default |
| New Features | - | CLI commands, API endpoints |
| Backward Compatible | - | ✅ Yes |

### 🎯 Recommended Approach

For most users, the **zero-change migration** is recommended:

```env
# Just add this one line to .env
AI_PROVIDER=ollama

# Keep everything else the same
```

Your code works as-is, and you get all the new features without any changes!

### 📞 Need Help?

- Check `QUICK_START.md` for setup instructions
- See `AI_PROVIDER_SETUP.md` for detailed configuration
- Run `php artisan ai:provider status` for diagnostics
- Review `tests/ai_provider_examples.php` for code examples

---

**Migration Difficulty**: 🟢 Easy (Backward Compatible)  
**Estimated Time**: 5-10 minutes  
**Risk Level**: 🟢 Low (No breaking changes for default usage)
