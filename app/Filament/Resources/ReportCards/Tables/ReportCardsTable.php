<?php

namespace App\Filament\Resources\ReportCards\Tables;

use App\Filament\Concerns\ConfiguresTableSchoolFilter;
use App\Filament\Resources\ReportCards\Actions\PrintReportCardAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ReportCardsTable
{
    use ConfiguresTableSchoolFilter;

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('studentEnrollment.student.full_name')->label('Student'),
                TextColumn::make('studentEnrollment.schoolClass.name')->label('Class'),
                TextColumn::make('studentEnrollment.term.name')->label('Term')->badge(),
                TextColumn::make('total_score')->numeric(2)->sortable(),
                TextColumn::make('average_score')->numeric(2)->sortable(),
                TextColumn::make('position')->numeric()->sortable(),
                TextColumn::make('status')->badge(),
            ])
            ->filters([
                ...static::schoolFilter(),
                SelectFilter::make('status')->options([
                    'draft' => 'Draft',
                    'approved' => 'Approved',
                    'published' => 'Published',
                ]),
            ])
            ->recordActions([
                ViewAction::make(),
                PrintReportCardAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
