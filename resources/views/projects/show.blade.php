@extends('layouts.workflow')

@section('title', 'Detail Project')

@php $active = 'project'; @endphp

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
    </style>
@endpush

@section('content')
    @php
        $indexRoute = $routePrefix.'.projects.index';
        $showRoute = $routePrefix.'.projects.show';
        $canEdit = $canEdit ?? $canManage;
        $canDelete = $canDelete ?? $canManage;
        $destroyRouteName = $destroyRouteName ?? 'pembimbing.projects.destroy';
        $orderEditRouteName = $orderEditRouteName ?? null;
        $orderDestroyRouteName = $orderDestroyRouteName ?? null;
        $hasOrderActions = $orderShowRouteName || $orderEditRouteName || $orderDestroyRouteName;
    @endphp

    <div class="max-w-5xl mx-auto space-y-4">

        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <a href="{{ \App\Support\ListPagination::url($indexRoute) }}"
                    class="text-xs font-semibold text-blue-600 hover:text-blue-800">&larr; Kembali ke daftar project</a>

                <div class="mt-2 flex items-center gap-2 flex-wrap">
                    <h1 class="text-xl font-bold text-slate-900">{{ $project->no_project }}</h1>
                    <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-semibold {{ $project->statusBadgeClass() }}">
                        {{ $project->statusLabel() }}
                    </span>
                    <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-semibold bg-blue-100 text-blue-700">
                        {{ $project->kategoriLabel() }}
                    </span>
                </div>

                <p class="text-lg font-semibold text-slate-800 mt-1">{{ $project->nama_project }}</p>
            </div>

            @if ($canEdit || $canManage || $canDelete)
                <div class="flex flex-wrap items-center gap-2">
                    @if ($canEdit)
                        <a href="{{ route($routePrefix.'.projects.edit', $project) }}"
                            class="inline-flex items-center justify-center rounded-lg border border-amber-300 bg-amber-50 px-3.5 py-2 text-xs font-semibold text-amber-700 hover:bg-amber-100">
                            Edit Project
                        </a>
                    @endif

                    @if ($canManage)
                        @if ($project->isOpen())
                            <form action="{{ route('pembimbing.projects.status', $project) }}" method="POST"
                                data-confirm="Tutup project ini? Project tertutup tidak muncul di dropdown aktif."
                                data-confirm-title="Konfirmasi Tutup Project" data-confirm-button="Ya, Tutup">
                                @csrf
                                <input type="hidden" name="aksi" value="tutup">

                                <button type="submit"
                                    @disabled($unfinishedOrdersCount > 0)
                                    @if ($unfinishedOrdersCount > 0) title="Masih ada {{ $unfinishedOrdersCount }} Order belum selesai" @endif
                                    class="inline-flex items-center justify-center rounded-lg bg-slate-800 px-3.5 py-2 text-xs font-semibold text-white hover:bg-slate-900 disabled:cursor-not-allowed disabled:opacity-50">
                                    Tutup Project
                                </button>
                            </form>
                        @else
                            <form action="{{ route('pembimbing.projects.status', $project) }}" method="POST">
                                @csrf
                                <input type="hidden" name="aksi" value="buka">

                                <button type="submit"
                                    class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-emerald-700">
                                    Buka Kembali Project
                                </button>
                            </form>
                        @endif
                    @endif

                    @if ($canDelete)
                        <form action="{{ route($destroyRouteName, $project) }}" method="POST"
                            data-confirm="Yakin ingin menghapus Project {{ $project->no_project }}?"
                            data-confirm-title="Konfirmasi Hapus Project" data-confirm-button="Ya, Hapus">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                @disabled($totalOrders > 0)
                                @if ($totalOrders > 0) title="Project masih memiliki Order" @endif
                                class="inline-flex items-center justify-center rounded-lg bg-red-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-50">
                                Hapus Project
                            </button>
                        </form>
                    @endif
                </div>
            @endif
        </div>

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            {{-- NAVIGASI TAB --}}
            <div class="border-b border-slate-200 overflow-x-auto">
                <nav class="flex min-w-max items-stretch gap-1 px-2 sm:px-3" role="tablist"
                    aria-label="Bagian detail project">
                    <button type="button" role="tab" aria-selected="true" data-project-tab="informasi"
                        class="order-tab inline-flex items-center gap-1.5 rounded-t-lg px-3 py-2.5 text-xs font-semibold">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" d="M12 11v5M12 8h.01" />
                        </svg>
                        <span>Informasi</span>
                    </button>

                    <button type="button" role="tab" aria-selected="false" data-project-tab="checklist"
                        class="order-tab inline-flex items-center gap-1.5 rounded-t-lg px-3 py-2.5 text-xs font-semibold">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 11l3 3 8-8" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 12v6a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2h9" />
                        </svg>
                        <span>Checklist Order</span>
                        <span class="order-tab-count">{{ $totalOrders }}</span>
                    </button>
                </nav>
            </div>

            {{-- PANEL: INFORMASI --}}
            <section data-project-panel="informasi" role="tabpanel" class="px-4 py-4 sm:px-5">
                <dl class="grid grid-cols-1 sm:grid-cols-3 gap-x-4 gap-y-3 text-sm">
                    <div>
                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">No Project</dt>
                        <dd class="text-slate-700 mt-0.5">{{ $project->no_project }}</dd>
                    </div>

                    <div>
                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Nama Project</dt>
                        <dd class="text-slate-700 mt-0.5">{{ $project->nama_project }}</dd>
                    </div>

                    <div>
                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Kategori PT</dt>
                        <dd class="text-slate-700 mt-0.5">{{ $project->kategoriLabel() }}</dd>
                    </div>

                    <div>
                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Perusahaan</dt>
                        <dd class="text-slate-700 mt-0.5">
                            @if ($project->kategori_pt === \App\Models\Project::KATEGORI_PT_LAMA)
                                {{ $project->testingCompany->nama_pt ?? '-' }}
                                ({{ strtoupper($project->testingCompany->singkatan ?? '-') }})
                            @else
                                Tidak terikat PT terdaftar
                            @endif
                        </dd>
                    </div>

                    <div>
                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Periode</dt>
                        <dd class="text-slate-700 mt-0.5">
                            {{ $project->tanggal_start?->format('d/m/Y') ?? '-' }}
                            &ndash;
                            {{ $project->deadline?->format('d/m/Y') ?? '-' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Dibuat Oleh</dt>
                        <dd class="text-slate-700 mt-0.5">{{ $project->creator->name ?? '-' }}</dd>
                    </div>

                    @if ($project->isClosed())
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Ditutup Pada</dt>
                            <dd class="text-slate-700 mt-0.5">{{ $project->closed_at?->format('d/m/Y H:i') ?? '-' }}</dd>
                        </div>
                    @endif
                </dl>

                @if ($project->notes)
                    <div class="mt-4">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400 mb-1">Notes</p>
                        <div class="rounded-lg bg-slate-50 border border-slate-100 px-3 py-2.5 text-sm text-slate-700 whitespace-pre-line">{{ $project->notes }}</div>
                    </div>
                @endif
            </section>

            {{-- PANEL: CHECKLIST ORDER --}}
            <section data-project-panel="checklist" role="tabpanel" class="hidden">
                <div class="sp-head">
                    <div class="sp-head-title">
                        Checklist Order
                        <span class="sp-head-count">{{ $completedOrders }} / {{ $totalOrders }} selesai</span>
                    </div>

                    <span class="text-[11px] text-slate-500">
                        Order selesai hanya jika status Done – To Live
                    </span>
                </div>

                @if ($project->isClosed() && $unfinishedOrdersCount > 0)
                    <div class="mx-4 mt-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                        Project ini sudah tertutup, tetapi ada Order yang dibuka kembali.
                        Project tetap tertutup sampai PM membukanya kembali.
                    </div>
                @endif

                @if ($totalOrders > 0)
                    <form method="GET" action="{{ route($showRoute, $project) }}" class="sp-filter mt-3">
                        <label class="sp-show">
                            Show
                            <select name="show" class="sp-select" onchange="this.form.submit()">
                                @foreach ([5, 10, 15, 25] as $opsi)
                                    <option value="{{ $opsi }}" @selected((int) $perPage === $opsi)>{{ $opsi }}</option>
                                @endforeach
                            </select>
                            data
                        </label>
                    </form>

                    <div class="sp-wrap">
                        <table class="sp-table">
                            <thead>
                                <tr>
                                    <th style="width:44px">Selesai</th>
                                    <th>No Order</th>
                                    <th>Modul</th>
                                    <th>Feature</th>
                                    <th>PT</th>
                                    <th>Programmer</th>
                                    <th>Status</th>
                                    @if ($hasOrderActions)
                                        <th style="text-align:right">Aksi</th>
                                    @endif
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($orders as $order)
                                    @php
                                        $selesai = $order->isCompleted();
                                        $rowClass = match ($order->status) {
                                            'commit' => 'sp-row-commit',
                                            'dev' => 'sp-row-dev',
                                            'live' => 'sp-row-live',
                                            default => 'sp-row-ongoing',
                                        };
                                    @endphp

                                    <tr class="{{ $rowClass }}">
                                        <td>
                                            @if ($selesai)
                                                <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-emerald-100 text-emerald-600"
                                                    title="Order selesai">
                                                    <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                        <path fill-rule="evenodd"
                                                            d="M16.7 5.3a1 1 0 0 1 0 1.4l-7.5 7.5a1 1 0 0 1-1.4 0L3.3 9.7a1 1 0 1 1 1.4-1.4l3.8 3.8 6.8-6.8a1 1 0 0 1 1.4 0Z"
                                                            clip-rule="evenodd" />
                                                    </svg>
                                                </span>
                                            @else
                                                <span class="inline-flex h-5 w-5 items-center justify-center rounded-full border border-slate-300 bg-slate-50 text-[10px] font-bold text-slate-400"
                                                    title="Order belum selesai">-</span>
                                            @endif
                                        </td>

                                        <td class="sp-order-no">
                                            @if ($orderShowRouteName)
                                                <a href="{{ route($orderShowRouteName, ['order' => $order, 'kembali' => 'project']) }}"
                                                    class="text-blue-600 hover:text-blue-800">{{ $order->no_order }}</a>
                                            @else
                                                {{ $order->no_order }}
                                            @endif
                                        </td>

                                        <td class="sp-fitur">{{ $order->modul }}</td>
                                        <td>{{ $order->feature }}</td>
                                        <td><span class="sp-pt">{{ $order->testingCompany->singkatan ?? '-' }}</span></td>
                                        <td>{{ $order->programmer->name ?? 'Belum di-assign' }}</td>

                                        <td>
                                            <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-semibold {{ $order->statusBadgeClass() }}">
                                                {{ $order->statusLabel() }}
                                            </span>
                                            @unless ($selesai)
                                                <span class="ml-1 text-[10px] text-slate-400">Belum selesai</span>
                                            @endunless
                                        </td>

                                        @if ($hasOrderActions)
                                            <td class="sp-aksi">
                                                <div class="sp-aksi-wrap">
                                                    @if ($orderShowRouteName)
                                                        <a href="{{ route($orderShowRouteName, ['order' => $order, 'kembali' => 'project']) }}" class="sp-btn sp-view"
                                                            title="Detail" aria-label="Detail">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                                                                <circle cx="12" cy="12" r="3" />
                                                            </svg>
                                                        </a>
                                                    @endif

                                                    @if ($orderEditRouteName)
                                                        <a href="{{ route($orderEditRouteName, ['order' => $order, 'kembali' => 'project']) }}" class="sp-btn sp-edit"
                                                            title="Edit" aria-label="Edit">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4z" />
                                                            </svg>
                                                        </a>
                                                    @endif

                                                    @if ($orderDestroyRouteName)
                                                        <form action="{{ route($orderDestroyRouteName, [$project, $order]) }}" method="POST"
                                                            data-confirm="Yakin ingin menghapus Order {{ $order->no_order }} dari Project ini? Order tetap ada di menu Bug / Request."
                                                            data-confirm-title="Konfirmasi Hapus Order dari Project" data-confirm-button="Ya, Hapus">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit" title="Hapus dari Project" aria-label="Hapus dari Project"
                                                                class="sp-btn sp-del">
                                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        d="M4 7h16M9 7V5a1 1 0 011-1h4a1 1 0 011 1v2m-8 0v12a1 1 0 001 1h6a1 1 0 001-1V7M10 11v6M14 11v6" />
                                                                </svg>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <x-compact-pager :paginator="$orders" noun="order" />
                @else
                    <div class="sp-empty">
                        <div class="sp-empty-ico">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                                <rect x="9" y="3" width="6" height="4" rx="1" />
                            </svg>
                        </div>

                        <h4>Belum ada Order</h4>
                        <p>Project kosong dapat langsung ditutup oleh PM.</p>
                    </div>
                @endif
            </section>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = Array.from(document.querySelectorAll('[data-project-tab]'));
            const panels = Array.from(document.querySelectorAll('[data-project-panel]'));

            if (tabs.length === 0 || panels.length === 0) {
                return;
            }

            const storageKey = 'project-detail-tab:' + window.location.pathname;
            const names = tabs.map((tab) => tab.dataset.projectTab);

            function activate(name, persist) {
                if (!names.includes(name)) {
                    name = names[0];
                }

                tabs.forEach(function(tab) {
                    tab.setAttribute('aria-selected', tab.dataset.projectTab === name ? 'true' : 'false');
                });

                panels.forEach(function(panel) {
                    panel.classList.toggle('hidden', panel.dataset.projectPanel !== name);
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
                    activate(tab.dataset.projectTab, true);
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
@endsection
