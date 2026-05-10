<?php

namespace App\Filament\Resources\Fees\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FeeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Fee')
                    ->schema([
                        Grid::make(2)->schema([
                            TextEntry::make('studentEnrollment.student.full_name')->label('Student'),
                            TextEntry::make('studentEnrollment.schoolClass.name')->label('Class'),
                            TextEntry::make('school.name')->label('School'),
                            TextEntry::make('amount')->money('GHS'),
                            TextEntry::make('paid_amount')->money('GHS'),
                            TextEntry::make('balance')->money('GHS'),
                            TextEntry::make('status')->badge(),
                        ]),
                    ]),
            ]);
    }
}
