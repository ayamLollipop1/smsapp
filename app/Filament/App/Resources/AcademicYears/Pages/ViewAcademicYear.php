<?php

namespace App\Filament\App\Resources\AcademicYears\Pages;

use App\Filament\App\Resources\AcademicYears\AcademicYearResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAcademicYear extends ViewRecord
{
    protected static string $resource = AcademicYearResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
