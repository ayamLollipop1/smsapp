<?php

namespace Database\Factories;

use App\Models\Fee;
use App\Models\FeePayment;
use App\Models\School;
use App\Models\StudentEnrollment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FeePayment>
 */
class FeePaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'school_id' => School::factory(),
            'fee_id' => Fee::factory(),
            'student_enrollment_id' => StudentEnrollment::factory(),
            'amount_paid' => fake()->randomFloat(2, 50, 500),
            'payment_date' => now()->toDateString(),
            'payment_method' => fake()->randomElement(['cash', 'mobile_money', 'bank_transfer']),
            'reference' => strtoupper(fake()->bothify('REF-######')),
            'note' => fake()->optional()->sentence(),
        ];
    }
}
