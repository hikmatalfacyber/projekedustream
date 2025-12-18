@extends('layouts.teacher')

@section('title', 'Tambah Siswa')

@section('teacher-content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('teacher.students.index') }}" class="text-indigo-600 hover:underline">← Kembali</a>
        </div>

        <div class="bg-white p-8 rounded-lg shadow">
            <h2 class="text-2xl font-bold mb-6">Tambah Siswa Baru</h2>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('teacher.students.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                        class="w-full border rounded p-2 focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                        class="w-full border rounded p-2 focus:ring-2 focus:ring-indigo-500" placeholder="nama@sekolah.id">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" id="password" name="password" required
                        class="w-full border rounded p-2 focus:ring-2 focus:ring-indigo-500" minlength="6">
                    <p class="text-xs text-gray-500 mt-1">Minimal 6 karakter</p>
                </div>

                <div>
                    <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-1">No. HP / WhatsApp
                        (Opsional)</label>
                    <input type="text" id="phone_number" name="phone_number" value="{{ old('phone_number') }}"
                        class="w-full border rounded p-2 focus:ring-2 focus:ring-indigo-500"
                        placeholder="Contoh: 08123456789">
                </div>

                <div>
                    <label for="class_id" class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                    <select id="class_id" name="class_id" required
                        class="w-full border rounded p-2 focus:ring-2 focus:ring-indigo-500">
                        <option value="">Pilih Kelas</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit"
                        class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded shadow hover:bg-indigo-700 transition">
                        Simpan
                    </button>
                    <a href="{{ route('teacher.students.index') }}"
                        class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-50 transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection