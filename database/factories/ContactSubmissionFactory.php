<?php

namespace Database\Factories;

use App\Models\ContactSubmission;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ContactSubmission> */
class ContactSubmissionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'phone' => fake()->numerify('+8801#########'),
            'email' => fake()->companyEmail(),
            'company_name' => fake()->company(),
            'referral_source' => fake()->randomElement(config('home.contact.referral_sources')),
            'service' => fake()->randomElement(config('home.services')),
            'project_details' => fake()->paragraph(),
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
        ];
    }
}
