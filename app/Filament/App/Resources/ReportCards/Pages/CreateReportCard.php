<?php

namespace App\Filament\App\Resources\ReportCards\Pages;

use App\Filament\App\Resources\ReportCards\ReportCardResource;
use App\Filament\Concerns\AssignsCurrentSchool;
use Filament\Resources\Pages\CreateRecord;

class CreateReportCard extends CreateRecord
{
    use AssignsCurrentSchool;

    protected static string $resource = ReportCardResource::class;
}
