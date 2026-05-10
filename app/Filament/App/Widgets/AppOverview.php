<?php

namespace App\Filament\App\Widgets;

use App\Models\AcademicYear;
use App\Models\StudentEnrollment;
use App\Models\Teacher;
use App\Models\Term;
use App\Support\PanelSchool;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class AppOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = 'School Overview';

    protected ?string $description = 'Current academic status for your school.';

    protected function getStats(): array
    {
        $academicYear = $this->currentAcademicYear();
        $term = $this->currentTerm($academicYear);
        $termProgress = $this->termProgress($term);

        return [
            Stat::make('Current Academic Year', $this->academicPeriodLabel($academicYear, $term))
                ->description($this->academicPeriodDescription($term))
                ->descriptionColor('gray')
                ->icon(Heroicon::OutlinedCalendarDays)
                ->color('info'),

            Stat::make('Active Enrollments', PanelSchool::scopeToCurrentSchools(StudentEnrollment::query())->where('status', 'active')->count())
                ->description('Students currently enrolled')
                ->descriptionColor('success')
                ->icon(Heroicon::OutlinedIdentification)
                ->color('success'),

            Stat::make('Term Progress', $termProgress === null ? 'Not scheduled' : "{$termProgress}%")
                ->description($term === null ? 'No current term selected' : $this->termDateRange($term))
                ->descriptionColor($termProgress === null ? 'gray' : 'info')
                ->icon(Heroicon::OutlinedPresentationChartLine)
                ->color($termProgress === null ? 'gray' : 'info'),

            Stat::make('Total Teachers', PanelSchool::scopeToCurrentSchools(Teacher::query())->count())
                ->description('Teacher profiles in this school')
                ->descriptionColor('warning')
                ->icon(Heroicon::OutlinedUserGroup)
                ->color('warning'),
        ];
    }

    private function currentAcademicYear(): ?AcademicYear
    {
        return PanelSchool::scopeToCurrentSchools(AcademicYear::query())
            ->where('is_active', true)
            ->latest('starts_on')
            ->first();
    }

    private function currentTerm(?AcademicYear $academicYear): ?Term
    {
        return PanelSchool::scopeToCurrentSchools(Term::query())
            ->when($academicYear, fn (Builder $query): Builder => $query->where('academic_year_id', $academicYear->id))
            ->where('is_active', true)
            ->latest('starts_on')
            ->first();
    }

    private function academicPeriodLabel(?AcademicYear $academicYear, ?Term $term): string
    {
        return $academicYear?->name ?? 'No active year';
    }

    private function academicPeriodDescription(?Term $term): string
    {
        if ($term === null) {
            return 'Set an active academic year and term';
        }

        return "Term {$term->sequence}";
    }

    private function termProgress(?Term $term): ?int
    {
        if ($term?->starts_on === null || $term->ends_on === null) {
            return null;
        }

        $startsOn = $term->starts_on->copy()->startOfDay();
        $endsOn = $term->ends_on->copy()->startOfDay();
        $today = Carbon::today();

        if ($endsOn->lessThanOrEqualTo($startsOn)) {
            return null;
        }

        if ($today->lessThanOrEqualTo($startsOn)) {
            return 0;
        }

        if ($today->greaterThanOrEqualTo($endsOn)) {
            return 100;
        }

        $totalDays = max(1, (int) $startsOn->diffInDays($endsOn));
        $elapsedDays = max(0, (int) $startsOn->diffInDays($today));

        return min(100, (int) round(($elapsedDays / $totalDays) * 100));
    }

    private function termDateRange(?Term $term): string
    {
        if ($term?->starts_on === null || $term->ends_on === null) {
            return 'No term dates configured';
        }

        return $term->starts_on->format('M j, Y').' - '.$term->ends_on->format('M j, Y');
    }
}
