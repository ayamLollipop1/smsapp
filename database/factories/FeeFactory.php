<?php

namespace Database\Factories;

use App\Models\Fee;
use App\Models\School;
use App\Models\StudentEnrollment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Fee>
 */
class FeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $amount = fake()->randomFloat(2, 500, 5000);

        return [
            'school_id' => School::factory(),
            'student_enrollment_id' => StudentEnrollment::factory(),
            'amount' => $amount,
            'paid_amount' => 0,
            'balance' => $amount,
            'status' => 'unpaid',
        ];
    }
}
