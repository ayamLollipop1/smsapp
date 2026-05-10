<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('unique_code')->nullable()->after('admission_number');
        });

        DB::table('students')
            ->orderBy('id')
            ->get(['id'])
            ->each(function (object $student): void {
                DB::table('students')
                    ->where('id', $student->id)
                    ->update(['unique_code' => 'STU-'.str_pad((string) $student->id, 5, '0', STR_PAD_LEFT)]);
            });

        Schema::table('students', function (Blueprint $table) {
            $table->unique(['school_id', 'unique_code'], 'students_school_unique_code_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropUnique('students_school_unique_code_unique');
            $table->dropColumn('unique_code');
        });
    }
};
