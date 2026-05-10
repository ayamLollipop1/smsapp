<?php

namespace App\Filament\Resources\StudentEnrollments\Schemas;

use App\Models\Term;
use App\Support\PanelSchool;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class StudentEnrollmentForm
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
                            Select::make('student_id')
                                ->relationship('student', 'admission_number', fn ($query) => PanelSchool::scopeToCurrentSchools($query))
                                ->searchable()
                                ->preload()
                                ->required(),
                            Select::make('school_class_id')
                                ->relationship('schoolClass', 'name', fn ($query) => PanelSchool::scopeToCurrentSchools($query))
                                ->searchable()
                                ->preload()
                                ->required(),
                            Select::make('academic_year_id')
                                ->relationship('academicYear', 'name', fn ($query) => PanelSchool::scopeToCurrentSchools($query))
                                ->searchable()
                                ->preload()
                                ->live()
                                ->afterStateUpdated(function (Set $set): void {
                                    $set('term_id', null);
                                })
                                ->required(),
                            Select::make('term_id')
                                ->options(fn (Get $get): array => filled($get('academic_year_id'))
                                    ? PanelSchool::scopeToCurrentSchools(
                                        Term::query()->where('academic_year_id', $get('academic_year_id')),
                                    )
                                        ->pluck('name', 'id')
                                        ->all()
                                    : [])
                                ->searchable()
                                ->preload()
                                ->disabled(fn (Get $get): bool => blank($get('academic_year_id')))
                                ->required(),
                            Select::make('promoted_from_enrollment_id')
                                ->relationship('promotedFromEnrollment', 'id', fn ($query) => PanelSchool::scopeToCurrentSchools($query))
                                ->searchable()
                                ->preload(),
                            Select::make('status')
                                ->options([
                                    'active' => 'Active',
                                    'completed' => 'Completed',
                                    'promoted' => 'Promoted',
                                    'withdrawn' => 'Withdrawn',
                                ])
                                ->default('active')
                                ->required(),
                            DatePicker::make('enrolled_on'),
                            DatePicker::make('completed_on'),
                        ]),
                    ]),
            ]);
    }
}
