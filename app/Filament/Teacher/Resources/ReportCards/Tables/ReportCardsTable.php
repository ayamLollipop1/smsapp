<?php

namespace App\Filament\Teacher\Resources\ReportCards\Tables;

class ReportCardsTable extends \App\Filament\Resources\ReportCards\Tables\ReportCardsTable
{
    protected static function hasSchoolFilter(): bool
    {
        return false;
    }
}
