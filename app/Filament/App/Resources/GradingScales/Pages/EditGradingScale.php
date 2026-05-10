<?php

namespace App\Filament\App\Resources\GradingScales\Pages;

use App\Filament\App\Resources\GradingScales\GradingScaleResource;
use App\Filament\Concerns\AssignsCurrentSchool;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditGradingScale extends EditRecord
{
    use AssignsCurrentSchool;

    protected static string $resource = GradingScaleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
