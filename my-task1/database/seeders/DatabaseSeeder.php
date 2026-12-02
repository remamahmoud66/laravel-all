<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CatigoreSeeder::class,
            SellerSeeder::class,
            ProductSeeder::class,
            OrderSeeder::class,
            OrderitemSeeder::class,
        ]);
    }
}