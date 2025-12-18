@extends('layouts.teacher')

@section('title', 'Kenaikan Kelas')

@section('teacher-content')
    <h2 class="text-2xl font-bold mb-6">Kenaikan Kelas Otomatis</h2>

    <form action="{{ route('teacher.promotion.process') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white p-6 rounded-lg shadow border border-indigo-100">
                <label class="block text-sm font-medium mb-2">Kelas Asal</label>
                <select name="source_class_id" class="w-full border rounded p-2" onchange="this.form.submit()">
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ $sourceClass == $class->id ? 'selected' : '' }}>
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center justify-center">
                <i class="fas fa-arrow-right text-2xl text-indigo-300"></i>
            </div>

            <div class="bg-white p-6 rounded-lg shadow border border-green-100">
                <label class="block text-sm font-medium mb-2">Kelas Tujuan</label>
                <div class="w-full border rounded p-2 bg-green-50 font-bold text-green-800">
                    {{ $targetClass->name ?? 'Lulus/Alumni' }}
                </div>
            </div>
        </div>

        <input type="hidden" name="target_class_id" value="{{ $targetClass->id ?? '' }}">

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="p-4 bg-yellow-50 border-b border-yellow-100 flex justify-between items-center">
                <h3 class="font-bold text-yellow-800">Konfirmasi Siswa</h3>
                <span class="text-xs text-yellow-700">Hapus centang jika siswa tinggal kelas</span>
            </div>

            <table class="min-w-full divide-y divide-gray-200">
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($students as $student)
                        <tr>
                            <td class="px-6 py-4 w-16">
                                <input type="checkbox" name="student_ids[]" value="{{ $student->id }}"
                                    class="h-5 w-5 text-indigo-600" checked>
                            </td>
                            <td class="px-6 py-4 font-medium">{{ $student->name }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="text-green-600 font-bold">
                                    Naik ke {{ $targetClass->name ?? 'Lulus' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-gray-500">
                                Tidak ada siswa di kelas ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if($students->count() > 0)
                <div class="p-4 bg-gray-50 border-t flex justify-end">
                    <button type="submit"
                        class="bg-green-600 text-white px-6 py-3 rounded shadow hover:bg-green-700 font-bold transition"
                        onclick="return confirm('Yakin ingin memproses kenaikan kelas?')">
                        Proses Kenaikan
                    </button>
                </div>
            @endif
        </div>
    </form>
@endsection