<?php

namespace App\Filament\Widgets;

use App\Models\School;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Collection;

class TeachersBySchoolChart extends ChartWidget
{
    protected static ?int $sort = -8;

    protected ?string $heading = 'Teachers by School';

    protected ?string $description = 'Teacher profile distribution across schools.';

    protected ?string $maxHeight = '320px';

    protected function getData(): array
    {
        $schools = School::query()
            ->withCount('teachers')
            ->orderBy('name')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Teachers',
                    'data' => $schools->pluck('teachers_count')->map(fn (mixed $count): int => (int) $count)->all(),
                    'backgroundColor' => $this->chartColors($schools),
                ],
            ],
            'labels' => $schools->pluck('name')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    /**
     * @param  Collection<int, School>  $schools
     * @return array<int, string>
     */
    private function chartColors(Collection $schools): array
    {
        if ($schools->isEmpty()) {
            return [];
        }

        $palette = [
            '#059669',
            '#2563eb',
            '#4f46e5',
            '#0891b2',
            '#f59e0b',
            '#dc2626',
            '#7c3aed',
            '#16a34a',
        ];

        return $schools
            ->keys()
            ->map(fn (int $index): string => $palette[$index % count($palette)])
            ->all();
    }
}
