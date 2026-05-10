<?php

namespace App\Filament\App\Resources\Terms\Pages;

use App\Filament\App\Resources\Terms\TermResource;
use App\Filament\Concerns\AssignsCurrentSchool;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditTerm extends EditRecord
{
    use AssignsCurrentSchool;

    protected static string $resource = TermResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
