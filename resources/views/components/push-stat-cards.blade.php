@props([
    'tanggal',
    'totalPush',
    'programmerAktif',
    'totalProgrammer',
    'catatan' => 'Aktivitas programmer per hari',
])

{{-- Kartu statistik dipakai per tab, jadi angkanya mengikuti filter tab terkait. --}}
<div {{ $attributes->merge(['class' => 'grid grid-cols-1 sm:grid-cols-3 gap-2 mb-4']) }}>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm px-4 py-3">
        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Total Push</p>
        <p class="text-lg font-bold text-slate-900 leading-tight mt-0.5">{{ $totalPush }}</p>
        <p class="text-[10px] text-slate-400 mt-0.5">{{ $tanggal }}</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm px-4 py-3">
        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Programmer Sudah Push</p>
        <p class="text-lg font-bold text-slate-900 leading-tight mt-0.5">
            {{ $programmerAktif }} <span class="text-[11px] font-medium text-slate-400">/ {{ $totalProgrammer }}</span>
        </p>
        <p class="text-[10px] mt-0.5">
            <span class="text-slate-400">dari total programmer</span>

            @if ($totalProgrammer > $programmerAktif)
                <span class="font-semibold text-red-500">
                    &middot; {{ $totalProgrammer - $programmerAktif }} belum push
                </span>
            @endif
        </p>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm px-4 py-3">
        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Tanggal</p>
        <p class="text-sm font-bold text-slate-900 leading-tight mt-1">{{ $tanggal }}</p>
        <p class="text-[10px] text-slate-400 mt-0.5">{{ $catatan }}</p>
    </div>

</div>
