@php
    $judulTopbar = $judul ?? 'Dashboard Admin';
    $penggunaTopbar = auth()->user();
@endphp

<header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">
    <div class="h-14 px-4 sm:px-6 flex items-center justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[10px] text-slate-500 leading-tight">Sistem Informasi PKL</p>
            <h2 class="text-sm sm:text-base font-semibold text-slate-800 leading-tight mt-0.5 truncate">
                {{ $judulTopbar }}
            </h2>
        </div>

        <div class="flex items-center gap-2 flex-shrink-0">
            <div class="hidden sm:block text-right">
                <p class="text-[11px] font-semibold text-slate-800 leading-tight">
                    {{ $penggunaTopbar->name ?? 'Admin' }}
                </p>
                <p class="text-[9px] text-slate-500 leading-tight mt-0.5">
                    {{ $penggunaTopbar?->roleLabel() ?? 'Admin' }}
                </p>
            </div>

            <div
                class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center text-xs font-bold">
                {{ strtoupper(substr($penggunaTopbar->name ?? 'A', 0, 1)) }}
            </div>
        </div>
    </div>
</header>
