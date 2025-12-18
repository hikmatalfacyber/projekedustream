@extends('layouts.app')

@section('body-class', 'bg-slate-900 text-white')

@section('styles')
    .hide-scroll::-webkit-scrollbar { display: none; }
    .hide-scroll { -ms-overflow-style: none; scrollbar-width: none; }
    .status-pill { padding: 4px 12px; border-radius: 999px; font-size: 0.75rem; font-weight: 600; background-color: white;
    color: #1f2937; border: 1px solid #e5e7eb; display: inline-block; cursor: pointer; transition: all 0.2s; }
    .status-pill.active { background-color: #1f2937; color: white; border-color: #1f2937; }
    .status-pill:hover { background-color: #f3f4f6; }
@endsection

@section('content')
    <script src="//unpkg.com/alpinejs" defer></script>
    <header class="bg-slate-900/95 backdrop-blur-md sticky top-0 z-50 border-b border-slate-800 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-indigo-500 cursor-pointer"
                onclick="window.location='{{ route('landing') }}'">
                EduStream
            </h1>
            <div class="flex items-center gap-4 relative">
                <div class="text-right hidden md:block">
                    <div class="text-sm font-bold">{{ auth()->user()->name }}</div>
                    <div class="text-xs text-slate-400">{{ auth()->user()->class->name ?? 'Siswa' }}</div>
                </div>
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.away="open = false"
                        class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center font-bold cursor-pointer hover:bg-indigo-700 transition">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </button>
                    <!-- Dropdown Menu -->
                    <div x-show="open" @click.stop x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95" style="display: none;"
                        class="absolute right-0 mt-2 w-48 bg-slate-800 rounded-lg shadow-xl border border-slate-700 overflow-hidden z-50">
                        <div class="px-4 py-3 border-b border-slate-700">
                            <div class="text-sm font-bold text-white">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-slate-400">{{ auth()->user()->email }}</div>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-slate-700 transition flex items-center gap-2">
                                <i class="fas fa-sign-out-alt"></i>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 py-8">
        @yield('student-content')
    </div>
@endsection