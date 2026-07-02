<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Define permissions
        $permissions = [
            'manage settings',
            'manage users',
            'manage locations',
            'manage services',
            'manage credos',
            'manage ministries',
            'manage team',
            'manage sermons',
            'view donations',
            'manage contact',
            'manage reservations',
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        // Create roles and assign permissions

        // Admin Role
        $adminRole = Role::findOrCreate('Admin', 'web');
        $adminRole->givePermissionTo(Permission::all());

        // Editor Role
        $editorRole = Role::findOrCreate('Editor', 'web');
        $editorRole->givePermissionTo([
            'manage locations',
            'manage services',
            'manage credos',
            'manage ministries',
            'manage team',
            'manage sermons',
            'manage contact',
            'manage reservations',
        ]);

        // Servidor Role
        $servidorRole = Role::findOrCreate('Servidor', 'web');
        $servidorRole->givePermissionTo([
            'manage services',
            'manage ministries',
            'manage contact',
            'manage reservations',
        ]);
    }
}
