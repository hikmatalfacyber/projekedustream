@extends('layouts.teacher')

@section('title', 'Dashboard Guru')

@section('teacher-content')
    <h2 class="text-2xl font-bold mb-6">Dashboard Guru</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-lg shadow border-l-4 border-indigo-500">
            <div class="text-gray-500 text-sm mb-1">Total Murid</div>
            <div class="text-3xl font-bold">{{ $stats['total_students'] }}</div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow border-l-4 border-green-500">
            <div class="text-gray-500 text-sm mb-1">Kursus Dibuat</div>
            <div class="text-3xl font-bold">{{ $stats['total_courses'] }}</div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow border-l-4 border-blue-500">
            <div class="text-gray-500 text-sm mb-1">Kursus Aktif</div>
            <div class="text-3xl font-bold">{{ $stats['active_courses'] }}</div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-bold mb-4">Selamat Datang!</h3>
        <p class="text-gray-600">Gunakan menu di sebelah kiri untuk mengelola kursus, siswa, dan kenaikan kelas.</p>
    </div>
@endsection