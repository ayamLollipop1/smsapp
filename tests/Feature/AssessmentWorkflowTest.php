<?php

use App\Filament\Resources\StudentEnrollments\Pages\ListStudentEnrollments;
use App\Models\AcademicYear;
use App\Models\Assessment;
use App\Models\AssessmentRule;
use App\Models\Fee;
use App\Models\FeeTransaction;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use App\Models\Term;
use App\Models\User;
use App\Services\FeePaymentService;
use App\Services\PromotionService;
use App\Services\ReportCardGenerationService;
use App\Services\TeacherScoreSheetService;
use App\Services\TermMovementService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;

use function Pest\Laravel\assertDatabaseHas;

function createEnrollmentForTerm(int $sequence): StudentEnrollment
{
    $school = School::factory()->create();
    $academicYear = AcademicYear::factory()->create(['school_id' => $school->id]);
    $term = Term::factory()->create([
        'school_id' => $school->id,
        'academic_year_id' => $academicYear->id,
        'name' => "Term {$sequence}",
        'sequence' => $sequence,
    ]);

    return StudentEnrollment::factory()->create([
        'school_id' => $school->id,
        'student_id' => Student::factory()->create(['school_id' => $school->id])->id,
        'school_class_id' => SchoolClass::factory()->create(['school_id' => $school->id])->id,
        'academic_year_id' => $academicYear->id,
        'term_id' => $term->id,
    ]);
}

test('assessment totals follow the school class level rule', function () {
    $enrollment = createEnrollmentForTerm(1);
    $enrollment->load('schoolClass');
    $subject = Subject::factory()->create(['school_id' => $enrollment->school_id]);
    $rule = AssessmentRule::factory()->create([
        'school_id' => $enrollment->school_id,
        'class_level' => $enrollment->schoolClass->class_level,
        'components' => AssessmentRule::defaultComponents(),
        'continuous_assessment_weight' => 50,
        'exam_weight' => 50,
    ]);

    $assessment = Assessment::query()->create([
        'school_id' => $enrollment->school_id,
        'student_enrollment_id' => $enrollment->id,
        'subject_id' => $subject->id,
        'assessment_rule_id' => $rule->id,
        'continuous_assessment_scores' => [
            ['key' => 'class_test_1', 'mark' => 25],
            ['key' => 'class_test_2', 'mark' => 28],
            ['key' => 'homework', 'mark' => 19],
            ['key' => 'class_exercise', 'mark' => 15],
        ],
        'exam_raw_score' => 80,
    ]);

    expect((float) $assessment->continuous_assessment_percentage)->toBe(87.0)
        ->and((float) $assessment->continuous_assessment_score)->toBe(43.5)
        ->and((float) $assessment->exam_score)->toBe(40.0)
        ->and((float) $assessment->total_score)->toBe(83.5)
        ->and($assessment->grade)->toBe('A');

    expect(fn () => Assessment::query()->create([
        'school_id' => $enrollment->school_id,
        'student_enrollment_id' => $enrollment->id,
        'subject_id' => Subject::factory()->create(['school_id' => $enrollment->school_id])->id,
        'assessment_rule_id' => $rule->id,
        'continuous_assessment_scores' => [
            ['key' => 'class_test_1', 'mark' => 31],
        ],
        'exam_raw_score' => 70,
    ]))->toThrow(ValidationException::class);
});

test('term movement keeps class and year while moving to the next term', function () {
    $enrollment = createEnrollmentForTerm(1);
    Fee::factory()->create([
        'school_id' => $enrollment->school_id,
        'student_enrollment_id' => $enrollment->id,
        'amount' => 1200,
        'paid_amount' => 300,
    ]);
    $nextTerm = Term::factory()->create([
        'school_id' => $enrollment->school_id,
        'academic_year_id' => $enrollment->academic_year_id,
        'name' => 'Term 2',
        'sequence' => 2,
    ]);

    $nextEnrollment = app(TermMovementService::class)->moveToTerm($enrollment, $nextTerm);

    expect($nextEnrollment->student_id)->toBe($enrollment->student_id)
        ->and($nextEnrollment->school_class_id)->toBe($enrollment->school_class_id)
        ->and($nextEnrollment->academic_year_id)->toBe($enrollment->academic_year_id)
        ->and($nextEnrollment->term_id)->toBe($nextTerm->id);

    assertDatabaseHas(StudentEnrollment::class, [
        'id' => $enrollment->id,
        'status' => 'completed',
    ]);

    assertDatabaseHas(Fee::class, [
        'student_enrollment_id' => $nextEnrollment->id,
        'amount' => 1200,
        'paid_amount' => 0,
        'balance' => 1200,
        'status' => 'unpaid',
    ]);
});

test('bulk term movement moves selected active enrollments to the next term', function () {
    $school = School::factory()->create();
    $academicYear = AcademicYear::factory()->create(['school_id' => $school->id]);
    $schoolClass = SchoolClass::factory()->create(['school_id' => $school->id]);
    $termOne = Term::factory()->create([
        'school_id' => $school->id,
        'academic_year_id' => $academicYear->id,
        'name' => 'Term 1',
        'sequence' => 1,
    ]);
    $termTwo = Term::factory()->create([
        'school_id' => $school->id,
        'academic_year_id' => $academicYear->id,
        'name' => 'Term 2',
        'sequence' => 2,
    ]);
    $enrollments = Student::factory()
        ->count(2)
        ->create(['school_id' => $school->id])
        ->map(fn (Student $student): StudentEnrollment => StudentEnrollment::factory()->create([
            'school_id' => $school->id,
            'student_id' => $student->id,
            'school_class_id' => $schoolClass->id,
            'academic_year_id' => $academicYear->id,
            'term_id' => $termOne->id,
        ]));

    $this->actingAs(User::factory()->create(['is_owner' => true]));

    Livewire::test(ListStudentEnrollments::class)
        ->callTableBulkAction('bulkMoveToNextTerm', $enrollments)
        ->assertNotified();

    $enrollments->each(fn (StudentEnrollment $enrollment) => assertDatabaseHas(StudentEnrollment::class, [
        'id' => $enrollment->id,
        'status' => 'completed',
    ]));

    expect(StudentEnrollment::query()
        ->where('school_id', $school->id)
        ->where('academic_year_id', $academicYear->id)
        ->where('term_id', $termTwo->id)
        ->where('status', 'active')
        ->count())->toBe(2);
});

test('promotion is only allowed from term three and creates a fresh term one enrollment', function () {
    $enrollment = createEnrollmentForTerm(3);
    Fee::factory()->create([
        'school_id' => $enrollment->school_id,
        'student_enrollment_id' => $enrollment->id,
        'amount' => 1000,
    ]);
    $nextAcademicYear = AcademicYear::factory()->create(['school_id' => $enrollment->school_id]);
    $nextClass = SchoolClass::factory()->create([
        'school_id' => $enrollment->school_id,
        'level_order' => 99,
        'name' => 'Next Class',
    ]);
    $termOne = Term::factory()->create([
        'school_id' => $enrollment->school_id,
        'academic_year_id' => $nextAcademicYear->id,
        'name' => 'Term 1',
        'sequence' => 1,
    ]);

    $promotedEnrollment = app(PromotionService::class)->promote(
        $enrollment,
        $nextClass,
        $nextAcademicYear,
        $termOne,
        1500,
    );

    expect($promotedEnrollment->promoted_from_enrollment_id)->toBe($enrollment->id)
        ->and($promotedEnrollment->school_class_id)->toBe($nextClass->id)
        ->and($promotedEnrollment->academic_year_id)->toBe($nextAcademicYear->id)
        ->and($promotedEnrollment->term_id)->toBe($termOne->id);

    assertDatabaseHas(Fee::class, [
        'student_enrollment_id' => $promotedEnrollment->id,
        'amount' => 1500,
        'paid_amount' => 0,
        'balance' => 1500,
        'status' => 'unpaid',
    ]);

    expect(fn () => app(PromotionService::class)->promote(
        createEnrollmentForTerm(2),
        $nextClass,
        $nextAcademicYear,
        $termOne,
    ))->toThrow(InvalidArgumentException::class);
});

test('bulk promotion promotes selected term three enrollments', function () {
    $school = School::factory()->create();
    $academicYear = AcademicYear::factory()->create(['school_id' => $school->id]);
    $nextAcademicYear = AcademicYear::factory()->create(['school_id' => $school->id]);
    $currentClass = SchoolClass::factory()->create(['school_id' => $school->id]);
    $nextClass = SchoolClass::factory()->create(['school_id' => $school->id]);
    $termThree = Term::factory()->create([
        'school_id' => $school->id,
        'academic_year_id' => $academicYear->id,
        'name' => 'Term 3',
        'sequence' => 3,
    ]);
    $termOne = Term::factory()->create([
        'school_id' => $school->id,
        'academic_year_id' => $nextAcademicYear->id,
        'name' => 'Term 1',
        'sequence' => 1,
    ]);
    $enrollments = Student::factory()
        ->count(2)
        ->create(['school_id' => $school->id])
        ->map(fn (Student $student): StudentEnrollment => StudentEnrollment::factory()->create([
            'school_id' => $school->id,
            'student_id' => $student->id,
            'school_class_id' => $currentClass->id,
            'academic_year_id' => $academicYear->id,
            'term_id' => $termThree->id,
        ]));

    $this->actingAs(User::factory()->create(['is_owner' => true]));

    Livewire::test(ListStudentEnrollments::class)
        ->callTableBulkAction('bulkPromote', $enrollments, [
            'school_class_id' => $nextClass->id,
            'academic_year_id' => $nextAcademicYear->id,
            'term_id' => $termOne->id,
        ])
        ->assertNotified();

    $enrollments->each(fn (StudentEnrollment $enrollment) => assertDatabaseHas(StudentEnrollment::class, [
        'promoted_from_enrollment_id' => $enrollment->id,
        'school_class_id' => $nextClass->id,
        'academic_year_id' => $nextAcademicYear->id,
        'term_id' => $termOne->id,
        'status' => 'active',
    ]));
});

test('fee payments update balances and prevent overpayment', function () {
    $enrollment = createEnrollmentForTerm(1);
    $fee = Fee::factory()->create([
        'school_id' => $enrollment->school_id,
        'student_enrollment_id' => $enrollment->id,
        'amount' => 1000,
        'paid_amount' => 0,
        'balance' => 1000,
    ]);

    $chargeTransaction = $fee->transactions()->where('type', 'charge')->first();

    expect($chargeTransaction)->toBeInstanceOf(FeeTransaction::class)
        ->and((float) $chargeTransaction->amount)->toBe(1000.0)
        ->and($chargeTransaction->student_enrollment_id)->toBe($enrollment->id)
        ->and($chargeTransaction->fee_id)->toBe($fee->id);

    $payment = app(FeePaymentService::class)->recordPayment($fee, 400, paymentMethod: 'cash');

    $fee->refresh();

    expect((float) $fee->paid_amount)->toBe(400.0)
        ->and((float) $fee->balance)->toBe(600.0)
        ->and($fee->status)->toBe('partial');

    assertDatabaseHas('fee_payments', [
        'fee_id' => $fee->id,
        'student_enrollment_id' => $enrollment->id,
    ]);

    $transaction = $payment->feeTransaction()->first();

    expect($transaction)->toBeInstanceOf(FeeTransaction::class)
        ->and((float) $transaction->amount)->toBe(400.0)
        ->and($transaction->student_enrollment_id)->toBe($enrollment->id)
        ->and($transaction->fee_id)->toBe($fee->id)
        ->and($transaction->type)->toBe('payment');

    expect($enrollment->feeTransactions()->whereKey($transaction->id)->exists())->toBeTrue()
        ->and($enrollment->student->feeTransactions()->whereKey($transaction->id)->exists())->toBeTrue();

    expect($enrollment->student->feePayments()->whereKey($payment->id)->exists())->toBeTrue();

    expect($fee->transactions()->count())->toBe(2);

    expect(fn () => app(FeePaymentService::class)->recordPayment($fee, 700))
        ->toThrow(InvalidArgumentException::class);
});

test('report card generation summarizes assessment scores', function () {
    $enrollment = createEnrollmentForTerm(1);

    Assessment::factory()->create([
        'school_id' => $enrollment->school_id,
        'student_enrollment_id' => $enrollment->id,
        'subject_id' => Subject::factory()->create(['school_id' => $enrollment->school_id])->id,
        'continuous_assessment_scores' => [
            ['key' => 'class_test_1', 'mark' => 24],
            ['key' => 'class_test_2', 'mark' => 24],
            ['key' => 'homework', 'mark' => 16],
            ['key' => 'class_exercise', 'mark' => 16],
        ],
        'exam_raw_score' => 60,
    ]);

    Assessment::factory()->create([
        'school_id' => $enrollment->school_id,
        'student_enrollment_id' => $enrollment->id,
        'subject_id' => Subject::factory()->create(['school_id' => $enrollment->school_id])->id,
        'continuous_assessment_scores' => [
            ['key' => 'class_test_1', 'mark' => 27],
            ['key' => 'class_test_2', 'mark' => 27],
            ['key' => 'homework', 'mark' => 18],
            ['key' => 'class_exercise', 'mark' => 18],
        ],
        'exam_raw_score' => 90,
    ]);

    $reportCard = app(ReportCardGenerationService::class)->generate($enrollment, [
        'teacher_remark' => 'Good progress.',
    ]);

    expect((float) $reportCard->total_score)->toBe(160.0)
        ->and((float) $reportCard->average_score)->toBe(80.0)
        ->and($reportCard->teacher_remark)->toBe('Good progress.');
});

test('admin and assigned teachers can print report cards with all subject assessments', function () {
    $enrollment = createEnrollmentForTerm(1);
    $english = Subject::factory()->create([
        'school_id' => $enrollment->school_id,
        'name' => 'English Language',
        'code' => 'ENG-PRINT',
    ]);
    $math = Subject::factory()->create([
        'school_id' => $enrollment->school_id,
        'name' => 'Mathematics',
        'code' => 'MAT-PRINT',
    ]);

    Assessment::factory()->create([
        'school_id' => $enrollment->school_id,
        'student_enrollment_id' => $enrollment->id,
        'subject_id' => $english->id,
        'continuous_assessment_scores' => [
            ['key' => 'class_test_1', 'mark' => 24],
            ['key' => 'class_test_2', 'mark' => 24],
            ['key' => 'homework', 'mark' => 16],
            ['key' => 'class_exercise', 'mark' => 16],
        ],
        'exam_raw_score' => 60,
    ]);
    Assessment::factory()->create([
        'school_id' => $enrollment->school_id,
        'student_enrollment_id' => $enrollment->id,
        'subject_id' => $math->id,
        'continuous_assessment_scores' => [
            ['key' => 'class_test_1', 'mark' => 27],
            ['key' => 'class_test_2', 'mark' => 27],
            ['key' => 'homework', 'mark' => 18],
            ['key' => 'class_exercise', 'mark' => 18],
        ],
        'exam_raw_score' => 90,
    ]);

    $reportCard = app(ReportCardGenerationService::class)->generate($enrollment);
    $owner = User::factory()->create(['is_owner' => true]);
    $teacherUser = User::factory()->create();
    $teacher = Teacher::factory()->create([
        'school_id' => $enrollment->school_id,
        'user_id' => $teacherUser->id,
    ]);
    $teacherUser->schools()->attach($enrollment->school_id, ['role' => 'teacher']);
    TeacherAssignment::query()->create([
        'school_id' => $enrollment->school_id,
        'teacher_id' => $teacher->id,
        'school_class_id' => $enrollment->school_class_id,
        'assignment_type' => 'class_teacher',
        'academic_year_id' => $enrollment->academic_year_id,
    ]);

    $this->actingAs($owner)
        ->get(route('report-cards.print', $reportCard))
        ->assertOk()
        ->assertSee('Student Report Card')
        ->assertSee('English Language')
        ->assertSee('Mathematics')
        ->assertSee('CA Score (50%)')
        ->assertSee('Exam Score (50%)')
        ->assertSee('Final Score')
        ->assertDontSee('Class test 1')
        ->assertDontSee('CA %')
        ->assertDontSee('Exam Raw');

    $this->actingAs($owner)
        ->get(route('report-cards.print', [
            'reportCard' => $reportCard,
            'show_components' => 1,
            'show_ca_percentage' => 1,
            'show_exam_raw' => 1,
        ]))
        ->assertOk()
        ->assertSee('Class test 1')
        ->assertSee('CA %')
        ->assertSee('Exam Raw');

    $this->actingAs($teacherUser)
        ->get(route('report-cards.print', $reportCard))
        ->assertOk()
        ->assertSee('Print / Save as PDF')
        ->assertSee($enrollment->student->full_name);
});

test('only one class teacher can be assigned to a class for an academic year', function () {
    $enrollment = createEnrollmentForTerm(1);
    $teacher = Teacher::factory()->create(['school_id' => $enrollment->school_id]);

    TeacherAssignment::query()->create([
        'school_id' => $enrollment->school_id,
        'teacher_id' => $teacher->id,
        'school_class_id' => $enrollment->school_class_id,
        'assignment_type' => 'class_teacher',
        'academic_year_id' => $enrollment->academic_year_id,
    ]);

    expect(fn () => TeacherAssignment::query()->create([
        'school_id' => $enrollment->school_id,
        'teacher_id' => Teacher::factory()->create(['school_id' => $enrollment->school_id])->id,
        'school_class_id' => $enrollment->school_class_id,
        'assignment_type' => 'class_teacher',
        'academic_year_id' => $enrollment->academic_year_id,
    ]))->toThrow(ValidationException::class);
});

test('a jhs teacher can be assigned to multiple subjects but a class subject has one teacher', function () {
    $enrollment = createEnrollmentForTerm(1);
    $teacher = Teacher::factory()->create(['school_id' => $enrollment->school_id]);
    $english = Subject::factory()->create([
        'school_id' => $enrollment->school_id,
        'name' => 'JHS English',
        'code' => 'JHS-ENG',
    ]);
    $math = Subject::factory()->create([
        'school_id' => $enrollment->school_id,
        'name' => 'JHS Mathematics',
        'code' => 'JHS-MATH',
    ]);

    TeacherAssignment::query()->create([
        'school_id' => $enrollment->school_id,
        'teacher_id' => $teacher->id,
        'school_class_id' => $enrollment->school_class_id,
        'assignment_type' => 'subject_teacher',
        'subject_id' => $english->id,
        'academic_year_id' => $enrollment->academic_year_id,
    ]);

    TeacherAssignment::query()->create([
        'school_id' => $enrollment->school_id,
        'teacher_id' => $teacher->id,
        'school_class_id' => $enrollment->school_class_id,
        'assignment_type' => 'subject_teacher',
        'subject_id' => $math->id,
        'academic_year_id' => $enrollment->academic_year_id,
    ]);

    expect(TeacherAssignment::query()->where('teacher_id', $teacher->id)->count())->toBe(2);

    expect(fn () => TeacherAssignment::query()->create([
        'school_id' => $enrollment->school_id,
        'teacher_id' => Teacher::factory()->create(['school_id' => $enrollment->school_id])->id,
        'school_class_id' => $enrollment->school_class_id,
        'assignment_type' => 'subject_teacher',
        'subject_id' => $english->id,
        'academic_year_id' => $enrollment->academic_year_id,
    ]))->toThrow(ValidationException::class);
});

test('assessments only allow subjects that apply to the enrolled class level', function () {
    $enrollment = createEnrollmentForTerm(1);
    $enrollment->schoolClass->update(['class_level' => 'lower_primary']);

    $jhsSubject = Subject::factory()->create([
        'school_id' => $enrollment->school_id,
        'name' => 'JHS Integrated Science',
        'code' => 'JHS-SCI',
        'applicable_level' => 'jhs',
    ]);

    expect(fn () => Assessment::query()->create([
        'school_id' => $enrollment->school_id,
        'student_enrollment_id' => $enrollment->id,
        'subject_id' => $jhsSubject->id,
        'continuous_assessment_scores' => [
            ['key' => 'class_test_1', 'mark' => 20],
        ],
        'exam_raw_score' => 50,
    ]))->toThrow(ValidationException::class);
});

test('teacher subject assignments only allow subjects that apply to the selected class level', function () {
    $enrollment = createEnrollmentForTerm(1);
    $enrollment->schoolClass->update(['class_level' => 'jhs']);

    $primarySubject = Subject::factory()->create([
        'school_id' => $enrollment->school_id,
        'name' => 'Primary Creative Arts',
        'code' => 'PRI-ART',
        'applicable_level' => 'primary',
    ]);

    expect(fn () => TeacherAssignment::query()->create([
        'school_id' => $enrollment->school_id,
        'teacher_id' => Teacher::factory()->create(['school_id' => $enrollment->school_id])->id,
        'school_class_id' => $enrollment->school_class_id,
        'assignment_type' => 'subject_teacher',
        'subject_id' => $primarySubject->id,
        'academic_year_id' => $enrollment->academic_year_id,
    ]))->toThrow(ValidationException::class);
});

test('class teachers can enter scores for every applicable subject in their class', function () {
    $enrollment = createEnrollmentForTerm(1);
    $enrollment->schoolClass->update(['class_level' => 'jhs']);

    $user = User::factory()->create();
    $teacher = Teacher::factory()->create([
        'school_id' => $enrollment->school_id,
        'user_id' => $user->id,
    ]);
    $english = Subject::factory()->create([
        'school_id' => $enrollment->school_id,
        'name' => 'JHS English',
        'code' => 'JHS-ENG',
        'applicable_level' => 'jhs',
    ]);
    $science = Subject::factory()->create([
        'school_id' => $enrollment->school_id,
        'name' => 'Integrated Science',
        'code' => 'JHS-SCI',
        'applicable_level' => 'jhs',
    ]);

    TeacherAssignment::query()->create([
        'school_id' => $enrollment->school_id,
        'teacher_id' => $teacher->id,
        'school_class_id' => $enrollment->school_class_id,
        'assignment_type' => 'class_teacher',
        'academic_year_id' => $enrollment->academic_year_id,
    ]);

    $this->actingAs($user);

    $options = app(TeacherScoreSheetService::class)->subjectOptions(
        $enrollment->school_class_id,
        $enrollment->academic_year_id,
    );

    expect(array_key_exists($english->id, $options))->toBeTrue()
        ->and(array_key_exists($science->id, $options))->toBeTrue();
});

test('score sheet download only includes student codes names and score columns', function () {
    $enrollment = createEnrollmentForTerm(1);
    $enrollment->student->update(['unique_code' => 'STU-0001']);
    $user = User::factory()->create();
    $teacher = Teacher::factory()->create([
        'school_id' => $enrollment->school_id,
        'user_id' => $user->id,
    ]);

    TeacherAssignment::query()->create([
        'school_id' => $enrollment->school_id,
        'teacher_id' => $teacher->id,
        'school_class_id' => $enrollment->school_class_id,
        'assignment_type' => 'class_teacher',
        'academic_year_id' => $enrollment->academic_year_id,
    ]);

    $this->actingAs($user);

    $response = app(TeacherScoreSheetService::class)->download([
        'school_class_id' => $enrollment->school_class_id,
        'academic_year_id' => $enrollment->academic_year_id,
        'term_id' => $enrollment->term_id,
    ]);

    ob_start();
    $response->sendContent();
    $content = ob_get_clean();
    $rows = array_map('str_getcsv', preg_split('/\r\n|\r|\n/', trim((string) $content)));

    expect($rows[0])->toBe([
        'unique_code',
        'student_name',
        'class_test_1',
        'class_test_2',
        'homework',
        'class_exercise',
        'exam_raw_score',
    ])
        ->and($rows[1][0])->toBe('STU-0001')
        ->and($rows[1][1])->toBe($enrollment->student->full_name)
        ->and($rows[1][2])->toBe('');
});

test('score sheet import matches students by unique code within the selected enrollment context', function () {
    Storage::fake('local');

    $enrollment = createEnrollmentForTerm(1);
    $enrollment->student->update(['unique_code' => 'STU-0002']);
    $user = User::factory()->create();
    $teacher = Teacher::factory()->create([
        'school_id' => $enrollment->school_id,
        'user_id' => $user->id,
    ]);
    $subject = Subject::factory()->create(['school_id' => $enrollment->school_id]);

    TeacherAssignment::query()->create([
        'school_id' => $enrollment->school_id,
        'teacher_id' => $teacher->id,
        'school_class_id' => $enrollment->school_class_id,
        'assignment_type' => 'class_teacher',
        'academic_year_id' => $enrollment->academic_year_id,
    ]);

    Storage::disk('local')->put(
        'score-sheet-imports/scores.csv',
        implode(PHP_EOL, [
            'unique_code,student_name,class_test_1,class_test_2,homework,class_exercise,exam_raw_score',
            'STU-0002,Student Name,25,28,19,15,80',
        ]),
    );

    $this->actingAs($user);

    $updatedCount = app(TeacherScoreSheetService::class)->import([
        'school_class_id' => $enrollment->school_class_id,
        'academic_year_id' => $enrollment->academic_year_id,
        'term_id' => $enrollment->term_id,
        'subject_id' => $subject->id,
        'score_sheet' => 'score-sheet-imports/scores.csv',
    ]);

    $assessment = Assessment::query()
        ->where('student_enrollment_id', $enrollment->id)
        ->where('subject_id', $subject->id)
        ->first();

    expect($updatedCount)->toBe(1)
        ->and($assessment)->not->toBeNull()
        ->and((float) $assessment->total_score)->toBe(83.5);
});
