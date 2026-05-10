<?php

namespace App\Filament\Resources\Schools\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SchoolInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('School')
                    ->schema([
                        Grid::make(2)->schema([
                            TextEntry::make('name'),
                            TextEntry::make('code'),
                            TextEntry::make('email'),
                            TextEntry::make('phone'),
                            TextEntry::make('address')->columnSpanFull(),
                            IconEntry::make('is_active')->boolean(),
                        ]),
                    ]),
            ]);
    }
}
