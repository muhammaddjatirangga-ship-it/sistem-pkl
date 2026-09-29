<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Harian | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800">

<div class="min-h-screen flex">

    {{-- =====================================================
         SIDEBAR
    ====================================================== --}}
    <aside class="hidden lg:flex w-72 bg-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">

        {{-- LOGO --}}
        <div class="h-20 flex items-center px-6 border-b border-white/10">

            <div class="w-11 h-11 rounded-xl bg-blue-600 flex items-center justify-center mr-3">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-6 h-6"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.8">

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M3 10l9-5 9 5-9 5-9-5z"
                    />

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M6 12v4.5c0 .83 2.69 3 6 3s6-2.17 6-3V12"
                    />

                    <path
                        stroke-linecap="round"
                        d="M21 11v5"
                    />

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


        {{-- MENU --}}
        <nav class="flex-1 px-4 py-6 space-y-2">

            <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                Menu Utama
            </p>

            {{-- DASHBOARD --}}
            <a href="{{ route('siswa.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/5 hover:text-white transition">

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

                <span>
                    Dashboard
                </span>

            </a>


            {{-- LAPORAN HARIAN --}}
            <a href="{{ route('siswa.laporan') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-600/20">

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

                <span class="font-medium">
                    Laporan Harian
                </span>

            </a>


            {{-- BUG / TESTING --}}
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

                    <circle cx="12"
                            cy="12"
                            r="4"/>

                </svg>

                <span>
                    Bug / Testing
                </span>

            </a>


            {{-- SARAN --}}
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


            {{-- RIWAYAT --}}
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


        {{-- USER + LOGOUT --}}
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

                <button
                    type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-red-500/10 hover:text-red-400 transition"
                >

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
         MAIN
    ====================================================== --}}
    <main class="flex-1 lg:ml-72">


        {{-- =================================================
             TOPBAR
        ================================================== --}}
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">

            <div class="h-20 px-5 sm:px-8 flex items-center justify-between">

                <div>

                    <p class="text-xs sm:text-sm text-slate-500">
                        Sistem Informasi PKL
                    </p>

                    <h2 class="text-lg sm:text-xl font-bold text-slate-800">
                        Laporan Harian
                    </h2>

                </div>


                <div class="flex items-center gap-3">

                    {{-- NOTIFICATION --}}
                    <button
                        type="button"
                        class="relative w-10 h-10 rounded-xl border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-50 transition"
                    >

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.8">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-12 0v3.2a2 2 0 01-.6 1.4L4 17h5"
                            />

                            <path
                                stroke-linecap="round"
                                d="M10 20h4"
                            />

                        </svg>

                        <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full"></span>

                    </button>


                    {{-- USER --}}
                    <div class="hidden sm:block text-right">

                        <p class="text-sm font-semibold text-slate-800">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="text-xs text-slate-500">
                            Siswa
                        </p>

                    </div>


                    {{-- AVATAR --}}
                    <div class="w-11 h-11 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                </div>

            </div>

        </header>


        {{-- =================================================
             PAGE CONTENT
        ================================================== --}}
        <section class="p-5 sm:p-8">


            {{-- =================================================
                 HERO HEADER
            ================================================== --}}
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#0b1f3a] to-blue-600 text-white p-6 sm:p-8 mb-7">

                {{-- Decorative circle --}}
                <div class="absolute -right-10 -top-16 w-64 h-64 rounded-full bg-white/10"></div>

                <div class="absolute right-20 bottom-[-80px] w-48 h-48 rounded-full bg-white/5"></div>


                <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

                    <div class="max-w-2xl">

                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/10 text-xs font-medium mb-4">

                            <span class="w-2 h-2 bg-emerald-400 rounded-full"></span>

                            Aktivitas PKL

                        </div>


                        <h1 class="text-2xl sm:text-3xl font-bold">
                            Laporan Harian
                        </h1>


                        <p class="text-blue-100 mt-2 leading-relaxed">
                            Catat kegiatan PKL, dokumentasikan aktivitas, dan pantau status laporan kamu dalam satu halaman.
                        </p>

                    </div>


                    <div>

                        <a
                            href="#"
                            class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white text-blue-700 font-semibold shadow-lg shadow-black/10 hover:bg-blue-50 transition"
                        >

                            <span class="text-xl leading-none">
                                +
                            </span>

                            Buat Laporan

                        </a>

                    </div>

                </div>

            </div>


            {{-- =================================================
                 STATISTIK
            ================================================== --}}
            <div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-7">

                {{-- TOTAL --}}
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">

                    <div class="flex items-center justify-between">

                        <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-5 h-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.8">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"
                                />

                                <path
                                    stroke-linecap="round"
                                    d="M9 8h6M9 12h6M9 16h4"
                                />

                            </svg>

                        </div>

                        <span class="text-xs font-medium text-slate-400">
                            Semua
                        </span>

                    </div>

                    <p class="text-sm text-slate-500 mt-4">
                        Total Laporan
                    </p>

                    <p class="text-3xl font-bold text-slate-900 mt-1">
                        0
                    </p>

                </div>


                {{-- MENUNGGU --}}
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">

                    <div class="flex items-center justify-between">

                        <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-5 h-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.8">

                                <circle
                                    cx="12"
                                    cy="12"
                                    r="9"
                                />

                                <path
                                    stroke-linecap="round"
                                    d="M12 7v5l3 2"
                                />

                            </svg>

                        </div>

                        <span class="text-xs font-medium text-amber-500">
                            Review
                        </span>

                    </div>

                    <p class="text-sm text-slate-500 mt-4">
                        Menunggu Review
                    </p>

                    <p class="text-3xl font-bold text-slate-900 mt-1">
                        0
                    </p>

                </div>


                {{-- DISETUJUI --}}
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">

                    <div class="flex items-center justify-between">

                        <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-5 h-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.8">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M5 13l4 4L19 7"
                                />

                            </svg>

                        </div>

                        <span class="text-xs font-medium text-emerald-500">
                            Selesai
                        </span>

                    </div>

                    <p class="text-sm text-slate-500 mt-4">
                        Disetujui
                    </p>

                    <p class="text-3xl font-bold text-slate-900 mt-1">
                        0
                    </p>

                </div>


                {{-- REVISI --}}
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">

                    <div class="flex items-center justify-between">

                        <div class="w-11 h-11 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-5 h-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.8">

                                <path
                                    stroke-linecap="round"
                                    d="M12 8v4"
                                />

                                <path
                                    stroke-linecap="round"
                                    d="M12 16h.01"
                                />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M10.3 4.5L2.9 17a2 2 0 001.7 3h14.8a2 2 0 001.7-3L13.7 4.5a2 2 0 00-3.4 0z"
                                />

                            </svg>

                        </div>

                        <span class="text-xs font-medium text-red-500">
                            Perbaikan
                        </span>

                    </div>

                    <p class="text-sm text-slate-500 mt-4">
                        Perlu Revisi
                    </p>

                    <p class="text-3xl font-bold text-slate-900 mt-1">
                        0
                    </p>

                </div>

            </div>


            {{-- =================================================
                 FILTER
            ================================================== --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 mb-7">

                <div class="flex flex-col xl:flex-row xl:items-end gap-4">

                    {{-- SEARCH --}}
                    <div class="flex-1">

                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Cari laporan
                        </label>

                        <div class="relative">

                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-5 h-5"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M21 21l-4.35-4.35m2.1-5.4a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z"
                                    />

                                </svg>

                            </div>

                            <input
                                type="text"
                                placeholder="Cari berdasarkan judul atau kegiatan..."
                                class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 outline-none transition"
                            >

                        </div>

                    </div>


                    {{-- STATUS --}}
                    <div class="w-full xl:w-56">

                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Status
                        </label>

                        <select
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 outline-none transition"
                        >

                            <option>
                                Semua Status
                            </option>

                            <option>
                                Menunggu
                            </option>

                            <option>
                                Disetujui
                            </option>

                            <option>
                                Perlu Revisi
                            </option>

                        </select>

                    </div>


                    {{-- TANGGAL --}}
                    <div class="w-full xl:w-56">

                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Periode
                        </label>

                        <select
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 outline-none transition"
                        >

                            <option>
                                Semua Periode
                            </option>

                            <option>
                                Minggu Ini
                            </option>

                            <option>
                                Bulan Ini
                            </option>

                            <option>
                                Bulan Lalu
                            </option>

                        </select>

                    </div>

                </div>

            </div>


            {{-- =================================================
                 DAFTAR LAPORAN
            ================================================== --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                {{-- HEADER --}}
                <div class="px-6 py-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                    <div>

                        <h3 class="text-lg font-bold text-slate-900">
                            Daftar Laporan
                        </h3>

                        <p class="text-sm text-slate-500 mt-1">
                            Riwayat kegiatan PKL yang sudah kamu catat.
                        </p>

                    </div>

                    <span class="inline-flex items-center w-fit px-3 py-1.5 rounded-lg bg-slate-100 text-slate-600 text-xs font-medium">
                        0 laporan
                    </span>

                </div>


                {{-- EMPTY STATE --}}
                <div class="px-6 py-20">

                    <div class="max-w-md mx-auto text-center">

                        <div class="relative w-24 h-24 mx-auto mb-6">

                            <div class="absolute inset-0 bg-blue-50 rounded-3xl rotate-6"></div>

                            <div class="relative w-full h-full bg-white border border-blue-100 rounded-3xl shadow-sm flex items-center justify-center text-blue-600">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-10 h-10"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.5">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        d="M9 8h6M9 12h6M9 16h4"
                                    />

                                </svg>

                            </div>

                        </div>


                        <h4 class="text-xl font-bold text-slate-800">
                            Belum ada laporan
                        </h4>


                        <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                            Belum ada kegiatan PKL yang tercatat.
                            Mulai buat laporan harian untuk menyimpan aktivitas PKL kamu.
                        </p>


                        <a
                            href="#"
                            class="inline-flex items-center justify-center gap-2 mt-6 px-5 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 shadow-lg shadow-blue-600/20 transition"
                        >

                            <span class="text-xl leading-none">
                                +
                            </span>

                            Buat Laporan Pertama

                        </a>

                    </div>

                </div>

            </div>


            {{-- FOOTER --}}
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