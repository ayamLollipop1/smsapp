<?php

namespace App\Filament\App\Resources\GradingScales\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GradingScaleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Grade Range')
                    ->schema([
                        Grid::make(2)->schema([
                            TextEntry::make('class_level')
                                ->label('Class level')
                                ->badge()
                                ->formatStateUsing(fn (string $state): string => match ($state) {
                                    'lower_primary' => 'Lower primary',
                                    'upper_primary' => 'Upper primary',
                                    'jhs' => 'JHS',
                                    default => $state,
                                }),
                            TextEntry::make('grade')->badge(),
                            TextEntry::make('min_score')->numeric(2),
                            TextEntry::make('max_score')->numeric(2),
                            TextEntry::make('remark'),
                            IconEntry::make('is_active')->boolean(),
                        ]),
                    ]),
            ]);
    }
}
