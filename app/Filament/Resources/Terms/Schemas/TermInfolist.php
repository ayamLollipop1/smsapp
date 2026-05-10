<?php

namespace App\Filament\Resources\Terms\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TermInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Term')
                    ->schema([
                        Grid::make(2)->schema([
                            TextEntry::make('name')->badge(),
                            TextEntry::make('academicYear.name')->label('Academic year'),
                            TextEntry::make('school.name'),
                            TextEntry::make('sequence')->numeric(),
                            TextEntry::make('starts_on')->date(),
                            TextEntry::make('ends_on')->date(),
                            IconEntry::make('is_active')->boolean(),
                        ]),
                    ]),
            ]);
    }
}
