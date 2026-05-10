<?php

namespace App\Filament\Teacher\Resources\StudentEnrollments\Pages;

use App\Filament\Teacher\Resources\StudentEnrollments\StudentEnrollmentResource;
use Filament\Resources\Pages\ViewRecord;

class ViewStudentEnrollment extends ViewRecord
{
    protected static string $resource = StudentEnrollmentResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
