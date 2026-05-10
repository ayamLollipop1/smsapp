<?php

namespace App\Policies;

use App\Models\User;
use App\Policies\Concerns\AuthorizesSchoolRecords;
use Illuminate\Database\Eloquent\Model;

abstract class HeadteacherManagedSchoolRecordPolicy
{
    use AuthorizesSchoolRecords;

    public function viewAny(User $user): bool
    {
        return $this->hasAnySchoolRole($user, 'headteacher');
    }

    public function view(User $user, Model $record): bool
    {
        return $this->managesSchoolRecord($user, $record);
    }

    public function create(User $user): bool
    {
        return $this->hasAnySchoolRole($user, 'headteacher');
    }

    public function update(User $user, Model $record): bool
    {
        return $this->managesSchoolRecord($user, $record);
    }

    public function delete(User $user, Model $record): bool
    {
        return $this->managesSchoolRecord($user, $record);
    }
}
