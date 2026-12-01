<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = Str::title(fake()->unique()->words(2, true));

        return [
            'id' => Str::slug($name),
            'name' => $name,
            'category' => 'bathtubs',
            'sub' => 'j-series',
            'series' => ['j-series', 'jx-series'],
            'sizes' => [['mm' => '1500 x 800', 'ft' => "5' x 2.5'", 'h' => '450 / 600 mm']],
            'images' => ['images/products/arion-i-p20.webp'],
            'description' => fake()->sentence(),
            'specs' => [],
            'tags' => [],
            'drawing_count' => 0,
            'price' => 100000,
            'is_active' => true,
            'weight_kg' => 60,
            'length_cm' => 150,
            'breadth_cm' => 80,
            'height_cm' => 60,
            'sort_order' => 0,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }

    public function priceOnRequest(): static
    {
        return $this->state(fn () => ['price' => null]);
    }
}
