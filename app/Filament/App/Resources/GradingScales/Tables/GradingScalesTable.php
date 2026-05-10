<?php

namespace App\Filament\App\Resources\GradingScales\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class GradingScalesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('class_level')
                    ->label('Class level')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'lower_primary' => 'Lower primary',
                        'upper_primary' => 'Upper primary',
                        'jhs' => 'JHS',
                        default => $state,
                    }),
                TextColumn::make('grade')->badge()->searchable()->sortable(),
                TextColumn::make('min_score')->numeric(2)->sortable(),
                TextColumn::make('max_score')->numeric(2)->sortable(),
                TextColumn::make('remark')->searchable(),
                IconColumn::make('is_active')->boolean(),
            ])
            ->filters([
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
