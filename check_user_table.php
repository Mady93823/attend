<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "=== Checking User Table Structure ===\n\n";

try {
    // Get table columns
    $columns = Schema::getColumnListing('users');
    echo "Users table columns:\n";
    foreach ($columns as $column) {
        echo "- $column\n";
    }
    
    echo "\n=== Checking Roles and Permissions Tables ===\n\n";
    
    // Check if roles table exists
    if (Schema::hasTable('roles')) {
        echo "Roles table exists\n";
        $roles = DB::table('roles')->get();
        echo "Available roles:\n";
        foreach ($roles as $role) {
            echo "- ID: {$role->id}, Name: {$role->name}\n";
        }
    } else {
        echo "Roles table does not exist\n";
    }
    
    // Check if model_has_roles table exists
    if (Schema::hasTable('model_has_roles')) {
        echo "\nModel has roles table exists\n";
        $userRoles = DB::table('model_has_roles')
            ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->join('users', 'model_has_roles.model_id', '=', 'users.id')
            ->select('users.name', 'users.email', 'roles.name as role_name')
            ->get();
        
        echo "User role assignments:\n";
        foreach ($userRoles as $userRole) {
            echo "- {$userRole->name} ({$userRole->email}): {$userRole->role_name}\n";
        }
    } else {
        echo "Model has roles table does not exist\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\n=== End Check ===\n";

?>