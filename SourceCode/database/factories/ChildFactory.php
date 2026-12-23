<?php

namespace Database\Factories;

use App\Models\Child;
use App\Models\ParentProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Child>
 */
class ChildFactory extends Factory
{
    protected $model = Child::class;

    public function definition(): array
    {
        return [
            'parent_profile_id' => ParentProfile::factory(),
            'name' => fake()->name(),
            'date_of_birth' => fake()->dateTimeBetween('-5 years', '-1 month')->format('Y-m-d'),
            'gender' => fake()->randomElement(['male', 'female']),
            'blood_group' => fake()->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
            'birth_weight' => fake()->randomFloat(1, 2.0, 4.5),
            'place_of_birth' => 'Karachi',
            'medical_notes' => null,
        ];
    }
}