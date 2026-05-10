<?php

namespace App\Filament\App\Widgets;

use App\Models\AcademicYear;
use App\Models\StudentEnrollment;
use App\Models\Term;
use App\Support\PanelSchool;
use Filament\Widgets\ChartWidget;
use Illuminate\Database\Eloquent\Builder;

class StudentsByClassChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Students by Class';

    protected ?string $description = 'Active enrollments for the current academic year and term.';

    protected ?string $maxHeight = '320px';

    protected function getData(): array
    {
        $academicYear = $this->currentAcademicYear();
        $term = $this->currentTerm($academicYear);

        if ($academicYear === null || $term === null) {
            return [
                'datasets' => [
                    [
                        'label' => 'Students',
                        'data' => [],
                    ],
                ],
                'labels' => [],
            ];
        }

        $enrollments = PanelSchool::scopeToCurrentSchools(StudentEnrollment::query())
            ->with('schoolClass')
            ->where('student_enrollments.status', 'active')
            ->where('student_enrollments.academic_year_id', $academicYear->id)
            ->where('student_enrollments.term_id', $term->id)
            ->get()
            ->groupBy('school_class_id')
            ->map(fn ($classEnrollments): array => [
                'name' => $classEnrollments->first()->schoolClass?->name ?? 'Unknown class',
                'level_order' => $classEnrollments->first()->schoolClass?->level_order ?? 999,
                'total' => $classEnrollments->count(),
            ])
            ->sortBy('level_order')
            ->values();

        return [
            'datasets' => [
                [
                    'label' => 'Students',
                    'data' => $enrollments->pluck('total')->all(),
                    'backgroundColor' => $this->chartColors($enrollments->count()),
                ],
            ],
            'labels' => $enrollments->pluck('name')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'pie';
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

    /**
     * @return array<int, string>
     */
    private function chartColors(int $count): array
    {
        if ($count <= 0) {
            return [];
        }

        $palette = [
            '#2563eb',
            '#4f46e5',
            '#059669',
            '#0891b2',
            '#f59e0b',
            '#dc2626',
            '#7c3aed',
            '#16a34a',
        ];

        return collect(range(0, max(0, $count - 1)))
            ->map(fn (int $index): string => $palette[$index % count($palette)])
            ->all();
    }
}
