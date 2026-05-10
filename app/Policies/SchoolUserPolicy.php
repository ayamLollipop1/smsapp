<?php

namespace App\Policies;

use App\Models\SchoolUser;
use App\Models\User;
use App\Policies\Concerns\AuthorizesSchoolRecords;

class SchoolUserPolicy
{
    use AuthorizesSchoolRecords;

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, SchoolUser $schoolUser): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, SchoolUser $schoolUser): bool
    {
        return false;
    }

    public function delete(User $user, SchoolUser $schoolUser): bool
    {
        return false;
    }
}
