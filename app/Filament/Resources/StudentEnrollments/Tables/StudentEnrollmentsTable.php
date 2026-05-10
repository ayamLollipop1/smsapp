<?php

namespace App\Filament\Resources\StudentEnrollments\Tables;

use App\Filament\Concerns\ConfiguresTableSchoolFilter;
use App\Filament\Resources\StudentEnrollments\Actions\StudentEnrollmentMovementActions;
use App\Models\Term;
use Closure;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StudentEnrollmentsTable
{
    use ConfiguresTableSchoolFilter;

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.full_name')->label('Student')->searchable(['students.first_name', 'students.last_name']),
                TextColumn::make('schoolClass.name')->label('Class')->sortable(),
                TextColumn::make('academicYear.name')->label('Academic Year')->sortable(),
                TextColumn::make('term.name')->badge()->sortable(),
                TextColumn::make('school.name')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'completed' => 'gray',
                        'promoted' => 'info',
                        'withdrawn' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                ...static::schoolFilter(),
                static::schoolClassFilter(),
                static::academicYearFilter(),
                static::termFilter(),
            ])
            ->recordActions([
                ...static::recordActions(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    ...static::bulkActions(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    protected static function schoolClassFilter(): SelectFilter
    {
        return SelectFilter::make('schoolClass')
            ->relationship('schoolClass', 'name', static::relatedSchoolRecordQuery())
            ->searchable()
            ->preload();
    }

    protected static function academicYearFilter(): SelectFilter
    {
        return SelectFilter::make('academicYear')
            ->relationship('academicYear', 'name', static::relatedSchoolRecordQuery())
            ->searchable()
            ->preload();
    }

    protected static function termFilter(): SelectFilter
    {
        return SelectFilter::make('term_sequence')
            ->label('Term')
            ->options(fn (): array => static::termFilterOptions())
            ->query(function (Builder $query, array $data): void {
                if (blank($data['value'] ?? null)) {
                    return;
                }

                $query->whereHas('term', fn (Builder $query): Builder => $query->where('sequence', $data['value']));
            })
            ->searchable()
            ->preload();
    }

    /**
     * @return array<int, string>
     */
    protected static function termFilterOptions(): array
    {
        $query = Term::query();

        if ($schoolScope = static::relatedSchoolRecordQuery()) {
            $schoolScope($query);
        }

        return $query
            ->orderBy('sequence')
            ->get(['sequence', 'name'])
            ->unique('sequence')
            ->mapWithKeys(fn (Term $term): array => [$term->sequence => $term->name])
            ->all();
    }

    protected static function relatedSchoolRecordQuery(): ?Closure
    {
        return null;
    }

    /**
     * @return array<int, Action>
     */
    protected static function recordActions(): array
    {
        return [
            ViewAction::make(),
            ...(static::canManageAcademicMovement() ? [
                StudentEnrollmentMovementActions::moveToNextTerm(),
                StudentEnrollmentMovementActions::promote(),
            ] : []),
            EditAction::make(),
        ];
    }

    /**
     * @return array<int, BulkAction>
     */
    protected static function bulkActions(): array
    {
        if (! static::canManageAcademicMovement()) {
            return [];
        }

        return [
            StudentEnrollmentMovementActions::bulkMoveToNextTerm(),
            StudentEnrollmentMovementActions::bulkPromote(),
        ];
    }

    protected static function canManageAcademicMovement(): bool
    {
        return true;
    }
}
