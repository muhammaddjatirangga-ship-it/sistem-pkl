
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Laporan | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-enter {
            animation: fadeUp .55s ease-out both;
        }

        .menu-link {
            transition: all .2s ease;
        }

        .menu-link:hover {
            transform: translateX(4px);
        }

        @media (prefers-reduced-motion: reduce) {
            .page-enter {
                animation: none;
            }

            .menu-link:hover {
                transform: none;
            }
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800 antialiased">

    <div class="min-h-screen flex">

        <!-- =====================================================
             SIDEBAR
        ====================================================== -->

        <aside
            class="hidden lg:flex w-72 bg-gradient-to-b from-[#0b1f3a] via-[#0d2a50] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">

            <!-- BRAND -->

            <div class="h-20 flex items-center px-6 border-b border-white/10">

                <div
                    class="w-11 h-11 rounded-xl bg-white shadow-lg shadow-blue-900/30 flex items-center justify-center mr-3 p-1.5 flex-shrink-0">

                    <img
                        src="{{ asset('images/logo pt miu.png') }}"
                        alt="Logo PT"
                        class="w-full h-full object-contain"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                    <div class="hidden w-full h-full items-center justify-center">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="w-6 h-6"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="#0b376c"
                            stroke-width="1.8">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M3 10l9-5 9 5-9 5-9-5z" />

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M6 12v4.5c0 .83 2.69 3 6 3s6-2.17 6-3V12" />

                            <path
                                stroke-linecap="round"
                                d="M21 11v5" />

                        </svg>

                    </div>

                </div>

                <div class="min-w-0">

                    <h1 class="font-bold text-sm leading-tight tracking-tight truncate">
                        PT Mitra Inovasi Unggul
                    </h1>

                    <p class="text-xs text-blue-300 mt-1">
                        Sistem Informasi PKL
                    </p>

                </div>

            </div>


            <!-- MENU -->

            <nav class="flex-1 px-4 py-6 space-y-2">

                <p
                    class="px-3 mb-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    Menu Utama
                </p>


                <!-- DASHBOARD -->

                <a
                    href="{{ route('siswa.dashboard') }}"
                    class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-white/10 hover:text-white">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M3 12l9-9 9 9" />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M5 10v10h14V10" />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M9 20v-6h6v6" />

                    </svg>

                    <span>
                        Dashboard
                    </span>

                </a>


                <!-- LAPORAN HARIAN -->

                <a
                    href="{{ route('siswa.laporan') }}"
                    class="relative flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg shadow-blue-900/30">

                    <span
                        class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-white rounded-r-full">
                    </span>

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <path
                            stroke-linecap="round"
                            d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />

                        <path
                            stroke-linecap="round"
                            d="M9 8h6M9 12h6M9 16h4" />

                    </svg>

                    <span class="font-medium">
                        Laporan Harian
                    </span>

                </a>


                <!-- BUG / TESTING -->

                <a
                    href="{{ route('siswa.testing.index') }}"
                    class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-white/10 hover:text-white">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M8 8l-2 2 2 2m8-4l2 2-2 2M10 6h4M10 18h4" />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 3v3m0 12v3M3 12h3m12 0h3" />

                        <circle
                            cx="12"
                            cy="12"
                            r="4" />

                    </svg>

                    <span>
                        Bug / Testing
                    </span>

                </a>


                <!-- SARAN PERBAIKAN -->

                <a
                    href="{{ route('siswa.saran.index') }}"
                    class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-white/10 hover:text-white">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M9.5 18h5M10 21h4" />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M8 15.5c-1.25-1-2-2.53-2-4.25a6 6 0 1112 0c0 1.72-.75 3.25-2 4.25-.8.64-1 1.18-1 2H9c0-.82-.2-1.36-1-2z" />

                    </svg>

                    <span>
                        Saran Perbaikan
                    </span>

                </a>

            </nav>


            <!-- PROFILE + LOGOUT -->

            <div class="p-4 border-t border-white/10">

                <div
                    class="flex items-center gap-3 px-3 py-3 mb-2 rounded-xl bg-white/5 border border-white/5">

                    <div
                        class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center font-bold shadow-md">

                        {{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 1)) }}

                    </div>

                    <div class="min-w-0">

                        <p class="text-sm font-semibold truncate">
                            {{ auth()->user()->name ?? 'Siswa' }}
                        </p>

                        <p class="text-xs text-slate-400">
                            Siswa
                        </p>

                    </div>

                </div>


                <!-- LOGOUT -->

                <form
                    method="POST"
                    action="{{ route('logout') }}">

                    @csrf

                    <button
                        type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-red-500/10 hover:text-red-400 transition">

                        <i class="fa-solid fa-right-from-bracket w-5 text-center"></i>

                        <span>
                            Keluar
                        </span>

                    </button>

                </form>

            </div>

        </aside>


        <!-- =====================================================
             MAIN
        ====================================================== -->

        <main class="flex-1 lg:ml-72 min-w-0">

            <!-- TOP NAVBAR -->

            <header
                class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">

                <div class="h-20 px-5 sm:px-8 flex items-center justify-between">

                    <div>

                        <p class="text-xs sm:text-sm text-slate-500">
                            Sistem Informasi PKL
                        </p>

                        <h2 class="text-lg sm:text-xl font-bold text-slate-800">
                            Detail Laporan
                        </h2>

                    </div>


                    <div class="flex items-center gap-3">

                        <div class="hidden sm:block text-right">

                            <p class="text-sm font-semibold text-slate-800">
                                {{ auth()->user()->name ?? 'Siswa' }}
                            </p>

                            <p class="text-xs text-slate-500">
                                Siswa
                            </p>

                        </div>

                        <div
                            class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center font-bold shadow-md">

                            {{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 1)) }}

                        </div>

                    </div>

                </div>

            </header>


            <!-- CONTENT -->

            <section class="p-5 sm:p-8">


                <!-- HEADER -->

                <div class="page-enter mb-7">

                    <div
                        class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#0d2b57] via-[#12408c] to-[#1a56b8] px-6 sm:px-8 py-7 text-white shadow-lg shadow-blue-900/15">

                        <span
                            class="pointer-events-none absolute -right-10 -top-16 w-56 h-56 rounded-full bg-white/10">
                        </span>

                        <span
                            class="pointer-events-none absolute right-16 bottom-[-60px] w-40 h-40 rounded-full bg-white/5">
                        </span>

                        <div class="relative z-10">

                            <p class="text-sm text-blue-200 mb-2">
                                Siswa
                            </p>

                            <h1 class="text-2xl sm:text-3xl font-bold">
                                Detail Laporan Harian
                            </h1>

                            <p class="text-sm sm:text-base text-blue-100/80 mt-2 max-w-2xl">
                                Lihat detail aktivitas PKL dan catatan dari pembimbing.
                            </p>

                        </div>

                    </div>

                </div>


                <!-- DETAIL KELOMPOK -->

                <div
                    class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 mb-6 page-enter">

                    <div class="flex items-center gap-4">

                        <div
                            class="w-14 h-14 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center font-bold text-xl shadow-md">

                            <i class="fa-solid fa-users"></i>

                        </div>

                        <div>

                            <p class="text-xs text-slate-400 uppercase tracking-wider font-semibold">
                                Kelompok
                            </p>

                            <h3 class="text-lg font-bold text-slate-800">
                                {{ $laporan->user->kelompok ?? auth()->user()->kelompok ?? '-' }}
                            </h3>

                            <p class="text-sm text-slate-500 mt-1">
                                Dibuat oleh: {{ $laporan->user->name ?? auth()->user()->name }}
                            </p>

                        </div>

                    </div>

                </div>


                <!-- DETAIL LAPORAN -->

                <div
                    class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-6 page-enter">

                    <div
                        class="px-6 py-5 border-b border-slate-200">

                        <div class="flex items-center gap-3">

                            <div
                                class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">

                                <i class="fa-regular fa-file-lines"></i>

                            </div>

                            <div>

                                <h3 class="text-lg font-bold text-slate-900">
                                    Informasi Laporan
                                </h3>

                                <p class="text-sm text-slate-500 mt-1">
                                    Detail aktivitas PKL yang dibuat oleh siswa.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="p-6 space-y-6">

                        <!-- TANGGAL -->

                        <div>

                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                                Tanggal
                            </p>

                            <div class="flex items-center gap-3">
                                <p class="text-sm font-semibold text-slate-700">
                                    {{ $laporan->tanggal->format('d/m/Y') }}
                                </p>

                            </div>

                        </div>


                        <!-- JUDUL -->

                        <div>

                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                                Hal yang Dilakukan
                            </p>

                            <div
                                class="rounded-xl bg-slate-50 border border-slate-200 px-4 py-4">

                                <p class="text-sm font-semibold text-slate-800 leading-relaxed">
                                    {{ $laporan->judul }}
                                </p>

                            </div>

                        </div>


                        <!-- KEGIATAN -->

                        <div>

                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                                Penjelasan
                            </p>

                            <div
                                class="rounded-xl bg-slate-50 border border-slate-200 px-4 py-4">

                                <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                                    {{ $laporan->kegiatan }}
                                </p>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- CATATAN PEMBIMBING -->

                <div
                    class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-6 page-enter">

                    <div
                        class="px-6 py-5 border-b border-slate-200">

                        <div class="flex items-center gap-3">

                            <div
                                class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">

                                <i class="fa-regular fa-comment-dots"></i>

                            </div>

                            <div>

                                <h3 class="text-lg font-bold text-slate-900">
                                    Catatan Pembimbing
                                </h3>

                                <p class="text-sm text-slate-500 mt-1">
                                    Catatan dan komentar dari pembimbing untuk laporan ini.
                                </p>

                            </div>

                        </div>

                    </div>


                    <!-- RIWAYAT CATATAN -->

                    <div class="p-6">

                        @if ($semuaCatatan->count() > 0)

                            <div class="space-y-4">

                                @foreach ($semuaCatatan as $catatan)

                                    <div
                                        class="rounded-xl border border-slate-200 bg-slate-50 p-4">

                                        <div class="flex items-start gap-3">

                                            <!-- AVATAR -->

                                            <div
                                                class="w-10 h-10 flex-shrink-0 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center font-bold text-sm shadow-sm">

                                                {{ strtoupper(substr($catatan->pembimbing->name ?? 'P', 0, 1)) }}

                                            </div>


                                            <div class="min-w-0 flex-1">

                                                <!-- NAMA + WAKTU -->

                                                <div
                                                    class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">

                                                    <p class="text-sm font-semibold text-slate-800">

                                                        {{ $catatan->pembimbing->name ?? 'Pembimbing' }}

                                                    </p>

                                                    <p class="text-xs text-slate-400">

                                                        {{ $catatan->created_at->format('d/m/Y H:i') }}

                                                    </p>

                                                </div>


                                                <!-- CATATAN -->

                                                <div
                                                    class="mt-3 rounded-lg bg-white border border-slate-200 px-4 py-3">

                                                    <p
                                                        class="text-sm text-slate-600 leading-relaxed whitespace-pre-line break-words">

                                                        {{ $catatan->catatan ?: 'Tidak ada catatan.' }}

                                                    </p>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        @else

                            <!-- EMPTY -->

                            <div class="text-center py-10">

                                <div
                                    class="w-16 h-16 mx-auto rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400">

                                    <i class="fa-regular fa-comment-dots text-2xl"></i>

                                </div>

                                <h4 class="mt-4 text-sm font-semibold text-slate-700">
                                    Belum ada catatan pembimbing
                                </h4>

                                <p class="text-sm text-slate-400 mt-1">
                                    Catatan dari pembimbing akan muncul di sini.
                                </p>

                            </div>

                        @endif

                    </div>

                </div>


                <!-- TOMBOL KEMBALI -->

                <div class="flex justify-start mb-8">

                    <a
                        href="{{ route('siswa.laporan') }}"
                        class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-slate-200 bg-white text-slate-600 font-semibold hover:bg-slate-50 transition">

                        <i class="fa-solid fa-arrow-left"></i>

                        Kembali

                    </a>

                </div>


                <!-- FOOTER -->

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