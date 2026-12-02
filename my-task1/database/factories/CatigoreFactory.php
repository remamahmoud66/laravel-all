<?php

namespace Database\Factories;

use App\Models\Catigore;
use Illuminate\Database\Eloquent\Factories\Factory;

class CatigoreFactory extends Factory
{
    protected $model = Catigore::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
           'image' => 'catigores/default.svg',
        ];
    }
}