@extends('layouts.workflow')

@section('title', 'Weekly Meeting')

@php $active = 'weekly'; @endphp

@section('content')
    <div
        class="relative overflow-hidden mb-3 rounded-2xl bg-gradient-to-br from-[#0d2b57] via-[#12408c] to-[#1a56b8] px-5 sm:px-6 py-4 sm:py-5 text-white shadow-lg shadow-blue-900/15">

        <span class="pointer-events-none absolute -right-10 -top-16 w-56 h-56 rounded-full bg-white/10"></span>
        <span class="pointer-events-none absolute right-16 bottom-[-60px] w-40 h-40 rounded-full bg-white/5"></span>

        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

            <div>
                <div
                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/10 text-xs font-medium mb-2">
                    <span class="w-2 h-2 bg-emerald-400 rounded-full"></span>
                    Agenda Mingguan
                </div>

                <h1 class="text-lg sm:text-xl font-bold">Weekly Meeting</h1>

                <p class="text-sm text-blue-100/80 mt-1 max-w-lg">
                    Pekan {{ $meeting->week_start->format('d/m/Y') }} - {{ $meeting->week_end->format('d/m/Y') }}
                </p>
            </div>

            @if ($refreshRoute)
                <form action="{{ $refreshRoute }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-white px-3.5 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-50 transition">
                        Tarik Order Ongoing
                    </button>
                </form>
            @endif

        </div>
    </div>

    <div class="mb-4 rounded-xl border border-indigo-200 bg-indigo-50 px-4 py-3 text-xs text-indigo-800">
        Order dengan status <strong>Ongoing</strong> otomatis ditarik ke weekly meeting minggu ini
        dengan status awal <strong>Belum Dibahas</strong>. Status akan ter-reset otomatis pada
        minggu baru, lalu berubah menjadi <strong>Sudah Dibahas</strong> atau
        <strong>Perlu Tindak Lanjut</strong> sesuai hasil meeting.
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between gap-2">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Agenda Meeting</h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Total {{ $meeting->orders->count() }} order</p>
            </div>
        </div>

        @if ($meeting->orders->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1000px] text-left">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            @foreach (['No Order', 'PT', 'Modul', 'Feature', 'Level', 'Priority', 'Programmer', 'Status Order', 'Status Meeting', 'Aksi'] as $heading)
                                <th class="px-3 py-2.5 text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                    {{ $heading }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach ($meeting->orders as $order)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-3 py-2.5 text-[11px] font-semibold text-blue-700 whitespace-nowrap">
                                    {{ $order->no_order }}
                                </td>

                                <td class="px-3 py-2.5 text-[11px] text-slate-700">
                                    {{ $order->testingCompany->singkatan ?? '-' }}
                                </td>

                                <td class="px-3 py-2.5 text-[11px] text-slate-700">{{ $order->modul }}</td>
                                <td class="px-3 py-2.5 text-[11px] text-slate-700">{{ $order->feature }}</td>

                                <td class="px-3 py-2.5">
                                    <span class="inline-flex px-2 py-1 rounded-full bg-slate-100 text-slate-600 text-[10px] font-semibold">
                                        {{ $order->level }}
                                    </span>
                                </td>

                                <td class="px-3 py-2.5">
                                    <span class="inline-flex px-2 py-1 rounded-full bg-amber-100 text-amber-700 text-[10px] font-semibold">
                                        {{ $order->priority }}
                                    </span>
                                </td>

                                <td class="px-3 py-2.5 text-[11px] text-slate-700">
                                    {{ $order->programmer->name ?? '-' }}
                                </td>

                                <td class="px-3 py-2.5">
                                    <span
                                        class="inline-flex whitespace-nowrap px-2 py-1 rounded-full text-[10px] font-semibold {{ $order->statusBadgeClass() }}">
                                        {{ $order->statusLabel() }}
                                    </span>
                                </td>

                                <td class="px-3 py-2.5">
                                    @php
                                        $meetingStatusLabel = match ($order->pivot->status) {
                                            \App\Models\Order::WEEKLY_DISCUSSED => 'Sudah Dibahas',
                                            \App\Models\Order::WEEKLY_FOLLOW_UP => 'Perlu Tindak Lanjut',
                                            default => 'Belum Dibahas',
                                        };

                                        $meetingStatusClass = match ($order->pivot->status) {
                                            \App\Models\Order::WEEKLY_DISCUSSED => 'bg-teal-100 text-teal-700',
                                            \App\Models\Order::WEEKLY_FOLLOW_UP => 'bg-amber-100 text-amber-700',
                                            default => 'bg-indigo-100 text-indigo-700',
                                        };
                                    @endphp

                                    <span
                                        class="inline-flex whitespace-nowrap px-2 py-1 rounded-full text-[10px] font-semibold {{ $meetingStatusClass }}">
                                        {{ $meetingStatusLabel }}
                                    </span>
                                </td>

                                <td class="px-3 py-2.5">
                                    <div class="flex items-center gap-1.5">
                                        @php
                                            $detailRoute = auth()->user()->role === 'programmer'
                                                ? 'programmer.orders.show'
                                                : 'pembimbing.orders.show';
                                        @endphp

                                        <a href="{{ route($detailRoute, $order) }}"
                                            class="px-2.5 py-1.5 rounded-lg border border-slate-200 text-blue-600 text-[10px] font-semibold hover:bg-blue-50">
                                            Detail
                                        </a>

                                        @if ($canMarkDiscussed && $order->pivot->status !== \App\Models\Order::WEEKLY_DISCUSSED)
                                            <form action="{{ route($markRoute, [$meeting, $order]) }}" method="POST">
                                                @csrf
                                                <button type="submit"
                                                    class="px-2.5 py-1.5 rounded-lg bg-teal-600 text-white text-[10px] font-semibold hover:bg-teal-700">
                                                    Tandai Dibahas
                                                </button>
                                            </form>
                                        @endif

                                        @if ($canMarkDiscussed && $followUpRoute && $order->pivot->status !== \App\Models\Order::WEEKLY_FOLLOW_UP)
                                            <form action="{{ route($followUpRoute, [$meeting, $order]) }}" method="POST">
                                                @csrf
                                                <button type="submit"
                                                    class="px-2.5 py-1.5 rounded-lg bg-amber-500 text-white text-[10px] font-semibold hover:bg-amber-600">
                                                    Tindak Lanjut
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="px-5 py-10 text-center">
                <h4 class="text-sm font-bold text-slate-700">Belum ada order di meeting ini</h4>
                <p class="text-[11px] text-slate-400 mt-1">
                    Order ongoing akan otomatis ditarik ke weekly meeting.
                </p>
            </div>
        @endif
    </div>

    @if ($history->isNotEmpty())
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm mt-4 overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900">Riwayat Weekly Meeting</h3>
            </div>

            <ul class="divide-y divide-slate-100">
                @foreach ($history as $item)
                    <li class="px-4 py-2.5 flex items-center justify-between gap-2 text-sm">
                        <span class="text-slate-700">
                            {{ $item->week_start->format('d/m/Y') }} - {{ $item->week_end->format('d/m/Y') }}
                        </span>
                        <span class="text-[11px] text-slate-500">{{ $item->orders_count }} order</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
@endsection
