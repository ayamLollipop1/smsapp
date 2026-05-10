<?php

namespace App\Policies;

use App\Models\School;
use App\Models\User;
use App\Policies\Concerns\AuthorizesSchoolRecords;

class SchoolPolicy
{
    use AuthorizesSchoolRecords;

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, School $school): bool
    {
        return $this->hasSchoolRole($user, $school->id, ['headteacher', 'teacher']);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, School $school): bool
    {
        return false;
    }

    public function delete(User $user, School $school): bool
    {
        return false;
    }
}
