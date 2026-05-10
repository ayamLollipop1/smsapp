<?php

namespace App\Policies\Concerns;

use App\Models\Assessment;
use App\Models\ReportCard;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\TeacherAssignment;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

trait AuthorizesSchoolRecords
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->is_owner ? true : null;
    }

    protected function hasAnySchoolRole(User $user, array|string $roles): bool
    {
        return $user->schools()
            ->wherePivotIn('role', (array) $roles)
            ->exists();
    }

    protected function hasSchoolRole(User $user, int $schoolId, array|string $roles): bool
    {
        return $user->schools()
            ->whereKey($schoolId)
            ->wherePivotIn('role', (array) $roles)
            ->exists();
    }

    protected function managesSchoolRecord(User $user, Model $record): bool
    {
        $schoolId = $this->schoolIdFor($record);

        return $schoolId !== null && $this->hasSchoolRole($user, $schoolId, 'headteacher');
    }

    protected function schoolIdFor(Model $record): ?int
    {
        if ($record->getAttribute('school_id') !== null) {
            return (int) $record->getAttribute('school_id');
        }

        if ($record->getKey() !== null && $record::class === School::class) {
            return (int) $record->getKey();
        }

        return null;
    }

    protected function canViewAssignedStudent(User $user, Student $student): bool
    {
        return StudentEnrollment::query()
            ->where('student_id', $student->id)
            ->whereExists(fn ($query) => $this->teacherAssignmentExistsQuery($query, $user))
            ->exists();
    }

    protected function canViewAssignedEnrollment(User $user, StudentEnrollment $studentEnrollment): bool
    {
        return StudentEnrollment::query()
            ->whereKey($studentEnrollment->id)
            ->whereExists(fn ($query) => $this->teacherAssignmentExistsQuery($query, $user))
            ->exists();
    }

    protected function canViewAssignedAssessment(User $user, Assessment $assessment): bool
    {
        return Assessment::query()
            ->whereKey($assessment->id)
            ->whereExists(fn ($query) => $this->teacherAssessmentAssignmentExistsQuery($query, $user))
            ->exists();
    }

    protected function canManageAssignedAssessment(User $user, Assessment $assessment): bool
    {
        return $this->canViewAssignedAssessment($user, $assessment);
    }

    protected function canViewAssignedReportCard(User $user, ReportCard $reportCard): bool
    {
        return ReportCard::query()
            ->whereKey($reportCard->id)
            ->whereExists(fn ($query) => $this->teacherReportCardAssignmentExistsQuery($query, $user))
            ->exists();
    }

    protected function canViewOwnTeacherAssignment(User $user, TeacherAssignment $teacherAssignment): bool
    {
        return $teacherAssignment->teacher()
            ->where('user_id', $user->id)
            ->exists();
    }

    protected function teacherAssignmentExistsQuery($query, User $user): void
    {
        $query
            ->selectRaw('1')
            ->from('teacher_assignments')
            ->join('teachers', 'teachers.id', '=', 'teacher_assignments.teacher_id')
            ->where('teachers.user_id', $user->id)
            ->whereColumn('teacher_assignments.school_class_id', 'student_enrollments.school_class_id')
            ->whereColumn('teacher_assignments.academic_year_id', 'student_enrollments.academic_year_id');
    }

    protected function teacherAssessmentAssignmentExistsQuery($query, User $user): void
    {
        $query
            ->selectRaw('1')
            ->from('teacher_assignments')
            ->join('teachers', 'teachers.id', '=', 'teacher_assignments.teacher_id')
            ->join('student_enrollments', 'student_enrollments.id', '=', 'assessments.student_enrollment_id')
            ->where('teachers.user_id', $user->id)
            ->whereColumn('teacher_assignments.school_class_id', 'student_enrollments.school_class_id')
            ->whereColumn('teacher_assignments.academic_year_id', 'student_enrollments.academic_year_id')
            ->where(function ($query): void {
                $query
                    ->where('teacher_assignments.assignment_type', 'class_teacher')
                    ->orWhere(function ($query): void {
                        $query
                            ->where('teacher_assignments.assignment_type', 'subject_teacher')
                            ->whereColumn('teacher_assignments.subject_id', 'assessments.subject_id');
                    });
            });
    }

    protected function teacherReportCardAssignmentExistsQuery($query, User $user): void
    {
        $query
            ->selectRaw('1')
            ->from('teacher_assignments')
            ->join('teachers', 'teachers.id', '=', 'teacher_assignments.teacher_id')
            ->join('student_enrollments', 'student_enrollments.id', '=', 'report_cards.student_enrollment_id')
            ->where('teachers.user_id', $user->id)
            ->whereColumn('teacher_assignments.school_class_id', 'student_enrollments.school_class_id')
            ->whereColumn('teacher_assignments.academic_year_id', 'student_enrollments.academic_year_id');
    }
}
