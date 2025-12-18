@extends('layouts.teacher')

@section('title', 'Tugaskan Kursus')

@section('teacher-content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('teacher.courses.index') }}" class="text-indigo-600 hover:underline">← Kembali</a>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="font-bold text-lg mb-4">Tugaskan: {{ $course->title }}</h3>

        <form action="{{ route('teacher.courses.update-assignment', $course->id) }}" method="POST">
            @csrf
            
            <div class="border rounded p-4 max-h-96 overflow-y-auto space-y-2">
                @foreach($classes as $class)
                <label class="flex items-center p-3 hover:bg-gray-50 cursor-pointer rounded transition">
                    <input 
                        type="checkbox" 
                        name="class_ids[]" 
                        value="{{ $class->id }}" 
                        class="mr-3 h-5 w-5 text-indigo-600"
                        {{ in_array($class->id, $assignedClassIds) ? 'checked' : '' }}
                    >
                    <span class="font-medium">{{ $class->name }}</span>
                    <span class="ml-auto text-xs text-gray-500">Grade {{ $class->grade_level }}</span>
                </label>
                @endforeach
            </div>

            <div class="mt-6 flex gap-3">
                <button 
                    type="submit" 
                    class="flex-1 px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition"
                >
                    Simpan Penugasan
                </button>
                <a 
                    href="{{ route('teacher.courses.index') }}" 
                    class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-50 transition"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
