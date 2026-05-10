<?php

namespace App\Filament\Concerns;

use Filament\Tables\Filters\SelectFilter;

trait ConfiguresTableSchoolFilter
{
    protected static function hasSchoolFilter(): bool
    {
        return true;
    }

    /**
     * @return array<int, SelectFilter>
     */
    protected static function schoolFilter(): array
    {
        if (! static::hasSchoolFilter()) {
            return [];
        }

        return [
            SelectFilter::make('school')->relationship('school', 'name')->searchable()->preload(),
        ];
    }
}
