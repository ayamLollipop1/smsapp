<?php

namespace App\Filament\Resources\SchoolClasses\Tables;

use App\Filament\Concerns\ConfiguresTableSchoolFilter;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SchoolClassesTable
{
    use ConfiguresTableSchoolFilter;

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('school.name')->searchable()->sortable(),
                TextColumn::make('class_level')
                    ->label('Level')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'lower_primary' => 'Lower primary',
                        'upper_primary' => 'Upper primary',
                        'jhs' => 'JHS',
                        default => $state,
                    }),
                TextColumn::make('level_order')->numeric()->sortable(),
                TextColumn::make('status')->badge(),
            ])
            ->filters([
                ...static::schoolFilter(),
                SelectFilter::make('class_level')
                    ->options([
                        'lower_primary' => 'Lower primary',
                        'upper_primary' => 'Upper primary',
                        'jhs' => 'JHS',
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
