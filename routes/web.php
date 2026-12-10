<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ... pertahankan dataDivisiOprec(), Route::get('/'), dan Route::get('/divisi/{id}') di atas ...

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