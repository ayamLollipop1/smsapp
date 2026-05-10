<?php

namespace App\Filament\App\Resources\AssessmentRules\Schemas;

use App\Models\AssessmentRule;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AssessmentRuleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Rule Details')
                    ->schema([
                        Grid::make(2)->schema([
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
                                ->required(),
                            TextInput::make('continuous_assessment_weight')
                                ->label('Continuous assessment final weight (%)')
                                ->numeric()
                                ->minValue(1)
                                ->maxValue(100)
                                ->default(50)
                                ->required(),
                            TextInput::make('exam_weight')
                                ->label('Exam final weight (%)')
                                ->numeric()
                                ->minValue(1)
                                ->maxValue(100)
                                ->default(50)
                                ->required(),
                            Toggle::make('is_active')
                                ->label('Active')
                                ->default(true),
                        ]),
                    ]),
                Section::make('Continuous Assessment Components')
                    ->description('These component weights must total 100%. The system then applies the continuous assessment final weight.')
                    ->schema([
                        Repeater::make('components')
                            ->label('Components')
                            ->schema([
                                Hidden::make('key'),
                                TextInput::make('label')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('max_score')
                                    ->label('Max score')
                                    ->numeric()
                                    ->minValue(1)
                                    ->default(100)
                                    ->required(),
                                TextInput::make('weight')
                                    ->label('Component weight (%)')
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(100)
                                    ->required(),
                            ])
                            ->default(AssessmentRule::defaultComponents())
                            ->columns(3)
                            ->minItems(1)
                            ->reorderable()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
