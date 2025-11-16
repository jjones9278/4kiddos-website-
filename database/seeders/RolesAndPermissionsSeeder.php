<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Clear existing permissions and roles to prevent duplicates
        // Permission::query()->delete();
        // Role::query()->delete();
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        // Event permissions
        Permission::create(['name' => 'view events']);
        Permission::create(['name' => 'create events']);
        Permission::create(['name' => 'edit own events']);
        Permission::create(['name' => 'edit any events']);
        Permission::create(['name' => 'delete own events']);
        Permission::create(['name' => 'delete any events']);
        Permission::create(['name' => 'publish events']);
        Permission::create(['name' => 'cancel events']);
        
        // Attendee permissions
        Permission::create(['name' => 'view attendees']);
        Permission::create(['name' => 'manage attendees']);
        Permission::create(['name' => 'check-in attendees']);
        Permission::create(['name' => 'generate attendee reports']);
        
        // Ticket permissions
        Permission::create(['name' => 'view tickets']);
        Permission::create(['name' => 'view all ticket sales']);
        Permission::create(['name' => 'create tickets']);
        Permission::create(['name' => 'edit tickets']);
        Permission::create(['name' => 'delete tickets']);
        
        // Order and payment permissions
        Permission::create(['name' => 'view own orders']);
        Permission::create(['name' => 'view any orders']);
        Permission::create(['name' => 'view payments']);
        Permission::create(['name' => 'process refunds']);
        Permission::create(['name' => 'generate financial reports']);
        
        // Category permissions
        Permission::create(['name' => 'view categories']);
        Permission::create(['name' => 'manage categories']);
        
        // User permissions
        Permission::create(['name' => 'view users']);
        Permission::create(['name' => 'manage users']);
        Permission::create(['name' => 'view system analytics']);

        // Create roles and assign permissions
        // Admin role
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());
        
        // Organizer role
        $organizerRole = Role::create(['name' => 'organizer']);
        $organizerRole->givePermissionTo([
            'view events',
            'create events',
            'edit own events',
            'delete own events',
            'publish events',
            'cancel events',
            'view attendees',
            'manage attendees',
            'check-in attendees',
            'generate attendee reports',
            'view tickets',
            'create tickets',
            'edit tickets',
            'delete tickets',
            'view own orders',
            'view categories',
        ]);
        
        // Financial admin role
        $financialAdminRole = Role::create(['name' => 'financial_admin']);
        $financialAdminRole->givePermissionTo([
            'view events',
            'view attendees',
            'view tickets',
            'view any orders',
            'view payments',
            'process refunds',
            'generate financial reports',
        ]);
        
        // Regular user role
        $userRole = Role::create(['name' => 'user']);
        $userRole->givePermissionTo([
            'view events',
            'view own orders',
        ]);
    }
}


