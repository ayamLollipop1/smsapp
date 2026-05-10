<?php

namespace App\Filament\Resources\Students\Schemas;

use App\Support\PanelSchool;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Basic Information')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('school_id')
                                ->relationship('school', 'name')
                                ->searchable()
                                ->preload()
                                ->visible(fn (): bool => PanelSchool::isOwnerPanel())
                                ->required(fn (): bool => PanelSchool::isOwnerPanel()),
                            TextInput::make('admission_number')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('unique_code')
                                ->required()
                                ->rules(['different:admission_number'])
                                ->maxLength(255),
                            TextInput::make('first_name')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('last_name')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('other_names')
                                ->maxLength(255),
                            Select::make('gender')
                                ->options([
                                    'male' => 'Male',
                                    'female' => 'Female',
                                ])
                                ->required(),
                            DatePicker::make('date_of_birth'),
                            Select::make('status')
                                ->options([
                                    'active' => 'Active',
                                    'completed' => 'Completed',
                                    'promoted' => 'Promoted',
                                    'withdrawn' => 'Withdrawn',
                                ])
                                ->default('active')
                                ->required(),
                        ]),
                    ]),
            ]);
    }
}
