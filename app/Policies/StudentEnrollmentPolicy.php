<?php

namespace App\Policies;

use App\Models\StudentEnrollment;
use App\Models\User;
use App\Policies\Concerns\AuthorizesSchoolRecords;

class StudentEnrollmentPolicy
{
    use AuthorizesSchoolRecords;

    public function viewAny(User $user): bool
    {
        return $this->hasAnySchoolRole($user, ['headteacher', 'teacher']);
    }

    public function view(User $user, StudentEnrollment $studentEnrollment): bool
    {
        return $this->managesSchoolRecord($user, $studentEnrollment)
            || $this->canViewAssignedEnrollment($user, $studentEnrollment);
    }

    public function create(User $user): bool
    {
        return $this->hasAnySchoolRole($user, 'headteacher');
    }

    public function update(User $user, StudentEnrollment $studentEnrollment): bool
    {
        return $this->managesSchoolRecord($user, $studentEnrollment);
    }

    public function delete(User $user, StudentEnrollment $studentEnrollment): bool
    {
        return $this->managesSchoolRecord($user, $studentEnrollment);
    }
}
