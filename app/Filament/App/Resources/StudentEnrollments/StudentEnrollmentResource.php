<?php

namespace App\Filament\App\Resources\StudentEnrollments;

use App\Filament\App\Resources\StudentEnrollments\Pages\CreateStudentEnrollment;
use App\Filament\App\Resources\StudentEnrollments\Pages\EditStudentEnrollment;
use App\Filament\App\Resources\StudentEnrollments\Pages\ListStudentEnrollments;
use App\Filament\App\Resources\StudentEnrollments\Pages\ViewStudentEnrollment;
use App\Filament\App\Resources\StudentEnrollments\Schemas\StudentEnrollmentForm;
use App\Filament\App\Resources\StudentEnrollments\Schemas\StudentEnrollmentInfolist;
use App\Filament\App\Resources\StudentEnrollments\Tables\StudentEnrollmentsTable;
use App\Filament\Concerns\ScopesToUserSchools;
use App\Filament\Resources\StudentEnrollments\RelationManagers\FeesRelationManager;
use App\Filament\Resources\StudentEnrollments\RelationManagers\FeeTransactionsRelationManager;
use App\Models\StudentEnrollment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class StudentEnrollmentResource extends Resource
{
    use ScopesToUserSchools;

    protected static ?string $model = StudentEnrollment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static string|UnitEnum|null $navigationGroup = 'Learning Records';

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
        return [
            FeesRelationManager::class,
            FeeTransactionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStudentEnrollments::route('/'),
            'create' => CreateStudentEnrollment::route('/create'),
            'view' => ViewStudentEnrollment::route('/{record}'),
            'edit' => EditStudentEnrollment::route('/{record}/edit'),
        ];
    }
}
