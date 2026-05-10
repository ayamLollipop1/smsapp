<?php

namespace App\Filament\Resources\TeacherAssignments\Schemas;

use App\Models\SchoolClass;
use App\Support\PanelSchool;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class TeacherAssignmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Assignment Details')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('school_id')
                                ->relationship('school', 'name')
                                ->searchable()
                                ->preload()
                                ->visible(fn (): bool => PanelSchool::isOwnerPanel())
                                ->required(fn (): bool => PanelSchool::isOwnerPanel()),
                            Select::make('teacher_id')
                                ->relationship('teacher', 'last_name', fn ($query) => PanelSchool::scopeToCurrentSchools($query))
                                ->searchable()
                                ->preload()
                                ->required(),
                            Select::make('school_class_id')
                                ->relationship('schoolClass', 'name', fn ($query) => PanelSchool::scopeToCurrentSchools($query))
                                ->searchable()
                                ->preload()
                                ->live()
                                ->required(),
                            Select::make('assignment_type')
                                ->label('Assignment type')
                                ->options([
                                    'class_teacher' => 'Class teacher',
                                    'subject_teacher' => 'Subject teacher',
                                ])
                                ->default('subject_teacher')
                                ->live()
                                ->required(),
                            Select::make('subject_id')
                                ->relationship(
                                    'subject',
                                    'name',
                                    function ($query, Get $get) {
                                        $query = PanelSchool::scopeToCurrentSchools($query);
                                        $schoolClass = SchoolClass::query()->find($get('school_class_id'));

                                        if ($schoolClass === null) {
                                            return $query;
                                        }

                                        return $query->whereIn(
                                            'applicable_level',
                                            $schoolClass->isJhs()
                                                ? ['jhs', 'both']
                                                : ['primary', 'both'],
                                        );
                                    }
                                )
                                ->searchable()
                                ->preload()
                                ->visible(fn (Get $get): bool => $get('assignment_type') === 'subject_teacher')
                                ->required(fn (Get $get): bool => $get('assignment_type') === 'subject_teacher'),
                            Select::make('academic_year_id')
                                ->relationship('academicYear', 'name', fn ($query) => PanelSchool::scopeToCurrentSchools($query))
                                ->searchable()
                                ->preload()
                                ->required(),
                        ]),
                    ]),
            ]);
    }
}
