<?php

namespace App\Policies;

use App\Models\Assessment;
use App\Models\User;
use App\Policies\Concerns\AuthorizesSchoolRecords;

class AssessmentPolicy
{
    use AuthorizesSchoolRecords;

    public function viewAny(User $user): bool
    {
        return $this->hasAnySchoolRole($user, ['headteacher', 'teacher']);
    }

    public function view(User $user, Assessment $assessment): bool
    {
        return $this->managesSchoolRecord($user, $assessment)
            || $this->canViewAssignedAssessment($user, $assessment);
    }

    public function create(User $user): bool
    {
        return $this->hasAnySchoolRole($user, ['headteacher', 'teacher']);
    }

    public function update(User $user, Assessment $assessment): bool
    {
        return $this->managesSchoolRecord($user, $assessment)
            || $this->canManageAssignedAssessment($user, $assessment);
    }

    public function delete(User $user, Assessment $assessment): bool
    {
        return $this->managesSchoolRecord($user, $assessment);
    }
}
