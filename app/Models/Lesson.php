<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'title',
        'type',
        'content_url',
        'duration_seconds',
        'order_sequence',
    ];

    /**
     * Get the course this lesson belongs to.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the questions for this lesson (if type is quiz).
     */
    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    /**
     * Get the student progress records for this lesson.
     */
    public function progress()
    {
        return $this->hasMany(StudentProgress::class);
    }

    /**
     * Check if this lesson is a quiz.
     */
    public function isQuiz(): bool
    {
        return $this->type === 'quiz';
    }

    /**
     * Check if this lesson is a video.
     */
    public function isVideo(): bool
    {
        return $this->type === 'video';
    }

    /**
     * Check if this lesson is a PDF.
     */
    public function isPdf(): bool
    {
        return $this->type === 'pdf';
    }
}
