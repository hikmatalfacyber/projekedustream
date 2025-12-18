<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'thumbnail',
        'color_theme',
        'teacher_id',
    ];

    /**
     * Get the teacher who created this course.
     */
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Get the classes assigned to this course.
     */
    public function classes()
    {
        return $this->belongsToMany(ClassModel::class, 'course_class', 'course_id', 'class_id')
            ->withPivot('assigned_at');
    }

    /**
     * Get the lessons in this course.
     */
    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('order_sequence');
    }
}
