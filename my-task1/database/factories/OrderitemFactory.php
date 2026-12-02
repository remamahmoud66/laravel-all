<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Orderitem;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderitemFactory extends Factory
{
    protected $model = Orderitem::class;

    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'product_id' => Product::factory(),
            'quantity' => fake()->numberBetween(1, 5),
        ];
    }
}