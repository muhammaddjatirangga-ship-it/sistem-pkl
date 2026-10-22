@extends('layouts.workflow')

@section('title', 'Detail Order')

@php
    $active = 'orders';
    $statusRoute = $statusRoute ?? null;
    // Programmer hanya punya satu aksi selesai: Done Commit & Push.
    $singleDoneAction = $singleDoneAction ?? false;
@endphp

@section('content')
    <div class="max-w-5xl mx-auto space-y-4">
        <div>
            <a href="{{ $backRoute }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800">
                &larr; Kembali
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

        {{-- DETAIL ORDER --}}
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900">Informasi Order</h3>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-3 gap-x-4 gap-y-3 px-4 py-4 text-sm">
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

            <div class="px-4 pb-4">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400 mb-1">Penjelasan</p>
                <div class="rounded-lg bg-slate-50 border border-slate-100 px-3 py-2.5 text-sm text-slate-700 whitespace-pre-line">{{ $order->laporan_testing }}</div>
            </div>

            @if ($order->bukti)
                <div class="px-4 pb-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400 mb-1">Bukti</p>

                    <div>
                        @if ($order->buktiIsImage())
                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($order->bukti) }}"
                                target="_blank" rel="noopener">
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($order->bukti) }}"
                                    alt="Bukti order"
                                    class="max-h-64 rounded-lg border border-slate-200">
                            </a>
                        @elseif ($order->buktiIsVideo())
                            <video controls class="max-h-64 rounded-lg border border-slate-200 bg-black">
                                <source src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($order->bukti) }}">
                            </video>
                        @else
                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($order->bukti) }}"
                                target="_blank" rel="noopener"
                                class="text-xs font-semibold text-blue-600 hover:text-blue-800">
                                Lihat bukti
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            {{-- BUKTI DARI TEMUAN TESTER --}}
            @if ($order->testing?->bukti)
                <div class="px-4 pb-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400 mb-1">Bukti Tester</p>

                    <div>
                        @if ($order->testing->buktiIsImage())
                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($order->testing->bukti) }}"
                                target="_blank" rel="noopener">
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($order->testing->bukti) }}"
                                    alt="Bukti tester"
                                    class="max-h-64 rounded-lg border border-slate-200">
                            </a>
                        @elseif ($order->testing->buktiIsVideo())
                            <video controls class="max-h-64 rounded-lg border border-slate-200 bg-black">
                                <source src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($order->testing->bukti) }}">
                            </video>
                        @else
                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($order->testing->bukti) }}"
                                target="_blank" rel="noopener"
                                class="text-xs font-semibold text-blue-600 hover:text-blue-800">
                                Lihat bukti tester
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        {{-- UPDATE PROGRESS (TERPISAH DARI FORUM) --}}
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900">Update Progress</h3>
                <p class="text-[11px] text-slate-500 mt-0.5">
                    Riwayat perubahan status pengerjaan order. Terpisah dari forum diskusi.
                </p>
            </div>

            @if ($statusRoute)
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
                            @if ($order->status === \App\Models\Order::STATUS_ONGOING)
                                <button type="submit" name="status" value="commit"
                                    class="px-3.5 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">
                                    Done Commit &amp; Push
                                </button>
                            @else
                                <button type="submit" name="status" value="ongoing"
                                    class="px-3.5 py-2 rounded-lg border border-slate-300 text-slate-600 text-xs font-semibold hover:bg-slate-50">
                                    Buka Kembali (Ongoing)
                                </button>
                            @endif
                        @else
                            @if ($order->status === \App\Models\Order::STATUS_ONGOING)
                                <button type="submit" name="status" value="ongoing"
                                    class="px-3.5 py-2 rounded-lg border border-slate-300 text-slate-600 text-xs font-semibold hover:bg-slate-50">
                                    Simpan Progress
                                </button>
                            @endif

                            <button type="submit" name="status" value="dev"
                                class="px-3.5 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700">
                                Done – To Dev
                            </button>

                            <button type="submit" name="status" value="live"
                                class="px-3.5 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">
                                Done – To Live
                            </button>

                            @if ($order->status !== \App\Models\Order::STATUS_ONGOING)
                                <button type="submit" name="status" value="ongoing"
                                    class="px-3.5 py-2 rounded-lg border border-slate-300 text-slate-600 text-xs font-semibold hover:bg-slate-50">
                                    Buka Kembali (Ongoing)
                                </button>
                            @endif
                        @endif
                    </div>
                </form>
            @endif

            <div class="px-4 py-3 space-y-3 {{ $statusRoute ? 'border-t border-slate-100' : '' }}">
                @forelse ($order->progressLogs as $log)
                    @php
                        $logClass = match ($log->status) {
                            'commit' => 'bg-indigo-100 text-indigo-700',
                            'dev' => 'bg-blue-100 text-blue-700',
                            'live' => 'bg-emerald-100 text-emerald-700',
                            default => 'bg-amber-100 text-amber-700',
                        };

                        $logLabel = match ($log->status) {
                            'commit' => 'Done Commit & Push',
                            'dev' => 'Done – To Dev',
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
                                    @if ($log->isImage())
                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($log->attachment) }}"
                                            target="_blank" rel="noopener">
                                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($log->attachment) }}"
                                                alt="Bukti progress"
                                                class="max-h-48 rounded-lg border border-slate-200">
                                        </a>
                                    @elseif ($log->isVideo())
                                        <video controls class="max-h-48 rounded-lg border border-slate-200 bg-black">
                                            <source
                                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($log->attachment) }}">
                                        </video>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-[12px] text-slate-400">Belum ada riwayat update progress.</p>
                @endforelse
            </div>
        </div>

        {{-- WEEKLY MEETING --}}
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900">Riwayat Weekly Meeting</h3>
            </div>

            <div class="px-4 py-3 text-sm text-slate-600">
                @if ($order->weeklyMeetings->isNotEmpty())
                    <ul class="space-y-1.5">
                        @foreach ($order->weeklyMeetings->sortByDesc('agenda_date') as $meeting)
                            <li class="flex items-center justify-between gap-2">
                                <span>
                                    {{ $meeting->agenda_date->format('d/m/Y') }}
                                    @if ($meeting->programmer)
                                        &middot; {{ $meeting->programmer->name }}
                                    @endif
                                </span>

                                <span
                                    class="inline-flex px-2 py-1 rounded-full text-[10px] font-semibold {{ \App\Models\Order::weeklyStatusBadgeClassFor($meeting->pivot->status) }}">
                                    {{ \App\Models\Order::weeklyStatusLabelFor($meeting->pivot->status) }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-[12px] text-slate-400">Order belum masuk weekly meeting.</p>
                @endif
            </div>
        </div>

        {{-- FORUM --}}
        <div id="forum" class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900">Forum Diskusi Order</h3>
                <p class="text-[11px] text-slate-500 mt-0.5">
                    Diskusikan order ini dengan PM / Programmer.
                </p>
            </div>

            <div class="px-4 py-4 space-y-3">
                @forelse ($order->comments as $comment)
                    <div class="flex gap-2.5">
                        <div
                            class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center text-[11px] font-bold flex-shrink-0">
                            {{ strtoupper(substr($comment->user->name ?? '?', 0, 1)) }}
                        </div>

                        <div class="flex-1 min-w-0 rounded-xl bg-slate-50 border border-slate-100 px-3 py-2.5">
                            <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5">
                                <p class="text-xs font-semibold text-slate-800">
                                    {{ $comment->user->name ?? 'Pengguna' }}
                                </p>
                                <p class="text-[10px] text-slate-400">
                                    {{ $comment->user->roleLabel() ?? '-' }} &middot;
                                    {{ $comment->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>

                            <p class="text-sm text-slate-700 mt-1 whitespace-pre-line">{{ $comment->body }}</p>

                            @if ($comment->attachment)
                                <div class="mt-2">
                                    @if ($comment->isImage())
                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($comment->attachment) }}"
                                            target="_blank" rel="noopener">
                                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($comment->attachment) }}"
                                                alt="Lampiran forum"
                                                class="max-h-56 rounded-lg border border-slate-200">
                                        </a>
                                    @elseif ($comment->isVideo())
                                        <video controls
                                            class="max-h-56 rounded-lg border border-slate-200 bg-black">
                                            <source
                                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($comment->attachment) }}">
                                        </video>
                                    @else
                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($comment->attachment) }}"
                                            target="_blank" rel="noopener"
                                            class="text-xs font-semibold text-blue-600 hover:text-blue-800">
                                            Lihat lampiran
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-center text-[12px] text-slate-400 py-3">
                        Belum ada diskusi. Mulai percakapan pertama.
                    </p>
                @endforelse
            </div>

            <form action="{{ $forumRoute }}" method="POST" enctype="multipart/form-data"
                class="px-4 py-3 border-t border-slate-100 space-y-2">
                @csrf

                <textarea name="body" rows="3" required placeholder="Tulis pesan diskusi..."
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500">{{ old('body') }}</textarea>

                @if ($canAttach)
                    <div>
                        <input type="file" name="attachment"
                            accept=".jpg,.jpeg,.png,.webp,.gif,.mp4,.webm,.mov"
                            class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                        <p class="text-[10px] text-slate-400 mt-1">Foto / video, maksimal 20 MB.</p>
                    </div>
                @endif

                <div class="flex justify-end">
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700">
                        Kirim Pesan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
