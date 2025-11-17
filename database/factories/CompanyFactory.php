<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Company>
 */
class CompanyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'auto_number' => $this->faker->unique()->numerify('AUTO-#####'),
            'name' => $this->faker->company(),
            'license_number' => $this->faker->bothify('LIC-####'),
            'registration_number' => $this->faker->bothify('REG-####'),
            'email' => $this->faker->unique()->safeEmail(),
            'website' => $this->faker->domainName(),
            'contact_phone' => $this->faker->phoneNumber(),
            'physical_address' => $this->faker->address(),
            'category' => $this->faker->randomElement(['Corporate Member', 'Associate Member', 'Full Member']),
            'membership_start_date' => $this->faker->dateTimeBetween('-5 years', 'now'),
            'tourism_start_date' => $this->faker->dateTimeBetween('-10 years', 'now'),
            'paid_up_year' => now()->year,
            'additional_notes' => $this->faker->sentence(),
            'profile_completed' => true,
        ];
    }
}
