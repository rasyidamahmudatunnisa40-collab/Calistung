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
        Schema::create('student_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('teacher_id')->nullable()->constrained('users')->onDelete('set null');
            $table->date('assessment_date');
            $table->string('period');
            $table->string('materi_pembahasan');
            
            // Aspek Membaca
            $table->integer('score_membaca')->default(0);
            $table->string('rating_membaca');
            $table->text('comment_membaca')->nullable();
            
            // Aspek Menulis
            $table->integer('score_menulis')->default(0);
            $table->string('rating_menulis');
            $table->text('comment_menulis')->nullable();
            
            // Aspek Berhitung
            $table->integer('score_berhitung')->default(0);
            $table->string('rating_berhitung');
            $table->text('comment_berhitung')->nullable();
            
            $table->text('general_comments')->nullable();
            $table->string('parent_status')->default('Belum Validasi');
            $table->text('parent_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_progress');
    }
};
