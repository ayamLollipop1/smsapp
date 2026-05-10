<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\School;
use App\Models\Term;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Term>
 */
class TermFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $sequence = fake()->numberBetween(1, 3);

        return [
            'school_id' => School::factory(),
            'academic_year_id' => AcademicYear::factory(),
            'name' => "Term {$sequence}",
            'sequence' => $sequence,
            'starts_on' => now()->startOfMonth()->toDateString(),
            'ends_on' => now()->addMonths(3)->toDateString(),
            'is_active' => false,
        ];
    }
}
