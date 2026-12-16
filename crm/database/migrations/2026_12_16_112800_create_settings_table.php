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
        if (!Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->id();
                $table->decimal('admission_fee', 10, 2)->default(1.00);
                $table->decimal('processing_charge', 10, 2)->default(0.00);
                $table->timestamps();
            });
        }

        if (DB::table('settings')->count() === 0) {
            DB::table('settings')->insert([
                'admission_fee'     => 1.00,
                'processing_charge' => 0.00,
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
