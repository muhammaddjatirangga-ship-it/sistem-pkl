@extends('layouts.workflow')

@section('title', 'Master Feature')

@php $active = 'orders'; @endphp

@push('styles')
    <x-bug-request-styles />

    <style>
        .ft-toolbar { display: flex; flex-wrap: wrap; gap: 8px; }
        .ft-btn { display: inline-flex; align-items: center; gap: 6px; height: 32px; padding: 0 14px; border: 1px solid #d9dde3; border-radius: 7px; background: #fff; color: #334155; font-size: 11.5px; font-weight: 600; text-decoration: none; cursor: pointer; transition: background .15s, border-color .15s, color .15s; }
        .ft-btn:hover { background: #f1f5f9; border-color: #cbd5e1; }
        .ft-btn-add { border-color: #1769e0; background: #1769e0; color: #fff !important; box-shadow: 0 2px 6px rgba(23, 105, 224, .25); }
        .ft-btn-add:hover { background: #0f55bd; border-color: #0f55bd; }

        .ft-form { display: none; padding: 12px 14px; background: #f8fafc; border-bottom: 1px solid #eef0f3; }
        .ft-form.is-open { display: block; }
        .ft-form-row { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
        .ft-input { flex: 1 1 240px; height: 32px; padding: 0 10px; font-size: 12px; color: #1f2937; background: #fff; border: 1px solid #d9dde3; border-radius: 6px; outline: none; transition: border-color .15s, box-shadow .15s; }
        .ft-input:focus { border-color: #1769e0; box-shadow: 0 0 0 3px rgba(23, 105, 224, .15); }
        .ft-submit { height: 32px; padding: 0 16px; border: 0; border-radius: 6px; background: #1769e0; color: #fff; font-size: 11.5px; font-weight: 600; cursor: pointer; }
        .ft-submit:hover { background: #0f55bd; }
        .ft-cancel { height: 32px; padding: 0 14px; border: 1px solid #d9dde3; border-radius: 6px; background: #fff; color: #64748b; font-size: 11.5px; font-weight: 600; cursor: pointer; }
        .ft-cancel:hover { background: #f1f5f9; }
        .ft-error { margin: 6px 0 0; font-size: 11.5px; color: #dc2626; }

        .ft-perpage { display: flex; align-items: center; gap: 6px; font-size: 11.5px; color: #475569; }
        .ft-perpage .sp-select { min-width: 92px; }
        .ft-jumlah { width: 66px; height: 28px; padding: 0 8px; font-size: 12px; color: #1f2937; background: #fff; border: 1px solid #d9dde3; border-radius: 6px; outline: none; }
        .ft-jumlah:focus { border-color: #1769e0; box-shadow: 0 0 0 3px rgba(23, 105, 224, .15); }

        .ft-name { font-weight: 600; color: #1f2937; min-width: 200px; }
        .ft-date { color: #64748b; white-space: nowrap; }
        .ft-edit-form { display: flex; flex-direction: column; gap: 12px; padding: 14px; }
        .ft-edit-form .ft-input { flex: none; width: 100%; height: 36px; }
        .dm-hint { margin: 0; }
    </style>
@endpush

@section('content')
    <div class="max-w-5xl mx-auto">

        <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
            <div>
                <a href="{{ route('pembimbing.orders.create') }}"
                    class="text-xs font-semibold text-blue-600 hover:text-blue-800">&larr; Kembali ke Buat Order</a>

                <h1 class="text-xl font-bold text-slate-900 mt-2">Master Feature</h1>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola pilihan feature yang muncul pada dropdown Feature di form Buat Order.
                </p>
            </div>

            <div class="ft-toolbar">
                <a href="{{ route('pembimbing.features.print', request()->only('cari')) }}" target="_blank"
                    rel="noopener" class="ft-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6 9V3h12v6M6 18H4a2 2 0 01-2-2v-4a2 2 0 012-2h16a2 2 0 012 2v4a2 2 0 01-2 2h-2" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 14h12v7H6z" />
                    </svg>
                    Print Data
                </a>

                <button type="button" class="ft-btn ft-btn-add" onclick="toggleFormFeature()">
                    <span style="font-size:14px;line-height:1">+</span>
                    Tambah Data
                </button>
            </div>
        </div>

        <div class="sp-card">

            <div class="sp-head">
                <div class="sp-head-title">
                    Daftar Feature
                    <span class="sp-head-count">{{ $features->total() }}</span>
                </div>

                <span class="text-[11px] text-slate-500">
                    Halaman {{ $features->currentPage() }} dari {{ max(1, $features->lastPage()) }}
                </span>
            </div>

            {{-- NEW DATA --}}
            <form id="form-feature" action="{{ route('pembimbing.features.store') }}" method="POST"
                class="ft-form {{ $errors->any() ? 'is-open' : '' }}">
                @csrf

                <div class="ft-form-row">
                    <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Button"
                        required class="ft-input" autocomplete="off">

                    <button type="submit" class="ft-submit">Simpan Data</button>

                    <button type="button" class="ft-cancel" onclick="toggleFormFeature(false)">Batal</button>
                </div>

                @error('nama')
                    <p class="ft-error">{{ $message }}</p>
                @enderror
            </form>

            {{-- FILTER + PAGINASI --}}
            <form method="GET" action="{{ route('pembimbing.features.index') }}" class="sp-filter">

                <div class="sp-search">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="M21 21l-4.3-4.3" />
                    </svg>
                    <input type="text" name="cari" value="{{ $cari }}" autocomplete="off"
                        placeholder="Cari nama feature..." class="sp-input">
                </div>

                <div class="ft-perpage">
                    <label for="show">Tampil</label>

                    <select id="show" name="show" class="sp-select" onchange="toggleJumlah(this)">
                        @foreach ($perPageOptions as $option)
                            <option value="{{ $option }}" @selected($show === (string) $option)>{{ $option }}</option>
                        @endforeach

                        <option value="all" @selected($show === 'all')>Semua</option>
                        <option value="other" @selected($show === 'other')>Other</option>
                    </select>

                    <input type="number" id="jumlah" name="jumlah" min="1" max="500"
                        value="{{ $show === 'other' ? $perPage : '' }}"
                        class="ft-jumlah {{ $show === 'other' ? '' : 'hidden' }}" placeholder="Jumlah">

                    <span>data</span>
                </div>

                <button type="submit" class="sp-gobtn">Cari</button>

                @if ($cari !== '' || $show !== '10')
                    <a href="{{ route('pembimbing.features.index') }}" class="sp-reset">Reset</a>
                @endif
            </form>

            @if ($features->count() > 0)

                <div class="sp-wrap">
                    <table class="sp-table">

                        <thead>
                            <tr>
                                <th class="sp-no">No</th>
                                <th>Nama Feature</th>
                                <th>Dipakai di Order</th>
                                <th>Dibuat</th>
                                <th style="text-align:right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($features as $index => $feature)
                                <tr>
                                    <td class="sp-no">{{ $features->firstItem() + $index }}</td>

                                    <td class="ft-name">{{ $feature->nama }}</td>

                                    <td>
                                        <span class="sp-chip sp-chip-blue">{{ $feature->orders_count }} order</span>
                                    </td>

                                    <td class="ft-date">{{ $feature->created_at?->format('d/m/Y') ?? '-' }}</td>

                                    <td class="sp-aksi">
                                        <div class="sp-aksi-wrap">
                                            <button type="button" class="sp-btn sp-edit" title="Edit Data"
                                                aria-label="Edit Data" data-id="{{ $feature->id }}"
                                                data-nama="{{ $feature->nama }}" onclick="openEditFeature(this)">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4z" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

                <x-compact-pager :paginator="$features" noun="feature" />

            @else

                <div class="sp-empty">
                    <div class="sp-empty-ico">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 7h16M4 12h16M4 17h10" />
                        </svg>
                    </div>

                    @if ($cari !== '')
                        <h4>Feature tidak ditemukan</h4>
                        <p>Coba ubah kata kunci pencarian.</p>
                    @else
                        <h4>Belum ada feature</h4>
                        <p>Tambahkan feature agar bisa dipilih saat membuat order.</p>
                    @endif
                </div>

            @endif

        </div>
    </div>

    {{-- EDIT DATA --}}
    <div id="modal-edit-feature" class="dm-overlay" onclick="if (event.target === this) closeEditFeature()">
        <div class="dm-dialog" style="max-width: 26rem;">
            <div class="dm-head">
                <h2 class="dm-title">Edit Data Feature</h2>

                <button type="button" class="dm-x" onclick="closeEditFeature()" aria-label="Tutup">
                    &times;
                </button>
            </div>

            <form id="form-edit-feature" method="POST" class="ft-edit-form">
                @csrf
                @method('PUT')

                <div>
                    <label for="edit-nama" class="dm-field-label">
                        Nama Feature <span class="dm-req">*</span>
                    </label>

                    <input type="text" id="edit-nama" name="nama" class="ft-input" required
                        autocomplete="off">

                    <p class="dm-hint">
                        Nama baru otomatis dipakai pada order yang memakai feature ini.
                    </p>
                </div>

                <div class="dm-actions" style="gap: 6px;">
                    <button type="button" class="dm-btn" onclick="closeEditFeature()">Batal</button>
                    <button type="submit" class="dm-submit">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleFormFeature(force) {
            const form = document.getElementById('form-feature');

            if (!form) {
                return;
            }

            const isOpen = typeof force === 'boolean' ? force : !form.classList.contains('is-open');

            form.classList.toggle('is-open', isOpen);

            if (isOpen) {
                form.querySelector('input[name="nama"]').focus();
            }
        }

        function toggleJumlah(select) {
            const input = document.getElementById('jumlah');
            const isOther = select.value === 'other';

            input.classList.toggle('hidden', !isOther);

            if (isOther) {
                input.focus();
            }
        }

        function openEditFeature(button) {
            const form = document.getElementById('form-edit-feature');
            const url = "{{ route('pembimbing.features.update', ['feature' => '__FEATURE__']) }}";

            form.action = url.replace('__FEATURE__', button.dataset.id);
            document.getElementById('edit-nama').value = button.dataset.nama;
            document.getElementById('modal-edit-feature').classList.add('is-open');
            document.getElementById('edit-nama').focus();
        }

        function closeEditFeature() {
            document.getElementById('modal-edit-feature').classList.remove('is-open');
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeEditFeature();
            }
        });

        @if (request('baru'))
            toggleFormFeature(true);
        @endif
    </script>
@endsection
