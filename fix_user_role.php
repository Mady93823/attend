<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

echo "=== Fixing Test User Role ===\n\n";

$user = User::where('email', 'test@example.com')->first();

if ($user) {
    echo "Found user: " . $user->name . " (" . $user->email . ")\n";
    echo "Current role: '" . $user->role . "'\n";
    
    // Update the role to 'leader'
    $user->role = 'leader';
    $user->save();
    
    echo "Updated role to: '" . $user->role . "'\n";
    echo "User role fixed successfully!\n";
    
} else {
    echo "User not found!\n";
}

echo "\n=== End Fix ===\n";

?>