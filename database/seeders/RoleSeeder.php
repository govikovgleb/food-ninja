<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $allPermissions = [
            'view_any_link', 'view_link', 'create_link', 'update_link', 'delete_link',
            'view_any_user', 'view_user', 'update_user',
            'view_any_click', 'view_click',
            'view_any_role', 'view_role', 'create_role', 'update_role', 'delete_role',
        ];

        foreach ($allPermissions as $permission) {
            Permission::findOrCreate($permission);
        }

        Role::findOrCreate('super_admin')->syncPermissions($allPermissions);

        Role::findOrCreate('user')->syncPermissions([
            'view_link', 'create_link', 'update_link', 'delete_link',
        ]);
    }
}
