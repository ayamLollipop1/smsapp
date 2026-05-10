<?php

namespace Database\Factories;

use App\Models\School;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subject>
 */
class SubjectFactory extends Factory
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
            'name' => fake()->unique()->randomElement(['English Language', 'Mathematics', 'Science', 'Social Studies', 'Computing', 'Creative Arts']),
            'code' => strtoupper(fake()->unique()->bothify('SUB-###')),
            'applicable_level' => 'both',
            'status' => 'active',
        ];
    }
}
