<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\AiAgents\Helpers\ProviderHelper;

class AiProviderController extends Controller
{
    /**
     * Get all providers status
     */
    public function status()
    {
        $status = ProviderHelper::getProvidersStatus();
        
        return response()->json([
            'success' => true,
            'data' => $status,
            'default_provider' => ProviderHelper::getDefaultProvider()
        ]);
    }

    /**
     * Get specific provider configuration
     */
    public function show($provider)
    {
        try {
            $config = ProviderHelper::getProviderConfig($provider);
            $check = ProviderHelper::checkProviderConfiguration($provider);
            
            if (empty($config)) {
                return response()->json([
                    'success' => false,
                    'message' => "Unknown provider: {$provider}"
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'data' => array_merge($config, [
                    'configured' => $check['configured'],
                    'status_message' => $check['message']
                ])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * List available providers
     */
    public function list()
    {
        return response()->json([
            'success' => true,
            'data' => ProviderHelper::getAvailableProviders()
        ]);
    }

    /**
     * Test provider connection
     */
    public function test(Request $request)
    {
        $provider = $request->input('provider', ProviderHelper::getDefaultProvider());
        
        try {
            $check = ProviderHelper::checkProviderConfiguration($provider);
            
            if (!$check['configured']) {
                return response()->json([
                    'success' => false,
                    'message' => $check['message']
                ], 400);
            }
            
            // Import at method level to avoid global conflicts
            $agent = \App\AiAgents\StandaloneEcomAgent::for('test-' . time(), $provider);
            
            $startTime = microtime(true);
            $response = $agent->respond("Say 'OK' if you can hear me.");
            $endTime = microtime(true);
            
            $duration = round(($endTime - $startTime) * 1000, 2);
            
            return response()->json([
                'success' => true,
                'message' => 'Provider test successful',
                'data' => [
                    'provider' => $provider,
                    'response' => $response,
                    'response_time_ms' => $duration
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
