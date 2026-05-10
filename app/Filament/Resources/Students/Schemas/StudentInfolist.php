<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StudentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Student')
                    ->schema([
                        Grid::make(2)->schema([
                            TextEntry::make('full_name')->label('Name'),
                            TextEntry::make('unique_code'),
                            TextEntry::make('admission_number'),
                            TextEntry::make('school.name'),
                            TextEntry::make('gender')->badge(),
                            TextEntry::make('date_of_birth')->date(),
                            TextEntry::make('status')->badge(),
                        ]),
                    ]),
            ]);
    }
}
