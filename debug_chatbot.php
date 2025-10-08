<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Setting;

echo "=== Chatbot Debug Information ===\n\n";

// Check if settings table exists and has data
try {
    $setting = Setting::first();
    
    if ($setting) {
        echo "Settings found:\n";
        echo "- ID: " . $setting->id . "\n";
        echo "- Chatbot Enabled: " . ($setting->chatbot_enabled ? 'true' : 'false') . "\n";
        echo "- Chatbot Enabled (raw): " . var_export($setting->chatbot_enabled, true) . "\n";
        echo "- Chatbot Enabled (type): " . gettype($setting->chatbot_enabled) . "\n";
        echo "- API Provider: " . ($setting->chatbot_api_provider ?? 'null') . "\n";
        echo "- API Key: " . ($setting->chatbot_api_key ? 'set (' . strlen($setting->chatbot_api_key) . ' chars)' : 'not set') . "\n";
        echo "- Model: " . ($setting->chatbot_model ?? 'null') . "\n";
        
        // Check boolean conversion
        $boolEnabled = (bool)$setting->chatbot_enabled;
        echo "- Boolean conversion: " . ($boolEnabled ? 'true' : 'false') . "\n";
        
    } else {
        echo "No settings found in database\n";
    }
    
} catch (Exception $e) {
    echo "Error accessing settings: " . $e->getMessage() . "\n";
}

echo "\n=== End Debug ===\n";