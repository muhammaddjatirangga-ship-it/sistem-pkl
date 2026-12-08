<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Saran Perbaikan | MIU Order App</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800">

    @php
        $menus = [
            [
                'name' => 'Dashboard',
                'route' => route('siswa.dashboard'),
                'active' => false,
                'icon' => '
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 10v10h14V10" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 20v-6h6v6" />
                ',
            ],
            [
                'name' => 'Laporan Harian',
                'route' => route('siswa.laporan'),
                'active' => false,
                'icon' => '
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                    <path stroke-linecap="round" d="M9 8h6M9 12h6M9 16h4" />
                ',
            ],
            [
                'name' => 'Bug / Request',
                'route' => route('siswa.testing.index'),
                'active' => true,
                'icon' => '
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 8l-2 2 2 2m8-4l2 2-2 2M10 6h4M10 18h4" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v3m0 12v3M3 12h3m12 0h3" />
                    <circle cx="12" cy="12" r="4" />
                ',
            ],
        ];
    @endphp

    <div class="min-h-screen flex">

        {{-- SIDEBAR --}}
        <aside
            class="hidden lg:flex w-56 bg-gradient-to-b from-[#0b1f3a] via-[#0d2547] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">

            {{-- LOGO --}}
            <div class="h-14 flex items-center px-3 border-b border-white/10">

                <div
                    class="w-8 h-8 rounded-lg bg-white shadow-lg shadow-blue-900/30 flex items-center justify-center mr-2 flex-shrink-0 p-1">

                    <img src="{{ asset('images/logo pt miu.png') }}" alt="Logo PT" class="w-full h-full object-contain"
                        onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">

                    <div class="hidden w-full h-full items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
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
            <nav class="flex-1 px-2.5 py-3 space-y-1">

                <p class="px-2.5 mb-2 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                    Menu Utama
                </p>

                @foreach ($menus as $menu)
                    <a href="{{ $menu['route'] }}"
                        class="{{ $menu['active']
                            ? 'relative bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md shadow-blue-900/30'
                            : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' }}
                            flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-xs transition-all duration-200">

                        @if ($menu['active'])
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 bg-white rounded-r-full">
                            </span>
                        @endif

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            {!! $menu['icon'] !!}
                        </svg>

                        <span class="{{ $menu['active'] ? 'font-medium' : '' }}">
                            {{ $menu['name'] }}
                        </span>
                    </a>
                @endforeach

            </nav>

            {{-- USER SIDEBAR --}}
            <div class="p-2.5 border-t border-white/10">

                <div class="flex items-center gap-2 px-2 py-2 mb-2 rounded-lg bg-white/5">

                    <div
                        class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-xs font-bold shadow-md shadow-blue-900/30 flex-shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-semibold truncate">
                            {{ auth()->user()->name }}
                        </p>
                        <p class="text-[10px] text-slate-400">
                            Tester
                        </p>
                    </div>
                </div>

                {{-- LOGOUT --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                        class="w-full flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-xs text-slate-300 hover:bg-red-500/10 hover:text-red-400 transition">

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H3" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13 5V4a1 1 0 011-1h5a2 2 0 012 2v14a2 2 0 01-2 2h-5a1 1 0 01-1-1v-1" />
                        </svg>

                        <span>Keluar</span>
                    </button>
                </form>

            </div>
        </aside>

        {{-- MAIN --}}
        <main class="flex-1 min-w-0 lg:ml-56">

            {{-- TOPBAR --}}
            <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">

                <div class="h-12 px-4 sm:px-5 flex items-center justify-between">

                    {{-- TITLE --}}
                    <div class="min-w-0">
                        <p class="text-[9px] sm:text-[10px] text-slate-500 leading-tight">
                            MIU Order App
                        </p>

                        <h2 class="text-sm sm:text-base font-semibold text-slate-800 leading-tight mt-0.5">
                            Edit Saran Perbaikan
                        </h2>
                    </div>

                    {{-- USER --}}
                    <div class="flex items-center gap-2 flex-shrink-0">

                        <div class="hidden sm:block text-right">
                            <p class="text-[11px] font-semibold text-slate-800 leading-tight">
                                {{ auth()->user()->name }}
                            </p>
                            <p class="text-[9px] text-slate-500 leading-tight mt-0.5">
                                Tester
                            </p>
                        </div>

                        <div
                            class="w-7 h-7 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center text-[11px] font-bold shadow-sm">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>

                    </div>
                </div>
            </header>

            {{-- CONTENT --}}
            <section class="p-4 sm:p-5">

                {{-- VALIDATION ERRORS --}}
                @if ($errors->any())
                    <div class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700">

                        <p class="text-sm font-semibold mb-2">
                            Ada data yang perlu diperbaiki:
                        </p>

                        <ul class="list-disc list-inside text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- BACK --}}
                <a href="{{ route('siswa.saran.index') }}"
                    class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-500 hover:text-blue-600 transition mb-4">

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>

                    Kembali ke daftar saran
                </a>

                {{-- FORM CARD --}}
                <div class="max-w-4xl mx-auto">

                    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">

                        {{-- CARD HEADER --}}
                        <div class="px-5 sm:px-7 py-4 border-b border-slate-200 bg-white">

                            <div class="flex items-center gap-3">

                                <div
                                    class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">

                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 18h5M10 21h4" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 15.5c-1.25-1-2-2.53-2-4.25a6 6 0 1112 0c0 1.72-.75 3.25-2 4.25-.8.64-1 1.18-1 2H9c0-.82-.2-1.36-1-2z" />
                                    </svg>

                                </div>

                                <div>
                                    <h2 class="text-base sm:text-lg font-bold text-slate-800">
                                        Ubah Saran Perbaikan
                                    </h2>

                                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                                        Ubah isi saran perbaikan kamu.
                                    </p>
                                </div>

                            </div>
                        </div>

                        {{-- FORM --}}
                        <form method="POST" action="{{ route('siswa.saran.update', $saran) }}"
                            class="p-5 sm:p-7">

                            @csrf
                            @method('PUT')

                            {{-- PT --}}
                            <div class="mb-5">

                                <label for="pt"
                                    class="block text-xs sm:text-sm font-semibold text-slate-700 mb-2">
                                    PT / Sistem yang diuji
                                    <span class="text-red-500">*</span>
                                </label>

                                <input type="text" id="pt" name="pt"
                                    value="{{ old('pt', $saran->pt) }}"
                                    placeholder="Contoh: TSI, MTC, TSI&amp;MTC"
                                    class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-200 bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 outline-none transition"
                                    required autofocus>

                                @error('pt')
                                    <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- FITUR --}}
                            <div class="mb-5">

                                <label for="fitur"
                                    class="block text-xs sm:text-sm font-semibold text-slate-700 mb-2">
                                    Fitur
                                    <span class="text-red-500">*</span>
                                </label>

                                <input type="text" id="fitur" name="fitur"
                                    value="{{ old('fitur', $saran->fitur) }}"
                                    placeholder="Contoh: Search, Sidebar, Planning -> Work Order"
                                    class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-200 bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 outline-none transition"
                                    required>

                                @error('fitur')
                                    <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- TEMUAN --}}
                            <div class="mb-5">

                                <label for="temuan"
                                    class="block text-xs sm:text-sm font-semibold text-slate-700 mb-2">
                                    Temuan / Issue
                                    <span class="text-red-500">*</span>
                                </label>

                                <textarea id="temuan" name="temuan" rows="5" placeholder="Jelaskan masalah atau kekurangan yang ditemukan..."
                                    class="w-full px-3.5 py-3 text-sm rounded-lg border border-slate-200 bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 outline-none transition resize-y"
                                    required>{{ old('temuan', $saran->temuan) }}</textarea>

                                @error('temuan')
                                    <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- SARAN --}}
                            <div class="mb-6">

                                <label for="saran"
                                    class="block text-xs sm:text-sm font-semibold text-slate-700 mb-2">
                                    Saran Perbaikan
                                    <span class="text-red-500">*</span>
                                </label>

                                <textarea id="saran" name="saran" rows="5" placeholder="Tuliskan usulan perbaikan untuk temuan di atas..."
                                    class="w-full px-3.5 py-3 text-sm rounded-lg border border-slate-200 bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 outline-none transition resize-y"
                                    required>{{ old('saran', $saran->saran) }}</textarea>

                                @error('saran')
                                    <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- BUTTON --}}
                            <div
                                class="flex flex-col-reverse sm:flex-row sm:justify-between sm:items-center gap-3 pt-4 border-t border-slate-100">

                                <p class="text-[11px] text-slate-400">
                                    <span class="text-red-500">*</span>
                                    Wajib diisi
                                </p>

                                <div class="flex flex-col-reverse sm:flex-row gap-2.5">

                                    <a href="{{ route('siswa.saran.index') }}"
                                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-slate-200 text-xs sm:text-sm text-slate-600 font-semibold hover:bg-slate-50 transition">

                                        Batal
                                    </a>

                                    <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-blue-600 text-white text-xs sm:text-sm font-semibold hover:bg-blue-700 shadow-sm shadow-blue-600/20 transition">

                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>

                                        Simpan Perubahan
                                    </button>

                                </div>
                            </div>

                        </form>
                    </div>
                </div>

                {{-- FOOTER --}}
                <div class="mt-5 text-center">
                    <p class="text-[10px] sm:text-xs text-slate-400">
                        MIU Order App • 2026
                    </p>
                </div>

            </section>
        </main>
    </div>

    @include('components.notification-modal')
</body>

</html>
