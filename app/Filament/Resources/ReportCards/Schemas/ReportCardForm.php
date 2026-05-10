<?php

namespace App\Filament\Resources\ReportCards\Schemas;

use App\Support\PanelSchool;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ReportCardForm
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
                                ->relationship('studentEnrollment', 'id', fn ($query) => PanelSchool::scopeToCurrentSchools($query))
                                ->searchable()
                                ->preload()
                                ->required(),
                            TextInput::make('position')
                                ->numeric(),
                            Select::make('status')
                                ->options([
                                    'draft' => 'Draft',
                                    'approved' => 'Approved',
                                    'published' => 'Published',
                                ])
                                ->default('draft')
                                ->required(),
                        ]),
                    ]),
                Section::make('Summary')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('total_score')
                                ->numeric()
                                ->required(),
                            TextInput::make('average_score')
                                ->numeric()
                                ->required(),
                            TextInput::make('attendance_total')
                                ->numeric(),
                            TextInput::make('attendance_present')
                                ->numeric(),
                            DatePicker::make('next_term_begins'),
                            Textarea::make('teacher_remark')
                                ->columnSpanFull(),
                            Textarea::make('headteacher_remark')
                                ->columnSpanFull(),
                        ]),
                    ]),
            ]);
    }
}
