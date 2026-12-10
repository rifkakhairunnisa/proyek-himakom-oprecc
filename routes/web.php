<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

function dataDivisiOprec(): array
{
    return [
        1 => [
            'id' => 1,
            'nama_divisi' => 'Web Development',
            'deskripsi' => 'Mengelola pengembangan web, sistem informasi, dan proyek teknis HIMAKOM.',
            'kuota' => 12,
            'status' => 'Dibuka',
            'persyaratan' => [
                'Tertarik pada pengembangan aplikasi web (HTML, CSS, PHP/Laravel, atau JavaScript).',
                'Bersedia berkolaborasi dalam tim dan mengerjakan proyek internal himpunan.',
                'Mengikuti alur seleksi dan wawancara open recruitment HIMAKOM.',
            ],
        ],
        2 => [
            'id' => 2,
            'nama_divisi' => 'Cyber Security',
            'deskripsi' => 'Mempelajari keamanan aplikasi, analisis kerentanan, dan praktik pertahanan sistem.',
            'kuota' => 10,
            'status' => 'Dibuka',
            'persyaratan' => [
                'Memiliki minat pada jaringan komputer, keamanan sistem, dan analisis celah keamanan.',
                'Mau belajar mandiri dan berbagi ilmu keamanan dasar kepada anggota.',
                'Mengikuti alur seleksi dan wawancara open recruitment HIMAKOM.',
            ],
        ],
        3 => [
            'id' => 3,
            'nama_divisi' => 'UI/UX & Multimedia',
            'deskripsi' => 'Merancang antarmuka pengguna, desain grafis, publikasi, dan dokumentasi kegiatan.',
            'kuota' => 8,
            'status' => 'Dibuka',
            'persyaratan' => [
                'Tertarik pada desain antarmuka (UI/UX), desain grafis, atau dokumentasi visual.',
                'Mampu menjaga konsistensi identitas visual publikasi kegiatan HIMAKOM.',
                'Mengikuti alur seleksi dan wawancara open recruitment HIMAKOM.',
            ],
        ],
    ];
}

Route::get('/', function () {
    $divisiList = dataDivisiOprec();

    return view('beranda', compact('divisiList'));
});

Route::get('/divisi/{id}', function ($id) {
    $semuaDivisi = dataDivisiOprec();

    if (! isset($semuaDivisi[$id])) {
        abort(404);
    }

    $divisi = $semuaDivisi[$id];

    return view('divisi-detail', compact('divisi'));
});

Route::get('/pendaftaran', function (Request $request) {
    $divisiList = dataDivisiOprec();
    $divisiTerpilih = $request->query('divisi');

    return view('pendaftaran', compact('divisiList', 'divisiTerpilih'));
});

Route::post('/pendaftaran', function (Request $request) {
    $validated = $request->validate([
        'nama' => 'required|string|max:120',
        'nim' => 'required|string|max:30',
        'no_hp' => 'required|string|max:20',
        'divisi' => 'required|string|max:100',
        'alasan' => 'required|string|max:1000',
    ]);

    return redirect('/pendaftaran')
        ->with('sukses', 'Pendaftaran oprec HIMAKOM berhasil dikirim!')
        ->with('data_pendaftar', $validated);
});