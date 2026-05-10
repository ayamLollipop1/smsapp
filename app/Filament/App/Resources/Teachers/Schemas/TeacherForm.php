<?php

namespace App\Filament\App\Resources\Teachers\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TeacherForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Login Account')
                    ->visible(fn (string $operation): bool => $operation === 'create')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('account_name')
                                ->label('Account name')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('account_email')
                                ->label('Login email')
                                ->email()
                                ->required()
                                ->unique('users', 'email')
                                ->maxLength(255),
                            TextInput::make('account_password')
                                ->label('Temporary password')
                                ->password()
                                ->required()
                                ->minLength(8)
                                ->maxLength(255),
                        ]),
                    ]),
                Section::make('Teacher Details')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('first_name')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('last_name')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('other_names')
                                ->maxLength(255),
                            TextInput::make('employee_number')
                                ->maxLength(255),
                            TextInput::make('email')
                                ->email()
                                ->visible(fn (string $operation): bool => $operation === 'edit')
                                ->maxLength(255),
                            TextInput::make('phone')
                                ->tel()
                                ->maxLength(255),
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
