<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Cute categories
        $categories = [
            'Aromatic Candles' => 'Softly scented candles for cozy vibes.',
            'Plush Toys' => 'Huggable plushies and cute companions.',
            'Accessories' => 'Cute accessories to brighten your day.',
        ];

        $categoryModels = [];

        foreach ($categories as $name => $description) {
            $categoryModels[$name] = Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => $description,
                    'is_active' => true,
                ]
            );
        }

        // Simple demo products
        $products = [
            [
                'name' => 'Vanilla Dream Candle',
                'description' => 'A creamy vanilla-scented candle in a pastel pink jar.',
                'price' => 899,
                'category' => 'Aromatic Candles',
            ],
            [
                'name' => 'Sky Cloud Plushie',
                'description' => 'Fluffy sky-blue cloud plush with a sleepy smile.',
                'price' => 1299,
                'category' => 'Plush Toys',
            ],
            [
                'name' => 'Starry Heart Keychain',
                'description' => 'A tiny heart-shaped keychain with star sparkles.',
                'price' => 399,
                'category' => 'Accessories',
            ],
        ];

        foreach ($products as $data) {
            $category = $categoryModels[$data['category']] ?? null;

            if (! $category) {
                continue;
            }

            Product::firstOrCreate(
                ['slug' => Str::slug($data['name'])],
                [
                    'category_id' => $category->id,
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'price' => $data['price'] / 100,
                    'compare_at_price' => null,
                    'stock' => 20,
                    'is_active' => true,
                    'featured' => true,
                ]
            );
        }
    }
}

