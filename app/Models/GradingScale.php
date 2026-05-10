<?php

namespace App\Models;

use Database\Factories\GradingScaleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

#[Fillable(['school_id', 'class_level', 'grade', 'min_score', 'max_score', 'remark', 'is_active'])]
class GradingScale extends Model
{
    /** @use HasFactory<GradingScaleFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<School, $this>
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public static function gradeFor(StudentEnrollment $studentEnrollment, float $finalScore): ?string
    {
        $studentEnrollment->loadMissing('schoolClass');

        return self::query()
            ->where('school_id', $studentEnrollment->school_id)
            ->where('class_level', $studentEnrollment->schoolClass->class_level)
            ->where('is_active', true)
            ->where('min_score', '<=', $finalScore)
            ->where('max_score', '>=', $finalScore)
            ->orderByDesc('min_score')
            ->value('grade') ?? self::defaultGradeFor($finalScore);
    }

    public static function defaultGradeFor(float $finalScore): string
    {
        return match (true) {
            $finalScore >= 80 => 'A',
            $finalScore >= 70 => 'B',
            $finalScore >= 60 => 'C',
            $finalScore >= 50 => 'D',
            $finalScore >= 40 => 'E',
            default => 'F',
        };
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'min_score' => 'decimal:2',
            'max_score' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (GradingScale $gradingScale): void {
            if ((float) $gradingScale->min_score < 0 || (float) $gradingScale->max_score > 100 || (float) $gradingScale->min_score > (float) $gradingScale->max_score) {
                throw ValidationException::withMessages([
                    'min_score' => 'Grade score ranges must stay between 0 and 100, and minimum must not exceed maximum.',
                ]);
            }
        });
    }
}
