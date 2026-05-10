<?php

namespace App\Filament\Resources\Terms\Schemas;

use App\Support\PanelSchool;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TermForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Term Details')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('school_id')
                                ->relationship('school', 'name')
                                ->searchable()
                                ->preload()
                                ->visible(fn (): bool => PanelSchool::isOwnerPanel())
                                ->required(fn (): bool => PanelSchool::isOwnerPanel()),
                            Select::make('academic_year_id')
                                ->relationship('academicYear', 'name', fn ($query) => PanelSchool::scopeToCurrentSchools($query))
                                ->searchable()
                                ->preload()
                                ->required(),
                            Select::make('name')
                                ->options([
                                    'Term 1' => 'Term 1',
                                    'Term 2' => 'Term 2',
                                    'Term 3' => 'Term 3',
                                ])
                                ->required(),
                            TextInput::make('sequence')
                                ->numeric()
                                ->minValue(1)
                                ->maxValue(3)
                                ->required(),
                            DatePicker::make('starts_on'),
                            DatePicker::make('ends_on'),
                            Toggle::make('is_active')
                                ->required(),
                        ]),
                    ]),
            ]);
    }
}
