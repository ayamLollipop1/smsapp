<?php

namespace App\Services;

use App\Models\Fee;
use App\Models\FeePayment;
use App\Models\FeeTransaction;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class FeePaymentService
{
    public function recordPayment(
        Fee $fee,
        float $amountPaid,
        ?string $paymentDate = null,
        ?string $paymentMethod = null,
        ?string $reference = null,
        ?string $note = null,
    ): FeePayment {
        if ($amountPaid <= 0) {
            throw new InvalidArgumentException('Payment amount must be greater than zero.');
        }

        if ($amountPaid > (float) $fee->balance) {
            throw new InvalidArgumentException('Payment amount cannot exceed the outstanding balance.');
        }

        return DB::transaction(function () use ($fee, $amountPaid, $paymentDate, $paymentMethod, $reference, $note): FeePayment {
            $transactionDate = $paymentDate ?? now()->toDateString();

            $payment = FeePayment::query()->create([
                'school_id' => $fee->school_id,
                'fee_id' => $fee->id,
                'student_enrollment_id' => $fee->student_enrollment_id,
                'amount_paid' => $amountPaid,
                'payment_date' => $transactionDate,
                'payment_method' => $paymentMethod,
                'reference' => $reference,
                'note' => $note,
            ]);

            FeeTransaction::query()->create([
                'school_id' => $fee->school_id,
                'student_enrollment_id' => $fee->student_enrollment_id,
                'fee_id' => $fee->id,
                'fee_payment_id' => $payment->id,
                'type' => 'payment',
                'amount' => $amountPaid,
                'transaction_date' => $transactionDate,
                'payment_method' => $paymentMethod,
                'reference' => $reference,
                'note' => $note,
            ]);

            $fee->update([
                'paid_amount' => (float) $fee->transactions()
                    ->where('type', 'payment')
                    ->sum('amount'),
            ]);

            return $payment;
        });
    }
}
