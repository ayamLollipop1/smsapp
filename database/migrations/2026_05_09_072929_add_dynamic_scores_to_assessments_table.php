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
        Schema::table('assessments', function (Blueprint $table) {
            $table->foreignId('assessment_rule_id')->nullable()->after('subject_id')->constrained()->nullOnDelete();
            $table->json('continuous_assessment_scores')->nullable()->after('assessment_rule_id');
            $table->decimal('continuous_assessment_percentage', 5, 2)->default(0)->after('continuous_assessment_scores');
            $table->decimal('continuous_assessment_score', 5, 2)->default(0)->after('continuous_assessment_percentage');
            $table->decimal('exam_raw_score', 5, 2)->default(0)->after('continuous_assessment_score');
            $table->decimal('exam_percentage', 5, 2)->default(0)->after('exam_raw_score');
            $table->decimal('final_score', 5, 2)->default(0)->after('exam_percentage');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('assessment_rule_id');
            $table->dropColumn([
                'continuous_assessment_scores',
                'continuous_assessment_percentage',
                'continuous_assessment_score',
                'exam_raw_score',
                'exam_percentage',
                'final_score',
            ]);
        });
    }
};
