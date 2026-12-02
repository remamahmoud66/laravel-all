<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Orderitem;
use App\Models\Product;
use Illuminate\Database\Seeder;

class OrderitemSeeder extends Seeder
{
    public function run(): void
    {
        $orders = Order::all();
        $products = Product::all();

        foreach ($orders as $order) {
            $selectedProducts = $products->random(min(2, $products->count()));

            foreach ($selectedProducts as $product) {
                Orderitem::factory()->create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                ]);
            }
        }
    }
}