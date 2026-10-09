<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Saran Perbaikan | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .dashboard-enter {
            animation: fadeUp .55s ease-out both;
        }

        .saran-card {
            opacity: 0;
            animation: fadeUp .45s cubic-bezier(.2,.7,.2,1) forwards;
        }

        .saran-card:nth-child(1) { animation-delay: .03s; }
        .saran-card:nth-child(2) { animation-delay: .09s; }
        .saran-card:nth-child(3) { animation-delay: .15s; }
        .saran-card:nth-child(4) { animation-delay: .21s; }
        .saran-card:nth-child(n+5) { animation-delay: .25s; }

        .menu-link { transition: all .2s ease; }
        .menu-link:hover { transform: translateX(4px); }

        @media (prefers-reduced-motion: reduce) {
            .dashboard-enter, .saran-card {
                animation: none !important;
                opacity: 1;
            }
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800 antialiased">

<div class="min-h-screen flex">

{{-- =====================================================
    SIDEBAR
====================================================== --}}
<aside class="hidden lg:flex w-72 bg-gradient-to-b from-[#0b1f3a] via-[#0d2a50] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">

    {{-- LOGO PT MIU --}}
    <div class="h-20 flex items-center px-6 border-b border-white/10">
        <div class="w-11 h-11 rounded-xl bg-white shadow-lg shadow-blue-900/30 flex items-center justify-center mr-3 p-1.5 flex-shrink-0">
            <img src="{{ asset('images/logo pt miu.png') }}"
                 alt="Logo PT"
                 class="w-full h-full object-contain"
                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

            <div class="hidden w-full h-full items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-6 h-6"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="#0b376c"
                     stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10l9-5 9 5-9 5-9-5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12v4.5c0 .83 2.69 3 6 3s6-2.17 6-3V12"/>
                    <path stroke-linecap="round" d="M21 11v5"/>
                </svg>
            </div>
        </div>

        <div class="min-w-0">
            <h1 class="font-bold text-sm leading-tight tracking-tight truncate">
                PT Mitra Inovasi Unggul
            </h1>
            <p class="text-xs text-blue-300 mt-1">Sistem Informasi PKL</p>
        </div>
    </div>

    {{-- MENU SIDEBAR --}}
    <nav class="flex-1 px-4 py-6 space-y-2">

        <p class="px-3 mb-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
            Menu Utama
        </p>

        {{-- DASHBOARD --}}
        <a href="{{ route('pembimbing.dashboard') }}"
           class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-white/10 hover:text-white transition">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-5 h-5 flex-shrink-0"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 10v10h14V10" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 20v-6h6v6" />
            </svg>

            <span>Dashboard</span>
        </a>

        {{-- LAPORAN HARIAN --}}
        <a href="{{ route('pembimbing.laporan.index') }}"
           class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-white/10 hover:text-white transition">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-5 h-5 flex-shrink-0"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="1.8">
                <path stroke-linecap="round" d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                <path stroke-linecap="round" d="M9 8h6M9 12h6M9 16h4" />
            </svg>

            <span>Laporan Harian</span>
        </a>

        {{-- BUG / TESTING --}}
        <a href="{{ route('pembimbing.testing.index') }}"
           class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-white/10 hover:text-white transition">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-5 h-5 flex-shrink-0"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 8l-2 2 2 2m8-4l2 2-2 2M10 6h4M10 18h4" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v3m0 12v3M3 12h3m12 0h3" />
                <circle cx="12" cy="12" r="4" />
            </svg>

            <span>Bug / Testing</span>
        </a>

        {{-- SARAN PERBAIKAN - AKTIF --}}
        <a href="{{ route('pembimbing.saran.index') }}"
           class="relative flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg shadow-blue-900/30 transition">

            <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-white rounded-r-full"></span>

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-5 h-5 flex-shrink-0"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 18h5M10 21h4" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 15.5c-1.25-1-2-2.53-2-4.25a6 6 0 1112 0c0 1.72-.75 3.25-2 4.25-.8.64-1 1.18-1 2H9c0-.82-.2-1.36-1-2z" />
            </svg>

            <span class="font-medium text-sm">Saran Perbaikan</span>
        </a>

    </nav>

    {{-- PROFIL PEMBIMBING & KELUAR --}}
    <div class="p-4 border-t border-white/10">

        <div class="flex items-center gap-3 px-3 py-3 mb-2 rounded-xl bg-white/5 border border-white/5">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center font-bold shadow-md flex-shrink-0">
                {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}
            </div>

            <div class="min-w-0">
                <p class="text-sm font-semibold truncate">
                    {{ auth()->user()->name ?? 'Pembimbing' }}
                </p>
                <p class="text-xs text-slate-400">Pembimbing</p>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-red-500/10 hover:text-red-400 transition">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5 flex-shrink-0"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5M15 12H3" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3h6a2 2 0 012 2v14a2 2 0 01-2 2h-6" />
                </svg>

                <span>Keluar</span>
            </button>
        </form>

    </div>

</aside>


    {{-- =====================================================
        MAIN CONTENT
    ====================================================== --}}
    <main class="flex-1 lg:ml-72 min-w-0">

        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">
            <div class="h-20 px-5 sm:px-8 flex items-center justify-between">
                <div>
                    <p class="text-xs sm:text-sm text-slate-500">Sistem Informasi PKL</p>
                    <h2 class="text-lg sm:text-xl font-bold text-slate-800">Saran Perbaikan</h2>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden sm:block text-right">
                        <p class="text-sm font-semibold text-slate-800">{{ auth()->user()->name ?? 'Pembimbing' }}</p>
                        <p class="text-xs text-slate-500">Pembimbing</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center font-bold shadow-md">
                        {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}
                    </div>
                </div>
            </div>
        </header>


        <section class="p-5 sm:p-8">

    
{{-- Welcome banner --}}
<div class="dashboard-enter relative overflow-hidden mb-6 rounded-2xl bg-gradient-to-br from-[#0d2b57] via-[#12408c] to-[#1a56b8] px-6 sm:px-8 py-7 text-white shadow-lg shadow-blue-900/15">
    <span class="pointer-events-none absolute -right-8 -top-14 w-48 h-48 rounded-full bg-white/10"></span>
    <span class="pointer-events-none absolute right-24 bottom-[-50px] w-32 h-32 rounded-full bg-white/5"></span>

    <div class="relative z-10 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-white/15 flex items-center justify-center flex-shrink-0">

            {{-- Icon Saran Perbaikan --}}
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-6 h-6"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 18h5M10 21h4" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 15.5c-1.25-1-2-2.53-2-4.25a6 6 0 1112 0c0 1.72-.75 3.25-2 4.25-.8.64-1 1.18-1 2H9c0-.82-.2-1.36-1-2z" />
            </svg>

        </div>

        <div>
            <h1 class="text-xl sm:text-2xl font-bold">Review Saran Perbaikan</h1>
            <p class="text-sm text-blue-100/80 mt-1 max-w-lg">
                Tinjau saran dari siswa, ubah statusnya, dan berikan catatan apabila perlu revisi.
            </p>
        </div>
    </div>
</div>


            {{-- Notifikasi status --}}
            @if (session('status'))
                <div class="dashboard-enter mb-6 flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="dashboard-enter mb-6 flex items-center gap-3 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    {{ session('error') }}
                </div>
            @endif


            {{-- Filter --}}
            <form method="GET"
                  action="{{ route('pembimbing.saran.index') }}"
                  class="dashboard-enter bg-white border border-slate-200 rounded-2xl shadow-sm p-5 mb-6 flex flex-wrap items-end gap-4">

                <div class="flex-1 min-w-[220px]">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Cari</label>
                    <div class="relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input
                            type="text"
                            name="cari"
                            value="{{ $cari }}"
                            placeholder="Cari PT, fitur, temuan, atau nama siswa..."
                            class="w-full h-12 rounded-xl border border-slate-200 bg-slate-50 pl-11 pr-4 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100 transition"
                        >
                    </div>
                </div>

                <div class="w-full sm:w-52">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Kelompok</label>
                    <select name="kelompok"
                            class="w-full h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100 transition">
                        <option value="">Semua Kelompok</option>
                        <option value="Kelompok 1" @selected($kelompokFilter === 'Kelompok 1')>Kelompok 1</option>
                        <option value="Kelompok 2" @selected($kelompokFilter === 'Kelompok 2')>Kelompok 2</option>
                    </select>
                </div>

                <div class="w-full sm:w-52">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Status</label>
                    <select name="status"
                            class="w-full h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100 transition">
                        <option value="">Semua Status</option>
                        <option value="menunggu_review" @selected($statusFilter === 'menunggu_review')>Menunggu Review</option>
                        <option value="disetujui" @selected($statusFilter === 'disetujui')>Disetujui</option>
                        <option value="perlu_revisi" @selected($statusFilter === 'perlu_revisi')>Perlu Revisi</option>
                    </select>
                </div>

                <button type="submit"
                        class="h-12 px-6 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition">
                    Terapkan
                </button>

                @if ($cari || $kelompokFilter || $statusFilter)
                    <a href="{{ route('pembimbing.saran.index') }}"
                       class="h-12 flex items-center px-2 text-sm font-medium text-slate-500 hover:text-slate-700">
                        Reset
                    </a>
                @endif

            </form>


            {{-- =================================================
                TABEL SARAN PERBAIKAN
            ================================================== --}}
            <div class="dashboard-enter bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">

                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-left text-slate-500">
                                <th class="px-5 py-3.5 font-semibold w-12">No</th>
                                <th class="px-5 py-3.5 font-semibold w-28">PT</th>
                                <th class="px-5 py-3.5 font-semibold w-36">Fitur</th>
                                <th class="px-5 py-3.5 font-semibold min-w-[200px]">Temuan / Issue</th>
                                <th class="px-5 py-3.5 font-semibold min-w-[200px]">Saran Perbaikan</th>
                                <th class="px-5 py-3.5 font-semibold w-40">Status</th>
                                <th class="px-5 py-3.5 font-semibold w-56">Dibuat oleh</th>
                                <th class="px-5 py-3.5 font-semibold w-20 text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse ($saran as $index => $item)

                                @php
                                    $rowAccent = match ($item->status) {
                                        'disetujui' => 'bg-emerald-400',
                                        'perlu_revisi' => 'bg-amber-400',
                                        default => 'bg-purple-400',
                                    };

                                    $badge = match ($item->status) {
                                        'disetujui' => 'bg-emerald-500 text-white border-emerald-500',
                                        'perlu_revisi' => 'bg-amber-500 text-white border-amber-500',
                                        default => 'bg-purple-500 text-white border-purple-500',
                                    };
                                @endphp

                                <tr class="group relative hover:bg-blue-50/40 transition-colors duration-200">

                                    <td class="relative px-5 py-4 align-top text-slate-500">
                                        <span class="absolute left-0 top-0 bottom-0 w-1 {{ $rowAccent }} opacity-0 group-hover:opacity-100 transition-opacity"></span>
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

                                        @php
                                            $catatanTerbaru = $item->catatanPembimbing->sortByDesc('updated_at')->first();
                                        @endphp

                                        @if ($item->status === 'perlu_revisi' && $catatanTerbaru)
                                            <p class="mt-2 text-xs text-amber-700 bg-amber-50 border border-amber-100 rounded-lg px-2.5 py-2 max-w-xs">
                                                <span class="font-semibold">{{ $catatanTerbaru->pembimbing->name ?? 'Pembimbing' }}:</span>
                                                {{ \Illuminate\Support\Str::limit($catatanTerbaru->catatan, 60) }}
                                            </p>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 align-top whitespace-nowrap">
                                        <span class="text-slate-700 font-medium">{{ $item->user->name ?? '-' }}</span>
                                        <span class="inline-flex items-center ml-1.5 px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[11px] font-medium">
                                            {{ $item->user->kelompok ?? '-' }}
                                        </span>
                                        <br>
                                        <span class="text-xs text-slate-400">{{ $item->created_at->diffForHumans() }}</span>
                                    </td>

                                    <td class="px-5 py-4 align-top text-right">
                                        <button type="button"
                                                onclick="openModal({{ $item->id }})"
                                                class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-blue-50 hover:text-blue-600 flex items-center justify-center transition ml-auto"
                                                title="Lihat detail">
                                            <i class="fa-regular fa-eye"></i>
                                        </button>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-5 py-16 text-center">

                                        <div class="w-16 h-16 mx-auto rounded-2xl bg-blue-50 text-blue-400 flex items-center justify-center">
                                            <i class="fa-regular fa-lightbulb text-2xl"></i>
                                        </div>

                                        <h4 class="mt-4 font-semibold text-slate-700">Belum ada saran perbaikan</h4>

                                        <p class="text-sm text-slate-500 mt-1">
                                            Saran dari siswa akan muncul di sini untuk kamu review.
                                        </p>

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


            {{-- =================================================
                MODAL DETAIL, RIWAYAT CATATAN & UBAH STATUS
            ================================================== --}}
            @foreach ($saran as $item)

                @php
                    $badge = match ($item->status) {
                        'disetujui' => 'bg-emerald-500 text-white border-emerald-500',
                        'perlu_revisi' => 'bg-amber-500 text-white border-amber-500',
                        default => 'bg-purple-500 text-white border-purple-500',
                    };

                    // Modal mana yang baru saja gagal disimpan, supaya pesan error
                    // dan isian lama cuma tampil di modal yang bersangkutan
                    $isFailedCard = (string) old('saran_id') === (string) $item->id;
                    $selectedStatus = $isFailedCard ? old('status', $item->status) : $item->status;
                    $statusFormError = $isFailedCard && ($errors->has('status') || $errors->has('catatan_baru'));

                    // Semua catatan (yang terakhir diubah di atas) dan catatan milik pembimbing yang login
                    $semuaCatatan = $item->catatanPembimbing->sortByDesc('updated_at')->values();
                    $catatanku = $semuaCatatan->firstWhere('pembimbing_id', auth()->id());

                    // Bintang "wajib" muncul kalau status akan BERUBAH menjadi Perlu Revisi
                    $catatanWajib = $selectedStatus === 'perlu_revisi'
                        && $item->status !== 'perlu_revisi'
                        && ! $catatanku;
                @endphp

                <div id="modal-{{ $item->id }}"
                     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4"
                     onclick="if (event.target === this) closeModal({{ $item->id }})">

                    <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">

                        {{-- Header modal --}}
                        <div class="sticky top-0 z-10 bg-white flex items-center justify-between px-6 py-4 border-b border-slate-100">
                            <h3 class="font-bold text-slate-900">Detail Saran Perbaikan</h3>
                            <button type="button" onclick="closeModal({{ $item->id }})"
                                    class="w-8 h-8 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 flex items-center justify-center transition">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>

                        <div class="p-6 space-y-5">

                            {{-- Info siswa --}}
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center font-bold text-sm flex-shrink-0">
                                    {{ strtoupper(substr($item->user->name ?? '-', 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-800">{{ $item->user->name ?? '-' }}</p>
                                    <p class="text-xs text-slate-400">
                                        {{ $item->user->kelompok ?? '-' }}
                                        <span class="mx-1">&bull;</span>
                                        {{ $item->created_at->diffForHumans() }}
                                    </p>
                                </div>
                                <span class="ml-auto inline-flex px-3 py-1.5 rounded-lg border text-xs font-semibold {{ $badge }}">
                                    {{ $item->statusLabel() }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-1.5">PT</p>
                                    <span class="inline-flex px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-xs font-bold">
                                        {{ $item->pt }}
                                    </span>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-1.5">Fitur</p>
                                    <p class="font-semibold text-slate-800 text-sm">{{ $item->fitur }}</p>
                                </div>
                            </div>

                            <div>
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-1.5">Temuan / Issue</p>
                                <p class="text-sm text-slate-600 leading-relaxed">{{ $item->temuan }}</p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-1.5">Saran Perbaikan</p>
                                <p class="text-sm text-slate-600 leading-relaxed">{{ $item->saran }}</p>
                            </div>

                            @if ($item->reviewer)
                                <p class="text-xs text-slate-400">
                                    Terakhir direview oleh {{ $item->reviewer->name }}
                                    pada {{ $item->reviewed_at?->translatedFormat('d M Y, H:i') }}
                                </p>
                            @endif


                            {{-- =========================================
                                RIWAYAT CATATAN PEMBIMBING
                            ========================================== --}}
                            <div class="border-t border-slate-100 pt-5">

                                <div class="flex items-center justify-between mb-3">
                                    <p class="text-sm font-semibold text-slate-700">Riwayat Catatan Pembimbing</p>
                                    <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-500 text-xs font-medium">
                                        {{ $semuaCatatan->count() }} Catatan
                                    </span>
                                </div>

                                @forelse ($semuaCatatan as $note)

                                    @php
                                        $isMine = $note->pembimbing_id == auth()->id();
                                        $editFailed = $isMine && $isFailedCard && $errors->has('catatan_edit');
                                    @endphp

                                    <div class="border border-slate-200 rounded-xl p-4 mb-3 bg-slate-50/60">

                                        <div class="flex items-start justify-between gap-3">

                                            <div class="flex items-center gap-3 min-w-0">
                                                <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-sm flex-shrink-0">
                                                    {{ strtoupper(substr($note->pembimbing->name ?? 'P', 0, 1)) }}
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="text-sm font-semibold text-slate-800">
                                                        {{ $note->pembimbing->name ?? 'Pembimbing' }}
                                                        @if ($isMine)
                                                            <span class="ml-1.5 px-2 py-0.5 rounded-full bg-blue-100 text-blue-600 text-[10px] font-semibold align-middle">Anda</span>
                                                        @endif
                                                    </p>
                                                    <p class="text-xs text-slate-400">
                                                        {{ $note->updated_at->format('d/m/Y H:i') }}
                                                    </p>
                                                </div>
                                            </div>

                                            {{-- Edit & hapus hanya untuk catatan milik sendiri --}}
                                            @if ($isMine)
                                                <div class="flex items-center gap-1.5 flex-shrink-0">

                                                    <button type="button"
                                                            onclick="toggleEditNote({{ $note->id }})"
                                                            class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition"
                                                            title="Edit catatan">
                                                        <i class="fa-solid fa-pen-to-square text-sm"></i>
                                                    </button>

                                                    <form method="POST"
                                                          action="{{ route('pembimbing.saran.catatan.delete', $item) }}"
                                                          onsubmit="return confirm('Hapus catatan Anda?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="w-8 h-8 rounded-lg bg-red-50 text-red-500 hover:bg-red-100 flex items-center justify-center transition"
                                                                title="Hapus catatan">
                                                            <i class="fa-solid fa-trash text-sm"></i>
                                                        </button>
                                                    </form>

                                                </div>
                                            @endif

                                        </div>

                                        {{-- Isi catatan --}}
                                        <div id="note-view-{{ $note->id }}"
                                             class="mt-3 bg-white border border-slate-200 rounded-lg px-4 py-3 {{ $editFailed ? 'hidden' : '' }}">
                                            <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $note->catatan }}</p>
                                        </div>

                                        {{-- Form edit (hanya pemilik catatan) --}}
                                        @if ($isMine)
                                            <form id="note-edit-{{ $note->id }}"
                                                  method="POST"
                                                  action="{{ route('pembimbing.saran.catatan.update', $item) }}"
                                                  class="mt-3 {{ $editFailed ? '' : 'hidden' }}">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="saran_id" value="{{ $item->id }}">

                                                <textarea
                                                    name="catatan_edit"
                                                    rows="3"
                                                    class="w-full rounded-lg border px-3.5 py-2.5 text-sm outline-none focus:ring-4 transition resize-none {{ $editFailed ? 'border-rose-300 focus:border-rose-500 focus:ring-rose-100' : 'border-slate-200 focus:border-blue-500 focus:ring-blue-100' }}"
                                                >{{ $editFailed ? old('catatan_edit') : $note->catatan }}</textarea>

                                                @if ($editFailed)
                                                    <p class="flex items-center gap-1.5 text-xs text-rose-600 mt-1.5">
                                                        <i class="fa-solid fa-circle-exclamation"></i>
                                                        {{ $errors->first('catatan_edit') }}
                                                    </p>
                                                @endif

                                                <div class="flex items-center justify-end gap-2 mt-2.5">
                                                    <button type="button"
                                                            onclick="toggleEditNote({{ $note->id }})"
                                                            class="px-4 py-2 rounded-lg border border-slate-200 text-slate-600 text-xs font-semibold hover:bg-slate-50 transition">
                                                        Batal
                                                    </button>
                                                    <button type="submit"
                                                            class="px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 transition">
                                                        Simpan Perubahan
                                                    </button>
                                                </div>
                                            </form>
                                        @endif

                                    </div>

                                @empty

                                    <p class="text-sm text-slate-400 text-center py-5 border border-dashed border-slate-200 rounded-xl">
                                        Belum ada catatan dari pembimbing.
                                    </p>

                                @endforelse

                            </div>


                            {{-- =========================================
                                FORM UBAH STATUS
                            ========================================== --}}
                            @if ($statusFormError)
                                <div class="flex items-start gap-2.5 text-xs text-rose-700 bg-rose-50 border border-rose-200 rounded-xl px-3.5 py-3">
                                    <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                                    <ul class="space-y-0.5">
                                        @if ($errors->has('status'))
                                            <li>{{ $errors->first('status') }}</li>
                                        @endif
                                        @if ($errors->has('catatan_baru'))
                                            <li>{{ $errors->first('catatan_baru') }}</li>
                                        @endif
                                    </ul>
                                </div>
                            @endif

                            <form method="POST"
                                  action="{{ route('pembimbing.saran.updateStatus', $item) }}"
                                  class="border-t border-slate-100 pt-5"
                                  data-saran-form
                                  data-current-status="{{ $item->status }}">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="saran_id" value="{{ $item->id }}">

                                <div class="mb-4">
                                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">Ubah status</label>
                                    <select name="status"
                                            class="status-select w-full h-11 rounded-lg border border-slate-200 px-3.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition">
                                        <option value="menunggu_review" @selected($selectedStatus === 'menunggu_review')>Menunggu Review</option>
                                        <option value="disetujui" @selected($selectedStatus === 'disetujui')>Disetujui</option>
                                        <option value="perlu_revisi" @selected($selectedStatus === 'perlu_revisi')>Perlu Revisi</option>
                                    </select>
                                </div>

                                @if (! $catatanku)
                                    {{-- Pembimbing ini belum punya catatan: boleh menulis catatan pertamanya di sini --}}
                                    <div class="mb-5">
                                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">
                                            Catatan untuk siswa
                                            <span class="catatan-required text-rose-500 {{ $catatanWajib ? '' : 'hidden' }}">*</span>
                                            <span class="font-normal text-slate-400">(wajib jika status Perlu Revisi)</span>
                                        </label>
                                        <textarea
                                            name="catatan_baru"
                                            rows="3"
                                            placeholder="Tulis catatan untuk siswa..."
                                            class="w-full rounded-lg border px-3.5 py-2.5 text-sm outline-none focus:ring-4 transition resize-none {{ $isFailedCard && $errors->has('catatan_baru') ? 'border-rose-300 focus:border-rose-500 focus:ring-rose-100' : 'border-slate-200 focus:border-blue-500 focus:ring-blue-100' }}"
                                        >{{ $isFailedCard ? old('catatan_baru') : '' }}</textarea>
                                    </div>
                                @else
                                    <p class="mb-5 flex items-start gap-2 text-xs text-slate-400">
                                        <i class="fa-regular fa-circle-check mt-0.5"></i>
                                        Kamu sudah menulis catatan untuk saran ini. Ubah atau hapus lewat ikon pada catatan "Anda" di atas.
                                    </p>
                                @endif

                                <div class="flex items-center justify-end gap-2">
                                    <button type="button" onclick="closeModal({{ $item->id }})"
                                            class="px-5 py-2.5 rounded-lg border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50 transition">
                                        Batal
                                    </button>
                                    <button type="submit"
                                            class="px-5 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition">
                                        Simpan
                                    </button>
                                </div>

                            </form>

                        </div>

                    </div>

                </div>

            @endforeach

        </section>

    </main>

</div>


{{-- Modal detail: buka/tutup --}}
<script>
    function openModal(id) {
        var modal = document.getElementById('modal-' + id);
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeModal(id) {
        var modal = document.getElementById('modal-' + id);
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    // Tutup modal yang sedang terbuka dengan tombol Escape
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('[id^="modal-"]').forEach(function (modal) {
                if (!modal.classList.contains('hidden')) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    document.body.classList.remove('overflow-hidden');
                }
            });
        }
    });

    // Buka/tutup form edit pada catatan milik sendiri
    function toggleEditNote(id) {
        document.getElementById('note-view-' + id).classList.toggle('hidden');
        document.getElementById('note-edit-' + id).classList.toggle('hidden');
    }

    // Tanda bintang "wajib" mengikuti pilihan status
    // (hanya ada kalau pembimbing ini belum punya catatan di saran tersebut)
    document.querySelectorAll('[data-saran-form]').forEach(function (form) {
        var select = form.querySelector('.status-select');
        var star = form.querySelector('.catatan-required');
        var current = form.getAttribute('data-current-status');

        if (!select || !star) return;

        select.addEventListener('change', function () {
            var wajib = select.value === 'perlu_revisi' && current !== 'perlu_revisi';
            star.classList.toggle('hidden', !wajib);
        });
    });

    @php
        // Buka lagi modal setelah validasi gagal, atau setelah edit/hapus/tambah catatan
        $reopenId = ($errors->any() && old('saran_id'))
            ? (int) old('saran_id')
            : (int) session('reopen_modal');
    @endphp

    @if ($reopenId)
        document.addEventListener('DOMContentLoaded', function () {
            openModal({{ $reopenId }});
        });
    @endif
</script>

</body>

</html>