<?php

namespace App\Models;

use Database\Factories\StudentEnrollmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['school_id', 'student_id', 'school_class_id', 'academic_year_id', 'term_id', 'promoted_from_enrollment_id', 'status', 'enrolled_on', 'completed_on'])]
class StudentEnrollment extends Model
{
    /** @use HasFactory<StudentEnrollmentFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<School, $this>
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * @return BelongsTo<SchoolClass, $this>
     */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    /**
     * @return BelongsTo<AcademicYear, $this>
     */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /**
     * @return BelongsTo<Term, $this>
     */
    public function term(): BelongsTo
    {
        return $this->belongsTo(Term::class);
    }

    /**
     * @return BelongsTo<StudentEnrollment, $this>
     */
    public function promotedFromEnrollment(): BelongsTo
    {
        return $this->belongsTo(self::class, 'promoted_from_enrollment_id');
    }

    /**
     * @return HasMany<StudentEnrollment, $this>
     */
    public function promotedEnrollments(): HasMany
    {
        return $this->hasMany(self::class, 'promoted_from_enrollment_id');
    }

    /**
     * @return HasMany<Assessment, $this>
     */
    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class);
    }

    /**
     * @return HasOne<ReportCard, $this>
     */
    public function reportCard(): HasOne
    {
        return $this->hasOne(ReportCard::class);
    }

    /**
     * @return HasMany<Fee, $this>
     */
    public function fees(): HasMany
    {
        return $this->hasMany(Fee::class);
    }

    /**
     * @return HasMany<FeePayment, $this>
     */
    public function feePayments(): HasMany
    {
        return $this->hasMany(FeePayment::class);
    }

    /**
     * @return HasMany<FeeTransaction, $this>
     */
    public function feeTransactions(): HasMany
    {
        return $this->hasMany(FeeTransaction::class);
    }

    /**
     * @return Attribute<string, never>
     */
    protected function displayName(): Attribute
    {
        return Attribute::get(function (): string {
            $this->loadMissing('student', 'schoolClass', 'academicYear', 'term');

            return "{$this->student->admission_number} - {$this->student->full_name} ({$this->schoolClass->name}, {$this->academicYear->name}, {$this->term->name})";
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'enrolled_on' => 'date',
            'completed_on' => 'date',
        ];
    }
}
