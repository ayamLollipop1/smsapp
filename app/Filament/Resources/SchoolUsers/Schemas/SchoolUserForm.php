<?php

namespace App\Filament\Resources\SchoolUsers\Schemas;

use App\Models\SchoolUser;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class SchoolUserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('School Role')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('school_id')
                                ->relationship('school', 'name')
                                ->searchable()
                                ->preload()
                                ->live()
                                ->afterStateUpdated(fn (Set $set) => $set('user_id', null))
                                ->required(),
                            Select::make('user_id')
                                ->relationship(
                                    'user',
                                    'name',
                                    function (Builder $query, Get $get, ?SchoolUser $record): Builder {
                                        $schoolId = $get('school_id');

                                        if ($schoolId === null) {
                                            return $query->whereRaw('1 = 0');
                                        }

                                        return $query->where(function (Builder $query) use ($schoolId, $record): void {
                                            $query->whereDoesntHave(
                                                'schools',
                                                fn (Builder $query): Builder => $query->whereKey($schoolId),
                                            );

                                            if ($record?->user_id !== null) {
                                                $query->orWhereKey($record->user_id);
                                            }
                                        });
                                    },
                                )
                                ->getOptionLabelFromRecordUsing(fn (User $record): string => "{$record->name} ({$record->email})")
                                ->searchable(['name', 'email'])
                                ->preload()
                                ->required(),
                            Select::make('role')
                                ->options([
                                    'admin' => 'Admin',
                                    'headteacher' => 'Headteacher',
                                    'teacher' => 'Teacher',
                                ])
                                ->required(),
                        ]),
                    ]),
            ]);
    }
}
