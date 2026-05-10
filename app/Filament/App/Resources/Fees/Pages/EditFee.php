<?php

namespace App\Filament\App\Resources\Fees\Pages;

use App\Filament\App\Resources\Fees\FeeResource;
use App\Filament\Concerns\AssignsCurrentSchool;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditFee extends EditRecord
{
    use AssignsCurrentSchool;

    protected static string $resource = FeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
