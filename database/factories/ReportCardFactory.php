<?php

namespace Database\Factories;

use App\Models\ReportCard;
use App\Models\School;
use App\Models\StudentEnrollment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReportCard>
 */
class ReportCardFactory extends Factory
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
            'total_score' => 0,
            'average_score' => 0,
            'position' => null,
            'teacher_remark' => fake()->optional()->sentence(),
            'headteacher_remark' => fake()->optional()->sentence(),
            'attendance_total' => 60,
            'attendance_present' => fake()->numberBetween(45, 60),
            'next_term_begins' => now()->addMonth()->toDateString(),
            'status' => 'draft',
        ];
    }
}
