@props([
    'id',
    'namaDivisi',
    'deskripsi',
    'kuota' => 0,
    'status' => 'Dibuka',
])

<div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex flex-col justify-between gap-4">
    <div class="space-y-2">
        <div class="flex items-center justify-between gap-2">
            <h2 class="font-semibold text-base text-slate-900">{{ $namaDivisi }}</h2>
            <span class="text-xs px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 font-medium">
                {{ $status }}
            </span>
        </div>
        <p class="text-sm text-slate-600 leading-relaxed">
            {{ $deskripsi }}
        </p>
    </div>

    <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
        <span>Kuota: <strong class="text-slate-700">{{ $kuota }} orang</strong></span>
        <a
            href="{{ url('/divisi/' . $id) }}"
            class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-700 text-white font-medium transition"
        >
            Lihat Detail
        </a>
    </div>
</div>