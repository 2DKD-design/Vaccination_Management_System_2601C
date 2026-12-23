<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Child;
use App\Models\Hospital;
use App\Models\VaccinationRecord;
use App\Models\Vaccine;
use Illuminate\Database\Eloquent\Factories\Factory;
use LogicException;

/**
 * @extends Factory<VaccinationRecord>
 */
class VaccinationRecordFactory extends Factory
{
    protected $model = VaccinationRecord::class;

    public function definition(): array
    {
        $vaccineId = Vaccine::query()->inRandomOrder()->value('id');

        if (!$vaccineId) {
            throw new LogicException('Run VaccineSeeder before creating vaccination records.');
        }

        return [
            'child_id' => Child::factory(),
            'vaccine_id' => $vaccineId,
            'hospital_id' => Hospital::factory(),
            'appointment_id' => Appointment::factory()->completed(),
            'status' => 'recorded',
            'recorded_on' => fake()->dateTimeBetween('-1 year', '-1 day')->format('Y-m-d'),
            'note' => null,
        ];
    }
}