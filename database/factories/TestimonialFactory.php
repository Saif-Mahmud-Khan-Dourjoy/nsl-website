<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Testimonial> */
class TestimonialFactory extends Factory
{
    public function definition(): array
    {
        $company = fake()->company();

        return [
            'company_label' => strtok($company, ' ,'),
            'quote' => fake()->sentence(20),
            'person_name' => fake()->name(),
            'designation' => fake()->jobTitle(),
            'company' => $company,
            'location' => fake()->city().', '.fake()->country(),
            'photo' => null,
            'video_url' => null,
            'is_placeholder' => false,
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
