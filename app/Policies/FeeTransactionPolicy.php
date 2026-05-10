<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class FeeTransactionPolicy extends HeadteacherManagedSchoolRecordPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->is_owner && in_array($ability, ['viewAny', 'view'], true)) {
            return true;
        }

        return null;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Model $record): bool
    {
        return false;
    }

    public function delete(User $user, Model $record): bool
    {
        return false;
    }
}
