<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Student permissions
            'view students',
            'create students',
            'edit students',
            'delete students',
            
            // Attendance permissions
            'view attendance',
            'create attendance',
            'edit attendance',
            'edit past attendance',
            
            // Analytics permissions
            'view analytics',
            'export data',
            
            // Logs permissions
            'view logs',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        $leaderRole = Role::create(['name' => 'leader']);
        $leaderRole->givePermissionTo([
            'view students',
            'view attendance',
            'create attendance',
            'edit attendance', // Can edit today's attendance only (will be checked in controller)
        ]);

        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole('admin');

        // Create leader user
        $leader = User::create([
            'name' => 'Leader User',
            'email' => 'leader@example.com',
            'password' => Hash::make('password'),
        ]);
        $leader->assignRole('leader');
    }
}