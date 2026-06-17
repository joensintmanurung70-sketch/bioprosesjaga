<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
{
    \App\Models\User::create([
        'name' => 'Admin Lab',
        'email' => 'admin.lab@del.ac.id',
        'password' => bcrypt('password123'), // Ini akan di-hash dengan benar
        'role' => 'admin_lab',
        'status' => 'Aktif',
    ]);
}
}
