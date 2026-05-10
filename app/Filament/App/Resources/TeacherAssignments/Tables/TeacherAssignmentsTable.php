<?php

namespace App\Filament\App\Resources\TeacherAssignments\Tables;

class TeacherAssignmentsTable extends \App\Filament\Resources\TeacherAssignments\Tables\TeacherAssignmentsTable
{
    protected static function hasSchoolFilter(): bool
    {
        return false;
    }
}
