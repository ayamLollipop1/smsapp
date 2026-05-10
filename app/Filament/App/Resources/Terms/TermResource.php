<?php

namespace App\Filament\App\Resources\Terms;

use App\Filament\App\Resources\Terms\Pages\CreateTerm;
use App\Filament\App\Resources\Terms\Pages\EditTerm;
use App\Filament\App\Resources\Terms\Pages\ListTerms;
use App\Filament\App\Resources\Terms\Pages\ViewTerm;
use App\Filament\App\Resources\Terms\Schemas\TermForm;
use App\Filament\App\Resources\Terms\Schemas\TermInfolist;
use App\Filament\App\Resources\Terms\Tables\TermsTable;
use App\Filament\Concerns\ScopesToUserSchools;
use App\Models\Term;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TermResource extends Resource
{
    use ScopesToUserSchools;

    protected static ?string $model = Term::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendar;

    protected static string|UnitEnum|null $navigationGroup = 'Academic Setup';

    public static function form(Schema $schema): Schema
    {
        return TermForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TermInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TermsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTerms::route('/'),
            'create' => CreateTerm::route('/create'),
            'view' => ViewTerm::route('/{record}'),
            'edit' => EditTerm::route('/{record}/edit'),
        ];
    }
}
