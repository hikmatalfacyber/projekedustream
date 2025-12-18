<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'lesson_id',
        'question_text',
    ];

    /**
     * Get the lesson this question belongs to.
     */
    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * Get the answer options for this question.
     */
    public function options()
    {
        return $this->hasMany(Option::class);
    }

    /**
     * Get the correct answer option.
     */
    public function correctOption()
    {
        return $this->hasOne(Option::class)->where('is_correct', true);
    }
}
