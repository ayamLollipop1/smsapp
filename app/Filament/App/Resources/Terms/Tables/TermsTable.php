<?php

namespace App\Filament\App\Resources\Terms\Tables;

class TermsTable extends \App\Filament\Resources\Terms\Tables\TermsTable
{
    protected static function hasSchoolFilter(): bool
    {
        return false;
    }
}
