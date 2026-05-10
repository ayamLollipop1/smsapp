<?php

namespace App\Filament\App\Resources\ReportCards\Pages;

use App\Filament\App\Resources\ReportCards\ReportCardResource;
use Filament\Resources\Pages\ListRecords;

class ListReportCards extends ListRecords
{
    protected static string $resource = ReportCardResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
