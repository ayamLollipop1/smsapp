<?php

namespace Database\Factories;

use App\Models\GradingScale;
use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GradingScale>
 */
class GradingScaleFactory extends Factory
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
            'grade' => fake()->randomElement(['A', 'B', 'C', 'D', 'E', 'F']),
            'min_score' => 80,
            'max_score' => 100,
            'remark' => fake()->optional()->words(2, true),
            'is_active' => true,
        ];
    }
}
