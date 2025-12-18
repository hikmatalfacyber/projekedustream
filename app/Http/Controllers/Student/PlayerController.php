<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\StudentProgress;
use App\Services\GeminiService;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    protected $geminiService;

    public function __construct(GeminiService $geminiService)
    {
        $this->geminiService = $geminiService;
    }

    /**
     * Show lesson player.
     */
    public function show($courseId, $lessonId)
    {
        $user = auth()->user();

        $course = Course::whereHas('classes', function ($query) use ($user) {
            $query->where('classes.id', $user->class_id);
        })
            ->with([
                'lessons' => function ($query) {
                    $query->orderBy('order_sequence');
                }
            ])
            ->findOrFail($courseId);

        $lesson = $course->lessons()->findOrFail($lessonId);

        // Load questions and options if quiz
        if ($lesson->type === 'quiz') {
            $lesson->load('questions.options');
        }

        // Get or create progress record
        $progress = StudentProgress::firstOrCreate([
            'user_id' => $user->id,
            'lesson_id' => $lesson->id,
        ]);

        return view('student.player', compact('course', 'lesson', 'progress'));
    }

    /**
     * Submit quiz answers.
     */
    public function submitQuiz(Request $request, $lessonId)
    {
        $user = auth()->user();
        $lesson = Lesson::where('type', 'quiz')
            ->with('questions.options')
            ->findOrFail($lessonId);

        $validated = $request->validate([
            'answers' => 'required|array',
            'answers.*' => 'required|integer',
        ]);

        // Calculate score
        $totalQuestions = $lesson->questions->count();
        $correctAnswers = 0;

        foreach ($lesson->questions as $question) {
            $correctOption = $question->options->where('is_correct', true)->first();
            $userAnswer = $validated['answers'][$question->id] ?? null;

            if ($correctOption && $userAnswer == $correctOption->id) {
                $correctAnswers++;
            }
        }

        $score = $totalQuestions > 0
            ? round(($correctAnswers / $totalQuestions) * 100)
            : 0;

        // Update progress
        $progress = StudentProgress::updateOrCreate(
            [
                'user_id' => $user->id,
                'lesson_id' => $lesson->id,
            ],
            [
                'is_completed' => true,
                'quiz_score' => $score,
                'completed_at' => now(),
            ]
        );

        return response()->json([
            'success' => true,
            'score' => $score,
            'correct' => $correctAnswers,
            'total' => $totalQuestions,
        ]);
    }

    /**
     * Ask AI about lesson content.
     */
    public function askAI(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:500',
            'lesson_title' => 'nullable|string|max:255',
        ]);

        try {
            $prompt = $validated['lesson_title']
                ? "Pertanyaan tentang {$validated['lesson_title']}: {$validated['question']}"
                : $validated['question'];

            $response = $this->geminiService->askQuestion($prompt);

            return response()->json([
                'success' => true,
                'response' => $response,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Gagal mendapatkan jawaban dari AI.',
            ], 500);
        }
    }
}
