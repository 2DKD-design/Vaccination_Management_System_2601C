<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\AppointmentRequest;
use App\Models\Child;
use App\Models\Hospital;
use App\Models\Vaccine;
use Illuminate\Database\Eloquent\Factories\Factory;
use LogicException;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    protected $model = Appointment::class;

    public function definition(): array
    {
        $vaccineId = Vaccine::query()->inRandomOrder()->value('id');

        if (!$vaccineId) {
            throw new LogicException('Run VaccineSeeder before creating appointments.');
        }

        return [
            'appointment_request_id' => AppointmentRequest::factory()->approved(),
            'hospital_id' => Hospital::factory(),
            'child_id' => Child::factory(),
            'vaccine_id' => $vaccineId,
            'appointment_date' => fake()->dateTimeBetween('+1 day', '+1 month')->format('Y-m-d'),
            'appointment_time' => fake()->time('H:i'),
            'status' => 'scheduled',
        ];
    }

    public function completed(): static
    {
        return $this->state(fn () => [
            'appointment_date' => fake()->dateTimeBetween('-1 year', '-1 day')->format('Y-m-d'),
            'status' => 'completed',
        ]);
    }
}