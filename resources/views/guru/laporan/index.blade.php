
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Harian Guru | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .page-enter { animation: fadeUp .45s ease-out both; }
        .menu-link { transition: all .2s ease; }
        .menu-link:hover { transform: translateX(4px); }
        .table-row { transition: background-color .2s ease; }
        .table-row:hover { background-color: #f8fafc; }

        @media (prefers-reduced-motion: reduce) {
            .page-enter { animation: none; }
            .menu-link:hover { transform: none; }
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800 antialiased">

@php
    $namaGuru = auth()->user()->name ?? 'Guru';
@endphp

<div class="min-h-screen flex">

    
    <!-- SIDEBAR -->
    <aside class="hidden lg:flex w-72 bg-gradient-to-b from-[#0b1f3a] via-[#0d2a50] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">

        <!-- BRAND -->
        <div class="h-20 flex items-center px-6 border-b border-white/10">

            <div class="w-11 h-11 rounded-xl bg-white shadow-lg shadow-blue-900/30 flex items-center justify-center mr-3 p-1.5 shrink-0">

                <img
                    src="{{ asset('images/logo pt miu.png') }}"
                    alt="Logo PT MIU"
                    class="w-full h-full object-contain"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                <div class="hidden w-full h-full items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-6 h-6"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="#0b376c"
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

            <p class="px-3 mb-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                Menu Utama
            </p>

            <!-- DASHBOARD -->
            <a href="{{ route('guru.dashboard') }}"
               class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-white/10 hover:text-white">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5 shrink-0"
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

                <span class="font-medium text-sm">
                    Dashboard
                </span>
            </a>

            <!-- LAPORAN HARIAN AKTIF -->
            <a href="{{ route('guru.laporan.index') }}"
               class="relative flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg shadow-blue-900/30">

                <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-white rounded-r-full"></span>

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5 shrink-0"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.8">
                    <path stroke-linecap="round"
                          d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                    <path stroke-linecap="round"
                          d="M9 8h6M9 12h6M9 16h4"/>
                </svg>

                <span class="font-medium text-sm">
                    Laporan Harian
                </span>
            </a>

            <!-- BUG / TESTING -->
            <a href="#"
               class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-white/10 hover:text-white">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5 shrink-0"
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

                <span>Bug / Testing</span>
            </a>

            <!-- SARAN PERBAIKAN -->
            <a href="#"
               class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-white/10 hover:text-white">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5 shrink-0"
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

                <span>Saran Perbaikan</span>
            </a>

        </nav>

        <!-- PROFIL & LOGOUT -->
        <div class="p-4 border-t border-white/10">

            <div class="flex items-center gap-3 px-3 py-3 mb-2 rounded-xl bg-white/5 border border-white/5">

                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center font-bold shadow-md shrink-0">
                    {{ strtoupper(substr($namaGuru, 0, 1)) }}
                </div>

                <div class="min-w-0">
                    <p class="text-sm font-semibold truncate">
                        {{ $namaGuru }}
                    </p>

                    <p class="text-xs text-slate-400">
                        Guru
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-red-500/10 hover:text-red-400 transition">

                    <i class="fa-solid fa-right-from-bracket w-5 text-center"></i>

                    <span>Keluar</span>
                </button>
            </form>

        </div>
    </aside>


    <!-- MAIN -->
    <main class="flex-1 lg:ml-72 min-w-0">

        <!-- TOP NAVBAR -->
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">
            <div class="h-20 px-5 sm:px-8 flex items-center justify-between">
                <div>
                    <p class="text-xs sm:text-sm text-slate-500">Sistem Informasi PKL</p>
                    <h2 class="text-lg sm:text-xl font-bold text-slate-800">Laporan Harian</h2>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden sm:block text-right">
                        <p class="text-sm font-semibold text-slate-800">{{ $namaGuru }}</p>
                        <p class="text-xs text-slate-500">Guru</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center font-bold shadow-md">
                        {{ strtoupper(substr($namaGuru, 0, 1)) }}
                    </div>
                </div>
            </div>
        </header>

        <section class="p-5 sm:p-8">

            <!-- HEADER -->
            <div class="page-enter mb-7">
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#0d2b57] via-[#12408c] to-[#1a56b8] px-6 sm:px-8 py-7 text-white shadow-lg">
                    <span class="pointer-events-none absolute -right-10 -top-16 w-56 h-56 rounded-full bg-white/10"></span>
                    <span class="pointer-events-none absolute right-16 bottom-[-60px] w-40 h-40 rounded-full bg-white/5"></span>

                    <div class="relative z-10">
                        <p class="text-sm text-blue-200 mb-2">Guru</p>
                        <h1 class="text-2xl sm:text-3xl font-bold">Laporan Harian Siswa</h1>
                        <p class="text-sm sm:text-base text-blue-100/80 mt-2 max-w-2xl">
                            Pantau aktivitas PKL siswa Kelompok 1 dan Kelompok 2.
                        </p>
                    </div>
                </div>
            </div>

            <!-- FILTER -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5 mb-6 page-enter">

                <form method="GET" action="{{ route('guru.laporan.index') }}"
                    class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">

                    <div>
                        <label for="search" class="block text-sm font-medium text-slate-700 mb-2">
                            Cari Laporan
                        </label>
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                            <input type="text" id="search" name="search"
                                value="{{ request('search') }}"
                                placeholder="Nama siswa atau laporan..."
                                class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none text-sm">
                        </div>
                    </div>

                    <div>
                        <label for="kelompok" class="block text-sm font-medium text-slate-700 mb-2">
                            Kelompok
                        </label>
                        <select id="kelompok" name="kelompok"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none">
                            <option value="">Semua Kelompok</option>
                            <option value="Kelompok 1" {{ request('kelompok') === 'Kelompok 1' ? 'selected' : '' }}>
                                Kelompok 1
                            </option>
                            <option value="Kelompok 2" {{ request('kelompok') === 'Kelompok 2' ? 'selected' : '' }}>
                                Kelompok 2
                            </option>
                        </select>
                    </div>

                    
                    <div>
                        <label for="bulan" class="block text-sm font-medium text-slate-700 mb-2">
                            Bulan
                        </label>
                    
                        <select id="bulan" name="bulan"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none">
                    
                            <option value="">Semua Bulan</option>
                    
                            @foreach([
                                7 => 'Juli',
                                8 => 'Agustus',
                                9 => 'September',
                                10 => 'Oktober'
                            ] as $nomorBulan => $namaBulan)
                    
                                <option value="{{ $nomorBulan }}"
                                    {{ request('bulan') == $nomorBulan ? 'selected' : '' }}>
                                    {{ $namaBulan }}
                                </option>
                    
                            @endforeach
                        </select>
                    </div>
                    

                    <div class="flex items-end gap-2">
                        <button type="submit"
                            class="px-5 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
                            <i class="fa-solid fa-magnifying-glass mr-1"></i> Cari
                        </button>

                        @if(request()->hasAny(['search', 'kelompok', 'bulan']))
                            <a href="{{ route('guru.laporan.index') }}"
                                class="px-4 py-3 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 transition text-sm">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- TABLE -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden page-enter">

                <div class="px-6 py-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Data Laporan Harian</h3>
                        <p class="text-sm text-slate-500 mt-1">
                            Daftar aktivitas PKL siswa yang dapat dipantau Guru.
                        </p>
                    </div>

                    <div class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-blue-50 text-blue-700 text-sm font-medium">
                        <i class="fa-regular fa-file-lines"></i>
                        {{ $laporans->total() }} laporan
                    </div>
                </div>

                @if($laporans->count() > 0)

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[900px]">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200">
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 w-16">No</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 w-36">Tanggal</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 w-48">Kelompok</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 w-56">Nama Siswa</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Hal yang Dilakukan</th>
                                    <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500 w-32">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                @foreach($laporans as $laporan)
                                    <tr class="table-row">
                                        <td class="px-6 py-4 text-sm text-slate-500">
                                            {{ $laporans->firstItem() + $loop->index }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <p class="text-sm font-medium text-slate-700">
                                                {{ $laporan->tanggal ? $laporan->tanggal->format('d/m/Y') : '-' }}
                                            </p>
                                        </td>

                                        <td class="px-6 py-4">
                                            <p class="text-sm font-semibold text-slate-800">
                                                {{ $laporan->user->kelompok ?? '-' }}
                                            </p>
                                            <p class="text-xs text-slate-400">Kelompok PKL</p>
                                        </td>

                                        <td class="px-6 py-4">
                                            <p class="text-sm font-medium text-slate-800">
                                                {{ $laporan->user->name ?? '-' }}
                                            </p>
                                        </td>

                                        <td class="px-6 py-4">
                                            <p class="text-sm font-medium text-slate-800">
                                                {{ $laporan->judul ?? '-' }}
                                            </p>
                                            <p class="text-sm text-slate-500 leading-relaxed mt-1 max-w-xl">
                                                {{ \Illuminate\Support\Str::limit($laporan->kegiatan ?? '', 100) }}
                                            </p>
                                        </td>

                                        <td class="px-6 py-4 text-center">
                                            <a href="{{ route('guru.laporan.show', $laporan) }}"
                                                class="inline-flex items-center justify-center gap-2 px-3 py-2 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white text-sm font-medium transition">
                                                <i class="fa-regular fa-eye"></i>
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- PAGINATION -->
                    <div class="px-6 py-5 border-t border-slate-200 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                        <div class="flex items-center gap-2 text-sm text-slate-500">
                            <span>Tampilkan</span>

                            <select
                                onchange="window.location.href = this.value"
                                class="w-20 px-3 py-2 rounded-lg border border-slate-200 bg-white text-sm outline-none focus:border-blue-500">
                                @foreach([5, 10, 15, 25] as $option)
                                    <option
                                        value="{{ request()->fullUrlWithQuery(['show' => $option, 'page' => 1]) }}"
                                        {{ $perPage == $option ? 'selected' : '' }}>
                                        {{ $option }}
                                    </option>
                                @endforeach
                            </select>

                            <span>data per halaman</span>
                        </div>

                        <div class="flex items-center justify-center lg:justify-end w-full lg:w-auto overflow-x-auto">
                            {{ $laporans->links() }}
                        </div>
                    </div>

                @else

                    <!-- EMPTY STATE -->
                    <div class="px-6 py-20 text-center">
                        <div class="w-20 h-20 mx-auto rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center">
                            <i class="fa-regular fa-folder-open text-3xl"></i>
                        </div>

                        <h4 class="mt-5 text-base font-semibold text-slate-700">
                            Belum Ada Laporan
                        </h4>

                        <p class="text-sm text-slate-500 mt-2 max-w-md mx-auto leading-relaxed">
                            @if(request()->hasAny(['search', 'kelompok', 'bulan']))
                                Tidak ditemukan laporan yang sesuai dengan filter yang dipilih.
                            @else
                                Belum ada laporan harian siswa yang masuk ke sistem.
                            @endif
                        </p>

                        @if(request()->hasAny(['search', 'kelompok', 'bulan']))
                            <a href="{{ route('guru.laporan.index') }}"
                                class="inline-flex items-center gap-2 mt-5 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                                <i class="fa-solid fa-rotate-left"></i>
                                Reset Filter
                            </a>
                        @endif
                    </div>

                @endif
            </div>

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
