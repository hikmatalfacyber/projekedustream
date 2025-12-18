<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\ClassModel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    /**
     * Display a listing of courses.
     */
    public function index()
    {
        $courses = Course::with(['classes', 'lessons'])
            ->where('teacher_id', auth()->id())
            ->latest()
            ->get();

        return view('teacher.courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new course.
     */
    public function create()
    {
        return view('teacher.courses.create');
    }

    /**
     * Store a newly created course.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'thumbnail' => 'nullable|string|max:10',
            'color_theme' => 'nullable|string|max:50',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['teacher_id'] = auth()->id();
        $validated['thumbnail'] = $validated['thumbnail'] ?? '📘';
        $validated['color_theme'] = $validated['color_theme'] ?? 'bg-gray-600';

        $course = Course::create($validated);

        return redirect()
            ->route('teacher.courses.edit', $course->id)
            ->with('success', 'Kursus berhasil dibuat!');
    }

    /**
     * Show the course editor (edit lessons).
     */
    public function edit($id)
    {
        $course = Course::with('lessons.questions.options')
            ->where('teacher_id', auth()->id())
            ->findOrFail($id);

        return view('teacher.courses.edit', compact('course'));
    }

    /**
     * Update the specified course.
     */
    public function update(Request $request, $id)
    {
        $course = Course::where('teacher_id', auth()->id())->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'thumbnail' => 'nullable|string|max:10',
            'color_theme' => 'nullable|string|max:50',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        $course->update($validated);

        return back()->with('success', 'Kursus berhasil diperbarui!');
    }

    /**
     * Remove the specified course.
     */
    public function destroy($id)
    {
        $course = Course::where('teacher_id', auth()->id())->findOrFail($id);
        $course->delete();

        return redirect()
            ->route('teacher.courses.index')
            ->with('success', 'Kursus berhasil dihapus!');
    }

    /**
     * Show assign classes modal/page.
     */
    public function assignClasses($id)
    {
        $course = Course::where('teacher_id', auth()->id())->findOrFail($id);
        $classes = ClassModel::all();
        $assignedClassIds = $course->classes->pluck('id')->toArray();

        return view('teacher.courses.assign', compact('course', 'classes', 'assignedClassIds'));
    }

    /**
     * Update class assignments for a course.
     */
    public function updateAssignment(Request $request, $id)
    {
        $course = Course::where('teacher_id', auth()->id())->findOrFail($id);

        $validated = $request->validate([
            'class_ids' => 'nullable|array',
            'class_ids.*' => 'exists:classes,id',
        ]);

        $course->classes()->sync($validated['class_ids'] ?? []);

        return back()->with('success', 'Kursus berhasil ditugaskan!');
    }
}
