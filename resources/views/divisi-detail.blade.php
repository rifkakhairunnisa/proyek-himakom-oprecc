@extends('Layouts.app')

@section('title', $divisi['nama_divisi'] . ' — HIMAKOM Oprec')

@section('content')
    <div class="mb-4">
        <a href="{{ url('/') }}" class="text-sm text-blue-600 hover:underline">
            &larr; Kembali ke Daftar Divisi
        </a>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">{{ $divisi['nama_divisi'] }}</h1>
                <p class="text-sm text-slate-500 mt-1">Kuota tersedia: <strong class="text-slate-700">{{ $divisi['kuota'] }} orang</strong></p>
            </div>
            <span class="text-xs px-3 py-1 rounded-full bg-blue-50 text-blue-700 font-medium">
                {{ $divisi['status'] }}
            </span>
        </div>

        <div class="space-y-2">
            <h2 class="font-semibold text-slate-900">Deskripsi & Fokus Divisi</h2>
            <p class="text-sm text-slate-600 leading-relaxed">{{ $divisi['deskripsi'] }}</p>
        </div>

        <div class="space-y-2">
            <h2 class="font-semibold text-slate-900">Persyaratan & Aktivitas</h2>
            <ul class="list-disc list-inside text-sm text-slate-600 space-y-1">
                @foreach ($divisi['persyaratan'] as $syarat)
                    <li>{{ $syarat }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endsection