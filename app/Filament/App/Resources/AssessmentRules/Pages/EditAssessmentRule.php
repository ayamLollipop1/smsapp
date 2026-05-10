<?php

namespace App\Filament\App\Resources\AssessmentRules\Pages;

use App\Filament\App\Resources\AssessmentRules\AssessmentRuleResource;
use App\Filament\Concerns\AssignsCurrentSchool;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAssessmentRule extends EditRecord
{
    use AssignsCurrentSchool;

    protected static string $resource = AssessmentRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
