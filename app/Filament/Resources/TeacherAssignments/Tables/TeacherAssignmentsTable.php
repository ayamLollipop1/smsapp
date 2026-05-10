<?php

namespace App\Filament\Resources\TeacherAssignments\Tables;

use App\Filament\Concerns\ConfiguresTableSchoolFilter;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TeacherAssignmentsTable
{
    use ConfiguresTableSchoolFilter;

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('teacher.full_name')->label('Teacher'),
                TextColumn::make('schoolClass.name')->label('Class')->sortable(),
                TextColumn::make('assignment_type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'class_teacher' => 'Class teacher',
                        'subject_teacher' => 'Subject teacher',
                        default => $state,
                    }),
                TextColumn::make('subject.name')
                    ->placeholder('All subjects')
                    ->sortable(),
                TextColumn::make('academicYear.name')->label('Academic Year')->sortable(),
                TextColumn::make('school.name')->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                ...static::schoolFilter(),
                SelectFilter::make('assignment_type')
                    ->options([
                        'class_teacher' => 'Class teacher',
                        'subject_teacher' => 'Subject teacher',
                    ]),
                SelectFilter::make('schoolClass')->relationship('schoolClass', 'name')->searchable()->preload(),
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
