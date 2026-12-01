<?php

namespace Database\Factories;

use App\Models\Enquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Enquiry>
 */
class EnquiryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->name();
        $email = fake()->safeEmail();

        return [
            'type' => 'contact',
            'name' => $name,
            'email' => $email,
            'phone' => '9876543210',
            'fields' => ['name' => $name, 'email' => $email, 'message' => fake()->sentence()],
            'status' => 'new',
        ];
    }
}
