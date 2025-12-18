<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\StudentProgress;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    /**
     * Update student progress for a lesson.
     */
    public function update(Request $request, $lessonId)
    {
        $user = auth()->user();
        $lesson = Lesson::findOrFail($lessonId);

        // Verify lesson is assigned to student's class
        $hasAccess = $lesson->course->classes()
            ->where('classes.id', $user->class_id)
            ->exists();

        if (!$hasAccess) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak.',
            ], 403);
        }

        $progress = StudentProgress::updateOrCreate(
            [
                'user_id' => $user->id,
                'lesson_id' => $lesson->id,
            ],
            [
                'is_completed' => true,
                'completed_at' => now(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Progress berhasil disimpan!',
        ]);
    }
}
