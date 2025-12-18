@extends('layouts.teacher')

@section('title', 'Quiz Builder')

@section('teacher-content')
    <div class="max-w-3xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <a href="{{ route('teacher.courses.edit', $lesson->course->id) }}" class="text-gray-500 hover:text-indigo-600">←
                Kembali</a>
            <button onclick="openGenerateAIModal()"
                class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-4 py-2 rounded shadow flex items-center gap-2 hover:from-purple-500 hover:to-indigo-500 transition">
                <i class="fas fa-magic"></i> AI Generate
            </button>
        </div>

        <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-200 mb-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="text-5xl">📝</div>
                <div>
                    <h2 class="text-xl font-bold">{{ $lesson->title }}</h2>
                    <p class="text-sm text-gray-500">{{ $lesson->course->title }}</p>
                </div>
            </div>

            @if($lesson->questions->count() > 0)
                <div class="mt-6 space-y-4">
                    @foreach($lesson->questions as $index => $question)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-start mb-2">
                                <p class="font-medium">{{ $index + 1 }}. {{ $question->question_text }}</p>
                                <form action="{{ route('teacher.questions.destroy', $question->id) }}" method="POST"
                                    onsubmit="return confirm('Hapus soal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-600">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                            <ul class="space-y-1 ml-4">
                                @foreach($question->options as $optIndex => $option)
                                    <li class="text-sm {{ $option->is_correct ? 'text-green-600 font-bold' : 'text-gray-600' }}">
                                        {{ chr(65 + $optIndex) }}. {{ $option->option_text }}
                                        @if($option->is_correct)
                                            <i class="fas fa-check-circle ml-1"></i>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center mt-4">Belum ada soal. Klik "AI Generate" atau tambah manual.</p>
            @endif
        </div>

        <div class="text-center">
            <button onclick="openAddQuestionModal()"
                class="bg-indigo-600 text-white px-6 py-3 rounded-lg shadow hover:bg-indigo-700 transition">
                + Tambah Soal Manual
            </button>
        </div>
    </div>

    <!-- Add Question Modal -->
    <div id="addQuestionModal" class="hidden fixed inset-0 z-50 flex items-center justify-center">
        <div class="absolute inset-0 bg-black/50" onclick="closeAddQuestionModal()"></div>
        <div class="bg-white rounded-lg shadow-xl z-10 w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <h3 class="font-bold text-lg mb-4">Tambah Soal Baru</h3>
                <form action="{{ route('teacher.questions.store', $lesson->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium mb-1">Pertanyaan</label>
                        <textarea name="question_text" rows="3" class="w-full border rounded p-2" required></textarea>
                    </div>
                    <div id="optionsContainer">
                        <label class="block text-sm font-medium mb-2">Pilihan Jawaban</label>
                        <div class="space-y-2" id="optionsList">
                            <div class="flex gap-2">
                                <input type="text" name="options[]" class="flex-1 border rounded p-2" placeholder="Opsi A"
                                    required>
                                <label class="flex items-center gap-1">
                                    <input type="radio" name="correct_option" value="0" required> Benar
                                </label>
                            </div>
                            <div class="flex gap-2">
                                <input type="text" name="options[]" class="flex-1 border rounded p-2" placeholder="Opsi B"
                                    required>
                                <label class="flex items-center gap-1">
                                    <input type="radio" name="correct_option" value="1"> Benar
                                </label>
                            </div>
                            <div class="flex gap-2">
                                <input type="text" name="options[]" class="flex-1 border rounded p-2" placeholder="Opsi C"
                                    required>
                                <label class="flex items-center gap-1">
                                    <input type="radio" name="correct_option" value="2"> Benar
                                </label>
                            </div>
                            <div class="flex gap-2">
                                <input type="text" name="options[]" class="flex-1 border rounded p-2" placeholder="Opsi D"
                                    required>
                                <label class="flex items-center gap-1">
                                    <input type="radio" name="correct_option" value="3"> Benar
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-2 pt-4">
                        <button type="submit"
                            class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Simpan</button>
                        <button type="button" onclick="closeAddQuestionModal()"
                            class="px-4 py-2 border rounded hover:bg-gray-50">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- AI Generate Modal -->
    <div id="generateAIModal" class="hidden fixed inset-0 z-50 flex items-center justify-center">
        <div class="absolute inset-0 bg-black/50" onclick="closeGenerateAIModal()"></div>
        <div class="bg-white rounded-lg shadow-xl z-10 w-full max-w-md mx-4">
            <div class="p-6">
                <h3 class="font-bold text-lg mb-4">Generate Soal dengan AI</h3>
                <form action="{{ route('teacher.quiz.generate-ai', $lesson->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium mb-1">Topik</label>
                        <input type="text" name="topic" class="w-full border rounded p-2" placeholder="Contoh: HTML Dasar"
                            required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Jumlah Soal</label>
                        <input type="number" name="count" class="w-full border rounded p-2" value="5" min="1" max="10"
                            required>
                    </div>
                    <div class="flex gap-2 pt-4">
                        <button type="submit"
                            class="flex-1 bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">Generate</button>
                        <button type="button" onclick="closeGenerateAIModal()"
                            class="px-4 py-2 border rounded hover:bg-gray-50">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openAddQuestionModal() {
            document.getElementById('addQuestionModal').classList.remove('hidden');
        }
        function closeAddQuestionModal() {
            document.getElementById('addQuestionModal').classList.add('hidden');
        }
        function openGenerateAIModal() {
            document.getElementById('generateAIModal').classList.remove('hidden');
        }
        function closeGenerateAIModal() {
            document.getElementById('generateAIModal').classList.add('hidden');
        }
    </script>
@endsection