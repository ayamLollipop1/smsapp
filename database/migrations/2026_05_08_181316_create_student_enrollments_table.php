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
        Schema::create('student_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_class_id')->constrained()->restrictOnDelete();
            $table->foreignId('academic_year_id')->constrained()->restrictOnDelete();
            $table->foreignId('term_id')->constrained()->restrictOnDelete();
            $table->foreignId('promoted_from_enrollment_id')->nullable()->constrained('student_enrollments')->nullOnDelete();
            $table->enum('status', ['active', 'completed', 'promoted', 'withdrawn'])->default('active');
            $table->date('enrolled_on')->nullable();
            $table->date('completed_on')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'school_class_id', 'academic_year_id', 'term_id'], 'student_term_enrollment_unique');
            $table->index(['school_id', 'school_class_id', 'academic_year_id', 'term_id'], 'school_class_year_term_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_enrollments');
    }
};
