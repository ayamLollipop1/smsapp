<?php

namespace App\Filament\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Facades\DB;

trait ScopesToTeacherAssignments
{
    protected static function scopeEnrollmentsToTeacherAssignments(Builder $query): Builder
    {
        return $query->whereExists(function (QueryBuilder $subquery): void {
            $subquery
                ->selectRaw('1')
                ->from('teacher_assignments')
                ->join('teachers', 'teachers.id', '=', 'teacher_assignments.teacher_id')
                ->where('teachers.user_id', auth()->id())
                ->whereColumn('teacher_assignments.school_class_id', 'student_enrollments.school_class_id')
                ->whereColumn('teacher_assignments.academic_year_id', 'student_enrollments.academic_year_id');
        });
    }

    protected static function scopeAssessmentsToTeacherAssignments(Builder $query): Builder
    {
        return $query->whereExists(function (QueryBuilder $subquery): void {
            $subquery
                ->selectRaw('1')
                ->from('teacher_assignments')
                ->join('teachers', 'teachers.id', '=', 'teacher_assignments.teacher_id')
                ->join('student_enrollments', 'student_enrollments.id', '=', DB::raw('assessments.student_enrollment_id'))
                ->where('teachers.user_id', auth()->id())
                ->whereColumn('teacher_assignments.school_class_id', 'student_enrollments.school_class_id')
                ->whereColumn('teacher_assignments.academic_year_id', 'student_enrollments.academic_year_id')
                ->where(function (QueryBuilder $query): void {
                    $query
                        ->where('teacher_assignments.assignment_type', 'class_teacher')
                        ->orWhere(function (QueryBuilder $query): void {
                            $query
                                ->where('teacher_assignments.assignment_type', 'subject_teacher')
                                ->whereColumn('teacher_assignments.subject_id', 'assessments.subject_id');
                        });
                });
        });
    }

    protected static function scopeReportCardsToTeacherAssignments(Builder $query): Builder
    {
        return $query->whereExists(function (QueryBuilder $subquery): void {
            $subquery
                ->selectRaw('1')
                ->from('teacher_assignments')
                ->join('teachers', 'teachers.id', '=', 'teacher_assignments.teacher_id')
                ->join('student_enrollments', 'student_enrollments.id', '=', DB::raw('report_cards.student_enrollment_id'))
                ->where('teachers.user_id', auth()->id())
                ->whereColumn('teacher_assignments.school_class_id', 'student_enrollments.school_class_id')
                ->whereColumn('teacher_assignments.academic_year_id', 'student_enrollments.academic_year_id');
        });
    }
}
