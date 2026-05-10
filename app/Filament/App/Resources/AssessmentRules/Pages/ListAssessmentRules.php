<?php

namespace App\Filament\App\Resources\AssessmentRules\Pages;

use App\Filament\App\Resources\AssessmentRules\AssessmentRuleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAssessmentRules extends ListRecords
{
    protected static string $resource = AssessmentRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
