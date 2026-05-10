<?php

namespace App\Filament\Resources\SchoolUsers;

use App\Filament\Resources\SchoolUsers\Pages\CreateSchoolUser;
use App\Filament\Resources\SchoolUsers\Pages\EditSchoolUser;
use App\Filament\Resources\SchoolUsers\Pages\ListSchoolUsers;
use App\Filament\Resources\SchoolUsers\Schemas\SchoolUserForm;
use App\Filament\Resources\SchoolUsers\Tables\SchoolUsersTable;
use App\Models\SchoolUser;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SchoolUserResource extends Resource
{
    protected static ?string $model = SchoolUser::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static string|UnitEnum|null $navigationGroup = 'System Management';

    public static function form(Schema $schema): Schema
    {
        return SchoolUserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SchoolUsersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSchoolUsers::route('/'),
            'create' => CreateSchoolUser::route('/create'),
            'edit' => EditSchoolUser::route('/{record}/edit'),
        ];
    }
}
