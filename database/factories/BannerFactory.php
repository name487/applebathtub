<?php

namespace Database\Factories;

use App\Models\Banner;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Banner>
 */
class BannerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'label' => 'Hydrotherapy',
            'title' => fake()->unique()->sentence(4),
            'text' => fake()->sentence(),
            'button_text' => 'Shop Now',
            'link' => 'products?cat=bathtubs',
            'image' => 'images/banners/hero-1.webp',
            'sort_order' => 0,
            'is_active' => true,
        ];
    }

    public function hidden(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
