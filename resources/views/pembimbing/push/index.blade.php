@extends('layouts.workflow')

@section('title', 'Aktivitas Push')

@php
    $active = 'push';
    $tabAktif = request('tab') === 'log' ? 'log' : 'ringkasan';

    // Reset per tab: hanya membersihkan filter tab itu sendiri, tab tetap.
    $queryResetLog = array_filter(
        request()->except(['ltanggal', 'pt', 'programmer', 'cari', 'show', 'page']),
        fn ($nilai): bool => $nilai !== null && $nilai !== ''
    );
    $queryResetLog['tab'] = 'log';

    $queryResetRingkasan = array_filter(
        request()->except(['tanggal', 'rprogrammer', 'rpage']),
        fn ($nilai): bool => $nilai !== null && $nilai !== ''
    );
    $queryResetRingkasan['tab'] = 'ringkasan';
@endphp

@push('styles')
    <x-bug-request-styles />

    <style>
        .push-tab {
            position: relative;
            color: #64748b;
            transition: color .15s ease, background-color .15s ease;
        }

        .push-tab:hover {
            color: #0f172a;
            background-color: #f8fafc;
        }

        .push-tab[aria-selected="true"] {
            color: #1d4ed8;
            background-color: #eff6ff;
        }

        .push-tab[aria-selected="true"]::after {
            content: "";
            position: absolute;
            left: .75rem;
            right: .75rem;
            bottom: -1px;
            height: 2px;
            border-radius: 9999px;
            background-color: #2563eb;
        }

        .push-tab-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 1.15rem;
            height: 1.15rem;
            padding: 0 .3rem;
            border-radius: 9999px;
            background-color: #e2e8f0;
            color: #475569;
            font-size: 10px;
            font-weight: 700;
            line-height: 1;
        }

        .push-tab[aria-selected="true"] .push-tab-count {
            background-color: #dbeafe;
            color: #1d4ed8;
        }
    </style>
@endpush

@section('content')

    {{-- TAB: RINGKASAN / LOG PUSH --}}
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden mb-3">

        <div class="overflow-x-auto">
            <nav class="flex min-w-max items-stretch gap-1 px-2 sm:px-3" role="tablist"
                aria-label="Bagian aktivitas push">

                <button type="button" role="tab" data-push-tab="ringkasan"
                    aria-selected="{{ $tabAktif === 'ringkasan' ? 'true' : 'false' }}"
                    class="push-tab inline-flex items-center gap-1.5 rounded-t-lg px-3 py-2.5 text-xs font-semibold">
                    <i class="fa-solid fa-users text-[11px]" aria-hidden="true"></i>
                    <span>Ringkasan per Programmer</span>
                    <span class="push-tab-count">{{ $ringkasan->total() }}</span>
                </button>

                <button type="button" role="tab" data-push-tab="log"
                    aria-selected="{{ $tabAktif === 'log' ? 'true' : 'false' }}"
                    class="push-tab inline-flex items-center gap-1.5 rounded-t-lg px-3 py-2.5 text-xs font-semibold">
                    <i class="fa-solid fa-code-branch text-[11px]" aria-hidden="true"></i>
                    <span>Log Push</span>
                    <span class="push-tab-count">{{ $totalPush }}</span>
                </button>

            </nav>
        </div>

    </div>

    {{-- TAB PANEL: RINGKASAN PER PROGRAMMER --}}
    <section data-push-panel="ringkasan" role="tabpanel" @class(['hidden' => $tabAktif !== 'ringkasan'])>

    <x-push-stat-cards :tanggal="$labelTanggalRingkasan" :total-push="$totalPushRingkasan"
        :programmer-aktif="$programmerAktifRingkasan" :total-programmer="$totalProgrammerRingkasan" />

    @if ($programmers->isNotEmpty())
        <div class="sp-card mb-4">
            <div class="px-4 py-2.5 border-b border-slate-100 flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-wide text-slate-500">
                        Belum Push
                    </p>
                    <p class="text-[11px] text-slate-500 mt-0.5">
                        Programmer dengan order aktif yang belum push pada {{ $labelTanggalRingkasan }}.
                    </p>
                </div>
                <span class="shrink-0 inline-flex text-[10px] font-semibold px-2 py-0.5 rounded-full bg-red-100 text-red-700">
                    {{ count($belumPush) }} programmer
                </span>
            </div>

            <div class="px-4 py-2.5 flex flex-wrap gap-1.5">
                @forelse ($belumPush as $namaBelumPush)
                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold px-2.5 py-1 rounded-full bg-red-50 text-red-700 border border-red-100">
                        <i class="fa-solid fa-user-clock text-[10px]" aria-hidden="true"></i>
                        {{ $namaBelumPush }}
                    </span>
                @empty
                    <p class="text-[11px] text-slate-500">Semua order aktif sudah di-push pada tanggal ini.</p>
                @endforelse
            </div>
        </div>
    @endif

    <div class="sp-card mb-4">

        <div class="sp-head">
            <div class="min-w-0">
                <div class="sp-head-title">
                    Ringkasan per Programmer
                    <span class="sp-head-count">{{ $ringkasan->total() }} programmer</span>
                </div>
                <p class="text-[11px] text-slate-500 mt-0.5">
                    Hanya push pada {{ $labelTanggalRingkasan }} &middot; klik baris untuk rincian.
                </p>
            </div>
        </div>

        {{-- FILTER RINGKASAN --}}
        <form action="{{ route('pembimbing.push.index') }}" method="GET" class="sp-filter">

            @foreach (request()->except(['tanggal', 'rprogrammer', 'rpage', 'tab']) as $namaFilter => $nilaiFilter)
                @if (is_scalar($nilaiFilter) && $nilaiFilter !== '')
                    <input type="hidden" name="{{ $namaFilter }}" value="{{ $nilaiFilter }}">
                @endif
            @endforeach

            <input type="hidden" name="tab" value="ringkasan">

            <label class="sp-show">
                Tanggal
                <input type="date" name="tanggal" value="{{ $tanggalRingkasanTerpilih }}" max="{{ $tanggalMaks }}"
                    class="sp-date" onchange="this.form.submit()">
            </label>

            <select name="rprogrammer" class="sp-select" onchange="this.form.submit()">
                <option value="">Semua Programmer</option>

                @foreach ($programmers as $programmer)
                    <option value="{{ $programmer->id }}" @selected($programmerRingkasanTerpilih === $programmer->id)>
                        {{ $programmer->name }}
                    </option>
                @endforeach
            </select>

            @if ($programmerRingkasanTerpilih || $tanggalRingkasanTerpilih !== $tanggalHariIni)
                <a href="{{ route('pembimbing.push.index', $queryResetRingkasan) }}" class="sp-resetbtn">Reset</a>
            @endif

        </form>

        @if ($ringkasan->isEmpty())

            <div class="px-4 py-10 text-center">
                <p class="text-xs font-medium text-slate-700">Belum ada programmer</p>
                <p class="text-[11px] text-slate-500 mt-1">Data push akan tampil setelah akun programmer dibuat.</p>
            </div>

        @else

            <div class="overflow-x-auto">

                <table class="w-full min-w-[720px] text-left">

                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            @foreach (['Programmer', 'Push Terakhir', 'Total Push', 'Status', 'Rincian'] as $heading)
                                <th class="px-3 py-2.5 text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                    {{ $heading }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach ($ringkasan as $push)
                            @php
                                $inisialPush = \Illuminate\Support\Str::of($push['nama'])
                                    ->explode(' ')
                                    ->filter()
                                    ->take(2)
                                    ->map(fn (string $bagian): string => \Illuminate\Support\Str::substr($bagian, 0, 1))
                                    ->implode('');
                                $punyaPush = $push['total'] > 0;
                                $pushTerakhir = $punyaPush ? $push['orders'][0] : null;
                                $rowClass = $punyaPush ? 'sp-row-commit' : 'sp-row-ditolak';
                            @endphp

                            <tr x-data="{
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
                            }" @if ($punyaPush) @click="open = true" role="button" tabindex="0"
                                @keydown.enter="open = true" @keydown.space.prevent="open = true" @endif
                                class="transition-colors {{ $rowClass }} {{ $punyaPush ? 'cursor-pointer hover:bg-slate-50' : 'bg-red-50/30' }}">

                                <td class="px-3 py-2.5">
                                    <div class="flex items-center gap-2.5">
                                        <span
                                            class="w-7 h-7 shrink-0 rounded-full text-white text-[10px] font-bold uppercase flex items-center justify-center {{ $punyaPush ? 'bg-indigo-500' : 'bg-red-400' }}">
                                            {{ $inisialPush }}
                                        </span>
                                        <span class="text-[11px] font-semibold text-slate-700 truncate">
                                            {{ $push['nama'] }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-3 py-2.5 text-[11px] whitespace-nowrap">
                                    @if ($pushTerakhir)
                                        <span class="text-slate-700">{{ $pushTerakhir['tanggal'] }}</span>
                                        <span class="text-slate-400">&middot;</span>
                                        <span class="text-slate-500">{{ $pushTerakhir['waktu'] }}</span>
                                    @else
                                        <span class="text-slate-400">&mdash;</span>
                                    @endif
                                </td>

                                <td class="px-3 py-2.5 text-[11px] whitespace-nowrap">
                                    @if ($punyaPush)
                                        <span class="font-semibold text-slate-700">{{ $push['total'] }} push</span>
                                    @else
                                        <span class="text-slate-400">0 push</span>
                                    @endif
                                </td>

                                <td class="px-3 py-2.5">
                                    <span
                                        class="inline-flex text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $punyaPush ? 'bg-indigo-50 text-indigo-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $punyaPush ? 'Sudah push' : 'Belum push' }}
                                    </span>
                                </td>

                                <td class="px-3 py-2.5 whitespace-nowrap">

                                    @if ($punyaPush)
                                        <button type="button" @click.stop="open = true"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white text-[11px] font-semibold transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                                                class="w-3.5 h-3.5" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                            Rincian
                                        </button>

                                        <div x-show="open" x-cloak @keydown.escape.window="open = false"
                                            class="fixed inset-0 z-50 flex items-center justify-center p-4 text-left">

                                            <div class="fixed inset-0 bg-slate-900/50" @click.stop="open = false"></div>

                                            <div @click.stop
                                                class="relative mx-auto w-full max-w-md max-h-[80vh] bg-white rounded-xl shadow-xl flex flex-col overflow-hidden">

                                                <div
                                                    class="shrink-0 flex items-start justify-between gap-3 px-4 py-3 border-b border-slate-200">
                                                    <div>
                                                        <h4 class="text-sm font-bold text-slate-900">
                                                            Rincian Push - {{ $push['nama'] }}
                                                        </h4>
                                                        <p class="text-[11px] text-slate-500 mt-0.5">
                                                            {{ $push['total'] }} order di-push &middot; {{ $labelTanggalRingkasan }}
                                                        </p>
                                                        <p class="text-[10px] text-slate-400 mt-0.5">
                                                            Status di bawah adalah status order saat ini.
                                                        </p>
                                                    </div>

                                                    <button type="button" @click.stop="open = false"
                                                        class="w-7 h-7 shrink-0 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 flex items-center justify-center">
                                                        <i class="fa-solid fa-xmark text-xs"></i>
                                                    </button>
                                                </div>

                                                <div class="shrink-0 px-4 py-2.5 border-b border-slate-200">
                                                    <input type="search" x-model="cari" aria-label="Cari order"
                                                        placeholder="Cari no order, modul, atau feature..."
                                                        class="w-full h-8 rounded-lg border border-slate-300 px-3 text-xs text-slate-700 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
                                                </div>

                                                <div x-ref="daftar"
                                                    class="flex-1 min-h-0 overflow-y-auto overscroll-contain divide-y divide-slate-100">

                                                    @foreach ($push['orders'] as $pushOrder)
                                                        <a href="{{ route('pembimbing.orders.show', $pushOrder['id']) }}"
                                                            data-cari="{{ \Illuminate\Support\Str::lower($pushOrder['no_order'].' '.$pushOrder['modul'].' '.$pushOrder['feature']) }}"
                                                            x-show="cocok($el.dataset.cari)"
                                                            class="flex items-start gap-3 px-4 py-2.5 hover:bg-slate-50">

                                                            <div class="flex-1 min-w-0">
                                                                <p class="text-xs font-semibold text-slate-800">
                                                                    {{ $pushOrder['no_order'] }}
                                                                </p>
                                                                <p class="text-[11px] text-slate-500 mt-0.5 truncate">
                                                                    {{ $pushOrder['modul'] }} &middot; {{ $pushOrder['feature'] }}
                                                                </p>

                                                                <span
                                                                    class="inline-flex mt-1 text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $pushOrder['status_kelas'] }}">
                                                                    {{ $pushOrder['status'] }}
                                                                </span>
                                                            </div>

                                                            <span
                                                                class="shrink-0 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 text-right">
                                                                {{ $pushOrder['tanggal'] }}<br>{{ $pushOrder['waktu'] }}
                                                            </span>

                                                        </a>
                                                    @endforeach

                                                    <p x-show="hasilKosong()" x-cloak
                                                        class="px-4 py-5 text-center text-xs text-slate-500">
                                                        Order tidak ditemukan.
                                                    </p>

                                                </div>

                                                <div class="shrink-0 px-4 py-2.5 border-t border-slate-200 text-right">
                                                    <button type="button" @click.stop="open = false"
                                                        class="h-7 rounded-lg bg-slate-100 px-3 text-[11px] font-semibold text-slate-700 hover:bg-slate-200">
                                                        Tutup
                                                    </button>
                                                </div>

                                            </div>

                                        </div>

                                    @else
                                        <span class="text-[11px] text-slate-300">&mdash;</span>
                                    @endif

                                </td>

                            </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

            <x-compact-pager :paginator="$ringkasan" noun="programmer" />

        @endif

    </div>

    </section>

    {{-- TAB PANEL: LOG PUSH --}}
    <section data-push-panel="log" role="tabpanel" @class(['hidden' => $tabAktif !== 'log'])>

    <x-push-stat-cards :tanggal="$labelTanggal" :total-push="$totalPush" :programmer-aktif="$programmerAktif"
        :total-programmer="$totalProgrammer" />

    <div class="sp-card">

        <div class="sp-head">

            <div class="min-w-0">
                <div class="sp-head-title">
                    Log Push
                    <span class="sp-head-count">{{ $totalPush }} push</span>
                </div>
                <p class="text-[11px] text-slate-500 mt-0.5">
                    Riwayat push pada tanggal yang dipilih &middot; kartu dan tabel mengikuti tanggal tab ini.
                </p>
            </div>

        </div>

        {{-- FILTER --}}
        <form id="push-filter" action="{{ route('pembimbing.push.index') }}" method="GET" class="sp-filter">

            <input type="hidden" name="tab" value="log">

            @if ($programmerRingkasanTerpilih)
                <input type="hidden" name="rprogrammer" value="{{ $programmerRingkasanTerpilih }}">
            @endif

            <input type="hidden" name="tanggal" value="{{ $tanggalRingkasanTerpilih }}">

            <label class="sp-show">
                Show

                <select name="show" class="sp-select" onchange="this.form.submit()">
                    @foreach ($opsiPerPage as $opsi)
                        <option value="{{ $opsi }}" @selected((int) $perPage === $opsi)>{{ $opsi }}</option>
                    @endforeach
                </select>

                data
            </label>

            <div class="sp-search">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <circle cx="11" cy="11" r="7" />
                    <path stroke-linecap="round" d="M21 21l-4.3-4.3" />
                </svg>
                <input type="text" name="cari" value="{{ $kataKunci }}" autocomplete="off"
                    placeholder="Cari no order / modul / fitur..." class="sp-input">
            </div>

            <label class="sp-show">
                Tanggal
                <input type="date" name="ltanggal" value="{{ $tanggalTerpilih }}" max="{{ $tanggalMaks }}"
                    class="sp-date" onchange="this.form.submit()">
            </label>

            <select name="pt" class="sp-select" onchange="this.form.submit()">
                <option value="">Semua PT</option>

                @foreach ($companies as $company)
                    <option value="{{ $company->id }}" @selected($ptTerpilih === $company->id)>
                        {{ $company->nama_pt }} ({{ strtoupper($company->singkatan) }})
                    </option>
                @endforeach
            </select>

            <select name="programmer" class="sp-select" onchange="this.form.submit()">
                <option value="">Semua Programmer</option>

                @foreach ($programmers as $programmer)
                    <option value="{{ $programmer->id }}" @selected($filterTerpilih === $programmer->id)>
                        {{ $programmer->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="sp-gobtn">Cari</button>

            @if ($kataKunci !== '' || $filterTerpilih || $ptTerpilih || $tanggalTerpilih !== $tanggalHariIni)
                <a href="{{ route('pembimbing.push.index', $queryResetLog) }}" class="sp-resetbtn">Reset</a>
            @endif

        </form>

        @if ($logPush->isNotEmpty())

            <div class="overflow-x-auto">

                <table class="w-full min-w-[880px] text-left">

                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            @foreach (['No', 'Waktu', 'Programmer', 'No Order', 'Modul', 'Feature', 'Aksi'] as $heading)
                                <th class="px-3 py-2.5 text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                    {{ $heading }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach ($logPush as $push)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-3 py-2.5 text-[11px] font-semibold text-slate-600">
                                    {{ $logPush->firstItem() + $loop->index }}
                                </td>

                                <td class="px-3 py-2.5 text-[11px] text-slate-700 whitespace-nowrap">
                                    {{ $push->created_at?->translatedFormat('d M Y') ?? '-' }}
                                    <span class="text-slate-400">&middot;</span>
                                    {{ $push->created_at?->format('H:i') ?? '-' }}
                                </td>

                                <td class="px-3 py-2.5 text-[11px] font-semibold text-slate-700">
                                    {{ $push->user->name ?? '-' }}
                                </td>

                                <td class="px-3 py-2.5 text-[11px] font-semibold text-slate-700">
                                    {{ $push->order?->no_order ?? '-' }}
                                </td>

                                <td class="px-3 py-2.5 text-[11px] text-slate-700">
                                    {{ $push->order?->modul ?? '-' }}
                                </td>

                                <td class="px-3 py-2.5 text-[11px] text-slate-600">
                                    {{ $push->order?->feature ?? '-' }}
                                </td>

                                <td class="px-3 py-2.5">
                                    @if ($push->order)
                                        <a href="{{ route('pembimbing.orders.show', $push->order_id) }}"
                                            title="Detail" aria-label="Detail"
                                            class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white text-[11px] font-semibold transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                                                class="w-3.5 h-3.5" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

            <x-compact-pager :paginator="$logPush" noun="push" />

        @else

            <div class="px-4 py-16 text-center">

                <div class="w-14 h-14 mx-auto rounded-xl bg-indigo-50 text-indigo-400 flex items-center justify-center">
                    <i class="fa-solid fa-code-branch text-xl"></i>
                </div>

                <h4 class="mt-3 text-sm font-semibold text-slate-700">
                    Belum Ada Push
                </h4>

                <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto leading-relaxed">
                    Tidak ada aktivitas push programmer pada {{ $labelTanggal }}.
                </p>

            </div>

        @endif

    </div>
    </section>

    {{-- FOOTER --}}
    <p class="text-[10px] text-center text-slate-400 mt-6">
        MIU Order App • 2026
    </p>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tabs = Array.from(document.querySelectorAll('[data-push-tab]'));
            const panels = Array.from(document.querySelectorAll('[data-push-panel]'));

            if (tabs.length === 0 || panels.length === 0) {
                return;
            }

            const storageKey = 'aktivitas-push-tab';

            function activate(name, simpan) {
                tabs.forEach(function (tab) {
                    tab.setAttribute('aria-selected', tab.dataset.pushTab === name ? 'true' : 'false');
                });

                panels.forEach(function (panel) {
                    panel.classList.toggle('hidden', panel.dataset.pushPanel !== name);
                });

                if (simpan) {
                    try {
                        sessionStorage.setItem(storageKey, name);
                    } catch (error) {
                        /* sessionStorage bisa diblokir di mode privat. */
                    }
                }
            }

            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    activate(tab.dataset.pushTab, true);
                });
            });

            // URL tanpa parameter tab (mis. dari menu sidebar) memakai tab
            // terakhir yang dibuka.
            if (!new URLSearchParams(window.location.search).has('tab')) {
                let tersimpan = null;

                try {
                    tersimpan = sessionStorage.getItem(storageKey);
                } catch (error) {
                    tersimpan = null;
                }

                if (tersimpan) {
                    activate(tersimpan, false);
                }
            }
        });
    </script>

@endsection
