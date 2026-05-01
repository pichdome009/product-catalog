<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Electronics', 'Clothing', 'Books', 'Food & Drinks', 'Sports', 'Beauty'];

        foreach ($categories as $name) {
            Category::create(['name' => $name]);
        }

        $catIds = Category::pluck('id');

        for ($i = 0; $i < 24; $i++) {
            Product::create([
                'category_id' => $catIds->random(),
                'name'        => fake()->words(rand(2, 4), true),
                'description' => fake()->sentence(12),
                'price'       => fake()->randomFloat(2, 5, 999),
                'stock'       => fake()->numberBetween(0, 100),
                'status'      => fake()->randomElement(['active', 'inactive']),
                'image'       => null,
            ]);
        }
    }
}
