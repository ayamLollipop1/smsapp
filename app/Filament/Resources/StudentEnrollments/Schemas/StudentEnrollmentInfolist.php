<?php

namespace App\Filament\Resources\StudentEnrollments\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StudentEnrollmentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Enrollment')
                    ->schema([
                        Grid::make(2)->schema([
                            TextEntry::make('student.full_name')->label('Student name'),
                            TextEntry::make('schoolClass.name')->label('Class'),
                            TextEntry::make('academicYear.name')->label('Academic year'),
                            TextEntry::make('term.name')->label('Term')->badge(),
                            TextEntry::make('school.name')->label('School'),
                            TextEntry::make('status')
                                ->badge()
                                ->color(fn (string $state): string => match ($state) {
                                    'active' => 'success',
                                    'completed' => 'gray',
                                    'promoted' => 'info',
                                    'withdrawn' => 'danger',
                                    default => 'gray',
                                }),
                            TextEntry::make('promoted_from_enrollment_id')->label('Promotion source'),
                            TextEntry::make('enrolled_on')->date(),
                        ]),
                    ]),
            ]);
    }
}
