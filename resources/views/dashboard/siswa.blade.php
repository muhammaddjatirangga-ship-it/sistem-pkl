<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Siswa | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800">

    <div class="min-h-screen flex">

        {{-- =====================================================
            SIDEBAR
        ====================================================== --}}
        <aside class="hidden lg:flex w-72 bg-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">

            {{-- Logo --}}
            <div class="h-20 flex items-center px-6 border-b border-white/10">

                <div class="w-11 h-11 rounded-xl bg-blue-600 flex items-center justify-center mr-3">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-6 h-6"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M3 10l9-5 9 5-9 5-9-5z"/>
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M6 12v4.5c0 .83 2.69 3 6 3s6-2.17 6-3V12"/>
                        <path stroke-linecap="round"
                              d="M21 11v5"/>
                    </svg>
                </div>

                <div>
                    <h1 class="font-bold text-lg leading-tight">
                        PKL
                    </h1>

                    <p class="text-xs text-blue-300">
                        Sistem Informasi
                    </p>
                </div>

            </div>


            {{-- Menu --}}
            <nav class="flex-1 px-4 py-6 space-y-2">

                <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Menu Utama
                </p>

                {{-- Dashboard --}}
                <a href="{{ route('siswa.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-600/20">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M3 12l9-9 9 9"/>
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M5 10v10h14V10"/>
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M9 20v-6h6v6"/>
                    </svg>

                    <span class="font-medium">
                        Dashboard
                    </span>

                </a>


                {{-- Laporan Harian --}}
                <a href="#"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/5 hover:text-white transition">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                        <path stroke-linecap="round"
                              d="M9 8h6M9 12h6M9 16h4"/>
                    </svg>

                    <span>
                        Laporan Harian
                    </span>

                </a>


                {{-- Bug / Testing --}}
                <a href="#"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/5 hover:text-white transition">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M8 8l-2 2 2 2m8-4l2 2-2 2M10 6h4M10 18h4"/>
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 3v3m0 12v3M3 12h3m12 0h3"/>
                        <circle cx="12" cy="12" r="4"/>
                    </svg>

                    <span>
                        Bug / Testing
                    </span>

                </a>


                {{-- Saran --}}
                <a href="#"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/5 hover:text-white transition">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M9.5 18h5M10 21h4"/>
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M8 15.5c-1.25-1-2-2.53-2-4.25a6 6 0 1112 0c0 1.72-.75 3.25-2 4.25-.8.64-1 1.18-1 2H9c0-.82-.2-1.36-1-2z"/>
                    </svg>

                    <span>
                        Saran Perbaikan
                    </span>

                </a>


                {{-- Riwayat --}}
                <a href="#"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/5 hover:text-white transition">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M3 12a9 9 0 109-9"/>
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M3 4v8h8"/>
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 7v5l3 2"/>
                    </svg>

                    <span>
                        Riwayat Laporan
                    </span>

                </a>

            </nav>


            {{-- Profile / Logout --}}
            <div class="p-4 border-t border-white/10">

                <div class="flex items-center gap-3 px-3 py-3 mb-2">

                    <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div class="min-w-0">

                        <p class="text-sm font-semibold truncate">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="text-xs text-slate-400">
                            Siswa
                        </p>

                    </div>

                </div>


                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-red-500/10 hover:text-red-400 transition">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.8">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M10 17l5-5-5-5"/>
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M15 12H3"/>
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M13 5V4a1 1 0 011-1h5a2 2 0 012 2v14a2 2 0 01-2 2h-5a1 1 0 01-1-1v-1"/>
                        </svg>

                        <span>
                            Keluar
                        </span>

                    </button>

                </form>

            </div>

        </aside>


        {{-- =====================================================
            MAIN CONTENT
        ====================================================== --}}
        <main class="flex-1 lg:ml-72">

            {{-- TOPBAR --}}
            <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">

                <div class="h-20 px-5 sm:px-8 flex items-center justify-between">

                    <div>

                        <p class="text-xs sm:text-sm text-slate-500">
                            Sistem Informasi PKL
                        </p>

                        <h2 class="text-lg sm:text-xl font-bold text-slate-800">
                            Dashboard Siswa
                        </h2>

                    </div>


                    <div class="flex items-center gap-3">

                        <button type="button"
                                class="relative w-10 h-10 rounded-xl border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-50">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-5 h-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.8">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-12 0v3.2a2 2 0 01-.6 1.4L4 17h5"/>
                                <path stroke-linecap="round"
                                      d="M10 20h4"/>
                            </svg>

                            <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full"></span>

                        </button>


                        <div class="hidden sm:block text-right">

                            <p class="text-sm font-semibold text-slate-800">
                                {{ auth()->user()->name }}
                            </p>

                            <p class="text-xs text-slate-500">
                                Siswa
                            </p>

                        </div>


                        <div class="w-11 h-11 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>

                    </div>

                </div>

            </header>


            {{-- CONTENT --}}
            <section class="p-5 sm:p-8">

                {{-- Welcome --}}
                <div class="mb-8">

                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">
                        Selamat datang, {{ auth()->user()->name }} 👋
                    </h1>

                    <p class="text-sm sm:text-base text-slate-500 mt-2">
                        Pantau aktivitas dan laporan PKL kamu melalui dashboard ini.
                    </p>

                </div>


                {{-- =================================================
                    STATISTICS
                ================================================== --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

                    {{-- Total --}}
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">

                        <div class="flex items-start justify-between">

                            <div>

                                <p class="text-sm font-medium text-slate-500">
                                    Total Laporan
                                </p>

                                <p class="text-3xl font-bold text-slate-900 mt-2">
                                    0
                                </p>

                                <p class="text-xs text-slate-400 mt-2">
                                    Semua laporan PKL
                                </p>

                            </div>

                            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-5 h-5"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                                    <path stroke-linecap="round"
                                          d="M9 8h6M9 12h6M9 16h4"/>
                                </svg>

                            </div>

                        </div>

                    </div>


                    {{-- Disetujui --}}
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">

                        <div class="flex items-start justify-between">

                            <div>

                                <p class="text-sm font-medium text-slate-500">
                                    Disetujui
                                </p>

                                <p class="text-3xl font-bold text-slate-900 mt-2">
                                    0
                                </p>

                                <p class="text-xs text-slate-400 mt-2">
                                    Laporan telah disetujui
                                </p>

                            </div>

                            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-5 h-5"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M5 13l4 4L19 7"/>
                                </svg>

                            </div>

                        </div>

                    </div>


                    {{-- Revisi --}}
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">

                        <div class="flex items-start justify-between">

                            <div>

                                <p class="text-sm font-medium text-slate-500">
                                    Perlu Revisi
                                </p>

                                <p class="text-3xl font-bold text-slate-900 mt-2">
                                    0
                                </p>

                                <p class="text-xs text-slate-400 mt-2">
                                    Menunggu perbaikan
                                </p>

                            </div>

                            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-5 h-5"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M12 9v4"/>
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M12 17h.01"/>
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M10.3 4.5L2.9 17a2 2 0 001.7 3h14.8a2 2 0 001.7-3L13.7 4.5a2 2 0 00-3.4 0z"/>
                                </svg>

                            </div>

                        </div>

                    </div>


                    {{-- Menunggu --}}
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">

                        <div class="flex items-start justify-between">

                            <div>

                                <p class="text-sm font-medium text-slate-500">
                                    Menunggu Review
                                </p>

                                <p class="text-3xl font-bold text-slate-900 mt-2">
                                    0
                                </p>

                                <p class="text-xs text-slate-400 mt-2">
                                    Belum direview
                                </p>

                            </div>

                            <div class="w-11 h-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-5 h-5"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M12 6v6l4 2"/>
                                    <circle cx="12"
                                            cy="12"
                                            r="9"/>
                                </svg>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                    CONTENT GRID
                ================================================== --}}
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                    {{-- LAPORAN TERBARU --}}
                    <div class="xl:col-span-2 bg-white border border-slate-200 rounded-2xl shadow-sm">

                        <div class="px-6 py-5 border-b border-slate-200 flex items-center justify-between">

                            <div>

                                <h3 class="text-lg font-bold text-slate-900">
                                    Laporan Terbaru
                                </h3>

                                <p class="text-sm text-slate-500 mt-1">
                                    Aktivitas laporan PKL terakhir
                                </p>

                            </div>

                            <a href="#"
                               class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                                Lihat Semua
                            </a>

                        </div>


                        <div class="p-6">

                            {{-- Empty state --}}
                            <div class="py-12 text-center">

                                <div class="w-16 h-16 mx-auto rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="w-8 h-8"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="1.5">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                                        <path stroke-linecap="round"
                                              d="M9 8h6M9 12h6M9 16h4"/>
                                    </svg>

                                </div>

                                <h4 class="mt-4 font-semibold text-slate-700">
                                    Belum ada laporan
                                </h4>

                                <p class="text-sm text-slate-500 mt-1">
                                    Laporan yang kamu buat akan muncul di sini.
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- AKSI CEPAT --}}
                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">

                        <div class="px-6 py-5 border-b border-slate-200">

                            <h3 class="text-lg font-bold text-slate-900">
                                Aksi Cepat
                            </h3>

                            <p class="text-sm text-slate-500 mt-1">
                                Mulai aktivitas PKL kamu
                            </p>

                        </div>


                        <div class="p-6 space-y-3">

                            <a href="#"
                               class="flex items-center gap-3 p-4 rounded-xl bg-blue-600 text-white hover:bg-blue-700 transition">

                                <div class="w-10 h-10 rounded-lg bg-white/15 flex items-center justify-center text-xl">
                                    +
                                </div>

                                <div>
                                    <p class="font-semibold">
                                        Buat Laporan Harian
                                    </p>

                                    <p class="text-xs text-blue-100 mt-0.5">
                                        Catat kegiatan PKL hari ini
                                    </p>
                                </div>

                            </a>


                            <a href="#"
                               class="flex items-center gap-3 p-4 rounded-xl bg-slate-50 hover:bg-slate-100 transition border border-slate-200">

                                <div class="w-10 h-10 rounded-lg bg-red-100 text-red-600 flex items-center justify-center">
                                    🐞
                                </div>

                                <div>
                                    <p class="font-semibold text-slate-800">
                                        Laporkan Bug
                                    </p>

                                    <p class="text-xs text-slate-500 mt-0.5">
                                        Catat hasil testing
                                    </p>
                                </div>

                            </a>


                            <a href="#"
                               class="flex items-center gap-3 p-4 rounded-xl bg-slate-50 hover:bg-slate-100 transition border border-slate-200">

                                <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center">
                                    💡
                                </div>

                                <div>
                                    <p class="font-semibold text-slate-800">
                                        Kirim Saran
                                    </p>

                                    <p class="text-xs text-slate-500 mt-0.5">
                                        Tambahkan saran perbaikan
                                    </p>
                                </div>

                            </a>

                        </div>

                    </div>

                </div>


                {{-- FOOTER INFO --}}
                <div class="mt-8 text-center">

                    <p class="text-xs text-slate-400">
                        Sistem Informasi Laporan PKL • 2026
                    </p>

                </div>

            </section>

        </main>

    </div>

</body>

</html>