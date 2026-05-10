<?php

namespace App\Filament\Teacher\Resources\Assessments\Tables;

class AssessmentsTable extends \App\Filament\Resources\Assessments\Tables\AssessmentsTable
{
    protected static function hasSchoolFilter(): bool
    {
        return false;
    }
}
