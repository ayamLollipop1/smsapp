<?php

namespace App\Filament\Teacher\Resources\StudentEnrollments;

use App\Filament\Concerns\ScopesToTeacherAssignments;
use App\Filament\Teacher\Resources\StudentEnrollments\Pages\ListStudentEnrollments;
use App\Filament\Teacher\Resources\StudentEnrollments\Pages\ViewStudentEnrollment;
use App\Filament\Teacher\Resources\StudentEnrollments\Schemas\StudentEnrollmentForm;
use App\Filament\Teacher\Resources\StudentEnrollments\Schemas\StudentEnrollmentInfolist;
use App\Filament\Teacher\Resources\StudentEnrollments\Tables\StudentEnrollmentsTable;
use App\Models\StudentEnrollment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class StudentEnrollmentResource extends Resource
{
    use ScopesToTeacherAssignments;

    protected static ?string $model = StudentEnrollment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return StudentEnrollmentForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return StudentEnrollmentInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudentEnrollmentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getEloquentQuery(): Builder
    {
        return static::scopeEnrollmentsToTeacherAssignments(parent::getEloquentQuery());
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStudentEnrollments::route('/'),
            'view' => ViewStudentEnrollment::route('/{record}'),
        ];
    }
}
