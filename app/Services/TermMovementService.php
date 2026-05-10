<?php

namespace App\Services;

use App\Models\StudentEnrollment;
use App\Models\Term;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TermMovementService
{
    public function moveToTerm(StudentEnrollment $studentEnrollment, Term $nextTerm, ?float $feeAmount = null): StudentEnrollment
    {
        $studentEnrollment->loadMissing('term');

        if ($studentEnrollment->term->sequence >= 3) {
            throw new InvalidArgumentException('Term 3 movement must use promotion.');
        }

        if ($nextTerm->sequence !== $studentEnrollment->term->sequence + 1) {
            throw new InvalidArgumentException('Students can only move to the next term.');
        }

        if (
            $studentEnrollment->school_id !== $nextTerm->school_id
            || $studentEnrollment->academic_year_id !== $nextTerm->academic_year_id
        ) {
            throw new InvalidArgumentException('The next term must belong to the same school and academic year.');
        }

        return DB::transaction(function () use ($studentEnrollment, $nextTerm, $feeAmount): StudentEnrollment {
            $studentEnrollment->update([
                'status' => 'completed',
                'completed_on' => now()->toDateString(),
            ]);

            $nextEnrollment = StudentEnrollment::query()->create([
                'school_id' => $studentEnrollment->school_id,
                'student_id' => $studentEnrollment->student_id,
                'school_class_id' => $studentEnrollment->school_class_id,
                'academic_year_id' => $studentEnrollment->academic_year_id,
                'term_id' => $nextTerm->id,
                'status' => 'active',
                'enrolled_on' => now()->toDateString(),
            ]);

            app(EnrollmentFeeService::class)->createForEnrollment(
                $nextEnrollment,
                $studentEnrollment,
                $feeAmount,
            );

            return $nextEnrollment;
        });
    }
}
