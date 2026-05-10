# Codex Prompt: Multi-School Student Assessment System

You are helping me build a Laravel + Filament school assessment system.

The Laravel application is already installed. Build the system inside the existing app.

## Main Goal

Build a multi-school assessment management system where each school can manage:

- Students
- Teachers
- Classes
- Subjects
- Academic years
- Terms
- Student enrollments
- Assessments
- Report cards
- Fees
- Promotions

The system must support multiple schools using a team/tenant-style structure.

Students do not log in.

Only these roles can access Filament:

- admin
- headteacher
- teacher

## Core Business Rule

All academic records must be tracked by:

Student + School + Class + Academic Year + Term

Students are not directly assigned to a class permanently.

Instead, use student enrollments.

Promotion should only happen after Term 3.

When promoted, do not update old records. Create a new enrollment for the next class, new academic year, and Term 1.

## Main Models Needed

Create or update these models:

- School
- User
- Student
- Teacher
- SchoolClass
- Subject
- AcademicYear
- Term
- StudentEnrollment
- Assessment
- ReportCard
- Fee
- FeePayment

## Multi-School Structure

Each school-owned table should include:

- school_id

Important school-scoped tables:

- students
- teachers
- school_classes
- subjects
- academic_years
- terms
- student_enrollments
- assessments
- report_cards
- fees
- fee_payments

Users can belong to schools.

Create a pivot table:

school_user
- id
- school_id
- user_id
- role

Allowed roles:

- admin
- headteacher
- teacher

## Filament Requirements

Use Filament for the admin panel.

Create clean Filament Resources for:

- Schools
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

Forms must use:

- Section
- Group
- Grid where needed

Forms should look clean, modern, and organized.

Infolists must also be clean and should show relationship data properly.

For example:

Student Enrollment infolist should show:

- Student name
- Class
- Academic year
- Term
- School
- Status
- Promotion source if available

Assessment infolist should show:

- Student
- Class
- Subject
- Term
- Academic year
- Class score
- Exam score
- Total score
- Grade
- Remark

## Student Registration Fields

For now, student registration should include:

- first_name
- last_name
- other_names
- gender
- date_of_birth
- admission_number
- status

Admission number must be unique per school.

## Academic Flow

1. Admin creates school.
2. Admin/headteacher creates academic year.
3. Admin/headteacher creates Term 1, Term 2, Term 3.
4. Admin/headteacher creates classes.
5. Admin/headteacher creates subjects.
6. Admin/headteacher registers students.
7. Admin/headteacher enrolls students into class, academic year, and term.
8. Teacher enters assessments for students.
9. System generates report card per student per term.
10. At the end of Term 1, students move to Term 2 in the same class.
11. At the end of Term 2, students move to Term 3 in the same class.
12. At the end of Term 3, students can be promoted to the next class and new academic year.

## Assessment Logic

Assessments should belong to student_enrollment, not directly to student.

Assessment fields:

- school_id
- student_enrollment_id
- subject_id
- class_score
- exam_score
- total_score
- grade
- remark

Total score should be calculated from class_score + exam_score.

Add validation so total does not exceed 100.

Recommended scoring:

- class_score maximum: 30
- exam_score maximum: 70
- total_score maximum: 100

## Report Card Logic

Report cards should be generated from assessments.

Report card should belong to student_enrollment.

Report card should include:

- school_id
- student_enrollment_id
- total_score
- average_score
- position
- teacher_remark
- headteacher_remark
- attendance_total
- attendance_present
- next_term_begins
- status

Report card should display:

- School details
- Student details
- Class
- Academic year
- Term
- Subject scores
- Total
- Average
- Position
- Remarks

## Promotion Logic

Promotion is allowed only if current term is Term 3.

Do not promote from Term 1 or Term 2.

Promotion creates a new student_enrollment record:

- same student_id
- next class_id
- new academic_year_id
- Term 1
- promoted_from_enrollment_id = old enrollment id
- status = active

Old enrollment should remain completed.

## Term Movement Logic

Term movement is different from promotion.

Term 1 to Term 2:
- same student
- same class
- same academic year
- new term = Term 2

Term 2 to Term 3:
- same student
- same class
- same academic year
- new term = Term 3

Term 3 to next class:
- promotion
- next class
- new academic year
- Term 1

## Permissions

Role behavior:

admin:
- full access to school data
- manage users
- manage students
- manage teachers
- manage classes
- manage subjects
- manage assessments
- manage fees
- manage report cards
- manage promotions

headteacher:
- manage academic setup
- view all students
- view all assessments
- approve/report cards
- manage promotion
- manage teachers

teacher:
- view assigned classes/subjects
- enter assessments
- view students in assigned classes
- view report cards for assigned students/classes
- cannot manage schools
- cannot manage users

## Teacher Assignment

Create a teacher_subjects or teacher_assignments table:

- school_id
- teacher_id
- class_id
- subject_id
- academic_year_id

This controls what a teacher can access.

## Filament UI Rules

Use clean form design.

Example form structure:

- Section: Basic Information
- Section: Academic Details
- Section: Scores
- Section: Remarks

Use Groups inside Sections where needed.

Use relationship selects.

Use searchable selects.

Use preloading where useful.

Use badges for statuses.

Use money formatting for fees.

Use colors for statuses:

- active = success
- completed = gray
- promoted = info
- withdrawn = danger

## Fee Logic

Fees should be linked to student enrollment.

Fee fields:

- school_id
- student_enrollment_id
- amount
- paid_amount
- balance
- status

Fee payments:

- school_id
- fee_id
- amount_paid
- payment_date
- payment_method
- reference
- note

Rules:

- Do not allow overpayment.
- Balance = amount - paid_amount.
- If balance is 0, status = paid.
- If partially paid, status = partial.
- If no payment, status = unpaid.

## Dashboard

Create dashboard widgets for:

- Total students
- Total teachers
- Total classes
- Total assessments
- Total fees expected
- Total fees paid
- Total outstanding fees
- Active academic year
- Active term

## Important Development Rules

- Follow Laravel best practices.
- Use migrations, models, relationships, policies, and Filament resources.
- Keep logic out of Filament pages when possible.
- Use services for promotion, report card generation, and fee payment logic.
- Use clear names.
- Do not break existing Laravel structure.
- Add comments only where helpful.
- Make the system scalable and clean.
- Do not create student login.
- Make sure all school data is isolated by school_id.
- Avoid duplicate enrollments for the same student, class, academic year, and term.
- Avoid duplicate assessments for the same enrollment and subject.

## First Tasks

Start by creating:

1. Database migrations
2. Models and relationships
3. Filament resources
4. Role/permission structure
5. Student enrollment flow
6. Assessment entry flow
7. Report card generation flow
8. Promotion flow

Build step by step and make sure each part works before moving to the next.