<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Tafuri '.fake()->unique()->word(),
            'short_description' => fake()->sentence(12),
            'image' => 'products/'.fake()->uuid().'.webp',
            'url' => null,
            'is_featured' => true,
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }

    public function notFeatured(): static
    {
        return $this->state(['is_featured' => false]);
    }
}
