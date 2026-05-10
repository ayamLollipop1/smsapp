<?php

namespace App\Policies;

use App\Models\Student;
use App\Models\User;
use App\Policies\Concerns\AuthorizesSchoolRecords;

class StudentPolicy
{
    use AuthorizesSchoolRecords;

    public function viewAny(User $user): bool
    {
        return $this->hasAnySchoolRole($user, 'headteacher');
    }

    public function view(User $user, Student $student): bool
    {
        return $this->managesSchoolRecord($user, $student)
            || $this->canViewAssignedStudent($user, $student);
    }

    public function create(User $user): bool
    {
        return $this->hasAnySchoolRole($user, 'headteacher');
    }

    public function update(User $user, Student $student): bool
    {
        return $this->managesSchoolRecord($user, $student);
    }

    public function delete(User $user, Student $student): bool
    {
        return $this->managesSchoolRecord($user, $student);
    }
}
