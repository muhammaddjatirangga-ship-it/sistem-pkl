@extends('layouts.workflow')

@section('title', 'Temuan Tester')

@php $active = 'temuan'; @endphp

@push('styles')
    <x-bug-request-styles />
@endpush

@section('content')
    <div
        class="relative overflow-hidden mb-3 rounded-2xl bg-gradient-to-br from-[#0d2b57] via-[#12408c] to-[#1a56b8] px-5 sm:px-6 py-4 sm:py-5 text-white shadow-lg shadow-blue-900/15">

        <span class="pointer-events-none absolute -right-10 -top-16 w-56 h-56 rounded-full bg-white/10"></span>
        <span class="pointer-events-none absolute right-16 bottom-[-60px] w-40 h-40 rounded-full bg-white/5"></span>

        <div class="relative z-10">

            <div
                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/10 text-xs font-medium mb-2">
                <span class="w-2 h-2 bg-emerald-400 rounded-full"></span>
                Review Temuan
            </div>

            <h1 class="text-lg sm:text-xl font-bold">Temuan Tester</h1>

            <p class="text-sm text-blue-100/80 mt-1 max-w-lg">
                Tinjau temuan dari Tester. Temuan yang disetujui akan dilanjutkan menjadi order.
            </p>

        </div>
    </div>

    {{-- TABEL TEMUAN --}}
    <div class="sp-card">

        <div class="sp-head">
            <div class="sp-head-title">
                Daftar Temuan
                <span class="sp-head-count">{{ $testings->total() }}</span>
            </div>
        </div>

        {{-- FILTER --}}
        <form id="temuan-filter" action="{{ route('pembimbing.temuan.index') }}" method="GET" class="sp-filter">

            <label class="sp-show">
                Show

                <select name="show" class="sp-select" onchange="this.form.submit()">
                    @foreach ([5, 10, 15, 25, 50, 100] as $opsi)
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
                <input type="text" name="cari" value="{{ $cari }}" autocomplete="off"
                    placeholder="Cari modul / fitur / tester..." class="sp-input">
            </div>

            <select name="company" class="sp-select" onchange="this.form.submit()">
                <option value="">Semua PT</option>
                @foreach ($companies as $company)
                    <option value="{{ $company->id }}" @selected((string) $companyFilter === (string) $company->id)>
                        {{ $company->nama_pt }} ({{ strtoupper($company->singkatan) }})
                    </option>
                @endforeach
            </select>

            <select name="status" class="sp-select" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="menunggu_persetujuan" @selected($statusFilter === 'menunggu_persetujuan')>Menunggu Persetujuan</option>
                <option value="disetujui" @selected($statusFilter === 'disetujui')>Disetujui</option>
                <option value="ditolak" @selected($statusFilter === 'ditolak')>Ditolak</option>
            </select>

            <button type="submit" class="sp-gobtn">Cari</button>

            @if ($cari !== '' || $companyFilter || $statusFilter)
                <a href="{{ route('pembimbing.temuan.index') }}" class="sp-resetbtn">Reset</a>
            @endif

        </form>

        @if ($testings->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1180px] text-left">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            @foreach (['No', 'PT', 'Modul', 'Feature', 'Penjelasan', 'Level', 'Priority', 'Bukti', 'Tester', 'Tanggal', 'Status', 'Aksi'] as $heading)
                                <th class="px-3 py-2.5 text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                    {{ $heading }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach ($testings as $testing)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-3 py-2.5 text-[11px] font-semibold text-slate-600">
                                    {{ $testings->firstItem() + $loop->index }}
                                </td>

                                <td class="px-3 py-2.5 text-[11px] text-slate-700">
                                    {{ $testing->testingCompany->singkatan ?? '-' }}
                                </td>

                                <td class="px-3 py-2.5 text-[11px] text-slate-700">{{ $testing->modul }}</td>
                                <td class="px-3 py-2.5 text-[11px] text-slate-700">{{ $testing->feature }}</td>

                                <td class="px-3 py-2.5 text-[11px] text-slate-600">
                                    <div class="max-w-[220px] whitespace-normal break-words line-clamp-3"
                                        title="{{ $testing->laporan_testing }}">
                                        {{ $testing->laporan_testing }}
                                    </div>
                                </td>

                                <td class="px-3 py-2.5">
                                    <span
                                        class="inline-flex whitespace-nowrap px-2 py-1 rounded-full bg-slate-100 text-slate-600 text-[10px] font-semibold">
                                        {{ $testing->level ?: '-' }}
                                    </span>
                                </td>

                                <td class="px-3 py-2.5">
                                    <span class="inline-flex px-2 py-1 rounded-full bg-amber-100 text-amber-700 text-[10px] font-semibold">
                                        {{ $testing->priority ?: '-' }}
                                    </span>
                                </td>

                                <td class="px-3 py-2.5">
                                    @if ($testing->bukti)
                                        <button type="button"
                                            data-evidence-url="{{ \App\Support\Evidence::url($testing->bukti) }}"
                                            data-evidence-title="Bukti {{ $testing->modul }}"
                                            data-evidence-notes="{{ json_encode(array_values(array_filter([
                                                [
                                                    'label' => 'Penjelasan Temuan',
                                                    'meta' => $testing->tester_name ?: 'Tester',
                                                    'body' => $testing->laporan_testing,
                                                ],
                                            ], fn ($note) => filled($note['body'])))) }}"
                                            class="js-view-evidence text-[11px] font-semibold text-blue-600 hover:text-blue-800 whitespace-nowrap">
                                            Lihat Bukti
                                        </button>
                                    @else
                                        <span class="text-[11px] text-slate-400 whitespace-nowrap">Tidak ada</span>
                                    @endif
                                </td>

                                <td class="px-3 py-2.5 text-[11px] text-slate-700">{{ $testing->tester_name ?: '-' }}</td>

                                <td class="px-3 py-2.5 text-[11px] text-slate-700 whitespace-nowrap">
                                    {{ $testing->date_found?->format('d/m/Y') ?? '-' }}
                                </td>

                                <td class="px-3 py-2.5">
                                    <span
                                        class="inline-flex whitespace-nowrap px-2 py-1 rounded-full text-[10px] font-semibold {{ $testing->approvalStatusBadgeClass() }}">
                                        {{ $testing->approvalStatusLabel() }}
                                    </span>
                                </td>

                                <td class="px-3 py-2.5">
                                    @if ($testing->order)
                                        <a href="{{ route('pembimbing.orders.create', ['testing' => $testing->id]) }}"
                                            class="inline-flex px-2.5 py-1.5 rounded-lg bg-slate-800 text-white text-[10px] font-semibold hover:bg-slate-900">
                                            Lihat Order
                                        </a>
                                    @elseif ($testing->approval_status === 'ditolak')
                                        <form action="{{ route('pembimbing.temuan.reopen', $testing) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="px-2.5 py-1.5 rounded-lg border border-slate-300 text-slate-600 text-[10px] font-semibold hover:bg-slate-50">
                                                Buka Kembali
                                            </button>
                                        </form>
                                    @else
                                        <div class="flex items-center gap-1.5">
                                            @if ($testing->approval_status === 'disetujui')
                                                <a href="{{ route('pembimbing.orders.create', ['testing' => $testing->id]) }}"
                                                    class="inline-flex px-2.5 py-1.5 rounded-lg bg-blue-600 text-white text-[10px] font-semibold hover:bg-blue-700 whitespace-nowrap">
                                                    Lanjutkan Order
                                                </a>
                                            @else
                                                <form action="{{ route('pembimbing.temuan.approve', $testing) }}" method="POST">
                                                    @csrf
                                                    <button type="submit"
                                                        class="px-2.5 py-1.5 rounded-lg bg-emerald-600 text-white text-[10px] font-semibold hover:bg-emerald-700 whitespace-nowrap">
                                                        Approve
                                                    </button>
                                                </form>

                                                <form action="{{ route('pembimbing.temuan.reject', $testing) }}" method="POST"
                                                    data-confirm="Tolak temuan ini?" data-confirm-title="Tolak Temuan?"
                                                    data-confirm-ok="Ya, Tolak">
                                                    @csrf
                                                    <button type="submit"
                                                        class="px-2.5 py-1.5 rounded-lg border border-red-200 bg-red-50 text-red-600 text-[10px] font-semibold hover:bg-red-100 whitespace-nowrap">
                                                        Tolak
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-compact-pager :paginator="$testings" noun="temuan" />
        @else
            <div class="px-5 py-10 text-center">
                <h4 class="text-sm font-bold text-slate-700">Belum ada temuan</h4>
                <p class="text-[11px] text-slate-400 mt-1">Temuan dari Tester akan muncul di halaman ini.</p>
            </div>
        @endif
    </div>

    <x-evidence-modal />
@endsection
