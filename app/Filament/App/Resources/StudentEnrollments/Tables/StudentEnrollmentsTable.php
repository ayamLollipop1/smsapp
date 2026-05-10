<?php

namespace App\Filament\App\Resources\StudentEnrollments\Tables;

use App\Support\PanelSchool;
use Closure;
use Illuminate\Database\Eloquent\Builder;

class StudentEnrollmentsTable extends \App\Filament\Resources\StudentEnrollments\Tables\StudentEnrollmentsTable
{
    protected static function hasSchoolFilter(): bool
    {
        return false;
    }

    protected static function relatedSchoolRecordQuery(): ?Closure
    {
        return fn (Builder $query): Builder => PanelSchool::scopeToCurrentSchools($query);
    }
}
