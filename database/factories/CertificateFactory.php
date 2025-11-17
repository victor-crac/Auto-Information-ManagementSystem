<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Certificate>
 */
class CertificateFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'certificate_number' => $this->faker->unique()->bothify('AUTO-2025-#####'),
            'uuid' => (string) Str::uuid(),
            'file_path' => 'certificates/' . $this->faker->uuid . '.pdf',
            'issued_on' => now()->subDays(rand(0, 100)),
            'expires_on' => now()->addDays(rand(30, 365)),
            'status' => $this->faker->randomElement(['valid', 'expired']),
            'version' => 1,
            'generated_by' => 22, // assuming admin with ID 1 exists
            'notes' => $this->faker->sentence(),
        ];
    }
}
