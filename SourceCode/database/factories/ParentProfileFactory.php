<?php

namespace Database\Factories;

use App\Models\ParentProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ParentProfile>
 */
class ParentProfileFactory extends Factory
{
    protected $model = ParentProfile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state([
                'role' => User::ROLE_PARENT,
            ]),
            'phone' => fake()->numerify('03#########'),
            'address' => fake()->streetAddress() . ', Karachi',
            'district' => fake()->randomElement([
                'East',
                'West',
                'South',
                'Central',
                'Korangi',
                'Malir',
                'Keamari',
            ]),
            'pref_sms' => true,
            'pref_email' => false,
            'pref_whatsapp' => false,
        ];
    }
}