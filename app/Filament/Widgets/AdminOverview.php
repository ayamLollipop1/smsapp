<?php

namespace App\Filament\Widgets;

use App\Models\AcademicYear;
use App\Models\Student;
use App\Models\Teacher;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminOverview extends StatsOverviewWidget
{
    protected static ?int $sort = -10;

    protected ?string $heading = 'Platform Overview';

    protected ?string $description = 'Summary across all schools.';

    protected function getStats(): array
    {
        return [
            Stat::make('Total Students', Student::query()->count())
                ->description('Registered students across all schools')
                ->descriptionColor('success')
                ->icon(Heroicon::OutlinedIdentification)
                ->color('success'),

            Stat::make('Total Teachers', Teacher::query()->count())
                ->description('Teacher profiles across all schools')
                ->descriptionColor('warning')
                ->icon(Heroicon::OutlinedUserGroup)
                ->color('warning'),

            Stat::make('Active Academic Year', AcademicYear::query()->where('is_active', true)->count())
                ->description('Active academic year records across schools')
                ->descriptionColor('info')
                ->icon(Heroicon::OutlinedCalendarDays)
                ->color('info'),
        ];
    }
}
