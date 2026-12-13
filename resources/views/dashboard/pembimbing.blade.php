<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard PM | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>

        /* =========================================================
           ANIMASI DASHBOARD
        ========================================================= */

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


        @keyframes statShine {
            from {
                left: -60%;
            }

            to {
                left: 130%;
            }
        }


        @keyframes statRipple {
            to {
                transform: scale(2.8);
                opacity: 0;
            }
        }


        @keyframes iconPulseVar {

            0%,
            100% {
                box-shadow:
                    0 0 0 0 rgba(var(--pulse-color), 0.30);
            }

            50% {
                box-shadow:
                    0 0 0 8px rgba(var(--pulse-color), 0);
            }
        }


        /* =========================================================
           DASHBOARD CONTENT
        ========================================================= */

        .dashboard-enter {
            animation: fadeUp .55s ease-out both;
        }


        /* =========================================================
           STAT CARD
        ========================================================= */

        .stat-card {
            position: relative;
            overflow: hidden;
            cursor: pointer;

            opacity: 0;

            -webkit-tap-highlight-color: transparent;

            animation:
                fadeUp .55s cubic-bezier(.2, .7, .2, 1) forwards;

            transition:
                transform .28s cubic-bezier(.2, .7, .2, 1),
                box-shadow .28s ease,
                border-color .28s ease;
        }


        .stat-card:nth-child(1) {
            animation-delay: .05s;
        }

        .stat-card:nth-child(2) {
            animation-delay: .15s;
        }

        .stat-card:nth-child(3) {
            animation-delay: .25s;
        }

        .stat-card:nth-child(4) {
            animation-delay: .35s;
        }


        /* =========================================================
           HOVER CARD
        ========================================================= */

        .stat-card:hover {
            transform:
                translateY(-6px) scale(1.02);

            box-shadow:
                0 16px 30px rgba(15, 23, 42, .12);

            border-color:
                rgba(var(--pulse-color), .45);
        }


        /* =========================================================
           CLICK CARD
        ========================================================= */

        .stat-card:active {
            transform:
                translateY(-2px) scale(.98);
        }


        /* =========================================================
           ICON PULSE
        ========================================================= */

        .stat-icon-pulse {
            animation:
                iconPulseVar 2.4s ease-out infinite;

            transition:
                transform .3s cubic-bezier(.34, 1.56, .64, 1);
        }


        .stat-card:hover .stat-icon-pulse {
            transform:
                rotate(-8deg) scale(1.15);
        }


        /* =========================================================
           SHINE / KILAT
        ========================================================= */

        .stat-card::after {
            content: "";

            position: absolute;

            top: 0;
            left: -60%;

            width: 40%;
            height: 100%;

            background:
                linear-gradient(
                    115deg,
                    transparent,
                    rgba(255, 255, 255, .55),
                    transparent
                );

            transform:
                skewX(-20deg);

            pointer-events: none;

            opacity: 0;
        }


        .stat-card:hover::after {
            opacity: 1;

            animation:
                statShine .85s ease forwards;
        }


        /* =========================================================
           ANGKA STATISTIK
        ========================================================= */

        .stat-card-number {
            display: inline-block;

            transition:
                transform .28s cubic-bezier(.34, 1.56, .64, 1);
        }


        .stat-card:hover .stat-card-number {
            transform:
                scale(1.08);
        }


        /* =========================================================
           RIPPLE
        ========================================================= */

        .stat-card-ripple {
            position: absolute;

            border-radius: 50%;

            background:
                rgba(var(--pulse-color), .30);

            transform:
                scale(0);

            animation:
                statRipple .6s ease-out forwards;

            pointer-events: none;
        }


        /* =========================================================
           MENU SIDEBAR
        ========================================================= */

        .menu-link {
            transition:
                all .2s ease;
        }


        .menu-link:hover {
            transform:
                translateX(4px);
        }


        /* =========================================================
           REDUCED MOTION
        ========================================================= */

        @media (prefers-reduced-motion: reduce) {

            .dashboard-enter,
            .stat-card {
                animation: none !important;
                opacity: 1;
            }

            .stat-icon-pulse {
                animation: none;
            }

            .stat-card:hover,
            .stat-card:active,
            .menu-link:hover {
                transform: none;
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


<body class="bg-slate-100 text-slate-800 antialiased">


<div class="min-h-screen flex">


    <!-- =========================================================
         SIDEBAR
    ========================================================== -->

    @include('pembimbing.partials.sidebar-menu')



    <!-- =========================================================
         MAIN CONTENT
    ========================================================== -->

    <main
        class="flex-1 lg:ml-60 min-w-0">


        <!-- =====================================================
             TOP NAVBAR
        ====================================================== -->

        @include('pembimbing.partials.topbar', ['judul' => 'Dashboard PM'])



        <!-- =====================================================
             CONTENT
        ====================================================== -->

        <section
            class="p-5 sm:p-8">


            <!-- =================================================
                 WELCOME BANNER
            ================================================== -->

            <div
                class="dashboard-enter relative overflow-hidden mb-6 rounded-2xl bg-gradient-to-br from-[#0d2b57] via-[#12408c] to-[#1a56b8] px-5 sm:px-6 py-4 sm:py-5 text-white shadow-lg shadow-blue-900/15">


                <!-- DECORATION -->

                <span
                    class="pointer-events-none absolute -right-10 -top-16 w-56 h-56 rounded-full bg-white/10">
                </span>


                <span
                    class="pointer-events-none absolute right-16 bottom-[-60px] w-40 h-40 rounded-full bg-white/5">
                </span>


                <!-- CONTENT -->

                <div
                    class="relative z-10">


                    <div
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/10 text-xs font-medium mb-2">

                        <span class="w-2 h-2 bg-emerald-400 rounded-full"></span>

                        Dashboard PM

                    </div>


                    <h1
                        class="text-lg sm:text-xl font-bold">

                        Selamat datang,
                        {{ auth()->user()->name ?? 'PM' }}
                        👋

                    </h1>


                    <p
                        class="text-sm text-blue-100/80 mt-1 max-w-lg">

                        Pantau aktivitas dan laporan PKL tester bimbingan kamu melalui dashboard ini.

                    </p>

                </div>

            </div>



            <!-- =================================================
                 STATISTIK
            ================================================== -->

            <div
                class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">


                <!-- CARD 1 -->

                <a
                    class="stat-card group relative overflow-hidden bg-white border border-slate-200 rounded-2xl p-4 shadow-sm"
                    style="--pulse-color: 59, 130, 246;">


                    <span
                        class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-500 to-blue-400">
                    </span>


                    <div
                        class="flex items-start justify-between">


                        <div>

                            <p
                                class="text-sm font-medium text-slate-500 group-hover:text-blue-600 transition">

                                Laporan Harian

                            </p>


                            <p
                                class="stat-card-number text-2xl font-bold text-slate-900 mt-2">

                                {{ $totalLaporan ?? 0 }}

                            </p>


                            <p
                                class="text-xs text-slate-400 mt-2">

                                Total laporan PKL

                            </p>

                        </div>


                        <!-- ICON CARD LAPORAN SAMA SEPERTI SISWA -->

                        <div
                            class="stat-icon-pulse w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 text-white shadow-md shadow-blue-500/25 flex items-center justify-center"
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
                                    d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />

                                <path
                                    stroke-linecap="round"
                                    d="M9 8h6M9 12h6M9 16h4" />

                            </svg>

                        </div>

                    </div>

                </a>



                <!-- CARD 2 -->

                <a
                    class="stat-card group relative overflow-hidden bg-white border border-slate-200 rounded-2xl p-4 shadow-sm"
                    style="--pulse-color: 239, 68, 68;">


                    <span
                        class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-red-500 to-red-400">
                    </span>


                    <div
                        class="flex items-start justify-between">


                        <div>

                            <p
                                class="text-sm font-medium text-slate-500 group-hover:text-red-500 transition">

                                Bug / Testing

                            </p>


                            <p
                                class="stat-card-number text-2xl font-bold text-slate-900 mt-2">

                                {{ $totalTesting ?? 0 }}

                            </p>


                            <p
                                class="text-xs text-slate-400 mt-2">

                                Total hasil testing

                            </p>

                        </div>


                        <!-- ICON CARD BUG SAMA SEPERTI SISWA -->

                        <div
                            class="stat-icon-pulse w-10 h-10 rounded-xl bg-gradient-to-br from-red-500 to-red-600 text-white shadow-md shadow-red-500/25 flex items-center justify-center"
                            style="--pulse-color: 239, 68, 68;">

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

                        </div>

                    </div>

                </a>



                <!-- CARD 3 -->

                <a
                    class="stat-card group relative overflow-hidden bg-white border border-slate-200 rounded-2xl p-4 shadow-sm"
                    style="--pulse-color: 245, 158, 11;">


                    <span
                        class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-amber-500 to-amber-400">
                    </span>


                    <div
                        class="flex items-start justify-between">


                        <div>

                            <p
                                class="text-sm font-medium text-slate-500 group-hover:text-amber-500 transition">

                                Saran Perbaikan

                            </p>


                            <p
                                class="stat-card-number text-2xl font-bold text-slate-900 mt-2">

                                {{ $totalSaran ?? 0 }}

                            </p>


                            <p
                                class="text-xs text-slate-400 mt-2">

                                Total saran yang diberikan

                            </p>

                        </div>


                        <!-- ICON CARD SARAN SAMA SEPERTI SISWA -->

                        <div
                            class="stat-icon-pulse w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500 to-amber-600 text-white shadow-md shadow-amber-500/25 flex items-center justify-center"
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
                                    d="M9.5 18h5M10 21h4" />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M8 15.5c-1.25-1-2-2.53-2-4.25a6 6 0 1112 0c0 1.72-.75 3.25-2 4.25-.8.64-1 1.18-1 2H9c0-.82-.2-1.36-1-2z" />

                            </svg>

                        </div>

                    </div>

                </a>



                <!-- CARD 4 -->

                <a
                    class="stat-card group relative overflow-hidden bg-white border border-slate-200 rounded-2xl p-4 shadow-sm"
                    style="--pulse-color: 168, 85, 247;">


                    <span
                        class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-purple-500 to-purple-400">
                    </span>


                    <div
                        class="flex items-start justify-between">


                        <div>

                            <p
                                class="text-sm font-medium text-slate-500 group-hover:text-purple-600 transition">

                                Total Aktivitas

                            </p>


                            <p
                                class="stat-card-number text-2xl font-bold text-slate-900 mt-2">

                                {{ $totalAktivitas ?? 0 }}

                            </p>


                            <p
                                class="text-xs text-slate-400 mt-2">

                                Semua aktivitas PKL

                            </p>

                        </div>


                        <!-- ICON CARD AKTIVITAS SAMA SEPERTI SISWA -->

                        <div
                            class="stat-icon-pulse w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500 to-purple-600 text-white shadow-md shadow-purple-500/25 flex items-center justify-center"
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
                                    d="M4 19V5" />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M4 19h16" />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M7 15l4-4 3 3 5-6" />

                            </svg>

                        </div>

                    </div>

                </a>

            </div>
            <!-- =================================================
                 LAPORAN TERBARU
            ================================================== -->

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-5 items-start">

                <!-- LAPORAN TERBARU -->
                <div class="dashboard-enter xl:col-span-2 bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

                    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between gap-2">

                        <div>
                            <h3 class="text-base font-bold text-slate-900">Laporan Terbaru</h3>
                            <p class="text-xs text-slate-500 mt-1">Aktivitas laporan PKL terakhir</p>
                        </div>

                        <a href="{{ route('pembimbing.laporan.index') }}"
                            class="inline-flex items-center gap-1 text-sm font-semibold text-blue-600 hover:text-blue-700 hover:gap-2 transition-all">
                            Lihat Semua

                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>

                    <div class="p-5">

                        @forelse ($laporanTerbaru as $laporan)

                            <div class="flex items-center gap-4 p-4 rounded-xl border border-slate-200 hover:border-blue-200 hover:bg-blue-50/40 transition {{ $loop->last ? '' : 'mb-3' }}">

                                <div class="min-w-0 flex-1">
                                    <h4 class="text-sm font-semibold text-slate-800 truncate">
                                        {{ $laporan->judul ?? 'Laporan PKL' }}
                                    </h4>

                                    <p class="text-sm text-slate-500 mt-1 truncate">
                                        {{ \Illuminate\Support\Str::limit($laporan->kegiatan ?? 'Tidak ada deskripsi kegiatan.', 90) }}
                                    </p>

                                    <p class="text-xs text-slate-400 mt-1">
                                        {{ $laporan->tanggal ? \Carbon\Carbon::parse($laporan->tanggal)->translatedFormat('d M Y') : '-' }}
                                        <span class="text-slate-300">&middot;</span>
                                        {{ $laporan->user->name ?? 'Tester' }}
                                    </p>
                                </div>
                            </div>
                        @empty

                            <div class="py-10 text-center">
                                <div class="w-14 h-14 mx-auto rounded-2xl bg-blue-50 text-blue-400 flex items-center justify-center">
                                    <i class="fa-regular fa-folder-open text-xl"></i>
                                </div>

                                <h4 class="mt-3 text-sm font-semibold text-slate-700">Belum ada laporan</h4>

                                <p class="text-xs text-slate-500 mt-1">
                                    Laporan dari tester bimbingan kamu akan tampil di sini.
                                </p>
                            </div>
                        @endforelse

                    </div>
                </div>

                <!-- AKSI CEPAT -->
                <div class="dashboard-enter bg-white border border-slate-200 rounded-2xl shadow-sm">

                    <div class="px-5 py-4 border-b border-slate-200">
                        <h3 class="text-base font-bold text-slate-900">Aksi Cepat</h3>
                        <p class="text-xs text-slate-500 mt-1">Mulai aktivitas bimbingan</p>
                    </div>

                    <div class="p-5 space-y-3">

                        {{-- BUAT ORDER --}}
                        <a href="{{ route('pembimbing.orders.create') }}"
                            class="group flex items-center gap-3 p-4 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md shadow-blue-500/25 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">

                            <div class="w-10 h-10 shrink-0 rounded-xl bg-white/15 flex items-center justify-center text-lg group-hover:scale-110 transition-transform">
                                +
                            </div>

                            <div>
                                <p class="text-sm font-semibold">Buat Order</p>
                                <p class="text-xs text-blue-100 mt-0.5">Tugaskan Bug / Request ke programmer</p>
                            </div>
                        </a>

                        {{-- BUAT AGENDA WEEKLY MEETING --}}
                        <a href="{{ route('pembimbing.weekly.create') }}"
                            class="group flex items-center gap-3 p-4 rounded-xl bg-slate-50 hover:bg-white hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 border border-slate-200">

                            <div class="w-10 h-10 shrink-0 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <i class="fa-solid fa-calendar-plus"></i>
                            </div>

                            <div>
                                <p class="text-sm font-semibold text-slate-800">Buat Agenda Baru</p>
                                <p class="text-xs text-slate-500 mt-0.5">Jadwalkan agenda weekly meeting</p>
                            </div>
                        </a>

                    </div>
                </div>

            </div>

            <!-- =================================================
                 FOOTER
            ================================================== -->

            <div
                class="mt-6 text-center">


                <p
                    class="text-xs text-slate-400">

                    Sistem Informasi Laporan PKL • 2026

                </p>

            </div>


        </section>

    </main>

</div>



<!-- =========================================================
     RIPPLE CARD
========================================================== -->

<script>

    document
        .querySelectorAll('.stat-card')
        .forEach(function (card) {


            card.addEventListener('click', function (e) {


                var rect =
                    card.getBoundingClientRect();


                var size =
                    Math.max(
                        rect.width,
                        rect.height
                    ) * 1.2;


                var x =
                    (e.clientX ??
                        rect.left +
                        rect.width / 2)
                    -
                    rect.left
                    -
                    size / 2;


                var y =
                    (e.clientY ??
                        rect.top +
                        rect.height / 2)
                    -
                    rect.top
                    -
                    size / 2;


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



    @include('components.notification-modal')
</body>

</html>
