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

        <div class="h-20 flex items-center px-6 border-b border-white/10">
            <div class="w-11 h-11 rounded-xl bg-white shadow-lg shadow-blue-900/30 flex items-center justify-center mr-3 p-1.5 flex-shrink-0">
                <img src="{{ asset('images/logo pt miu.png') }}" alt="Logo PT" class="w-full h-full object-contain"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="hidden w-full h-full items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="#0b376c" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10l9-5 9 5-9 5-9-5z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12v4.5c0 .83 2.69 3 6 3s6-2.17 6-3V12"/>
                        <path stroke-linecap="round" d="M21 11v5"/>
                    </svg>
                </div>
            </div>

            <div class="min-w-0">
                <h1 class="font-bold text-sm leading-tight tracking-tight truncate">PT Mitra Inovasi Unggul</h1>
                <p class="text-xs text-blue-300 mt-1">Sistem Informasi PKL</p>
            </div>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2">

            <p class="px-3 mb-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Menu Utama</p>

            <a href="{{ route('pembimbing.dashboard') }}"
               class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-white/10 hover:text-white">
                <i class="fa-solid fa-house w-5 text-center"></i>
                <span>Dashboard</span>
            </a>

            <a href="#"
               class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-white/10 hover:text-white">
                <i class="fa-regular fa-file-lines w-5 text-center"></i>
                <span>Laporan Harian</span>
            </a>

            <a href="#"
               class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-white/10 hover:text-white">
                <i class="fa-solid fa-bug w-5 text-center"></i>
                <span>Bug / Testing</span>
            </a>

            <a href="{{ route('pembimbing.saran.index') }}"
               class="relative flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg shadow-blue-900/30">
                <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-white rounded-r-full"></span>
                <i class="fa-regular fa-lightbulb w-5 text-center"></i>
                <span class="font-medium text-sm">Saran Perbaikan</span>
            </a>

        </nav>

        <div class="p-4 border-t border-white/10">
            <div class="flex items-center gap-3 px-3 py-3 mb-2 rounded-xl bg-white/5 border border-white/5">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center font-bold shadow-md">
                    {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold truncate">{{ auth()->user()->name ?? 'Pembimbing' }}</p>
                    <p class="text-xs text-slate-400">Pembimbing</p>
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
                        <i class="fa-regular fa-lightbulb text-xl"></i>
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

                                        @if ($item->status === 'perlu_revisi' && $item->catatan_revisi)
                                            <p class="mt-2 text-xs text-amber-700 bg-amber-50 border border-amber-100 rounded-lg px-2.5 py-2 max-w-xs">
                                                <span class="font-semibold">Catatan:</span>
                                                {{ \Illuminate\Support\Str::limit($item->catatan_revisi, 60) }}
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
                MODAL DETAIL & UBAH STATUS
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
                    $selectedCatatan = $isFailedCard ? old('catatan_revisi') : $item->catatan_revisi;
                @endphp

                <div id="modal-{{ $item->id }}"
                     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4"
                     onclick="if (event.target === this) closeModal({{ $item->id }})">

                    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto">

                        {{-- Header modal --}}
                        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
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

                            @if ($isFailedCard && $errors->any())
                                <div class="flex items-start gap-2.5 text-xs text-rose-700 bg-rose-50 border border-rose-200 rounded-xl px-3.5 py-3">
                                    <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                                    <ul class="space-y-0.5">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            {{-- FORM UBAH STATUS --}}
                            <form method="POST"
                                  action="{{ route('pembimbing.saran.updateStatus', $item) }}"
                                  class="border-t border-slate-100 pt-4"
                                  data-saran-form>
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

                                <div class="mb-5 catatan-wrapper {{ $selectedStatus === 'perlu_revisi' ? '' : 'hidden' }}">
                                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">Catatan revisi untuk siswa</label>
                                    <textarea
                                        name="catatan_revisi"
                                        rows="3"
                                        placeholder="Jelaskan apa yang perlu diperbaiki siswa..."
                                        class="w-full rounded-lg border px-3.5 py-2.5 text-sm outline-none focus:ring-4 transition resize-none {{ $isFailedCard && $errors->has('catatan_revisi') ? 'border-rose-300 focus:border-rose-500 focus:ring-rose-100' : 'border-slate-200 focus:border-blue-500 focus:ring-blue-100' }}"
                                    >{{ $selectedCatatan }}</textarea>
                                </div>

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

    // Tampilkan/sembunyikan kolom catatan revisi mengikuti pilihan status
    document.querySelectorAll('[data-saran-form]').forEach(function (form) {
        var select = form.querySelector('.status-select');
        var wrapper = form.querySelector('.catatan-wrapper');

        select.addEventListener('change', function () {
            if (select.value === 'perlu_revisi') {
                wrapper.classList.remove('hidden');
            } else {
                wrapper.classList.add('hidden');
            }
        });
    });

    @if ($errors->any() && old('saran_id'))
        // Validasi gagal: otomatis buka lagi modal yang tadi disimpan,
        // supaya pesan error-nya langsung kelihatan sebagai pop up.
        document.addEventListener('DOMContentLoaded', function () {
            openModal({{ (int) old('saran_id') }});
        });
    @endif
</script>

</body>

</html>