@extends('layouts.workflow')

@section('title', 'Detail Order')

@php
    $active = 'orders';
    $statusRoute = $statusRoute ?? null;
    // PM membuka kembali order lewat form buat order yang sudah terisi.
    $reopenRoute = $reopenRoute ?? null;
    // Programmer hanya punya satu aksi selesai: Done Commit & Push.
    $singleDoneAction = $singleDoneAction ?? false;
@endphp

@push('styles')
    <x-bug-request-styles />

    <style>
        .order-tab {
            position: relative;
            color: #64748b;
            transition: color .15s ease, background-color .15s ease;
        }

        .order-tab:hover {
            color: #0f172a;
            background-color: #f8fafc;
        }

        .order-tab[aria-selected="true"] {
            color: #1d4ed8;
            background-color: #eff6ff;
        }

        .order-tab[aria-selected="true"]::after {
            content: "";
            position: absolute;
            left: .75rem;
            right: .75rem;
            bottom: -1px;
            height: 2px;
            border-radius: 9999px;
            background-color: #2563eb;
        }

        .order-tab-count {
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

        .order-tab[aria-selected="true"] .order-tab-count {
            background-color: #dbeafe;
            color: #1d4ed8;
        }

        .forum-scroll {
            max-height: clamp(20rem, 58vh, 44rem);
            min-height: 0;
        }

        .order-forum-title {
            font-size: 1.0625rem;
            line-height: 1.5rem;
        }

        .order-forum-desc {
            font-size: 0.8125rem;
            line-height: 1.2rem;
        }

        .order-forum-avatar {
            width: 2.5rem;
            height: 2.5rem;
            font-size: 0.875rem;
        }

        .order-forum-name {
            font-size: 0.875rem;
        }

        .order-forum-meta {
            font-size: 0.75rem;
        }

        .order-forum-bubble {
            padding: 0.75rem 1rem;
            border-radius: 0.875rem;
        }

        .order-forum-body {
            font-size: 0.875rem;
            line-height: 1.6;
        }

        .order-forum-empty {
            font-size: 0.875rem;
        }

        .order-forum-input {
            font-size: 0.875rem;
            line-height: 1.55;
            padding: 0.625rem 0.75rem;
        }

        .order-forum-submit {
            font-size: 0.8125rem;
            padding: 0.625rem 1.125rem;
        }
    </style>
@endpush

@section('content')
    <div class="max-w-5xl mx-auto space-y-4">
        <div>
            <a href="{{ $backRoute }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800">
                &larr; {{ $backLabel ?? 'Kembali' }}
            </a>

            <div class="mt-2 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h1 class="text-xl font-bold text-slate-900">{{ $order->no_order }}</h1>
                        <span
                            class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-semibold {{ $order->statusBadgeClass() }}">
                            {{ $order->statusLabel() }}
                        </span>
                        <span
                            class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-semibold {{ $order->weeklyStatusBadgeClass() }}">
                            {{ $order->weeklyStatusLabel() }}
                        </span>
                    </div>

                    <p class="text-sm text-slate-500 mt-1">
                        {{ $order->testingCompany->nama_pt ?? '-' }}
                        ({{ strtoupper($order->testingCompany->singkatan ?? '-') }})
                    </p>
                </div>

                @if ($editRoute)
                    <a href="{{ $editRoute }}"
                        class="inline-flex items-center justify-center rounded-lg border border-amber-300 bg-amber-50 px-3.5 py-2 text-xs font-semibold text-amber-700 hover:bg-amber-100">
                        Edit Order
                    </a>
                @endif
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            {{-- NAVIGASI TAB --}}
            <div class="border-b border-slate-200 overflow-x-auto">
                <nav class="flex min-w-max items-stretch gap-1 px-2 sm:px-3" role="tablist"
                    aria-label="Bagian detail order">
                    <button type="button" role="tab" aria-selected="true" data-order-tab="informasi"
                        class="order-tab inline-flex items-center gap-1.5 rounded-t-lg px-3 py-2.5 text-xs font-semibold">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" d="M12 11v5M12 8h.01" />
                        </svg>
                        <span>Informasi</span>
                    </button>

                    <button type="button" role="tab" aria-selected="false" data-order-tab="riwayat"
                        class="order-tab inline-flex items-center gap-1.5 rounded-t-lg px-3 py-2.5 text-xs font-semibold">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" d="M12 7v5l3 2" />
                        </svg>
                        <span>Riwayat</span>
                    </button>

                    <button type="button" role="tab" aria-selected="false" data-order-tab="progress"
                        class="order-tab inline-flex items-center gap-1.5 rounded-t-lg px-3 py-2.5 text-xs font-semibold">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 17l5-6 4 3 7-8" />
                            <path stroke-linecap="round" d="M20 6h-4m4 0v4" />
                        </svg>
                        <span>Progress</span>
                        <span class="order-tab-count">{{ $order->progressLogs->count() }}</span>
                    </button>

                    <button type="button" role="tab" aria-selected="false" data-order-tab="weekly"
                        class="order-tab inline-flex items-center gap-1.5 rounded-t-lg px-3 py-2.5 text-xs font-semibold">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="16" rx="2" />
                            <path stroke-linecap="round" d="M8 3v4M16 3v4M3 10h18" />
                        </svg>
                        <span>Weekly</span>
                        <span class="order-tab-count">{{ $order->histories->filter(fn ($history) => $history->isVisibleInHistory())->count() }}</span>
                    </button>

                    <button type="button" role="tab" aria-selected="false" data-order-tab="forum"
                        class="order-tab inline-flex items-center gap-1.5 rounded-t-lg px-3 py-2.5 text-xs font-semibold">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 12a8 8 0 0 1-8 8H8l-4 3v-6a8 8 0 0 1 8-8h1a8 8 0 0 1 8 3z" />
                        </svg>
                        <span>Forum</span>
                        <span class="order-tab-count">{{ $order->comments->count() }}</span>
                    </button>
                </nav>
            </div>

            {{-- PANEL: INFORMASI --}}
            <section data-order-panel="informasi" role="tabpanel" class="px-4 py-4 sm:px-5">
            <dl class="grid grid-cols-1 sm:grid-cols-3 gap-x-4 gap-y-3 text-sm">
                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Modul</dt>
                    <dd class="text-slate-700 mt-0.5">{{ $order->modul }}</dd>
                </div>

                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Feature</dt>
                    <dd class="text-slate-700 mt-0.5">{{ $order->feature }}</dd>
                </div>

                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Level / Priority</dt>
                    <dd class="text-slate-700 mt-0.5">{{ $order->level }} / {{ $order->priority }}</dd>
                </div>

                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Programmer</dt>
                    <dd class="text-slate-700 mt-0.5">
                        {{ $order->programmer->name ?? 'Belum di-assign' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Deadline</dt>
                    <dd class="text-slate-700 mt-0.5">{{ $order->deadline?->format('d/m/Y') ?? '-' }}</dd>
                </div>

                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Dibuat Oleh</dt>
                    <dd class="text-slate-700 mt-0.5">{{ $order->creator->name ?? '-' }}</dd>
                </div>

                @if ($order->project)
                    @php
                        $projectDetailRoute = match (auth()->user()?->role) {
                            'siswa' => 'siswa.projects.show',
                            'pembimbing', 'admin' => 'pembimbing.projects.show',
                            default => null,
                        };
                    @endphp

                    <div>
                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Project</dt>
                        <dd class="text-slate-700 mt-0.5">
                            @if ($projectDetailRoute)
                                <a href="{{ route($projectDetailRoute, $order->project) }}"
                                    class="text-blue-600 hover:text-blue-800">
                                    {{ $order->project->no_project }} &middot; {{ $order->project->nama_project }}
                                </a>
                            @else
                                {{ $order->project->no_project }} &middot; {{ $order->project->nama_project }}
                            @endif
                        </dd>
                    </div>
                @endif

                @if ($order->testing)
                    <div>
                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Tester</dt>
                        <dd class="text-slate-700 mt-0.5">{{ $order->testing->tester_name ?: '-' }}</dd>
                    </div>

                    <div>
                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Tanggal Temuan</dt>
                        <dd class="text-slate-700 mt-0.5">
                            {{ $order->testing->date_found?->format('d/m/Y') ?? '-' }}
                        </dd>
                    </div>
                @endif

                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Di-approve</dt>
                    <dd class="text-slate-700 mt-0.5">
                        {{ $order->approved_at?->format('d/m/Y H:i') ?? '-' }}
                    </dd>
                </div>
            </dl>

            <div class="mt-4">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400 mb-1">Penjelasan</p>
                <div class="rounded-lg bg-slate-50 border border-slate-100 px-3 py-2.5 text-sm text-slate-700 whitespace-pre-line">{{ $order->laporan_testing }}</div>
            </div>

            @if ($order->bukti)
                @php
                    // Catatan bukti order: penjelasan order dan komentar forum order ini.
                    $orderBuktiNotes = collect([
                        [
                            'label' => 'Penjelasan Order',
                            'meta' => $order->no_order,
                            'body' => $order->laporan_testing,
                        ],
                    ])->merge($order->comments->map(fn ($comment) => [
                        'label' => 'Komentar Forum',
                        'meta' => ($comment->user->name ?? 'Pengguna')
                            .' · '.($comment->user->roleLabel() ?? '-')
                            .' · '.$comment->created_at->format('d/m/Y H:i'),
                        'body' => $comment->body,
                    ]))->filter(fn ($note) => filled($note['body']))->values();
                @endphp

                <div class="mt-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400 mb-1">Bukti</p>

                    <button type="button"
                        data-evidence-url="{{ \App\Support\Evidence::url($order->bukti) }}"
                        data-evidence-title="Bukti Order {{ $order->no_order }}"
                        data-evidence-notes="{{ $orderBuktiNotes->toJson() }}"
                        class="js-view-evidence text-xs font-semibold text-blue-600 hover:text-blue-800">
                        Lihat Bukti
                    </button>
                </div>
            @endif

            {{-- BUKTI DARI TEMUAN TESTER --}}
            @if ($order->testing?->bukti)
                @php
                    // Catatan bukti tester: penjelasan temuan dan catatan PM untuk temuan ini.
                    $testingBuktiNotes = collect([
                        [
                            'label' => 'Penjelasan Temuan',
                            'meta' => $order->testing->tester_name ?: 'Tester',
                            'body' => $order->testing->laporan_testing,
                        ],
                    ])->merge($order->testing->comments->map(fn ($comment) => [
                        'label' => 'Catatan PM',
                        'meta' => ($comment->user->name ?? 'Pengguna')
                            .' · '.$comment->created_at->format('d/m/Y H:i'),
                        'body' => $comment->catatan,
                    ]))->filter(fn ($note) => filled($note['body']))->values();
                @endphp

                <div class="mt-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400 mb-1">Bukti Tester</p>

                    <button type="button"
                        data-evidence-url="{{ \App\Support\Evidence::url($order->testing->bukti) }}"
                        data-evidence-title="Bukti Tester {{ $order->no_order }}"
                        data-evidence-notes="{{ $testingBuktiNotes->toJson() }}"
                        class="js-view-evidence text-xs font-semibold text-blue-600 hover:text-blue-800">
                        Lihat Bukti
                    </button>
                </div>
            @endif
            </section>

            {{-- PANEL: RIWAYAT ORDER --}}
            @php
                $riwayatOrder = \App\Support\OrderTimeline::for($order);
            @endphp

            <section data-order-panel="riwayat" role="tabpanel" class="hidden">
            <div class="px-4 py-3 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-900">Tahapan Order</h3>
                <p class="text-[11px] text-slate-500 mt-0.5">
                    Ringkasan tahapan penting order: dibuat, dibahas, selesai, naik dev / live, bug kembali, dan perpindahan programmer.
                </p>
                <p class="text-[11px] text-slate-400 mt-0.5">
                    Hanya tahapan inti. Untuk daftar lengkap setiap perubahan, buka tab Weekly.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-px bg-slate-100">
                @foreach ($riwayatOrder as $baris)
                    @php
                        $isLast = $loop->last;
                        $adaDetail = ! empty($baris['info']);
                    @endphp

                    <button type="button"
                        @if ($adaDetail)
                            data-record-title="{{ $baris['label'] }}"
                            data-record-subtitle="{{ $baris['date']?->format('d/m/Y H:i') ?? 'Waktu tidak tercatat' }}"
                            data-record-badge="Riwayat Order"
                            data-record-body="{{ $baris['detail'] }}"
                            data-record-meta="{{ json_encode($baris['info']) }}"
                        @endif
                        class="flex w-full text-left items-start gap-2.5 px-4 py-3 {{ $isLast ? 'sm:col-span-2' : '' }} {{ $isLast && $baris['done'] ? 'bg-emerald-50/60' : 'bg-white' }} {{ $adaDetail ? 'js-view-record cursor-pointer hover:bg-slate-50/70' : 'cursor-default' }}">
                        <span
                            class="mt-0.5 inline-flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full ring-1 {{ $baris['done'] ? 'bg-emerald-50 text-emerald-600 ring-emerald-200' : 'bg-slate-50 text-slate-300 ring-slate-200' }}">
                            @if ($baris['done'])
                                <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-7.5 7.5a1 1 0 0 1-1.4 0L3.3 9.7a1 1 0 1 1 1.4-1.4l3.8 3.8 6.8-6.8a1 1 0 0 1 1.4 0Z" clip-rule="evenodd" />
                                </svg>
                            @else
                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                            @endif
                        </span>

                        <div class="min-w-0 flex-1">
                            <div class="flex items-baseline justify-between gap-2">
                                <p class="truncate text-xs font-semibold {{ $baris['done'] ? 'text-slate-800' : 'text-slate-500' }}">
                                    {{ $baris['label'] }}
                                </p>

                                <span class="flex-shrink-0 text-[11px] font-medium tabular-nums {{ $baris['done'] ? 'text-slate-600' : 'text-slate-400' }}">
                                    {{ $baris['date']?->format('d/m/Y') ?? '—' }}
                                </span>
                            </div>

                            <p class="mt-0.5 text-[11px] leading-snug text-slate-500">{{ $baris['detail'] }}</p>
                        </div>

                        @if ($adaDetail)
                            <svg class="mt-0.5 h-4 w-4 flex-shrink-0 text-slate-300" viewBox="0 0 20 20" fill="currentColor"
                                aria-hidden="true">
                                <path fill-rule="evenodd"
                                    d="M7.2 4.3a1 1 0 0 1 1.4 0l5 5a1 1 0 0 1 0 1.4l-5 5a1 1 0 0 1-1.4-1.4L11.6 10 7.2 5.7a1 1 0 0 1 0-1.4Z"
                                    clip-rule="evenodd" />
                            </svg>
                        @endif
                    </button>
                @endforeach
            </div>
            </section>

            {{-- PANEL: UPDATE PROGRESS --}}
            <section data-order-panel="progress" role="tabpanel" class="hidden">
            <div class="flex flex-wrap items-start justify-between gap-3 px-4 py-3 border-b border-slate-100">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Update Progress</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">
                        Riwayat perubahan status pengerjaan order. Terpisah dari forum diskusi.
                    </p>
                </div>

                @if ($statusRoute && ! $singleDoneAction && $order->weeklyStatusIsLocked())
                    <span
                        class="inline-flex items-center gap-1 rounded-lg bg-emerald-50 border border-emerald-200 px-2.5 py-1.5 text-[11px] font-semibold text-emerald-700">
                        Weekly meeting otomatis Done
                    </span>
                @elseif ($statusRoute && ! $singleDoneAction && $order->status !== \App\Models\Order::STATUS_ONGOING)
                    <form action="{{ $statusRoute }}" method="POST" class="flex items-center gap-2">
                        @csrf

                        @php
                            $manualWeeklyStatuses = \App\Models\Order::weeklyStatusOptions();
                            // Done mengikuti validasi agenda Weekly Meeting / aksi Done QC,
                            // jadi status lain saja yang dapat diubah manual di detail order.
                            unset($manualWeeklyStatuses[\App\Models\Order::WEEKLY_DONE]);
                        @endphp

                        <select name="weekly_status" id="weekly_status" aria-label="Status weekly meeting" required
                            class="w-36 rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs text-slate-700 focus:border-blue-500 focus:ring-blue-500">
                            <option value="" disabled @selected(! $order->weekly_meeting_status)>Pilih status</option>
                            @foreach ($manualWeeklyStatuses as $nilai => $label)
                                <option value="{{ $nilai }}" @selected($order->weekly_meeting_status === $nilai)>
                                    {{ $label }}
                                </option>
                            @endforeach
                            @if ($order->weekly_meeting_status === \App\Models\Order::WEEKLY_DONE)
                                <option value="{{ \App\Models\Order::WEEKLY_DONE }}" disabled selected>Done</option>
                            @endif
                        </select>

                        <button type="submit"
                            class="px-2.5 py-1.5 rounded-lg border border-slate-300 text-slate-600 text-xs font-semibold hover:bg-slate-50">
                            Simpan
                        </button>
                    </form>
                @endif
            </div>

            @if ($statusRoute && (! $singleDoneAction || $order->status === \App\Models\Order::STATUS_ONGOING))
                <form action="{{ $statusRoute }}" method="POST" enctype="multipart/form-data"
                    class="px-4 py-4 space-y-3">
                    @csrf

                    <textarea name="catatan" rows="2" placeholder="Catatan progress (opsional)"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500">{{ old('catatan') }}</textarea>

                    <div>
                        <label for="bukti" class="block text-[11px] font-semibold text-slate-600 mb-1">
                            Lampiran foto / video (opsional, maks. 20 MB)
                        </label>

                        <input type="file" id="bukti" name="bukti"
                            accept=".jpg,.jpeg,.png,.webp,.gif,.mp4,.webm,.mov"
                            class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>

                    <div class="flex flex-wrap gap-2">
                        @if ($singleDoneAction)
                            <button type="submit" name="status" value="commit"
                                class="px-3.5 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">
                                Done Commit &amp; Push
                            </button>
                        @else
                            @if ($order->status === \App\Models\Order::STATUS_ONGOING)
                                <button type="submit" name="status" value="ongoing"
                                    class="px-3.5 py-2 rounded-lg border border-slate-300 text-slate-600 text-xs font-semibold hover:bg-slate-50">
                                    Simpan Progress
                                </button>
                            @endif

                            <button type="submit" name="status" value="qc"
                                class="px-3.5 py-2 rounded-lg bg-teal-600 text-white text-xs font-semibold hover:bg-teal-700">
                                Done QC
                            </button>

                            <button type="submit" name="status" value="dev"
                                class="px-3.5 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700">
                                Done – To Dev
                            </button>

                            <button type="submit" name="status" value="live"
                                class="px-3.5 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">
                                Done – To Live
                            </button>

                            @if ($order->status !== \App\Models\Order::STATUS_ONGOING)
                                @if ($reopenRoute)
                                    <a href="{{ $reopenRoute }}"
                                        class="px-3.5 py-2 rounded-lg border border-slate-300 text-slate-600 text-xs font-semibold hover:bg-slate-50">
                                        Buka Kembali (Ongoing)
                                    </a>
                                @else
                                    <button type="submit" name="status" value="ongoing"
                                        class="px-3.5 py-2 rounded-lg border border-slate-300 text-slate-600 text-xs font-semibold hover:bg-slate-50">
                                        Buka Kembali (Ongoing)
                                    </button>
                                @endif
                            @endif
                        @endif
                    </div>
                </form>
            @elseif ($statusRoute && $singleDoneAction)
                <p class="px-4 py-4 text-xs text-slate-500">
                    Order sudah selesai. Hanya PM yang dapat membuka kembali order.
                </p>
            @endif

            <div class="riwayat-scroll px-4 py-3 pr-3 space-y-3 {{ $statusRoute ? 'border-t border-slate-100' : '' }}">
                @forelse ($order->progressLogs as $log)
                    @php
                        $logClass = match ($log->status) {
                            'commit' => 'bg-indigo-100 text-indigo-700',
                            'dev' => 'bg-blue-100 text-blue-700',
                            'qc' => 'bg-teal-100 text-teal-700',
                            'live' => 'bg-emerald-100 text-emerald-700',
                            default => 'bg-amber-100 text-amber-700',
                        };

                        $logLabel = match ($log->status) {
                            'commit' => 'Done Commit & Push',
                            'dev' => 'Done – To Dev',
                            'qc' => 'Done QC',
                            'live' => 'Done – To Live',
                            default => 'Ongoing',
                        };
                    @endphp

                    <div class="flex items-start gap-2.5">
                        <span
                            class="inline-flex flex-shrink-0 px-2.5 py-1 rounded-full text-[10px] font-semibold {{ $logClass }}">
                            {{ $logLabel }}
                        </span>

                        <div class="min-w-0 flex-1">
                            <p class="text-[11px] text-slate-500">
                                {{ $log->user->name ?? '-' }} &middot;
                                {{ $log->created_at->format('d/m/Y H:i') }}
                            </p>

                            @if ($log->catatan)
                                <p class="text-sm text-slate-700 mt-0.5 whitespace-pre-line">{{ $log->catatan }}</p>
                            @endif

                            @if ($log->attachment)
                                <div class="mt-2">
                                    <button type="button"
                                        data-evidence-url="{{ \App\Support\Evidence::url($log->attachment) }}"
                                        data-evidence-title="Bukti Progress {{ $order->no_order }}"
                                        data-evidence-notes="{{ json_encode(array_values(array_filter([
                                            [
                                                'label' => 'Catatan Progress ('.$logLabel.')',
                                                'meta' => ($log->user->name ?? 'Pengguna')
                                                    .' · '.$log->created_at->format('d/m/Y H:i'),
                                                'body' => $log->catatan,
                                            ],
                                        ], fn ($note) => filled($note['body'])))) }}"
                                        class="js-view-evidence text-xs font-semibold text-blue-600 hover:text-blue-800">
                                        Lihat Bukti
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-[12px] text-slate-400">Belum ada riwayat update progress.</p>
                @endforelse
            </div>
            </section>

            {{-- PANEL: RIWAYAT ORDER (SATU BARIS PER AKTIVITAS) --}}
            @php
                $riwayatTotal = $order->histories
                    ->filter(fn ($history) => $history->isVisibleInHistory())
                    ->count();

                // Filter riwayat: jenis aktivitas, rentang tanggal, dan kata kunci.
                // Nilai yang tidak valid diabaikan, supaya daftar tidak kosong
                // tanpa penjelasan saat alamat halaman salah ketik.
                $tanggalRiwayat = static function (mixed $nilai): ?string {
                    if (! is_string($nilai) || preg_match('/^\d{4}-\d{2}-\d{2}$/', $nilai) !== 1) {
                        return null;
                    }

                    [$tahun, $bulan, $hari] = array_map('intval', explode('-', $nilai));

                    return checkdate($bulan, $hari, $tahun) ? $nilai : null;
                };

                $jenisRiwayat = request('jenis');
                $filterJenis = is_string($jenisRiwayat)
                    && array_key_exists($jenisRiwayat, \App\Models\OrderHistory::typeLabels())
                        ? $jenisRiwayat
                        : null;
                $filterDari = $tanggalRiwayat(request('dari'));
                $filterSampai = $tanggalRiwayat(request('sampai'));
                $cariRiwayat = request('cari');
                $filterCari = is_string($cariRiwayat) ? trim($cariRiwayat) : '';
                $adaFilterRiwayat = filled($filterJenis)
                    || filled($filterDari)
                    || filled($filterSampai)
                    || $filterCari !== '';

                $riwayatTampil = $order->histories()
                    ->with('user')
                    ->whereNotIn('type', \App\Models\OrderHistory::HIDDEN_TYPES)
                    ->whereNotNull('user_id')
                    ->when(filled($filterJenis), fn ($query) => $query->where('type', $filterJenis))
                    ->when(filled($filterDari), fn ($query) => $query->whereDate('created_at', '>=', $filterDari))
                    ->when(filled($filterSampai), fn ($query) => $query->whereDate('created_at', '<=', $filterSampai))
                    ->when($filterCari !== '', function ($query) use ($filterCari): void {
                        $kataKunci = '%'.$filterCari.'%';

                        $query->where(function ($query) use ($kataKunci): void {
                            $query->where('description', 'like', $kataKunci)
                                ->orWhere('old_value', 'like', $kataKunci)
                                ->orWhere('new_value', 'like', $kataKunci)
                                ->orWhereHas('user', fn ($user) => $user->where('name', 'like', $kataKunci));
                        });
                    })
                    ->paginate(15)
                    ->withQueryString()
                    ->fragment('weekly');

                $riwayatPerTanggal = $riwayatTampil->getCollection()
                    ->groupBy(fn ($history) => $history->created_at->toDateString());
            @endphp

            <section data-order-panel="weekly" role="tabpanel" class="hidden">
            <div class="px-4 py-3 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-900">Weekly</h3>
                <p class="text-[11px] text-slate-500 mt-0.5">
                    Riwayat lengkap semua aktivitas order: status, programmer, PT, deadline, progress, dan lainnya. Tidak dibatasi tahapan — terbaru di atas, klik baris untuk detail.
                </p>
                <p class="text-[11px] text-slate-400 mt-1">
                    {{ $riwayatTampil->total() }} perubahan tercatat{{ $adaFilterRiwayat ? ' dari '.$riwayatTotal.' total' : '' }}.
                </p>
            </div>

            <form method="GET" action="{{ url()->current() }}#weekly"
                class="flex flex-wrap items-end gap-2 px-4 py-3 border-b border-slate-100 bg-slate-50/60">
                <div class="min-w-[12rem] flex-1">
                    <label for="cari" class="block text-[10px] font-bold uppercase tracking-wide text-slate-400 mb-1">
                        Cari
                    </label>
                    <input type="search" name="cari" id="cari" value="{{ $filterCari }}"
                        placeholder="Cari aktivitas atau pengguna..."
                        class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-700 focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label for="jenis" class="block text-[10px] font-bold uppercase tracking-wide text-slate-400 mb-1">
                        Jenis
                    </label>
                    <select name="jenis" id="jenis" onchange="this.form.submit()"
                        class="w-44 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-700 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Semua jenis</option>
                        @foreach (\App\Models\OrderHistory::typeLabels() as $nilaiJenis => $labelJenis)
                            <option value="{{ $nilaiJenis }}" @selected($filterJenis === $nilaiJenis)>{{ $labelJenis }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="dari" class="block text-[10px] font-bold uppercase tracking-wide text-slate-400 mb-1">
                        Dari tanggal
                    </label>
                    <input type="date" name="dari" id="dari" value="{{ $filterDari }}" onchange="this.form.submit()"
                        class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-700 focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label for="sampai" class="block text-[10px] font-bold uppercase tracking-wide text-slate-400 mb-1">
                        Sampai tanggal
                    </label>
                    <input type="date" name="sampai" id="sampai" value="{{ $filterSampai }}" onchange="this.form.submit()"
                        class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-700 focus:border-blue-500 focus:ring-blue-500">
                </div>

                <button type="submit"
                    class="px-3 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700">
                    Cari
                </button>

                @if ($adaFilterRiwayat)
                    <a href="{{ url()->current() }}#weekly"
                        class="px-3 py-1.5 rounded-lg border border-slate-300 text-slate-600 text-xs font-semibold hover:bg-white">
                        Reset
                    </a>
                @endif
            </form>

            <div class="max-h-[28rem] overflow-y-auto overscroll-contain riwayat-scrollbar">
                <table class="w-full text-left text-xs">
                    <thead class="sticky top-0 z-10 bg-white border-b border-slate-200">
                        <tr class="text-[10px] font-bold uppercase tracking-wide text-slate-400">
                            <th scope="col" class="whitespace-nowrap px-4 py-2">Waktu</th>
                            <th scope="col" class="px-4 py-2">Jenis</th>
                            <th scope="col" class="px-4 py-2">Perubahan</th>
                            <th scope="col" class="hidden px-4 py-2 sm:table-cell">Pengguna</th>
                            <th scope="col" class="px-2 py-2"><span class="sr-only">Detail</span></th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($riwayatPerTanggal as $tanggal => $barisTanggal)
                            <tr class="bg-slate-50/80">
                                <td colspan="5"
                                    class="px-4 py-1.5 text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                    {{ \Illuminate\Support\Carbon::parse($tanggal)->locale('id')->translatedFormat('l, j F Y') }}
                                </td>
                            </tr>

                            @foreach ($barisTanggal as $history)
                            @php
                                // Judul dan waktu sudah tampil di header modal, jadi
                                // tidak diulang lagi sebagai badge atau keterangan.
                                // Baris "Order Dibuat" tidak perlu kalimat badan
                                // karena judulnya sudah menjelaskan.
                                $badanRiwayat = $history->type === 'created'
                                    ? ''
                                    : \Illuminate\Support\Str::squish((string) $history->description);

                                // Baris tanpa isi detail tidak bisa diklik, supaya
                                // tidak muncul popup kosong.
                                $adaDetailRiwayat = $badanRiwayat !== ''
                                    || filled($history->old_value)
                                    || filled($history->new_value);
                            @endphp

                            <tr @class([
                                    'align-top',
                                    'js-view-record cursor-pointer hover:bg-slate-50/70' => $adaDetailRiwayat,
                                ])
                                @if ($adaDetailRiwayat)
                                    data-record-title="{{ $history->typeLabel() }}"
                                    data-record-subtitle="{{ $history->created_at->format('d/m/Y H:i') }} · {{ $history->actorLabel() }}"
                                    data-record-body="{{ $badanRiwayat }}"
                                    data-record-before="{{ $history->old_value }}"
                                    data-record-after="{{ $history->new_value }}"
                                @endif
                            >
                                <td class="whitespace-nowrap px-4 py-2.5 font-medium tabular-nums text-slate-500">
                                    {{ $history->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td class="px-4 py-2.5">
                                    <span
                                        class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-semibold {{ $history->typeBadgeClass() }}">
                                        {{ $history->typeLabel() }}
                                    </span>
                                </td>

                                <td class="px-4 py-2.5">
                                    @if ($history->changeLabel())
                                        <p class="font-semibold text-slate-800 break-words">
                                            {{ $history->changeLabel() }}
                                        </p>
                                        <p class="mt-0.5 text-[11px] leading-snug text-slate-500 break-words">
                                            {{ \Illuminate\Support\Str::limit((string) $history->description, 120) }}
                                        </p>
                                    @else
                                        <p class="text-slate-700 break-words">
                                            {{ \Illuminate\Support\Str::limit((string) $history->description, 140) }}
                                        </p>
                                    @endif
                                </td>

                                <td class="hidden px-4 py-2.5 text-slate-600 sm:table-cell">
                                    {{ $history->actorLabel() }}
                                </td>

                                <td class="px-2 py-2.5 text-right">
                                    @if ($adaDetailRiwayat)
                                        <svg class="inline h-4 w-4 text-slate-300" viewBox="0 0 20 20" fill="currentColor"
                                            aria-hidden="true">
                                            <path fill-rule="evenodd"
                                                d="M7.2 4.3a1 1 0 0 1 1.4 0l5 5a1 1 0 0 1 0 1.4l-5 5a1 1 0 0 1-1.4-1.4L11.6 10 7.2 5.7a1 1 0 0 1 0-1.4Z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-4 text-[12px] text-slate-400">
                                    @if ($adaFilterRiwayat)
                                        Tidak ada riwayat yang cocok dengan filter. Coba ubah kata kunci, jenis, atau rentang tanggalnya.
                                    @else
                                        Belum ada perubahan yang tercatat. Perubahan order mulai sekarang akan muncul di sini.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($riwayatTampil->total() > 0)
                <x-compact-pager :paginator="$riwayatTampil" noun="perubahan" />
            @endif
            </section>

            {{-- PANEL: FORUM DISKUSI --}}
            <section id="forum" data-order-panel="forum" role="tabpanel" class="hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h3 class="order-forum-title font-bold text-slate-900">Forum Diskusi Order</h3>
                <p class="order-forum-desc text-slate-500 mt-1">
                    Diskusikan order ini dengan PM / Programmer.
                </p>
            </div>

            <div class="px-5 py-4 space-y-3 forum-scroll riwayat-scrollbar">
                @forelse ($order->comments as $comment)
                    <div class="flex gap-3">
                        <div
                            class="order-forum-avatar rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center font-bold flex-shrink-0">
                            {{ strtoupper(substr($comment->user->name ?? '?', 0, 1)) }}
                        </div>

                        <div class="order-forum-bubble flex-1 min-w-0 bg-slate-50 border border-slate-100">
                            <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5">
                                <p class="order-forum-name font-semibold text-slate-800">
                                    {{ $comment->user->name ?? 'Pengguna' }}
                                </p>
                                <p class="order-forum-meta text-slate-400">
                                    {{ $comment->user->roleLabel() ?? '-' }} &middot;
                                    {{ $comment->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>

                            <p class="order-forum-body text-slate-700 mt-1.5 whitespace-pre-line">{{ $comment->body }}</p>

                            @if ($comment->attachment)
                                <div class="mt-2">
                                    <button type="button"
                                        data-evidence-url="{{ \App\Support\Evidence::url($comment->attachment) }}"
                                        data-evidence-title="Bukti Komentar {{ $order->no_order }}"
                                        data-evidence-notes="{{ json_encode(array_values(array_filter([
                                            [
                                                'label' => 'Komentar Forum',
                                                'meta' => ($comment->user->name ?? 'Pengguna')
                                                    .' · '.($comment->user->roleLabel() ?? '-')
                                                    .' · '.$comment->created_at->format('d/m/Y H:i'),
                                                'body' => $comment->body,
                                            ],
                                        ], fn ($note) => filled($note['body'])))) }}"
                                        class="js-view-evidence text-xs font-semibold text-blue-600 hover:text-blue-800">
                                        Lihat Bukti
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="order-forum-empty text-center text-slate-400 py-6">
                        Belum ada diskusi. Mulai percakapan pertama.
                    </p>
                @endforelse
            </div>

            <form action="{{ $forumRoute }}" method="POST" enctype="multipart/form-data"
                class="px-5 py-4 border-t border-slate-100 space-y-3">
                @csrf

                @if ($canAttach)
                    <div>
                        <input type="file" name="attachment"
                            accept=".jpg,.jpeg,.png,.webp,.gif,.mp4,.webm,.mov"
                            class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                        <p class="text-[11px] text-slate-400 mt-1">Foto / video, maksimal 20 MB.</p>
                    </div>
                @endif

                <textarea name="body" rows="4" required placeholder="Tulis pesan diskusi..."
                    class="order-forum-input w-full rounded-lg border border-slate-300 focus:border-blue-500 focus:ring-blue-500">{{ old('body') }}</textarea>

                <div class="flex justify-end">
                    <button type="submit"
                        class="order-forum-submit rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700">
                        Kirim Pesan
                    </button>
                </div>
            </form>
            </section>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = Array.from(document.querySelectorAll('[data-order-tab]'));
            const panels = Array.from(document.querySelectorAll('[data-order-panel]'));

            if (tabs.length === 0 || panels.length === 0) {
                return;
            }

            const storageKey = 'order-detail-tab:' + window.location.pathname;
            const names = tabs.map((tab) => tab.dataset.orderTab);

            function activate(name, persist) {
                if (!names.includes(name)) {
                    name = names[0];
                }

                tabs.forEach(function(tab) {
                    tab.setAttribute('aria-selected', tab.dataset.orderTab === name ? 'true' : 'false');
                });

                panels.forEach(function(panel) {
                    panel.classList.toggle('hidden', panel.dataset.orderPanel !== name);
                });

                if (persist) {
                    try {
                        sessionStorage.setItem(storageKey, name);
                    } catch (error) {
                        /* sessionStorage bisa diblokir di mode privat. */
                    }

                    if (window.history.replaceState) {
                        window.history.replaceState(null, '', '#' + name);
                    }
                }
            }

            tabs.forEach(function(tab) {
                tab.addEventListener('click', function() {
                    activate(tab.dataset.orderTab, true);
                });
            });

            let initial = window.location.hash.replace('#', '');

            if (!names.includes(initial)) {
                try {
                    initial = sessionStorage.getItem(storageKey) || names[0];
                } catch (error) {
                    initial = names[0];
                }
            }

            activate(initial, false);
        });
    </script>

    <x-evidence-modal />
    <x-record-detail-modal />
@endsection
