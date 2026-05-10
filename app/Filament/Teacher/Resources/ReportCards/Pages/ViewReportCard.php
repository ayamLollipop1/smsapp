<?php

namespace App\Filament\Teacher\Resources\ReportCards\Pages;

use App\Filament\Resources\ReportCards\Actions\PrintReportCardAction;
use App\Filament\Teacher\Resources\ReportCards\ReportCardResource;
use Filament\Resources\Pages\ViewRecord;

class ViewReportCard extends ViewRecord
{
    protected static string $resource = ReportCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            PrintReportCardAction::make(),
        ];
    }
}
