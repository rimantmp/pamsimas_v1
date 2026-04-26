<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Pamsimas',
            'email' => 'admin@pamsimas.com',
            'password' => bcrypt('password'),
        ]);

        \App\Models\CustomerCategory::create([
            'name' => 'Rumah Tangga',
            'price_per_m3' => 2500,
            'admin_fee' => 5000,
        ]);

        \App\Models\CustomerCategory::create([
            'name' => 'Niaga',
            'price_per_m3' => 5000,
            'admin_fee' => 10000,
        ]);

        \App\Models\CustomerCategory::create([
            'name' => 'Sosial',
            'price_per_m3' => 1000,
            'admin_fee' => 2000,
        ]);
    }
}
