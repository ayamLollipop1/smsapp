<?php

namespace App\Filament\Concerns;

use App\Support\PanelSchool;
use Illuminate\Database\Eloquent\Model;

trait AssignsCurrentSchool
{
    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['school_id'] = PanelSchool::currentSchoolId() ?? $data['school_id'] ?? null;

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        if ($this->record instanceof Model && $this->record->getAttribute('school_id') !== null) {
            $data['school_id'] = $this->record->getAttribute('school_id');
        }

        return $data;
    }
}
