<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Setting;

$setting = Setting::first();

if ($setting) {
    echo "Chatbot Status:\n";
    echo "Enabled: " . ($setting->chatbot_enabled ? 'Yes' : 'No') . "\n";
    echo "API Key: " . ($setting->chatbot_api_key ? 'set (' . strlen($setting->chatbot_api_key) . ' chars)' : 'not set') . "\n";
    echo "Provider: " . ($setting->chatbot_api_provider ?? 'not set') . "\n";
    echo "Model: " . ($setting->chatbot_model ?? 'not set') . "\n";
} else {
    echo "No settings found in database\n";
}