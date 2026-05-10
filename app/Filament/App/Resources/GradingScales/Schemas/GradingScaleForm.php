<?php

namespace App\Filament\App\Resources\GradingScales\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GradingScaleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Grade Range')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('class_level')
                                ->label('Class level')
                                ->options([
                                    'lower_primary' => 'Lower primary',
                                    'upper_primary' => 'Upper primary',
                                    'jhs' => 'JHS',
                                ])
                                ->required(),
                            TextInput::make('grade')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('min_score')
                                ->numeric()
                                ->minValue(0)
                                ->maxValue(100)
                                ->required(),
                            TextInput::make('max_score')
                                ->numeric()
                                ->minValue(0)
                                ->maxValue(100)
                                ->required(),
                            TextInput::make('remark')
                                ->maxLength(255),
                            Toggle::make('is_active')
                                ->default(true),
                        ]),
                    ]),
            ]);
    }
}
