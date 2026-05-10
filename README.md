# Lollitech SMS

Lollitech SMS is a Laravel and Filament school assessment management system for multiple schools. Each school can manage students, teachers, classes, subjects, academic years, terms, enrollments, assessments, report cards, fees, and promotions.

Students do not log in. Filament access is split by panel:

- owner/developer users use the admin panel
- headteachers use the app panel
- teachers use the teacher panel

## Stack

- PHP 8.5 target
- Laravel 13
- Filament 5
- Livewire 4
- Tailwind CSS 4
- Pest 4
- Laravel Pint
- Laravel Herd for local serving

## Local Development

The project is served by Laravel Herd. Do not start a separate Laravel server for normal local development.

Local URL:

```text
http://lollitech-sms.test
```

Owner/developer admin panel:

```text
http://lollitech-sms.test/admin
```

Headteacher app panel:

```text
http://lollitech-sms.test/app
```

Teacher panel:

```text
http://lollitech-sms.test/teacher
```

Install dependencies:

```bash
composer install
npm install
```

Prepare the app:

```bash
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
```

Build frontend assets:

```bash
npm run build
```

For active frontend development:

```bash
npm run dev
```

## Demo Seed Data

The database seeder creates a full demo dataset with two schools, headteachers, teachers, classes, subjects, teacher assignments, academic years, terms, 30 students per class, active enrollments, fees, sample assessments, and sample report cards.

Fresh local reset:

```bash
php artisan migrate:fresh --seed
```

Seeded login password for all demo accounts:

```text
password
```

Platform owner/developer:

```text
Email: admin@lollitech.test
Panel: /admin
```

Headteachers:

```text
Sunrise International School:
Email: head.sunrise@example.com
Panel: /app

Cedar Hills Academy:
Email: head.cedar@example.com
Panel: /app
```

Teacher examples:

```text
Sunrise International School:
Email: sunrise.teacher1@example.com
Panel: /teacher

Cedar Hills Academy:
Email: cedar.teacher1@example.com
Panel: /teacher
```

The full teacher login pattern is `sunrise.teacher1@example.com` through `sunrise.teacher12@example.com` and `cedar.teacher1@example.com` through `cedar.teacher12@example.com`.

## Core Business Rule

Academic records are tracked by this combination:

```text
Student + School + Class + Academic Year + Term
```

Students are not permanently assigned to classes. A student's class, year, and term are represented by `StudentEnrollment` records.

This keeps historical academic records intact. Promotion and term movement create new enrollment records instead of changing previous academic history.

## Main Models

The current core models are:

- `School`
- `User`
- `Student`
- `Teacher`
- `SchoolClass`
- `Subject`
- `AcademicYear`
- `Term`
- `StudentEnrollment`
- `Assessment`
- `ReportCard`
- `Fee`
- `FeePayment`
- `FeeTransaction`
- `TeacherAssignment`

School-owned records include `school_id` so data can be isolated per school.

## Panels, Roles, And School Access

Users belong to schools through the `school_user` pivot table:

- `school_id`
- `user_id`
- `role`

Allowed roles are `admin`, `headteacher`, and `teacher`.

Panel access:

- `/admin` is for owner/developer users with `is_owner = true`
- `/app` is for users with a `headteacher` school role
- `/teacher` is for users with a `teacher` school role

Headteacher panel resources are scoped to the schools attached to the current user. Teacher panel resources are scoped to the teacher's class, subject, and academic year assignments.

School selection is only done in the owner/developer admin panel. When a headteacher or teacher creates records, the system automatically assigns the record to the user's school. Headteachers should not choose a school while registering students, teachers, classes, subjects, terms, fees, assessments, or enrollments.

## Academic Flow

1. Admin creates a school.
2. Admin or headteacher creates an academic year.
3. Admin or headteacher creates Term 1, Term 2, and Term 3.
4. Admin or headteacher creates classes.
5. Admin or headteacher creates subjects.
6. Admin or headteacher registers students.
7. Admin or headteacher enrolls students into a class, academic year, and term.
8. Teachers enter assessments for enrolled students.
9. Report cards are generated from assessments.
10. Term 1 students move to Term 2 in the same class and academic year.
11. Term 2 students move to Term 3 in the same class and academic year.
12. Term 3 students can be promoted to a new class, new academic year, and Term 1.

## Student Registration

Students currently store:

- `first_name`
- `last_name`
- `other_names`
- `gender`
- `date_of_birth`
- `admission_number`
- `unique_code`
- `status`

Admission numbers and student unique codes are unique per school. The unique code is separate from the admission number and is used for score-sheet uploads.

## Enrollment Rules

Student enrollments connect a student to:

- school
- class
- academic year
- term

Duplicate enrollments are prevented for the same student, class, academic year, and term.

Enrollment statuses:

- `active`
- `completed`
- `promoted`
- `withdrawn`

## Assessment Rules

Assessments belong to `StudentEnrollment`, not directly to `Student`.

Assessment fields include:

- `school_id`
- `student_enrollment_id`
- `subject_id`
- `class_score`
- `exam_score`
- `total_score`
- `grade`
- `remark`

Score limits:

- class score maximum: `30`
- exam score maximum: `70`
- total score maximum: `100`

The total score is calculated automatically from class score plus exam score. Duplicate assessments are prevented for the same enrollment and subject.

## Report Cards

Report cards belong to `StudentEnrollment` and are generated from assessment records.

Report card fields include:

- `school_id`
- `student_enrollment_id`
- `total_score`
- `average_score`
- `position`
- `teacher_remark`
- `headteacher_remark`
- `attendance_total`
- `attendance_present`
- `next_term_begins`
- `status`

Report card generation lives in `App\Services\ReportCardGenerationService`.

Report cards are generated by the system from assessments. Manual create and edit actions are hidden in the panels. Report cards include a print action in the admin, headteacher, and teacher panels. The printable view shows the student's details, attendance, remarks, and all subject assessments for the enrollment. Use the browser print dialog to print or save the report card as a PDF.

## Term Movement

Term movement is separate from promotion.

Term 1 to Term 2:

- same student
- same class
- same academic year
- new Term 2 enrollment

Term 2 to Term 3:

- same student
- same class
- same academic year
- new Term 3 enrollment

Term movement logic lives in `App\Services\TermMovementService`.

Headteachers and owner/developer users can move an active Term 1 or Term 2 enrollment to the next term from the student enrollment table or view page. The action completes the old enrollment and creates a fresh active enrollment for the same student, class, and academic year in the next term.

Bulk term movement is available from the student enrollment table. Select the active Term 1 or Term 2 enrollments, choose `Move selected to next term`, and the system automatically finds the next term for each selected enrollment. Records that are inactive, already in Term 3, missing the next term, or already duplicated are skipped.

When a new term enrollment is created, the system also creates a fresh unpaid fee for that new enrollment. The fee amount can be entered in the movement action. If it is left empty, the system copies the current enrollment fee amount.

## Promotion

Promotion is allowed only after Term 3.

Promotion creates a new `StudentEnrollment` record with:

- same student
- next class
- new academic year
- Term 1
- `promoted_from_enrollment_id` set to the old enrollment
- status set to `active`

The old enrollment remains completed. Promotion logic lives in `App\Services\PromotionService`.

Term 3 students are promoted from the student enrollment table or view page. Promotion asks for the next class, next academic year, and Term 1, then creates a new active enrollment while preserving the completed Term 3 record.

Bulk promotion is available from the student enrollment table. Select the Term 3 enrollments for the class, choose `Promote selected`, then choose the next class, next academic year, and Term 1. The system creates one new enrollment per student and skips records that are not eligible.

Promoted enrollments also receive a fresh unpaid fee. The promotion action can use a new fee amount for the target class/year, or it can copy the current enrollment fee amount when the amount field is left empty.

## Teacher Assignments

Teacher access to academic work is controlled by `TeacherAssignment` records:

- `school_id`
- `teacher_id`
- `school_class_id`
- `assignment_type`
- `subject_id`
- `academic_year_id`

This provides the base for limiting teacher access to assigned classes and subjects.

Assignment types:

- `class_teacher`: used when one teacher is responsible for a class. The subject is left empty, the system allows only one class teacher per class and academic year, and the class teacher can enter scores for every subject that applies to that class.
- `subject_teacher`: used when a teacher is responsible for specific subjects. A teacher can handle two or three subjects by creating multiple assignment records, one per subject, and can enter scores only for those subjects.

For subject assignments, only one teacher can be assigned to the same class, subject, and academic year combination.

## Subject Applicability

Classes are grouped by level:

- `lower_primary`
- `upper_primary`
- `jhs`

Subjects define where they apply:

- `primary`: primary classes only
- `jhs`: JHS classes only
- `both`: primary and JHS

Assessment and teacher assignment forms filter subjects based on the selected class. The models also validate this rule, so a JHS-only subject cannot be assigned to a primary class and a primary-only subject cannot be assigned to a JHS class.

## Fees

Fees are linked to student enrollments.

Fee fields include:

- `school_id`
- `student_enrollment_id`
- `amount`
- `paid_amount`
- `balance`
- `status`

Fee payment fields include:

- `school_id`
- `fee_id`
- `student_enrollment_id`
- `amount_paid`
- `payment_date`
- `payment_method`
- `reference`
- `note`

Fee transaction fields include:

- `school_id`
- `student_enrollment_id`
- `fee_id`
- `fee_payment_id`
- `type`
- `amount`
- `transaction_date`
- `payment_method`
- `reference`
- `note`

Fee rules:

- overpayment is not allowed
- every created fee creates an opening `charge` transaction linked to the enrollment
- every recorded payment creates a `fee_transactions` ledger row linked to the enrollment
- fee transactions are read-only history in the panels
- balance is calculated from amount minus paid amount
- status becomes `paid` when balance is zero
- status becomes `partial` when some payment has been made
- status remains `unpaid` when no payment has been made
- term movement and promotion create a new unpaid fee for the new enrollment, leaving old fee and payment history attached to the old enrollment

Fee payment logic lives in `App\Services\FeePaymentService`.

## Filament Panels And Resources

The owner/developer admin panel includes full system resources, including schools.

Owner/developer setup flow:

1. Create the school in `/admin/schools`.
2. Enter the headteacher login details while creating the school.
3. The system creates the school, creates the headteacher user account, and attaches the user to the school with the `headteacher` role.

The headteacher app panel includes school-scoped resources for:

- Students
- Teachers
- Classes
- Subjects
- Academic Years
- Terms
- Student Enrollments
- Assessments
- Report Cards
- Fees
- Teacher Assignments

The teacher panel includes focused resources for:

- Assigned Student Enrollments
- Assessments
- Report Cards
- Teacher Assignments

Teachers can enter assessments and view assigned academic records. Student enrollment, report card, and teacher assignment records are read-only from the teacher panel.

Teachers can download a CSV score sheet from the teacher panel after selecting class, academic year, and term. The file includes only:

- `unique_code`
- `student_name`
- `class_test_1`
- `class_test_2`
- `homework`
- `class_exercise`
- `exam_raw_score`

When the completed score sheet is uploaded, the selected class, academic year, term, and subject provide the assessment context, while `unique_code` identifies each student enrollment. Student records also show related enrollment and fee payment history.

Forms use Filament sections, grids, searchable relationship selects, and status badges where appropriate.

When creating assessments, the student enrollment selector displays the student's admission number with their name, class, academic year, and term so students with the same name can be distinguished.

Headteacher teacher setup flow:

1. Create a teacher from `/app/teachers`.
2. Enter the teacher's login account details first.
3. Enter the teacher profile details.
4. The system creates the user account, creates the teacher profile, links both to the headteacher's school, and assigns the `teacher` role.
5. Assign the teacher to classes and subjects from `/app/teacher-assignments`.

## Testing

Run the full test suite:

```bash
php artisan test --compact
```

Run the assessment workflow tests:

```bash
php artisan test --compact --filter=AssessmentWorkflowTest
```

Current workflow coverage includes:

- assessment total calculation and score limits
- term movement
- Term 3 promotion
- fee payment balance updates
- overpayment prevention
- report card score summaries

## Formatting

Format changed PHP files with Laravel Pint:

```bash
vendor/bin/pint --dirty --format agent
```

## Development Notes

- Keep school data scoped by `school_id`.
- Keep academic history immutable by creating new enrollment records for term movement and promotion.
- Keep workflow logic in services instead of Filament pages.
- Use factories in tests instead of ad hoc database setup.
- Use Filament resources and Laravel Artisan generators for new app structure.
- Follow `GUIDELINE.md` and `AGENTS.md` for project-specific implementation rules.
#   s m s a p p  
 