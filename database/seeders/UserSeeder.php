<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Super Admin
        User::updateOrCreate(
            ['email' => 'superadmin@del.ac.id'],
            [
                'name' => 'Super Admin Bioprocess',
                'password' => Hash::make('password123'), // Ini password login kamu
                'role' => 'super_admin', // Sesuaikan dengan nama kolom role di tabel users kamu
            ]
        );

        // 2. Akun Admin Lab
        User::updateOrCreate(
            ['email' => 'adminlab@del.ac.id'],
            [
                'name' => 'Admin Laboratorium',
                'password' => Hash::make('password123'), // Ini password login kamu
                'role' => 'admin_lab', // Sesuaikan dengan nama kolom role di tabel users kamu
            ]
        );
    }
}