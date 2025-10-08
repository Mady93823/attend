<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;

echo "=== Assigning Role to Test User ===\n\n";

try {
    // Find the test user
    $user = User::where('email', 'test@example.com')->first();
    
    if (!$user) {
        echo "Test user not found!\n";
        exit(1);
    }
    
    echo "Found user: {$user->name} ({$user->email})\n";
    
    // Check if leader role exists
    $leaderRole = Role::where('name', 'leader')->first();
    
    if (!$leaderRole) {
        echo "Leader role not found!\n";
        exit(1);
    }
    
    echo "Found leader role: {$leaderRole->name}\n";
    
    // Check if user already has the role
    if ($user->hasRole('leader')) {
        echo "User already has the leader role!\n";
    } else {
        // Assign the leader role to the user
        $user->assignRole('leader');
        echo "Successfully assigned leader role to user!\n";
    }
    
    // Verify the assignment
    echo "\nVerifying role assignment:\n";
    $userRoles = $user->getRoleNames();
    echo "User roles: " . $userRoles->implode(', ') . "\n";
    
    // Test the role check
    if ($user->hasRole(['admin', 'leader'])) {
        echo "✓ User has valid role for authentication\n";
    } else {
        echo "✗ User does not have valid role for authentication\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}

echo "\n=== End Assignment ===\n";

?>