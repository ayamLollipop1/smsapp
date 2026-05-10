<?php

namespace App\Filament\App\Resources\Teachers\Tables;

class TeachersTable extends \App\Filament\Resources\Teachers\Tables\TeachersTable
{
    protected static function hasSchoolFilter(): bool
    {
        return false;
    }
}
