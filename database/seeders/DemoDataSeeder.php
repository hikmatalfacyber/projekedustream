<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\ClassModel;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Option;
use App\Models\StudentProgress;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🚀 Starting database seeding...');

        // Step 1: Create Classes
        $this->command->info('📚 Step 1: Creating classes...');

        $class10RPL1 = ClassModel::create([
            'name' => '10 RPL 1',
            'grade_level' => 10,
        ]);

        $class11RPL1 = ClassModel::create([
            'name' => '11 RPL 1',
            'grade_level' => 11,
        ]);

        $class12RPL1 = ClassModel::create([
            'name' => '12 RPL 1',
            'grade_level' => 12,
        ]);

        $this->command->info('   ✓ Created 3 classes');

        // Step 2: Create Teacher
        $this->command->info('👨‍🏫 Step 2: Creating teacher account...');

        $teacher = User::create([
            'name' => 'Pak Budi',
            'email' => 'guru@sekolah.id',
            'password' => Hash::make('guru'),
            'role' => 'teacher',
            'class_id' => null,
        ]);

        $this->command->info('   ✓ Teacher created: guru@sekolah.id');

        // Step 3: Create Students
        $this->command->info('👥 Step 3: Creating student accounts...');

        $andi = User::create([
            'name' => 'Andi Saputra',
            'email' => 'andi@sekolah.id',
            'password' => Hash::make('siswa'),
            'role' => 'student',
            'class_id' => $class10RPL1->id,
        ]);

        $budi = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@sekolah.id',
            'password' => Hash::make('siswa'),
            'role' => 'student',
            'class_id' => $class10RPL1->id,
        ]);

        $citra = User::create([
            'name' => 'Citra Lestari',
            'email' => 'citra@sekolah.id',
            'password' => Hash::make('siswa'),
            'role' => 'student',
            'class_id' => $class11RPL1->id,
        ]);

        $this->command->info('   ✓ Created 3 students');

        // Step 4: Create Course
        $this->command->info('📖 Step 4: Creating courses...');

        $course1 = Course::create([
            'title' => 'Dasar Pemrograman Web',
            'slug' => 'dasar-pemrograman-web',
            'category' => 'Kelas 10 RPL',
            'thumbnail' => '💻',
            'color_theme' => 'bg-blue-600',
            'teacher_id' => $teacher->id,
        ]);

        $course2 = Course::create([
            'title' => 'Laravel Framework',
            'slug' => 'laravel-framework',
            'category' => 'Kelas 11 RPL',
            'thumbnail' => '🔥',
            'color_theme' => 'bg-red-600',
            'teacher_id' => $teacher->id,
        ]);

        $this->command->info('   ✓ Created 2 courses');

        // Step 5: Assign Courses to Classes
        $this->command->info('🔗 Step 5: Assigning courses to classes...');

        DB::table('course_class')->insert([
            'course_id' => $course1->id,
            'class_id' => $class10RPL1->id,
            'assigned_at' => now(),
        ]);

        DB::table('course_class')->insert([
            'course_id' => $course2->id,
            'class_id' => $class11RPL1->id,
            'assigned_at' => now(),
        ]);

        $this->command->info('   ✓ Courses assigned to classes');

        // Step 6: Create Lessons
        $this->command->info('📝 Step 6: Creating lessons...');

        $lesson1 = Lesson::create([
            'course_id' => $course1->id,
            'title' => 'Pengenalan HTML',
            'type' => 'video',
            'content_url' => 'https://youtube.com/watch?v=example1',
            'duration_seconds' => 600,
            'order_sequence' => 1,
        ]);

        $lesson2 = Lesson::create([
            'course_id' => $course1->id,
            'title' => 'CSS Dasar',
            'type' => 'video',
            'content_url' => 'https://youtube.com/watch?v=example2',
            'duration_seconds' => 800,
            'order_sequence' => 2,
        ]);

        $lesson3 = Lesson::create([
            'course_id' => $course1->id,
            'title' => 'Kuis HTML',
            'type' => 'quiz',
            'content_url' => null,
            'duration_seconds' => null,
            'order_sequence' => 3,
        ]);

        $this->command->info('   ✓ Created 3 lessons');

        // Step 7: Create Quiz Questions
        $this->command->info('❓ Step 7: Creating quiz questions...');

        $question1 = Question::create([
            'lesson_id' => $lesson3->id,
            'question_text' => 'Tag HTML untuk membuat link adalah?',
        ]);

        Option::create([
            'question_id' => $question1->id,
            'option_text' => '<a>',
            'is_correct' => true,
        ]);

        Option::create([
            'question_id' => $question1->id,
            'option_text' => '<link>',
            'is_correct' => false,
        ]);

        Option::create([
            'question_id' => $question1->id,
            'option_text' => '<href>',
            'is_correct' => false,
        ]);

        Option::create([
            'question_id' => $question1->id,
            'option_text' => '<url>',
            'is_correct' => false,
        ]);

        $question2 = Question::create([
            'lesson_id' => $lesson3->id,
            'question_text' => 'Kepanjangan HTML adalah?',
        ]);

        Option::create([
            'question_id' => $question2->id,
            'option_text' => 'High Text',
            'is_correct' => false,
        ]);

        Option::create([
            'question_id' => $question2->id,
            'option_text' => 'Hyper Text Markup Language',
            'is_correct' => true,
        ]);

        Option::create([
            'question_id' => $question2->id,
            'option_text' => 'Hyper Tool',
            'is_correct' => false,
        ]);

        Option::create([
            'question_id' => $question2->id,
            'option_text' => 'Home Text',
            'is_correct' => false,
        ]);

        $this->command->info('   ✓ Created 2 questions with options');

        // Step 8: Create Student Progress
        $this->command->info('📊 Step 8: Creating student progress...');

        StudentProgress::create([
            'user_id' => $andi->id,
            'lesson_id' => $lesson1->id,
            'is_completed' => true,
            'quiz_score' => null,
            'completed_at' => now()->subDays(1),
        ]);

        StudentProgress::create([
            'user_id' => $budi->id,
            'lesson_id' => $lesson1->id,
            'is_completed' => true,
            'quiz_score' => null,
            'completed_at' => now()->subDays(2),
        ]);

        StudentProgress::create([
            'user_id' => $budi->id,
            'lesson_id' => $lesson2->id,
            'is_completed' => true,
            'quiz_score' => null,
            'completed_at' => now()->subDays(1),
        ]);

        StudentProgress::create([
            'user_id' => $budi->id,
            'lesson_id' => $lesson3->id,
            'is_completed' => true,
            'quiz_score' => 100,
            'completed_at' => now(),
        ]);

        $this->command->info('   ✓ Created student progress records');

        // Summary
        $this->command->newLine();
        $this->command->info('✅ Database seeding completed successfully!');
        $this->command->newLine();
        $this->command->info('📧 Login Credentials:');
        $this->command->info('   Teacher: guru@sekolah.id / guru');
        $this->command->info('   Student: andi@sekolah.id / siswa');
        $this->command->info('   Student: budi@sekolah.id / siswa');
        $this->command->info('   Student: citra@sekolah.id / siswa');
        $this->command->newLine();
    }
}
