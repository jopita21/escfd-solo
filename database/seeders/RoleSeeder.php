<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash; // PENTING: Untuk menggunakan Hash::make()
use App\Models\User; // <-- SOLUSI: Import Model User dari App\Models

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Roles
        Role::firstOrCreate(['name' => 'user']);
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'pimpinan']);

        // 2. Create Initial Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@escfd.com'],
            [
                'name' => 'Admin Utama',
                'password' => Hash::make('password'),
            ]
        );
        $admin->assignRole('admin');

        // 3. Create Initial Pimpinan User
        $pimpinan = User::firstOrCreate(
            ['email' => 'pimpinan@escfd.com'],
            [
                'name' => 'Pimpinan Dinas',
                'password' => Hash::make('password'),
            ]
        );
        $pimpinan->assignRole('pimpinan');
    }
}
