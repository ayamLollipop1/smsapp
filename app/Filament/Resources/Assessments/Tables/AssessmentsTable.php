<?php

namespace App\Filament\Resources\Assessments\Tables;

use App\Filament\Concerns\ConfiguresTableSchoolFilter;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AssessmentsTable
{
    use ConfiguresTableSchoolFilter;

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('studentEnrollment.student.full_name')->label('Student'),
                TextColumn::make('studentEnrollment.schoolClass.name')->label('Class'),
                TextColumn::make('subject.name')->searchable()->sortable(),
                TextColumn::make('continuous_assessment_score')->label('CA final')->numeric(2)->sortable(),
                TextColumn::make('exam_score')->label('Exam final')->numeric(2)->sortable(),
                TextColumn::make('total_score')->label('Final score')->numeric(2)->sortable(),
                TextColumn::make('grade')->badge(),
            ])
            ->filters([
                ...static::schoolFilter(),
                SelectFilter::make('subject')->relationship('subject', 'name')->searchable()->preload(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
