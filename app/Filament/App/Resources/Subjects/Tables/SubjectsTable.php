<?php

namespace App\Filament\App\Resources\Subjects\Tables;

class SubjectsTable extends \App\Filament\Resources\Subjects\Tables\SubjectsTable
{
    protected static function hasSchoolFilter(): bool
    {
        return false;
    }
}
