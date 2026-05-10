<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AcademicYear>
 */
class AcademicYearFactory extends Factory
{
    protected static int $yearOffset = 0;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startYear = 2024 + static::$yearOffset++;

        return [
            'school_id' => School::factory(),
            'name' => "{$startYear}/".($startYear + 1),
            'starts_on' => "{$startYear}-09-01",
            'ends_on' => ($startYear + 1).'-07-31',
            'is_active' => false,
        ];
    }
}
