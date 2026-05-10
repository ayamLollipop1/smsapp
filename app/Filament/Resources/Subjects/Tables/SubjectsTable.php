<?php

namespace App\Filament\Resources\Subjects\Tables;

use App\Filament\Concerns\ConfiguresTableSchoolFilter;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SubjectsTable
{
    use ConfiguresTableSchoolFilter;

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('code')->searchable()->sortable(),
                TextColumn::make('applicable_level')
                    ->label('Applies to')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'primary' => 'Primary only',
                        'jhs' => 'JHS only',
                        'both' => 'Primary and JHS',
                        default => $state,
                    }),
                TextColumn::make('school.name')->searchable()->sortable(),
                TextColumn::make('status')->badge(),
            ])
            ->filters([
                ...static::schoolFilter(),
                SelectFilter::make('applicable_level')
                    ->options([
                        'primary' => 'Primary only',
                        'jhs' => 'JHS only',
                        'both' => 'Primary and JHS',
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
