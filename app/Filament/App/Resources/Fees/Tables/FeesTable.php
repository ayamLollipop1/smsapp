<?php

namespace App\Filament\App\Resources\Fees\Tables;

class FeesTable extends \App\Filament\Resources\Fees\Tables\FeesTable
{
    protected static function hasSchoolFilter(): bool
    {
        return false;
    }
}
