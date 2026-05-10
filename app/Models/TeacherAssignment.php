<?php

namespace App\Models;

use Database\Factories\TeacherAssignmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

#[Fillable(['school_id', 'teacher_id', 'school_class_id', 'assignment_type', 'subject_id', 'academic_year_id'])]
class TeacherAssignment extends Model
{
    /** @use HasFactory<TeacherAssignmentFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<School, $this>
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * @return BelongsTo<Teacher, $this>
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * @return BelongsTo<SchoolClass, $this>
     */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    /**
     * @return BelongsTo<Subject, $this>
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * @return BelongsTo<AcademicYear, $this>
     */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    protected static function booted(): void
    {
        static::saving(function (TeacherAssignment $teacherAssignment): void {
            if ($teacherAssignment->assignment_type === 'class_teacher') {
                $teacherAssignment->subject_id = null;

                $exists = self::query()
                    ->whereKeyNot($teacherAssignment->getKey())
                    ->where('school_id', $teacherAssignment->school_id)
                    ->where('school_class_id', $teacherAssignment->school_class_id)
                    ->where('academic_year_id', $teacherAssignment->academic_year_id)
                    ->where('assignment_type', 'class_teacher')
                    ->exists();

                if ($exists) {
                    throw ValidationException::withMessages([
                        'teacher_id' => 'This class already has a class teacher for the selected academic year.',
                    ]);
                }

                return;
            }

            if ($teacherAssignment->subject_id === null) {
                throw ValidationException::withMessages([
                    'subject_id' => 'Subject teacher assignments require a subject.',
                ]);
            }

            $teacherAssignment->loadMissing('schoolClass', 'subject');

            if (! $teacherAssignment->subject->appliesToClass($teacherAssignment->schoolClass)) {
                throw ValidationException::withMessages([
                    'subject_id' => 'The selected subject does not apply to this class level.',
                ]);
            }

            $exists = self::query()
                ->whereKeyNot($teacherAssignment->getKey())
                ->where('school_id', $teacherAssignment->school_id)
                ->where('school_class_id', $teacherAssignment->school_class_id)
                ->where('academic_year_id', $teacherAssignment->academic_year_id)
                ->where('assignment_type', 'subject_teacher')
                ->where('subject_id', $teacherAssignment->subject_id)
                ->exists();

            if ($exists) {
                throw ValidationException::withMessages([
                    'subject_id' => 'This subject already has a teacher for the selected class and academic year.',
                ]);
            }
        });
    }
}
