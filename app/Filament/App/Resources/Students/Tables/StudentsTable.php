<?php

namespace App\Filament\App\Resources\Students\Tables;

class StudentsTable extends \App\Filament\Resources\Students\Tables\StudentsTable
{
    protected static function hasSchoolFilter(): bool
    {
        return false;
    }
}
