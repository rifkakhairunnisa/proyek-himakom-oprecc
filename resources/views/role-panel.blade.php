@extends('Layouts.app')

@section('title', 'Panel ' . ucfirst($roleAktif) . ' — HIMAKOM Oprec')

@section('content')
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="min-w-0">
            <span class="oprec-badge inline-block px-3 py-1 rounded-full text-xs mb-2">
                Role Aktif: {{ strtoupper($roleAktif) }}
            </span>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900">
                {{ $roleAktif === 'admin' ? 'Kelola Data Pendaftar (Admin)' : 'Seleksi Pendaftar (Panitia)' }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1">
                {{ $roleAktif === 'admin'
                    ? 'Lihat seluruh pendaftar, tambah data baru, edit biodata/divisi, atau hapus data.'
                    : 'Khusus Panitia: tentukan status pendaftar apakah Lolos atau Tidak Lolos.' }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 text-xs sm:text-sm shrink-0">
            <a href="{{ url('/pendaftaran') }}" class="px-3 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 whitespace-nowrap">
                Form Mahasiswa
            </a>
            <a href="{{ url('/panitia') }}" class="px-3 py-2 rounded-lg border border-blue-200 whitespace-nowrap {{ $roleAktif === 'panitia' ? 'bg-blue-600 text-white' : 'bg-white text-blue-700' }}">
                Role Panitia
            </a>
            <a href="{{ url('/admin') }}" class="px-3 py-2 rounded-lg border border-blue-200 whitespace-nowrap {{ $roleAktif === 'admin' ? 'bg-blue-600 text-white' : 'bg-white text-blue-700' }}">
                Role Admin
            </a>
        </div>
    </div>

    @if (session('sukses'))
        <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs sm:text-sm font-medium text-emerald-800">
            {{ session('sukses') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs sm:text-sm text-red-700">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($roleAktif === 'admin')
        <div class="oprec-card rounded-2xl border p-4 sm:p-6 mb-8">
            <h2 class="text-base sm:text-lg font-bold text-slate-900 mb-4">
                {{ $editItem ? 'Edit Data Pendaftar #' . $editItem->id : 'Tambah Data Pendaftar Baru' }}
            </h2>

            <form
                action="{{ $editItem ? url('/admin/pendaftar/' . $editItem->id) : url('/admin/pendaftar') }}"
                method="POST"
                class="grid grid-cols-1 sm:grid-cols-2 gap-4"
            >
                @csrf
                @if ($editItem)
                    @method('PUT')
                @endif

                <div class="min-w-0">
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama', $editItem->nama ?? '') }}" required
                           class="oprec-input w-full min-w-0 rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                </div>

                <div class="min-w-0">
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">NIM</label>
                    <input type="text" name="nim" value="{{ old('nim', $editItem->nim ?? '') }}" required
                           class="oprec-input w-full min-w-0 rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                </div>

                <div class="min-w-0">
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $editItem->email ?? '') }}" required
                           class="oprec-input w-full min-w-0 rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                </div>

                <div class="min-w-0">
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">No. HP / WhatsApp</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $editItem->no_hp ?? '') }}" required
                           class="oprec-input w-full min-w-0 rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                </div>

                <div class="min-w-0">
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Divisi</label>
                    <select name="divisi" required class="oprec-input w-full min-w-0 rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                        @php $selectedDivisi = old('divisi', $editItem->divisi ?? ''); @endphp
                        @foreach ($divisiList as $div)
                            <option value="{{ $div['nama_divisi'] }}" {{ $selectedDivisi === $div['nama_divisi'] ? 'selected' : '' }}>
                                {{ $div['nama_divisi'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2 min-w-0">
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Alasan Bergabung</label>
                    <textarea name="alasan" rows="3" required
                              class="oprec-input w-full min-w-0 rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">{{ old('alasan', $editItem->alasan ?? '') }}</textarea>
                </div>

                <div class="sm:col-span-2 flex flex-wrap items-center gap-3">
                    <button type="submit" class="oprec-btn px-4 py-2 rounded-lg text-sm font-medium">
                        {{ $editItem ? 'Simpan Perubahan' : 'Tambah Pendaftar' }}
                    </button>
                    @if ($editItem)
                        <a href="{{ url('/admin') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 bg-white">
                            Batal Edit
                        </a>
                    @endif
                </div>
            </form>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm oprec-table-wrap">
        <table class="w-full min-w-[680px] text-left text-xs sm:text-sm">
            <thead class="bg-slate-100 text-slate-700 border-b border-slate-200">
                <tr>
                    <th class="py-3 px-4">Nama</th>
                    <th class="py-3 px-4">NIM</th>
                    <th class="py-3 px-4">Email</th>
                    <th class="py-3 px-4">No. HP</th>
                    <th class="py-3 px-4">Divisi</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($pendaftarList as $item)
                    <tr>
                        <td class="py-3 px-4 font-medium text-slate-900">{{ $item->nama }}</td>
                        <td class="py-3 px-4 whitespace-nowrap">{{ $item->nim }}</td>
                        <td class="py-3 px-4 whitespace-nowrap">{{ $item->email ?? '-' }}</td>
                        <td class="py-3 px-4 whitespace-nowrap">{{ $item->no_hp }}</td>
                        <td class="py-3 px-4">{{ $item->divisi }}</td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold
                                {{ $item->status === 'Lolos' ? 'bg-emerald-100 text-emerald-800' : ($item->status === 'Tidak Lolos' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <div class="oprec-action-group">
                                @if ($roleAktif === 'panitia')
                                    <form action="{{ url('/pendaftar/' . $item->id . '/status') }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="Lolos">
                                        <button type="submit" class="px-2.5 py-1 rounded bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium whitespace-nowrap">
                                            Tandai Lolos
                                        </button>
                                    </form>

                                    <form action="{{ url('/pendaftar/' . $item->id . '/status') }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="Tidak Lolos">
                                        <button type="submit" class="px-2.5 py-1 rounded bg-rose-600 hover:bg-rose-700 text-white text-xs font-medium whitespace-nowrap">
                                            Tidak Lolos
                                        </button>
                                    </form>
                                @elseif ($roleAktif === 'admin')
                                    <a href="{{ url('/admin?edit=' . $item->id) }}" class="px-2.5 py-1 rounded bg-amber-500 hover:bg-amber-600 text-white text-xs font-medium whitespace-nowrap">
                                        Edit
                                    </a>

                                    <form action="{{ url('/admin/pendaftar/' . $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data pendaftar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded bg-red-700 hover:bg-red-800 text-white text-xs font-medium whitespace-nowrap">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-6 px-4 text-center text-slate-500">
                            Belum ada data pendaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection