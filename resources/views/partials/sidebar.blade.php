@php
    $penggunaSidebar = auth()->user();
    $lebarSidebar = $lebar ?? 'w-60';
    $menuSidebar = \App\Support\SidebarMenu::for($penggunaSidebar);
    $labelPeran = $penggunaSidebar->role === 'admin'
        ? 'Super Admin'
        : $penggunaSidebar->roleLabel();
@endphp

<aside
    class="hidden lg:flex {{ $lebarSidebar }} bg-gradient-to-b from-[#0b1f3a] via-[#0d2547] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">

    {{-- BRAND --}}
    <div class="h-16 flex items-center gap-2 px-4 border-b border-white/10">

        <div
            class="w-9 h-9 rounded-lg bg-white shadow-lg shadow-blue-900/30 flex items-center justify-center p-1 flex-shrink-0">

            <img src="{{ asset('images/logo pt miu.png') }}" alt="Logo PT" class="w-full h-full object-contain"
                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

            <div class="hidden w-full h-full items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                    stroke="#0b376c" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10l9-5 9 5-9 5-9-5z" />
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M6 12v4.5c0 .83 2.69 3 6 3s6-2.17 6-3V12" />
                    <path stroke-linecap="round" d="M21 11v5" />
                </svg>
            </div>

        </div>

        <div class="min-w-0">
            <h1 class="font-bold text-xs leading-tight tracking-tight truncate">
                PT Mitra Inovasi Unggul
            </h1>
            <p class="text-[10px] text-blue-300 mt-0.5">
                Sistem Informasi PKL
            </p>
        </div>

    </div>

    {{-- MENU --}}
    <nav class="flex-1 px-2.5 py-4 space-y-1 overflow-y-auto">
        <p class="px-2.5 mb-2 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
            Menu Utama
        </p>

        @foreach ($menuSidebar as $item)
            @if ($item['locked'])
                <button type="button" data-locked-menu="{{ $item['label'] }}"
                    data-locked-roles="{{ $item['allowed_roles'] }}" aria-disabled="true"
                    title="Tidak ada akses. Hanya untuk {{ $item['allowed_roles'] }}."
                    class="w-full relative flex items-center gap-2.5 px-2.5 py-2.5 rounded-lg text-xs text-left text-slate-400 hover:bg-white/5 hover:text-slate-300 transition cursor-not-allowed">

                    <x-menu-icon :name="$item['icon']" class="w-4 h-4 flex-shrink-0 opacity-50" />

                    <span class="truncate">{{ $item['label'] }}</span>

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 flex-shrink-0 ml-auto text-amber-400"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <rect x="5" y="11" width="14" height="10" rx="2" />
                        <path stroke-linecap="round" d="M8 11V7a4 4 0 018 0v4" />
                    </svg>
                </button>
            @else
                <a href="{{ $item['url'] }}"
                    class="relative flex items-center gap-2.5 px-2.5 py-2.5 rounded-lg text-xs transition
                        {{ $item['active']
                            ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white font-semibold shadow-md shadow-blue-900/30'
                            : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">

                    @if ($item['active'])
                        <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 bg-white rounded-r-full"></span>
                    @endif

                    <x-menu-icon :name="$item['icon']" />

                    <span class="truncate">{{ $item['label'] }}</span>
                </a>
            @endif
        @endforeach
    </nav>

    {{-- PROFIL + LOGOUT --}}
    <div class="p-2.5 border-t border-white/10">

        <div class="flex items-center gap-2 px-2 py-2 mb-2 rounded-lg bg-white/5 border border-white/5">

            <div
                class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-xs font-bold flex-shrink-0">
                {{ strtoupper(substr($penggunaSidebar->name ?? 'P', 0, 1)) }}
            </div>

            <div class="min-w-0">
                <p class="text-xs font-semibold truncate">
                    {{ $penggunaSidebar->name ?? 'Pengguna' }}
                </p>
                <p class="text-[10px] text-slate-400 truncate">
                    {{ $labelPeran }}
                </p>
            </div>

        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                class="w-full flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-xs text-slate-300 hover:bg-red-500/10 hover:text-red-400 transition">

                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5M15 12H3" />
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M13 5V4a1 1 0 011-1h5a2 2 0 012 2v14a2 2 0 01-2 2h-5a1 1 0 01-1-1v-1" />
                </svg>

                <span>Keluar</span>
            </button>
        </form>

    </div>

</aside>

@include('partials.sidebar-lock-toast')
