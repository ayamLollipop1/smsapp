<?php

namespace App\Filament\Resources\TeacherAssignments\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TeacherAssignmentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Teacher Assignment')
                    ->schema([
                        Grid::make(2)->schema([
                            TextEntry::make('teacher.full_name')->label('Teacher'),
                            TextEntry::make('schoolClass.name')->label('Class'),
                            TextEntry::make('assignment_type')
                                ->label('Type')
                                ->badge()
                                ->formatStateUsing(fn (string $state): string => match ($state) {
                                    'class_teacher' => 'Class teacher',
                                    'subject_teacher' => 'Subject teacher',
                                    default => $state,
                                }),
                            TextEntry::make('subject.name')
                                ->placeholder('All subjects'),
                            TextEntry::make('academicYear.name')->label('Academic year'),
                            TextEntry::make('school.name'),
                        ]),
                    ]),
            ]);
    }
}
