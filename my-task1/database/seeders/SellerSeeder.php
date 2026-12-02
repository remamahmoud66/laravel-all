<?php

namespace Database\Seeders;

use App\Models\Seller;
use App\Models\User;
use Illuminate\Database\Seeder;

class SellerSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        foreach ($users->take(5) as $user) {
            Seller::factory()->create([
                'user_id' => $user->id,
            ]);
        }
    }
}