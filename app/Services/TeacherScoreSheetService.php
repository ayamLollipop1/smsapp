<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\AssessmentRule;
use App\Models\SchoolClass;
use App\Models\StudentEnrollment;
use App\Models\Subject;
use App\Models\TeacherAssignment;
use App\Models\Term;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TeacherScoreSheetService
{
    /**
     * @return array<int, string>
     */
    public function classOptions(): array
    {
        return TeacherAssignment::query()
            ->join('teachers', 'teachers.id', '=', 'teacher_assignments.teacher_id')
            ->join('school_classes', 'school_classes.id', '=', 'teacher_assignments.school_class_id')
            ->where('teachers.user_id', auth()->id())
            ->orderBy('school_classes.level_order')
            ->pluck('school_classes.name', 'school_classes.id')
            ->all();
    }

    /**
     * @return array<int, string>
     */
    public function academicYearOptions(): array
    {
        return TeacherAssignment::query()
            ->join('teachers', 'teachers.id', '=', 'teacher_assignments.teacher_id')
            ->join('academic_years', 'academic_years.id', '=', 'teacher_assignments.academic_year_id')
            ->where('teachers.user_id', auth()->id())
            ->orderByDesc('academic_years.starts_on')
            ->pluck('academic_years.name', 'academic_years.id')
            ->all();
    }

    /**
     * @return array<int, string>
     */
    public function termOptions(?int $academicYearId): array
    {
        if ($academicYearId === null) {
            return [];
        }

        return Term::query()
            ->where('academic_year_id', $academicYearId)
            ->orderBy('sequence')
            ->pluck('name', 'id')
            ->all();
    }

    /**
     * @return array<int, string>
     */
    public function subjectOptions(?int $schoolClassId, ?int $academicYearId): array
    {
        if ($schoolClassId === null || $academicYearId === null) {
            return [];
        }

        $schoolClass = SchoolClass::query()->find($schoolClassId);

        if (! $schoolClass) {
            return [];
        }

        $query = Subject::query()
            ->where('subjects.school_id', $schoolClass->school_id)
            ->where('subjects.status', 'active')
            ->whereIn('subjects.applicable_level', $schoolClass->isJhs() ? ['jhs', 'both'] : ['primary', 'both']);

        if ($this->teacherHasClassTeacherAssignment($schoolClass, $academicYearId)) {
            return $query
                ->orderBy('subjects.name')
                ->pluck('subjects.name', 'subjects.id')
                ->all();
        }

        return $query
            ->whereExists(function (QueryBuilder $subquery) use ($schoolClassId, $academicYearId): void {
                $subquery
                    ->selectRaw('1')
                    ->from('teacher_assignments')
                    ->join('teachers', 'teachers.id', '=', 'teacher_assignments.teacher_id')
                    ->where('teachers.user_id', auth()->id())
                    ->where('teacher_assignments.school_class_id', $schoolClassId)
                    ->where('teacher_assignments.academic_year_id', $academicYearId)
                    ->where('teacher_assignments.assignment_type', 'subject_teacher')
                    ->whereColumn('teacher_assignments.subject_id', 'subjects.id');
            })
            ->orderBy('subjects.name')
            ->pluck('subjects.name', 'subjects.id')
            ->all();
    }

    /**
     * @param  array{school_class_id: int, academic_year_id: int, term_id: int}  $data
     */
    public function download(array $data): StreamedResponse
    {
        $enrollments = $this->assignedEnrollmentQuery($data)->with(['student', 'schoolClass', 'term'])->get();
        $rule = $enrollments->first() ? AssessmentRule::forEnrollment($enrollments->first()) : null;
        $components = $rule?->components ?? AssessmentRule::defaultComponents();
        $firstEnrollment = $enrollments->first();

        $filename = (string) str(collect([
            $firstEnrollment?->schoolClass?->name ?? 'class',
            $firstEnrollment?->term?->name ?? 'term',
            'score-sheet',
        ])->implode('-'))->slug()->append('.csv');

        return response()->streamDownload(function () use ($enrollments, $components): void {
            $output = fopen('php://output', 'w');

            fputcsv($output, [
                'unique_code',
                'student_name',
                ...collect($components)->pluck('key')->all(),
                'exam_raw_score',
            ]);

            foreach ($enrollments as $enrollment) {
                fputcsv($output, [
                    $enrollment->student->unique_code,
                    $enrollment->student->full_name,
                    ...collect($components)->map(fn (): null => null)->all(),
                    null,
                ]);
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    /**
     * @param  array{school_class_id: int, academic_year_id: int, term_id: int, subject_id: int, score_sheet: string}  $data
     */
    public function import(array $data): int
    {
        $path = Storage::disk('local')->path($data['score_sheet']);
        $handle = fopen($path, 'r');

        if ($handle === false) {
            throw new InvalidArgumentException('Unable to open uploaded score sheet.');
        }

        $header = fgetcsv($handle);

        if (! is_array($header)) {
            fclose($handle);

            throw new InvalidArgumentException('The uploaded score sheet is empty.');
        }

        $header = array_map(fn (string $value): string => trim($value, "\xEF\xBB\xBF \t\n\r\0\x0B"), $header);

        if (! in_array('unique_code', $header, true)) {
            fclose($handle);

            throw new InvalidArgumentException('The uploaded score sheet must include a unique_code column.');
        }

        $updatedCount = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count(array_filter($row, fn (mixed $value): bool => filled($value))) === 0) {
                continue;
            }

            $row = array_combine($header, array_slice(array_pad($row, count($header), null), 0, count($header)));

            if (! is_array($row) || blank($row['unique_code'] ?? null)) {
                continue;
            }

            $enrollment = $this->enrollmentQuery($data)
                ->with('schoolClass')
                ->whereHas('student', fn (Builder $query): Builder => $query->where('unique_code', trim((string) $row['unique_code'])))
                ->first();

            if (! $enrollment) {
                continue;
            }

            $rule = AssessmentRule::forEnrollment($enrollment);

            Assessment::query()->updateOrCreate(
                [
                    'student_enrollment_id' => $enrollment->id,
                    'subject_id' => $data['subject_id'],
                ],
                [
                    'school_id' => $enrollment->school_id,
                    'assessment_rule_id' => $rule->exists ? $rule->id : null,
                    'continuous_assessment_scores' => collect($rule->components)
                        ->map(fn (array $component): array => [
                            'key' => $component['key'],
                            'mark' => (float) ($row[$component['key']] ?? 0),
                        ])
                        ->all(),
                    'exam_raw_score' => (float) ($row['exam_raw_score'] ?? 0),
                ],
            );

            $updatedCount++;
        }

        fclose($handle);

        return $updatedCount;
    }

    /**
     * @param  array{school_class_id: int, academic_year_id: int, term_id: int, subject_id: int}  $data
     */
    private function enrollmentQuery(array $data): Builder
    {
        if (! array_key_exists($data['subject_id'], $this->subjectOptions($data['school_class_id'], $data['academic_year_id']))) {
            throw new InvalidArgumentException('You are not assigned to enter scores for the selected subject.');
        }

        return $this->assignedEnrollmentQuery($data);
    }

    /**
     * @param  array{school_class_id: int, academic_year_id: int, term_id: int}  $data
     */
    private function assignedEnrollmentQuery(array $data): Builder
    {
        return StudentEnrollment::query()
            ->where('school_class_id', $data['school_class_id'])
            ->where('academic_year_id', $data['academic_year_id'])
            ->where('term_id', $data['term_id'])
            ->where('status', 'active')
            ->whereExists(function (QueryBuilder $subquery): void {
                $subquery
                    ->selectRaw('1')
                    ->from('teacher_assignments')
                    ->join('teachers', 'teachers.id', '=', 'teacher_assignments.teacher_id')
                    ->where('teachers.user_id', auth()->id())
                    ->whereColumn('teacher_assignments.school_class_id', 'student_enrollments.school_class_id')
                    ->whereColumn('teacher_assignments.academic_year_id', 'student_enrollments.academic_year_id');
            });
    }

    private function teacherHasClassTeacherAssignment(SchoolClass $schoolClass, int $academicYearId): bool
    {
        return TeacherAssignment::query()
            ->join('teachers', 'teachers.id', '=', 'teacher_assignments.teacher_id')
            ->where('teachers.user_id', auth()->id())
            ->where('teacher_assignments.school_class_id', $schoolClass->id)
            ->where('teacher_assignments.academic_year_id', $academicYearId)
            ->where('teacher_assignments.assignment_type', 'class_teacher')
            ->exists();
    }
}
