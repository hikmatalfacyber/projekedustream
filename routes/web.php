<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Teacher;
use App\Http\Controllers\Student;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [AuthController::class, 'showLanding'])->name('landing');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Teacher Routes
|--------------------------------------------------------------------------
*/

Route::prefix('teacher')->middleware(['auth', 'role:teacher'])->name('teacher.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [Teacher\DashboardController::class, 'index'])->name('dashboard');

    // Course Management
    Route::resource('courses', Teacher\CourseController::class)->except(['show']);
    Route::get('/courses/{id}/assign', [Teacher\CourseController::class, 'assignClasses'])->name('courses.assign');
    Route::post('/courses/{id}/assignment', [Teacher\CourseController::class, 'updateAssignment'])->name('courses.update-assignment');

    // Lesson Management
    Route::post('/courses/{courseId}/lessons', [Teacher\LessonController::class, 'store'])->name('lessons.store');
    Route::delete('/lessons/{lessonId}', [Teacher\LessonController::class, 'destroy'])->name('lessons.destroy');

    // Quiz Builder & Questions
    Route::get('/lessons/{lessonId}/quiz', [Teacher\QuestionController::class, 'index'])->name('quiz.builder');
    Route::post('/lessons/{lessonId}/questions', [Teacher\QuestionController::class, 'store'])->name('questions.store');
    Route::delete('/questions/{questionId}', [Teacher\QuestionController::class, 'destroy'])->name('questions.destroy');
    Route::post('/lessons/{lessonId}/generate-ai', [Teacher\QuestionController::class, 'generateAI'])->name('quiz.generate-ai');

    // Student Management
    Route::resource('students', Teacher\StudentController::class)->only(['index', 'create', 'store', 'destroy']);

    // Class Promotion
    Route::get('/promotion', [Teacher\PromotionController::class, 'index'])->name('promotion.index');
    Route::post('/promotion/process', [Teacher\PromotionController::class, 'process'])->name('promotion.process');

    // AI WhatsApp Generator
    Route::post('/whatsapp/generate', [Teacher\WhatsAppController::class, 'generateMessage'])->name('whatsapp.generate');
});

/*
|--------------------------------------------------------------------------
| Student Routes
|--------------------------------------------------------------------------
*/

Route::prefix('student')->middleware(['auth', 'role:student'])->name('student.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [Student\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/{status}', [Student\DashboardController::class, 'filter'])->name('dashboard.filter');

    // Lesson Player
    Route::get('/player/{courseId}/{lessonId}', [Student\PlayerController::class, 'show'])->name('player');
    Route::post('/quiz/{lessonId}/submit', [Student\PlayerController::class, 'submitQuiz'])->name('quiz.submit');
    Route::post('/ask-ai', [Student\PlayerController::class, 'askAI'])->name('ask-ai');

    // Progress Tracking
    Route::post('/progress/{lessonId}', [Student\ProgressController::class, 'update'])->name('progress.update');
});
