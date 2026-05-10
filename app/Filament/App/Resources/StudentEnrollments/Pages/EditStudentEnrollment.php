<?php

namespace App\Filament\App\Resources\StudentEnrollments\Pages;

use App\Filament\App\Resources\StudentEnrollments\StudentEnrollmentResource;
use App\Filament\Concerns\AssignsCurrentSchool;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditStudentEnrollment extends EditRecord
{
    use AssignsCurrentSchool;

    protected static string $resource = StudentEnrollmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
