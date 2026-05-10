<?php

namespace App\Filament\Resources\Teachers\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TeacherInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Teacher')
                    ->schema([
                        Grid::make(2)->schema([
                            TextEntry::make('full_name')->label('Name'),
                            TextEntry::make('employee_number'),
                            TextEntry::make('school.name'),
                            TextEntry::make('email'),
                            TextEntry::make('phone'),
                            TextEntry::make('status')->badge(),
                        ]),
                    ]),
            ]);
    }
}
