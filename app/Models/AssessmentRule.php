<?php

namespace App\Models;

use Database\Factories\AssessmentRuleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

#[Fillable(['school_id', 'class_level', 'name', 'components', 'continuous_assessment_weight', 'exam_weight', 'is_active'])]
class AssessmentRule extends Model
{
    /** @use HasFactory<AssessmentRuleFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<School, $this>
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public static function forEnrollment(StudentEnrollment $studentEnrollment): self
    {
        $studentEnrollment->loadMissing('schoolClass');

        return self::query()
            ->where('school_id', $studentEnrollment->school_id)
            ->where('class_level', $studentEnrollment->schoolClass->class_level)
            ->where('is_active', true)
            ->first() ?? self::defaultForLevel($studentEnrollment->schoolClass->class_level, $studentEnrollment->school_id);
    }

    public static function defaultForLevel(string $classLevel, ?int $schoolId = null): self
    {
        return new self([
            'school_id' => $schoolId,
            'class_level' => $classLevel,
            'name' => match ($classLevel) {
                'lower_primary' => 'Lower primary default',
                'upper_primary' => 'Upper primary default',
                'jhs' => 'JHS default',
                default => 'Default',
            },
            'components' => self::defaultComponents(),
            'continuous_assessment_weight' => 50,
            'exam_weight' => 50,
            'is_active' => true,
        ]);
    }

    /**
     * @return array<int, array{key: string, label: string, max_score: int, weight: int}>
     */
    public static function defaultComponents(): array
    {
        return [
            ['key' => 'class_test_1', 'label' => 'Class test 1', 'max_score' => 30, 'weight' => 30],
            ['key' => 'class_test_2', 'label' => 'Class test 2', 'max_score' => 30, 'weight' => 30],
            ['key' => 'homework', 'label' => 'Homework', 'max_score' => 20, 'weight' => 20],
            ['key' => 'class_exercise', 'label' => 'Class exercise', 'max_score' => 20, 'weight' => 20],
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>|null  $scores
     * @return array{
     *     scores: array<int, array{key: string, label: string, mark: float, max_score: float, weight: float, percentage: float, final_score: float}>,
     *     continuous_assessment_percentage: float,
     *     continuous_assessment_score: float,
     *     exam_percentage: float,
     *     exam_score: float,
     *     final_score: float
     * }
     */
    public function calculate(?array $scores, float $examRawScore): array
    {
        $componentScores = collect($this->components ?? self::defaultComponents())
            ->map(function (array $component) use ($scores): array {
                $key = (string) $component['key'];
                $providedScore = collect($scores ?? [])->firstWhere('key', $key);
                $maxScore = (float) ($component['max_score'] ?? 100);
                $weight = (float) ($component['weight'] ?? 0);
                $mark = (float) ($providedScore['mark'] ?? 0);

                if ($mark < 0 || $mark > $maxScore) {
                    throw ValidationException::withMessages([
                        'continuous_assessment_scores' => "{$component['label']} must be between 0 and {$maxScore}.",
                    ]);
                }

                $percentage = $maxScore > 0 ? round(($mark / $maxScore) * $weight, 2) : 0;

                return [
                    'key' => $key,
                    'label' => (string) $component['label'],
                    'mark' => round($mark, 2),
                    'max_score' => round($maxScore, 2),
                    'weight' => round($weight, 2),
                    'percentage' => $percentage,
                    'final_score' => round($percentage * ((float) $this->continuous_assessment_weight / 100), 2),
                ];
            })
            ->all();

        if ($examRawScore < 0 || $examRawScore > 100) {
            throw ValidationException::withMessages([
                'exam_raw_score' => 'Exam score must be between 0 and 100.',
            ]);
        }

        $continuousAssessmentPercentage = round(array_sum(array_column($componentScores, 'percentage')), 2);
        $continuousAssessmentScore = round($continuousAssessmentPercentage * ((float) $this->continuous_assessment_weight / 100), 2);
        $examPercentage = round($examRawScore, 2);
        $examScore = round($examPercentage * ((float) $this->exam_weight / 100), 2);

        return [
            'scores' => $componentScores,
            'continuous_assessment_percentage' => $continuousAssessmentPercentage,
            'continuous_assessment_score' => $continuousAssessmentScore,
            'exam_percentage' => $examPercentage,
            'exam_score' => $examScore,
            'final_score' => round($continuousAssessmentScore + $examScore, 2),
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'components' => 'array',
            'continuous_assessment_weight' => 'decimal:2',
            'exam_weight' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (AssessmentRule $assessmentRule): void {
            $assessmentRule->components = collect($assessmentRule->components ?? [])
                ->map(function (array $component): array {
                    $label = (string) ($component['label'] ?? 'Component');

                    return [
                        'key' => filled($component['key'] ?? null) ? (string) $component['key'] : Str::slug($label, '_'),
                        'label' => $label,
                        'max_score' => (float) ($component['max_score'] ?? 100),
                        'weight' => (float) ($component['weight'] ?? 0),
                    ];
                })
                ->all();

            $componentWeight = collect($assessmentRule->components ?? [])->sum(fn (array $component): float => (float) ($component['weight'] ?? 0));
            $totalWeight = (float) $assessmentRule->continuous_assessment_weight + (float) $assessmentRule->exam_weight;

            if (round($componentWeight, 2) !== 100.0 || round($totalWeight, 2) !== 100.0) {
                throw ValidationException::withMessages([
                    'components' => 'Component weights must total 100%, and CA plus exam weights must total 100%.',
                ]);
            }
        });
    }
}
