@extends('layouts.workflow')

@section('title', 'Weekly Meeting')

@push('styles')
    <x-bug-request-styles />
@endpush

@php
    $active = 'weekly';

    $formatTanggal = fn (?string $tanggal) => $tanggal
        ? \Illuminate\Support\Carbon::parse($tanggal)->locale('id')->translatedFormat('d F Y')
        : '-';

    $programmerTerpilih = $programmers->firstWhere('id', $selectedProgrammerId);

    $agendaWeeks = $agendaWeeks ?? collect();
    $selectedWeekStart = $selectedWeekStart ?? null;
    $weekTerpilih = $selectedWeekStart ? $agendaWeeks->firstWhere('start', $selectedWeekStart) : null;
    $labelPeriode = $weekTerpilih['label'] ?? ($selectedDate ? $formatTanggal($selectedDate) : null);

    $testingCompanies = $testingCompanies ?? collect();
    $selectedPtId = $selectedPtId ?? null;
    $perPage = $perPage ?? 5;

    $totalOrder = $totalOrder ?? 0;
@endphp

@section('content')
    {{-- KARTU TABEL --}}
    <div class="sp-card">
        <div class="sp-head">
            <div>
                <div class="sp-head-title">
                    Agenda Meeting
                    <span class="sp-head-count">{{ $totalOrder }}</span>
                </div>

                <p class="text-[11px] text-slate-500 mt-0.5">
                    @if ($labelPeriode)
                        Agenda {{ $labelPeriode }}
                        @if ($meeting?->programmer)
                            &middot; {{ $meeting->programmer->name }}
                        @endif
                        @if ($meeting)
                            &middot; {{ $formatTanggal($selectedDate) }}
                            &middot; Total {{ $totalOrder }} order
                        @endif
                    @elseif ($agendaWeeks->isEmpty())
                        Belum ada agenda meeting yang dibuat.
                    @else
                        Pilih minggu agenda dan programmer untuk menampilkan order.
                    @endif
                </p>
            </div>

            <div class="flex items-center gap-2.5">
                @if ($agendaWeeks->isNotEmpty())
                    <label class="sp-show" style="font-size:12px;color:#475569;">
                        Show
                        <select name="show" form="filter-agenda" class="sp-select"
                            onchange="document.getElementById('filter-agenda').submit()">
                            @foreach ([5, 10, 15, 25, 50, 100] as $opsi)
                                <option value="{{ $opsi }}" @selected((int) $perPage === $opsi)>
                                    {{ $opsi }}
                                </option>
                            @endforeach
                        </select>
                        data
                    </label>
                @endif

                @if ($createRoute)
                    <a href="{{ route($createRoute) }}" class="sp-newbtn">
                        <span class="text-sm leading-none">+</span>
                        Buat Agenda Baru
                    </a>
                @endif
            </div>
        </div>

        {{-- FILTER: tanggal agenda dan programmer, posisi seperti filter di tabel Bug --}}
        @if ($agendaWeeks->isNotEmpty())
            <form id="filter-agenda" method="GET" action="{{ url()->current() }}" class="sp-filter">
                <span class="text-[12px] font-semibold text-slate-500">Tanggal agenda</span>

                <select id="minggu" name="minggu" class="sp-select" style="min-width: 220px"
                    onchange="this.form.submit()">
                    @foreach ($agendaWeeks as $minggu)
                        <option value="{{ $minggu['start'] }}" @selected($minggu['start'] === $selectedWeekStart)>
                            {{ $minggu['label'] }}
                        </option>
                    @endforeach
                </select>

                @if ($programmers->isNotEmpty())
                    <span class="text-[12px] font-semibold text-slate-500">Programmer</span>

                    <select id="programmer" name="programmer" class="sp-select" style="min-width: 220px"
                        onchange="this.form.submit()">
                        @foreach ($programmers as $programmer)
                            <option value="{{ $programmer->id }}" @selected($programmer->id === $selectedProgrammerId)>
                                {{ $programmer->name }}
                            </option>
                        @endforeach
                    </select>
                @endif

                {{-- PILIH PT: filter order berdasarkan perusahaan --}}
                @if ($testingCompanies->isNotEmpty())
                    <span class="text-[12px] font-semibold text-slate-500">Pilih PT</span>

                    <select id="pt" name="pt" class="sp-select" style="min-width: 220px"
                        onchange="this.form.submit()">
                        <option value="">Semua PT</option>

                        @foreach ($testingCompanies as $testingCompany)
                            <option value="{{ $testingCompany->id }}" @selected($testingCompany->id === $selectedPtId)>
                                {{ $testingCompany->nama_pt }} ({{ strtoupper($testingCompany->singkatan) }})
                            </option>
                        @endforeach
                    </select>
                @endif
            </form>
        @endif

        @if ($meeting && $totalOrder > 0)
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1180px] text-left">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            @foreach (['No Order', 'PT', 'Modul', 'Feature', 'Level', 'Priority', 'Programmer', 'Status Order', 'Status Meeting', 'Start Date', 'Target End', 'Act End', 'Aksi'] as $heading)
                                <th class="whitespace-nowrap px-2.5 py-2.5 text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                    {{ $heading }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach ($orders as $order)
                            @php
                                // Status manual (Bug / Qc Reject / On Qc) menang,
                                // sisanya dihitung otomatis dari tanggal.
                                $pivotStatus = $order->pivot->effectiveStatus($order->status);

                                $rowClass = match ($pivotStatus) {
                                    'on_progress' => 'sp-row-on-progress',
                                    'done' => 'sp-row-disetujui',
                                    'bug' => 'sp-row-bug',
                                    'overdue' => 'sp-row-overdue',
                                    'qc_reject' => 'sp-row-qc-reject',
                                    'on_qc' => 'sp-row-on-qc',
                                    default => 'sp-row-belum',
                                };
                            @endphp

                            <tr class="hover:bg-slate-50 transition-colors {{ $rowClass }}">
                                <td class="whitespace-nowrap px-2.5 py-2 text-[11px] font-semibold text-blue-700">
                                    {{ $order->no_order }}
                                </td>

                                <td class="whitespace-nowrap px-2.5 py-2 text-[11px] text-slate-700">
                                    {{ $order->testingCompany->singkatan ?? '-' }}
                                </td>

                                <td class="px-2.5 py-2 text-[11px] text-slate-700">
                                    <span class="block max-w-[150px] truncate" title="{{ $order->modul }}">{{ $order->modul }}</span>
                                </td>

                                <td class="px-2.5 py-2 text-[11px] text-slate-700">
                                    <span class="block max-w-[180px] truncate" title="{{ $order->feature }}">{{ $order->feature }}</span>
                                </td>

                                <td class="whitespace-nowrap px-2.5 py-2">
                                    <span class="inline-flex rounded-md bg-slate-100 px-1.5 py-1 text-[10px] font-semibold leading-none text-slate-600">
                                        {{ $order->level }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-2.5 py-2">
                                    <span class="inline-flex rounded-md bg-amber-100 px-1.5 py-1 text-[10px] font-semibold leading-none text-amber-700">
                                        {{ $order->priority }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-2.5 py-2 text-[11px] text-slate-700">
                                    {{ $order->programmer->name ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-2.5 py-2">
                                    <span
                                        class="inline-flex whitespace-nowrap rounded-full px-1.5 py-1 text-[10px] font-semibold leading-none {{ $order->statusBadgeClass() }}">
                                        {{ $order->statusLabel() }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-2.5 py-2">
                                    <span
                                        class="inline-flex whitespace-nowrap rounded-full px-1.5 py-1 text-[10px] font-semibold leading-none {{ \App\Models\Order::weeklyStatusBadgeClassFor($pivotStatus) }}">
                                        {{ \App\Models\Order::weeklyStatusLabelFor($pivotStatus) }}
                                    </span>
                                </td>

                                {{-- TANGGAL PENGERJAAN: diisi PM, programmer hanya melihat. --}}
                                <td class="w-[116px] px-2.5 py-2">
                                    @if ($canUpdateStatus && $statusRoute && $meeting)
                                        <form id="tanggal-{{ $order->id }}" method="POST"
                                            action="{{ route($statusRoute, [$meeting, $order]) }}" class="m-0">
                                            @csrf
                                        </form>

                                        <input type="date" form="tanggal-{{ $order->id }}" name="start_date"
                                            value="{{ $order->pivot->start_date?->format('Y-m-d') }}"
                                            aria-label="Start date {{ $order->no_order }}"
                                            class="block w-full rounded-md border border-slate-300 px-1.5 py-1 text-[10.5px] text-slate-700 focus:border-blue-500 focus:ring-blue-500">
                                    @else
                                        <span class="whitespace-nowrap text-[11px] text-slate-700">
                                            {{ $order->pivot->start_date?->format('d/m/Y') ?? '-' }}
                                        </span>
                                    @endif
                                </td>

                                <td class="w-[116px] px-2.5 py-2">
                                    @if ($canUpdateStatus && $statusRoute && $meeting)
                                        <input type="date" form="tanggal-{{ $order->id }}" name="target_end"
                                            value="{{ $order->pivot->target_end?->format('Y-m-d') }}"
                                            aria-label="Target end {{ $order->no_order }}"
                                            class="block w-full rounded-md border border-slate-300 px-1.5 py-1 text-[10.5px] text-slate-700 focus:border-blue-500 focus:ring-blue-500">
                                    @else
                                        <span class="whitespace-nowrap text-[11px] text-slate-700">
                                            {{ $order->pivot->target_end?->format('d/m/Y') ?? '-' }}
                                        </span>
                                    @endif
                                </td>

                                <td class="w-[116px] px-2.5 py-2">
                                    @if ($canUpdateStatus && $statusRoute && $meeting)
                                        <input type="date" form="tanggal-{{ $order->id }}" name="actual_end"
                                            value="{{ $order->pivot->actual_end?->format('Y-m-d') }}"
                                            aria-label="Act end {{ $order->no_order }}"
                                            class="block w-full rounded-md border border-slate-300 px-1.5 py-1 text-[10.5px] text-slate-700 focus:border-blue-500 focus:ring-blue-500">
                                    @else
                                        <span class="whitespace-nowrap text-[11px] text-slate-700">
                                            {{ $order->pivot->actual_end?->format('d/m/Y') ?? '-' }}
                                        </span>
                                    @endif
                                </td>

                                <td class="w-px whitespace-nowrap px-2.5 py-2">
                                    @php
                                        $detailRoute = auth()->user()->role === 'programmer'
                                            ? 'programmer.orders.show'
                                            : 'pembimbing.orders.show';
                                    @endphp

                                    <div class="flex items-center gap-1.5 whitespace-nowrap">
                                        <a href="{{ route($detailRoute, $order) }}" title="Detail order"
                                            aria-label="Detail order"
                                            class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-slate-200 text-slate-500 transition hover:bg-blue-50 hover:text-blue-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                        </a>

                                        @if ($canUpdateStatus && $statusRoute && $meeting)
                                            <select name="status" form="tanggal-{{ $order->id }}"
                                                class="rounded-md border border-slate-300 px-1.5 py-1 text-[10.5px] text-slate-700 focus:border-blue-500 focus:ring-blue-500"
                                                style="width: 116px" aria-label="Ubah status weekly meeting">
                                                <option value="" disabled
                                                    @selected(! array_key_exists($pivotStatus, \App\Models\Order::weeklyStatusOptions()))>
                                                    Pilih Status
                                                </option>

                                                @foreach (\App\Models\Order::weeklyStatusOptions() as $value => $label)
                                                    <option value="{{ $value }}" @selected($pivotStatus === $value)>
                                                        {{ $label }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            {{-- Satu tombol menyimpan status dan ketiga tanggal sekaligus. --}}
                                            <button type="submit" form="tanggal-{{ $order->id }}"
                                                title="Simpan status, start date, target end, dan act end"
                                                class="inline-flex h-7 shrink-0 items-center justify-center rounded-lg bg-blue-600 px-2 text-[10px] font-semibold text-white transition hover:bg-blue-700">
                                                Simpan
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-compact-pager :paginator="$orders" noun="order" />

            @else
            <div class="px-5 py-10 text-center">
                <h4 class="text-sm font-bold text-slate-700">
                    @if (! $meeting && $agendaDates->isEmpty())
                        Belum ada agenda meeting
                    @elseif (! $meeting)
                        Agenda belum dibuat
                    @else
                        Belum ada order di agenda ini
                    @endif
                </h4>

                <p class="text-[11px] text-slate-400 mt-1">
                    @if (! $meeting && $agendaDates->isEmpty())
                        @if ($createRoute)
                            Buat agenda baru untuk tanggal dan programmer tertentu agar order ongoing bisa dibahas.
                        @else
                            PM belum membuat agenda meeting untukmu.
                        @endif
                    @elseif (! $meeting)
                        Belum ada agenda pada {{ $labelPeriode ?? '-' }}@if ($programmerTerpilih) untuk {{ $programmerTerpilih->name }}@endif.
                        @if ($createRoute)
                            Klik tombol Buat Agenda Baru untuk membuatnya.
                        @endif
                    @else
                        Order ongoing milik programmer ini akan otomatis masuk ke agenda.
                    @endif
                </p>

                @if ($createRoute && ! $meeting)
                    <a href="{{ route($createRoute) }}"
                        class="mt-3 inline-flex items-center justify-center gap-1.5 rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-blue-700 transition">
                        <span class="text-sm leading-none">+</span>
                        Buat Agenda Baru
                    </a>
                @endif
            </div>
        @endif
    </div>

@endsection
