<?php

namespace App\Filament\Resources\SchoolUsers\Pages;

use App\Filament\Resources\SchoolUsers\SchoolUserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSchoolUser extends EditRecord
{
    protected static string $resource = SchoolUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
