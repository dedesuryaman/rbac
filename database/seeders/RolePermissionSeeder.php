<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
 
       public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'user.view',
            'user.create',
            'user.edit',
            'user.delete',

            'role.view',
            'role.create',
            'role.edit',
            'role.delete',

            'ermission.view',
            'permission.create',
            'permission.edit',
            'permission.delete',

        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $admin      = Role::firstOrCreate(['name' => 'admin']);
        $staff       = Role::firstOrCreate(['name' => 'staff']);

        $ppk = Role::firstOrCreate(['name' => 'ppk']);
        $pptk      = Role::firstOrCreate(['name' => 'pptk']);
        $pengawas       = Role::firstOrCreate(['name' => 'pengawas']);

        $superAdmin->givePermissionTo(Permission::all());

        $admin->givePermissionTo([
            'user.view',
            'user.create',
            'user.edit',
        ]);
    }

    
}
