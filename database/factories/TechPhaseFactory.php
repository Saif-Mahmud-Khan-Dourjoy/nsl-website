<?php

namespace Database\Factories;

use App\Models\TechPhase;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<TechPhase> */
class TechPhaseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => ucfirst(fake()->unique()->word()),
            'produces' => [fake()->words(2, true), fake()->words(2, true)],
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
