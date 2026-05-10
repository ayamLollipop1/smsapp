<?php

namespace App\Filament\Teacher\Resources\TeacherAssignments;

use App\Filament\Teacher\Resources\TeacherAssignments\Pages\ListTeacherAssignments;
use App\Filament\Teacher\Resources\TeacherAssignments\Pages\ViewTeacherAssignment;
use App\Filament\Teacher\Resources\TeacherAssignments\Schemas\TeacherAssignmentForm;
use App\Filament\Teacher\Resources\TeacherAssignments\Schemas\TeacherAssignmentInfolist;
use App\Filament\Teacher\Resources\TeacherAssignments\Tables\TeacherAssignmentsTable;
use App\Models\TeacherAssignment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TeacherAssignmentResource extends Resource
{
    protected static ?string $model = TeacherAssignment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return TeacherAssignmentForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TeacherAssignmentInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TeacherAssignmentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('teacher', fn (Builder $query): Builder => $query->where('user_id', auth()->id()));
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
            'index' => ListTeacherAssignments::route('/'),
            'view' => ViewTeacherAssignment::route('/{record}'),
        ];
    }
}
