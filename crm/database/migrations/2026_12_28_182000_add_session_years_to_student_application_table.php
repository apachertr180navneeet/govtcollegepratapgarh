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
                if (!Schema::hasColumn('student_application', 'enrollment_no')) {
                    $table->string('enrollment_no')->nullable()->after('tc_serial_no');
                }
                if (!Schema::hasColumn('student_application', 'start_year')) {
                    $table->string('start_year', 10)->nullable()->after('enrollment_no');
                }
                if (!Schema::hasColumn('student_application', 'end_year')) {
                    $table->string('end_year', 10)->nullable()->after('start_year');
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
                $cols = [];
                foreach (['start_year', 'end_year'] as $col) {
                    if (Schema::hasColumn('student_application', $col)) {
                        $cols[] = $col;
                    }
                }
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
