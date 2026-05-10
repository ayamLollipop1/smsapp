<?php

namespace App\Filament\Resources\Students\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FeePaymentsRelationManager extends RelationManager
{
    protected static string $relationship = 'feePayments';

    protected static ?string $title = 'Fee Payments';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('reference')
            ->columns([
                TextColumn::make('studentEnrollment.schoolClass.name')
                    ->label('Class')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('studentEnrollment.academicYear.name')
                    ->label('Academic year')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('studentEnrollment.term.name')
                    ->label('Term')
                    ->badge()
                    ->sortable(),
                TextColumn::make('amount_paid')
                    ->label('Amount paid')
                    ->money('GHS')
                    ->sortable(),
                TextColumn::make('payment_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('payment_method')
                    ->badge(),
                TextColumn::make('reference')
                    ->searchable(),
                TextColumn::make('note')
                    ->toggleable(isToggledHiddenByDefault: true),
            ]);
    }
}
