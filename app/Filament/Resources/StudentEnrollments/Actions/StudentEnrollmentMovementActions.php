<?php

namespace App\Filament\Resources\StudentEnrollments\Actions;

use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\StudentEnrollment;
use App\Models\Term;
use App\Services\PromotionService;
use App\Services\TermMovementService;
use App\Support\PanelSchool;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Collection;
use Throwable;

class StudentEnrollmentMovementActions
{
    public static function moveToNextTerm(): Action
    {
        return Action::make('moveToNextTerm')
            ->label('Move to next term')
            ->icon('heroicon-o-arrow-right-circle')
            ->color('info')
            ->visible(fn (StudentEnrollment $record): bool => $record->status === 'active' && self::termSequence($record) < 3)
            ->schema(fn (StudentEnrollment $record): array => [
                Select::make('term_id')
                    ->label('Next term')
                    ->options(fn (): array => Term::query()
                        ->where('school_id', $record->school_id)
                        ->where('academic_year_id', $record->academic_year_id)
                        ->where('sequence', self::termSequence($record) + 1)
                        ->pluck('name', 'id')
                        ->all())
                    ->searchable()
                    ->preload()
                    ->required(),
                static::feeAmountInput(),
            ])
            ->action(function (StudentEnrollment $record, array $data): void {
                try {
                    app(TermMovementService::class)->moveToTerm(
                        $record,
                        Term::query()->findOrFail($data['term_id']),
                        self::feeAmountFromData($data),
                    );

                    Notification::make()
                        ->title('Student moved to next term')
                        ->body('A new active enrollment was created and the old enrollment was completed.')
                        ->success()
                        ->send();
                } catch (Throwable $exception) {
                    Notification::make()
                        ->title('Unable to move student')
                        ->body($exception->getMessage())
                        ->danger()
                        ->send();
                }
            });
    }

    public static function promote(): Action
    {
        return Action::make('promote')
            ->label('Promote')
            ->icon('heroicon-o-arrow-trending-up')
            ->color('success')
            ->visible(fn (StudentEnrollment $record): bool => $record->status === 'active' && self::termSequence($record) === 3)
            ->schema(fn (StudentEnrollment $record): array => [
                Select::make('school_class_id')
                    ->label('Next class')
                    ->options(fn (): array => SchoolClass::query()
                        ->where('school_id', $record->school_id)
                        ->orderBy('level_order')
                        ->pluck('name', 'id')
                        ->all())
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('academic_year_id')
                    ->label('Next academic year')
                    ->options(fn (): array => AcademicYear::query()
                        ->where('school_id', $record->school_id)
                        ->orderByDesc('starts_on')
                        ->pluck('name', 'id')
                        ->all())
                    ->searchable()
                    ->preload()
                    ->live()
                    ->required(),
                Select::make('term_id')
                    ->label('Term 1')
                    ->options(fn (Get $get): array => Term::query()
                        ->where('school_id', $record->school_id)
                        ->where('academic_year_id', $get('academic_year_id'))
                        ->where('sequence', 1)
                        ->pluck('name', 'id')
                        ->all())
                    ->searchable()
                    ->preload()
                    ->required(),
                static::feeAmountInput(),
            ])
            ->action(function (StudentEnrollment $record, array $data): void {
                try {
                    app(PromotionService::class)->promote(
                        $record,
                        SchoolClass::query()->findOrFail($data['school_class_id']),
                        AcademicYear::query()->findOrFail($data['academic_year_id']),
                        Term::query()->findOrFail($data['term_id']),
                        self::feeAmountFromData($data),
                    );

                    Notification::make()
                        ->title('Student promoted')
                        ->body('A new Term 1 enrollment was created and the old enrollment was completed.')
                        ->success()
                        ->send();
                } catch (Throwable $exception) {
                    Notification::make()
                        ->title('Unable to promote student')
                        ->body($exception->getMessage())
                        ->danger()
                        ->send();
                }
            });
    }

    public static function bulkMoveToNextTerm(): BulkAction
    {
        return BulkAction::make('bulkMoveToNextTerm')
            ->label('Move selected to next term')
            ->icon('heroicon-o-arrow-right-circle')
            ->color('info')
            ->schema([
                static::feeAmountInput(),
            ])
            ->requiresConfirmation()
            ->action(function (Collection $records, array $data): void {
                $movedCount = 0;
                $skippedCount = 0;

                if (method_exists($records, 'loadMissing')) {
                    $records->loadMissing('term');
                }

                foreach ($records as $record) {
                    if (! $record instanceof StudentEnrollment || $record->status !== 'active' || self::termSequence($record) >= 3) {
                        $skippedCount++;

                        continue;
                    }

                    $nextTerm = Term::query()
                        ->where('school_id', $record->school_id)
                        ->where('academic_year_id', $record->academic_year_id)
                        ->where('sequence', self::termSequence($record) + 1)
                        ->first();

                    if (! $nextTerm) {
                        $skippedCount++;

                        continue;
                    }

                    try {
                        app(TermMovementService::class)->moveToTerm(
                            $record,
                            $nextTerm,
                            self::feeAmountFromData($data),
                        );
                        $movedCount++;
                    } catch (Throwable) {
                        $skippedCount++;
                    }
                }

                self::sendBulkResultNotification(
                    title: 'Selected students moved to next term',
                    successCount: $movedCount,
                    skippedCount: $skippedCount,
                );
            })
            ->deselectRecordsAfterCompletion();
    }

    public static function bulkPromote(): BulkAction
    {
        return BulkAction::make('bulkPromote')
            ->label('Promote selected')
            ->icon('heroicon-o-arrow-trending-up')
            ->color('success')
            ->schema([
                Select::make('school_class_id')
                    ->label('Next class')
                    ->options(fn (): array => self::schoolClassOptions())
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('academic_year_id')
                    ->label('Next academic year')
                    ->options(fn (): array => self::academicYearOptions())
                    ->searchable()
                    ->preload()
                    ->live()
                    ->required(),
                Select::make('term_id')
                    ->label('Term 1')
                    ->options(fn (Get $get): array => self::termOneOptions($get('academic_year_id')))
                    ->searchable()
                    ->preload()
                    ->required(),
                static::feeAmountInput(),
            ])
            ->requiresConfirmation()
            ->action(function (Collection $records, array $data): void {
                $nextClass = SchoolClass::query()->find($data['school_class_id']);
                $nextAcademicYear = AcademicYear::query()->find($data['academic_year_id']);
                $termOne = Term::query()->find($data['term_id']);

                if (! $nextClass || ! $nextAcademicYear || ! $termOne) {
                    Notification::make()
                        ->title('Unable to promote selected students')
                        ->body('The selected promotion target could not be found.')
                        ->danger()
                        ->send();

                    return;
                }

                $promotedCount = 0;
                $skippedCount = 0;

                if (method_exists($records, 'loadMissing')) {
                    $records->loadMissing('term');
                }

                foreach ($records as $record) {
                    if (! $record instanceof StudentEnrollment || $record->status !== 'active' || self::termSequence($record) !== 3) {
                        $skippedCount++;

                        continue;
                    }

                    try {
                        app(PromotionService::class)->promote(
                            $record,
                            $nextClass,
                            $nextAcademicYear,
                            $termOne,
                            self::feeAmountFromData($data),
                        );

                        $promotedCount++;
                    } catch (Throwable) {
                        $skippedCount++;
                    }
                }

                self::sendBulkResultNotification(
                    title: 'Selected students promoted',
                    successCount: $promotedCount,
                    skippedCount: $skippedCount,
                );
            })
            ->deselectRecordsAfterCompletion();
    }

    private static function termSequence(StudentEnrollment $record): int
    {
        return (int) ($record->term?->sequence ?? $record->term()->value('sequence'));
    }

    private static function feeAmountInput(): TextInput
    {
        return TextInput::make('fee_amount')
            ->label('New enrollment fee amount')
            ->numeric()
            ->minValue(0)
            ->prefix('GHS')
            ->helperText('Leave empty to copy the current enrollment fee amount.');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private static function feeAmountFromData(array $data): ?float
    {
        return filled($data['fee_amount'] ?? null)
            ? (float) $data['fee_amount']
            : null;
    }

    /**
     * @return array<int, string>
     */
    private static function schoolClassOptions(): array
    {
        return PanelSchool::scopeToCurrentSchools(SchoolClass::query())
            ->with('school')
            ->orderBy('school_id')
            ->orderBy('level_order')
            ->get()
            ->mapWithKeys(fn (SchoolClass $schoolClass): array => [
                $schoolClass->id => "{$schoolClass->school->name} - {$schoolClass->name}",
            ])
            ->all();
    }

    /**
     * @return array<int, string>
     */
    private static function academicYearOptions(): array
    {
        return PanelSchool::scopeToCurrentSchools(AcademicYear::query())
            ->with('school')
            ->orderBy('school_id')
            ->orderByDesc('starts_on')
            ->get()
            ->mapWithKeys(fn (AcademicYear $academicYear): array => [
                $academicYear->id => "{$academicYear->school->name} - {$academicYear->name}",
            ])
            ->all();
    }

    /**
     * @return array<int, string>
     */
    private static function termOneOptions(mixed $academicYearId): array
    {
        return PanelSchool::scopeToCurrentSchools(Term::query())
            ->with(['academicYear', 'school'])
            ->when($academicYearId, fn ($query) => $query->where('academic_year_id', $academicYearId))
            ->where('sequence', 1)
            ->orderBy('school_id')
            ->get()
            ->mapWithKeys(fn (Term $term): array => [
                $term->id => "{$term->school->name} - {$term->academicYear->name} - {$term->name}",
            ])
            ->all();
    }

    private static function sendBulkResultNotification(string $title, int $successCount, int $skippedCount): void
    {
        $notification = Notification::make()
            ->title($title)
            ->body("{$successCount} processed. {$skippedCount} skipped.");

        if ($successCount > 0 && $skippedCount === 0) {
            $notification->success();
        } elseif ($successCount > 0) {
            $notification->warning();
        } else {
            $notification->danger();
        }

        $notification->send();
    }
}
