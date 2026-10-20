<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Saran Perbaikan | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <x-bug-request-styles />
</head>

<body class="bg-slate-100 text-slate-800">

    @php

        $menus = [
            [
                'name' => 'Dashboard',
                'route' => route('siswa.dashboard'),
                'active' => false,
                'icon' => '
    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9" />
    <path stroke-linecap="round" stroke-linejoin="round" d="M5 10v10h14V10" />
    <path stroke-linecap="round" stroke-linejoin="round" d="M9 20v-6h6v6" />',
            ],

            [
                'name' => 'Laporan Harian',
                'route' => route('siswa.laporan'),
                'active' => false,
                'icon' => '
    <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
    <path stroke-linecap="round" d="M9 8h6M9 12h6M9 16h4" />',
            ],

            [
                'name' => 'Bug / Request',
                'route' => route('siswa.testing.index'),
                'active' => true,
                'icon' => '
    <path stroke-linecap="round" stroke-linejoin="round" d="M8 8l-2 2 2 2m8-4l2 2-2 2M10 6h4M10 18h4" />
    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v3m0 12v3M3 12h3m12 0h3" />
    <circle cx="12" cy="12" r="4" />',
            ],
        ];

    @endphp


    <div class="min-h-screen flex">


        {{-- =====================================================
             SIDEBAR
        ====================================================== --}}

        <aside
            class="hidden lg:flex w-56 bg-gradient-to-b from-[#0b1f3a] via-[#0d2547] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">

            {{-- LOGO --}}
            <div class="h-14 flex items-center px-3 border-b border-white/10">

                <div
                    class="w-8 h-8 rounded-lg bg-white shadow-lg shadow-blue-900/30 flex items-center justify-center mr-2 flex-shrink-0 p-1">

                    <img src="{{ asset('images/logo pt miu.png') }}" alt="Logo PT" class="w-full h-full object-contain"
                        onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">

                    <div class="hidden w-full h-full items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="#0b376c" stroke-width="1.8">

                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10l9-5 9 5-9 5-9-5z" />

                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6 12v4.5c0 .83 2.69 3 6 3s6-2.17 6-3V12" />

                            <path stroke-linecap="round" d="M21 11v5" />
                        </svg>
                    </div>
                </div>

                <div class="min-w-0">
                    <h1 class="font-bold text-xs leading-tight tracking-tight truncate">
                        PT Mitra Inovasi Unggul
                    </h1>

                    <p class="text-[10px] text-blue-300 mt-0.5">
                        Sistem Informasi PKL
                    </p>
                </div>
            </div>

            {{-- MENU --}}
            <nav class="flex-1 px-2.5 py-3 space-y-1">

                <p class="px-2.5 mb-2 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                    Menu Utama
                </p>

                @foreach ($menus as $menu)
                    <a href="{{ $menu['route'] }}"
                        class="{{ $menu['active']
                            ? 'relative bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md shadow-blue-900/30'
                            : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' }}
                            flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-xs transition-all duration-200">

                        @if ($menu['active'])
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 bg-white rounded-r-full">
                            </span>
                        @endif

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">

                            {!! $menu['icon'] !!}
                        </svg>

                        <span class="{{ $menu['active'] ? 'font-medium' : '' }}">
                            {{ $menu['name'] }}
                        </span>
                    </a>
                @endforeach

            </nav>

            {{-- USER SIDEBAR --}}
            <div class="p-2.5 border-t border-white/10">

                <div class="flex items-center gap-2 px-2 py-2 mb-2 rounded-lg bg-white/5">

                    <div
                        class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-xs font-bold shadow-md shadow-blue-900/30 flex-shrink-0">

                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-semibold truncate">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="text-[10px] text-slate-400">
                            Tester
                        </p>
                    </div>
                </div>

                {{-- LOGOUT --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                        class="w-full flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-xs text-slate-300 hover:bg-red-500/10 hover:text-red-400 transition">

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">

                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5" />

                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H3" />

                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13 5V4a1 1 0 011-1h5a2 2 0 012 2v14a2 2 0 01-2 2h-5a1 1 0 01-1-1v-1" />
                        </svg>

                        <span>Keluar</span>
                    </button>
                </form>

            </div>

        </aside>

        {{-- =====================================================
                 MAIN
            ====================================================== --}}

        <main class="flex-1 min-w-0 lg:ml-56">


            {{-- TOPBAR --}}
            <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">

                <div class="h-12 px-4 sm:px-5 flex items-center justify-between">

                    {{-- TITLE --}}
                    <div class="min-w-0">
                        <p class="text-[9px] sm:text-[10px] text-slate-500 leading-tight">
                            Sistem Informasi PKL
                        </p>

                        <h2 class="text-sm sm:text-base font-semibold text-slate-800 leading-tight mt-0.5">
                            Bug / Request
                        </h2>
                    </div>

                    {{-- USER --}}
                    <div class="flex items-center gap-2 flex-shrink-0">

                        <div class="hidden sm:block text-right">
                            <p class="text-[11px] font-semibold text-slate-800 leading-tight">
                                {{ auth()->user()->name }}
                            </p>

                            <p class="text-[9px] text-slate-500 leading-tight mt-0.5">
                                Tester PKL
                            </p>
                        </div>

                        <div
                            class="w-7 h-7 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center text-[11px] font-bold shadow-sm">

                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                        </div>

                    </div>

                </div>

            </header>


            {{-- =====================================================
                     CONTENT
                ====================================================== --}}

            <section class="p-4 sm:p-5">

                {{-- HERO --}}
                <div
                    class="relative overflow-hidden mb-3 rounded-2xl bg-gradient-to-br from-[#0d2b57] via-[#12408c] to-[#1a56b8] px-5 sm:px-6 py-4 sm:py-5 text-white shadow-lg shadow-blue-900/15">

                    <span
                        class="pointer-events-none absolute -right-10 -top-16 w-56 h-56 rounded-full bg-white/10"></span>

                    <span
                        class="pointer-events-none absolute right-16 bottom-[-60px] w-40 h-40 rounded-full bg-white/5"></span>

                    <div class="relative z-10">

                        <div
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/10 text-xs font-medium mb-2">

                            <span class="w-2 h-2 bg-emerald-400 rounded-full"></span>

                            Masukan PKL

                        </div>

                        <h1 class="text-lg sm:text-xl font-bold">
                            Saran Perbaikan
                        </h1>

                        <p class="text-sm text-blue-100/80 mt-1 max-w-lg">
                            Catat saran perbaikan dari hasil testing dan pengamatan kamu selama PKL.
                        </p>

                    </div>

                </div>

                {{-- NOTIFIKASI --}}
                @if (session('status'))
                    <div class="sp-alert">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        {{ session('status') }}
                    </div>
                @endif

                {{-- FILTER JENIS DATA: BUG / REQUEST --}}
                <x-jenis-filter active="request" />

                <div class="sp-card">

                    {{-- HEADER KARTU: judul daftar + tombol tambah --}}
                    <div class="sp-head">
                        <div class="sp-head-title">
                            Daftar Saran
                            <span class="sp-head-count">{{ $saran->total() }}</span>
                        </div>

                        <a href="{{ route('siswa.saran.create') }}" class="sp-newbtn">
                            <span style="font-size:14px;line-height:1">+</span>
                            Tambah Saran
                        </a>
                    </div>


                    {{-- FILTER: pencarian & status --}}
                    <form method="GET" action="{{ route('siswa.saran.index') }}" class="sp-filter">

                        <div class="sp-search">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="7" />
                                <path stroke-linecap="round" d="M21 21l-4.3-4.3" />
                            </svg>
                            <input type="text" name="cari" value="{{ $cari }}" autocomplete="off"
                                placeholder="Cari PT, fitur, atau temuan..." class="sp-input">
                        </div>

                        <select name="status" class="sp-select" onchange="this.form.submit()">
                            <option value="">Semua Status</option>
                            <option value="menunggu_review" @selected($statusFilter === 'menunggu_review')>Menunggu Review</option>
                            <option value="disetujui" @selected($statusFilter === 'disetujui')>Disetujui</option>
                            <option value="perlu_revisi" @selected($statusFilter === 'perlu_revisi')>Perlu Revisi</option>
                        </select>

                        <button type="submit" class="sp-gobtn">Cari</button>

                        @if ($cari || $statusFilter)
                            <a href="{{ route('siswa.saran.index') }}" class="sp-reset">Reset</a>
                        @endif

                    </form>


                    @if ($saran->count() > 0)

                        {{-- TABEL --}}
                        <div class="sp-wrap">
                            <table class="sp-table">

                                <thead>
                                    <tr>
                                        <th class="sp-no">No</th>
                                        <th>PT</th>
                                        <th>Fitur</th>
                                        <th>Temuan / Issue</th>
                                        <th>Saran Perbaikan</th>
                                        <th>Status</th>
                                        <th>Dibuat oleh</th>
                                        <th style="text-align:right">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach ($saran as $index => $item)

                                        @php
                                            $rowClass = match ($item->status) {
                                                'disetujui' => 'sp-row-disetujui',
                                                'perlu_revisi' => 'sp-row-revisi',
                                                default => 'sp-row-menunggu',
                                            };

                                            $statusClass = match ($item->status) {
                                                'disetujui' => 'sp-s-disetujui',
                                                'perlu_revisi' => 'sp-s-revisi',
                                                default => 'sp-s-menunggu',
                                            };

                                            $milikku = $item->user_id === auth()->id();
                                            $adaCatatanRevisi = $item->status === 'perlu_revisi' && $item->catatanPembimbing->isNotEmpty();
                                        @endphp

                                        <tr class="{{ $rowClass }}">

                                            <td class="sp-no">{{ $saran->firstItem() + $index }}</td>

                                            <td><span class="sp-pt">{{ $item->pt }}</span></td>

                                            <td class="sp-fitur">{{ $item->fitur }}</td>

                                            <td class="sp-teks"><div class="sp-clamp">{{ $item->temuan }}</div></td>

                                            <td class="sp-teks"><div class="sp-clamp">{{ $item->saran }}</div></td>

                                            <td><span class="sp-status {{ $statusClass }}">{{ $item->statusLabel() }}</span></td>

                                            <td class="sp-oleh">
                                                <b>{{ $item->user->name ?? '-' }}</b>
                                                <span>&bull; {{ $item->created_at->diffForHumans() }}</span>
                                            </td>

                                            <td class="sp-aksi">
                                                <div class="sp-aksi-wrap">

                                                    {{-- Lihat detail & catatan pembimbing (semua baris) --}}
                                                    <button type="button" class="sp-btn sp-view"
                                                        onclick="openDetail({{ $item->id }})"
                                                        title="Lihat detail" aria-label="Lihat detail">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z" />
                                                            <circle cx="12" cy="12" r="3" />
                                                        </svg>

                                                        {{-- Titik kuning: ada catatan revisi dari pembimbing --}}
                                                        @if ($adaCatatanRevisi)
                                                            <span class="sp-dot"></span>
                                                        @endif
                                                    </button>

                                                    {{-- Edit & hapus hanya untuk pemilik saran --}}
                                                    @if ($milikku)
                                                        <a href="{{ route('siswa.saran.edit', $item) }}" class="sp-btn sp-edit"
                                                            title="Edit" aria-label="Edit">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2v-5" />
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.12 2.12 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                                                            </svg>
                                                        </a>

                                                        <form method="POST" action="{{ route('siswa.saran.destroy', $item) }}"
                                                            onsubmit="return confirm('Hapus saran ini?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="sp-btn sp-del" title="Hapus" aria-label="Hapus">
                                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12M9 7V5a1 1 0 011-1h4a1 1 0 011 1v2m2 0-1 13a2 2 0 01-2 2H9a2 2 0 01-2-2L6 7h12z" />
                                                                </svg>
                                                            </button>
                                                        </form>
                                                    @endif

                                                </div>

                                                @unless ($milikku)
                                                    <span class="sp-owner">Milik tester lain</span>
                                                @endunless
                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>
                        </div>


                        {{-- FOOTER: keterangan jumlah + paginasi --}}
                        @php
                            $halamanSekarang = $saran->currentPage();
                            $halamanTerakhir = $saran->lastPage();

                            if ($halamanTerakhir <= 7) {
                                $daftarHalaman = range(1, $halamanTerakhir);
                            } else {
                                $daftarHalaman = [1];
                                $mulai = max(2, $halamanSekarang - 1);
                                $akhir = min($halamanTerakhir - 1, $halamanSekarang + 1);

                                if ($mulai > 2) {
                                    $daftarHalaman[] = '...';
                                }

                                for ($i = $mulai; $i <= $akhir; $i++) {
                                    $daftarHalaman[] = $i;
                                }

                                if ($akhir < $halamanTerakhir - 1) {
                                    $daftarHalaman[] = '...';
                                }

                                $daftarHalaman[] = $halamanTerakhir;
                            }
                        @endphp

                        <div class="sp-foot">

                            <div>
                                Menampilkan <b>{{ $saran->firstItem() }}</b> sampai <b>{{ $saran->lastItem() }}</b>
                                dari <b>{{ $saran->total() }}</b> saran
                            </div>

                            @if ($saran->hasPages())
                                <div class="sp-pager">

                                    @if ($saran->onFirstPage())
                                        <span class="sp-pg off">Previous</span>
                                    @else
                                        <a href="{{ $saran->previousPageUrl() }}" class="sp-pg">Previous</a>
                                    @endif

                                    @foreach ($daftarHalaman as $halaman)
                                        @if ($halaman === '...')
                                            <span class="sp-pg dots">&hellip;</span>
                                        @elseif ($halaman === $halamanSekarang)
                                            <span class="sp-pg num on">{{ $halaman }}</span>
                                        @else
                                            <a href="{{ $saran->url($halaman) }}" class="sp-pg num">{{ $halaman }}</a>
                                        @endif
                                    @endforeach

                                    @if ($saran->hasMorePages())
                                        <a href="{{ $saran->nextPageUrl() }}" class="sp-pg">Next</a>
                                    @else
                                        <span class="sp-pg off">Next</span>
                                    @endif

                                </div>
                            @endif

                        </div>

                    @else

                        {{-- KOSONG --}}
                        <div class="sp-empty">
                            <div class="sp-empty-ico">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 18h5M10 21h4" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 15.5c-1.25-1-2-2.53-2-4.25a6 6 0 1112 0c0 1.72-.75 3.25-2 4.25-.8.64-1 1.18-1 2H9c0-.82-.2-1.36-1-2z" />
                                </svg>
                            </div>

                            @if ($cari || $statusFilter)
                                <h4>Tidak ada saran yang cocok</h4>
                                <p>Coba ubah kata kunci atau status yang dipilih.</p>
                            @else
                                <h4>Belum ada saran perbaikan</h4>
                                <p>Saran yang kamu catat akan muncul di sini.</p>
                            @endif
                        </div>

                    @endif

                </div>


                {{-- =====================================================
                     POP-UP DETAIL SARAN & CATATAN PEMBIMBING (hanya dibaca)
                ====================================================== --}}
                @foreach ($saran as $item)

                    @php
                        $badgeClass = match ($item->status) {
                            'disetujui' => 'dm-badge-disetujui',
                            'perlu_revisi' => 'dm-badge-revisi',
                            default => 'dm-badge-menunggu',
                        };

                        $semuaCatatan = $item->catatanPembimbing->sortByDesc('updated_at')->values();
                    @endphp

                    <div id="detail-{{ $item->id }}" class="dm-overlay"
                        onclick="if (event.target === this) closeDetail({{ $item->id }})">

                        <div class="dm-dialog" role="dialog" aria-modal="true" aria-label="Detail saran perbaikan">

                            <div class="dm-head">
                                <h3 class="dm-title">Detail Saran Perbaikan</h3>
                                <button type="button" class="dm-x" onclick="closeDetail({{ $item->id }})" aria-label="Tutup">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18" />
                                    </svg>
                                </button>
                            </div>

                            <div class="dm-body">

                                <div class="dm-who">
                                    <div class="dm-avatar">{{ strtoupper(substr($item->user->name ?? '-', 0, 1)) }}</div>
                                    <div>
                                        <p class="dm-name">{{ $item->user->name ?? '-' }}</p>
                                        <p class="dm-meta">{{ $item->user->kelompok ?? '-' }} &bull; {{ $item->created_at->diffForHumans() }}</p>
                                    </div>
                                    <span class="dm-badge {{ $badgeClass }}">{{ $item->statusLabel() }}</span>
                                </div>

                                <div class="dm-grid">
                                    <div>
                                        <p class="dm-label">PT</p>
                                        <span class="dm-chip">{{ $item->pt }}</span>
                                    </div>
                                    <div>
                                        <p class="dm-label">Fitur</p>
                                        <p class="dm-fitur">{{ $item->fitur }}</p>
                                    </div>
                                </div>

                                <div>
                                    <p class="dm-label">Temuan / Issue</p>
                                    <p class="dm-text">{{ $item->temuan }}</p>
                                </div>

                                <div>
                                    <p class="dm-label">Saran Perbaikan</p>
                                    <p class="dm-text">{{ $item->saran }}</p>
                                </div>

                                <div class="dm-section">

                                    <div class="dm-section-head">
                                        <p class="dm-section-title">Catatan Pembimbing</p>
                                        <span class="dm-count">{{ $semuaCatatan->count() }} Catatan</span>
                                    </div>

                                    @forelse ($semuaCatatan as $note)
                                        <div class="dm-note">
                                            <div class="dm-note-head">
                                                <div class="dm-note-avatar">{{ strtoupper(substr($note->pembimbing->name ?? 'P', 0, 1)) }}</div>
                                                <div>
                                                    <p class="dm-name">{{ $note->pembimbing->name ?? 'Pembimbing' }}</p>
                                                    <p class="dm-meta">{{ $note->updated_at->format('d/m/Y H:i') }}</p>
                                                </div>
                                            </div>
                                            <div class="dm-note-body">
                                                <p class="dm-text">{{ $note->catatan }}</p>
                                            </div>
                                        </div>
                                    @empty
                                        <p class="dm-empty">Belum ada catatan dari pembimbing.</p>
                                    @endforelse

                                </div>

                                <div class="dm-actions">
                                    <button type="button" class="dm-btn" onclick="closeDetail({{ $item->id }})">Tutup</button>
                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach

            </section>

        </main>

    </div>

    <script>
        function openDetail(id) {
            var modal = document.getElementById('detail-' + id);
            if (!modal) return;
            modal.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        }

        function closeDetail(id) {
            var modal = document.getElementById('detail-' + id);
            if (!modal) return;
            modal.classList.remove('is-open');
            document.body.style.overflow = '';
        }

        // Tutup pop-up dengan tombol Escape
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.dm-overlay.is-open').forEach(function (modal) {
                    modal.classList.remove('is-open');
                });
                document.body.style.overflow = '';
            }
        });
    </script>

</body>

</html>
