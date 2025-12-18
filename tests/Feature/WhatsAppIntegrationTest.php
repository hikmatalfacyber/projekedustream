<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\ClassModel;
use App\Services\GeminiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Mockery;

class WhatsAppIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Seed roles explicitly or create them
        // Assuming roles are simple strings or managed via Spatie/similar, 
        // but based on previous code, 'role' is just a column on users table.
    }

    /**
     * Skenario 1: User (Guru) bisa generate pesan WhatsApp (Input data valid)
     */
    public function test_teacher_can_generate_whatsapp_message()
    {
        // 1. Setup: Buat user guru dan siswa
        $teacher = User::factory()->create([
            'role' => 'teacher',
            'email' => 'guru@test.com',
        ]);

        $class = ClassModel::create(['name' => 'X RPL 1', 'grade_level' => 10]);

        $student = User::factory()->create([
            'role' => 'student',
            'name' => 'Budi Santoso',
            'class_id' => $class->id,
            'phone_number' => '081234567890'
        ]);

        // 2. Mock GeminiService agar tidak nembak API asli via HTTP
        $mockGemini = Mockery::mock(GeminiService::class);
        $mockGemini->shouldReceive('askQuestion')
            ->once()
            ->andReturn("Halo Bapak/Ibu, Ananda Budi Santoso baru saja menyelesaikan kuis dengan nilai bagus.");

        $this->app->instance(GeminiService::class, $mockGemini);

        // 3. Action: Hit endpoint generate
        $response = $this->actingAs($teacher)
            ->postJson(route('teacher.whatsapp.generate'), [
                'student_id' => $student->id,
                'type' => 'progress_report'
            ]);

        // 4. Assertion: Pastikan sukses dan pesannya sesuai mock
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => "Halo Bapak/Ibu, Ananda Budi Santoso baru saja menyelesaikan kuis dengan nilai bagus."
            ]);
    }

    /**
     * Skenario 2: User tidak bisa generate tanpa memilih siswa (Input data kosong/invalid)
     */
    public function test_teacher_cannot_generate_message_without_student_id()
    {
        $teacher = User::factory()->create([
            'role' => 'teacher'
        ]);

        // Action: Kirim request tanpa student_id
        $response = $this->actingAs($teacher)
            ->postJson(route('teacher.whatsapp.generate'), [
                // student_id kosong
            ]);

        // Assertion: Harusnya error validasi (422)
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['student_id']);
    }
}
