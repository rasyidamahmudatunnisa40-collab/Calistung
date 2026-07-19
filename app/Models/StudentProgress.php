<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentProgress extends Model
{
    use HasFactory;

    protected $table = 'student_progress';

    protected $fillable = [
        'student_id',
        'teacher_id',
        'assessment_date',
        'period',
        'materi_pembahasan',
        'score_membaca',
        'rating_membaca',
        'comment_membaca',
        'score_menulis',
        'rating_menulis',
        'comment_menulis',
        'score_berhitung',
        'rating_berhitung',
        'comment_berhitung',
        'general_comments',
        'parent_status',
        'parent_notes',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}
