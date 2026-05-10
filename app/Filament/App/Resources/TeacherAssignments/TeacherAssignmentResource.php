<?php

namespace App\Filament\App\Resources\TeacherAssignments;

use App\Filament\App\Resources\TeacherAssignments\Pages\CreateTeacherAssignment;
use App\Filament\App\Resources\TeacherAssignments\Pages\EditTeacherAssignment;
use App\Filament\App\Resources\TeacherAssignments\Pages\ListTeacherAssignments;
use App\Filament\App\Resources\TeacherAssignments\Pages\ViewTeacherAssignment;
use App\Filament\App\Resources\TeacherAssignments\Schemas\TeacherAssignmentForm;
use App\Filament\App\Resources\TeacherAssignments\Schemas\TeacherAssignmentInfolist;
use App\Filament\App\Resources\TeacherAssignments\Tables\TeacherAssignmentsTable;
use App\Filament\Concerns\ScopesToUserSchools;
use App\Models\TeacherAssignment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TeacherAssignmentResource extends Resource
{
    use ScopesToUserSchools;

    protected static ?string $model = TeacherAssignment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'Academic Setup';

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

    public static function getPages(): array
    {
        return [
            'index' => ListTeacherAssignments::route('/'),
            'create' => CreateTeacherAssignment::route('/create'),
            'view' => ViewTeacherAssignment::route('/{record}'),
            'edit' => EditTeacherAssignment::route('/{record}/edit'),
        ];
    }
}
