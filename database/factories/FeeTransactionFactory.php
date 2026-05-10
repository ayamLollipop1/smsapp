<?php

namespace Database\Factories;

use App\Models\Fee;
use App\Models\FeePayment;
use App\Models\FeeTransaction;
use App\Models\School;
use App\Models\StudentEnrollment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FeeTransaction>
 */
class FeeTransactionFactory extends Factory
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
            'student_enrollment_id' => StudentEnrollment::factory(),
            'fee_id' => Fee::factory(),
            'fee_payment_id' => FeePayment::factory(),
            'type' => 'payment',
            'amount' => fake()->randomFloat(2, 50, 500),
            'transaction_date' => now()->toDateString(),
            'payment_method' => fake()->randomElement(['cash', 'mobile_money', 'bank_transfer']),
            'reference' => strtoupper(fake()->bothify('TX-######')),
            'note' => fake()->optional()->sentence(),
        ];
    }
}
