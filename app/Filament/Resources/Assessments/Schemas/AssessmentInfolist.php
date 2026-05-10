<?php

namespace App\Filament\Resources\Assessments\Schemas;

use App\Models\Assessment;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AssessmentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Assessment')
                    ->schema([
                        Grid::make(2)->schema([
                            TextEntry::make('studentEnrollment.student.full_name')->label('Student'),
                            TextEntry::make('studentEnrollment.schoolClass.name')->label('Class'),
                            TextEntry::make('subject.name')->label('Subject'),
                            TextEntry::make('studentEnrollment.term.name')->label('Term'),
                            TextEntry::make('studentEnrollment.academicYear.name')->label('Academic year'),
                            TextEntry::make('continuous_assessment_scores')
                                ->label('Continuous assessment')
                                ->state(fn (Assessment $record): string => self::formatContinuousAssessmentScores($record->continuous_assessment_scores))
                                ->columnSpanFull(),
                            TextEntry::make('continuous_assessment_percentage')->label('CA percentage')->numeric(2),
                            TextEntry::make('continuous_assessment_score')->label('CA final')->numeric(2),
                            TextEntry::make('exam_raw_score')->label('Exam mark')->numeric(2),
                            TextEntry::make('exam_score')->label('Exam final')->numeric(2),
                            TextEntry::make('total_score')->label('Final score')->numeric(2),
                            TextEntry::make('grade')->badge(),
                            TextEntry::make('remark')->columnSpanFull(),
                        ]),
                    ]),
            ]);
    }

    private static function formatContinuousAssessmentScores(mixed $state): string
    {
        if (is_string($state)) {
            $decodedState = json_decode($state, true);
            $state = is_array($decodedState) ? $decodedState : [];
        }

        if (! is_array($state)) {
            return 'No component scores recorded';
        }

        if (array_key_exists('mark', $state) || array_key_exists('label', $state)) {
            return self::formatContinuousAssessmentScore($state);
        }

        $scores = collect($state)
            ->filter(fn (mixed $score): bool => is_array($score))
            ->map(fn (array $score): string => self::formatContinuousAssessmentScore($score))
            ->implode(', ');

        return filled($scores) ? $scores : 'No component scores recorded';
    }

    /**
     * @param  array<string, mixed>  $score
     */
    private static function formatContinuousAssessmentScore(array $score): string
    {
        $label = $score['label'] ?? $score['key'] ?? 'Component';
        $mark = $score['mark'] ?? 0;
        $maxScore = $score['max_score'] ?? 100;
        $percentage = $score['percentage'] ?? 0;
        $finalScore = $score['final_score'] ?? null;

        $summary = "{$label}: {$mark}/{$maxScore} = {$percentage}%";

        return $finalScore === null ? $summary : "{$summary} (final {$finalScore})";
    }
}
