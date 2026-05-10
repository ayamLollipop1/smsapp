<?php

namespace App\Policies;

use App\Models\ReportCard;
use App\Models\User;
use App\Policies\Concerns\AuthorizesSchoolRecords;

class ReportCardPolicy
{
    use AuthorizesSchoolRecords;

    public function viewAny(User $user): bool
    {
        return $this->hasAnySchoolRole($user, ['headteacher', 'teacher']);
    }

    public function view(User $user, ReportCard $reportCard): bool
    {
        return $this->managesSchoolRecord($user, $reportCard)
            || $this->canViewAssignedReportCard($user, $reportCard);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, ReportCard $reportCard): bool
    {
        return false;
    }

    public function delete(User $user, ReportCard $reportCard): bool
    {
        return $this->managesSchoolRecord($user, $reportCard);
    }
}
