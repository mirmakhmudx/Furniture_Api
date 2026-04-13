<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::factory()->count(15)->create();
        foreach ($products as $product) {
            $product->stocks()->create([
                'quantity' => rand(1, 10),
                'attributes' => json_encode([
                    ['attribute_id' => 1, 'value_id' => rand(1, 3)],
                    ['attribute_id' => 2, 'value_id' => rand(4, 5)],
                ]),
            ]);
            $product->stocks()->create([
                'quantity' => rand(1, 10),
                'attributes' => json_encode([
                    ['attribute_id' => 1, 'value_id' => rand(1, 3)],
                    ['attribute_id' => 2, 'value_id' => rand(4, 5)],
                ]),
                "added_price" => rand(1000000, 6000000),
            ]);
            $product->stocks()->create([
                'quantity' => rand(1, 10),
                'attributes' => json_encode([
                    ['attribute_id' => 1, 'value_id' => rand(1, 3)],
                    ['attribute_id' => 2, 'value_id' => rand(4, 5)],
                ]),
            ]);
        }
    }
}
