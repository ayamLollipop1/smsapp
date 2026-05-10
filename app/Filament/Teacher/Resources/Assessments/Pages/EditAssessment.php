<?php

namespace App\Filament\Teacher\Resources\Assessments\Pages;

use App\Filament\Concerns\AssignsCurrentSchool;
use App\Filament\Teacher\Resources\Assessments\AssessmentResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAssessment extends EditRecord
{
    use AssignsCurrentSchool;

    protected static string $resource = AssessmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
