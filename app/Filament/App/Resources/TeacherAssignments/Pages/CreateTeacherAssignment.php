<?php

namespace App\Filament\App\Resources\TeacherAssignments\Pages;

use App\Filament\App\Resources\TeacherAssignments\TeacherAssignmentResource;
use App\Filament\Concerns\AssignsCurrentSchool;
use Filament\Resources\Pages\CreateRecord;

class CreateTeacherAssignment extends CreateRecord
{
    use AssignsCurrentSchool;

    protected static string $resource = TeacherAssignmentResource::class;
}
