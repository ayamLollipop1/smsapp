<?php

namespace Database\Factories;

use App\Models\AssessmentRule;
use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssessmentRule>
 */
class AssessmentRuleFactory extends Factory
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
            'class_level' => fake()->randomElement(['lower_primary', 'upper_primary', 'jhs']),
            'name' => fake()->words(3, true),
            'components' => AssessmentRule::defaultComponents(),
            'continuous_assessment_weight' => 50,
            'exam_weight' => 50,
            'is_active' => true,
        ];
    }
}
