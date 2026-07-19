<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds a unique constraint on (student_id, billing_period) to prevent
     * duplicate payment records for the same student in the same month.
     *
     * Before adding the constraint, any existing duplicates are cleaned up
     * by keeping only the most recent record per (student_id, billing_period).
     */
    public function up(): void
    {
        // Step 1: Remove duplicate rows — keep only the highest-id record per group
        $duplicates = DB::table('payments')
            ->select('student_id', 'billing_period', DB::raw('MAX(id) as keep_id'))
            ->groupBy('student_id', 'billing_period')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $dup) {
            DB::table('payments')
                ->where('student_id', $dup->student_id)
                ->where('billing_period', $dup->billing_period)
                ->where('id', '<>', $dup->keep_id)
                ->delete();
        }

        // Step 2: Add the unique constraint
        Schema::table('payments', function (Blueprint $table) {
            $table->unique(['student_id', 'billing_period'], 'payments_student_period_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropUnique('payments_student_period_unique');
        });
    }
};
