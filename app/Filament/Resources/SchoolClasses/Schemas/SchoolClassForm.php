<?php

namespace App\Filament\Resources\SchoolClasses\Schemas;

use App\Support\PanelSchool;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SchoolClassForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Class Details')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('school_id')
                                ->relationship('school', 'name')
                                ->searchable()
                                ->preload()
                                ->visible(fn (): bool => PanelSchool::isOwnerPanel())
                                ->required(fn (): bool => PanelSchool::isOwnerPanel()),
                            TextInput::make('name')
                                ->required()
                                ->maxLength(255),
                            Select::make('class_level')
                                ->label('Class level')
                                ->options([
                                    'lower_primary' => 'Lower primary',
                                    'upper_primary' => 'Upper primary',
                                    'jhs' => 'JHS',
                                ])
                                ->default('lower_primary')
                                ->required(),
                            TextInput::make('level_order')
                                ->numeric()
                                ->required(),
                            Select::make('status')
                                ->options([
                                    'active' => 'Active',
                                    'inactive' => 'Inactive',
                                ])
                                ->default('active')
                                ->required(),
                        ]),
                    ]),
            ]);
    }
}
