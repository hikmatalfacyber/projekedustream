@extends('layouts.teacher')

@section('title', 'Buat Kursus Baru')

@section('teacher-content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('teacher.courses.index') }}" class="text-indigo-600 hover:underline">← Kembali</a>
        </div>

        <div class="bg-white p-8 rounded-lg shadow">
            <h2 class="text-2xl font-bold mb-6">Buat Kursus Baru</h2>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('teacher.courses.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul Kursus</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required
                        class="w-full border rounded p-2 focus:ring-2 focus:ring-indigo-500"
                        placeholder="Contoh: Dasar Pemrograman Web">
                </div>

                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select id="category" name="category" required
                        class="w-full border rounded p-2 focus:ring-2 focus:ring-indigo-500">
                        <option value="">Pilih Kategori</option>
                        <option value="Kelas 10 RPL" {{ old('category') == 'Kelas 10 RPL' ? 'selected' : '' }}>Kelas 10 RPL
                        </option>
                        <option value="Kelas 11 RPL" {{ old('category') == 'Kelas 11 RPL' ? 'selected' : '' }}>Kelas 11 RPL
                        </option>
                        <option value="Kelas 12 RPL" {{ old('category') == 'Kelas 12 RPL' ? 'selected' : '' }}>Kelas 12 RPL
                        </option>
                    </select>
                </div>

                <div>
                    <label for="thumbnail" class="block text-sm font-medium text-gray-700 mb-1">Emoji/Icon
                        (opsional)</label>
                    <input type="text" id="thumbnail" name="thumbnail" value="{{ old('thumbnail', '📘') }}" maxlength="10"
                        class="w-full border rounded p-2 focus:ring-2 focus:ring-indigo-500" placeholder="📘">
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit"
                        class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded shadow hover:bg-indigo-700 transition">
                        Simpan & Lanjut ke Editor
                    </button>
                    <a href="{{ route('teacher.courses.index') }}"
                        class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-50 transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection