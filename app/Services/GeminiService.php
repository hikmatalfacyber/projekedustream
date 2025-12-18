<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiService
{
    protected $apiKey;
    protected $apiUrl;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');
        $this->apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash-exp:generateContent';
    }

    /**
     * Ask a question to Gemini AI.
     */
    public function askQuestion(string $prompt): string
    {
        if (empty($this->apiKey)) {
            return "Fitur AI belum dikonfigurasi. Silakan tambahkan GEMINI_API_KEY di file .env";
        }

        try {
            $response = Http::timeout(30)->post($this->apiUrl . '?key=' . $this->apiKey, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['candidates'][0]['content']['parts'][0]['text'] ?? 'Tidak ada respons dari AI.';
            }

            return 'Gagal mendapatkan respons dari AI.';
        } catch (\Exception $e) {
            \Log::error('Gemini API Error: ' . $e->getMessage());
            return 'Terjadi kesalahan saat menghubungi AI.';
        }
    }

    /**
     * Generate quiz questions using AI.
     */
    public function generateQuizQuestions(string $topic, int $count): array
    {
        if (empty($this->apiKey)) {
            throw new \Exception('API Key Gemini belum dikonfigurasi');
        }

        $prompt = "Buatkan {$count} soal pilihan ganda tentang topik '{$topic}' dalam format JSON. 
        Setiap soal harus memiliki:
        - question: teks pertanyaan
        - options: array 4 pilihan jawaban
        - correct: index jawaban yang benar (0-3)
        
        Kembalikan dalam format JSON array seperti ini:
        [
            {
                \"question\": \"Pertanyaan 1?\",
                \"options\": [\"A\", \"B\", \"C\", \"D\"],
                \"correct\": 0
            }
        ]
        
        PENTING: Hanya kembalikan JSON array, tanpa teks tambahan apapun.";

        try {
            $response = Http::timeout(60)->post($this->apiUrl . '?key=' . $this->apiKey, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';

                // Extract JSON from response (remove markdown code blocks if present)
                $text = preg_replace('/```json\s*|\s*```/', '', $text);
                $text = trim($text);

                $questions = json_decode($text, true);

                if (json_last_error() === JSON_ERROR_NONE && is_array($questions)) {
                    return $questions;
                }
            }

            throw new \Exception('Format respons AI tidak valid');
        } catch (\Exception $e) {
            \Log::error('Gemini Quiz Generation Error: ' . $e->getMessage());
            throw $e;
        }
    }
}
