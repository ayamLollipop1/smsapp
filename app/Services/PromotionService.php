<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\StudentEnrollment;
use App\Models\Term;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PromotionService
{
    public function promote(
        StudentEnrollment $studentEnrollment,
        SchoolClass $nextClass,
        AcademicYear $nextAcademicYear,
        Term $termOne,
        ?float $feeAmount = null,
    ): StudentEnrollment {
        $studentEnrollment->loadMissing('term');

        if (! $studentEnrollment->term->isThirdTerm()) {
            throw new InvalidArgumentException('Promotion is only allowed after Term 3.');
        }

        if ($termOne->sequence !== 1) {
            throw new InvalidArgumentException('Promotions must create the next enrollment in Term 1.');
        }

        if (
            $studentEnrollment->school_id !== $nextClass->school_id
            || $studentEnrollment->school_id !== $nextAcademicYear->school_id
            || $studentEnrollment->school_id !== $termOne->school_id
        ) {
            throw new InvalidArgumentException('Promotion targets must belong to the same school.');
        }

        return DB::transaction(function () use ($studentEnrollment, $nextClass, $nextAcademicYear, $termOne, $feeAmount): StudentEnrollment {
            $studentEnrollment->update([
                'status' => 'completed',
                'completed_on' => now()->toDateString(),
            ]);

            $promotedEnrollment = StudentEnrollment::query()->create([
                'school_id' => $studentEnrollment->school_id,
                'student_id' => $studentEnrollment->student_id,
                'school_class_id' => $nextClass->id,
                'academic_year_id' => $nextAcademicYear->id,
                'term_id' => $termOne->id,
                'promoted_from_enrollment_id' => $studentEnrollment->id,
                'status' => 'active',
                'enrolled_on' => now()->toDateString(),
            ]);

            app(EnrollmentFeeService::class)->createForEnrollment(
                $promotedEnrollment,
                $studentEnrollment,
                $feeAmount,
            );

            return $promotedEnrollment;
        });
    }
}
