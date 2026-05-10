<?php

namespace App\Filament\Concerns;

use App\Support\PanelSchool;
use Illuminate\Database\Eloquent\Builder;

trait ScopesToUserSchools
{
    public static function getEloquentQuery(): Builder
    {
        return PanelSchool::scopeToCurrentSchools(parent::getEloquentQuery());
    }
}
