<?php

namespace App\Support;

use App\Models\StudentEnrollment;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;

class PanelSchool
{
    public static function isOwnerPanel(): bool
    {
        return Filament::getCurrentPanel()?->getId() === 'admin';
    }

    public static function roleForCurrentPanel(): ?string
    {
        return match (Filament::getCurrentPanel()?->getId()) {
            'app' => 'headteacher',
            'teacher' => 'teacher',
            default => null,
        };
    }

    public static function currentSchoolId(?User $user = null): ?int
    {
        $role = self::roleForCurrentPanel();

        if ($role === null) {
            return null;
        }

        return ($user ?? auth()->user())
            ?->schools()
            ->wherePivot('role', $role)
            ->value('schools.id');
    }

    public static function scopeToCurrentSchools(Builder $query, ?User $user = null): Builder
    {
        $role = self::roleForCurrentPanel();

        if ($role === null) {
            return $query;
        }

        return $query->whereIn(
            'school_id',
            ($user ?? auth()->user())?->schools()->wherePivot('role', $role)->pluck('schools.id') ?? [],
        );
    }

    public static function scopeStudentEnrollmentsForCurrentPanel(Builder $query): Builder
    {
        $query = self::scopeToCurrentSchools($query);

        if (Filament::getCurrentPanel()?->getId() !== 'teacher') {
            return $query;
        }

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

    public static function scopeSubjectsForEnrollmentForCurrentPanel(Builder $query, ?StudentEnrollment $studentEnrollment): Builder
    {
        $query = self::scopeToCurrentSchools($query);

        if ($studentEnrollment === null) {
            return $query;
        }

        $studentEnrollment->loadMissing('schoolClass');

        $query->whereIn(
            'applicable_level',
            $studentEnrollment->schoolClass->isJhs()
                ? ['jhs', 'both']
                : ['primary', 'both'],
        );

        if (Filament::getCurrentPanel()?->getId() !== 'teacher') {
            return $query;
        }

        return $query->whereExists(function (QueryBuilder $subquery) use ($studentEnrollment): void {
            $subquery
                ->selectRaw('1')
                ->from('teacher_assignments')
                ->join('teachers', 'teachers.id', '=', 'teacher_assignments.teacher_id')
                ->where('teachers.user_id', auth()->id())
                ->where('teacher_assignments.school_class_id', $studentEnrollment->school_class_id)
                ->where('teacher_assignments.academic_year_id', $studentEnrollment->academic_year_id)
                ->where(function (QueryBuilder $query): void {
                    $query
                        ->where('teacher_assignments.assignment_type', 'class_teacher')
                        ->orWhere(function (QueryBuilder $query): void {
                            $query
                                ->where('teacher_assignments.assignment_type', 'subject_teacher')
                                ->whereColumn('teacher_assignments.subject_id', 'subjects.id');
                        });
                });
        });
    }
}
