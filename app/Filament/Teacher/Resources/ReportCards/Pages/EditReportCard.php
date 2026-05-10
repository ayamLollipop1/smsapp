<?php

namespace App\Filament\Teacher\Resources\ReportCards\Pages;

use App\Filament\Teacher\Resources\ReportCards\ReportCardResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditReportCard extends EditRecord
{
    protected static string $resource = ReportCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
