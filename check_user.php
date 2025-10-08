<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

echo "=== Checking Test User ===\n\n";

$user = User::where('email', 'test@example.com')->first();

if ($user) {
    echo "User found:\n";
    echo "- ID: " . $user->id . "\n";
    echo "- Name: " . $user->name . "\n";
    echo "- Email: " . $user->email . "\n";
    echo "- Role: " . $user->role . "\n";
    echo "- Department: " . ($user->department ?? 'null') . "\n";
    echo "- Created: " . $user->created_at . "\n";
    
    // Check if user has the required role
    $allowedRoles = ['admin', 'leader'];
    $hasValidRole = in_array($user->role, $allowedRoles);
    echo "- Has valid role (admin/leader): " . ($hasValidRole ? 'YES' : 'NO') . "\n";
    
} else {
    echo "User not found!\n";
}

echo "\n=== End Check ===\n";

?>