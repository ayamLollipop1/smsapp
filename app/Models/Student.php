<?php

namespace App\Models;

use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

#[Fillable(['school_id', 'first_name', 'last_name', 'other_names', 'gender', 'date_of_birth', 'admission_number', 'unique_code', 'status'])]
class Student extends Model
{
    /** @use HasFactory<StudentFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<School, $this>
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * @return HasMany<StudentEnrollment, $this>
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(StudentEnrollment::class);
    }

    /**
     * @return HasManyThrough<FeePayment, StudentEnrollment, $this>
     */
    public function feePayments(): HasManyThrough
    {
        return $this->hasManyThrough(
            FeePayment::class,
            StudentEnrollment::class,
            'student_id',
            'student_enrollment_id',
            'id',
            'id',
        );
    }

    /**
     * @return HasManyThrough<FeeTransaction, StudentEnrollment, $this>
     */
    public function feeTransactions(): HasManyThrough
    {
        return $this->hasManyThrough(
            FeeTransaction::class,
            StudentEnrollment::class,
            'student_id',
            'student_enrollment_id',
            'id',
            'id',
        );
    }

    protected static function booted(): void
    {
        static::saving(function (Student $student): void {
            if (blank($student->unique_code)) {
                $student->unique_code = self::generateUniqueCode($student->school_id);
            }

            if ($student->unique_code === $student->admission_number) {
                throw ValidationException::withMessages([
                    'unique_code' => 'The unique code must be different from the admission number.',
                ]);
            }
        });
    }

    /**
     * @return Attribute<string, never>
     */
    protected function fullName(): Attribute
    {
        return Attribute::get(fn (): string => trim(collect([
            $this->first_name,
            $this->other_names,
            $this->last_name,
        ])->filter()->implode(' ')));
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    private static function generateUniqueCode(?int $schoolId): string
    {
        do {
            $code = 'STU-'.Str::upper(Str::random(8));
        } while (self::query()
            ->where('school_id', $schoolId)
            ->where('unique_code', $code)
            ->exists());

        return $code;
    }
}
