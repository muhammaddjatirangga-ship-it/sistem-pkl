@extends('layouts.workflow')

@section('title', $order || $testing ? 'Lihat Order' : 'Buat Order')

@php $active = 'orders'; @endphp

@push('styles')
    <style>
        #modul-options li[hidden] {
            display: none;
        }
    </style>
@endpush

@section('content')
    @php
        $companyOptions = $companies->mapWithKeys(fn ($company) => [
            $company->id => $company->nama_pt.' ('.strtoupper($company->singkatan).')',
        ])->all();

        $programmerOptions = $programmers->mapWithKeys(fn ($programmer) => [
            $programmer->id => $programmer->name,
        ])->all();
    @endphp

    <div class="{{ $order ? 'max-w-3xl' : 'max-w-4xl' }} mx-auto">
        <div class="mb-4">
            <a href="{{ $testing && ! $order ? route('pembimbing.temuan.index') : route('pembimbing.orders.index') }}"
                class="text-xs font-semibold text-blue-600 hover:text-blue-800">&larr; Kembali ke {{ $testing && ! $order ? 'daftar temuan' : 'daftar order' }}</a>

            <h1 class="text-xl font-bold text-slate-900 mt-2">{{ $order || $testing ? 'Lihat Order' : 'Buat Order' }}</h1>
            @if ($order)
                <p class="text-sm text-slate-500 mt-1">Nomor order: <strong>{{ $order->no_order }}</strong></p>
            @else
                <p class="text-sm text-slate-500 mt-1">
                    Nomor order dibuat otomatis dengan format <strong>SINGKATANPT-TANGGAL-URUTAN</strong>.
                </p>
            @endif
        </div>

        @if ($order)
            <div class="mb-4 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                Menampilkan data order <strong>{{ $order->no_order }}</strong>
                dari temuan <strong>{{ $testing?->tester_name ?? '-' }}</strong>
                ({{ $testing?->testingCompany->nama_pt ?? $order->testingCompany->nama_pt ?? '-' }}).
                Silakan sesuaikan lalu simpan perubahan.
            </div>
        @elseif ($testing)
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                Order dibuat dari temuan <strong>{{ $testing->tester_name }}</strong>
                ({{ $testing->testingCompany->nama_pt ?? '-' }}).
                Data sudah terisi, silakan sesuaikan sebelum disimpan.
            </div>
        @endif

        <form id="form-order"
            action="{{ $order ? route('pembimbing.orders.update', $order) : route('pembimbing.orders.store') }}"
            method="POST" enctype="multipart/form-data"
            class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 sm:p-6 space-y-5">
            @csrf

            @if ($order)
                @method('PUT')
            @elseif ($testing)
                <input type="hidden" name="testing_id" value="{{ $testing->id }}">
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-searchable-select name="testing_company_id" label="Perusahaan" :options="$companyOptions"
                    :selected="old('testing_company_id', $order?->testing_company_id ?? $testing?->testing_company_id ?? '')"
                    placeholder="Pilih PT" search-placeholder="Cari perusahaan..." required
                    required-message="Perusahaan wajib dipilih." />

                <x-searchable-select name="assigned_programmer_id" label="Assign Programmer" :options="$programmerOptions"
                    :selected="old('assigned_programmer_id', $order?->assigned_programmer_id)"
                    placeholder="Belum di-assign" search-placeholder="Cari programmer..." />

                <div>
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <label for="modul" class="block text-sm font-semibold text-slate-700">Modul</label>

                        <button type="button" id="btn-tambah-modul" aria-controls="modul-add"
                            aria-expanded="{{ $errors->has('nama') ? 'true' : 'false' }}"
                            class="text-xs font-semibold text-blue-600 hover:text-blue-800">
                            + Tambah Modul
                        </button>
                    </div>

                    {{-- Form tambah modul dipisah dari form order (atribut form) agar tidak bersarang. --}}
                    <div id="modul-add"
                        class="mb-2 items-center gap-2 rounded-lg border border-dashed border-blue-200 bg-blue-50/60 p-2 {{ $errors->has('nama') ? 'flex' : 'hidden' }}">
                        <input type="text" name="nama" form="form-tambah-modul" value="{{ old('nama') }}"
                            placeholder="Nama modul baru" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500">

                        <button type="submit" form="form-tambah-modul"
                            class="whitespace-nowrap rounded-lg border border-blue-200 bg-blue-100 px-3 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-200">
                            Simpan
                        </button>
                    </div>

                    @error('nama')
                        <p class="text-xs text-red-600 mb-1.5">{{ $message }}</p>
                    @enderror

                    <div id="modul-select" class="relative">
                        <input type="hidden" name="modul" id="modul"
                            value="{{ old('modul', $order?->modul ?? $testing?->modul ?? '') }}">

                        <button type="button" id="btn-modul" aria-haspopup="listbox" aria-expanded="false"
                            aria-controls="modul-options"
                            class="flex w-full items-center justify-between gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-left text-sm focus:border-blue-500 focus:ring-blue-500">
                            <span id="modul-label"
                                class="{{ old('modul', $order?->modul ?? $testing?->modul ?? '') ? 'text-slate-900' : 'text-slate-400' }}">
                                {{ old('modul', $order?->modul ?? $testing?->modul ?? '') ?: 'Pilih modul' }}
                            </span>

                            <span class="text-[10px] text-slate-500">&#9662;</span>
                        </button>

                        <div id="modul-options" hidden
                            class="absolute z-20 mt-1.5 w-full overflow-hidden rounded-lg border border-slate-200 bg-white shadow-lg">
                            <input type="text" id="modul-search" placeholder="Cari modul..." autocomplete="off"
                                aria-label="Cari modul"
                                class="w-full border-0 border-b border-slate-200 px-3 py-2 text-sm focus:border-blue-500 focus:ring-0">

                            <ul role="listbox" aria-label="Daftar modul" class="max-h-56 overflow-y-auto py-1">
                                @forelse ($moduls as $modul)
                                    {{-- Utility display sengaja tidak dipasang di <li> agar atribut
                                         hidden (dipakai saat pencarian) tetap menyembunyikan baris. --}}
                                    <li>
                                        <div class="flex items-center gap-2 px-1 py-0.5">
                                            <button type="button" role="option" data-modul="{{ $modul->nama }}"
                                                class="modul-option flex-1 rounded-md px-2 py-1.5 text-left text-sm text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                                                {{ $modul->nama }}
                                            </button>

                                            <button type="submit" form="form-hapus-modul-{{ $modul->id }}"
                                                class="rounded-md border border-red-200 bg-red-50 px-2 py-1 text-[11px] font-semibold text-red-700 hover:bg-red-100">
                                                Hapus
                                            </button>
                                        </div>
                                    </li>
                                @empty
                                    <li class="px-3 py-2 text-sm text-slate-500">
                                        Belum ada modul. Tambahkan modul baru terlebih dahulu.
                                    </li>
                                @endforelse
                            </ul>
                        </div>
                    </div>

                    <p class="text-xs text-red-600 mt-1" id="modul-client-error" hidden>
                        Modul wajib dipilih.
                    </p>

                    <p class="text-[11px] text-slate-500 mt-1">
                        Pilih modul dari daftar, atau tambahkan modul baru.
                    </p>

                    @error('modul')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="feature" class="block text-sm font-semibold text-slate-700 mb-1.5">Feature</label>

                    <select id="feature" name="feature" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                        @foreach ($features as $feature)
                            <option value="{{ $feature }}"
                                {{ old('feature', $order?->feature ?? $testing->feature ?? '') === $feature ? 'selected' : '' }}>
                                {{ $feature }}
                            </option>
                        @endforeach
                    </select>

                    @error('feature')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="level" class="block text-sm font-semibold text-slate-700 mb-1.5">Level</label>

                    <select id="level" name="level" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Pilih Level</option>
                        @foreach ($levels as $level)
                            <option value="{{ $level }}"
                                {{ old('level', $order?->level ?? $testing->level ?? '') === $level ? 'selected' : '' }}>
                                {{ $level }}
                            </option>
                        @endforeach
                    </select>

                    @error('level')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="priority" class="block text-sm font-semibold text-slate-700 mb-1.5">Priority</label>

                    <select id="priority" name="priority" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Pilih Priority</option>
                        @foreach ($priorities as $priority)
                            <option value="{{ $priority }}"
                                {{ old('priority', $order?->priority ?? $testing->priority ?? '') === $priority ? 'selected' : '' }}>
                                {{ $priority }}
                            </option>
                        @endforeach
                    </select>

                    @error('priority')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="laporan_testing" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Penjelasan
                    </label>

                    <textarea id="laporan_testing" name="laporan_testing" rows="5" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">{{ old('laporan_testing', $order?->laporan_testing ?? $testing->laporan_testing ?? '') }}</textarea>

                    @error('laporan_testing')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="deadline" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Deadline Order
                    </label>

                    <input type="date" id="deadline" name="deadline"
                        value="{{ old('deadline', $order?->deadline?->format('Y-m-d') ?? now()->addWeek()->format('Y-m-d')) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">

                    @error('deadline')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- BUKTI & NAMA PM: posisi sama seperti form tester. --}}
                @php
                    $buktiLama = $testing?->bukti ?: $order?->bukti;
                @endphp

                <div class="md:col-span-2">
                    <label for="bukti" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Bukti
                    </label>

                    <input type="file" id="bukti" name="bukti"
                        accept=".jpg,.jpeg,.png,.webp,.gif,.mp4,.mov,.webm"
                        class="block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">

                    <p class="text-[11px] text-slate-500 mt-1">
                        Screenshot atau video MP4. Maksimal 20 MB.
                    </p>

                    @if ($buktiLama)
                        <div class="mt-2">
                            <button type="button"
                                data-evidence-url="{{ asset('storage/'.$buktiLama) }}"
                                class="js-view-evidence text-xs font-semibold text-blue-600 hover:text-blue-800">
                                Lihat Bukti
                            </button>
                        </div>
                    @endif

                    @error('bukti')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="pm_name_display" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Nama PM (terkunci)
                        </label>

                        <input type="text" id="pm_name_display" value="{{ auth()->user()->name }}" readonly
                            class="w-full rounded-lg border border-slate-300 bg-slate-100 px-3 py-2.5 text-sm text-slate-600 cursor-not-allowed">

                        <p class="text-[11px] text-slate-500 mt-1">Terisi otomatis dari akun PM yang login.</p>
                    </div>

                    <div>
                        <label for="date_found_display" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Date Found
                        </label>

                        <input type="text" id="date_found_display"
                            value="{{ ($testing?->date_found ?? now())->format('d/m/Y') }}" readonly
                            class="w-full rounded-lg border border-slate-300 bg-slate-100 px-3 py-2.5 text-sm text-slate-600 cursor-not-allowed">

                        <p class="text-[11px] text-slate-500 mt-1">Tanggal temuan dicatat tester.</p>
                    </div>
                </div>

            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 pt-2 border-t border-slate-100">
                <a href="{{ $order ? route('pembimbing.orders.index') : ($testing ? route('pembimbing.temuan.index') : route('pembimbing.orders.index')) }}"
                    class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold text-center hover:bg-slate-50">
                    {{ $order ? 'Kembali' : 'Batal' }}
                </a>

                @if (! $order && $testing)
                    {{-- Approve / Tolak baru bisa dilakukan setelah PM meninjau order di form ini. --}}
                    <button type="submit" form="form-tolak-temuan"
                        class="px-4 py-2.5 rounded-lg border border-red-200 bg-red-50 text-red-600 text-sm font-semibold hover:bg-red-100">
                        Tolak
                    </button>

                    <button type="submit"
                        class="px-4 py-2.5 rounded-lg bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700">
                        Approve
                    </button>
                @else
                    <button type="submit"
                        class="px-4 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                        {{ $order ? 'Simpan Perubahan' : 'Simpan Order' }}
                    </button>
                @endif
            </div>
        </form>

        @if (! $order && $testing)
            {{-- Form tolak temuan, di luar form order agar tidak bersarang. --}}
            <form id="form-tolak-temuan" action="{{ route('pembimbing.temuan.reject', $testing) }}" method="POST" hidden
                data-confirm="Tolak temuan ini? Order tidak akan dibuat." data-confirm-title="Konfirmasi Tolak"
                data-confirm-button="Ya, Tolak">
                @csrf
            </form>
        @endif

        {{-- Form tambah modul baru, di luar form order. --}}
        <form id="form-tambah-modul" action="{{ route('pembimbing.modul.store') }}" method="POST" hidden>
            @csrf
        </form>

        {{-- Form hapus modul, di luar form order. --}}
        @foreach ($moduls as $modul)
            <form id="form-hapus-modul-{{ $modul->id }}" action="{{ route('pembimbing.modul.destroy', $modul) }}"
                method="POST" hidden data-confirm="Hapus modul {{ $modul->nama }}?"
                data-confirm-title="Hapus Modul?">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    </div>

    <script>
        const btnTambahModul = document.getElementById('btn-tambah-modul');
        const formTambahModul = document.getElementById('modul-add');

        function setFormTambahModulTerbuka(terbuka) {
            formTambahModul?.classList.toggle('hidden', !terbuka);
            formTambahModul?.classList.toggle('flex', terbuka);
            btnTambahModul?.setAttribute('aria-expanded', String(terbuka));
        }

        btnTambahModul?.addEventListener('click', function() {
            const terbuka = formTambahModul.classList.contains('hidden');

            setFormTambahModulTerbuka(terbuka);

            if (terbuka) {
                formTambahModul.querySelector('input[name="nama"]')?.focus();
            }
        });

        const modulSelect = document.getElementById('modul-select');
        const btnModul = document.getElementById('btn-modul');
        const modulOptions = document.getElementById('modul-options');
        const modulInput = document.getElementById('modul');
        const modulLabel = document.getElementById('modul-label');
        const modulSearch = document.getElementById('modul-search');
        const modulError = document.getElementById('modul-client-error');

        function bukaDaftarModul() {
            if (!modulOptions) {
                return;
            }

            modulOptions.removeAttribute('hidden');
            btnModul.setAttribute('aria-expanded', 'true');
            modulSearch?.focus();
        }

        function tutupDaftarModul() {
            if (!modulOptions) {
                return;
            }

            modulOptions.setAttribute('hidden', '');
            btnModul.setAttribute('aria-expanded', 'false');

            if (modulSearch) {
                modulSearch.value = '';
            }

            modulOptions.querySelectorAll('li').forEach(function(item) {
                item.removeAttribute('hidden');
            });
        }

        btnModul?.addEventListener('click', function(event) {
            event.stopPropagation();

            if (modulOptions.hasAttribute('hidden')) {
                bukaDaftarModul();
            } else {
                tutupDaftarModul();
            }
        });

        modulOptions?.querySelectorAll('.modul-option').forEach(function(option) {
            option.addEventListener('click', function() {
                const namaModul = option.dataset.modul;

                modulInput.value = namaModul;
                modulLabel.textContent = namaModul;
                modulLabel.classList.remove('text-slate-400');
                modulLabel.classList.add('text-slate-900');
                modulError?.setAttribute('hidden', '');

                tutupDaftarModul();
            });
        });

        modulSearch?.addEventListener('input', function() {
            const kataKunci = modulSearch.value.trim().toLowerCase();

            modulOptions.querySelectorAll('li').forEach(function(item) {
                const namaModul = item.querySelector('.modul-option')?.dataset.modul?.toLowerCase() ?? '';

                item.toggleAttribute('hidden', kataKunci !== '' && !namaModul.includes(kataKunci));
            });
        });

        document.addEventListener('click', function(event) {
            if (modulSelect && !modulSelect.contains(event.target)) {
                tutupDaftarModul();
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                tutupDaftarModul();
            }
        });

        document.getElementById('form-order')?.addEventListener('submit', function(event) {
            if (!modulInput || modulInput.value.trim() !== '') {
                return;
            }

            event.preventDefault();
            modulError?.removeAttribute('hidden');
            bukaDaftarModul();
        });
    </script>

    <x-evidence-modal />
@endsection
