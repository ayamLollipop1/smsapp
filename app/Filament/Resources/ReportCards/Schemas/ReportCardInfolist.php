<?php

namespace App\Filament\Resources\ReportCards\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ReportCardInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Report Card')
                    ->schema([
                        Grid::make(2)->schema([
                            TextEntry::make('school.name')->label('School'),
                            TextEntry::make('studentEnrollment.student.full_name')->label('Student'),
                            TextEntry::make('studentEnrollment.schoolClass.name')->label('Class'),
                            TextEntry::make('studentEnrollment.academicYear.name')->label('Academic year'),
                            TextEntry::make('studentEnrollment.term.name')->label('Term'),
                            TextEntry::make('total_score')->numeric(2),
                            TextEntry::make('average_score')->numeric(2),
                            TextEntry::make('position')->numeric(),
                            TextEntry::make('attendance_present')->numeric(),
                            TextEntry::make('attendance_total')->numeric(),
                            TextEntry::make('next_term_begins')->date(),
                            TextEntry::make('status')->badge(),
                            TextEntry::make('teacher_remark')->columnSpanFull(),
                            TextEntry::make('headteacher_remark')->columnSpanFull(),
                        ]),
                    ]),
            ]);
    }
}
