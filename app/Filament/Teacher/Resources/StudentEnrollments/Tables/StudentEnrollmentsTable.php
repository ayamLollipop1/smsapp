<?php

namespace App\Filament\Teacher\Resources\StudentEnrollments\Tables;

use App\Services\TeacherScoreSheetService;
use App\Support\PanelSchool;
use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Throwable;

class StudentEnrollmentsTable extends \App\Filament\Resources\StudentEnrollments\Tables\StudentEnrollmentsTable
{
    public static function configure(Table $table): Table
    {
        return parent::configure($table)
            ->headerActions([
                static::downloadScoreSheetAction(),
                static::uploadScoreSheetAction(),
            ])
            ->toolbarActions([]);
    }

    protected static function hasSchoolFilter(): bool
    {
        return false;
    }

    protected static function relatedSchoolRecordQuery(): ?Closure
    {
        return fn (Builder $query): Builder => PanelSchool::scopeToCurrentSchools($query);
    }

    protected static function canManageAcademicMovement(): bool
    {
        return false;
    }

    private static function downloadScoreSheetAction(): Action
    {
        return Action::make('downloadScoreSheet')
            ->label('Download score sheet')
            ->icon('heroicon-o-arrow-down-tray')
            ->schema(static::scoreSheetDownloadContextSchema())
            ->action(fn (array $data) => app(TeacherScoreSheetService::class)->download($data));
    }

    private static function uploadScoreSheetAction(): Action
    {
        return Action::make('uploadScoreSheet')
            ->label('Upload score sheet')
            ->icon('heroicon-o-arrow-up-tray')
            ->schema([
                ...static::scoreSheetUploadContextSchema(),
                FileUpload::make('score_sheet')
                    ->label('Completed score sheet')
                    ->disk('local')
                    ->directory('score-sheet-imports')
                    ->acceptedFileTypes(['text/csv', 'text/plain', 'application/vnd.ms-excel'])
                    ->required(),
            ])
            ->action(function (array $data): void {
                try {
                    $updatedCount = app(TeacherScoreSheetService::class)->import($data);

                    Notification::make()
                        ->title('Score sheet uploaded')
                        ->body("{$updatedCount} assessment records were saved.")
                        ->success()
                        ->send();
                } catch (Throwable $exception) {
                    Notification::make()
                        ->title('Score sheet upload failed')
                        ->body($exception->getMessage())
                        ->danger()
                        ->send();
                }
            });
    }

    /**
     * @return array<int, Select>
     */
    private static function scoreSheetDownloadContextSchema(): array
    {
        return [
            ...static::baseScoreSheetContextSchema(),
        ];
    }

    /**
     * @return array<int, Select>
     */
    private static function scoreSheetUploadContextSchema(): array
    {
        return [
            ...static::baseScoreSheetContextSchema(),
            Select::make('subject_id')
                ->label('Subject')
                ->options(fn (Get $get): array => app(TeacherScoreSheetService::class)->subjectOptions(
                    $get('school_class_id'),
                    $get('academic_year_id'),
                ))
                ->searchable()
                ->required(),
        ];
    }

    /**
     * @return array<int, Select>
     */
    private static function baseScoreSheetContextSchema(): array
    {
        return [
            Select::make('school_class_id')
                ->label('Class')
                ->options(fn (): array => app(TeacherScoreSheetService::class)->classOptions())
                ->searchable()
                ->live()
                ->required(),
            Select::make('academic_year_id')
                ->label('Academic year')
                ->options(fn (): array => app(TeacherScoreSheetService::class)->academicYearOptions())
                ->searchable()
                ->live()
                ->required(),
            Select::make('term_id')
                ->label('Term')
                ->options(fn (Get $get): array => app(TeacherScoreSheetService::class)->termOptions($get('academic_year_id')))
                ->searchable()
                ->required(),
        ];
    }
}
