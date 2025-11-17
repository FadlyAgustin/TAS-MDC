<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Container;

class ContainerSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk tabel container.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 60; $i++) {
            Container::create([
                'container_id' => 'CNT-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'status' => 'Active',
            ]);
        }
    }
}
