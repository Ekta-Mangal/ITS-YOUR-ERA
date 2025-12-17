<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = $this->faker->words(3, true);

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => $this->faker->paragraph(),
            'price' => $this->faker->randomFloat(2, 100, 5000),
            'compare_at_price' => null,
            'stock' => $this->faker->numberBetween(0, 100),
            'is_active' => true,
            'featured' => false,
            'thumbnail_path' => null,
            'rating' => $this->faker->randomFloat(2, 0, 5),
            'reviews' => $this->faker->numberBetween(0, 100),
        ];
    }
}
