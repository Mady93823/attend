<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$settings = App\Models\Setting::first();

if ($settings) {
    echo "API Key: " . $settings->chatbot_api_key . "\n";
    echo "Model: " . $settings->chatbot_model . "\n";
    echo "Provider: " . $settings->chatbot_api_provider . "\n";
    echo "Enabled: " . ($settings->chatbot_enabled ? 'Yes' : 'No') . "\n";
} else {
    echo "No settings found in database.\n";
}

?>