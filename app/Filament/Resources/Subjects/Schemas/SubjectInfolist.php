<?php

namespace App\Filament\Resources\Subjects\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SubjectInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Subject')
                    ->schema([
                        Grid::make(2)->schema([
                            TextEntry::make('name'),
                            TextEntry::make('code'),
                            TextEntry::make('applicable_level')
                                ->label('Applies to')
                                ->badge()
                                ->formatStateUsing(fn (string $state): string => match ($state) {
                                    'primary' => 'Primary only',
                                    'jhs' => 'JHS only',
                                    'both' => 'Primary and JHS',
                                    default => $state,
                                }),
                            TextEntry::make('school.name'),
                            TextEntry::make('status')->badge(),
                        ]),
                    ]),
            ]);
    }
}
