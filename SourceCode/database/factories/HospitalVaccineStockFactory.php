<?php

namespace Database\Factories;

use App\Models\Hospital;
use App\Models\HospitalVaccineStock;
use App\Models\Vaccine;
use Illuminate\Database\Eloquent\Factories\Factory;
use LogicException;

/**
 * @extends Factory<HospitalVaccineStock>
 */
class HospitalVaccineStockFactory extends Factory
{
    protected $model = HospitalVaccineStock::class;

    public function definition(): array
    {
        $vaccineId = Vaccine::query()->inRandomOrder()->value('id');

        if (!$vaccineId) {
            throw new LogicException('Run VaccineSeeder before creating hospital stock.');
        }

        return [
            'hospital_id' => Hospital::factory(),
            'vaccine_id' => $vaccineId,
            'quantity' => 20,
            'doses_used' => 3,
            'expiration_date' => fake()->dateTimeBetween('+1 month', '+2 years')->format('Y-m-d'),
        ];
    }
}