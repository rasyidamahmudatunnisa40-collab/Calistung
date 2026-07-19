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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_code')->unique();
            $table->foreignId('parent_id')->nullable()->constrained('parents')->onDelete('set null');
            $table->string('name');
            $table->string('gender');
            $table->string('religion')->nullable();
            $table->string('school_origin')->nullable();
            $table->string('class_group');
            $table->date('entry_date');
            $table->string('schedule_package');
            $table->string('status')->default('Aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
