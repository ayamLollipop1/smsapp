<?php

namespace App\Filament\App\Resources\AssessmentRules\Pages;

use App\Filament\App\Resources\AssessmentRules\AssessmentRuleResource;
use App\Filament\Concerns\AssignsCurrentSchool;
use Filament\Resources\Pages\CreateRecord;

class CreateAssessmentRule extends CreateRecord
{
    use AssignsCurrentSchool;

    protected static string $resource = AssessmentRuleResource::class;
}
