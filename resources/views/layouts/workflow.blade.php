@php
    $pengguna = auth()->user();
    $menu = \App\Support\SidebarMenu::for($pengguna);
    $lebarKonten = $pengguna?->role === 'admin' ? 'lg:ml-56' : 'lg:ml-60';
    $active = $active ?? '';
    // Judul topbar: variabel $title dari controller, atau @section('title') dari view.
    $judulHalaman = trim((string) ($title ?? '')) !== '' ? $title : trim($__env->yieldContent('title'));
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judulHalaman !== '' ? $judulHalaman.' | ' : '' }}MIU Order App</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="bg-slate-100 text-slate-800 antialiased">
    <div class="min-h-screen lg:flex">

        {{-- SIDEBAR --}}
        @include('partials.sidebar')

        {{-- KONTEN --}}
        <div class="flex-1 min-w-0 {{ $lebarKonten }}">
            @if ($pengguna->role === 'pembimbing')
                @include('pembimbing.partials.topbar', ['judul' => $judulHalaman, 'tautanMobile' => $menu])
            @else
            <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">
                <div class="h-14 px-4 sm:px-6 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-[10px] text-slate-500 leading-tight">MIU Order App</p>
                        <h2 class="text-sm sm:text-base font-semibold text-slate-800 leading-tight mt-0.5 truncate">
                            {{ $judulHalaman }}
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
                        <a href="{{ $item['url'] }}"
                            class="whitespace-nowrap rounded-lg px-3 py-1.5 text-[11px] font-medium
                                {{ $item['active']
                                    ? 'bg-blue-600 text-white'
                                    : 'bg-slate-100 text-slate-600' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </header>
            @endif

            <main class="{{ request()->routeIs('programmer.dashboard') ? 'p-5 sm:p-8' : 'p-4 sm:p-6' }}">
                @yield('content')
            </main>

            @include('components.notification-modal')
        </div>
    </div>
</body>

</html>
