<?php

namespace App\Filament\Resources\SchoolUsers\Pages;

use App\Filament\Resources\SchoolUsers\SchoolUserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSchoolUsers extends ListRecords
{
    protected static string $resource = SchoolUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
