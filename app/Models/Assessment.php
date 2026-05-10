<?php

namespace App\Models;

use Database\Factories\AssessmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

#[Fillable(['school_id', 'student_enrollment_id', 'subject_id', 'assessment_rule_id', 'continuous_assessment_scores', 'continuous_assessment_percentage', 'continuous_assessment_score', 'exam_raw_score', 'exam_percentage', 'exam_score', 'class_score', 'total_score', 'final_score', 'grade', 'remark'])]
class Assessment extends Model
{
    /** @use HasFactory<AssessmentFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<School, $this>
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * @return BelongsTo<StudentEnrollment, $this>
     */
    public function studentEnrollment(): BelongsTo
    {
        return $this->belongsTo(StudentEnrollment::class);
    }

    /**
     * @return BelongsTo<Subject, $this>
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * @return BelongsTo<AssessmentRule, $this>
     */
    public function assessmentRule(): BelongsTo
    {
        return $this->belongsTo(AssessmentRule::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'continuous_assessment_scores' => 'array',
            'continuous_assessment_percentage' => 'decimal:2',
            'continuous_assessment_score' => 'decimal:2',
            'exam_raw_score' => 'decimal:2',
            'exam_percentage' => 'decimal:2',
            'class_score' => 'decimal:2',
            'exam_score' => 'decimal:2',
            'total_score' => 'decimal:2',
            'final_score' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Assessment $assessment): void {
            $assessment->loadMissing('studentEnrollment.schoolClass', 'subject');

            if (! $assessment->subject->appliesToClass($assessment->studentEnrollment->schoolClass)) {
                throw ValidationException::withMessages([
                    'subject_id' => 'The selected subject does not apply to the enrolled class level.',
                ]);
            }

            $assessmentRule = $assessment->assessmentRule
                ?? AssessmentRule::forEnrollment($assessment->studentEnrollment);

            if ($assessmentRule->exists) {
                $assessment->assessment_rule_id = $assessmentRule->id;
            }

            $results = $assessmentRule->calculate(
                $assessment->continuous_assessment_scores,
                (float) ($assessment->exam_raw_score ?? $assessment->exam_score ?? 0),
            );

            $assessment->continuous_assessment_scores = $results['scores'];
            $assessment->continuous_assessment_percentage = $results['continuous_assessment_percentage'];
            $assessment->continuous_assessment_score = $results['continuous_assessment_score'];
            $assessment->class_score = $results['continuous_assessment_score'];
            $assessment->exam_raw_score = $results['exam_percentage'];
            $assessment->exam_percentage = $results['exam_percentage'];
            $assessment->exam_score = $results['exam_score'];
            $assessment->final_score = $results['final_score'];
            $assessment->total_score = $results['final_score'];
            $assessment->grade = GradingScale::gradeFor($assessment->studentEnrollment, $results['final_score']);
        });
    }
}
