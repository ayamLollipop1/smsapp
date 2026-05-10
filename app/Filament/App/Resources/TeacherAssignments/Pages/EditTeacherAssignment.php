<?php

namespace App\Filament\App\Resources\TeacherAssignments\Pages;

use App\Filament\App\Resources\TeacherAssignments\TeacherAssignmentResource;
use App\Filament\Concerns\AssignsCurrentSchool;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditTeacherAssignment extends EditRecord
{
    use AssignsCurrentSchool;

    protected static string $resource = TeacherAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
