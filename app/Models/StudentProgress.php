<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentProgress extends Model
{
    use HasFactory;

    protected $table = 'student_progress';

    protected $fillable = [
        'user_id',
        'lesson_id',
        'is_completed',
        'quiz_score',
        'completed_at',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
    ];

    /**
     * Get the student who owns this progress record.
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the lesson this progress record is for.
     */
    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * Mark the lesson as completed.
     */
    public function markAsCompleted(?int $score = null)
    {
        $this->is_completed = true;
        $this->completed_at = now();
        if ($score !== null) {
            $this->quiz_score = $score;
        }
        $this->save();
    }
}
