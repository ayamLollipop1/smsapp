<?php

namespace Database\Factories;

use App\Models\Assessment;
use App\Models\AssessmentRule;
use App\Models\School;
use App\Models\StudentEnrollment;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Assessment>
 */
class AssessmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $componentScores = collect(AssessmentRule::defaultComponents())
            ->map(fn (array $component): array => [
                'key' => $component['key'],
                'mark' => fake()->randomFloat(2, 0, $component['max_score']),
            ])
            ->all();

        return [
            'school_id' => School::factory(),
            'student_enrollment_id' => StudentEnrollment::factory(),
            'subject_id' => Subject::factory(),
            'continuous_assessment_scores' => $componentScores,
            'exam_raw_score' => fake()->randomFloat(2, 0, 100),
            'grade' => null,
            'remark' => null,
        ];
    }
}
