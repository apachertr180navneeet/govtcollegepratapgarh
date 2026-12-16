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
                if (!Schema::hasColumn('student_application', 'razorpay_order_id')) {
                    $table->string('razorpay_order_id')->nullable()->after('enrollment_no');
                }
                if (!Schema::hasColumn('student_application', 'razorpay_payment_id')) {
                    $table->string('razorpay_payment_id')->nullable()->after('razorpay_order_id');
                }
                if (!Schema::hasColumn('student_application', 'payment_status')) {
                    $table->string('payment_status')->default('pending')->after('razorpay_payment_id');
                }
                if (!Schema::hasColumn('student_application', 'paid_amount')) {
                    $table->decimal('paid_amount', 10, 2)->nullable()->after('payment_status');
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
                foreach (['razorpay_order_id', 'razorpay_payment_id', 'payment_status', 'paid_amount'] as $col) {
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
