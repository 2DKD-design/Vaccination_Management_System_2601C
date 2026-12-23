<?php

namespace Database\Factories;

use App\Models\AppointmentRequest;
use App\Models\Hospital;
use App\Models\ParentProfile;
use App\Models\Vaccine;
use Illuminate\Database\Eloquent\Factories\Factory;
use LogicException;

/**
 * @extends Factory<AppointmentRequest>
 */
class AppointmentRequestFactory extends Factory
{
    protected $model = AppointmentRequest::class;

    public function definition(): array
    {
        $vaccineId = Vaccine::query()->inRandomOrder()->value('id');

        if (!$vaccineId) {
            throw new LogicException('Run VaccineSeeder before creating appointment requests.');
        }

        return [
            'parent_profile_id' => ParentProfile::factory(),
            'hospital_id' => Hospital::factory(),
            'vaccine_id' => $vaccineId,
            'child_id' => null,
            'child_name' => fake()->name(),
            'child_date_of_birth' => fake()->dateTimeBetween('-5 years', '-1 month')->format('Y-m-d'),
            'child_gender' => fake()->randomElement(['male', 'female']),
            'preferred_date' => fake()->dateTimeBetween('+1 day', '+1 month')->format('Y-m-d'),
            'preferred_time' => fake()->time('H:i'),
            'status' => 'pending',
        ];
    }

    public function approved(): static
    {
        return $this->state(fn () => ['status' => 'approved']);
    }
}