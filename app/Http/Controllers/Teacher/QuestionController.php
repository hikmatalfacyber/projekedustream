<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Option;
use App\Services\GeminiService;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    protected $geminiService;

    public function __construct(GeminiService $geminiService)
    {
        $this->geminiService = $geminiService;
    }

    /**
     * Show quiz builder for a lesson.
     */
    public function index($lessonId)
    {
        $lesson = Lesson::with(['questions.options', 'course'])
            ->whereHas('course', function ($query) {
                $query->where('teacher_id', auth()->id());
            })
            ->where('type', 'quiz')
            ->findOrFail($lessonId);

        return view('teacher.quiz.builder', compact('lesson'));
    }

    /**
     * Store a new question with options.
     */
    public function store(Request $request, $lessonId)
    {
        $lesson = Lesson::whereHas('course', function ($query) {
            $query->where('teacher_id', auth()->id());
        })->where('type', 'quiz')->findOrFail($lessonId);

        $validated = $request->validate([
            'question_text' => 'required|string',
            'options' => 'required|array|min:2|max:6',
            'options.*' => 'required|string|max:255',
            'correct_option' => 'required|integer|min:0',
        ]);

        $question = Question::create([
            'lesson_id' => $lesson->id,
            'question_text' => $validated['question_text'],
        ]);

        foreach ($validated['options'] as $index => $optionText) {
            Option::create([
                'question_id' => $question->id,
                'option_text' => $optionText,
                'is_correct' => $index == $validated['correct_option'],
            ]);
        }

        return back()->with('success', 'Soal berhasil ditambahkan!');
    }

    /**
     * Remove a question.
     */
    public function destroy($questionId)
    {
        $question = Question::whereHas('lesson.course', function ($query) {
            $query->where('teacher_id', auth()->id());
        })->findOrFail($questionId);

        $question->delete();

        return back()->with('success', 'Soal berhasil dihapus!');
    }

    /**
     * Generate quiz questions using AI.
     */
    public function generateAI(Request $request, $lessonId)
    {
        $lesson = Lesson::whereHas('course', function ($query) {
            $query->where('teacher_id', auth()->id());
        })->where('type', 'quiz')->findOrFail($lessonId);

        $validated = $request->validate([
            'topic' => 'required|string|max:255',
            'count' => 'required|integer|min:1|max:10',
        ]);

        try {
            $questions = $this->geminiService->generateQuizQuestions(
                $validated['topic'],
                $validated['count']
            );

            // Store generated questions (if successful)
            foreach ($questions as $questionData) {
                $question = Question::create([
                    'lesson_id' => $lesson->id,
                    'question_text' => $questionData['question'],
                ]);

                foreach ($questionData['options'] as $index => $optionText) {
                    Option::create([
                        'question_id' => $question->id,
                        'option_text' => $optionText,
                        'is_correct' => $index == $questionData['correct'],
                    ]);
                }
            }

            return back()->with('success', 'Soal AI berhasil ditambahkan!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal generate soal: ' . $e->getMessage());
        }
    }
}
