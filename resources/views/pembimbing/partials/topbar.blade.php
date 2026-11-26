@php
    $judulTopbar = $judul ?? 'Dashboard PM';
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
                    {{ $penggunaTopbar->name ?? 'PM' }}
                </p>
                <p class="text-[9px] text-slate-500 leading-tight mt-0.5">
                    {{ $penggunaTopbar?->roleLabel() ?? 'PM' }}
                </p>
            </div>

            <div
                class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center text-xs font-bold">
                {{ strtoupper(substr($penggunaTopbar->name ?? 'P', 0, 1)) }}
            </div>
        </div>
    </div>

    @isset($tautanMobile)
        <nav class="lg:hidden flex gap-1.5 overflow-x-auto px-3 pb-2">
            @foreach ($tautanMobile as $itemMobile)
                @if ($itemMobile['locked'])
                    <span
                        class="whitespace-nowrap rounded-lg px-3 py-1.5 text-[11px] font-medium bg-slate-100 text-slate-400 cursor-not-allowed"
                        title="Hanya untuk {{ $itemMobile['allowed_roles'] }}">
                        {{ $itemMobile['label'] }}
                    </span>
                @else
                    <a href="{{ $itemMobile['url'] }}"
                        class="whitespace-nowrap rounded-lg px-3 py-1.5 text-[11px] font-medium
                            {{ $itemMobile['active']
                                ? 'bg-blue-600 text-white'
                                : 'bg-slate-100 text-slate-600' }}">
                        {{ $itemMobile['label'] }}
                    </a>
                @endif
            @endforeach
        </nav>
    @endisset
</header>
