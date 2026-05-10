<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('fee_payments', function (Blueprint $table) {
            $table->foreignId('student_enrollment_id')->nullable()->after('fee_id')->constrained()->cascadeOnDelete();
            $table->index(['school_id', 'student_enrollment_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fee_payments', function (Blueprint $table) {
            $table->dropIndex(['school_id', 'student_enrollment_id']);
            $table->dropConstrainedForeignId('student_enrollment_id');
        });
    }
};
