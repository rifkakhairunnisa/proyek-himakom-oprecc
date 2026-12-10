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

// Login & Logout 3 Role
Route::get('/login', function () {
    return view('login');
});

Route::post('/login', function (Request $request) {
    $validated = $request->validate([
        'role' => 'required|in:mahasiswa,panitia,admin',
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    $role = $validated['role'];
    $email = strtolower(trim($validated['email']));
    $password = $validated['password'];

    $akunTetap = [
        'mahasiswa' => ['email' => 'mahasiswa@himakom.id', 'password' => '123456', 'redirect' => '/dashboard-mahasiswa'],
        'panitia'   => ['email' => 'panitia@himakom.id',   'password' => '123456', 'redirect' => '/panitia'],
        'admin'     => ['email' => 'admin@himakom.id',     'password' => '123456', 'redirect' => '/admin'],
    ];

    if ($role === 'mahasiswa') {
        $pendaftarCocok = Pendaftaran::where('email', $email)
            ->where('nim', $password)
            ->latest()
            ->first();

        if ($pendaftarCocok) {
            session([
                'login_role' => 'mahasiswa',
                'login_email' => $pendaftarCocok->email,
                'pendaftar_id' => $pendaftarCocok->id,
            ]);

            return redirect('/dashboard-mahasiswa')->with('sukses', 'Berhasil masuk ke Dashboard Mahasiswa.');
        }
    }

    $target = $akunTetap[$role];
    if ($email !== strtolower($target['email']) || $password !== $target['password']) {
        $pesanBantuan = $role === 'mahasiswa'
            ? 'Login Mahasiswa gagal. Gunakan email mahasiswa@himakom.id + password 123456, atau email pendaftar + NIM sebagai password.'
            : 'Email atau password untuk role ' . strtoupper($role) . ' salah. Gunakan ' . $target['email'] . ' dan password 123456.';

        return back()->withInput()->with('error', $pesanBantuan);
    }

    session([
        'login_role' => $role,
        'login_email' => $email,
    ]);

    return redirect($target['redirect'])->with('sukses', 'Berhasil login sebagai ' . strtoupper($role) . '.');
});

Route::post('/logout', function () {
    session()->forget(['login_role', 'login_email', 'pendaftar_id']);

    return redirect('/login')->with('sukses', 'Anda telah keluar dari sistem.');
});

// Role Mahasiswa: Form Pendaftaran & Dashboard
Route::get('/pendaftaran', function (Request $request) {
    if (session('login_role') !== 'mahasiswa') {
        return redirect('/login')->with('error', 'Silakan login sebagai Mahasiswa terlebih dahulu.');
    }

    $divisiList = dataDivisiOprec();
    $divisiTerpilih = $request->query('divisi');

    return view('pendaftaran', compact('divisiList', 'divisiTerpilih'));
});

Route::post('/pendaftaran', function (Request $request) {
    if (session('login_role') !== 'mahasiswa') {
        return redirect('/login')->with('error', 'Silakan login sebagai Mahasiswa terlebih dahulu.');
    }

    $validated = $request->validate([
        'nama' => 'required|string|max:120',
        'nim' => 'required|string|max:30',
        'email' => 'required|email|max:120',
        'no_hp' => 'required|string|max:20',
        'divisi' => 'required|string|max:100',
        'alasan' => 'required|string|max:1000',
    ]);

    $pendaftar = Pendaftaran::create([
        'nama' => $validated['nama'],
        'nim' => $validated['nim'],
        'email' => strtolower(trim($validated['email'])),
        'no_hp' => $validated['no_hp'],
        'divisi' => $validated['divisi'],
        'alasan' => $validated['alasan'],
        'status' => 'Lolos',
    ]);

    session([
        'login_role' => 'mahasiswa',
        'login_email' => $pendaftar->email,
        'pendaftar_id' => $pendaftar->id,
    ]);

    return redirect('/dashboard-mahasiswa')
        ->with('sukses', 'Pendaftaran berhasil disimpan! Berikut dashboard status kelulusan kamu.');
});

Route::get('/dashboard-mahasiswa', function () {
    if (session('login_role') !== 'mahasiswa') {
        return redirect('/login')->with('error', 'Silakan login sebagai Mahasiswa terlebih dahulu.');
    }

    $pendaftar = null;
    if (session('pendaftar_id')) {
        $pendaftar = Pendaftaran::find(session('pendaftar_id'));
    }

    if (! $pendaftar && session('login_email')) {
        $pendaftar = Pendaftaran::where('email', session('login_email'))->latest()->first();
    }

    $semuaPendaftar = Pendaftaran::latest()->get();

    return view('dashboard-mahasiswa', compact('pendaftar', 'semuaPendaftar'));
});

// Role Panitia: Seleksi Lolos & Tidak Lolos
Route::get('/panitia', function () {
    if (session('login_role') !== 'panitia') {
        return redirect('/login')->with('error', 'Silakan login sebagai Panitia terlebih dahulu.');
    }

    $pendaftarList = Pendaftaran::latest()->get();

    return view('role-panel', [
        'roleAktif' => 'panitia',
        'pendaftarList' => $pendaftarList,
        'divisiList' => dataDivisiOprec(),
        'editItem' => null,
    ]);
});

Route::patch('/pendaftar/{id}/status', function (Request $request, $id) {
    if (session('login_role') !== 'panitia') {
        return redirect('/login')->with('error', 'Hanya Panitia yang dapat mengubah status kelulusan.');
    }

    $pendaftar = Pendaftaran::findOrFail($id);

    $request->validate([
        'status' => 'required|string|in:Lolos,Tidak Lolos',
    ]);

    $pendaftar->update([
        'status' => $request->input('status'),
    ]);

    return redirect('/panitia')->with('sukses', 'Status pendaftar ' . $pendaftar->nama . ' diubah menjadi ' . $pendaftar->status . '.');
});

// Role Admin: Kelola Data Pendaftar
Route::get('/admin', function (Request $request) {
    if (session('login_role') !== 'admin') {
        return redirect('/login')->with('error', 'Silakan login sebagai Admin terlebih dahulu.');
    }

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
    if (session('login_role') !== 'admin') {
        return redirect('/login')->with('error', 'Hanya Admin yang dapat menambah data pendaftar.');
    }

    $validated = $request->validate([
        'nama' => 'required|string|max:120',
        'nim' => 'required|string|max:30',
        'email' => 'required|email|max:120',
        'no_hp' => 'required|string|max:20',
        'divisi' => 'required|string|max:100',
        'alasan' => 'required|string|max:1000',
    ]);

    Pendaftaran::create([
        ...$validated,
        'email' => strtolower(trim($validated['email'])),
        'status' => 'Lolos',
    ]);

    return redirect('/admin')->with('sukses', 'Data pendaftar baru berhasil ditambahkan.');
});

Route::put('/admin/pendaftar/{id}', function (Request $request, $id) {
    if (session('login_role') !== 'admin') {
        return redirect('/login')->with('error', 'Hanya Admin yang dapat mengubah data pendaftar.');
    }

    $pendaftar = Pendaftaran::findOrFail($id);

    $validated = $request->validate([
        'nama' => 'required|string|max:120',
        'nim' => 'required|string|max:30',
        'email' => 'required|email|max:120',
        'no_hp' => 'required|string|max:20',
        'divisi' => 'required|string|max:100',
        'alasan' => 'required|string|max:1000',
    ]);

    $pendaftar->update([
        ...$validated,
        'email' => strtolower(trim($validated['email'])),
    ]);

    return redirect('/admin')->with('sukses', 'Data pendaftar berhasil diperbarui.');
});

Route::delete('/admin/pendaftar/{id}', function ($id) {
    if (session('login_role') !== 'admin') {
        return redirect('/login')->with('error', 'Hanya Admin yang dapat menghapus data pendaftar.');
    }

    $pendaftar = Pendaftaran::findOrFail($id);
    $pendaftar->delete();

    return redirect('/admin')->with('sukses', 'Data pendaftar berhasil dihapus.');
});