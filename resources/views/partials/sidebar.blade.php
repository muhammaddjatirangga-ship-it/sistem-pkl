@php
    $penggunaSidebar = auth()->user();
    $lebarSidebar = $lebar ?? ($penggunaSidebar?->role === 'admin' ? 'w-56' : 'w-60');
    $menuSidebar = \App\Support\SidebarMenu::for($penggunaSidebar);
@endphp

<aside
    class="hidden lg:flex {{ $lebarSidebar }} bg-gradient-to-b from-[#0b1f3a] via-[#0d2547] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">

    {{-- BRAND --}}

    <div class="h-14 flex items-center gap-2 px-4 border-b border-white/10 shrink-0">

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
                MIU Order App
            </p>
        </div>

    </div>

    {{-- MENU --}}

    <nav class="flex-1 px-2.5 py-3 space-y-0.5 overflow-y-auto">
        <p class="px-2.5 mb-2 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
            Menu Utama
        </p>

        @foreach ($menuSidebar as $item)
            <a href="{{ $item['url'] }}"
                class="relative flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-xs transition
                    {{ $item['active']
                        ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white font-semibold shadow-md shadow-blue-900/30'
                        : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">

                @if ($item['active'])
                    <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 bg-white rounded-r-full"></span>
                @endif

                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    @switch($item['icon'])
                        @case('dashboard')
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 10v10h14V10" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 20v-6h6v6" />
                        @break

                        @case('laporan')
                            <path stroke-linecap="round" d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                            <path stroke-linecap="round" d="M9 8h6M9 12h6M9 16h4" />
                        @break

                        @case('temuan')
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 11l3 3L22 4" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11" />
                        @break

                        @case('order')
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 8l-2 2 2 2m8-4l2 2-2 2M10 6h4M10 18h4M12 3v3m0 12v3M3 12h3m12 0h3" />
                            <circle cx="12" cy="12" r="4" />
                        @break

                        @case('project')
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V7z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 11h18" />
                        @break

                        @case('push')
                            <circle cx="6" cy="6" r="2.5" />
                            <circle cx="6" cy="18" r="2.5" />
                            <circle cx="18" cy="8" r="2.5" />
                            <path stroke-linecap="round" d="M6 8.5v7M18 10.5c0 3.5-3.6 3.6-8.5 4.5" />
                        @break

                        @case('weekly')
                            <rect x="3" y="4" width="18" height="17" rx="2" />
                            <path stroke-linecap="round" d="M8 2v4M16 2v4M3 9h18" />
                        @break

                        @case('feature')
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 2L2 7l10 5 10-5-10-5z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2 17l10 5 10-5M2 12l10 5 10-5" />
                        @break

                        @case('user')
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
                        @break
                    @endswitch
                </svg>

                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    {{-- PROFIL + LOGOUT --}}

    <div class="p-2.5 border-t border-white/10 shrink-0">

        <div class="flex items-center gap-2 px-2 py-1.5 mb-1.5 rounded-lg bg-white/5 border border-white/5">

            <div
                class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-xs font-bold flex-shrink-0">
                {{ strtoupper(substr($penggunaSidebar->name ?? 'P', 0, 1)) }}
            </div>

            <div class="min-w-0">
                <p class="text-xs font-semibold truncate">
                    {{ $penggunaSidebar->name ?? 'Pengguna' }}
                </p>
                <p class="text-[10px] text-slate-400">
                    {{ $penggunaSidebar?->roleLabel() }}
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
