<?php

namespace App\Filament\App\Resources\StudentEnrollments\Pages;

use App\Filament\App\Resources\StudentEnrollments\StudentEnrollmentResource;
use App\Filament\Resources\StudentEnrollments\Actions\StudentEnrollmentMovementActions;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewStudentEnrollment extends ViewRecord
{
    protected static string $resource = StudentEnrollmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            StudentEnrollmentMovementActions::moveToNextTerm(),
            StudentEnrollmentMovementActions::promote(),
            EditAction::make(),
        ];
    }
}
