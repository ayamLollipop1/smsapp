<?php

namespace App\Filament\App\Resources\AssessmentRules\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AssessmentRuleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Rule Details')
                    ->schema([
                        Grid::make(2)->schema([
                            TextEntry::make('name'),
                            TextEntry::make('class_level')
                                ->label('Class level')
                                ->badge()
                                ->formatStateUsing(fn (string $state): string => match ($state) {
                                    'lower_primary' => 'Lower primary',
                                    'upper_primary' => 'Upper primary',
                                    'jhs' => 'JHS',
                                    default => $state,
                                }),
                            TextEntry::make('continuous_assessment_weight')->suffix('%'),
                            TextEntry::make('exam_weight')->suffix('%'),
                            IconEntry::make('is_active')->boolean(),
                            TextEntry::make('components')
                                ->formatStateUsing(fn (?array $state): string => collect($state ?? [])
                                    ->map(fn (array $component): string => "{$component['label']} ({$component['weight']}%)")
                                    ->implode(', '))
                                ->columnSpanFull(),
                        ]),
                    ]),
            ]);
    }
}
