@extends('Layouts.app')

@section('title', 'Dashboard Mahasiswa — HIMAKOM Oprec')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="min-w-0">
            <span class="oprec-badge inline-block px-3 py-1 rounded-full text-xs mb-2">
                Role Aktif: MAHASISWA
            </span>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900">Dashboard Mahasiswa</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1">
                Pantau data pendaftaran dan status kelulusan Open Recruitment HIMAKOM kamu di sini.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 text-xs sm:text-sm shrink-0">
            <a href="{{ url('/pendaftaran') }}" class="oprec-btn px-4 py-2 rounded-lg font-medium whitespace-nowrap">
                Isi Form Pendaftaran
            </a>
            <a href="{{ url('/') }}" class="px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 whitespace-nowrap">
                Daftar Divisi
            </a>
        </div>
    </div>

    @if (session('sukses'))
        <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs sm:text-sm font-medium text-emerald-800">
            {{ session('sukses') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs sm:text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if ($pendaftar)
        <div class="oprec-card rounded-2xl border p-5 sm:p-6 mb-8">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-4 mb-4">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900">Status Pendaftaran Kamu</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Terdaftar pada {{ $pendaftar->created_at?->format('d M Y, H:i') ?? '-' }}
                    </p>
                </div>

                @php
                    $badgeClass = match ($pendaftar->status) {
                        'Lolos' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                        'Tidak Lolos' => 'bg-rose-100 text-rose-800 border-rose-200',
                        default => 'bg-amber-100 text-amber-800 border-amber-200',
                    };
                @endphp
                <span class="inline-block px-3 py-1 rounded-full border text-xs sm:text-sm font-semibold {{ $badgeClass }}">
                    Status: {{ $pendaftar->status }}
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm">
                <div>
                    <span class="text-slate-500 block">Nama Lengkap</span>
                    <strong class="text-slate-900">{{ $pendaftar->nama }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block">NIM</span>
                    <strong class="text-slate-900">{{ $pendaftar->nim }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block">Email</span>
                    <strong class="text-slate-900">{{ $pendaftar->email ?? '-' }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block">No. HP / WhatsApp</span>
                    <strong class="text-slate-900">{{ $pendaftar->no_hp }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block">Divisi Pilihan</span>
                    <strong class="text-slate-900">{{ $pendaftar->divisi }}</strong>
                </div>
                <div class="sm:col-span-2">
                    <span class="text-slate-500 block mb-1">Alasan Bergabung</span>
                    <p class="text-slate-700 bg-white border border-slate-200 rounded-lg p-3 leading-relaxed">
                        {{ $pendaftar->alasan }}
                    </p>
                </div>
            </div>
        </div>
    @else
        <div class="oprec-card rounded-2xl border p-5 sm:p-6 mb-8">
            <h2 class="text-base sm:text-lg font-bold text-slate-900">Belum Ada Data Pendaftaran</h2>
            <p class="text-xs sm:text-sm text-slate-600 mt-1 mb-4">
                Kamu login sebagai <strong>{{ session('login_email') }}</strong> namun belum mengirim formulir pendaftaran oprec.
            </p>
            <a href="{{ url('/pendaftaran') }}" class="oprec-btn inline-block px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold">
                Daftar Sekarang
            </a>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm oprec-table-wrap">
        <div class="px-4 py-3.5 border-b border-slate-200 flex items-center justify-between gap-2">
            <h2 class="text-sm sm:text-base font-bold text-slate-900">Daftar Pengumuman Pendaftar</h2>
            <span class="text-xs text-slate-500">Total: {{ $semuaPendaftar->count() }} pendaftar</span>
        </div>

        <table class="w-full min-w-[600px] text-left text-xs sm:text-sm">
            <thead class="bg-slate-100 text-slate-700 border-b border-slate-200">
                <tr>
                    <th class="py-3 px-4">Nama</th>
                    <th class="py-3 px-4">NIM</th>
                    <th class="py-3 px-4">Divisi</th>
                    <th class="py-3 px-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($semuaPendaftar as $item)
                    <tr>
                        <td class="py-3 px-4 font-medium text-slate-900">{{ $item->nama }}</td>
                        <td class="py-3 px-4 whitespace-nowrap">{{ $item->nim }}</td>
                        <td class="py-3 px-4">{{ $item->divisi }}</td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold
                                {{ $item->status === 'Lolos' ? 'bg-emerald-100 text-emerald-800' : ($item->status === 'Tidak Lolos' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                {{ $item->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-6 px-4 text-center text-slate-500">
                            Belum ada data pendaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
