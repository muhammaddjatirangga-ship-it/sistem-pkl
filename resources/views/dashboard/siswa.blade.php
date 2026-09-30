<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Siswa | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* =====================================================
           ANIMASI STATISTIK
        ====================================================== */

        @keyframes statCardIn {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stat-card {
            opacity: 0;
            animation: statCardIn 0.55s cubic-bezier(0.2, 0.7, 0.2, 1) forwards;
        }

        .stat-card:nth-child(1) {
            animation-delay: 0.05s;
        }

        .stat-card:nth-child(2) {
            animation-delay: 0.15s;
        }

        .stat-card:nth-child(3) {
            animation-delay: 0.25s;
        }

        .stat-card:nth-child(4) {
            animation-delay: 0.35s;
        }


        /* =====================================================
           PULSE ICON
        ====================================================== */

        @keyframes iconPulseVar {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(var(--pulse-color), 0.35);
            }

            50% {
                box-shadow: 0 0 0 8px rgba(var(--pulse-color), 0);
            }
        }

        .stat-icon-pulse {
            animation: iconPulseVar 2.4s ease-out infinite;
            --pulse-color: 59, 130, 246;
        }


        /* =====================================================
           HOVER CARD
        ====================================================== */

        .stat-card {
            cursor: pointer;
            -webkit-tap-highlight-color: transparent;

            transition:
                transform 0.28s cubic-bezier(0.2, 0.7, 0.2, 1),
                box-shadow 0.28s ease,
                border-color 0.28s ease;
        }

        .stat-card:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 16px 30px rgba(15, 23, 42, 0.12);
            border-color: rgba(
                var(--pulse-color, 59, 130, 246),
                0.45
            );
        }

        .stat-card:active {
            transform: translateY(-2px) scale(0.98);
        }


        /* =====================================================
           ICON HOVER
        ====================================================== */

        .stat-icon-pulse {
            transition:
                transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .stat-card:hover .stat-icon-pulse {
            transform: rotate(-8deg) scale(1.15);
        }


        /* =====================================================
           SHINE EFFECT
        ====================================================== */

        .stat-card::after {
            content: "";

            position: absolute;

            top: 0;
            left: -60%;

            width: 40%;
            height: 100%;

            background: linear-gradient(
                115deg,
                transparent,
                rgba(255, 255, 255, 0.55),
                transparent
            );

            transform: skewX(-20deg);

            pointer-events: none;

            opacity: 0;
        }

        .stat-card:hover::after {
            opacity: 1;
            animation: statShine 0.85s ease forwards;
        }

        @keyframes statShine {
            from {
                left: -60%;
            }

            to {
                left: 130%;
            }
        }


        /* =====================================================
           ANGKA STATISTIK
        ====================================================== */

        .stat-card-number {
            display: inline-block;

            transition:
                transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .stat-card:hover .stat-card-number {
            transform: scale(1.08);
        }


        /* =====================================================
           RIPPLE
        ====================================================== */

        .stat-card-ripple {
            position: absolute;

            border-radius: 50%;

            background: rgba(
                var(--pulse-color, 59, 130, 246),
                0.3
            );

            transform: scale(0);

            animation: statRipple 0.6s ease-out forwards;

            pointer-events: none;
        }

        @keyframes statRipple {
            to {
                transform: scale(2.8);
                opacity: 0;
            }
        }


        /* =====================================================
           REDUCED MOTION
        ====================================================== */

        @media (prefers-reduced-motion: reduce) {

            .stat-card {
                animation: none;
                opacity: 1;
            }

            .stat-icon-pulse {
                animation: none;
            }

            .stat-card:active {
                transform: none;
            }

            .stat-card:hover {
                transform: none;
                box-shadow: none;
            }

            .stat-card::after {
                display: none;
            }

            .stat-card-ripple {
                display: none;
            }
        }
    </style>
</head>


<body class="bg-slate-100 text-slate-800">

    <div class="min-h-screen flex">


        {{-- =====================================================
            SIDEBAR
        ====================================================== --}}

        <aside
            class="hidden lg:flex w-72 bg-gradient-to-b from-[#0b1f3a] via-[#0d2547] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">

            {{-- LOGO PT --}}

            <div class="h-20 flex items-center px-6 border-b border-white/10">

                <div
                    class="w-11 h-11 rounded-xl bg-white shadow-lg shadow-blue-900/30 flex items-center justify-center mr-3 p-1.5 flex-shrink-0">

                    <img
                        src="{{ asset('images/logo pt miu.png') }}"
                        alt="Logo PT"
                        class="w-full h-full object-contain"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                    {{-- LOGO CADANGAN --}}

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

                    <p class="text-xs text-blue-300">
                        Sistem Informasi PKL
                    </p>

                </div>

            </div>


            {{-- =================================================
                MENU
            ================================================== --}}

            <nav class="flex-1 px-4 py-6 space-y-2">

                <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Menu Utama
                </p>


                {{-- DASHBOARD --}}

                <a
                    href="{{ route('siswa.dashboard') }}"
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

                    <span class="font-medium">
                        Dashboard
                    </span>

                </a>


                {{-- LAPORAN HARIAN --}}

                <a
                    href="{{ route('siswa.laporan') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/8 hover:text-white hover:translate-x-1 transition-all duration-200">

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

                    <span>
                        Laporan Harian
                    </span>

                </a>


                {{-- BUG / TESTING --}}

                <a
                    href="#"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/8 hover:text-white hover:translate-x-1 transition-all duration-200">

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


                {{-- SARAN --}}

                <a
                    href="#"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/8 hover:text-white hover:translate-x-1 transition-all duration-200">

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


                {{-- RIWAYAT --}}

                <a
                    href="#"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/8 hover:text-white hover:translate-x-1 transition-all duration-200">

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
                            d="M3 12a9 9 0 109-9" />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M3 4v8h8" />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 7v5l3 2" />

                    </svg>

                    <span>
                        Riwayat Laporan
                    </span>

                </a>

            </nav>


            {{-- =================================================
                PROFILE / LOGOUT
            ================================================== --}}

            <div class="p-4 border-t border-white/10">

                <div
                    class="flex items-center gap-3 px-3 py-3 mb-2 rounded-xl bg-white/5">

                    <div
                        class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center font-bold shadow-md shadow-blue-900/30">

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


                {{-- LOGOUT --}}

                <form
                    method="POST"
                    action="{{ route('logout') }}">

                    @csrf

                    <button
                        type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-red-500/10 hover:text-red-400 transition">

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
                                d="M10 17l5-5-5-5" />

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M15 12H3" />

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M13 5V4a1 1 0 011-1h5a2 2 0 012 2v14a2 2 0 01-2 2h-5a1 1 0 01-1-1v-1" />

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


            {{-- =================================================
                TOPBAR
            ================================================== --}}

            <header
                class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">

                <div
                    class="h-20 px-5 sm:px-8 flex items-center justify-between">

                    <div>

                        <p class="text-xs sm:text-sm text-slate-500">
                            Sistem Informasi PKL
                        </p>

                        <h2 class="text-lg sm:text-xl font-bold text-slate-800">
                            Dashboard Siswa
                        </h2>

                    </div>


                    <div class="flex items-center gap-3">

                        {{-- NOTIFICATION --}}

                        <button
                            type="button"
                            class="relative w-10 h-10 rounded-xl border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-50 hover:border-slate-300 transition">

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
                                    d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-12 0v3.2a2 2 0 01-.6 1.4L4 17h5" />

                                <path
                                    stroke-linecap="round"
                                    d="M10 20h4" />

                            </svg>

                            <span
                                class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full">
                            </span>

                        </button>


                        {{-- USER NAME --}}

                        <div class="hidden sm:block text-right">

                            <p class="text-sm font-semibold text-slate-800">
                                {{ auth()->user()->name }}
                            </p>

                            <p class="text-xs text-slate-500">
                                Siswa
                            </p>

                        </div>


                        {{-- AVATAR --}}

                        <div
                            class="w-11 h-11 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/25">

                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                        </div>

                    </div>

                </div>

            </header>


            {{-- =================================================
                CONTENT
            ================================================== --}}

            <section class="p-5 sm:p-8">


                {{-- =================================================
                    WELCOME
                ================================================== --}}

                <div
                    class="relative overflow-hidden mb-8 rounded-2xl bg-gradient-to-br from-[#0d2b57] via-[#12408c] to-[#1a56b8] px-6 sm:px-8 py-8 sm:py-10 text-white shadow-lg shadow-blue-900/15">

                    <span
                        class="pointer-events-none absolute -right-10 -top-16 w-56 h-56 rounded-full bg-white/10">
                    </span>

                    <span
                        class="pointer-events-none absolute right-16 bottom-[-60px] w-40 h-40 rounded-full bg-white/5">
                    </span>

                    <div class="relative z-10">

                        <h1 class="text-2xl sm:text-3xl font-bold">

                            Selamat datang,
                            {{ auth()->user()->name }}
                            👋

                        </h1>

                        <p class="text-sm sm:text-base text-blue-100/80 mt-2 max-w-lg">

                            Pantau aktivitas dan laporan PKL kamu melalui dashboard ini.

                        </p>

                    </div>

                </div>


                {{-- =================================================
                    STATISTICS
                ================================================== --}}

                <div
                    class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">


                    {{-- TOTAL LAPORAN --}}

                    <div
                        class="stat-card group relative overflow-hidden bg-white border border-slate-200 rounded-2xl p-5 shadow-sm"
                        style="--pulse-color: 59, 130, 246;">

                        <span
                            class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-500 to-blue-400">
                        </span>

                        <div class="flex items-start justify-between">

                            <div>

                                <p class="text-sm font-medium text-slate-500">
                                    Total Laporan
                                </p>

                                <p
                                    class="stat-card-number text-3xl font-bold text-slate-900 mt-2">

                                    {{ $totalLaporan }}

                                </p>

                                <p class="text-xs text-slate-400 mt-2">
                                    Semua laporan PKL
                                </p>

                            </div>

                            <div
                                class="stat-icon-pulse w-11 h-11 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 text-white shadow-md shadow-blue-500/25 flex items-center justify-center"
                                style="--pulse-color: 59, 130, 246;">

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
                                        d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />

                                    <path
                                        stroke-linecap="round"
                                        d="M9 8h6M9 12h6M9 16h4" />

                                </svg>

                            </div>

                        </div>

                    </div>


                    {{-- DISETUJUI --}}

                    <div
                        class="stat-card group relative overflow-hidden bg-white border border-slate-200 rounded-2xl p-5 shadow-sm"
                        style="--pulse-color: 16, 185, 129;">

                        <span
                            class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-emerald-500 to-emerald-400">
                        </span>

                        <div class="flex items-start justify-between">

                            <div>

                                <p class="text-sm font-medium text-slate-500">
                                    Disetujui
                                </p>

                                <p
                                    class="stat-card-number text-3xl font-bold text-slate-900 mt-2">

                                    {{ $disetujui }}

                                </p>

                                <p class="text-xs text-slate-400 mt-2">
                                    Laporan telah disetujui
                                </p>

                            </div>

                            <div
                                class="stat-icon-pulse w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-600 text-white shadow-md shadow-emerald-500/25 flex items-center justify-center"
                                style="--pulse-color: 16, 185, 129;">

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
                                        d="M5 13l4 4L19 7" />

                                </svg>

                            </div>

                        </div>

                    </div>


                    {{-- PERLU REVISI --}}

                    <div
                        class="stat-card group relative overflow-hidden bg-white border border-slate-200 rounded-2xl p-5 shadow-sm"
                        style="--pulse-color: 245, 158, 11;">

                        <span
                            class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-amber-500 to-amber-400">
                        </span>

                        <div class="flex items-start justify-between">

                            <div>

                                <p class="text-sm font-medium text-slate-500">
                                    Perlu Revisi
                                </p>

                                <p
                                    class="stat-card-number text-3xl font-bold text-slate-900 mt-2">

                                    {{ $perluRevisi }}

                                </p>

                                <p class="text-xs text-slate-400 mt-2">
                                    Menunggu perbaikan
                                </p>

                            </div>

                            <div
                                class="stat-icon-pulse w-11 h-11 rounded-xl bg-gradient-to-br from-amber-500 to-amber-600 text-white shadow-md shadow-amber-500/25 flex items-center justify-center"
                                style="--pulse-color: 245, 158, 11;">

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
                                        d="M12 9v4" />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 17h.01" />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M10.3 4.5L2.9 17a2 2 0 001.7 3h14.8a2 2 0 001.7-3L13.7 4.5a2 2 0 00-3.4 0z" />

                                </svg>

                            </div>

                        </div>

                    </div>


                    {{-- MENUNGGU REVIEW --}}

                    <div
                        class="stat-card group relative overflow-hidden bg-white border border-slate-200 rounded-2xl p-5 shadow-sm"
                        style="--pulse-color: 168, 85, 247;">

                        <span
                            class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-purple-500 to-purple-400">
                        </span>

                        <div class="flex items-start justify-between">

                            <div>

                                <p class="text-sm font-medium text-slate-500">
                                    Menunggu Review
                                </p>

                                <p
                                    class="stat-card-number text-3xl font-bold text-slate-900 mt-2">

                                    {{ $menungguReview }}

                                </p>

                                <p class="text-xs text-slate-400 mt-2">
                                    Belum direview
                                </p>

                            </div>

                            <div
                                class="stat-icon-pulse w-11 h-11 rounded-xl bg-gradient-to-br from-purple-500 to-purple-600 text-white shadow-md shadow-purple-500/25 flex items-center justify-center"
                                style="--pulse-color: 168, 85, 247;">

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
                                        d="M12 6v6l4 2" />

                                    <circle
                                        cx="12"
                                        cy="12"
                                        r="9" />

                                </svg>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                    CONTENT GRID
                ================================================== --}}

                <div
                    class="grid grid-cols-1 xl:grid-cols-3 gap-6">


                    {{-- =================================================
                        LAPORAN TERBARU
                    ================================================== --}}

                    <div
                        class="xl:col-span-2 bg-white border border-slate-200 rounded-2xl shadow-sm">

                        <div
                            class="px-6 py-5 border-b border-slate-200 flex items-center justify-between">

                            <div>

                                <h3 class="text-lg font-bold text-slate-900">
                                    Laporan Terbaru
                                </h3>

                                <p class="text-sm text-slate-500 mt-1">
                                    Aktivitas laporan PKL terakhir
                                </p>

                            </div>


                            <a
                                href="{{ route('siswa.laporan') }}"
                                class="inline-flex items-center gap-1 text-sm font-semibold text-blue-600 hover:text-blue-700 hover:gap-2 transition-all">

                                Lihat Semua

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="w-4 h-4"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M9 5l7 7-7 7" />

                                </svg>

                            </a>

                        </div>


                        <div class="p-6">


                            {{-- JIKA BELUM ADA LAPORAN --}}

                            @if ($laporanTerbaru->isEmpty())

                                <div class="py-12 text-center">

                                    <div
                                        class="w-[72px] h-[72px] mx-auto rounded-2xl bg-gradient-to-br from-blue-50 to-slate-100 flex items-center justify-center text-blue-400">

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="w-8 h-8"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="1.5">

                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />

                                            <path
                                                stroke-linecap="round"
                                                d="M9 8h6M9 12h6M9 16h4" />

                                        </svg>

                                    </div>


                                    <h4 class="mt-4 font-semibold text-slate-700">
                                        Belum ada laporan
                                    </h4>


                                    <p class="text-sm text-slate-500 mt-1">
                                        Laporan yang kamu buat akan muncul di sini.
                                    </p>


                                    <a
                                        href="{{ route('siswa.laporan.create') }}"
                                        class="inline-flex items-center gap-2 mt-5 px-4 py-2 rounded-xl bg-blue-50 text-blue-600 text-sm font-semibold hover:bg-blue-100 transition">

                                        + Buat laporan pertama

                                    </a>

                                </div>


                            {{-- JIKA ADA LAPORAN --}}

                            @else

                                <div class="space-y-3">

                                    @foreach ($laporanTerbaru as $laporan)

                                        <div
                                            class="flex items-center gap-4 p-4 rounded-xl border border-slate-200 hover:border-blue-200 hover:bg-blue-50/40 transition">

                                            <div class="min-w-0 flex-1">

                                                <div class="flex items-center gap-2">

                                                    <h4
                                                        class="font-semibold text-slate-800 truncate">

                                                        {{ $laporan->judul }}

                                                    </h4>


                                                    @if ($laporan->status === 'Disetujui')

                                                        <span
                                                            class="shrink-0 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">

                                                            Disetujui

                                                        </span>

                                                    @elseif ($laporan->status === 'Perlu Revisi')

                                                        <span
                                                            class="shrink-0 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">

                                                            Perlu Revisi

                                                        </span>

                                                    @else

                                                        <span
                                                            class="shrink-0 px-2.5 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">

                                                            Menunggu

                                                        </span>

                                                    @endif

                                                </div>


                                                <p class="text-sm text-slate-500 mt-1 truncate">

                                                    {{ $laporan->kegiatan }}

                                                </p>


                                                <p class="text-xs text-slate-400 mt-1">

                                                    {{ $laporan->tanggal?->format('d M Y') }}

                                                </p>

                                            </div>

                                        </div>

                                    @endforeach

                                </div>

                            @endif

                        </div>

                    </div>


                    {{-- =================================================
                        AKSI CEPAT
                    ================================================== --}}

                    <div
                        class="bg-white border border-slate-200 rounded-2xl shadow-sm">

                        <div
                            class="px-6 py-5 border-b border-slate-200">

                            <h3 class="text-lg font-bold text-slate-900">
                                Aksi Cepat
                            </h3>

                            <p class="text-sm text-slate-500 mt-1">
                                Mulai aktivitas PKL kamu
                            </p>

                        </div>


                        <div class="p-6 space-y-3">


                            {{-- BUAT LAPORAN --}}

                            <a
                                href="{{ route('siswa.laporan.create') }}"
                                class="group flex items-center gap-3 p-4 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md shadow-blue-500/25 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">

                                <div
                                    class="w-10 h-10 rounded-lg bg-white/15 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">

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


                            {{-- BUG --}}

                            <a
                                href="#"
                                class="group flex items-center gap-3 p-4 rounded-xl bg-slate-50 hover:bg-white hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 border border-slate-200">

                                <div
                                    class="w-10 h-10 rounded-lg bg-red-100 text-red-600 flex items-center justify-center group-hover:scale-110 transition-transform">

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


                            {{-- SARAN --}}

                            <a
                                href="#"
                                class="group flex items-center gap-3 p-4 rounded-xl bg-slate-50 hover:bg-white hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 border border-slate-200">

                                <div
                                    class="w-10 h-10 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center group-hover:scale-110 transition-transform">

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


                {{-- =================================================
                    FOOTER
                ================================================== --}}

                <div class="mt-8 text-center">

                    <p class="text-xs text-slate-400">

                        Sistem Informasi Laporan PKL • 2026

                    </p>

                </div>

            </section>

        </main>

    </div>


    {{-- =====================================================
        RIPPLE SCRIPT
    ====================================================== --}}

    <script>

        document.querySelectorAll('.stat-card').forEach(function (card) {

            card.addEventListener('click', function (e) {

                var rect = card.getBoundingClientRect();

                var size = Math.max(
                    rect.width,
                    rect.height
                ) * 1.2;


                var x =
                    (e.clientX ?? rect.left + rect.width / 2)
                    - rect.left
                    - size / 2;


                var y =
                    (e.clientY ?? rect.top + rect.height / 2)
                    - rect.top
                    - size / 2;


                var ripple =
                    document.createElement('span');


                ripple.className =
                    'stat-card-ripple';


                ripple.style.width =
                    size + 'px';


                ripple.style.height =
                    size + 'px';


                ripple.style.left =
                    x + 'px';


                ripple.style.top =
                    y + 'px';


                card.appendChild(ripple);


                ripple.addEventListener(
                    'animationend',
                    function () {

                        ripple.remove();

                    }
                );

            });

        });

    </script>

</body>

</html>