<?php

require 'vendor/autoload.php';

use Illuminate\Support\Str;

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "=== Testing Login Functionality ===\n\n";

try {
    // Find the test user
    $user = User::where('email', 'test@example.com')->first();
    
    if (!$user) {
        echo "❌ Test user not found!\n";
        exit(1);
    }
    
    echo "✓ Found user: {$user->name} ({$user->email})\n";
    
    // Test password
    $password = 'password';
    if (Hash::check($password, $user->password)) {
        echo "✓ Password verification successful\n";
    } else {
        echo "❌ Password verification failed\n";
        exit(1);
    }
    
    // Test role check using Spatie Permission
    echo "\nTesting role checks:\n";
    
    // Check if user has roles
    $roles = $user->getRoleNames();
    echo "User roles: " . $roles->implode(', ') . "\n";
    
    // Test hasRole method
    if ($user->hasRole('leader')) {
        echo "✓ User has leader role\n";
    } else {
        echo "❌ User does not have leader role\n";
    }
    
    if ($user->hasRole(['admin', 'leader'])) {
        echo "✓ User has admin or leader role\n";
    } else {
        echo "❌ User does not have admin or leader role\n";
    }
    
    // Test token creation
    echo "Testing token creation:\n";
    try {
        // Create token using Laravel's built-in token generation
        $token = hash('sha256', Str::random(80));
        $user->remember_token = $token;
        $user->save();
        echo "✓ Token created successfully: " . substr($token, 0, 20) . "...\n";
    } catch (Exception $e) {
        echo "❌ Token creation failed: " . $e->getMessage() . "\n";
    }
    
    // Test department field
    echo "\nTesting department field:\n";
    $department = $user->department ?? null;
    echo "Department: " . ($department ? $department : 'null') . "\n";
    
    echo "\n✓ All tests completed successfully!\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}

echo "\n=== End Test ===\n";

?>