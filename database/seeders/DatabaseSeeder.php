<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database. Create an admin with: php artisan shop:create-admin you@example.com
     */
    public function run(): void
    {
        $this->call([ProductSeeder::class, BannerSeeder::class]);
    }
}
