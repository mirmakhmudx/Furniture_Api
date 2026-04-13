<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
   protected $model = Product::class;

public function definition(): array
{
    return [
        'name' => [
            'uz' => fake()->sentence(3),
            'en' => 'helou everyone'
        ],
        'description' => [
            'uz' => fake()->paragraph(5),
            'en' => 'hellou'
        ],
        'price' => rand(100, 1000000),
        'category_id' => rand(1, 5),
    ];
}

}
