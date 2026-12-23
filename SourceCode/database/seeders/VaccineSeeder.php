<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VaccineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $vaccines = [
            'BCG' => 'Helps protect against severe forms of tuberculosis, especially in children.',
            'OPV' => 'Helps protect against poliovirus and polio.',
            'Pentavalent' => 'A combination vaccine that helps protect against diphtheria, tetanus, pertussis, hepatitis B, and Hib disease.',
            'PCV' => 'Helps protect against pneumococcal disease, including some forms of pneumonia and meningitis.',
            'Rotavirus' => 'Helps protect infants against rotavirus, a cause of severe diarrhoea.',
            'Measles-Rubella' => 'A combination vaccine that helps protect against measles and rubella.',
        ];

        foreach ($vaccines as $name => $description) {
            \App\Models\Vaccine::updateOrCreate(
                ['name' => $name],
                ['description' => $description]
            );
        }
    }
}
