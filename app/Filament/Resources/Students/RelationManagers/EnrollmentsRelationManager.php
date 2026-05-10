<?php

namespace App\Filament\Resources\Students\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EnrollmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'enrollments';

    protected static ?string $title = 'Enrollments';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                TextColumn::make('schoolClass.name')
                    ->label('Class')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('academicYear.name')
                    ->label('Academic year')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('term.name')
                    ->badge()
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'completed' => 'gray',
                        'promoted' => 'info',
                        'withdrawn' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('enrolled_on')
                    ->date()
                    ->sortable(),
                TextColumn::make('completed_on')
                    ->date()
                    ->sortable(),
            ]);
    }
}
