@extends('layouts.workflow')

@section('title', 'Project')

@php $active = 'project'; @endphp

@push('styles')
    <x-bug-request-styles />

    <style>
        .sp-aksi-wrap {
            justify-content: flex-start;
        }

        .sp-aksi form {
            display: inline-flex;
            align-items: center;
        }

        .sp-btn svg {
            display: block;
        }
    </style>
@endpush

@section('content')
    @php
        $indexRoute = $routePrefix.'.projects.index';
        $showRoute = $routePrefix.'.projects.show';
        $canEdit = $canEdit ?? false;
        $canDelete = $canDelete ?? $canManage;
    @endphp

    <div class="max-w-6xl mx-auto">

        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <p class="text-sm text-slate-500">
                Daftar Project yang menaungi Order.@if (auth()->user()->role === 'siswa') Semua Tester dapat melihat seluruh Project.@endif
            </p>

            @if ($canCreate)
                <a href="{{ route($routePrefix.'.projects.create') }}" class="sp-newbtn">
                    <span style="font-size:14px;line-height:1">+</span>
                    Buat Project
                </a>
            @endif
        </div>

        <div class="sp-card">

            <div class="sp-head">
                <div class="sp-head-title">
                    Daftar Project
                    <span class="sp-head-count">{{ $projects->total() }}</span>
                </div>

                <span class="text-[11px] text-slate-500">
                    Halaman {{ $projects->currentPage() }} dari {{ max(1, $projects->lastPage()) }}
                </span>
            </div>

            <form method="GET" action="{{ route($indexRoute) }}" class="sp-filter">

                <div class="sp-search">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="M21 21l-4.3-4.3" />
                    </svg>
                    <input type="text" name="cari" value="{{ $cari }}" autocomplete="off"
                        placeholder="Cari no project / nama / PT / notes..." class="sp-input">
                </div>

                <select name="status" class="sp-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="terbuka" @selected($statusFilter === 'terbuka')>Terbuka</option>
                    <option value="tertutup" @selected($statusFilter === 'tertutup')>Tertutup</option>
                </select>

                <label class="sp-show">
                    Show
                    <select name="show" class="sp-select" onchange="this.form.submit()">
                        @foreach ([5, 10, 15, 25] as $opsi)
                            <option value="{{ $opsi }}" @selected((int) $perPage === $opsi)>{{ $opsi }}</option>
                        @endforeach
                    </select>
                    data
                </label>

                <button type="submit" class="sp-gobtn">Cari</button>

                @if ($cari !== '' || $statusFilter !== '')
                    <a href="{{ route($indexRoute) }}" class="sp-resetbtn">Reset</a>
                @endif

            </form>

            @if ($projects->count() > 0)

                <div class="sp-wrap">
                    <table class="sp-table">
                        <thead>
                            <tr>
                                <th class="sp-no">No</th>
                                <th>No Project</th>
                                <th>Nama Project</th>
                                <th>Kategori / PT</th>
                                <th>Periode</th>
                                <th>Order</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($projects as $index => $project)
                                @php
                                    $isOwner = $project->creator?->role === 'siswa'
                                        && (int) $project->created_by === (int) Auth::id();
                                    $bolehEdit = $canEdit;
                                    $bolehDelete = $canManage || ($canDelete && $isOwner);
                                    $rowClass = $project->isClosed() ? 'sp-row-done' : 'sp-row-live';
                                @endphp

                                <tr class="{{ $rowClass }}">
                                    <td class="sp-no">{{ $projects->firstItem() + $index }}</td>

                                    <td class="sp-order-no">{{ $project->no_project }}</td>

                                    <td class="sp-fitur">{{ $project->nama_project }}</td>

                                    <td>
                                        <span class="sp-chip sp-chip-blue">{{ $project->kategoriLabel() }}</span>
                                        @if ($project->kategori_pt === \App\Models\Project::KATEGORI_PT_LAMA)
                                            <div class="text-[11px] text-slate-500 mt-1">
                                                {{ $project->testingCompany->nama_pt ?? '-' }}
                                            </div>
                                        @else
                                            <div class="text-[11px] text-slate-500 mt-1">
                                                {{ $project->notes ?: '-' }}
                                            </div>
                                        @endif
                                    </td>

                                    <td style="white-space:nowrap">
                                        {{ $project->tanggal_start?->format('d/m/Y') ?? '-' }}
                                        &ndash;
                                        {{ $project->deadline?->format('d/m/Y') ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $project->completed_orders_count }} / {{ $project->orders_count }} selesai
                                    </td>

                                    <td>
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-semibold {{ $project->statusBadgeClass() }}">
                                            {{ $project->statusLabel() }}
                                        </span>
                                    </td>

                                    <td class="sp-aksi">
                                        <div class="sp-aksi-wrap">
                                            <a href="{{ route($showRoute, $project) }}" class="sp-btn sp-view"
                                                title="Detail" aria-label="Detail">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </a>

                                            @if ($bolehEdit)
                                                <a href="{{ route($routePrefix.'.projects.edit', ['project' => $project, 'kembali' => 'daftar']) }}" class="sp-btn sp-edit"
                                                    title="Edit" aria-label="Edit">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4z" />
                                                    </svg>
                                                </a>
                                            @endif

                                            @if ($bolehDelete)
                                                <form action="{{ route($routePrefix.'.projects.destroy', $project) }}" method="POST"
                                                    data-confirm="Yakin ingin menghapus Project {{ $project->no_project }}?"
                                                    data-confirm-title="Konfirmasi Hapus Project" data-confirm-button="Ya, Hapus">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        @disabled($project->orders_count > 0)
                                                        @if ($project->orders_count > 0) title="Project masih memiliki Order" @else title="Hapus" @endif
                                                        aria-label="Hapus"
                                                        class="sp-btn sp-del disabled:cursor-not-allowed disabled:opacity-40">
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
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <x-compact-pager :paginator="$projects" noun="project" />

            @else

                <div class="sp-empty">
                    <div class="sp-empty-ico">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V7z" />
                        </svg>
                    </div>

                    @if ($cari !== '' || $statusFilter !== '')
                        <h4>Project tidak ditemukan</h4>
                        <p>Coba ubah kata kunci atau filter yang dipilih.</p>
                    @else
                        <h4>Belum ada Project</h4>
                        <p>Tester dapat membuat Project untuk menaungi Order.</p>
                    @endif
                </div>

            @endif

        </div>
    </div>
@endsection
