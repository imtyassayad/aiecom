<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\AiAgents\Helpers\ProviderHelper;
use App\AiAgents\StandaloneEcomAgent;

class AiProviderStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ai:provider {action=status : Action to perform (status|test|list)}
                            {--provider= : Specific provider to check (ollama or openai)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check AI provider status and configuration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $action = $this->argument('action');
        $specificProvider = $this->option('provider');

        switch ($action) {
            case 'status':
                $this->displayStatus($specificProvider);
                break;

            case 'test':
                $this->testProvider($specificProvider);
                break;

            case 'list':
                $this->listProviders();
                break;

            default:
                $this->error("Unknown action: {$action}");
                $this->info("Available actions: status, test, list");
                return 1;
        }

        return 0;
    }

    /**
     * Display provider status
     */
    protected function displayStatus(?string $provider = null)
    {
        $this->info('AI Provider Configuration Status');
        $this->line('═══════════════════════════════════════');
        
        if ($provider) {
            $this->displaySingleProviderStatus($provider);
        } else {
            $this->displayAllProvidersStatus();
        }
    }

    /**
     * Display all providers status
     */
    protected function displayAllProvidersStatus()
    {
        $providersStatus = ProviderHelper::getProvidersStatus();
        
        foreach ($providersStatus as $providerName => $status) {
            $this->line('');
            $this->info("Provider: " . strtoupper($providerName));
            
            if ($status['is_default']) {
                $this->line('  <fg=green>★ DEFAULT PROVIDER</> ');
            }
            
            $this->line("  Type: " . ucfirst($status['type']));
            $this->line("  Model: {$status['model']}");
            $this->line("  Temperature: {$status['temperature']}");
            
            if (isset($status['api_url'])) {
                $this->line("  API URL: {$status['api_url']}");
            }
            
            if (isset($status['api_key'])) {
                $this->line("  API Key: {$status['api_key']}");
            }
            
            if ($status['configured']) {
                $this->line("  Status: <fg=green>✓ {$status['status_message']}</>");
            } else {
                $this->line("  Status: <fg=red>✗ {$status['status_message']}</>");
            }
        }
        
        $this->line('');
    }

    /**
     * Display single provider status
     */
    protected function displaySingleProviderStatus(string $provider)
    {
        $config = ProviderHelper::getProviderConfig($provider);
        $check = ProviderHelper::checkProviderConfiguration($provider);
        
        if (empty($config)) {
            $this->error("Unknown provider: {$provider}");
            return;
        }
        
        $this->info("Provider: " . strtoupper($provider));
        
        if ($provider === ProviderHelper::getDefaultProvider()) {
            $this->line('<fg=green>★ This is the default provider</>');
        }
        
        $this->table(
            ['Setting', 'Value'],
            [
                ['Type', ucfirst($config['type'])],
                ['Model', $config['model']],
                ['Temperature', $config['temperature']],
                ['API URL', $config['api_url'] ?? 'N/A'],
                ['API Key', $config['api_key'] ?? 'N/A'],
                ['Status', $check['configured'] ? '✓ Configured' : '✗ Not Configured'],
                ['Message', $check['message']],
            ]
        );
    }

    /**
     * Test provider with a sample message
     */
    protected function testProvider(?string $provider = null)
    {
        $provider = $provider ?? ProviderHelper::getDefaultProvider();
        
        $this->info("Testing {$provider} provider...");
        
        // Check configuration first
        $check = ProviderHelper::checkProviderConfiguration($provider);
        if (!$check['configured']) {
            $this->error("Cannot test: {$check['message']}");
            return;
        }
        
        try {
            $this->line("Creating agent with {$provider}...");
            $agent = StandaloneEcomAgent::for('test-session-' . time(), $provider);
            
            $this->line("Sending test message...");
            $testMessage = "Hello! Please respond with just 'OK' if you can hear me.";
            
            $startTime = microtime(true);
            $response = $agent->respond($testMessage);
            $endTime = microtime(true);
            
            $duration = round(($endTime - $startTime) * 1000, 2);
            
            $this->line('');
            $this->info('✓ Test Successful!');
            $this->line("Response time: {$duration}ms");
            $this->line('─────────────────────────────────────');
            $this->line("Response:");
            $this->line($response);
            $this->line('─────────────────────────────────────');
            
        } catch (\Exception $e) {
            $this->error("✗ Test Failed!");
            $this->error("Error: " . $e->getMessage());
        }
    }

    /**
     * List available providers
     */
    protected function listProviders()
    {
        $providers = ProviderHelper::getAvailableProviders();
        $default = ProviderHelper::getDefaultProvider();
        
        $this->info('Available AI Providers:');
        $this->line('');
        
        foreach ($providers as $provider) {
            $isDefault = $provider === $default ? ' (default)' : '';
            $this->line("  • {$provider}{$isDefault}");
        }
        
        $this->line('');
        $this->info('Usage:');
        $this->line('  php artisan ai:provider status --provider=openai');
        $this->line('  php artisan ai:provider test --provider=ollama');
    }
}
