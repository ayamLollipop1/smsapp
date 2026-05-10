<?php

namespace App\Filament\Resources\StudentEnrollments\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FeeTransactionsRelationManager extends RelationManager
{
    protected static string $relationship = 'feeTransactions';

    protected static ?string $title = 'Fee Transactions';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('reference')
            ->columns([
                TextColumn::make('transaction_date')
                    ->label('Date')
                    ->date()
                    ->sortable(),
                TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'payment' => 'success',
                        'discount' => 'info',
                        'adjustment' => 'warning',
                        'charge' => 'gray',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('amount')
                    ->money('GHS')
                    ->sortable(),
                TextColumn::make('fee.id')
                    ->label('Fee ID')
                    ->sortable(),
                TextColumn::make('payment_method')
                    ->label('Method')
                    ->placeholder('-'),
                TextColumn::make('reference')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('note')
                    ->limit(40)
                    ->placeholder('-'),
            ])
            ->defaultSort('transaction_date', 'desc');
    }
}
