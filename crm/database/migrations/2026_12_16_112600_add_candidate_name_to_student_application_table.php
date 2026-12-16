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
        if (Schema::hasTable('student_application')) {
            Schema::table('student_application', function (Blueprint $table) {
                if (!Schema::hasColumn('student_application', 'candidate_name')) {
                    $table->string('candidate_name')->nullable()->after('application_no');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('student_application')) {
            Schema::table('student_application', function (Blueprint $table) {
                if (Schema::hasColumn('student_application', 'candidate_name')) {
                    $table->dropColumn('candidate_name');
                }
            });
        }
    }
};
