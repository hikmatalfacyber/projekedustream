@extends('layouts.teacher')

@section('title', 'Editor Kursus - ' . $course->title)

@section('teacher-content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-6 flex justify-between items-center">
            <a href="{{ route('teacher.courses.index') }}" class="text-indigo-600 hover:underline">← Kembali ke Daftar</a>
            <h2 class="text-2xl font-bold">Editor Kursus</h2>
        </div>

        <!-- Course Info -->
        <div class="bg-white p-6 rounded-lg shadow mb-6">
            <form action="{{ route('teacher.courses.update', $course->id) }}" method="POST">
                @csrf
                @method('PUT')

                <label class="block text-sm font-medium text-gray-700 mb-1">Judul Kursus</label>
                <input type="text" name="title" value="{{ old('title', $course->title) }}"
                    class="w-full border rounded p-2 mb-4 focus:ring-2 focus:ring-indigo-500" required>

                <div class="text-right">
                    <button type="submit"
                        class="bg-green-600 text-white px-4 py-2 rounded shadow hover:bg-green-700 transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <!-- Lessons List -->
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b flex justify-between items-center">
                <h3 class="font-bold text-gray-700">Kurikulum / Materi</h3>
                <button onclick="openAddLessonModal()"
                    class="bg-indigo-600 text-white px-3 py-2 rounded text-sm shadow hover:bg-indigo-700 transition">
                    + Tambah Materi
                </button>
            </div>

            <ul class="divide-y divide-gray-200">
                @forelse($course->lessons as $index => $lesson)
                    <li class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition">
                        <div class="flex items-center gap-4">
                            <div class="text-gray-400 text-xs font-bold w-4">{{ $index + 1 }}.</div>
                            <div
                                class="h-10 w-10 rounded flex items-center justify-center text-lg {{ $lesson->type === 'quiz' ? 'bg-yellow-100 text-yellow-600' : ($lesson->type === 'pdf' ? 'bg-red-100 text-red-600' : 'bg-blue-100 text-blue-600') }}">
                                <i
                                    class="fas {{ $lesson->type === 'quiz' ? 'fa-question' : ($lesson->type === 'pdf' ? 'fa-file-pdf' : 'fa-play') }}"></i>
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">{{ $lesson->title }}</div>
                                <div class="text-xs text-gray-500 uppercase">{{ $lesson->type }}</div>
                                @if($lesson->content_url)
                                    <div class="text-xs text-gray-400 mt-1 truncate max-w-md">{{ $lesson->content_url }}</div>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            @if($lesson->type === 'quiz')
                                <a href="{{ route('teacher.quiz.builder', $lesson->id) }}"
                                    class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded border border-yellow-200 font-bold hover:bg-yellow-200 transition">
                                    Kelola Soal
                                </a>
                            @endif
                            <form action="{{ route('teacher.lessons.destroy', $lesson->id) }}" method="POST"
                                onsubmit="return confirm('Hapus materi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600 transition ml-2">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </li>
                @empty
                    <li class="px-6 py-8 text-center text-gray-500 italic">
                        Belum ada materi. Klik "Tambah Materi" untuk mulai.
                    </li>
                @endforelse
            </ul>
        </div>
    </div>

    <!-- Add Lesson Modal -->
    <div id="addLessonModal" class="hidden fixed inset-0 z-50 flex items-center justify-center">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeAddLessonModal()"></div>
        <div class="bg-white rounded-lg shadow-xl z-10 w-full max-w-lg mx-4 overflow-hidden animate-[fadeIn_0.2s]">
            <div class="p-6 space-y-4">
                <h3 class="font-bold text-lg">Tambah Materi Baru</h3>
                <form id="addLessonForm" action="{{ route('teacher.lessons.store', $course->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf

                    <!-- Type Selection -->
                    <div class="flex gap-2 bg-gray-100 p-1 rounded mb-4">
                        <button type="button" onclick="setLessonType('video')"
                            class="flex-1 py-2 rounded text-sm lesson-type-btn active" data-type="video">
                            📹 Video
                        </button>
                        <button type="button" onclick="setLessonType('pdf')"
                            class="flex-1 py-2 rounded text-sm lesson-type-btn" data-type="pdf">
                            📄 PDF
                        </button>
                        <button type="button" onclick="setLessonType('quiz')"
                            class="flex-1 py-2 rounded text-sm lesson-type-btn" data-type="quiz">
                            ❓ Kuis
                        </button>
                    </div>
                    <input type="hidden" name="type" id="lessonType" value="video">

                    <!-- Title Input -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul Materi</label>
                        <input type="text" name="title" id="lessonTitle"
                            class="w-full border rounded p-2 focus:ring-2 focus:ring-indigo-500"
                            placeholder="Contoh: Pengenalan HTML" required>
                    </div>

                    <!-- Video URL Input -->
                    <div id="videoUrlInput" class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">URL YouTube</label>
                        <input type="url" name="content_url" id="videoUrl"
                            class="w-full border rounded p-2 focus:ring-2 focus:ring-indigo-500"
                            placeholder="https://www.youtube.com/watch?v=...">
                        <p class="text-xs text-gray-500 mt-1">
                            <i class="fas fa-info-circle"></i> Paste link YouTube video
                        </p>
                    </div>

                    <!-- PDF Upload Input -->
                    <div id="pdfUploadInput" class="mb-4 hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Upload File PDF atau URL</label>
                        <div class="space-y-2">
                            <input type="file" name="pdf_file" id="pdfFile" accept=".pdf"
                                class="w-full border rounded p-2 text-sm">
                            <div class="text-center text-xs text-gray-500">ATAU</div>
                            <input type="url" name="pdf_url" id="pdfUrl"
                                class="w-full border rounded p-2 focus:ring-2 focus:ring-indigo-500"
                                placeholder="https://example.com/file.pdf">
                        </div>
                        <p class="text-xs text-gray-500 mt-1">
                            <i class="fas fa-info-circle"></i> Upload PDF dari komputer atau masukkan URL PDF
                        </p>
                    </div>

                    <!-- Quiz Info -->
                    <div id="quizInfo" class="mb-4 hidden">
                        <div class="bg-yellow-50 border border-yellow-200 rounded p-3 text-sm">
                            <i class="fas fa-lightbulb text-yellow-600"></i>
                            <span class="text-yellow-800">Setelah menyimpan, Anda dapat menambahkan soal kuis di halaman
                                "Kelola Soal"</span>
                        </div>
                    </div>
                </form>
            </div>
            <div class="px-6 py-4 bg-gray-50 flex gap-2">
                <button onclick="closeAddLessonModal()"
                    class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-100 transition">
                    Batal
                </button>
                <button onclick="submitLessonForm()"
                    class="flex-1 px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
                    Simpan Materi
                </button>
            </div>
        </div>
    </div>

    <script>
        function openAddLessonModal() {
            document.getElementById('addLessonModal').classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeAddLessonModal() {
            document.getElementById('addLessonModal').classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            // Reset form
            document.getElementById('addLessonForm').reset();
            setLessonType('video');
        }

        function setLessonType(type) {
            document.getElementById('lessonType').value = type;

            // Update button styles
            document.querySelectorAll('.lesson-type-btn').forEach(btn => {
                btn.classList.remove('active', 'bg-white', 'shadow');
                if (btn.dataset.type === type) {
                    btn.classList.add('active', 'bg-white', 'shadow');
                }
            });

            // Show/hide appropriate inputs
            const videoInput = document.getElementById('videoUrlInput');
            const pdfInput = document.getElementById('pdfUploadInput');
            const quizInfo = document.getElementById('quizInfo');

            videoInput.classList.add('hidden');
            pdfInput.classList.add('hidden');
            quizInfo.classList.add('hidden');

            // Clear and reset required attributes
            document.getElementById('videoUrl').required = false;
            document.getElementById('pdfFile').required = false;
            document.getElementById('pdfUrl').required = false;

            if (type === 'video') {
                videoInput.classList.remove('hidden');
                document.getElementById('videoUrl').required = false; // Optional
            } else if (type === 'pdf') {
                pdfInput.classList.remove('hidden');
            } else if (type === 'quiz') {
                quizInfo.classList.remove('hidden');
            }
        }

        function submitLessonForm() {
            const form = document.getElementById('addLessonForm');
            const type = document.getElementById('lessonType').value;

            // Validation
            if (type === 'video') {
                const videoUrl = document.getElementById('videoUrl').value;
                if (!videoUrl) {
                    alert('Mohon masukkan URL YouTube');
                    return;
                }
            }

            if (type === 'pdf') {
                const pdfFile = document.getElementById('pdfFile').files.length;
                const pdfUrl = document.getElementById('pdfUrl').value;
                if (!pdfFile && !pdfUrl) {
                    alert('Mohon upload file PDF atau masukkan URL PDF');
                    return;
                }
            }

            form.submit();
        }

        // Initialize
        setLessonType('video');
    </script>
@endsection