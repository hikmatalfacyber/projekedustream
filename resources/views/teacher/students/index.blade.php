@extends('layouts.teacher')

@section('title', 'EduConnect WhatsApp API')

@section('teacher-content')
    <!-- Alpine.js for interactivity -->
    <script src="//unpkg.com/alpinejs" defer></script>

    <div x-data="{ 
                activeTab: 'broadcast', 
            selectedStudent: null,
            selectedStudents: [], // Kept for backward compatibility if needed, but we use single select for AI 
            searchTerm: '',
            isSending: false,
            showToast: false,
            generatedMessage: '',

            async handleBroadcast() {
                if (!this.selectedStudent) {
                    alert('Pilih siswa terlebih dahulu!');
                    return;
                }

                this.isSending = true;
                this.generatedMessage = '';

                try {
                    const response = await fetch('{{ route("teacher.whatsapp.generate") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            student_id: this.selectedStudent
                        })
                    });

                    const data = await response.json();

                    if (data.success) {
                        this.generatedMessage = data.message;
                        this.showToast = true;
                        setTimeout(() => this.showToast = false, 3000);
                    } else {
                        alert('Gagal: ' + data.message);
                    }
                } catch (error) {
                    console.error(error);
                    alert('Terjadi kesalahan saat menghubungi AI.');
                    this.isSending = false;
                }
            }
        }" class="min-h-screen bg-slate-50 font-sans text-slate-900 -m-8 p-8">
        {{-- -m-8 p-8 to counteract the parent padding and give full background --}}

        <!-- Top Navigation -->
        <nav
            class="bg-white border-b border-slate-200 px-6 py-4 flex justify-between items-center sticky top-0 z-10 rounded-xl shadow-sm mb-6">
            <div class="flex items-center gap-2">
                <div class="bg-emerald-500 p-2 rounded-lg">
                    <i class="fas fa-comment-dots text-white text-xl"></i>
                </div>
                <h1 class="text-xl font-bold text-slate-800 tracking-tight">EduConnect <span
                        class="text-emerald-500 text-sm font-medium">WhatsApp API</span></h1>
            </div>
            <div class="flex items-center gap-4">
                <div
                    class="flex items-center gap-2 bg-emerald-50 text-emerald-700 px-3 py-1.5 rounded-full text-sm font-medium border border-emerald-100">
                    <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
                    API Terhubung
                </div>
                <div
                    class="w-10 h-10 rounded-full bg-slate-200 border border-slate-300 overflow-hidden flex items-center justify-center">
                    <span class="text-lg font-bold text-slate-500">{{ substr(auth()->user()->name, 0, 1) }}</span>
                </div>
            </div>
        </nav>

        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-4 gap-6">

            <!-- Sidebar Menu -->
            <aside class="lg:col-span-1 space-y-2">
                <button @click="activeTab = 'broadcast'"
                    :class="activeTab === 'broadcast' ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-200' : 'bg-white text-slate-600 hover:bg-slate-100'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all">
                    <i class="fas fa-paper-plane w-5 text-center"></i> Kirim Notifikasi
                </button>
                <button @click="activeTab = 'history'"
                    :class="activeTab === 'history' ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-200' : 'bg-white text-slate-600 hover:bg-slate-100'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all">
                    <i class="fas fa-clock w-5 text-center"></i> Riwayat Pesan
                </button>
                <button @click="activeTab = 'templates'"
                    :class="activeTab === 'templates' ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-200' : 'bg-white text-slate-600 hover:bg-slate-100'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all">
                    <i class="fas fa-layer-group w-5 text-center"></i> Template Pesan
                </button>
                <button
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium bg-white text-slate-600 hover:bg-slate-100 transition-all">
                    <i class="fas fa-cog w-5 text-center"></i> Pengaturan API
                </button>
            </aside>

            <!-- Main Content Area -->
            <main class="lg:col-span-3 space-y-6">

                <!-- Content for 'broadcast' tab -->
                <div x-show="activeTab === 'broadcast'" class="space-y-6">
                    <!-- Header Actions -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div>
                                <h2 class="text-lg font-bold">Kirim Laporan Progres</h2>
                                <p class="text-slate-500 text-sm">Pilih siswa untuk mengirimkan update nilai ke Orang Tua
                                    via WhatsApp.</p>
                            </div>
                            <button @click="handleBroadcast" :disabled="selectedStudent === null || isSending"
                                :class="selectedStudent !== null && !isSending ? 'bg-emerald-500 text-white hover:bg-emerald-600 active:scale-95' : 'bg-slate-100 text-slate-400 cursor-not-allowed'"
                                class="flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl font-semibold transition-all">
                                <template x-if="isSending">
                                    <div
                                        class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin">
                                    </div>
                                </template>
                                <template x-if="!isSending">
                                    <span class="flex items-center gap-2">
                                        <i class="fas fa-magic"></i> Generate Pesan AI
                                    </span>
                                </template>
                            </button>
                        </div>
                    </div>

                    <!-- Generated Message Preview (Conditional) -->
                    <div x-show="generatedMessage" x-transition
                        class="bg-indigo-50 border border-indigo-100 p-6 rounded-2xl">
                        <h3 class="font-bold text-indigo-900 mb-2 flex items-center gap-2">
                            <i class="fas fa-robot"></i> Pesan dari Gemini AI
                        </h3>
                        <textarea x-model="generatedMessage"
                            class="w-full h-32 p-3 rounded-xl border border-indigo-200 bg-white text-slate-700 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all font-sans text-sm leading-relaxed"></textarea>
                        <div class="flex justify-end gap-3 mt-4">
                            <button @click="generatedMessage = ''"
                                class="px-4 py-2 text-slate-500 font-medium hover:bg-slate-100 rounded-lg transition-colors">Batal</button>
                            <a :href="'https://wa.me/?text=' + encodeURIComponent(generatedMessage)" target="_blank"
                                class="px-6 py-2 bg-emerald-500 text-white font-bold rounded-lg hover:bg-emerald-600 transition-colors flex items-center gap-2">
                                <i class="fab fa-whatsapp"></i> Kirim ke WhatsApp
                            </a>
                        </div>
                    </div>

                    <!-- Table Container -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                        <div
                            class="p-4 border-b border-slate-100 flex flex-col md:flex-row gap-4 items-center justify-between">
                            <div class="relative w-full md:w-64">
                                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                <input type="text" placeholder="Cari nama siswa..." x-model="searchTerm"
                                    class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20" />
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('teacher.students.create') }}"
                                    class="flex items-center gap-2 px-3 py-2 bg-indigo-50 text-indigo-600 border border-indigo-100 rounded-lg text-sm font-medium hover:bg-indigo-100">
                                    <i class="fas fa-plus"></i> Tambah Siswa
                                </a>
                                <button
                                    class="flex items-center gap-2 px-3 py-2 border border-slate-200 rounded-lg text-sm font-medium hover:bg-slate-50">
                                    <i class="fas fa-filter"></i> Filter
                                </button>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider font-semibold">
                                    <tr>
                                        <th class="px-6 py-4">
                                            <!-- Single select radio for AI generation demo -->
                                            <span class="text-xs font-bold">Pilih</span>
                                        </th>
                                        <th class="px-6 py-4">Siswa & Orang Tua</th>
                                        <th class="px-6 py-4">Progres Kuis</th>
                                        <th class="px-6 py-4">Status</th>
                                        <th class="px-6 py-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-sm">
                                    @forelse($students as $student)
                                        <tr class="hover:bg-slate-50 transition-colors"
                                            :class="selectedStudent === {{ $student->id }} ? 'bg-indigo-50' : ''"
                                            x-show="searchTerm === '' || '{{ strtolower($student->name) }}'.includes(searchTerm.toLowerCase())">
                                            <td class="px-6 py-4">
                                                <input type="radio" name="student_select"
                                                    class="rounded-full border-slate-300 text-emerald-500 focus:ring-emerald-500 w-4 h-4"
                                                    @change="selectedStudent = {{ $student->id }}"
                                                    :checked="selectedStudent === {{ $student->id }}" />
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="font-bold text-slate-800">{{ $student->name }}</div>
                                                <div class="text-xs text-slate-500 flex items-center gap-1">
                                                    <i class="fas fa-users text-xs"></i>
                                                    {{ $student->phone_number ? $student->phone_number : 'No Phone' }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                @php
                                                    // Mock calculation for progress
                                                    $progress = rand(20, 100);
                                                    $color = $progress > 80 ? 'bg-emerald-500' : ($progress > 40 ? 'bg-amber-500' : 'bg-red-500');
                                                @endphp
                                                <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden max-w-[120px]">
                                                    <div class="h-full rounded-full {{ $color }}"
                                                        style="width: {{ $progress }}%"></div>
                                                </div>
                                                <span class="text-[10px] font-bold text-slate-500 mt-1 block">{{ $progress }}%
                                                    Selesai</span>
                                            </td>
                                            <td class="px-6 py-4">
                                                @php
                                                    $status = $progress == 100 ? 'Completed' : ($progress > 40 ? 'In Progress' : 'Struggling');
                                                    $badgeClass = $status == 'Completed' ? 'bg-emerald-100 text-emerald-700' : ($status == 'In Progress' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700');
                                                @endphp
                                                <span
                                                    class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide {{ $badgeClass }}">
                                                    {{ $status }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 flex gap-2">
                                                @if($student->phone_number)
                                                    @php
                                                        $phone = $student->phone_number;
                                                        if (Illuminate\Support\Str::startsWith($phone, '0')) {
                                                            $phone = '62' . substr($phone, 1);
                                                        }
                                                    @endphp
                                                    <a href="https://wa.me/{{ $phone }}" target="_blank"
                                                        class="text-slate-400 hover:text-emerald-500 p-1" title="Chat WhatsApp">
                                                        <i class="fab fa-whatsapp text-lg"></i>
                                                    </a>
                                                @endif
                                                <form action="{{ route('teacher.students.destroy', $student->id) }}"
                                                    method="POST" onsubmit="return confirm('Hapus siswa?')" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-slate-400 hover:text-red-500 p-1"
                                                        title="Hapus">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                                Belum ada data siswa.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Template Preview Card -->
                    <div class="bg-emerald-900 text-emerald-50 p-6 rounded-2xl shadow-xl relative overflow-hidden">
                        <div class="relative z-10">
                            <h3 class="flex items-center gap-2 font-bold mb-4">
                                <i class="fas fa-columns"></i> Pratinjau Pesan WhatsApp
                            </h3>
                            <div
                                class="bg-white/10 backdrop-blur-md rounded-xl p-4 border border-white/10 italic text-sm font-light leading-relaxed">
                                "Halo Bapak/Ibu [Nama Orang Tua], Ini adalah laporan otomatis dari EduConnect. Ananda [Nama
                                Siswa] baru saja menyelesaikan kuis [Nama Pelajaran] dengan skor [Nilai]. Klik link berikut
                                untuk detail: [Link]"
                            </div>
                            <p class="text-[10px] mt-4 opacity-70 italic text-emerald-100">* Variabel dalam kurung [ ] akan
                                terisi otomatis oleh sistem sesuai data database.</p>
                        </div>
                        <!-- Decorative Element -->
                        <div class="absolute -right-10 -bottom-10 opacity-10">
                            <i class="fas fa-comment-dots text-[200px]"></i>
                        </div>
                    </div>
                </div>

                <!-- Placeholders for other tabs -->
                <div x-show="activeTab === 'history'" class="bg-white p-8 rounded-2xl shadow-sm text-center py-20">
                    <div class="bg-emerald-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-history text-emerald-500 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800">Riwayat Pesan</h3>
                    <p class="text-slate-500 mt-2">Belum ada riwayat pesan yang dikirim.</p>
                </div>

                <div x-show="activeTab === 'templates'" class="bg-white p-8 rounded-2xl shadow-sm text-center py-20">
                    <div class="bg-emerald-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-file-alt text-emerald-500 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800">Template Pesan</h3>
                    <p class="text-slate-500 mt-2">Fitur manajemen template akan segera hadir.</p>
                </div>

            </main>
        </div>

        <!-- Success Toast -->
        <div x-show="showToast" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-full" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-full"
            class="fixed bottom-8 left-1/2 -translate-x-1/2 bg-slate-900 text-white px-6 py-3 rounded-2xl shadow-2xl flex items-center gap-3 z-50">
            <i class="fas fa-check-circle text-emerald-400 text-xl"></i>
            <span class="font-medium text-sm">Notifikasi berhasil dikirim via WhatsApp API!</span>
        </div>

    </div>
@endsection