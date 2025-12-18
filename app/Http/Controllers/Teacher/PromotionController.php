<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ClassModel;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    /**
     * Display the class promotion page.
     */
    public function index(Request $request)
    {
        $sourceClass = $request->input('source_class');
        $classes = ClassModel::orderBy('grade_level')->get();

        // Default to first class if not selected
        if (!$sourceClass && $classes->isNotEmpty()) {
            $sourceClass = $classes->first()->id;
        }

        $students = User::where('role', 'student')
            ->where('class_id', $sourceClass)
            ->with('class')
            ->get();

        // Calculate target class
        $sourceClassModel = ClassModel::find($sourceClass);
        $targetClass = $this->calculateTargetClass($sourceClassModel);

        return view('teacher.promotion.index', compact('classes', 'students', 'sourceClass', 'targetClass'));
    }

    /**
     * Process class promotion for selected students.
     */
    public function process(Request $request)
    {
        $validated = $request->validate([
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:users,id',
            'target_class_id' => 'required|exists:classes,id',
        ]);

        User::whereIn('id', $validated['student_ids'])
            ->update(['class_id' => $validated['target_class_id']]);

        $count = count($validated['student_ids']);

        return back()->with('success', "{$count} siswa berhasil dinaikkan kelas!");
    }

    /**
     * Calculate target class based on source class grade level.
     */
    private function calculateTargetClass($sourceClass)
    {
        if (!$sourceClass) {
            return null;
        }

        $gradeLevel = $sourceClass->grade_level;

        if ($gradeLevel >= 12) {
            // Alumni or graduated
            return ClassModel::where('name', 'Alumni')->first()
                ?? ClassModel::where('grade_level', 12)->first();
        }

        // Find next grade level class with similar name pattern
        $nextGradeLevel = $gradeLevel + 1;
        $pattern = str_replace($gradeLevel, $nextGradeLevel, $sourceClass->name);

        $targetClass = ClassModel::where('name', $pattern)->first();

        if (!$targetClass) {
            // Fallback: any class with next grade level
            $targetClass = ClassModel::where('grade_level', $nextGradeLevel)->first();
        }

        return $targetClass;
    }
}
