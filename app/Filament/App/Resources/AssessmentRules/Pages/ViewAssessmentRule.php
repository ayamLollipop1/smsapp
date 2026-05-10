<?php

namespace App\Filament\App\Resources\AssessmentRules\Pages;

use App\Filament\App\Resources\AssessmentRules\AssessmentRuleResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAssessmentRule extends ViewRecord
{
    protected static string $resource = AssessmentRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
