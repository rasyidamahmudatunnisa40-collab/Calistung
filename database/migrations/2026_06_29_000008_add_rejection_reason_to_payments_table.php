<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds rejection_reason column to store the admin's reason when
     * a payment proof is rejected, so the parent knows what to fix.
     */
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->text('rejection_reason')->nullable()->after('proof_image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('rejection_reason');
        });
    }
};
