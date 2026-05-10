<?php

namespace App\Filament\App\Resources\ReportCards\Pages;

use App\Filament\App\Resources\ReportCards\ReportCardResource;
use App\Filament\Resources\ReportCards\Actions\PrintReportCardAction;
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
