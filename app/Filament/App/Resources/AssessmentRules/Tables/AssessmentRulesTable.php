<?php

namespace App\Filament\App\Resources\AssessmentRules\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AssessmentRulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('class_level')
                    ->label('Class level')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'lower_primary' => 'Lower primary',
                        'upper_primary' => 'Upper primary',
                        'jhs' => 'JHS',
                        default => $state,
                    }),
                TextColumn::make('continuous_assessment_weight')
                    ->label('CA weight')
                    ->suffix('%')
                    ->numeric(2),
                TextColumn::make('exam_weight')
                    ->suffix('%')
                    ->numeric(2),
                IconColumn::make('is_active')->boolean(),
            ])
            ->filters([
                //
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
