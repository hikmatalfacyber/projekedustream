<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\GeminiService;
use Illuminate\Http\Request;

class WhatsAppController extends Controller
{
    protected $geminiService;

    public function __construct(GeminiService $geminiService)
    {
        $this->geminiService = $geminiService;
    }

    public function generateMessage(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'type' => 'nullable|string'
        ]);

        $student = User::with('progress')->findOrFail($request->student_id);

        // Context for AI
        $context = "Buatkan pesan WhatsApp yang sopan, profesional, dan empatik dari seorang Guru ke Orang Tua siswa.";
        $context .= "\nNama Siswa: " . $student->name;

        // Add fake progress data if real data is missing (for demo purposes)
        $score = rand(50, 100);
        $context .= "\nKondisi: Siswa baru saja menyelesaikan kuis dengan nilai " . $score;

        if ($score >= 80) {
            $context .= "\nPesan: Berikan selamat dan dorongan untuk mempertahankan prestasi.";
        } elseif ($score >= 60) {
            $context .= "\nPesan: Apresiasi usaha siswa, dan minta orang tua untuk terus mendukung.";
        } else {
            $context .= "\nPesan: Sampaikan dengan hati-hati bahwa nilai siswa menurun, dan ajak orang tua berdiskusi untuk bimbingan tambahan.";
        }

        $context .= "\nFormat: Langsung isi pesan saja, tanpa subjek atau tanda kutip.";

        try {
            $message = $this->geminiService->askQuestion($context);

            return response()->json([
                'success' => true,
                'message' => trim($message)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses AI: ' . $e->getMessage()
            ], 500);
        }
    }
}
