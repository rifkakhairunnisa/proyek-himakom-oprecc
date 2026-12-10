@extends('layouts.app')

@section('title', 'Form Pendaftaran — HIMAKOM Oprec')

@section('content')
    <div class="mb-6">
        <a href="{{ url('/') }}" class="text-sm text-blue-600 hover:underline">
            &larr; Kembali ke Daftar Divisi
        </a>
        <h1 class="text-2xl font-bold text-slate-900 mt-2">Formulir Pendaftaran HIMAKOM Oprec</h1>
        <p class="text-sm text-slate-600 mt-1">
            Lengkapi data diri dan pilih divisi yang ingin kamu daftarkan.
        </p>
    </div>

    @if (session('sukses'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
            <p class="font-semibold">{{ session('sukses') }}</p>
            @if (session('data_pendaftar'))
                <p class="mt-1">
                    Nama: <strong>{{ session('data_pendaftar')['nama'] }}</strong> |
                    Divisi: <strong>{{ session('data_pendaftar')['divisi'] }}</strong>
                </p>
            @endif
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            <p class="font-semibold mb-1">Periksa kembali isian formulir:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm max-w-2xl">
        <form action="{{ url('/pendaftaran') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="nama" class="block text-sm font-medium text-slate-700 mb-1">
                    Nama Lengkap
                </label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="{{ old('nama') }}"
                    placeholder="Contoh: Zalzabila Putri"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required
                >
            </div>

            <div>
                <label for="nim" class="block text-sm font-medium text-slate-700 mb-1">
                    NIM
                </label>
                <input
                    type="text"
                    id="nim"
                    name="nim"
                    value="{{ old('nim') }}"
                    placeholder="Contoh: 240101001"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required
                >
            </div>

            <div>
                <label for="no_hp" class="block text-sm font-medium text-slate-700 mb-1">
                    No. WhatsApp / HP
                </label>
                <input
                    type="text"
                    id="no_hp"
                    name="no_hp"
                    value="{{ old('no_hp') }}"
                    placeholder="Contoh: 081234567890"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required
                >
            </div>

            <div>
                <label for="divisi" class="block text-sm font-medium text-slate-700 mb-1">
                    Pilihan Divisi
                </label>
                <select
                    id="divisi"
                    name="divisi"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required
                >
                    <option value="">-- Pilih Divisi --</option>
                    @foreach ($divisiList as $divisi)
                        <option
                            value="{{ $divisi['nama_divisi'] }}"
                            {{ old('divisi', $divisiTerpilih ?? '') === $divisi['nama_divisi'] ? 'selected' : '' }}
                        >
                            {{ $divisi['nama_divisi'] }} (Kuota: {{ $divisi['kuota'] }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="alasan" class="block text-sm font-medium text-slate-700 mb-1">
                    Alasan Bergabung
                </label>
                <textarea
                    id="alasan"
                    name="alasan"
                    rows="4"
                    placeholder="Ceritakan minat dan motivasi kamu bergabung dengan divisi ini..."
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required
                >{{ old('alasan') }}</textarea>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button
                    type="submit"
                    class="px-5 py-2.5 rounded-lg bg-slate-900 hover:bg-slate-700 text-white text-sm font-medium transition cursor-pointer"
                >
                    Kirim Pendaftaran
                </button>
                <a href="{{ url('/') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-medium transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection