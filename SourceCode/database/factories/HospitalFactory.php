<?php

namespace Database\Factories;

use App\Models\Hospital;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Hospital>
 */
class HospitalFactory extends Factory
{
    protected $model = Hospital::class;

    public function definition(): array
    {
        return [
            'name' => fake()->company() . ' Hospital',
            'email' => fake()->unique()->companyEmail(),
            'phone' => fake()->numerify('03#########'),
            'address' => fake()->streetAddress() . ', Karachi',
            'facility_type' => 'hospital',
            'district' => fake()->randomElement([
                'East',
                'West',
                'South',
                'Central',
                'Korangi',
                'Malir',
                'Keamari',
            ]),
            'website' => 'https://example.com',
            'registration_number' => fake()->bothify('LIC-####'),
            'contact_person' => fake()->name(),
            'contact_designation' => 'Vaccination coordinator',
            'cost_model' => fake()->randomElement(['free', 'subsidized', 'paid', 'mixed']),
            'service_hours' => 'Monday–Saturday, 9am–5pm',
            'notes' => null,
            'status' => 'active',
        ];
    }
}