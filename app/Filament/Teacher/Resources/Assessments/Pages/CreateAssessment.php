<?php

namespace App\Filament\Teacher\Resources\Assessments\Pages;

use App\Filament\Concerns\AssignsCurrentSchool;
use App\Filament\Teacher\Resources\Assessments\AssessmentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAssessment extends CreateRecord
{
    use AssignsCurrentSchool;

    protected static string $resource = AssessmentResource::class;
}
