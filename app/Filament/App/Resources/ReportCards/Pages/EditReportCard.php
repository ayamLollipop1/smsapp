<?php

namespace App\Filament\App\Resources\ReportCards\Pages;

use App\Filament\App\Resources\ReportCards\ReportCardResource;
use App\Filament\Concerns\AssignsCurrentSchool;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditReportCard extends EditRecord
{
    use AssignsCurrentSchool;

    protected static string $resource = ReportCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
