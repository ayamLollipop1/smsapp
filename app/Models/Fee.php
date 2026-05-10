<?php

namespace App\Models;

use Database\Factories\FeeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['school_id', 'student_enrollment_id', 'amount', 'paid_amount', 'balance', 'status'])]
class Fee extends Model
{
    /** @use HasFactory<FeeFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<School, $this>
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * @return BelongsTo<StudentEnrollment, $this>
     */
    public function studentEnrollment(): BelongsTo
    {
        return $this->belongsTo(StudentEnrollment::class);
    }

    /**
     * @return HasMany<FeePayment, $this>
     */
    public function payments(): HasMany
    {
        return $this->hasMany(FeePayment::class);
    }

    /**
     * @return HasMany<FeeTransaction, $this>
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(FeeTransaction::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'balance' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Fee $fee): void {
            $amount = (float) $fee->amount;
            $paidAmount = (float) $fee->paid_amount;

            $fee->balance = max(0, $amount - $paidAmount);
            $fee->status = match (true) {
                $paidAmount <= 0 => 'unpaid',
                $fee->balance <= 0 => 'paid',
                default => 'partial',
            };
        });

        static::created(function (Fee $fee): void {
            $fee->transactions()->create([
                'school_id' => $fee->school_id,
                'student_enrollment_id' => $fee->student_enrollment_id,
                'type' => 'charge',
                'amount' => $fee->amount,
                'transaction_date' => $fee->created_at?->toDateString() ?? now()->toDateString(),
                'reference' => 'OPENING-CHARGE',
                'note' => 'Opening fee charge',
            ]);
        });
    }
}
