<?php

use App\Models\AcademicYear;
use App\Models\Assessment;
use App\Models\ReportCard;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use App\Models\Term;
use App\Models\User;

function policyEnrollmentForSchool(School $school): StudentEnrollment
{
    $academicYear = AcademicYear::factory()->create(['school_id' => $school->id]);
    $schoolClass = SchoolClass::factory()->create([
        'school_id' => $school->id,
        'class_level' => 'jhs',
    ]);
    $term = Term::factory()->create([
        'school_id' => $school->id,
        'academic_year_id' => $academicYear->id,
        'sequence' => 1,
    ]);

    return StudentEnrollment::factory()->create([
        'school_id' => $school->id,
        'student_id' => Student::factory()->create(['school_id' => $school->id])->id,
        'school_class_id' => $schoolClass->id,
        'academic_year_id' => $academicYear->id,
        'term_id' => $term->id,
    ]);
}

test('owner can manage platform records', function () {
    $owner = User::factory()->create(['is_owner' => true]);
    $school = School::factory()->create();
    $student = Student::factory()->create(['school_id' => $school->id]);

    expect($owner->can('viewAny', School::class))->toBeTrue()
        ->and($owner->can('update', $school))->toBeTrue()
        ->and($owner->can('delete', $student))->toBeTrue();
});

test('headteacher can manage only records for their school', function () {
    $school = School::factory()->create();
    $otherSchool = School::factory()->create();
    $headteacher = User::factory()->create();
    $headteacher->schools()->attach($school, ['role' => 'headteacher']);

    $student = Student::factory()->create(['school_id' => $school->id]);
    $otherStudent = Student::factory()->create(['school_id' => $otherSchool->id]);

    expect($headteacher->can('create', Student::class))->toBeTrue()
        ->and($headteacher->can('update', $student))->toBeTrue()
        ->and($headteacher->can('view', $otherStudent))->toBeFalse()
        ->and($headteacher->can('delete', $otherStudent))->toBeFalse();
});

test('teachers can view assigned academic records only', function () {
    $school = School::factory()->create();
    $enrollment = policyEnrollmentForSchool($school);
    $otherEnrollment = policyEnrollmentForSchool($school);
    $teacherUser = User::factory()->create();
    $teacherUser->schools()->attach($school, ['role' => 'teacher']);
    $teacher = Teacher::factory()->create([
        'school_id' => $school->id,
        'user_id' => $teacherUser->id,
    ]);

    TeacherAssignment::query()->create([
        'school_id' => $school->id,
        'teacher_id' => $teacher->id,
        'school_class_id' => $enrollment->school_class_id,
        'assignment_type' => 'class_teacher',
        'academic_year_id' => $enrollment->academic_year_id,
    ]);

    $reportCard = ReportCard::factory()->create([
        'school_id' => $school->id,
        'student_enrollment_id' => $enrollment->id,
    ]);

    expect($teacherUser->can('view', $enrollment))->toBeTrue()
        ->and($teacherUser->can('update', $enrollment))->toBeFalse()
        ->and($teacherUser->can('view', $reportCard))->toBeTrue()
        ->and($teacherUser->can('view', $otherEnrollment))->toBeFalse();
});

test('subject teachers can update only their assigned subject assessments', function () {
    $school = School::factory()->create();
    $enrollment = policyEnrollmentForSchool($school);
    $teacherUser = User::factory()->create();
    $teacherUser->schools()->attach($school, ['role' => 'teacher']);
    $teacher = Teacher::factory()->create([
        'school_id' => $school->id,
        'user_id' => $teacherUser->id,
    ]);
    $assignedSubject = Subject::factory()->create(['school_id' => $school->id]);
    $otherSubject = Subject::factory()->create(['school_id' => $school->id]);

    TeacherAssignment::query()->create([
        'school_id' => $school->id,
        'teacher_id' => $teacher->id,
        'school_class_id' => $enrollment->school_class_id,
        'assignment_type' => 'subject_teacher',
        'subject_id' => $assignedSubject->id,
        'academic_year_id' => $enrollment->academic_year_id,
    ]);

    $assignedAssessment = Assessment::factory()->create([
        'school_id' => $school->id,
        'student_enrollment_id' => $enrollment->id,
        'subject_id' => $assignedSubject->id,
    ]);
    $otherAssessment = Assessment::factory()->create([
        'school_id' => $school->id,
        'student_enrollment_id' => $enrollment->id,
        'subject_id' => $otherSubject->id,
    ]);

    expect($teacherUser->can('update', $assignedAssessment))->toBeTrue()
        ->and($teacherUser->can('update', $otherAssessment))->toBeFalse()
        ->and($teacherUser->can('delete', $assignedAssessment))->toBeFalse();
});
