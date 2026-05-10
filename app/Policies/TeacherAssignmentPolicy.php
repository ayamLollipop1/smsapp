<?php

namespace App\Policies;

use App\Models\TeacherAssignment;
use App\Models\User;
use App\Policies\Concerns\AuthorizesSchoolRecords;

class TeacherAssignmentPolicy
{
    use AuthorizesSchoolRecords;

    public function viewAny(User $user): bool
    {
        return $this->hasAnySchoolRole($user, ['headteacher', 'teacher']);
    }

    public function view(User $user, TeacherAssignment $teacherAssignment): bool
    {
        return $this->managesSchoolRecord($user, $teacherAssignment)
            || $this->canViewOwnTeacherAssignment($user, $teacherAssignment);
    }

    public function create(User $user): bool
    {
        return $this->hasAnySchoolRole($user, 'headteacher');
    }

    public function update(User $user, TeacherAssignment $teacherAssignment): bool
    {
        return $this->managesSchoolRecord($user, $teacherAssignment);
    }

    public function delete(User $user, TeacherAssignment $teacherAssignment): bool
    {
        return $this->managesSchoolRecord($user, $teacherAssignment);
    }
}
