<?php

namespace App\Filament\Resources\SchoolClasses\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SchoolClassInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Class')
                    ->schema([
                        Grid::make(2)->schema([
                            TextEntry::make('name'),
                            TextEntry::make('school.name'),
                            TextEntry::make('class_level')
                                ->label('Level')
                                ->badge()
                                ->formatStateUsing(fn (string $state): string => match ($state) {
                                    'lower_primary' => 'Lower primary',
                                    'upper_primary' => 'Upper primary',
                                    'jhs' => 'JHS',
                                    default => $state,
                                }),
                            TextEntry::make('level_order')->numeric(),
                            TextEntry::make('status')->badge(),
                        ]),
                    ]),
            ]);
    }
}
