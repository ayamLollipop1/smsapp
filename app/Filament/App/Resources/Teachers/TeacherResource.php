<?php

namespace App\Filament\App\Resources\Teachers;

use App\Filament\App\Resources\Teachers\Pages\CreateTeacher;
use App\Filament\App\Resources\Teachers\Pages\EditTeacher;
use App\Filament\App\Resources\Teachers\Pages\ListTeachers;
use App\Filament\App\Resources\Teachers\Pages\ViewTeacher;
use App\Filament\App\Resources\Teachers\Schemas\TeacherForm;
use App\Filament\App\Resources\Teachers\Schemas\TeacherInfolist;
use App\Filament\App\Resources\Teachers\Tables\TeachersTable;
use App\Filament\Concerns\ScopesToUserSchools;
use App\Models\Teacher;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TeacherResource extends Resource
{
    use ScopesToUserSchools;

    protected static ?string $model = Teacher::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'People';

    public static function form(Schema $schema): Schema
    {
        return TeacherForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TeacherInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TeachersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTeachers::route('/'),
            'create' => CreateTeacher::route('/create'),
            'view' => ViewTeacher::route('/{record}'),
            'edit' => EditTeacher::route('/{record}/edit'),
        ];
    }
}
