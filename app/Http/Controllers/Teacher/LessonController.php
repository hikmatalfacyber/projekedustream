<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LessonController extends Controller
{
    /**
     * Store a new lesson in a course.
     */
    public function store(Request $request, $courseId)
    {
        $course = Course::where('teacher_id', auth()->id())->findOrFail($courseId);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:video,pdf,quiz',
            'content_url' => 'nullable|string|max:500',
            'pdf_url' => 'nullable|url|max:500',
            'pdf_file' => 'nullable|file|mimes:pdf|max:10240', // Max 10MB
        ]);

        $contentUrl = null;

        // Handle Video - YouTube URL
        if ($validated['type'] === 'video' && $request->filled('content_url')) {
            $contentUrl = $validated['content_url'];
        }

        // Handle PDF - File Upload or URL
        if ($validated['type'] === 'pdf') {
            if ($request->hasFile('pdf_file')) {
                // Upload PDF file
                $path = $request->file('pdf_file')->store('pdfs', 'public');
                $contentUrl = Storage::url($path);
            } elseif ($request->filled('pdf_url')) {
                // Use PDF URL
                $contentUrl = $validated['pdf_url'];
            }
        }

        // Create lesson
        $lesson = Lesson::create([
            'course_id' => $course->id,
            'title' => $validated['title'],
            'type' => $validated['type'],
            'content_url' => $contentUrl,
            'duration_seconds' => null,
            'order_sequence' => $course->lessons()->count() + 1,
        ]);

        $typeText = [
            'video' => 'Video',
            'pdf' => 'PDF',
            'quiz' => 'Quiz'
        ][$validated['type']];

        return back()->with('success', "Materi {$typeText} berhasil ditambahkan!");
    }

    /**
     * Remove a lesson.
     */
    public function destroy($lessonId)
    {
        $lesson = Lesson::whereHas('course', function ($query) {
            $query->where('teacher_id', auth()->id());
        })->findOrFail($lessonId);

        // Delete PDF file if exists and is stored locally
        if ($lesson->type === 'pdf' && $lesson->content_url && str_starts_with($lesson->content_url, '/storage/')) {
            $filePath = str_replace('/storage/', '', $lesson->content_url);
            Storage::disk('public')->delete($filePath);
        }

        $lesson->delete();

        return back()->with('success', 'Materi berhasil dihapus!');
    }
}
