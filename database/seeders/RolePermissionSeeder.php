<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;   // ✅ THIS LINE WAS MISSING
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Permissions
        $permissions = [
            'user.create',
            'user.view',
            'user.edit',
            'user.delete',

            'retailer.create',
            'retailer.view',
            'retailer.edit',
            'retailer.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Roles
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $admin = Role::firstOrCreate(['name' => 'admin']);

        // Assign permissions
        $superAdmin->givePermissionTo(Permission::all());

        $admin->givePermissionTo([
            'retailer.create',
            'retailer.view',
            'retailer.edit',
            'retailer.delete',
        ]);
    }
}
