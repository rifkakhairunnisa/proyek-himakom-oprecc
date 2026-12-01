<?php

use App\Models\Lamaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

// Divisi Himakom
Route::get('/divisi', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'Daftar divisi Himakom',
        'data' => [
            ['id' => 1, 'nama_divisi' => 'Web Development'],
            ['id' => 2, 'nama_divisi' => 'Cyber Security'],
            ['id' => 3, 'nama_divisi' => 'UI/UX & Multimedia'],
        ]
    ]);
});

// Auth & Profil User
Route::post('/login', function (Request $request) {
    $user = User::where('email', $request->input('email'))->first();

    if (! $user || ! Hash::check($request->input('password'), $user->password)) {
        return response()->json([
            'status' => 'error',
            'message' => 'Email atau password salah'
        ], 401);
    }

    $token = $user->createToken('api-token')->plainTextToken;

    return response()->json([
        'status' => 'success',
        'message' => 'Login berhasil!',
        'token' => $token
    ]);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return response()->json([
        'status' => 'success',
        'user' => $request->user()
    ]);
});

Route::middleware('auth:sanctum')->put('/user', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $request->user()->id,
    ]);

    $user = $request->user();
    $user->update($validated);

    return response()->json([
        'status' => 'success',
        'message' => 'Profil mahasiswa berhasil diperbarui!',
        'user' => $user
    ]);
});

Route::middleware('auth:sanctum')->put('/password', function (Request $request) {
    $validated = $request->validate([
        'current_password' => 'required|string',
        'password' => 'required|string|min:6|confirmed',
    ]);

    $user = $request->user();

    if (!Hash::check($validated['current_password'], $user->password)) {
        return response()->json([
            'status' => 'error',
            'message' => 'Password lama tidak sesuai.'
        ], 422);
    }

    $user->update([
        'password' => Hash::make($validated['password']),
    ]);

    return response()->json([
        'status' => 'success',
        'message' => 'Password berhasil diperbarui!'
    ]);
});

Route::middleware('auth:sanctum')->post('/logout', function (Request $request) {
    $request->user()->currentAccessToken()->delete();

    return response()->json([
        'status' => 'success',
        'message' => 'Berhasil logout dan token telah dihapus!'
    ]);
});

// Kegiatan Himakom
Route::middleware('auth:sanctum')->get('/kegiatan', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'Daftar kegiatan Himakom',
        'data' => [
            [
                'id' => 1,
                'nama_kegiatan' => 'Open Recruitment Anggota Baru',
                'divisi' => 'Web Development',
                'status' => 'Berjalan'
            ],
            [
                'id' => 2,
                'nama_kegiatan' => 'Workshop Keamanan Aplikasi',
                'divisi' => 'Cyber Security',
                'status' => 'Terjadwal'
            ]
        ]
    ]);
});

// Lamaran Mahasiswa
Route::middleware('auth:sanctum')->post('/lamaran', function (Request $request) {
    $validated = $request->validate([
        'divisi' => 'required|string|max:100',
        'alasan' => 'required|string|max:1000',
        'no_hp' => 'nullable|string|max:20',
    ]);

    $lamaran = Lamaran::create([
        'user_id' => $request->user()->id,
        'divisi' => $validated['divisi'],
        'alasan' => $validated['alasan'],
        'no_hp' => $validated['no_hp'] ?? null,
        'status' => 'Terkirim',
    ]);

    return response()->json([
        'status' => 'success',
        'message' => 'Lamaran oprek Himakom berhasil disimpan ke database!',
        'data' => $lamaran
    ], 201);
});

Route::middleware('auth:sanctum')->get('/lamaran', function (Request $request) {
    $riwayat = Lamaran::where('user_id', $request->user()->id)
        ->latest()
        ->get();

    return response()->json([
        'status' => 'success',
        'message' => 'Riwayat lamaran oprek Himakom',
        'data' => $riwayat
    ]);
});

Route::middleware('auth:sanctum')->get('/lamaran/{id}', function (Request $request, $id) {
    $lamaran = Lamaran::where('id', $id)
        ->where('user_id', $request->user()->id)
        ->first();

    if (!$lamaran) {
        return response()->json([
            'status' => 'error',
            'message' => 'Data lamaran tidak ditemukan.'
        ], 404);
    }

    return response()->json([
        'status' => 'success',
        'data' => $lamaran
    ]);
});

Route::middleware('auth:sanctum')->delete('/lamaran/{id}', function (Request $request, $id) {
    $lamaran = Lamaran::where('id', $id)
        ->where('user_id', $request->user()->id)
        ->first();

    if (!$lamaran) {
        return response()->json([
            'status' => 'error',
            'message' => 'Data lamaran tidak ditemukan atau bukan milik akun ini.'
        ], 404);
    }

    $lamaran->delete();

    return response()->json([
        'status' => 'success',
        'message' => 'Lamaran berhasil dihapus/dibatalkan.'
    ]);
});

// Lihat semua lamaran (khusus panitia & admin)
Route::middleware('auth:sanctum')->get('/panitia/lamaran', function (Request $request) {
    if (!in_array($request->user()->role, ['panitia', 'admin'])) {
        return response()->json([
            'status' => 'error',
            'message' => 'Akses ditolak. Khusus panitia atau admin.'
        ], 403);
    }

    $lamaran = Lamaran::latest()->get();

    return response()->json([
        'status' => 'success',
        'data' => $lamaran
    ]);
});

// Ubah status lamaran (khusus panitia & admin)
Route::middleware('auth:sanctum')->put('/panitia/lamaran/{id}/status', function (Request $request, $id) {
    if (!in_array($request->user()->role, ['panitia', 'admin'])) {
        return response()->json([
            'status' => 'error',
            'message' => 'Akses ditolak. Khusus panitia atau admin.'
        ], 403);
    }

    $request->validate([
        'status' => ['required', 'string', 'in:Menunggu,Diterima,Ditolak'],
    ]);

    $lamaran = Lamaran::find($id);

    if (!$lamaran) {
        return response()->json([
            'status' => 'error',
            'message' => 'Data lamaran tidak ditemukan.'
        ], 404);
    }

    $lamaran->status = $request->status;
    $lamaran->save();

    return response()->json([
        'status' => 'success',
        'message' => 'Status lamaran berhasil diperbarui.',
        'data' => $lamaran
    ]);
});