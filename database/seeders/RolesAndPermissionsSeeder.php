<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define all permissions
        $permissions = [
            // Companies
            'view companies',
            'create companies',
            'edit companies',
            'delete companies',
            
            // Branches
            'view branches',
            'create branches',
            'edit branches',
            'delete branches',
            
            // Deliveries
            'view deliveries',
            'create deliveries',
            'edit deliveries',
            'delete deliveries',
            'assign deliveries',
            'track deliveries',
            
            // Packages
            'view packages',
            'create packages',
            'edit packages',
            'delete packages',
            'update package status',
            'track packages',
            
            // Notifications
            'view notifications',
            'manage notifications',
        ];

        // Create permissions if they don't exist
        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        // Define roles with their permissions
        $roles = [
            'super-admin' => $permissions,
            
            'company-admin' => [
                'view companies',
                'edit companies',
                'view branches',
                'create branches',
                'edit branches',
                'delete branches',
                'view deliveries',
                'create deliveries',
                'edit deliveries',
                'delete deliveries',
                'assign deliveries',
                'track deliveries',
                'view packages',
                'create packages',
                'edit packages',
                'delete packages',
                'update package status',
                'track packages',
                'view notifications',
                'manage notifications',
            ],
            
            'branch-manager' => [
                'view branches',
                'edit branches',
                'view deliveries',
                'create deliveries',
                'edit deliveries',
                'assign deliveries',
                'track deliveries',
                'view packages',
                'create packages',
                'edit packages',
                'update package status',
                'track packages',
                'view notifications',
                'manage notifications',
            ],
            
            'delivery-person' => [
                'view deliveries',
                'track deliveries',
                'view packages',
                'update package status',
                'track packages',
                'view notifications',
            ],
            
            'customer' => [
                'view packages',
                'track packages',
                'view notifications',
            ],
        ];

        // Create roles and assign permissions
        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::findOrCreate($roleName, 'web');
            $role->syncPermissions($rolePermissions);
        }
    }
}