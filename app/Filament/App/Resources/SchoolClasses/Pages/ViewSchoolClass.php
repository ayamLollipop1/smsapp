<?php

namespace App\Filament\App\Resources\SchoolClasses\Pages;

use App\Filament\App\Resources\SchoolClasses\SchoolClassResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSchoolClass extends ViewRecord
{
    protected static string $resource = SchoolClassResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
