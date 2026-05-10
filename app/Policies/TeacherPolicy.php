<?php

namespace App\Policies;

use App\Models\Teacher;
use App\Models\User;
use App\Policies\Concerns\AuthorizesSchoolRecords;

class TeacherPolicy
{
    use AuthorizesSchoolRecords;

    public function viewAny(User $user): bool
    {
        return $this->hasAnySchoolRole($user, 'headteacher');
    }

    public function view(User $user, Teacher $teacher): bool
    {
        return $this->managesSchoolRecord($user, $teacher)
            || $teacher->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $this->hasAnySchoolRole($user, 'headteacher');
    }

    public function update(User $user, Teacher $teacher): bool
    {
        return $this->managesSchoolRecord($user, $teacher);
    }

    public function delete(User $user, Teacher $teacher): bool
    {
        return $this->managesSchoolRecord($user, $teacher);
    }
}
