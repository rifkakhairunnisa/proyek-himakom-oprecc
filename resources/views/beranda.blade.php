@extends('layouts.app')

@section('title', 'Daftar Divisi — HIMAKOM Oprec')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Divisi Open Recruitment HIMAKOM</h1>
        <p class="text-sm text-slate-600 mt-1">
            Pilih divisi sesuai minat dan kontribusi yang ingin kamu berikan.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach ($divisiList as $divisi)
            <x-divisi-card
                :id="$divisi['id']"
                :nama-divisi="$divisi['nama_divisi']"
                :deskripsi="$divisi['deskripsi']"
                :kuota="$divisi['kuota']"
                :status="$divisi['status']"
            />
        @endforeach
    </div>
@endsection