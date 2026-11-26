@php
    $pengguna = auth()->user();
    $menu = \App\Support\SidebarMenu::for($pengguna);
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
        @include('partials.sidebar')

        {{-- KONTEN --}}
        <div class="flex-1 min-w-0 lg:ml-60">
            @if ($pengguna->role === 'pembimbing')
                @include('pembimbing.partials.topbar', ['judul' => $title ?? '', 'tautanMobile' => $menu])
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
                        @if ($item['locked'])
                            <span
                                class="whitespace-nowrap rounded-lg px-3 py-1.5 text-[11px] font-medium bg-slate-100 text-slate-400 cursor-not-allowed"
                                title="Hanya untuk {{ $item['allowed_roles'] }}">
                                {{ $item['label'] }}
                            </span>
                        @else
                            <a href="{{ $item['url'] }}"
                                class="whitespace-nowrap rounded-lg px-3 py-1.5 text-[11px] font-medium
                                    {{ $item['active']
                                        ? 'bg-blue-600 text-white'
                                        : 'bg-slate-100 text-slate-600' }}">
                                {{ $item['label'] }}
                            </a>
                        @endif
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
