@extends('layouts.workflow')

@section('title', 'Dashboard Programmer')

@php $active = 'dashboard'; @endphp

@push('styles')
    <x-stat-card-styles />
@endpush

@section('content')

    {{-- =================================================
         WELCOME BANNER
    ================================================== --}}
    <div
        class="relative overflow-hidden mb-6 rounded-2xl bg-gradient-to-br from-[#0d2b57] via-[#12408c] to-[#1a56b8] px-5 sm:px-6 py-4 sm:py-5 text-white shadow-lg shadow-blue-900/15">

        <span class="pointer-events-none absolute -right-10 -top-16 w-56 h-56 rounded-full bg-white/10"></span>
        <span class="pointer-events-none absolute right-16 bottom-[-60px] w-40 h-40 rounded-full bg-white/5"></span>

        <div class="relative z-10">

            <p class="text-sm text-blue-200 mb-2">Dashboard Programmer</p>

            <h1 class="text-lg sm:text-xl font-bold">
                Selamat datang, {{ auth()->user()->name }} 👋
            </h1>

            <p class="text-sm text-blue-100/80 mt-1 max-w-lg">
                Pantau order yang di-assign dan progres pengerjaan kamu melalui dashboard ini.
            </p>

            <div class="mt-3 inline-flex items-center px-3 py-1.5 rounded-full bg-white/10 border border-white/15 text-xs text-white">
                {{ auth()->user()->roleLabel() }}
            </div>

        </div>

    </div>

    {{-- =================================================
         STATISTIK
    ================================================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4 mb-6">

        {{-- CARD 1: TOTAL ORDER --}}
        <div class="stat-card group relative overflow-hidden bg-white border border-slate-200 rounded-2xl px-3 py-3 shadow-sm"
            style="--pulse-color: 59, 130, 246;">

            <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-500 to-blue-400"></span>

            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[13px] leading-tight font-medium text-slate-500">Total Order</p>
                    <p class="stat-card-number text-2xl font-bold text-slate-900 mt-1">{{ $totalOrder }}</p>
                    <p class="text-[11px] leading-tight text-slate-400 mt-1">Semua order</p>
                </div>

                <div class="stat-icon-pulse w-8 h-8 rounded-lg flex-shrink-0 bg-gradient-to-br from-blue-500 to-blue-600 text-white shadow-md shadow-blue-500/25 flex items-center justify-center"
                    style="--pulse-color: 59, 130, 246;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                        <rect x="9" y="3" width="6" height="4" rx="1" />
                        <path stroke-linecap="round" d="M9 12h6M9 16h4" />
                    </svg>
                </div>
            </div>

        </div>

        {{-- CARD 2: ONGOING --}}
        <div class="stat-card group relative overflow-hidden bg-white border border-slate-200 rounded-2xl px-3 py-3 shadow-sm"
            style="--pulse-color: 245, 158, 11;">

            <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-amber-500 to-amber-400"></span>

            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[13px] leading-tight font-medium text-slate-500">Ongoing</p>
                    <p class="stat-card-number text-2xl font-bold text-slate-900 mt-1">{{ $totalOngoing }}</p>
                    <p class="text-[11px] leading-tight text-slate-400 mt-1">Belum dikerjakan</p>
                </div>

                <div class="stat-icon-pulse w-8 h-8 rounded-lg flex-shrink-0 bg-gradient-to-br from-amber-500 to-amber-600 text-white shadow-md shadow-amber-500/25 flex items-center justify-center"
                    style="--pulse-color: 245, 158, 11;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                    </svg>
                </div>
            </div>

        </div>

        {{-- CARD 3: DONE COMMIT & PUSH --}}
        <div class="stat-card group relative overflow-hidden bg-white border border-slate-200 rounded-2xl px-3 py-3 shadow-sm"
            style="--pulse-color: 99, 102, 241;">

            <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-indigo-500 to-indigo-400"></span>

            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[13px] leading-tight font-medium text-slate-500">Done Commit &amp; Push</p>
                    <p class="stat-card-number text-2xl font-bold text-slate-900 mt-1">{{ $totalCommit }}</p>
                    <p class="text-[11px] leading-tight text-slate-400 mt-1">Sudah commit &amp; push</p>
                </div>

                <div class="stat-icon-pulse w-8 h-8 rounded-lg flex-shrink-0 bg-gradient-to-br from-indigo-500 to-indigo-600 text-white shadow-md shadow-indigo-500/25 flex items-center justify-center"
                    style="--pulse-color: 99, 102, 241;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6 3v12M18 9a3 3 0 100-6 3 3 0 000 6zM6 21a3 3 0 100-6 3 3 0 000 6z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 9a9 9 0 01-9 9" />
                    </svg>
                </div>
            </div>

        </div>

        {{-- CARD 4: DONE – TO DEV --}}
        <div class="stat-card group relative overflow-hidden bg-white border border-slate-200 rounded-2xl px-3 py-3 shadow-sm"
            style="--pulse-color: 59, 130, 246;">

            <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-500 to-blue-400"></span>

            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[13px] leading-tight font-medium text-slate-500">Done – To Dev</p>
                    <p class="stat-card-number text-2xl font-bold text-slate-900 mt-1">{{ $totalDev }}</p>
                    <p class="text-[11px] leading-tight text-slate-400 mt-1">Selesai di server dev</p>
                </div>

                <div class="stat-icon-pulse w-8 h-8 rounded-lg flex-shrink-0 bg-gradient-to-br from-blue-500 to-blue-600 text-white shadow-md shadow-blue-500/25 flex items-center justify-center"
                    style="--pulse-color: 59, 130, 246;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l-3 3 3 3M16 9l3 3-3 3" />
                        <path stroke-linecap="round" d="M13 5l-2 14" />
                    </svg>
                </div>
            </div>

        </div>

        {{-- CARD 5: DONE – TO LIVE --}}
        <div class="stat-card group relative overflow-hidden bg-white border border-slate-200 rounded-2xl px-3 py-3 shadow-sm"
            style="--pulse-color: 16, 185, 129;">

            <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-emerald-500 to-emerald-400"></span>

            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[13px] leading-tight font-medium text-slate-500">Done – To Live</p>
                    <p class="stat-card-number text-2xl font-bold text-slate-900 mt-1">{{ $totalLive }}</p>
                    <p class="text-[11px] leading-tight text-slate-400 mt-1">Sudah naik ke production</p>
                </div>

                <div class="stat-icon-pulse w-8 h-8 rounded-lg flex-shrink-0 bg-gradient-to-br from-emerald-500 to-emerald-600 text-white shadow-md shadow-emerald-500/25 flex items-center justify-center"
                    style="--pulse-color: 16, 185, 129;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 12h18M12 3c2.5 2.5 3.7 5.7 3.7 9S14.5 18.5 12 21c-2.5-2.5-3.7-5.7-3.7-9S9.5 5.5 12 3z" />
                    </svg>
                </div>
            </div>

        </div>

    </div>

    {{-- =================================================
         KONTEN
    ================================================== --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-5">

        {{-- DEADLINE TERDEKAT --}}
        <div class="xl:col-span-2 bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between gap-2">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Deadline Terdekat</h3>
                    <p class="text-xs text-slate-500 mt-1">Order yang belum selesai.</p>
                </div>

                <a href="{{ route('programmer.orders.index') }}"
                    class="inline-flex items-center gap-1 text-sm font-semibold text-blue-600 hover:text-blue-700 hover:gap-2 transition-all">
                    Lihat Semua

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>

            <div class="p-5">

                @if ($deadlineTerdekat->count() > 0)

                    <div class="space-y-3">
                        @foreach ($deadlineTerdekat as $order)
                            <a href="{{ route('programmer.orders.show', $order) }}"
                                class="flex items-center justify-between gap-4 p-4 rounded-xl border border-slate-200 hover:border-blue-200 hover:bg-blue-50/40 focus:outline-none focus:ring-2 focus:ring-blue-200 transition">

                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-blue-700">{{ $order->no_order }}</p>
                                    <p class="text-sm text-slate-600 mt-1 truncate">
                                        {{ $order->modul }} &middot; {{ $order->feature }}
                                    </p>
                                </div>

                                <div class="text-right flex-shrink-0">
                                    <p class="text-sm font-semibold text-slate-700">
                                        {{ $order->deadline?->format('d/m/Y') }}
                                    </p>

                                    <span
                                        class="inline-flex mt-1 px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $order->statusBadgeClass() }}">
                                        {{ $order->statusLabel() }}
                                    </span>
                                </div>

                            </a>
                        @endforeach
                    </div>

                @else

                    <div class="py-10 text-center">
                        <div
                            class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-blue-50 to-slate-100 flex items-center justify-center text-blue-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                                <rect x="9" y="3" width="6" height="4" rx="1" />
                                <path stroke-linecap="round" d="M9 12h6M9 16h4" />
                            </svg>
                        </div>

                        <h4 class="mt-4 font-semibold text-slate-700">Belum ada deadline order</h4>

                        <p class="text-sm text-slate-500 mt-1">
                            Order dengan deadline akan muncul di sini.
                        </p>
                    </div>

                @endif

            </div>

        </div>

        {{-- WEEKLY MEETING --}}
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">

            <div class="px-5 py-4 border-b border-slate-200">
                <h3 class="text-base font-bold text-slate-900">Weekly Meeting</h3>
                <p class="text-xs text-slate-500 mt-1">Order kamu pada meeting minggu ini.</p>
            </div>

            <div class="p-5">

                <p class="text-3xl font-bold text-indigo-600">{{ $meetingOrders }}</p>

                <p class="text-sm text-slate-500 mt-2">
                    Order kamu pada weekly meeting minggu ini.
                </p>

                <a href="{{ route('programmer.weekly.index') }}"
                    class="inline-flex items-center justify-center gap-2 mt-4 px-4 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold shadow-md shadow-indigo-500/25 hover:bg-indigo-700 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                    Lihat Weekly Meeting

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </a>

            </div>

        </div>

    </div>

    <x-stat-card-effects />

@endsection
