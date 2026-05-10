<?php

namespace App\Filament\App\Resources\SchoolClasses\Tables;

class SchoolClassesTable extends \App\Filament\Resources\SchoolClasses\Tables\SchoolClassesTable
{
    protected static function hasSchoolFilter(): bool
    {
        return false;
    }
}
