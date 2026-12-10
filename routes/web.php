<?php

use App\Models\Pendaftaran;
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

    $pendaftar = Pendaftaran::create([
        'nama' => $validated['nama'],
        'nim' => $validated['nim'],
        'no_hp' => $validated['no_hp'],
        'divisi' => $validated['divisi'],
        'alasan' => $validated['alasan'],
        'status' => 'Lolos',
    ]);

    return redirect('/pendaftaran')
        ->with('sukses', 'Pendaftaran oprec HIMAKOM berhasil dikirim — Status: ' . $pendaftar->status)
        ->with('data_pendaftar', $pendaftar->toArray());
});

Route::get('/panitia', function () {
    $pendaftarList = Pendaftaran::latest()->get();

    return view('role-panel', [
        'roleAktif' => 'panitia',
        'pendaftarList' => $pendaftarList,
        'divisiList' => dataDivisiOprec(),
        'editItem' => null,
    ]);
});

Route::get('/admin', function (Request $request) {
    $pendaftarList = Pendaftaran::latest()->get();
    $editItem = null;

    if ($request->filled('edit')) {
        $editItem = Pendaftaran::find($request->query('edit'));
    }

    return view('role-panel', [
        'roleAktif' => 'admin',
        'pendaftarList' => $pendaftarList,
        'divisiList' => dataDivisiOprec(),
        'editItem' => $editItem,
    ]);
});

Route::post('/admin/pendaftar', function (Request $request) {
    $validated = $request->validate([
        'nama' => 'required|string|max:120',
        'nim' => 'required|string|max:30',
        'no_hp' => 'required|string|max:20',
        'divisi' => 'required|string|max:100',
        'alasan' => 'required|string|max:1000',
        'status' => 'required|string|in:Menunggu,Lolos,Tidak Lolos',
    ]);

    Pendaftaran::create($validated);

    return redirect('/admin')->with('sukses', 'Data pendaftar baru berhasil ditambahkan.');
});

Route::post('/admin/pendaftar', function (Request $request) {
    $validated = $request->validate([
        'nama' => 'required|string|max:120',
        'nim' => 'required|string|max:30',
        'no_hp' => 'required|string|max:20',
        'divisi' => 'required|string|max:100',
        'alasan' => 'required|string|max:1000',
    ]);

    Pendaftaran::create([
        ...$validated,
        'status' => 'Lolos',
    ]);

    return redirect('/admin')->with('sukses', 'Data pendaftar baru berhasil ditambahkan.');
});

Route::put('/admin/pendaftar/{id}', function (Request $request, $id) {
    $pendaftar = Pendaftaran::findOrFail($id);

    $validated = $request->validate([
        'nama' => 'required|string|max:120',
        'nim' => 'required|string|max:30',
        'no_hp' => 'required|string|max:20',
        'divisi' => 'required|string|max:100',
        'alasan' => 'required|string|max:1000',
    ]);

    $pendaftar->update($validated);

    return redirect('/admin')->with('sukses', 'Data pendaftar berhasil diperbarui.');
});

// Khusus Panitia: ubah status menjadi Lolos atau Tidak Lolos
Route::patch('/pendaftar/{id}/status', function (Request $request, $id) {
    $pendaftar = Pendaftaran::findOrFail($id);

    $request->validate([
        'status' => 'required|string|in:Lolos,Tidak Lolos',
    ]);

    $pendaftar->update([
        'status' => $request->input('status'),
    ]);

    return redirect('/panitia')->with('sukses', 'Status pendaftar diubah menjadi ' . $pendaftar->status . '.');
});

Route::delete('/admin/pendaftar/{id}', function ($id) {
    $pendaftar = Pendaftaran::findOrFail($id);
    $pendaftar->delete();

    return redirect('/admin')->with('sukses', 'Data pendaftar berhasil dihapus.');
});