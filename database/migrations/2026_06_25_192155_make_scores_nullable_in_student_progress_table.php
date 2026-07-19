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
        Schema::table('student_progress', function (Blueprint $table) {
            $table->integer('score_membaca')->nullable()->change();
            $table->string('rating_membaca')->nullable()->change();
            $table->integer('score_menulis')->nullable()->change();
            $table->string('rating_menulis')->nullable()->change();
            $table->integer('score_berhitung')->nullable()->change();
            $table->string('rating_berhitung')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_progress', function (Blueprint $table) {
            $table->integer('score_membaca')->default(0)->nullable(false)->change();
            $table->string('rating_membaca')->nullable(false)->change();
            $table->integer('score_menulis')->default(0)->nullable(false)->change();
            $table->string('rating_menulis')->nullable(false)->change();
            $table->integer('score_berhitung')->default(0)->nullable(false)->change();
            $table->string('rating_berhitung')->nullable(false)->change();
        });
    }
};
