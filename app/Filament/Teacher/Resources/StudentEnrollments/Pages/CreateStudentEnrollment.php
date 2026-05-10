<?php

namespace App\Filament\Teacher\Resources\StudentEnrollments\Pages;

use App\Filament\Teacher\Resources\StudentEnrollments\StudentEnrollmentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStudentEnrollment extends CreateRecord
{
    protected static string $resource = StudentEnrollmentResource::class;
}
