<?php

namespace App\Services;

use App\Models\Fee;
use App\Models\StudentEnrollment;

class EnrollmentFeeService
{
    public function createForEnrollment(
        StudentEnrollment $studentEnrollment,
        ?StudentEnrollment $sourceEnrollment = null,
        ?float $amount = null,
    ): ?Fee {
        $amount ??= $sourceEnrollment
            ?->fees()
            ->latest('id')
            ->value('amount');

        if ($amount === null) {
            return null;
        }

        return Fee::query()->firstOrCreate(
            ['student_enrollment_id' => $studentEnrollment->id],
            [
                'school_id' => $studentEnrollment->school_id,
                'amount' => $amount,
                'paid_amount' => 0,
            ],
        );
    }
}
