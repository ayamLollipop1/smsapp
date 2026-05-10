<?php

namespace App\Filament\App\Resources\AcademicYears\Tables;

class AcademicYearsTable extends \App\Filament\Resources\AcademicYears\Tables\AcademicYearsTable
{
    protected static function hasSchoolFilter(): bool
    {
        return false;
    }
}
