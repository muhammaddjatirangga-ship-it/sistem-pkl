<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Saran Perbaikan | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @keyframes rowIn {
            from { opacity: 0; }
            to   { opacity: 1; }
        }

        .saran-row {
            opacity: 0;
            animation: rowIn 0.4s ease forwards;
        }

        .saran-row:nth-child(1) { animation-delay: 0.03s; }
        .saran-row:nth-child(2) { animation-delay: 0.08s; }
        .saran-row:nth-child(3) { animation-delay: 0.13s; }
        .saran-row:nth-child(4) { animation-delay: 0.18s; }
        .saran-row:nth-child(5) { animation-delay: 0.23s; }
        .saran-row:nth-child(n+6) { animation-delay: 0.26s; }

        @media (prefers-reduced-motion: reduce) {
            .saran-row {
                animation: none;
                opacity: 1;
            }
        }

    </style>
</head>

<body class="bg-slate-100 text-slate-800">

    <div class="min-h-screen flex">

        {{-- =====================================================
            SIDEBAR
        ====================================================== --}}
        <aside class="hidden lg:flex w-72 bg-gradient-to-b from-[#0b1f3a] via-[#0d2547] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">

            {{-- Logo PT --}}
            <div class="h-20 flex items-center px-6 border-b border-white/10">

                <div class="w-11 h-11 rounded-xl bg-white shadow-lg shadow-blue-900/30 flex items-center justify-center mr-3 p-1.5 flex-shrink-0">
                    {{-- Ganti file: public/images/logo-pt.png --}}
                    <img
                        src="{{ asset('images/logo pt miu.png') }}"
                        alt="Logo PT"
                        class="w-full h-full object-contain"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                    >

                    <div class="hidden w-full h-full items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="#0b376c" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10l9-5 9 5-9 5-9-5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12v4.5c0 .83 2.69 3 6 3s6-2.17 6-3V12"/>
                            <path stroke-linecap="round" d="M21 11v5"/>
                        </svg>
                    </div>
                </div>

                <div class="min-w-0">
                    <h1 class="font-bold text-sm leading-tight tracking-tight truncate">
                        {{-- Ganti dengan nama PT kamu --}}
                        PT Nama Perusahaan
                    </h1>
                    <p class="text-xs text-blue-300">
                        Sistem Informasi PKL
                    </p>
                </div>

            </div>


            {{-- Menu --}}
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">

                <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Menu Utama
                </p>

                <a href="{{ route('siswa.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/8 hover:text-white hover:translate-x-1 transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 10v10h14V10"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 20v-6h6v6"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('siswa.laporan') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/8 hover:text-white hover:translate-x-1 transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                        <path stroke-linecap="round" d="M9 8h6M9 12h6M9 16h4"/>
                    </svg>
                    <span>Laporan Harian</span>
                </a>

                <a href="{{ route('siswa.testing.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/8 hover:text-white hover:translate-x-1 transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 8l-2 2 2 2m8-4l2 2-2 2M10 6h4M10 18h4"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v3m0 12v3M3 12h3m12 0h3"/>
                        <circle cx="12" cy="12" r="4"/>
                    </svg>
                    <span>Bug / Testing</span>
                </a>

                {{-- Saran Perbaikan: menu aktif --}}
                <a href="{{ route('siswa.saran.index') }}"
                   class="relative flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg shadow-blue-900/30">
                    <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-white rounded-r-full"></span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 18h5M10 21h4"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 15.5c-1.25-1-2-2.53-2-4.25a6 6 0 1112 0c0 1.72-.75 3.25-2 4.25-.8.64-1 1.18-1 2H9c0-.82-.2-1.36-1-2z"/>
                    </svg>
                    <span class="font-medium">Saran Perbaikan</span>
                </a>

            </nav>


            {{-- Profile / Logout --}}
            <div class="p-4 border-t border-white/10">

                <div class="flex items-center gap-3 px-3 py-3 mb-2 rounded-xl bg-white/5">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center font-bold shadow-md shadow-blue-900/30">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-400">Siswa</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-red-500/10 hover:text-red-400 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H3"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 5V4a1 1 0 011-1h5a2 2 0 012 2v14a2 2 0 01-2 2h-5a1 1 0 01-1-1v-1"/>
                        </svg>
                        <span>Keluar</span>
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
                        <p class="text-xs sm:text-sm text-slate-500">Sistem Informasi PKL</p>
                        <h2 class="text-lg sm:text-xl font-bold text-slate-800">Saran Perbaikan</h2>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="hidden sm:block text-right">
                            <p class="text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-500">Siswa</p>
                        </div>
                        <div class="w-11 h-11 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/25">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </div>
                </div>
            </header>


            {{-- CONTENT --}}
            <section class="p-5 sm:p-8">

                {{-- Header halaman --}}
                <div class="relative overflow-hidden mb-6 rounded-2xl bg-gradient-to-br from-[#0d2b57] via-[#12408c] to-[#1a56b8] px-6 sm:px-8 py-7 text-white shadow-lg shadow-blue-900/15">

                    <span class="pointer-events-none absolute -right-8 -top-14 w-48 h-48 rounded-full bg-white/10"></span>
                    <span class="pointer-events-none absolute right-24 bottom-[-50px] w-32 h-32 rounded-full bg-white/5"></span>

                    <div class="relative z-10 flex flex-wrap items-center justify-between gap-4">

                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-white/15 flex items-center justify-center flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 18h5M10 21h4"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 15.5c-1.25-1-2-2.53-2-4.25a6 6 0 1112 0c0 1.72-.75 3.25-2 4.25-.8.64-1 1.18-1 2H9c0-.82-.2-1.36-1-2z"/>
                                </svg>
                            </div>

                            <div>
                                <h1 class="text-xl sm:text-2xl font-bold">
                                    Saran Perbaikan
                                </h1>
                                <p class="text-sm text-blue-100/80 mt-1 max-w-md">
                                    Catat saran atau usulan perbaikan berdasarkan hasil testing maupun pengamatan selama PKL.
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('siswa.saran.create') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white text-blue-700 text-sm font-semibold hover:bg-blue-50 hover:-translate-y-0.5 transition-all duration-200 shadow-md">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                            </svg>
                            Tambah Saran
                        </a>

                    </div>

                </div>


                {{-- Notifikasi status --}}
                @if (session('status'))
                    <div class="mb-6 flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        {{ session('status') }}
                    </div>
                @endif


                {{-- =================================================
                    FILTER: PENCARIAN & STATUS
                ================================================== --}}
                <form method="GET"
                      action="{{ route('siswa.saran.index') }}"
                      class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5 mb-6 flex flex-wrap items-end gap-4">

                    <div class="flex-1 min-w-[220px]">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Cari saran
                        </label>
                        <div class="relative">
                            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="11" cy="11" r="7"/>
                                    <path stroke-linecap="round" d="M21 21l-4.3-4.3"/>
                                </svg>
                            </div>
                            <input
                                type="text"
                                name="cari"
                                value="{{ $cari }}"
                                placeholder="Cari berdasarkan PT, fitur, atau temuan..."
                                class="w-full h-12 rounded-xl border border-slate-200 bg-slate-50 pl-11 pr-4 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100 transition"
                            >
                        </div>
                    </div>

                    <div class="w-full sm:w-56">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Status
                        </label>
                        <select
                            name="status"
                            class="w-full h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100 transition"
                        >
                            <option value="">Semua Status</option>
                            <option value="menunggu_review" @selected($statusFilter === 'menunggu_review')>Menunggu Review</option>
                            <option value="disetujui" @selected($statusFilter === 'disetujui')>Disetujui</option>
                            <option value="perlu_revisi" @selected($statusFilter === 'perlu_revisi')>Perlu Revisi</option>
                        </select>
                    </div>

                    <button type="submit"
                            class="h-12 px-6 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition">
                        Cari
                    </button>

                    @if ($cari || $statusFilter)
                        <a href="{{ route('siswa.saran.index') }}"
                           class="h-12 flex items-center px-2 text-sm font-medium text-slate-500 hover:text-slate-700">
                            Reset
                        </a>
                    @endif

                </form>


                {{-- =================================================
                    TABEL SARAN PERBAIKAN
                ================================================== --}}
                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">

                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-left text-slate-500">
                                    <th class="px-5 py-3.5 font-semibold w-12">No</th>
                                    <th class="px-5 py-3.5 font-semibold w-28">PT</th>
                                    <th class="px-5 py-3.5 font-semibold w-40">Fitur</th>
                                    <th class="px-5 py-3.5 font-semibold min-w-[220px]">Temuan / Issue</th>
                                    <th class="px-5 py-3.5 font-semibold min-w-[220px]">Saran Perbaikan</th>
                                    <th class="px-5 py-3.5 font-semibold w-40">Status</th>
                                    <th class="px-5 py-3.5 font-semibold w-56">Dibuat oleh</th>
                                    <th class="px-5 py-3.5 font-semibold w-28 text-right">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">

                                @forelse ($saran as $index => $item)

                                    @php
                                        $accent = match ($item->status) {
                                            'disetujui' => 'bg-emerald-400',
                                            'perlu_revisi' => 'bg-amber-400',
                                            default => 'bg-purple-400',
                                        };

                                        $badge = match ($item->status) {
                                            'disetujui' => 'bg-emerald-500 text-white border-emerald-500 shadow-sm shadow-emerald-500/30',
                                            'perlu_revisi' => 'bg-amber-500 text-white border-amber-500 shadow-sm shadow-amber-500/30',
                                            default => 'bg-purple-500 text-white border-purple-500 shadow-sm shadow-purple-500/30',
                                        };
                                    @endphp

                                    <tr class="saran-row group relative hover:bg-blue-50/40 transition-colors duration-200">

                                        <td class="relative px-5 py-4 align-top text-slate-500">
                                            <span class="absolute left-0 top-0 bottom-0 w-1 {{ $accent }} opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                            {{ $saran->firstItem() + $index }}
                                        </td>

                                        <td class="px-5 py-4 align-top">
                                            <span class="inline-flex px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold">
                                                {{ $item->pt }}
                                            </span>
                                        </td>

                                        <td class="px-5 py-4 align-top font-medium text-slate-800">
                                            {{ $item->fitur }}
                                        </td>

                                        <td class="px-5 py-4 align-top text-slate-600 leading-relaxed">
                                            {{ $item->temuan }}
                                        </td>

                                        <td class="px-5 py-4 align-top text-slate-600 leading-relaxed">
                                            {{ $item->saran }}
                                        </td>

                                        <td class="px-5 py-4 align-top">
                                            <span class="inline-flex items-center px-3 py-1.5 rounded-lg border text-xs font-semibold whitespace-nowrap {{ $badge }}">
                                                {{ $item->statusLabel() }}
                                            </span>

                                            @if ($item->status === 'perlu_revisi' && $item->catatanPembimbing->isNotEmpty())
                                                <div class="mt-2 space-y-1.5 max-w-xs">
                                                    @foreach ($item->catatanPembimbing->sortByDesc('updated_at') as $catatan)
                                                        <p class="text-xs text-amber-700 bg-amber-50 border border-amber-100 rounded-lg px-2.5 py-2">
                                                            <span class="font-semibold">{{ $catatan->pembimbing->name ?? 'Pembimbing' }}:</span>
                                                            {{ $catatan->catatan }}
                                                        </p>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </td>

                                        <td class="px-5 py-4 align-top whitespace-nowrap">
                                            <span class="text-slate-700 font-medium">{{ $item->user->name ?? '-' }}</span>
                                            <span class="text-xs text-slate-400">&bull; {{ $item->created_at->diffForHumans() }}</span>
                                        </td>

                                        <td class="px-5 py-4 align-top">
                                            @if ($item->user_id === auth()->id())
                                                <div class="flex items-center justify-end gap-2">

                                                    <a href="{{ route('siswa.saran.edit', $item) }}"
                                                       class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-blue-50 hover:text-blue-600 flex items-center justify-center transition"
                                                       title="Edit">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2v-5"/>
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.12 2.12 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                                        </svg>
                                                    </a>

                                                    <form method="POST"
                                                          action="{{ route('siswa.saran.destroy', $item) }}"
                                                          onsubmit="return confirm('Hapus saran ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-red-50 hover:text-red-600 flex items-center justify-center transition"
                                                                title="Hapus">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12M9 7V5a1 1 0 011-1h4a1 1 0 011 1v2m2 0-1 13a2 2 0 01-2 2H9a2 2 0 01-2-2L6 7h12z"/>
                                                            </svg>
                                                        </button>
                                                    </form>

                                                </div>
                                            @else
                                                <span class="text-xs text-slate-400 block text-right">
                                                    Milik siswa lain
                                                </span>
                                            @endif
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-5 py-16 text-center">

                                            <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-blue-50 to-slate-100 flex items-center justify-center text-blue-400">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 18h5M10 21h4"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 15.5c-1.25-1-2-2.53-2-4.25a6 6 0 1112 0c0 1.72-.75 3.25-2 4.25-.8.64-1 1.18-1 2H9c0-.82-.2-1.36-1-2z"/>
                                                </svg>
                                            </div>

                                            <h4 class="mt-4 font-semibold text-slate-700">
                                                Belum ada saran perbaikan
                                            </h4>

                                            <p class="text-sm text-slate-500 mt-1">
                                                Saran yang kamu catat akan muncul di sini.
                                            </p>

                                            <a href="{{ route('siswa.saran.create') }}"
                                               class="inline-flex items-center gap-2 mt-5 px-4 py-2 rounded-xl bg-blue-50 text-blue-600 text-sm font-semibold hover:bg-blue-100 transition">
                                                + Buat saran pertama
                                            </a>

                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>

                        </table>
                    </div>


                    {{-- Pagination --}}
                    @if ($saran->hasPages())
                        <div class="px-5 py-4 border-t border-slate-200">
                            {{ $saran->links() }}
                        </div>
                    @endif

                </div>

            </section>

        </main>

    </div>

</body>

</html>