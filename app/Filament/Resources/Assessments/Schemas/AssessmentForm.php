<?php

namespace App\Filament\Resources\Assessments\Schemas;

use App\Models\AssessmentRule;
use App\Models\StudentEnrollment;
use App\Support\PanelSchool;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class AssessmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Academic Details')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('school_id')
                                ->relationship('school', 'name')
                                ->searchable()
                                ->preload()
                                ->visible(fn (): bool => PanelSchool::isOwnerPanel())
                                ->required(fn (): bool => PanelSchool::isOwnerPanel()),
                            Select::make('student_enrollment_id')
                                ->options(fn (): array => PanelSchool::scopeStudentEnrollmentsForCurrentPanel(
                                    StudentEnrollment::query()
                                        ->with(['student', 'schoolClass', 'academicYear', 'term'])
                                )
                                    ->limit(50)
                                    ->get()
                                    ->mapWithKeys(fn (StudentEnrollment $record): array => [$record->id => $record->display_name])
                                    ->all())
                                ->getSearchResultsUsing(fn (?string $search): array => PanelSchool::scopeStudentEnrollmentsForCurrentPanel(
                                    StudentEnrollment::query()
                                        ->with(['student', 'schoolClass', 'academicYear', 'term'])
                                        ->whereHas('student', function ($query) use ($search): void {
                                            $query
                                                ->where('admission_number', 'like', "%{$search}%")
                                                ->orWhere('first_name', 'like', "%{$search}%")
                                                ->orWhere('last_name', 'like', "%{$search}%")
                                                ->orWhere('other_names', 'like', "%{$search}%");
                                        })
                                )
                                    ->limit(50)
                                    ->get()
                                    ->mapWithKeys(fn (StudentEnrollment $record): array => [$record->id => $record->display_name])
                                    ->all())
                                ->getOptionLabelUsing(fn ($value): ?string => StudentEnrollment::query()
                                    ->with(['student', 'schoolClass', 'academicYear', 'term'])
                                    ->find($value)
                                    ?->display_name)
                                ->searchable()
                                ->preload()
                                ->afterStateUpdated(function (Set $set, ?int $state): void {
                                    $set('continuous_assessment_scores', self::scoreRowsForEnrollment($state));
                                })
                                ->live()
                                ->required(),
                            Select::make('subject_id')
                                ->relationship(
                                    'subject',
                                    'name',
                                    function ($query, Get $get) {
                                        $query = PanelSchool::scopeToCurrentSchools($query);
                                        $studentEnrollment = StudentEnrollment::query()
                                            ->with('schoolClass')
                                            ->find($get('student_enrollment_id'));

                                        return PanelSchool::scopeSubjectsForEnrollmentForCurrentPanel($query, $studentEnrollment);
                                    }
                                )
                                ->searchable()
                                ->preload()
                                ->required(),
                        ]),
                    ]),
                Section::make('Scores')
                    ->schema([
                        Repeater::make('continuous_assessment_scores')
                            ->label('Continuous assessment')
                            ->schema([
                                Hidden::make('key'),
                                Hidden::make('label'),
                                Hidden::make('max_score'),
                                Hidden::make('weight'),
                                Placeholder::make('display_label')
                                    ->label('Component')
                                    ->content(fn (Get $get): string => "{$get('label')} ({$get('weight')}%)"),
                                TextInput::make('mark')
                                    ->label('Mark')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(fn (Get $get): float => (float) ($get('max_score') ?? 100))
                                    ->required(),
                            ])
                            ->columns(2)
                            ->default([])
                            ->addable(false)
                            ->deletable(false)
                            ->reorderable(false)
                            ->columnSpanFull(),
                        Grid::make(2)->schema([
                            TextInput::make('exam_raw_score')
                                ->label('Exam mark')
                                ->numeric()
                                ->minValue(0)
                                ->maxValue(100)
                                ->required(),
                            TextInput::make('final_score')
                                ->label('Final score')
                                ->numeric()
                                ->disabled()
                                ->dehydrated(false),
                            TextInput::make('grade')
                                ->disabled()
                                ->dehydrated(false)
                                ->maxLength(255),
                            Textarea::make('remark')
                                ->columnSpanFull(),
                        ]),
                    ]),
            ]);
    }

    /**
     * @return array<int, array{key: string, label: string, max_score: float|int, weight: float|int, mark: int}>
     */
    private static function scoreRowsForEnrollment(?int $studentEnrollmentId): array
    {
        $studentEnrollment = StudentEnrollment::query()
            ->with('schoolClass')
            ->find($studentEnrollmentId);

        if (! $studentEnrollment) {
            return [];
        }

        return collect(AssessmentRule::forEnrollment($studentEnrollment)->components)
            ->map(fn (array $component): array => [
                'key' => $component['key'],
                'label' => $component['label'],
                'max_score' => $component['max_score'],
                'weight' => $component['weight'],
                'mark' => 0,
            ])
            ->all();
    }
}
