<?php

namespace App\Filament\App\Resources\Teachers\Pages;

use App\Filament\App\Resources\Teachers\TeacherResource;
use App\Filament\Concerns\AssignsCurrentSchool;
use App\Filament\Concerns\AttachesTeacherSchoolRole;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditTeacher extends EditRecord
{
    use AssignsCurrentSchool;
    use AttachesTeacherSchoolRole;

    protected static string $resource = TeacherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
