<?php

namespace App\Filament\App\Resources\AcademicYears;

use App\Filament\App\Resources\AcademicYears\Pages\CreateAcademicYear;
use App\Filament\App\Resources\AcademicYears\Pages\EditAcademicYear;
use App\Filament\App\Resources\AcademicYears\Pages\ListAcademicYears;
use App\Filament\App\Resources\AcademicYears\Pages\ViewAcademicYear;
use App\Filament\App\Resources\AcademicYears\Schemas\AcademicYearForm;
use App\Filament\App\Resources\AcademicYears\Schemas\AcademicYearInfolist;
use App\Filament\App\Resources\AcademicYears\Tables\AcademicYearsTable;
use App\Filament\Concerns\ScopesToUserSchools;
use App\Models\AcademicYear;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AcademicYearResource extends Resource
{
    use ScopesToUserSchools;

    protected static ?string $model = AcademicYear::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'Academic Setup';

    public static function form(Schema $schema): Schema
    {
        return AcademicYearForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AcademicYearInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AcademicYearsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAcademicYears::route('/'),
            'create' => CreateAcademicYear::route('/create'),
            'view' => ViewAcademicYear::route('/{record}'),
            'edit' => EditAcademicYear::route('/{record}/edit'),
        ];
    }
}
