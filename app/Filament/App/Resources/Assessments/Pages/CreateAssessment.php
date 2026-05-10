<?php

namespace App\Filament\App\Resources\Assessments\Pages;

use App\Filament\App\Resources\Assessments\AssessmentResource;
use App\Filament\Concerns\AssignsCurrentSchool;
use Filament\Resources\Pages\CreateRecord;

class CreateAssessment extends CreateRecord
{
    use AssignsCurrentSchool;

    protected static string $resource = AssessmentResource::class;
}
