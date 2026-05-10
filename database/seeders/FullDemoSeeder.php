<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Assessment;
use App\Models\AssessmentRule;
use App\Models\Fee;
use App\Models\GradingScale;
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
use App\Services\ReportCardGenerationService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class FullDemoSeeder extends Seeder
{
    private const PASSWORD = 'password';

    /**
     * Seed a full two-school demo dataset for local testing.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@lollitech.test'],
            [
                'name' => 'Platform Admin',
                'password' => self::PASSWORD,
                'is_owner' => true,
            ],
        );

        collect($this->schools())->each(fn (array $schoolData): mixed => $this->seedSchool($schoolData));
    }

    /**
     * @param  array{name: string, code: string, email: string, phone: string, address: string, headteacher: array{name: string, email: string}, teacher_prefix: string}  $schoolData
     */
    private function seedSchool(array $schoolData): void
    {
        $school = School::query()->updateOrCreate(
            ['code' => $schoolData['code']],
            [
                'name' => $schoolData['name'],
                'email' => $schoolData['email'],
                'phone' => $schoolData['phone'],
                'address' => $schoolData['address'],
                'is_active' => true,
            ],
        );

        $headteacher = User::query()->updateOrCreate(
            ['email' => $schoolData['headteacher']['email']],
            [
                'name' => $schoolData['headteacher']['name'],
                'password' => self::PASSWORD,
                'is_owner' => false,
            ],
        );
        $headteacher->schools()->syncWithoutDetaching([$school->id => ['role' => 'headteacher']]);

        $academicYear = $this->seedAcademicYear($school);
        $terms = $this->seedTerms($school, $academicYear);
        $classes = $this->seedClasses($school);
        $subjects = $this->seedSubjects($school);
        $this->seedAssessmentRules($school);
        $this->seedGradingScales($school);
        $teachers = $this->seedTeachers($school, $schoolData['teacher_prefix']);
        $this->seedTeacherAssignments($school, $academicYear, $classes, $subjects, $teachers);

        $termOne = $terms->firstWhere('sequence', 1);

        $classes->each(function (SchoolClass $schoolClass) use ($school, $academicYear, $termOne, $subjects): void {
            $enrollments = $this->seedStudentsAndEnrollments($school, $schoolClass, $academicYear, $termOne);
            $this->seedFees($enrollments);
            $this->seedAssessmentsAndReportCards($schoolClass, $subjects, $enrollments);
        });
    }

    private function seedAcademicYear(School $school): AcademicYear
    {
        return AcademicYear::query()->updateOrCreate(
            [
                'school_id' => $school->id,
                'name' => '2025/2026',
            ],
            [
                'starts_on' => '2025-09-01',
                'ends_on' => '2026-07-31',
                'is_active' => true,
            ],
        );
    }

    /**
     * @return Collection<int, Term>
     */
    private function seedTerms(School $school, AcademicYear $academicYear): Collection
    {
        return collect([
            ['name' => 'Term 1', 'sequence' => 1, 'starts_on' => '2025-09-01', 'ends_on' => '2025-12-12', 'is_active' => true],
            ['name' => 'Term 2', 'sequence' => 2, 'starts_on' => '2026-01-12', 'ends_on' => '2026-04-10', 'is_active' => false],
            ['name' => 'Term 3', 'sequence' => 3, 'starts_on' => '2026-05-04', 'ends_on' => '2026-07-31', 'is_active' => false],
        ])->map(fn (array $termData): Term => Term::query()->updateOrCreate(
            [
                'school_id' => $school->id,
                'academic_year_id' => $academicYear->id,
                'sequence' => $termData['sequence'],
            ],
            $termData,
        ));
    }

    /**
     * @return Collection<int, SchoolClass>
     */
    private function seedClasses(School $school): Collection
    {
        return collect($this->classes())
            ->map(fn (array $classData): SchoolClass => SchoolClass::query()->updateOrCreate(
                [
                    'school_id' => $school->id,
                    'name' => $classData['name'],
                ],
                [
                    'class_level' => $classData['class_level'],
                    'level_order' => $classData['level_order'],
                    'status' => 'active',
                ],
            ));
    }

    /**
     * @return Collection<int, Subject>
     */
    private function seedSubjects(School $school): Collection
    {
        return collect($this->subjects())
            ->map(fn (array $subjectData): Subject => Subject::query()->updateOrCreate(
                [
                    'school_id' => $school->id,
                    'code' => $subjectData['code'],
                ],
                [
                    'name' => $subjectData['name'],
                    'applicable_level' => $subjectData['applicable_level'],
                    'status' => 'active',
                ],
            ));
    }

    private function seedAssessmentRules(School $school): void
    {
        collect(['lower_primary', 'upper_primary', 'jhs'])->each(
            fn (string $classLevel): AssessmentRule => AssessmentRule::query()->updateOrCreate(
                [
                    'school_id' => $school->id,
                    'class_level' => $classLevel,
                ],
                [
                    'name' => str($classLevel)->replace('_', ' ')->title().' Rule',
                    'components' => AssessmentRule::defaultComponents(),
                    'continuous_assessment_weight' => 50,
                    'exam_weight' => 50,
                    'is_active' => true,
                ],
            ),
        );
    }

    private function seedGradingScales(School $school): void
    {
        collect(['lower_primary', 'upper_primary', 'jhs'])->each(function (string $classLevel) use ($school): void {
            collect($this->gradeBands())->each(fn (array $gradeBand): GradingScale => GradingScale::query()->updateOrCreate(
                [
                    'school_id' => $school->id,
                    'class_level' => $classLevel,
                    'grade' => $gradeBand['grade'],
                ],
                [
                    'min_score' => $gradeBand['min_score'],
                    'max_score' => $gradeBand['max_score'],
                    'remark' => $gradeBand['remark'],
                    'is_active' => true,
                ],
            ));
        });
    }

    /**
     * @return Collection<int, Teacher>
     */
    private function seedTeachers(School $school, string $teacherPrefix): Collection
    {
        return collect(range(1, 12))->map(function (int $number) use ($school, $teacherPrefix): Teacher {
            $email = strtolower($teacherPrefix).'.teacher'.$number.'@example.com';
            $user = User::query()->updateOrCreate(
                ['email' => $email],
                [
                    'name' => "{$teacherPrefix} Teacher {$number}",
                    'password' => self::PASSWORD,
                    'is_owner' => false,
                ],
            );
            $user->schools()->syncWithoutDetaching([$school->id => ['role' => 'teacher']]);

            return Teacher::query()->updateOrCreate(
                [
                    'school_id' => $school->id,
                    'employee_number' => "{$school->code}-T".str_pad((string) $number, 3, '0', STR_PAD_LEFT),
                ],
                [
                    'user_id' => $user->id,
                    'first_name' => $teacherPrefix,
                    'last_name' => "Teacher {$number}",
                    'email' => $email,
                    'phone' => '024'.str_pad((string) $number, 7, '0', STR_PAD_LEFT),
                    'status' => 'active',
                ],
            );
        });
    }

    /**
     * @param  Collection<int, SchoolClass>  $classes
     * @param  Collection<int, Subject>  $subjects
     * @param  Collection<int, Teacher>  $teachers
     */
    private function seedTeacherAssignments(School $school, AcademicYear $academicYear, Collection $classes, Collection $subjects, Collection $teachers): void
    {
        $classes->values()->each(function (SchoolClass $schoolClass, int $index) use ($school, $academicYear, $teachers, $subjects): void {
            $classTeacher = $teachers->get($index % $teachers->count());

            TeacherAssignment::query()->updateOrCreate(
                [
                    'school_id' => $school->id,
                    'school_class_id' => $schoolClass->id,
                    'assignment_type' => 'class_teacher',
                    'academic_year_id' => $academicYear->id,
                ],
                [
                    'teacher_id' => $classTeacher->id,
                    'subject_id' => null,
                ],
            );

            if (! $schoolClass->isJhs()) {
                return;
            }

            $jhsSubjects = $subjects
                ->filter(fn (Subject $subject): bool => $subject->appliesToClass($schoolClass))
                ->values();

            $jhsSubjects->each(function (Subject $subject, int $subjectIndex) use ($school, $academicYear, $schoolClass, $teachers): void {
                $subjectTeacher = $teachers->get(($subjectIndex % 3) + 9) ?? $teachers->last();

                TeacherAssignment::query()->updateOrCreate(
                    [
                        'school_id' => $school->id,
                        'school_class_id' => $schoolClass->id,
                        'assignment_type' => 'subject_teacher',
                        'subject_id' => $subject->id,
                        'academic_year_id' => $academicYear->id,
                    ],
                    [
                        'teacher_id' => $subjectTeacher->id,
                    ],
                );
            });
        });
    }

    /**
     * @return Collection<int, StudentEnrollment>
     */
    private function seedStudentsAndEnrollments(School $school, SchoolClass $schoolClass, AcademicYear $academicYear, Term $term): Collection
    {
        return collect(range(1, 30))->map(function (int $number) use ($school, $schoolClass, $academicYear, $term): StudentEnrollment {
            $classCode = str($schoolClass->level_order)->padLeft(2, '0');
            $studentCode = str_pad((string) $number, 3, '0', STR_PAD_LEFT);
            $uniqueCode = "{$school->code}-C{$classCode}-{$studentCode}";

            $student = Student::query()->updateOrCreate(
                [
                    'school_id' => $school->id,
                    'unique_code' => $uniqueCode,
                ],
                [
                    'first_name' => fake()->firstName(),
                    'last_name' => fake()->lastName(),
                    'other_names' => $number % 4 === 0 ? fake()->firstName() : null,
                    'gender' => $number % 2 === 0 ? 'female' : 'male',
                    'date_of_birth' => now()->subYears(6 + $schoolClass->level_order)->subDays($number)->toDateString(),
                    'admission_number' => "{$school->code}/2026/{$classCode}/{$studentCode}",
                    'status' => 'active',
                ],
            );

            return StudentEnrollment::query()->updateOrCreate(
                [
                    'student_id' => $student->id,
                    'school_class_id' => $schoolClass->id,
                    'academic_year_id' => $academicYear->id,
                    'term_id' => $term->id,
                ],
                [
                    'school_id' => $school->id,
                    'status' => 'active',
                    'enrolled_on' => $term->starts_on,
                ],
            );
        });
    }

    /**
     * @param  Collection<int, StudentEnrollment>  $enrollments
     */
    private function seedFees(Collection $enrollments): void
    {
        $enrollments->each(function (StudentEnrollment $enrollment, int $index): void {
            $amount = $enrollment->schoolClass->isJhs() ? 950 : 750;
            $paidAmount = match ($index % 3) {
                0 => $amount,
                1 => 300,
                default => 0,
            };

            $fee = Fee::query()->firstOrNew(['student_enrollment_id' => $enrollment->id]);

            if (! $fee->exists) {
                $fee->fill([
                    'school_id' => $enrollment->school_id,
                    'amount' => $amount,
                    'paid_amount' => 0,
                ])->save();
            }

            $this->ensureOpeningCharge($fee);

            if ($paidAmount > 0 && $fee->payments()->count() === 0) {
                app(FeePaymentService::class)->recordPayment(
                    $fee,
                    $paidAmount,
                    paymentMethod: 'cash',
                    reference: "SEED-{$enrollment->id}",
                    note: 'Seed payment',
                );
            }
        });
    }

    private function ensureOpeningCharge(Fee $fee): void
    {
        if ($fee->transactions()->where('type', 'charge')->exists()) {
            return;
        }

        $fee->transactions()->create([
            'school_id' => $fee->school_id,
            'student_enrollment_id' => $fee->student_enrollment_id,
            'type' => 'charge',
            'amount' => $fee->amount,
            'transaction_date' => $fee->created_at?->toDateString() ?? now()->toDateString(),
            'reference' => 'OPENING-CHARGE',
            'note' => 'Opening fee charge',
        ]);
    }

    /**
     * @param  Collection<int, Subject>  $subjects
     * @param  Collection<int, StudentEnrollment>  $enrollments
     */
    private function seedAssessmentsAndReportCards(SchoolClass $schoolClass, Collection $subjects, Collection $enrollments): void
    {
        $applicableSubjects = $subjects
            ->filter(fn (Subject $subject): bool => $subject->appliesToClass($schoolClass))
            ->values();

        $enrollments->take(5)->values()->each(function (StudentEnrollment $enrollment, int $studentIndex) use ($applicableSubjects): void {
            $applicableSubjects->take(5)->values()->each(function (Subject $subject, int $subjectIndex) use ($enrollment, $studentIndex): void {
                $offset = $studentIndex + $subjectIndex;

                Assessment::query()->updateOrCreate(
                    [
                        'student_enrollment_id' => $enrollment->id,
                        'subject_id' => $subject->id,
                    ],
                    [
                        'school_id' => $enrollment->school_id,
                        'continuous_assessment_scores' => [
                            ['key' => 'class_test_1', 'mark' => 20 + ($offset % 8)],
                            ['key' => 'class_test_2', 'mark' => 21 + ($offset % 7)],
                            ['key' => 'homework', 'mark' => 14 + ($offset % 5)],
                            ['key' => 'class_exercise', 'mark' => 13 + ($offset % 6)],
                        ],
                        'exam_raw_score' => 55 + ($offset % 35),
                        'remark' => 'Seed assessment record.',
                    ],
                );
            });

            app(ReportCardGenerationService::class)->generate($enrollment->fresh(['assessments']), [
                'teacher_remark' => 'Good progress this term.',
                'headteacher_remark' => 'Approved for demo review.',
                'attendance_total' => 60,
                'attendance_present' => 54 + ($studentIndex % 6),
                'next_term_begins' => '2026-01-12',
                'position' => $studentIndex + 1,
                'status' => $studentIndex < 2 ? 'approved' : 'draft',
            ]);
        });
    }

    /**
     * @return array<int, array{name: string, code: string, email: string, phone: string, address: string, headteacher: array{name: string, email: string}, teacher_prefix: string}>
     */
    private function schools(): array
    {
        return [
            [
                'name' => 'Sunrise International School',
                'code' => 'SUN',
                'email' => 'info@sunrise.test',
                'phone' => '0302000001',
                'address' => '12 Learning Avenue, Accra',
                'headteacher' => [
                    'name' => 'Ama Sunrise',
                    'email' => 'head.sunrise@example.com',
                ],
                'teacher_prefix' => 'Sunrise',
            ],
            [
                'name' => 'Cedar Hills Academy',
                'code' => 'CED',
                'email' => 'info@cedarhills.test',
                'phone' => '0302000002',
                'address' => '45 Cedar Road, Kumasi',
                'headteacher' => [
                    'name' => 'Kofi Cedar',
                    'email' => 'head.cedar@example.com',
                ],
                'teacher_prefix' => 'Cedar',
            ],
        ];
    }

    /**
     * @return array<int, array{name: string, class_level: string, level_order: int}>
     */
    private function classes(): array
    {
        return [
            ['name' => 'Basic 1', 'class_level' => 'lower_primary', 'level_order' => 1],
            ['name' => 'Basic 2', 'class_level' => 'lower_primary', 'level_order' => 2],
            ['name' => 'Basic 3', 'class_level' => 'lower_primary', 'level_order' => 3],
            ['name' => 'Basic 4', 'class_level' => 'upper_primary', 'level_order' => 4],
            ['name' => 'Basic 5', 'class_level' => 'upper_primary', 'level_order' => 5],
            ['name' => 'Basic 6', 'class_level' => 'upper_primary', 'level_order' => 6],
            ['name' => 'JHS 1', 'class_level' => 'jhs', 'level_order' => 7],
            ['name' => 'JHS 2', 'class_level' => 'jhs', 'level_order' => 8],
            ['name' => 'JHS 3', 'class_level' => 'jhs', 'level_order' => 9],
        ];
    }

    /**
     * @return array<int, array{name: string, code: string, applicable_level: string}>
     */
    private function subjects(): array
    {
        return [
            ['name' => 'English Language', 'code' => 'ENG', 'applicable_level' => 'both'],
            ['name' => 'Mathematics', 'code' => 'MAT', 'applicable_level' => 'both'],
            ['name' => 'Science', 'code' => 'SCI', 'applicable_level' => 'both'],
            ['name' => 'Social Studies', 'code' => 'SOS', 'applicable_level' => 'both'],
            ['name' => 'Religious and Moral Education', 'code' => 'RME', 'applicable_level' => 'both'],
            ['name' => 'Ghanaian Language', 'code' => 'GHA', 'applicable_level' => 'both'],
            ['name' => 'Computing', 'code' => 'ICT', 'applicable_level' => 'both'],
            ['name' => 'Creative Arts', 'code' => 'CRA', 'applicable_level' => 'primary'],
            ['name' => 'French', 'code' => 'FRE', 'applicable_level' => 'jhs'],
            ['name' => 'Career Technology', 'code' => 'CAT', 'applicable_level' => 'jhs'],
        ];
    }

    /**
     * @return array<int, array{grade: string, min_score: int, max_score: int, remark: string}>
     */
    private function gradeBands(): array
    {
        return [
            ['grade' => 'A', 'min_score' => 80, 'max_score' => 100, 'remark' => 'Excellent'],
            ['grade' => 'B', 'min_score' => 70, 'max_score' => 79, 'remark' => 'Very good'],
            ['grade' => 'C', 'min_score' => 60, 'max_score' => 69, 'remark' => 'Good'],
            ['grade' => 'D', 'min_score' => 50, 'max_score' => 59, 'remark' => 'Credit'],
            ['grade' => 'E', 'min_score' => 40, 'max_score' => 49, 'remark' => 'Pass'],
            ['grade' => 'F', 'min_score' => 0, 'max_score' => 39, 'remark' => 'Needs support'],
        ];
    }
}
