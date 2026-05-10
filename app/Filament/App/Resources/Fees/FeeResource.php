<?php

namespace App\Filament\App\Resources\Fees;

use App\Filament\App\Resources\Fees\Pages\CreateFee;
use App\Filament\App\Resources\Fees\Pages\EditFee;
use App\Filament\App\Resources\Fees\Pages\ListFees;
use App\Filament\App\Resources\Fees\Pages\ViewFee;
use App\Filament\App\Resources\Fees\Schemas\FeeForm;
use App\Filament\App\Resources\Fees\Schemas\FeeInfolist;
use App\Filament\App\Resources\Fees\Tables\FeesTable;
use App\Filament\Concerns\ScopesToUserSchools;
use App\Models\Fee;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class FeeResource extends Resource
{
    use ScopesToUserSchools;

    protected static ?string $model = Fee::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static string|UnitEnum|null $navigationGroup = 'Finance';

    public static function form(Schema $schema): Schema
    {
        return FeeForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FeeInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FeesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFees::route('/'),
            'create' => CreateFee::route('/create'),
            'view' => ViewFee::route('/{record}'),
            'edit' => EditFee::route('/{record}/edit'),
        ];
    }
}
