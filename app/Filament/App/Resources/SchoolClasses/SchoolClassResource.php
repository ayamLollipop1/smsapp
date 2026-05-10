<?php

namespace App\Filament\App\Resources\SchoolClasses;

use App\Filament\App\Resources\SchoolClasses\Pages\CreateSchoolClass;
use App\Filament\App\Resources\SchoolClasses\Pages\EditSchoolClass;
use App\Filament\App\Resources\SchoolClasses\Pages\ListSchoolClasses;
use App\Filament\App\Resources\SchoolClasses\Pages\ViewSchoolClass;
use App\Filament\App\Resources\SchoolClasses\Schemas\SchoolClassForm;
use App\Filament\App\Resources\SchoolClasses\Schemas\SchoolClassInfolist;
use App\Filament\App\Resources\SchoolClasses\Tables\SchoolClassesTable;
use App\Filament\Concerns\ScopesToUserSchools;
use App\Models\SchoolClass;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SchoolClassResource extends Resource
{
    use ScopesToUserSchools;

    protected static ?string $model = SchoolClass::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHomeModern;

    protected static string|UnitEnum|null $navigationGroup = 'Academic Setup';

    public static function form(Schema $schema): Schema
    {
        return SchoolClassForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SchoolClassInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SchoolClassesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSchoolClasses::route('/'),
            'create' => CreateSchoolClass::route('/create'),
            'view' => ViewSchoolClass::route('/{record}'),
            'edit' => EditSchoolClass::route('/{record}/edit'),
        ];
    }
}
