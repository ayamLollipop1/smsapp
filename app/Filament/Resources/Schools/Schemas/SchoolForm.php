<?php

namespace App\Filament\Resources\Schools\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SchoolForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('School Details')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('code')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('email')
                                ->email()
                                ->maxLength(255),
                            TextInput::make('phone')
                                ->tel()
                                ->maxLength(255),
                            TextInput::make('address')
                                ->columnSpanFull()
                                ->maxLength(255),
                            TextInput::make('logo_path')
                                ->columnSpanFull()
                                ->maxLength(255),
                            Toggle::make('is_active')
                                ->required()
                                ->default(true),
                        ]),
                    ]),
                Section::make('Headteacher Login')
                    ->visible(fn (string $operation): bool => $operation === 'create')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('headteacher_name')
                                ->label('Headteacher name')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('headteacher_email')
                                ->label('Headteacher email')
                                ->email()
                                ->required()
                                ->unique('users', 'email')
                                ->maxLength(255),
                            TextInput::make('headteacher_password')
                                ->label('Temporary password')
                                ->password()
                                ->required()
                                ->minLength(8)
                                ->maxLength(255),
                        ]),
                    ]),
            ]);
    }
}
