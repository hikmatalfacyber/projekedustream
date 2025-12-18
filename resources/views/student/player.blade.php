@extends('layouts.app')

@section('title', $lesson->title . ' - ' . $course->title)

@section('body-class', 'bg-black text-white')

@section('content')
<div class="h-screen flex flex-col md:flex-row overflow-hidden">
    <!-- Main Player Area -->
    <div class="flex-1 flex flex-col relative">
        <!-- Back Button -->
        <div class="absolute top-4 left-4 z-10">
            <a href="{{ route('student.dashboard') }}" class="bg-black/50 px-3 py-2 rounded-full backdrop-blur text-sm hover:bg-black/70 transition">
                ← Dashboard
            </a>
        </div>

        <!-- Content Area -->
        @if($lesson->type === 'quiz' && $lesson->questions->count() > 0)
            <div class="flex-1 bg-slate-900 flex flex-col items-center justify-center p-8 overflow-y-auto">
                <div class="bg-slate-800 p-8 rounded-xl shadow-2xl max-w-2xl w-full border border-slate-700">
                    <div class="flex justify-between items-center mb-6 pb-4 border-b border-slate-700">
                        <h2 class="text-2xl font-bold">{{ $lesson->title }}</h2>
                        <span class="bg-indigo-900 text-indigo-300 px-3 py-1 rounded text-xs font-bold">Kuis</span>
                    </div>
                    
                    <form id="quizForm" class="space-y-6">
                        @foreach($lesson->questions as $index => $question)
                        <div>
                            <p class="text-lg mb-3 font-medium">{{ $index + 1 }}. {{ $question->question_text }}</p>
                            <div class="space-y-2">
                                @foreach($question->options as $optIndex => $option)
                                <label class="flex items-center gap-3 p-3 rounded border border-slate-700 hover:bg-slate-700/50 cursor-pointer transition">
                                    <input 
                                        type="radio" 
                                        name="answers[{{ $question->id }}]" 
                                        value="{{ $option->id }}" 
                                        class="w-5 h-5 text-indigo-600 bg-slate-900 border-slate-600 focus:ring-indigo-500"
                                        required
                                    >
                                    <span class="text-slate-300">{{ $option->option_text }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                        
                        <button 
                            type="button" 
                            onclick="submitQuiz()" 
                            class="w-full py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-bold rounded-lg shadow-lg transform transition hover:scale-[1.02]"
                        >
                            Kirim Jawaban
                        </button>
                    </form>

                    <div id="quizResult" class="hidden"></div>
                </div>
            </div>
        @elseif($lesson->type === 'quiz')
            <div class="flex-1 bg-slate-900 flex items-center justify-center text-slate-500">
                Belum ada soal untuk kuis ini.
            </div>
        @else
            <div class="flex-1 bg-black flex items-center justify-center relative">
                <i class="fas fa-play-circle text-8xl text-slate-700 opacity-50"></i>
                <p class="absolute mt-24 text-slate-500">Simulasi {{ $lesson->type === 'video' ? 'Video' : 'PDF' }} Player</p>
                @if($lesson->content_url)
                    <p class="absolute mt-36 text-xs text-slate-600">{{ $lesson->content_url }}</p>
                @endif
            </div>
        @endif

        <!-- Player Controls -->
        <div class="p-4 bg-slate-900 border-t border-slate-800 flex justify-between items-center">
            <div>
                <h2 class="font-bold">{{ $lesson->title }}</h2>
                <p class="text-xs text-slate-400">{{ $lesson->duration_seconds ? gmdate('i:s', $lesson->duration_seconds) : 'Materi ' . $lesson->type }}</p>
            </div>
            <button 
                onclick="askAI()" 
                class="bg-indigo-600 px-3 py-1.5 rounded text-sm flex gap-2 items-center hover:bg-indigo-500 transition shadow"
            >
                <i class="fas fa-robot"></i> Tanya AI
            </button>
        </div>

        <!-- AI Output -->
        <div id="aiOutput" class="hidden p-4 bg-slate-800 border-t border-slate-700 text-sm text-gray-300"></div>
    </div>

    <!-- Playlist Sidebar -->
    <div class="w-full md:w-80 bg-slate-900 border-l border-slate-800 flex flex-col max-h-screen">
        <div class="p-4 border-b border-slate-800 font-bold">{{ $course->title }}</div>
        <div class="flex-1 overflow-y-auto p-2 space-y-1">
            @foreach($course->lessons as $index => $l)
            <a 
                href="{{ route('student.player', [$course->id, $l->id]) }}" 
                class="p-3 rounded cursor-pointer flex items-center gap-3 transition {{ $l->id === $lesson->id ? 'bg-indigo-900/50 border border-indigo-500/50 text-white' : 'text-slate-400 hover:bg-slate-800' }}"
            >
                <div class="text-xs w-6 text-center text-slate-500 font-mono">{{ $index + 1 }}</div>
                <div class="flex-1">
                    <div class="text-sm font-medium">{{ $l->title }}</div>
                    <div class="text-[10px] opacity-70 uppercase tracking-wider mt-0.5">{{ $l->type }}</div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</div>

<script>
function submitQuiz() {
    const form = document.getElementById('quizForm');
    const formData = new FormData(form);
    const answers = {};
    
    for (let [key, value] of formData.entries()) {
        const match = key.match(/answers\[(\d+)\]/);
        if (match) {
            answers[match[1]] = parseInt(value);
        }
    }

    fetch('{{ route('student.quiz.submit', $lesson->id) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ answers })
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('quizForm').classList.add('hidden');
        document.getElementById('quizResult').classList.remove('hidden');
        document.getElementById('quizResult').innerHTML = `
            <div class="text-center py-12 animate-[fadeIn_0.5s]">
                <div class="inline-block p-4 rounded-full bg-green-100 mb-4">
                    <i class="fas fa-check text-4xl text-green-600"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">Kuis Selesai!</h3>
                <p class="text-slate-400 mb-6">Jawaban Anda telah direkam.</p>
                <div class="text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-green-400 to-emerald-600 mb-8">${data.score}/100</div>
                <a href="{{ route('student.dashboard') }}" class="px-6 py-2 border border-slate-600 rounded-full text-slate-300 hover:bg-slate-800 hover:text-white transition inline-block">
                    Kembali ke Dashboard
                </a>
            </div>
        `;
        
        // Mark as completed
        markCompleted();
    })
    .catch(error => {
        alert('Terjadi kesalahan saat mengirim jawaban');
    });
}

function markCompleted() {
    fetch('{{ route('student.progress.update', $lesson->id) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    });
}

function askAI() {
    const question = prompt('Apa yang ingin Anda tanyakan tentang materi ini?');
    if (!question) return;
    
    const output = document.getElementById('aiOutput');
    output.classList.remove('hidden');
    output.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
    
    fetch('{{ route('student.ask-ai') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            question: question,
            lesson_title: '{{ $lesson->title }}'
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            output.innerHTML = `<strong>🤖 AI:</strong> ${data.response}`;
        } else {
            output.innerHTML = '<span class="text-red-400">Gagal mendapatkan jawaban dari AI.</span>';
        }
    })
    .catch(error => {
        output.innerHTML = '<span class="text-red-400">Terjadi kesalahan koneksi.</span>';
    });
}
</script>
@endsection
