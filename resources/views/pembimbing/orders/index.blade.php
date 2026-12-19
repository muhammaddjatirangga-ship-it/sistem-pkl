@extends('layouts.workflow')

@section('title', 'Bug / Request')

@php $active = 'orders'; @endphp

@push('styles')
    <x-bug-request-styles />
@endpush

@section('content')

    {{-- FILTER JENIS DATA: BUG / REQUEST --}}
    <x-jenis-filter active="{{ $jenis === 'saran' ? 'request' : 'bug' }}"
        :bug-url="route('pembimbing.orders.index', ['jenis' => 'bug'])"
        :request-url="route('pembimbing.orders.index', ['jenis' => 'saran'])" title="Jenis Laporan"
        subtitle="Pilih Bug / Request untuk order pengerjaan, atau Req / Saran untuk saran perbaikan."
        bug-label="Bug / Request (Order)" request-label="Req / Saran" />

    @if ($jenis === 'bug')

        <div class="sp-card">

            {{-- HEADER KARTU: judul daftar + tombol buat order --}}
            <div class="sp-head">
                <div class="sp-head-title">
                    Daftar Order
                    <span class="sp-head-count">{{ $orders->total() }}</span>
                </div>

                <a href="{{ route('pembimbing.orders.create', array_filter(['company' => $companyFilter])) }}" class="sp-newbtn">
                    <span style="font-size:14px;line-height:1">+</span>
                    Buat Order
                </a>
            </div>

            {{-- FILTER: pencarian, PT, status, dan programmer --}}
            <form method="GET" action="{{ route('pembimbing.orders.index') }}" class="sp-filter">

                <input type="hidden" name="jenis" value="bug">
                <input type="hidden" name="company" value="{{ $companyFilter }}">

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
                        placeholder="Cari no order / modul / fitur..." class="sp-input">
                </div>

                <select name="status" class="sp-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    @foreach (['ongoing' => 'Ongoing', 'commit' => 'Done Commit & Push', 'qc' => 'Done QC', 'dev' => 'Done – To Dev', 'live' => 'Done – To Live'] as $value => $label)
                        <option value="{{ $value }}" @selected($statusFilter === $value)>{{ $label }}</option>
                    @endforeach
                </select>

                <select name="weekly" class="sp-select" onchange="this.form.submit()">
                    <option value="">Semua Weekly Meeting</option>
                    <option value="belum_dibahas" @selected($weeklyFilter === 'belum_dibahas')>Belum Dibahas</option>
                    @foreach (\App\Models\Order::weeklyStatusOptions() as $value => $label)
                        <option value="{{ $value }}" @selected($weeklyFilter === $value)>{{ $label }}</option>
                    @endforeach
                </select>

                <select name="project" class="sp-select" onchange="this.form.submit()">
                    <option value="">Pilih Project</option>
                    @foreach ($projects as $project)
                        <option value="{{ $project->id }}" @selected((string) $projectFilter === (string) $project->id)>
                            {{ $project->no_project }} &middot; {{ $project->nama_project }}
                        </option>
                    @endforeach
                </select>

                <select name="programmer" class="sp-select" onchange="this.form.submit()">
                    <option value="">Semua Programmer</option>
                    @foreach ($programmers as $programmer)
                        <option value="{{ $programmer->id }}" @selected((string) $programmerFilter === (string) $programmer->id)>
                            {{ $programmer->name }}
                        </option>
                    @endforeach
                </select>

                <select name="pm" class="sp-select" onchange="this.form.submit()">
                    <option value="">Semua PM</option>
                    @foreach ($pms as $pm)
                        <option value="{{ $pm->id }}" @selected((string) $pmFilter === (string) $pm->id)>
                            {{ $pm->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="sp-gobtn">Cari</button>

            </form>

            {{-- KELOLA PT: pilih PT sekaligus menambah, mengubah, atau menghapusnya --}}
            <form method="GET" action="{{ route('pembimbing.orders.index') }}" class="sp-filter"
                style="border-bottom:1px solid #eef0f3;">

                <input type="hidden" name="jenis" value="bug">
                <input type="hidden" name="cari" value="{{ $cari }}">
                <input type="hidden" name="status" value="{{ $statusFilter }}">
                <input type="hidden" name="programmer" value="{{ $programmerFilter }}">
                <input type="hidden" name="weekly" value="{{ $weeklyFilter }}">
                <input type="hidden" name="project" value="{{ $projectFilter }}">
                <input type="hidden" name="pm" value="{{ $pmFilter }}">

                <label class="sp-show" style="font-weight:600;color:#1e3a5f;">
                    Pilih PT
                    <select name="company" class="sp-select" onchange="this.form.submit()">
                        <option value="">Semua PT</option>
                        @foreach ($companies as $company)
                            <option value="{{ $company->id }}" @selected((string) $companyFilter === (string) $company->id)>
                                {{ $company->nama_pt }} ({{ strtoupper($company->singkatan) }})
                            </option>
                        @endforeach
                    </select>
                </label>

                <button type="button" class="sp-ptbtn" onclick="openCompanyModal('companyCreateModal')">
                    + Tambah PT
                </button>

                <button type="button" class="sp-ptbtn sp-ptbtn-edit"
                    onclick="openCompanyModal('companyEditModal')" @disabled(! $selectedCompany)
                    @if (! $selectedCompany) title="Pilih PT terlebih dahulu" @endif>
                    Edit PT
                </button>

                <button type="button" class="sp-ptbtn sp-ptbtn-del"
                    onclick="openCompanyModal('companyDeleteModal')" @disabled(! $selectedCompany)
                    @if (! $selectedCompany) title="Pilih PT terlebih dahulu" @endif>
                    Hapus PT
                </button>

                @if ($cari || $statusFilter || $companyFilter || $programmerFilter || $weeklyFilter || $projectFilter || $pmFilter)
                    <a href="{{ route('pembimbing.orders.index', ['jenis' => 'bug']) }}" class="sp-resetbtn">Reset</a>
                @endif

                @if ($selectedCompany)
                    <span class="sp-muted" style="font-size:11px;">
                        PT terpilih: <b>{{ strtoupper($selectedCompany->singkatan) }}</b>
                    </span>
                @endif

            </form>

            @if ($selectedCompany)
                <form id="companyDeleteForm" method="POST"
                    action="{{ route('pembimbing.testing.company.destroy', $selectedCompany) }}">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="redirect" value="orders">
                </form>
            @endif

            @if ($orders->count() > 0)

                <div class="sp-wrap">
                    <table class="sp-table sp-table-wide">

                        <thead>
                            <tr>
                                <th>No Order</th>
                                <th>PT</th>
                                <th>Modul</th>
                                <th>Feature</th>
                                <th>Level</th>
                                <th>Priority</th>
                                <th>Programmer</th>
                                <th>PM</th>
                                <th>Deadline</th>
                                <th>Status</th>
                                <th>Weekly Meeting</th>
                                <th style="text-align:right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($orders as $order)

                                @php
                                    $rowClass = match ($order->status) {
                                        'commit' => 'sp-row-commit',
                                        'dev' => 'sp-row-dev',
                                        'live' => 'sp-row-live',
                                        default => 'sp-row-ongoing',
                                    };

                                    $statusClass = match ($order->status) {
                                        'commit' => 'sp-s-commit',
                                        'dev' => 'sp-s-dev',
                                        'live' => 'sp-s-live',
                                        default => 'sp-s-ongoing',
                                    };

                                    $weeklyClass = $order->weeklyStatusCssClass();

                                    $priorityClass = match ($order->priority) {
                                        'High' => 'sp-chip-rose',
                                        'Medium' => 'sp-chip-amber',
                                        default => '',
                                    };
                                @endphp

                                <tr class="{{ $rowClass }}">

                                    <td class="sp-order-no">{{ $order->no_order }}</td>

                                    <td><span class="sp-pt">{{ $order->testingCompany->singkatan ?? '-' }}</span></td>

                                    <td class="sp-fitur">{{ $order->modul }}</td>

                                    <td>{{ $order->feature }}</td>

                                    <td><span class="sp-chip sp-chip-blue">{{ $order->level }}</span></td>

                                    <td><span class="sp-chip {{ $priorityClass }}">{{ $order->priority }}</span></td>

                                    <td class="{{ $order->programmer ? '' : 'sp-muted' }}">
                                        {{ $order->programmer->name ?? 'Belum di-assign' }}
                                    </td>

                                    <td class="{{ $order->creator ? 'sp-nowrap' : 'sp-muted sp-nowrap' }}">
                                        {{ $order->creator->name ?? '-' }}
                                    </td>

                                    <td style="white-space:nowrap">
                                        {{ $order->deadline?->format('d/m/Y') ?? '-' }}
                                    </td>

                                    <td>
                                        <span class="sp-status {{ $statusClass }}">{{ $order->statusLabel() }}</span>
                                    </td>

                                    <td>
                                        <span
                                            class="sp-status {{ $weeklyClass }}">{{ $order->weeklyStatusLabel() }}</span>
                                    </td>

                                    <td class="sp-aksi">
                                        <div class="sp-aksi-wrap">
                                            <a href="{{ route('pembimbing.orders.show', $order) }}" class="sp-btn sp-view"
                                                title="Detail" aria-label="Detail">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </a>

                                            <a href="{{ route('pembimbing.orders.edit', $order) }}" class="sp-btn sp-edit"
                                                title="Edit" aria-label="Edit">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4z" />
                                                </svg>
                                            </a>

                                            {{-- HAPUS --}}
                                            <form method="POST"
                                                action="{{ route('pembimbing.orders.destroy', $order) }}"
                                                data-confirm="Yakin ingin menghapus order ini? Semua lampiran, riwayat progres, dan diskusi akan ikut terhapus.">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="sp-btn sp-del" title="Hapus"
                                                    aria-label="Hapus">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>
                </div>

                <x-compact-pager :paginator="$orders" noun="order" />

            @else

                {{-- KOSONG --}}
                <div class="sp-empty">
                    <div class="sp-empty-ico">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                            <rect x="9" y="3" width="6" height="4" rx="1" />
                            <path stroke-linecap="round" d="M9 12h6M9 16h4" />
                        </svg>
                    </div>

                    @if ($cari || $statusFilter || $companyFilter)
                        <h4>Tidak ada order yang cocok</h4>
                        <p>Coba ubah kata kunci atau filter yang dipilih.</p>
                    @else
                        <h4>Belum ada order</h4>
                        <p>Approve temuan tester untuk membuat order pertama.</p>
                    @endif
                </div>

            @endif

        </div>

        {{-- MODAL TAMBAH PT --}}
        <div id="companyCreateModal" class="fixed inset-0 z-50 hidden bg-slate-950/50 p-4">
            <div class="min-h-full flex items-center justify-center">
                <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-5">

                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Tambah PT</h3>
                            <p class="text-xs text-slate-500 mt-1">PT baru langsung bisa dipilih tester.</p>
                        </div>

                        <button type="button" onclick="closeCompanyModal('companyCreateModal')"
                            class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200">&times;</button>
                    </div>

                    <form method="POST" action="{{ route('pembimbing.testing.company.store') }}">
                        @csrf
                        <input type="hidden" name="redirect" value="orders">

                        <div class="mb-3">
                            <label for="createCompanyNama" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Nama PT <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="createCompanyNama" name="nama_pt"
                                value="{{ old('nama_pt') }}" required
                                class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                        </div>

                        <div class="mb-4">
                            <label for="createCompanySingkatan"
                                class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Singkatan <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="createCompanySingkatan" name="singkatan"
                                value="{{ old('singkatan') }}" maxlength="20" required
                                class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm uppercase">
                        </div>

                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="closeCompanyModal('companyCreateModal')"
                                class="px-4 py-2 rounded-lg border border-slate-300 text-slate-600 text-sm font-semibold">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                                Tambah PT
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

        {{-- MODAL EDIT PT --}}
        <div id="companyEditModal" class="fixed inset-0 z-50 hidden bg-slate-950/50 p-4">
            <div class="min-h-full flex items-center justify-center">
                <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-5">

                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Edit PT</h3>
                            <p class="text-xs text-slate-500 mt-1">Perbaiki nama atau singkatan perusahaan.</p>
                        </div>

                        <button type="button" onclick="closeCompanyModal('companyEditModal')"
                            class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200">&times;</button>
                    </div>

                    <form id="companyEditForm" method="POST"
                        action="{{ $selectedCompany ? route('pembimbing.testing.company.update', $selectedCompany) : '#' }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="redirect" value="orders">

                        <div class="mb-3">
                            <label for="editCompanyNama" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Nama PT <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="editCompanyNama" name="nama_pt"
                                value="{{ old('nama_pt', $selectedCompany?->nama_pt) }}" required
                                class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                        </div>

                        <div class="mb-4">
                            <label for="editCompanySingkatan"
                                class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Singkatan <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="editCompanySingkatan" name="singkatan"
                                value="{{ old('singkatan', $selectedCompany?->singkatan) }}" maxlength="20" required
                                class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm uppercase">
                        </div>

                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="closeCompanyModal('companyEditModal')"
                                class="px-4 py-2 rounded-lg border border-slate-300 text-slate-600 text-sm font-semibold">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-4 py-2 rounded-lg bg-amber-500 text-white text-sm font-semibold hover:bg-amber-600">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

        @if ($selectedCompany)
            {{-- MODAL KONFIRMASI HAPUS PT --}}
            <div id="companyDeleteModal" class="fixed inset-0 z-50 hidden bg-slate-950/50 p-4">
                <div class="min-h-full flex items-center justify-center">
                    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-5">

                        <div
                            class="w-11 h-11 rounded-xl bg-red-50 text-red-600 flex items-center justify-center mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v4m0 4h.01M10.3 3.6L2.5 17a1.9 1.9 0 001.6 2.9h15.8a1.9 1.9 0 001.6-2.9L13.7 3.6a1.9 1.9 0 00-3.4 0z" />
                            </svg>
                        </div>

                        <h3 class="text-base font-bold text-slate-900">Hapus PT ini?</h3>

                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                            PT <b class="text-slate-700">{{ $selectedCompany->nama_pt }}</b>
                            ({{ strtoupper($selectedCompany->singkatan) }}) akan dihapus permanen dan tidak
                            bisa dikembalikan. PT yang masih memiliki laporan Bug / Request tidak dapat
                            dihapus.
                        </p>

                        <div class="flex justify-end gap-2 mt-5">
                            <button type="button" onclick="closeCompanyModal('companyDeleteModal')"
                                class="px-4 py-2 rounded-lg border border-slate-300 text-slate-600 text-sm font-semibold">
                                Batal
                            </button>
                            <button type="submit" form="companyDeleteForm"
                                class="px-4 py-2 rounded-lg bg-red-600 text-white text-sm font-semibold hover:bg-red-700">
                                Ya, Hapus PT
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        @endif

        <script>
            function openCompanyModal(id) {
                const modal = document.getElementById(id);

                if (!modal) {
                    return;
                }

                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function closeCompanyModal(id) {
                document.getElementById(id)?.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            ['companyCreateModal', 'companyEditModal', 'companyDeleteModal'].forEach(function (id) {
                document.getElementById(id)?.addEventListener('click', function (event) {
                    if (event.target === this) {
                        closeCompanyModal(id);
                    }
                });
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeCompanyModal('companyCreateModal');
                    closeCompanyModal('companyEditModal');
                    closeCompanyModal('companyDeleteModal');
                }
            });
        </script>

    @else

        <div class="sp-card">

            {{-- HEADER KARTU: judul daftar --}}
            <div class="sp-head">
                <div class="sp-head-title">
                    Daftar Req / Saran
                    <span class="sp-head-count">{{ $saran->total() }}</span>
                </div>
            </div>

            {{-- FILTER: pencarian & status --}}
            <form method="GET" action="{{ route('pembimbing.orders.index') }}" class="sp-filter">

                <input type="hidden" name="jenis" value="saran">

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
                        placeholder="Cari PT / fitur / temuan / saran..." class="sp-input">
                </div>

                <select name="status" class="sp-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    @foreach (['menunggu_review' => 'Menunggu Review', 'disetujui' => 'Disetujui', 'perlu_revisi' => 'Perlu Revisi'] as $value => $label)
                        <option value="{{ $value }}" @selected($statusFilter === $value)>{{ $label }}</option>
                    @endforeach
                </select>

                <button type="submit" class="sp-gobtn">Cari</button>

                @if ($cari || $statusFilter)
                    <a href="{{ route('pembimbing.orders.index', ['jenis' => 'saran']) }}" class="sp-resetbtn">Reset</a>
                @endif

            </form>

            @if ($saran->count() > 0)

                <div class="sp-wrap">
                    <table class="sp-table sp-table-wide">

                        <thead>
                            <tr>
                                <th class="sp-no">No</th>
                                <th>PT</th>
                                <th>Fitur</th>
                                <th>Temuan</th>
                                <th>Saran</th>
                                <th>Status</th>
                                <th>Catatan PM</th>
                                <th>Dibuat oleh</th>
                                <th style="text-align:right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($saran as $index => $item)

                                @php
                                    $rowClass = match ($item->status) {
                                        'disetujui' => 'sp-row-disetujui',
                                        'perlu_revisi' => 'sp-row-revisi',
                                        default => 'sp-row-menunggu',
                                    };

                                    $statusClass = match ($item->status) {
                                        'disetujui' => 'sp-s-disetujui',
                                        'perlu_revisi' => 'sp-s-revisi',
                                        default => 'sp-s-menunggu',
                                    };

                                    $catatanTerbaru = $item->catatanPembimbing->sortByDesc('updated_at')->first();
                                @endphp

                                <tr class="{{ $rowClass }}">

                                    <td class="sp-no">{{ $saran->firstItem() + $index }}</td>

                                    <td><span class="sp-pt">{{ $item->pt }}</span></td>

                                    <td class="sp-fitur">{{ $item->fitur }}</td>

                                    <td class="sp-teks">
                                        <div class="sp-clamp">{{ $item->temuan }}</div>
                                    </td>

                                    <td class="sp-teks">
                                        <div class="sp-clamp">{{ $item->saran }}</div>
                                    </td>

                                    <td><span class="sp-status {{ $statusClass }}">{{ $item->statusLabel() }}</span></td>

                                    <td class="sp-teks">
                                        @if ($catatanTerbaru)
                                            <div class="sp-clamp" title="{{ $catatanTerbaru->catatan }}">
                                                {{ $catatanTerbaru->catatan }}
                                            </div>
                                        @else
                                            <span class="sp-muted">-</span>
                                        @endif
                                    </td>

                                    <td class="sp-oleh">
                                        <b>{{ $item->user->name ?? '-' }}</b>
                                        <span>&bull; {{ $item->created_at->diffForHumans() }}</span>
                                    </td>

                                    <td class="sp-aksi">
                                        <div class="sp-aksi-wrap">
                                            <button type="button" class="sp-btn sp-view"
                                                onclick="openDetail({{ $item->id }})" title="Lihat detail"
                                                aria-label="Lihat detail">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>
                </div>

                <x-compact-pager :paginator="$saran" noun="saran" />

            @else

                <div class="sp-empty">
                    <div class="sp-empty-ico">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 18h5M10 21h4" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 15.5c-1.25-1-2-2.53-2-4.25a6 6 0 1112 0c0 1.72-.75 3.25-2 4.25-.8.64-1 1.18-1 2H9c0-.82-.2-1.36-1-2z" />
                        </svg>
                    </div>

                    @if ($cari || $statusFilter)
                        <h4>Tidak ada saran yang cocok</h4>
                        <p>Coba ubah kata kunci atau status yang dipilih.</p>
                    @else
                        <h4>Belum ada saran</h4>
                        <p>Saran perbaikan dari Tester akan muncul di sini.</p>
                    @endif
                </div>

            @endif

        </div>

        <x-saran-detail-modals :saran="$saran" :can-review="true" />

    @endif

@endsection
