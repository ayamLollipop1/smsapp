<?php

namespace App\Filament\Concerns;

trait AttachesTeacherSchoolRole
{
    protected function afterCreate(): void
    {
        $userId = $this->record->getAttribute('user_id');
        $schoolId = $this->record->getAttribute('school_id');

        if ($userId === null || $schoolId === null) {
            return;
        }

        $this->record->user?->schools()->syncWithoutDetaching([
            $schoolId => ['role' => 'teacher'],
        ]);
    }

    protected function afterSave(): void
    {
        $this->afterCreate();
    }
}
