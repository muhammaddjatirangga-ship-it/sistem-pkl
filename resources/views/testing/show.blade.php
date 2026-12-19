@extends('layouts.workflow')

@section('title', 'Detail Bug / Request')

@section('content')
    <div class="max-w-5xl mx-auto space-y-4">
        <div>
            <a href="{{ \App\Support\ListPagination::url('siswa.testing.index', ['company' => $testing->testing_company_id]) }}"
                class="text-xs font-semibold text-blue-600 hover:text-blue-800">
                &larr; Kembali ke Bug / Request
            </a>

            <div class="mt-2 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h1 class="text-xl font-bold text-slate-900">{{ $testing->modul ?: 'Tanpa modul' }}</h1>
                        <span
                            class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-semibold {{ $testing->approvalStatusBadgeClass() }}">
                            {{ $testing->approvalStatusLabel() }}
                        </span>
                    </div>

                    <p class="text-sm text-slate-500 mt-1">
                        {{ $testing->testingCompany->nama_pt ?? '-' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- INFORMASI BUG / REQUEST --}}
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900">Informasi Bug / Request</h3>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-3 gap-x-4 gap-y-3 px-4 py-4 text-sm">
                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Modul</dt>
                    <dd class="text-slate-700 mt-0.5">{{ $testing->modul ?: '-' }}</dd>
                </div>

                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Feature</dt>
                    <dd class="text-slate-700 mt-0.5">{{ $testing->feature ?: '-' }}</dd>
                </div>

                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Level / Priority</dt>
                    <dd class="text-slate-700 mt-0.5">{{ $testing->level ?: '-' }} / {{ $testing->priority ?: '-' }}</dd>
                </div>

                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Tester</dt>
                    <dd class="text-slate-700 mt-0.5">
                        {{ $testing->tester_name ?: $testing->user->name ?? '-' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Tanggal Temuan</dt>
                    <dd class="text-slate-700 mt-0.5">
                        {{ $testing->date_found?->format('d/m/Y') ?? '-' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Status</dt>
                    <dd class="text-slate-700 mt-0.5">
                        <span
                            class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-semibold {{ $testing->approvalStatusBadgeClass() }}">
                            {{ $testing->approvalStatusLabel() }}
                        </span>
                    </dd>
                </div>
            </dl>
        </div>

        {{-- PENJELASAN --}}
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900">Penjelasan Temuan / Saran</h3>
            </div>

            <div class="px-4 pb-4">
                <div
                    class="mt-4 rounded-lg bg-slate-50 border border-slate-100 px-3 py-2.5 text-sm text-slate-700 whitespace-pre-line break-words">{{ $testing->laporan_testing ?: '-' }}</div>
            </div>
        </div>

        {{-- BUKTI --}}
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900">Bukti Screenshot / Video</h3>
            </div>

            <div class="px-4 py-4">
                @if ($testing->bukti)
                    <button type="button" data-evidence-url="{{ \App\Support\Evidence::url($testing->bukti) }}"
                        data-evidence-title="Bukti Bug / Request {{ $testing->modul }}"
                        data-evidence-notes="{{ json_encode(array_values(array_filter([
                            [
                                'label' => 'Penjelasan Temuan',
                                'meta' => $testing->tester_name ?: 'Tester',
                                'body' => $testing->laporan_testing,
                            ],
                        ], fn ($note) => filled($note['body'])))) }}"
                        class="js-view-evidence text-xs font-semibold text-blue-600 hover:text-blue-800">
                        Lihat Bukti
                    </button>
                @else
                    <p class="text-[12px] text-slate-400">Belum ada bukti yang diunggah.</p>
                @endif
            </div>
        </div>
    </div>

    <x-evidence-modal />
@endsection
