<?php

namespace App\Filament\Resources\Subjects\Schemas;

use App\Support\PanelSchool;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SubjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Subject Details')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('school_id')
                                ->relationship('school', 'name')
                                ->searchable()
                                ->preload()
                                ->visible(fn (): bool => PanelSchool::isOwnerPanel())
                                ->required(fn (): bool => PanelSchool::isOwnerPanel()),
                            TextInput::make('name')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('code')
                                ->maxLength(255),
                            Select::make('applicable_level')
                                ->label('Applies to')
                                ->options([
                                    'primary' => 'Primary only',
                                    'jhs' => 'JHS only',
                                    'both' => 'Primary and JHS',
                                ])
                                ->default('both')
                                ->required(),
                            Select::make('status')
                                ->options([
                                    'active' => 'Active',
                                    'inactive' => 'Inactive',
                                ])
                                ->default('active')
                                ->required(),
                        ]),
                    ]),
            ]);
    }
}
