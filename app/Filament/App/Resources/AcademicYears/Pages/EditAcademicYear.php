<?php

namespace App\Filament\App\Resources\AcademicYears\Pages;

use App\Filament\App\Resources\AcademicYears\AcademicYearResource;
use App\Filament\Concerns\AssignsCurrentSchool;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAcademicYear extends EditRecord
{
    use AssignsCurrentSchool;

    protected static string $resource = AcademicYearResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
