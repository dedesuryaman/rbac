<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run(): void
    {
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@mail.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
            ]
        );
        $superAdmin->assignRole('super-admin');

        $admin = User::firstOrCreate(
            ['email' => 'admin@mail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
            ]
        );
        $admin->assignRole('admin');

        $user = User::firstOrCreate(
            ['email' => 'staff@mail.com'],
            [
                'name' => 'Staff',
                'password' => Hash::make('password'),
            ]
        );
        $user->assignRole('staff');

        $ppk = User::firstOrCreate(
            ['email' => 'ppk@mail.com'],
            [
                'name' => 'PPK',
                'password' => Hash::make('password'),
            ]
        );
        $ppk->assignRole('ppk');

        $pptk = User::firstOrCreate(
            ['email' => 'pptk@mail.com'],
            [
                'name' => 'PPTK',
                'password' => Hash::make('password'),
            ]
        );
        $pptk->assignRole('pptk');

        $opd_pengawas = User::firstOrCreate(
            ['email' => 'opd_pengawas@mail.com'],
            [
                'name' => 'Pengawas',
                'password' => Hash::make('password'),
            ]
        );
        $user->assignRole('opd_pengawas');

    }
}
