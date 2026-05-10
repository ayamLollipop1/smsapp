<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('fees')
            ->whereNotExists(function ($query): void {
                $query
                    ->selectRaw('1')
                    ->from('fee_transactions')
                    ->whereColumn('fee_transactions.fee_id', 'fees.id')
                    ->where('fee_transactions.type', 'charge');
            })
            ->orderBy('id')
            ->chunkById(100, function ($fees): void {
                $now = now();

                $rows = $fees->map(fn (object $fee): array => [
                    'school_id' => $fee->school_id,
                    'student_enrollment_id' => $fee->student_enrollment_id,
                    'fee_id' => $fee->id,
                    'fee_payment_id' => null,
                    'type' => 'charge',
                    'amount' => $fee->amount,
                    'transaction_date' => $fee->created_at
                        ? (string) str($fee->created_at)->before(' ')
                        : $now->toDateString(),
                    'payment_method' => null,
                    'reference' => 'OPENING-CHARGE',
                    'note' => 'Opening fee charge',
                    'created_at' => $now,
                    'updated_at' => $now,
                ])->all();

                DB::table('fee_transactions')->insert($rows);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('fee_transactions')
            ->where('type', 'charge')
            ->whereNull('fee_payment_id')
            ->where('reference', 'OPENING-CHARGE')
            ->delete();
    }
};
