<?php

namespace Database\Factories;

use App\Models\Catigore;
use App\Models\Product;
use App\Models\Seller;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'seller_id' => Seller::factory(),
            'cat_id' => Catigore::factory(),
            'name' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'image' => 'products/default.svg',
            'quantity' => fake()->numberBetween(0, 50),
            'price' => fake()->randomFloat(2, 1, 500),
        ];
    }
}