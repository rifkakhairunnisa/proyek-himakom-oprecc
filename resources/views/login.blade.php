@extends('Layouts.app')

@section('title', 'Login — HIMAKOM Oprec')

@section('content')
    <div class="max-w-md mx-auto">
        <div class="oprec-card border rounded-2xl p-5 sm:p-7">
            <span class="oprec-badge inline-block px-3 py-1 rounded-full text-xs mb-3">
                Akses 3 Role Sistem
            </span>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900">Login HIMAKOM Oprec</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1 mb-5">
                Masukkan email, password, dan pilih role untuk masuk ke sistem.
            </p>

            @if (session('error'))
                <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs sm:text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('sukses'))
                <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs sm:text-sm text-emerald-800">
                    {{ session('sukses') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs sm:text-sm text-red-700">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST" class="space-y-4">
                @csrf

                <div class="min-w-0">
                    <label for="role" class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">
                        Pilih Role
                    </label>
                    <select
                        id="role"
                        name="role"
                        required
                        class="oprec-input w-full min-w-0 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm"
                    >
                        <option value="mahasiswa" {{ old('role') === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                        <option value="panitia" {{ old('role') === 'panitia' ? 'selected' : '' }}>Panitia</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>

                <div class="min-w-0">
                    <label for="email" class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">
                        Email
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@himakom.ac.id"
                        required
                        class="oprec-input w-full min-w-0 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm"
                    >
                </div>

                <div class="min-w-0">
                    <label for="password" class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">
                        Password
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                        class="oprec-input w-full min-w-0 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm"
                    >
                </div>

                <button type="submit" class="oprec-btn w-full py-2.5 rounded-lg text-sm font-semibold cursor-pointer">
                    Masuk Sekarang
                </button>
            </form>

            <div class="mt-5 pt-4 border-t border-slate-200 text-xs text-slate-600 space-y-1">
                <p class="font-semibold text-slate-800">Akun Uji Coba 3 Role:</p>
                <p>• <strong>Mahasiswa:</strong> <code>mahasiswa@himakom.id</code> / <code>123456</code></p>
                <p>• <strong>Panitia:</strong> <code>panitia@himakom.id</code> / <code>123456</code></p>
                <p>• <strong>Admin:</strong> <code>admin@himakom.id</code> / <code>123456</code></p>
            </div>
        </div>
    </div>
@endsection