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
        Schema::create('report_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_enrollment_id')->constrained()->cascadeOnDelete();
            $table->decimal('total_score', 7, 2)->default(0);
            $table->decimal('average_score', 5, 2)->default(0);
            $table->unsignedSmallInteger('position')->nullable();
            $table->text('teacher_remark')->nullable();
            $table->text('headteacher_remark')->nullable();
            $table->unsignedSmallInteger('attendance_total')->nullable();
            $table->unsignedSmallInteger('attendance_present')->nullable();
            $table->date('next_term_begins')->nullable();
            $table->enum('status', ['draft', 'approved', 'published'])->default('draft');
            $table->timestamps();

            $table->unique('student_enrollment_id');
            $table->index(['school_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_cards');
    }
};
