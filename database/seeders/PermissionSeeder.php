<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = [

            // Dashboard
            'dashboard.view',

            // User
            'user.view','user.create','user.edit','user.delete','user.assign-role',

            // Role
            'role.view','role.create','role.edit','role.delete','role.assign-permission',

            // Permission
            'permission.view','permission.create','permission.edit','permission.delete',

            // OPD
            'opd.view','opd.create','opd.edit','opd.delete',

            // Project
            'project.view','project.create','project.edit','project.delete','project.publish',

            // Progress
            'progress.view','progress.create','progress.edit','progress.delete',

            // Document
            'document.view','document.upload','document.delete',

            // Report
            'report.view','report.export',

            // System
            'audit-log.view','setting.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
    }
}

