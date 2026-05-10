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
        Schema::create('assessment_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->enum('class_level', ['lower_primary', 'upper_primary', 'jhs']);
            $table->string('name');
            $table->json('components');
            $table->decimal('continuous_assessment_weight', 5, 2)->default(50);
            $table->decimal('exam_weight', 5, 2)->default(50);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['school_id', 'class_level']);
            $table->index(['school_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessment_rules');
    }
};
