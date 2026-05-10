<?php

namespace App\Filament\App\Resources\AssessmentRules;

use App\Filament\App\Resources\AssessmentRules\Pages\CreateAssessmentRule;
use App\Filament\App\Resources\AssessmentRules\Pages\EditAssessmentRule;
use App\Filament\App\Resources\AssessmentRules\Pages\ListAssessmentRules;
use App\Filament\App\Resources\AssessmentRules\Pages\ViewAssessmentRule;
use App\Filament\App\Resources\AssessmentRules\Schemas\AssessmentRuleForm;
use App\Filament\App\Resources\AssessmentRules\Schemas\AssessmentRuleInfolist;
use App\Filament\App\Resources\AssessmentRules\Tables\AssessmentRulesTable;
use App\Filament\Concerns\ScopesToUserSchools;
use App\Models\AssessmentRule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AssessmentRuleResource extends Resource
{
    use ScopesToUserSchools;

    protected static ?string $model = AssessmentRule::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAdjustmentsHorizontal;

    protected static string|UnitEnum|null $navigationGroup = 'Academic Setup';

    public static function form(Schema $schema): Schema
    {
        return AssessmentRuleForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AssessmentRuleInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AssessmentRulesTable::configure($table);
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
            'index' => ListAssessmentRules::route('/'),
            'create' => CreateAssessmentRule::route('/create'),
            'view' => ViewAssessmentRule::route('/{record}'),
            'edit' => EditAssessmentRule::route('/{record}/edit'),
        ];
    }
}
