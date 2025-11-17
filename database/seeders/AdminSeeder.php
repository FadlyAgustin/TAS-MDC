<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk admin.
     */
    public function run(): void
    {
        Admin::create([
            'name' => 'Warehouse Admin',
            'email' => 'warehouse@tascorp.co.id',
            'password' => Hash::make('password123'), // ganti sesuai kebutuhan
            'role' => 'warehouse',
        ]);

        Admin::create([
            'name' => 'Finance Admin',
            'email' => 'finance@tascorp.co.id',
            'password' => Hash::make('password123'), // ganti sesuai kebutuhan
            'role' => 'finance',
        ]);
    }
}
