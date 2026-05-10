<?php

namespace App\Services;

use App\Models\ReportCard;
use App\Models\StudentEnrollment;

class ReportCardGenerationService
{
    /**
     * @param  array{teacher_remark?: string|null, headteacher_remark?: string|null, attendance_total?: int|null, attendance_present?: int|null, next_term_begins?: string|null, position?: int|null, status?: string|null}  $attributes
     */
    public function generate(StudentEnrollment $studentEnrollment, array $attributes = []): ReportCard
    {
        $studentEnrollment->loadMissing('assessments');

        $totalScore = (float) $studentEnrollment->assessments->sum('total_score');
        $assessmentCount = $studentEnrollment->assessments->count();
        $averageScore = $assessmentCount > 0 ? round($totalScore / $assessmentCount, 2) : 0;

        return ReportCard::query()->updateOrCreate(
            ['student_enrollment_id' => $studentEnrollment->id],
            [
                'school_id' => $studentEnrollment->school_id,
                'total_score' => $totalScore,
                'average_score' => $averageScore,
                'position' => $attributes['position'] ?? null,
                'teacher_remark' => $attributes['teacher_remark'] ?? null,
                'headteacher_remark' => $attributes['headteacher_remark'] ?? null,
                'attendance_total' => $attributes['attendance_total'] ?? null,
                'attendance_present' => $attributes['attendance_present'] ?? null,
                'next_term_begins' => $attributes['next_term_begins'] ?? null,
                'status' => $attributes['status'] ?? 'draft',
            ],
        );
    }
}
