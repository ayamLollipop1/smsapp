<?php

namespace App\Filament\Resources\AcademicYears\Schemas;

use App\Support\PanelSchool;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AcademicYearForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Academic Year')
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
                            DatePicker::make('starts_on'),
                            DatePicker::make('ends_on'),
                            Toggle::make('is_active')
                                ->required(),
                        ]),
                    ]),
            ]);
    }
}
