<?php

namespace App\Filament\Teacher\Resources\Assessments;

use App\Filament\Concerns\ScopesToTeacherAssignments;
use App\Filament\Teacher\Resources\Assessments\Pages\CreateAssessment;
use App\Filament\Teacher\Resources\Assessments\Pages\EditAssessment;
use App\Filament\Teacher\Resources\Assessments\Pages\ListAssessments;
use App\Filament\Teacher\Resources\Assessments\Pages\ViewAssessment;
use App\Filament\Teacher\Resources\Assessments\Schemas\AssessmentForm;
use App\Filament\Teacher\Resources\Assessments\Schemas\AssessmentInfolist;
use App\Filament\Teacher\Resources\Assessments\Tables\AssessmentsTable;
use App\Models\Assessment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AssessmentResource extends Resource
{
    use ScopesToTeacherAssignments;

    protected static ?string $model = Assessment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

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

    public static function getEloquentQuery(): Builder
    {
        return static::scopeAssessmentsToTeacherAssignments(parent::getEloquentQuery());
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
