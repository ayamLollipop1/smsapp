<?php

namespace App\Filament\Resources\Fees\Schemas;

use App\Support\PanelSchool;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Fee Details')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('school_id')
                                ->relationship('school', 'name')
                                ->searchable()
                                ->preload()
                                ->visible(fn (): bool => PanelSchool::isOwnerPanel())
                                ->required(fn (): bool => PanelSchool::isOwnerPanel()),
                            Select::make('student_enrollment_id')
                                ->relationship('studentEnrollment', 'id', fn ($query) => PanelSchool::scopeToCurrentSchools($query))
                                ->searchable()
                                ->preload()
                                ->required(),
                            TextInput::make('amount')
                                ->numeric()
                                ->minValue(0)
                                ->required(),
                            TextInput::make('paid_amount')
                                ->numeric()
                                ->minValue(0)
                                ->default(0)
                                ->required(),
                            Select::make('status')
                                ->options([
                                    'unpaid' => 'Unpaid',
                                    'partial' => 'Partial',
                                    'paid' => 'Paid',
                                ])
                                ->default('unpaid')
                                ->required(),
                        ]),
                    ]),
            ]);
    }
}
