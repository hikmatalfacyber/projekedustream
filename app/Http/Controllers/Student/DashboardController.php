<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\StudentProgress;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display student dashboard with courses.
     */
    public function index()
    {
        $user = auth()->user();

        $courses = Course::whereHas('classes', function ($query) use ($user) {
            $query->where('classes.id', $user->class_id);
        })
            ->with(['lessons'])
            ->get()
            ->map(function ($course) use ($user) {
                // Calculate progress
                $totalLessons = $course->lessons->count();
                $completedLessons = StudentProgress::where('user_id', $user->id)
                    ->whereIn('lesson_id', $course->lessons->pluck('id'))
                    ->where('is_completed', true)
                    ->count();

                $progressPercentage = $totalLessons > 0
                    ? round(($completedLessons / $totalLessons) * 100)
                    : 0;

                // Determine status
                if ($progressPercentage === 100) {
                    $status = 'selesai diikuti';
                } elseif ($progressPercentage > 0) {
                    $status = 'sedang dikerjakan';
                } else {
                    $status = 'harus dikerjakan';
                }

                $course->status = $status;
                $course->progress = $progressPercentage;

                return $course;
            });

        return view('student.dashboard', compact('courses'));
    }

    /**
     * Filter courses by status.
     */
    public function filter($status)
    {
        $user = auth()->user();

        $courses = Course::whereHas('classes', function ($query) use ($user) {
            $query->where('classes.id', $user->class_id);
        })
            ->with(['lessons'])
            ->get()
            ->map(function ($course) use ($user) {
                $totalLessons = $course->lessons->count();
                $completedLessons = StudentProgress::where('user_id', $user->id)
                    ->whereIn('lesson_id', $course->lessons->pluck('id'))
                    ->where('is_completed', true)
                    ->count();

                $progressPercentage = $totalLessons > 0
                    ? round(($completedLessons / $totalLessons) * 100)
                    : 0;

                if ($progressPercentage === 100) {
                    $courseStatus = 'selesai diikuti';
                } elseif ($progressPercentage > 0) {
                    $courseStatus = 'sedang dikerjakan';
                } else {
                    $courseStatus = 'harus dikerjakan';
                }

                $course->status = $courseStatus;
                $course->progress = $progressPercentage;

                return $course;
            })
            ->filter(function ($course) use ($status) {
                if ($status === 'semua') {
                    return true;
                }
                return $course->status === $status;
            });

        return view('student.dashboard', compact('courses', 'status'));
    }
}
