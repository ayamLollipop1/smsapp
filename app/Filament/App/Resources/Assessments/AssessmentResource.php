<?php

namespace App\Filament\App\Resources\Assessments;

use App\Filament\App\Resources\Assessments\Pages\CreateAssessment;
use App\Filament\App\Resources\Assessments\Pages\EditAssessment;
use App\Filament\App\Resources\Assessments\Pages\ListAssessments;
use App\Filament\App\Resources\Assessments\Pages\ViewAssessment;
use App\Filament\App\Resources\Assessments\Schemas\AssessmentForm;
use App\Filament\App\Resources\Assessments\Schemas\AssessmentInfolist;
use App\Filament\App\Resources\Assessments\Tables\AssessmentsTable;
use App\Filament\Concerns\ScopesToUserSchools;
use App\Models\Assessment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AssessmentResource extends Resource
{
    use ScopesToUserSchools;

    protected static ?string $model = Assessment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static string|UnitEnum|null $navigationGroup = 'Learning Records';

    public static function form(Schema $schema): Schema
    {
        return AssessmentForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AssessmentInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AssessmentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAssessments::route('/'),
            'create' => CreateAssessment::route('/create'),
            'view' => ViewAssessment::route('/{record}'),
            'edit' => EditAssessment::route('/{record}/edit'),
        ];
    }
}
