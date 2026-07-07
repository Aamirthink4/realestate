<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Permissions
        $permissions = [
            'user.view',
            'user.create',
            'user.edit',
            'user.delete',
            'order.view',
            'order.manage'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Roles
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $distributor = Role::firstOrCreate(['name' => 'distributor']);

        // Assign permissions
        $superAdmin->givePermissionTo(Permission::all());
        $distributor->givePermissionTo([
            'order.view'
        ]);
    
    }
}
