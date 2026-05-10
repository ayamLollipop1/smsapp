<?php

namespace App\Filament\App\Resources\Subjects\Pages;

use App\Filament\App\Resources\Subjects\SubjectResource;
use App\Filament\Concerns\AssignsCurrentSchool;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditSubject extends EditRecord
{
    use AssignsCurrentSchool;

    protected static string $resource = SubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
