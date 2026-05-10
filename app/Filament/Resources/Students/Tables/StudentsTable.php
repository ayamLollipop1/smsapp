<?php

namespace App\Filament\Resources\Students\Tables;

use App\Filament\Concerns\ConfiguresTableSchoolFilter;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class StudentsTable
{
    use ConfiguresTableSchoolFilter;

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('unique_code')->searchable()->sortable(),
                TextColumn::make('admission_number')->searchable()->sortable(),
                TextColumn::make('full_name')->label('Student')->searchable(['first_name', 'last_name', 'other_names']),
                TextColumn::make('school.name')->sortable()->searchable(),
                TextColumn::make('gender')->badge(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'completed' => 'gray',
                        'promoted' => 'info',
                        'withdrawn' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                ...static::schoolFilter(),
                SelectFilter::make('status')->options([
                    'active' => 'Active',
                    'completed' => 'Completed',
                    'promoted' => 'Promoted',
                    'withdrawn' => 'Withdrawn',
                ]),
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
