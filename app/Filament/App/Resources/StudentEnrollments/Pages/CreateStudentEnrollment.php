<?php

namespace App\Filament\App\Resources\StudentEnrollments\Pages;

use App\Filament\App\Resources\StudentEnrollments\StudentEnrollmentResource;
use App\Filament\Concerns\AssignsCurrentSchool;
use Filament\Resources\Pages\CreateRecord;

class CreateStudentEnrollment extends CreateRecord
{
    use AssignsCurrentSchool;

    protected static string $resource = StudentEnrollmentResource::class;
}
