<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Harian {{ $modeLaporan }} | Sistem Informasi PKL</title>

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

        .table-row {
            transition: background-color .2s ease;
        }

        .table-row:hover {
            background-color: #f8fafc;
        }

        /* ---------- tabel & paginasi: disamakan dengan halaman Tester ---------- */
        .lh-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            overflow: hidden;
        }

        .lh-tabbar {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 8px;
            padding: 8px 12px 0;
            border-bottom: 1px solid #dee2e6;
            background: #fff;
        }

        .lh-tabs {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .lh-tab {
            display: inline-block;
            padding: 6px 12px;
            font-size: 12px;
            color: #1d4f91;
            background: #fff;
            border: 1px solid #dee2e6;
            border-bottom: 1px solid #fff;
            border-radius: 3px 3px 0 0;
            margin-bottom: -1px;
            font-weight: 500;
        }

        .lh-total {
            padding: 2px 9px;
            margin-bottom: 5px;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 11px;
            font-weight: 600;
        }

        .lh-body {
            padding: 10px 12px 8px;
        }

        .lh-wrap {
            overflow-x: auto;
        }

        .lh-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            line-height: 1.35;
            color: #444;
        }

        .lh-table th,
        .lh-table td {
            border: 1px solid #e5e7eb;
            padding: 4px 8px;
            vertical-align: middle;
        }

        .lh-table thead th {
            background: #fff;
            color: #1e3a5f;
            font-weight: 700;
            text-align: left;
            font-size: 11.5px;
            padding: 5px 8px;
        }

        .lh-sortable {
            cursor: pointer;
            user-select: none;
            white-space: nowrap;
        }

        .lh-sortable:hover {
            background: #f8fafc;
        }

        .lh-sort {
            float: right;
            margin-left: 8px;
            color: #a3a9b3;
            font-size: 10px;
            letter-spacing: -1px;
            font-weight: 400;
        }

        .lh-sortable.asc .lh-sort,
        .lh-sortable.desc .lh-sort {
            color: #1769e0;
        }

        .lh-table tbody tr:nth-child(even) {
            background: #f4f5f7;
        }

        .lh-table tbody tr:hover {
            background: #eaf2fd;
        }

        .lh-table td.lh-no {
            color: #1d6fe0;
            width: 40px;
        }

        .lh-table td.lh-date {
            white-space: nowrap;
            width: 84px;
        }

        .lh-table td.lh-judul {
            font-weight: 600;
            color: #1f2937;
            word-break: break-word;
            min-width: 140px;
        }

        .lh-table td.lh-isi {
            word-break: break-word;
            min-width: 200px;
        }

        .lh-table td.lh-act {
            width: 44px;
            text-align: center;
            padding: 3px 2px;
        }

        .lh-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 20px;
            border: 0;
            border-radius: 3px;
            color: #fff !important;
            cursor: pointer;
            text-decoration: none;
            transition: transform .12s, filter .12s;
        }

        .lh-btn:hover {
            filter: brightness(.92);
            transform: translateY(-1px);
        }

        .lh-btn svg {
            width: 12px;
            height: 12px;
        }

        .lh-view {
            background: #3fb0ee;
        }

        /* footer */
        .lh-foot {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 10px 2px 2px;
            font-size: 12px;
            color: #475569;
        }

        .lh-pager {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 4px;
        }

        .lh-pg {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 28px;
            height: 28px;
            padding: 0 11px;
            border: 1px solid #e5e7eb;
            border-radius: 999px;
            background: #fff;
            color: #6b7280;
            font-size: 12px;
            text-decoration: none;
            transition: all .15s;
        }

        .lh-pg.num {
            padding: 0;
            width: 28px;
        }

        a.lh-pg:hover {
            background: #eff6ff;
            color: #1769e0;
            border-color: #bfdbfe;
        }

        .lh-pg.on {
            background: #0d6efd;
            border-color: #0d6efd;
            color: #fff;
            font-weight: 600;
        }

        .lh-pg.off {
            color: #c4c9d1;
            cursor: not-allowed;
        }

        .lh-dots {
            padding: 0 3px;
            color: #9ca3af;
        }

        .lh-empty {
            padding: 24px 12px;
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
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

        @include('pembimbing.partials.sidebar-menu')


        <!-- =====================================================
             MAIN
        ====================================================== -->

        <main class="flex-1 lg:ml-60 min-w-0">

            <!-- TOP NAVBAR -->

            @include('pembimbing.partials.topbar', ['judul' => 'Laporan Harian'])


            <!-- CONTENT -->

            <section class="p-4 sm:p-6">

                <!-- HEADER -->

                <div class="page-enter mb-6">

                    <div
                        class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#0d2b57] via-[#12408c] to-[#1a56b8] px-5 sm:px-6 py-4 sm:py-5 text-white shadow-lg shadow-blue-900/15">

                        <span
                            class="pointer-events-none absolute -right-10 -top-16 w-56 h-56 rounded-full bg-white/10">
                        </span>

                        <span
                            class="pointer-events-none absolute right-16 bottom-[-60px] w-40 h-40 rounded-full bg-white/5">
                        </span>

                        <div class="relative z-10">

                            <div
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/10 text-xs font-medium mb-2">

                                <span class="w-2 h-2 bg-emerald-400 rounded-full"></span>

                                Aktivitas PKL

                            </div>

                            <h1 class="text-lg sm:text-xl font-bold">
                                Laporan Harian {{ $modeLaporan }}
                            </h1>

                            <p class="text-sm text-blue-100/80 mt-1 max-w-lg">
                                @if ($modeLaporan === 'Programmer')
                                Pantau aktivitas PKL programmer dalam satu halaman.
                                @else
                                Pantau aktivitas PKL siswa berdasarkan kelompok dalam satu halaman.
                                @endif
                            </p>

                        </div>

                    </div>

                </div>


                <!-- FILTER -->

                <div
                    class="bg-white border border-slate-200 rounded-2xl shadow-sm p-4 mb-4 page-enter">

                    <form
                        method="GET"
                        action="{{ route('pembimbing.laporan.index') }}"
                        class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-6 gap-4">

                        {{-- Penanda mode filter (diisi lewat JS) --}}
                        <input type="hidden" name="mode" id="filterMode"
                            value="{{ in_array(request('mode'), ['programmer', 'kelompok'], true) ? request('mode') : '' }}">

                        <!-- SHOW (jumlah data) -->

                        <div>

                            <label
                                for="show"
                                class="block text-xs font-semibold text-slate-700 mb-1.5">

                                Tampilkan
                            </label>

                            <select
                                id="show"
                                name="show"
                                onchange="this.form.submit()"
                                class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none text-xs bg-white">

                                @foreach([5, 10, 15, 25, 50, 100] as $opsi)

                                <option
                                    value="{{ $opsi }}"
                                    {{ (int) $perPage === $opsi ? 'selected' : '' }}>
                                    {{ $opsi }} data
                                </option>

                                @endforeach

                            </select>

                        </div>


                        <!-- SEARCH -->

                        <div class="xl:col-span-1">

                            <label
                                for="search"
                                class="block text-xs font-semibold text-slate-700 mb-1.5">

                                Cari Laporan

                            </label>

                            <div class="relative">

                                <i
                                    class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs">
                                </i>

                                <input
                                    type="text"
                                    id="search"
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="Cari laporan..."
                                    class="w-full pl-9 pr-4 py-2 rounded-lg border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none text-xs">

                            </div>

                        </div>


                        <!-- KELOMPOK -->

                        <div id="kelompokWrap"{!! $tampilKelompok ? '' : ' style="display:none"' !!}>

                            <label
                                for="kelompok"
                                class="block text-xs font-semibold text-slate-700 mb-1.5">

                                Kelompok

                            </label>

                            <select
                                id="kelompok"
                                name="kelompok"
                                onchange="document.getElementById('programmer').value=''; document.getElementById('filterMode').value='kelompok'; syncFilterDropdowns(); this.form.submit()"
                                class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none text-xs bg-white">

                                <option value="">
                                    Semua Kelompok
                                </option>

                                <option
                                    value="Kelompok 1"
                                    {{ request('kelompok') === 'Kelompok 1' ? 'selected' : '' }}>
                                    Kelompok 1
                                </option>

                                <option
                                    value="Kelompok 2"
                                    {{ request('kelompok') === 'Kelompok 2' ? 'selected' : '' }}>
                                    Kelompok 2
                                </option>

                            </select>

                        </div>


                        <!-- PROGRAMMER -->

                        <div id="programmerWrap"{!! $tampilProgrammer ? '' : ' style="display:none"' !!}>

                            <label
                                for="programmer"
                                class="block text-xs font-semibold text-slate-700 mb-1.5">

                                Programmer

                            </label>

                            <select
                                id="programmer"
                                name="programmer"
                                onchange="document.getElementById('filterMode').value = this.value ? '' : 'programmer'; syncFilterDropdowns(); this.form.submit()"
                                class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none text-xs bg-white">

                                <option value="">
                                    Semua Programmer
                                </option>

                                @foreach ($programmers as $programmer)

                                <option
                                    value="{{ $programmer->id }}"
                                    {{ request('programmer') == $programmer->id ? 'selected' : '' }}>
                                    {{ $programmer->name }}
                                </option>

                                @endforeach

                            </select>

                        </div>


                        <!-- BULAN -->

                        <div>

                            <label
                                for="bulan"
                                class="block text-xs font-semibold text-slate-700 mb-1.5">

                                Bulan

                            </label>

                            <select
                                id="bulan"
                                name="bulan"
                                onchange="this.form.submit()"
                                class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none text-xs bg-white">

                                <option value="">
                                    Semua Bulan
                                </option>

                                @php
                                    $namaBulan = [
                                        1 => 'Januari',
                                        'Februari',
                                        'Maret',
                                        'April',
                                        'Mei',
                                        'Juni',
                                        'Juli',
                                        'Agustus',
                                        'September',
                                        'Oktober',
                                        'November',
                                        'Desember',
                                    ];
                                @endphp

                                @foreach ($namaBulan as $noBulan => $nama)

                                <option
                                    value="{{ $noBulan }}"
                                    {{ request('bulan') == $noBulan ? 'selected' : '' }}>
                                    {{ $nama }}
                                </option>

                                @endforeach

                            </select>

                        </div>


                        <!-- BUTTON -->

                        <div class="flex items-end">

                            <button
                                type="submit"
                                class="px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 transition">
                                Cari
                            </button>

                        </div>

                    </form>

                    {{-- Kelompok dan Programmer saling menyingkir; muncul lagi setelah Reset Filter --}}
                    <script>
                        function syncFilterDropdowns() {
                            var kelompokWrap = document.getElementById('kelompokWrap');
                            var programmerWrap = document.getElementById('programmerWrap');
                            var mode = document.getElementById('filterMode');
                            var kelompok = document.getElementById('kelompok');
                            var programmer = document.getElementById('programmer');

                            if (!kelompokWrap || !programmerWrap || !mode || !kelompok || !programmer) return;

                            var programmerAktif = mode.value === 'programmer' || programmer.value !== '';
                            var kelompokAktif = !programmerAktif &&
                                (mode.value === 'kelompok' || kelompok.value !== '');

                            kelompokWrap.style.display = programmerAktif ? 'none' : '';
                            programmerWrap.style.display = (programmerAktif || !kelompokAktif) ? '' : 'none';
                        }

                        document.addEventListener('DOMContentLoaded', syncFilterDropdowns);
                    </script>


                    @if(request()->hasAny(['search', 'kelompok', 'programmer', 'bulan', 'mode']))

                    <div class="mt-4 pt-4 border-t border-slate-100">

                        <a
                            href="{{ route('pembimbing.laporan.index') }}"
                            class="inline-flex items-center gap-2 text-xs font-medium text-slate-500 hover:text-blue-600 transition">

                            <i class="fa-solid fa-rotate-left"></i>

                            Reset Filter

                        </a>

                    </div>

                    @endif

                </div>


                <!-- TABLE -->

                <div class="lh-card page-enter">

                    <!-- TAB BAR -->

                    <div class="lh-tabbar">

                        <div class="lh-tabs">
                            <span class="lh-tab">Daftar Laporan</span>
                        </div>

                        <span class="lh-total">{{ $laporans->total() }} laporan</span>

                    </div>


                    <div class="lh-body">

                    @if($laporans->count() > 0)

                    <!-- TABLE -->

                    <div class="lh-wrap">

                        <table class="lh-table" id="lh-table">

                            <thead>
                                <tr>
                                    <th class="lh-sortable" data-type="num" style="width:48px">No <span
                                            class="lh-sort">&uarr;&darr;</span></th>
                                    <th class="lh-sortable" data-type="text">Tanggal <span
                                            class="lh-sort">&uarr;&darr;</span></th>
                                    <th class="lh-sortable" data-type="text">Pembuat <span
                                            class="lh-sort">&uarr;&darr;</span></th>
                                    <th class="lh-sortable" data-type="text">Hal yang Dilakukan <span
                                            class="lh-sort">&uarr;&darr;</span></th>
                                    <th class="lh-sortable" data-type="text">Penjelasan <span
                                            class="lh-sort">&uarr;&darr;</span></th>
                                    <th style="width:50px">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($laporans as $index => $laporan)
                                    <tr>
                                        <td class="lh-no" data-sort="{{ $laporans->firstItem() + $index }}">
                                            {{ $laporans->firstItem() + $index }}
                                        </td>

                                        <td class="lh-date"
                                            data-sort="{{ \Carbon\Carbon::parse($laporan->tanggal)->format('Y-m-d') }}">
                                            {{ \Carbon\Carbon::parse($laporan->tanggal)->format('d/m/Y') }}
                                        </td>

                                        {{-- Baris programmer: tampilkan nama pembuat laporan --}}
                                        <td>{{ ($laporan->user->role ?? null) === 'programmer' ? ($laporan->user->name ?? '-') : ($laporan->user->kelompok ?? '-') }}</td>

                                        <td class="lh-judul">{{ $laporan->judul }}</td>

                                        <td class="lh-isi">{{ $laporan->kegiatan }}</td>

                                        <td class="lh-act">
                                            <a href="{{ route('pembimbing.laporan.show', $laporan) }}"
                                                class="lh-btn lh-view" title="Lihat Detail">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z" />
                                                    <circle cx="12" cy="12" r="2.5" />
                                                </svg>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>

                    </div>


                    {{-- FOOTER: info + pagination (sama seperti tester) --}}
                    @php
                        $halaman = $laporans->currentPage();
                        $terakhir = $laporans->lastPage();
                        $awal = max(1, $halaman - 2);
                        $akhir = min($terakhir, $halaman + 2);
                    @endphp

                    <div class="lh-foot">

                        <p>
                            Menampilkan
                            <strong>{{ $laporans->firstItem() }}</strong>
                            sampai
                            <strong>{{ $laporans->lastItem() }}</strong>
                            dari
                            <strong>{{ $laporans->total() }}</strong>
                            laporan
                        </p>

                        @if ($laporans->hasPages())
                            <nav class="lh-pager" aria-label="Pagination">

                                @if ($laporans->onFirstPage())
                                    <span class="lh-pg off">Previous</span>
                                @else
                                    <a href="{{ $laporans->previousPageUrl() }}" class="lh-pg">Previous</a>
                                @endif

                                @if ($awal > 1)
                                    <a href="{{ $laporans->url(1) }}" class="lh-pg num">1</a>
                                    @if ($awal > 2)
                                        <span class="lh-dots">&hellip;</span>
                                    @endif
                                @endif

                                @for ($p = $awal; $p <= $akhir; $p++)
                                    @if ($p === $halaman)
                                        <span class="lh-pg num on">{{ $p }}</span>
                                    @else
                                        <a href="{{ $laporans->url($p) }}"
                                            class="lh-pg num">{{ $p }}</a>
                                    @endif
                                @endfor

                                @if ($akhir < $terakhir)
                                    @if ($akhir < $terakhir - 1)
                                        <span class="lh-dots">&hellip;</span>
                                    @endif
                                    <a href="{{ $laporans->url($terakhir) }}"
                                        class="lh-pg num">{{ $terakhir }}</a>
                                @endif

                                @if ($laporans->hasMorePages())
                                    <a href="{{ $laporans->nextPageUrl() }}" class="lh-pg">Next</a>
                                @else
                                    <span class="lh-pg off">Next</span>
                                @endif

                            </nav>
                        @endif

                    </div>
                    @else

                    <!-- EMPTY STATE -->

                    <div class="px-5 py-12 text-center">

                        <div
                            class="w-16 h-16 mx-auto rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center">

                            <i class="fa-regular fa-folder-open text-2xl"></i>

                        </div>

                        <h4 class="mt-4 text-sm font-semibold text-slate-700">
                            Belum Ada Laporan
                        </h4>

                        <p class="text-xs text-slate-500 mt-2 max-w-md mx-auto leading-relaxed">

                            @if(request()->hasAny(['search', 'kelompok', 'programmer', 'bulan', 'mode']))

                            Tidak ditemukan laporan yang sesuai dengan filter yang dipilih.

                            @else

                            Belum ada laporan harian dari tester yang masuk ke sistem.

                            @endif

                        </p>

                        @if(request()->hasAny(['search', 'kelompok', 'programmer', 'bulan', 'mode']))

                        <a
                            href="{{ route('pembimbing.laporan.index') }}"
                            class="inline-flex items-center gap-2 mt-4 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition">

                            <i class="fa-solid fa-rotate-left"></i>

                            Reset Filter

                        </a>

                        @endif

                    </div>

                    @endif

                    </div>

                </div>


                {{-- Urutkan baris di halaman yang sedang tampil (sama seperti tester) --}}
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        var table = document.getElementById('lh-table');
                        if (!table) return;

                        var tbody = table.querySelector('tbody');

                        table.querySelectorAll('thead th.lh-sortable').forEach(function(th, colIndex) {
                            th.addEventListener('click', function() {
                                var arah = th.classList.contains('asc') ? 'desc' : 'asc';

                                table.querySelectorAll('thead th.lh-sortable').forEach(function(x) {
                                    x.classList.remove('asc', 'desc');
                                });
                                th.classList.add(arah);

                                var numerik = th.getAttribute('data-type') === 'num';
                                var baris = Array.prototype.slice.call(tbody.querySelectorAll('tr'));

                                function nilai(tr) {
                                    var td = tr.children[colIndex];
                                    var v = td.getAttribute('data-sort');
                                    if (v === null) v = td.textContent.trim();
                                    return numerik ? parseFloat(v) : v.toLowerCase();
                                }

                                baris.sort(function(a, b) {
                                    var x = nilai(a),
                                        y = nilai(b);
                                    var hasil = numerik ? x - y : x.localeCompare(y, 'id');
                                    return arah === 'asc' ? hasil : -hasil;
                                });

                                baris.forEach(function(tr) {
                                    tbody.appendChild(tr);
                                });
                            });
                        });
                    });
                </script>


                <!-- FOOTER -->

                <div class="mt-8 text-center">

                    <p class="text-[10px] text-slate-400">
                        Sistem Informasi Laporan PKL • 2026
                    </p>

                </div>

            </section>

        </main>

    </div>


    @include('components.notification-modal')
</body>

</html>
