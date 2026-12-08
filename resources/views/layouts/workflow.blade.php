@php
    $pengguna = auth()->user();

    $menu = match ($pengguna->role) {
        'pembimbing' => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'route' => 'pembimbing.dashboard'],
            ['key' => 'laporan', 'label' => 'Laporan Harian', 'route' => 'pembimbing.laporan.index'],
            ['key' => 'temuan', 'label' => 'Temuan Tester', 'route' => 'pembimbing.temuan.index'],
            ['key' => 'orders', 'label' => 'Bug / Request', 'route' => 'pembimbing.orders.index'],
            ['key' => 'weekly', 'label' => 'Weekly Meeting', 'route' => 'pembimbing.weekly.index'],
        ],
        'programmer' => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'route' => 'programmer.dashboard'],
            ['key' => 'laporan', 'label' => 'Laporan Harian', 'route' => 'programmer.laporan.index'],
            ['key' => 'orders', 'label' => 'Bug / Request', 'route' => 'programmer.orders.index'],
            ['key' => 'weekly', 'label' => 'Weekly Meeting', 'route' => 'programmer.weekly.index'],
        ],
        default => [],
    };

    $icons = [
        'dashboard' => '
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 10v10h14V10" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 20v-6h6v6" />',
        'laporan' => '
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
            <path stroke-linecap="round" d="M9 8h6M9 12h6M9 16h4" />',
        'temuan' => '
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 11l3 3L22 4" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11" />',
        'orders' => '
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 8l-2 2 2 2m8-4l2 2-2 2M10 6h4M10 18h4M12 3v3m0 12v3M3 12h3m12 0h3" />
            <circle cx="12" cy="12" r="4" />',
        'weekly' => '
            <rect x="3" y="4" width="18" height="17" rx="2" />
            <path stroke-linecap="round" d="M8 2v4M16 2v4M3 9h18" />',
    ];

    $active = $active ?? '';
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Sistem Informasi PKL' }} | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="bg-slate-100 text-slate-800 antialiased">
    <div class="min-h-screen lg:flex">

        {{-- SIDEBAR --}}
        @if ($pengguna->role === 'pembimbing')
            @include('pembimbing.partials.sidebar-menu')
        @else
        <aside
            class="hidden lg:flex w-60 bg-gradient-to-b from-[#0b1f3a] via-[#0d2547] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">
            <div class="h-16 flex items-center gap-2 px-4 border-b border-white/10">
                <div class="w-9 h-9 rounded-lg bg-white flex items-center justify-center p-1 flex-shrink-0">
                    <img src="{{ asset('images/logo pt miu.png') }}" alt="Logo PT" class="w-full h-full object-contain"
                        onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">

                    <div class="hidden w-full h-full items-center justify-center text-[10px] font-bold text-[#0b376c]">
                        MIU
                    </div>
                </div>

                <div class="min-w-0">
                    <h1 class="font-bold text-xs leading-tight truncate">PT Mitra Inovasi Unggul</h1>
                    <p class="text-[10px] text-blue-300 mt-0.5">Sistem Informasi PKL</p>
                </div>
            </div>

            <nav class="flex-1 px-2.5 py-4 space-y-1">
                <p class="px-2.5 mb-2 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                    Menu Utama
                </p>

                @foreach ($menu as $item)
                    @php($isActive = $active === $item['key'])

                    <a href="{{ route($item['route']) }}"
                        class="relative flex items-center gap-2.5 px-2.5 py-2.5 rounded-lg text-xs transition
                            {{ $isActive
                                ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md shadow-blue-900/30 font-semibold'
                                : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        @if ($isActive)
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 bg-white rounded-r-full"></span>
                        @endif

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            {!! $icons[$item['key']] ?? '' !!}
                        </svg>

                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="p-2.5 border-t border-white/10">
                <div class="flex items-center gap-2 px-2 py-2 mb-2 rounded-lg bg-white/5">
                    <div
                        class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-xs font-bold flex-shrink-0">
                        {{ strtoupper(substr($pengguna->name, 0, 1)) }}
                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-semibold truncate">{{ $pengguna->name }}</p>
                        <p class="text-[10px] text-slate-400">{{ $pengguna->roleLabel() }}</p>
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
        @endif

        {{-- KONTEN --}}
        <div class="flex-1 min-w-0 lg:ml-60">
            @if ($pengguna->role === 'pembimbing')
                @include('pembimbing.partials.topbar', ['judul' => $title ?? '', 'tautanMobile' => $menu, 'activeMobile' => $active])
            @else
            <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">
                <div class="h-14 px-4 sm:px-6 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-[10px] text-slate-500 leading-tight">Sistem Informasi PKL</p>
                        <h2 class="text-sm sm:text-base font-semibold text-slate-800 leading-tight mt-0.5 truncate">
                            {{ $title ?? '' }}
                        </h2>
                    </div>

                    <div class="flex items-center gap-2 flex-shrink-0">
                        <div class="hidden sm:block text-right">
                            <p class="text-[11px] font-semibold text-slate-800 leading-tight">{{ $pengguna->name }}</p>
                            <p class="text-[9px] text-slate-500 leading-tight mt-0.5">{{ $pengguna->roleLabel() }}</p>
                        </div>

                        <div
                            class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center text-xs font-bold">
                            {{ strtoupper(substr($pengguna->name, 0, 1)) }}
                        </div>
                    </div>
                </div>

                {{-- NAVIGASI MOBILE --}}
                <nav class="lg:hidden flex gap-1.5 overflow-x-auto px-3 pb-2">
                    @foreach ($menu as $item)
                        <a href="{{ route($item['route']) }}"
                            class="whitespace-nowrap rounded-lg px-3 py-1.5 text-[11px] font-medium
                                {{ $active === $item['key']
                                    ? 'bg-blue-600 text-white'
                                    : 'bg-slate-100 text-slate-600' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </header>
            @endif

            <main class="p-4 sm:p-6">
                @if (session('success') || session('status'))
                    <div
                        class="mb-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
                        {{ session('success') ?? session('status') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                        <p class="font-semibold mb-1">Terjadi kesalahan:</p>
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>
