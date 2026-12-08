<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard PM | MIU Order App</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>

        [x-cloak] {
            display: none !important;
        }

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

                        Pantau aktivitas dan laporan harian tester di tim kamu melalui dashboard ini.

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

                                Total laporan harian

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

                                Semua aktivitas tim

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
                 LAPORAN TERBARU + BEBAN PROGRAMMER
            ================================================== -->

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-5 items-start mb-6">

                <!-- LAPORAN TERBARU -->
                <div class="dashboard-enter xl:col-span-2 bg-white border border-slate-200 rounded-2xl shadow-sm">

                    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between gap-2">

                        <div>
                            <h3 class="text-base font-bold text-slate-900">Laporan Terbaru</h3>
                            <p class="text-xs text-slate-500 mt-1">Aktivitas laporan terakhir</p>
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

                            <a href="{{ route('pembimbing.laporan.show', $laporan) }}"
                                class="flex items-center gap-4 p-4 rounded-xl border border-slate-200 hover:border-blue-200 hover:bg-blue-50/40 focus:outline-none focus:ring-2 focus:ring-blue-200 transition {{ $loop->last ? '' : 'mb-3' }}">

                                <div class="min-w-0 flex-1">
                                    <h4 class="text-sm font-semibold text-slate-800 truncate">
                                        {{ $laporan->judul ?? 'Laporan Harian' }}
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
                            </a>
                        @empty

                            <div class="py-10 text-center">
                                <div class="w-14 h-14 mx-auto rounded-2xl bg-blue-50 text-blue-400 flex items-center justify-center">
                                    <i class="fa-regular fa-folder-open text-xl"></i>
                                </div>

                                <h4 class="mt-3 text-sm font-semibold text-slate-700">Belum ada laporan</h4>

                                <p class="text-xs text-slate-500 mt-1">
                                    Laporan dari tester di tim kamu akan tampil di sini.
                                </p>
                            </div>
                        @endforelse

                    </div>
                </div>

                <!-- BEBAN PROGRAMMER -->
                <div class="dashboard-enter bg-white border border-slate-200 rounded-2xl shadow-sm">

                    <div class="px-5 py-4 border-b border-slate-200">
                        <h3 class="text-base font-bold text-slate-900">Jumlah Total Order Programmer</h3>
                        <p class="text-xs text-slate-500 mt-1">Distribusi order yang sedang dikerjakan</p>
                    </div>

                    <div class="p-5">

                        <div class="flex items-center gap-3 p-4 rounded-xl bg-slate-50 border border-slate-100">

                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center">
                                <i class="fa-solid fa-users"></i>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Total Order Ongoing</p>
                                <p class="text-xl font-bold text-slate-900 leading-tight">{{ $totalOngoingOrders }}</p>
                            </div>
                        </div>

                        @php
                            $avatarColors = ['bg-blue-500', 'bg-purple-500', 'bg-teal-500', 'bg-amber-500', 'bg-rose-500'];
                        @endphp

                        @if ($programmerWorkload->isEmpty())

                            <div class="py-8 text-center">
                                <p class="text-sm font-medium text-slate-700">Belum ada programmer</p>
                                <p class="text-xs text-slate-500 mt-1">Data akan tampil setelah akun programmer dibuat.</p>
                            </div>
                        @else

                            <div class="mt-4 space-y-3">
                                @foreach ($programmerWorkload as $programmer)
                                    @php
                                        $ongoing = (int) $programmer->ongoing_orders_count;
                                        $barPercent = $maxOngoingOrders > 0
                                            ? (int) round($ongoing / $maxOngoingOrders * 100)
                                            : 0;
                                        $inisial = \Illuminate\Support\Str::of($programmer->name)
                                            ->explode(' ')
                                            ->filter()
                                            ->take(2)
                                            ->map(fn (string $bagian): string => \Illuminate\Support\Str::substr($bagian, 0, 1))
                                            ->implode('');
                                        $ordersOngoing = collect($programmerOrders[$programmer->id] ?? []);
                                    @endphp

                                    <div x-data="{
                                        open: false,
                                        cari: '',
                                        cocok(haystack) {
                                            const kata = this.cari.trim().toLowerCase();

                                            return kata === '' || haystack.includes(kata);
                                        },
                                        hasilKosong() {
                                            return [...this.$refs.daftar.querySelectorAll('[data-cari]')]
                                                .every((baris) => !this.cocok(baris.dataset.cari));
                                        },
                                    }">

                                    <div class="flex items-center gap-3">

                                        <span class="w-9 h-9 shrink-0 rounded-full text-white text-xs font-bold uppercase flex items-center justify-center {{ $avatarColors[$loop->index % count($avatarColors)] }}">
                                            {{ $inisial }}
                                        </span>

                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-slate-800 truncate">
                                                {{ $programmer->name }}
                                            </p>

                                            <div class="mt-1.5 h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                                <div class="h-full rounded-full {{ $ongoing > 0 ? 'bg-blue-500' : 'bg-transparent' }}"
                                                    style="width: {{ $barPercent }}%"></div>
                                            </div>
                                        </div>

                                        @if ($ongoing > 0)
                                            <button type="button" @click="open = true"
                                                title="Pilih order ongoing {{ $programmer->name }}"
                                                class="text-sm font-medium text-slate-700 shrink-0 whitespace-nowrap rounded hover:text-blue-600 hover:underline">
                                                {{ $ongoing }} Order
                                            </button>
                                        @else
                                            <span class="text-sm font-medium text-slate-400 shrink-0 whitespace-nowrap">
                                                0 Order
                                            </span>
                                        @endif
                                    </div>

                                    @if ($ongoing > 0)
                                        <div x-show="open" x-cloak
                                            @keydown.escape.window="open = false"
                                            class="fixed inset-0 z-50 flex items-center justify-center p-4">

                                            <div class="fixed inset-0 bg-slate-900/50" @click="open = false"></div>

                                            <div class="relative mx-auto w-full max-w-lg max-h-[85vh] bg-white rounded-2xl shadow-xl flex flex-col overflow-hidden">

                                                <div class="shrink-0 flex items-start justify-between gap-3 px-5 py-4 border-b border-slate-200">
                                                    <div>
                                                        <h4 class="text-base font-bold text-slate-900">
                                                            Order Ongoing - {{ $programmer->name }}
                                                        </h4>
                                                        <p class="text-xs text-slate-500 mt-1">
                                                            {{ $ongoing }} order sedang dikerjakan &middot; pilih untuk buka detail
                                                        </p>
                                                    </div>

                                                    <button type="button" @click="open = false"
                                                        class="w-8 h-8 shrink-0 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 flex items-center justify-center">
                                                        <i class="fa-solid fa-xmark"></i>
                                                    </button>
                                                </div>

                                                <div class="shrink-0 px-5 py-3 border-b border-slate-200">
                                                    <input type="search" x-model="cari"
                                                        aria-label="Cari order"
                                                        placeholder="Cari no order, modul, atau feature..."
                                                        class="w-full h-9 rounded-lg border border-slate-300 px-3 text-xs text-slate-700 placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500">
                                                </div>

                                                <div x-ref="daftar"
                                                    class="riwayat-scrollbar flex-1 min-h-0 overflow-y-auto overscroll-contain divide-y divide-slate-100">

                                                    @foreach ($ordersOngoing as $ongoingOrder)
                                                        <a href="{{ route('pembimbing.orders.show', $ongoingOrder['id']) }}"
                                                            data-cari="{{ \Illuminate\Support\Str::lower($ongoingOrder['no_order'].' '.$ongoingOrder['modul'].' '.$ongoingOrder['feature']) }}"
                                                            x-show="cocok($el.dataset.cari)"
                                                            class="flex items-start gap-3 px-5 py-3 hover:bg-slate-50">

                                                            <div class="flex-1 min-w-0">
                                                                <p class="text-sm font-semibold text-slate-800">
                                                                    {{ $ongoingOrder['no_order'] }}
                                                                </p>
                                                                <p class="text-xs text-slate-500 mt-0.5 truncate">
                                                                    {{ $ongoingOrder['modul'] }} &middot; {{ $ongoingOrder['feature'] }}
                                                                </p>
                                                            </div>

                                                            <span
                                                                class="shrink-0 text-[11px] font-semibold px-2 py-1 rounded-full bg-blue-50 text-blue-700">
                                                                {{ $ongoingOrder['diperbarui'] }}
                                                            </span>

                                                        </a>
                                                    @endforeach

                                                    <p x-show="hasilKosong()" x-cloak
                                                        class="px-5 py-6 text-center text-sm text-slate-500">
                                                        Order tidak ditemukan.
                                                    </p>

                                                </div>

                                                <div class="shrink-0 px-5 py-3 border-t border-slate-200 text-right">
                                                    <button type="button" @click="open = false"
                                                        class="h-8 rounded-lg bg-slate-100 px-3 text-xs font-semibold text-slate-700 hover:bg-slate-200">
                                                        Tutup
                                                    </button>
                                                </div>

                                            </div>

                                        </div>
                                    @endif

                                    </div>
                                @endforeach
                            </div>
                        @endif

                    </div>
                </div>

            </div>




            <!-- =================================================
                 FOOTER
            ================================================== -->

            <!-- =================================================
                 AKTIVITAS PUSH PROGRAMMER
            ================================================== -->

            <div class="dashboard-enter bg-white border border-slate-200 rounded-2xl shadow-sm mb-6">

                <div class="px-5 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">

                    <div>
                        <h3 class="text-base font-bold text-slate-900">Aktivitas Push Programmer</h3>
                        <p class="text-xs text-slate-500 mt-1">
                            Jumlah order yang di-push (Done Commit &amp; Push) per programmer, 1 order dihitung 1 push &middot; {{ $labelTanggalPush }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">

                        <form method="GET" action="{{ route('pembimbing.dashboard') }}"
                            class="flex items-center gap-1.5">

                            <label for="tanggal-push" class="sr-only">Tanggal</label>

                            <input type="date" id="tanggal-push" name="tanggal"
                                value="{{ $tanggalPushTerpilih }}" max="{{ $tanggalPushMaks }}"
                                class="h-8 rounded-lg border border-slate-300 px-2 text-xs text-slate-700 focus:border-indigo-500 focus:ring-indigo-500">

                            <button type="submit"
                                class="h-8 rounded-lg bg-indigo-600 px-3 text-xs font-semibold text-white hover:bg-indigo-700">
                                Lihat
                            </button>
                        </form>

                        <span
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-indigo-50 text-indigo-700 text-xs font-semibold">
                            <i class="fa-solid fa-code-branch"></i>
                            {{ $totalPushHariIni }} push
                        </span>

                    </div>

                </div>

                <div class="p-5">

                    @if ($programmerPush->isEmpty())

                        <div class="py-8 text-center">
                            <p class="text-sm font-medium text-slate-700">Belum ada programmer</p>
                            <p class="text-xs text-slate-500 mt-1">Data push akan tampil setelah akun programmer dibuat.</p>
                        </div>
                    @else

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                            @foreach ($programmerPush as $push)
                                @php
                                    $inisialPush = \Illuminate\Support\Str::of($push['nama'])
                                        ->explode(' ')
                                        ->filter()
                                        ->take(2)
                                        ->map(fn (string $bagian): string => \Illuminate\Support\Str::substr($bagian, 0, 1))
                                        ->implode('');
                                    $punyaPush = $push['total'] > 0;
                                @endphp

                                <div x-data="{
                                    open: false,
                                    cari: '',
                                    cocok(haystack) {
                                        const kata = this.cari.trim().toLowerCase();

                                        return kata === '' || haystack.includes(kata);
                                    },
                                    hasilKosong() {
                                        return [...this.$refs.daftar.querySelectorAll('[data-cari]')]
                                            .every((baris) => !this.cocok(baris.dataset.cari));
                                    },
                                }">

                                    <div
                                        @if ($punyaPush) @click="open = true" role="button" tabindex="0"
                                            @keydown.enter="open = true" @keydown.space.prevent="open = true" @endif
                                        class="flex items-center gap-3 p-3 rounded-xl border transition {{ $punyaPush ? 'border-indigo-100 bg-indigo-50/40 cursor-pointer hover:border-indigo-300 hover:shadow-sm' : 'border-slate-200 bg-slate-50' }}">

                                        <span
                                            class="w-9 h-9 shrink-0 rounded-full text-white text-xs font-bold uppercase flex items-center justify-center {{ $punyaPush ? 'bg-indigo-500' : 'bg-slate-400' }}">
                                            {{ $inisialPush }}
                                        </span>

                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-slate-800 truncate">
                                                {{ $push['nama'] }}
                                            </p>
                                            <p class="text-[11px] text-slate-500 mt-0.5">
                                                {{ $punyaPush
                                                    ? ($pushHariIni ? 'Sudah push hari ini' : 'Sudah push pada tanggal ini')
                                                    : ($pushHariIni ? 'Belum ada push hari ini' : 'Belum ada push pada tanggal ini') }}
                                            </p>
                                            @if ($punyaPush)
                                                <p class="text-[11px] font-semibold text-indigo-600 mt-1">
                                                    Klik untuk lihat rincian
                                                </p>
                                            @endif
                                        </div>

                                        <span
                                            class="shrink-0 text-xs font-semibold px-2.5 py-1 rounded-full {{ $punyaPush ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-200 text-slate-500' }}">
                                            {{ $push['total'] }} push
                                        </span>

                                    </div>

                                    @if ($punyaPush)

                                        <div x-show="open" x-cloak
                                            @keydown.escape.window="open = false"
                                            class="fixed inset-0 z-50 flex items-center justify-center p-4">

                                            <div class="fixed inset-0 bg-slate-900/50" @click="open = false"></div>

                                            <div class="relative mx-auto w-full max-w-lg max-h-[85vh] bg-white rounded-2xl shadow-xl flex flex-col overflow-hidden">

                                                <div class="shrink-0 flex items-start justify-between gap-3 px-5 py-4 border-b border-slate-200">
                                                    <div>
                                                        <h4 class="text-base font-bold text-slate-900">
                                                            Rincian Push - {{ $push['nama'] }}
                                                        </h4>
                                                        <p class="text-xs text-slate-500 mt-1">
                                                            {{ $push['total'] }} order di-push &middot; {{ $labelTanggalPush }}
                                                        </p>
                                                    </div>

                                                    <button type="button" @click="open = false"
                                                        class="w-8 h-8 shrink-0 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 flex items-center justify-center">
                                                        <i class="fa-solid fa-xmark"></i>
                                                    </button>
                                                </div>

                                                <div class="shrink-0 px-5 py-3 border-b border-slate-200">
                                                    <input type="search" x-model="cari"
                                                        aria-label="Cari order"
                                                        placeholder="Cari no order, modul, atau feature..."
                                                        class="w-full h-9 rounded-lg border border-slate-300 px-3 text-xs text-slate-700 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
                                                </div>

                                                <div x-ref="daftar"
                                                    class="riwayat-scrollbar flex-1 min-h-0 overflow-y-auto overscroll-contain divide-y divide-slate-100">

                                                    @foreach ($push['orders'] as $pushOrder)
                                                        <a href="{{ route('pembimbing.orders.show', $pushOrder['id']) }}"
                                                            data-cari="{{ \Illuminate\Support\Str::lower($pushOrder['no_order'].' '.$pushOrder['modul'].' '.$pushOrder['feature']) }}"
                                                            x-show="cocok($el.dataset.cari)"
                                                            class="flex items-start gap-3 px-5 py-3 hover:bg-slate-50">

                                                            <div class="flex-1 min-w-0">
                                                                <p class="text-sm font-semibold text-slate-800">
                                                                    {{ $pushOrder['no_order'] }}
                                                                </p>
                                                                <p class="text-xs text-slate-500 mt-0.5 truncate">
                                                                    {{ $pushOrder['modul'] }} &middot; {{ $pushOrder['feature'] }}
                                                                </p>
                                                            </div>

                                                            <span
                                                                class="shrink-0 text-[11px] font-semibold px-2 py-1 rounded-full bg-indigo-50 text-indigo-700">
                                                                {{ $pushOrder['waktu'] }}
                                                            </span>

                                                        </a>
                                                    @endforeach

                                                    <p x-show="hasilKosong()" x-cloak
                                                        class="px-5 py-6 text-center text-sm text-slate-500">
                                                        Order tidak ditemukan.
                                                    </p>

                                                </div>

                                                <div class="shrink-0 px-5 py-3 border-t border-slate-200 text-right">
                                                    <button type="button" @click="open = false"
                                                        class="h-8 rounded-lg bg-slate-100 px-3 text-xs font-semibold text-slate-700 hover:bg-slate-200">
                                                        Tutup
                                                    </button>
                                                </div>

                                            </div>

                                        </div>

                                    @endif

                                </div>
                            @endforeach

                        </div>
                    @endif

                </div>

            </div>



            <!-- =================================================
                 FOOTER
            ================================================== -->


            <div
                class="mt-6 text-center">


                <p
                    class="text-xs text-slate-400">

                    MIU Order App • 2026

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
