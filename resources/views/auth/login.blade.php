@extends('layouts.app')

@section('title', 'Login - EduStream')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4">
        <div class="max-w-md w-full bg-white p-8 rounded-xl shadow-lg">
            <h2 class="text-3xl font-bold text-center mb-8">Masuk Akun</h2>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                        class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        placeholder="nama@sekolah.id">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" id="password" name="password" required
                        class="mt-1 block w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <button type="submit"
                    class="w-full py-3 px-4 border border-transparent rounded-md text-white bg-indigo-600 hover:bg-indigo-700 font-medium transition">
                    Masuk
                </button>
            </form>

            <div class="mt-4 text-center space-x-4">
                <button onclick="quickFill('guru')" class="text-xs text-indigo-600 hover:underline">Isi Guru</button>
                <button onclick="quickFill('siswa')" class="text-xs text-indigo-600 hover:underline">Isi Siswa</button>
            </div>

            <div class="mt-6 text-center">
                <a href="{{ route('landing') }}" class="text-sm text-gray-500 hover:text-gray-900">Kembali</a>
            </div>
        </div>
    </div>

    <script>
        function quickFill(role) {
            if (role === 'guru') {
                document.getElementById('email').value = 'guru@sekolah.id';
                document.getElementById('password').value = 'guru';
            } else {
                document.getElementById('email').value = 'andi@sekolah.id';
                document.getElementById('password').value = 'siswa';
            }
        }
    </script>
@endsection