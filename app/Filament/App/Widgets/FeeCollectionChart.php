<?php

namespace App\Filament\App\Widgets;

use App\Models\AcademicYear;
use App\Models\Fee;
use App\Models\Term;
use App\Support\PanelSchool;
use Filament\Widgets\ChartWidget;
use Illuminate\Database\Eloquent\Builder;

class FeeCollectionChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Fees Collected vs Outstanding';

    protected ?string $description = 'Fee status for the current academic year and term.';

    protected ?string $maxHeight = '320px';

    protected function getData(): array
    {
        $academicYear = $this->currentAcademicYear();
        $term = $this->currentTerm($academicYear);

        if ($academicYear === null || $term === null) {
            return [
                'datasets' => [
                    [
                        'label' => 'Fees',
                        'data' => [0, 0],
                    ],
                ],
                'labels' => ['Collected', 'Outstanding'],
            ];
        }

        $feeQuery = PanelSchool::scopeToCurrentSchools(Fee::query())
            ->whereHas('studentEnrollment', function (Builder $query) use ($academicYear, $term): void {
                $query
                    ->where('academic_year_id', $academicYear->id)
                    ->where('term_id', $term->id);
            });

        $collected = (float) (clone $feeQuery)->sum('paid_amount');
        $outstanding = (float) (clone $feeQuery)->sum('balance');

        return [
            'datasets' => [
                [
                    'label' => 'Fees',
                    'data' => [$collected, $outstanding],
                    'backgroundColor' => [
                        '#059669',
                        '#f59e0b',
                    ],
                ],
            ],
            'labels' => ['Collected', 'Outstanding'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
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
}
