@extends('layouts.workflow')

@section('title', $reopen ? 'Buka Kembali Order' : ($order || $testing ? 'Lihat Order' : 'Buat Order'))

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

        $modulOptions = $moduls->mapWithKeys(fn ($modul) => [
            $modul->nama => [
                'label' => $modul->nama,
                'aside' => view('partials.modul-hapus-button', ['modul' => $modul])->render(),
            ],
        ])->all();
    @endphp

    <div class="{{ $order ? 'max-w-3xl' : 'max-w-4xl' }} mx-auto">
        <div class="mb-4">
            <a href="{{ $reopen ? route('pembimbing.orders.show', $order) : ($testing && ! $order ? \App\Support\ListPagination::url('pembimbing.temuan.index') : \App\Support\ListPagination::url('pembimbing.orders.index')) }}"
                class="text-xs font-semibold text-blue-600 hover:text-blue-800">
                &larr; {{ $reopen ? 'Kembali ke detail order' : 'Kembali ke '.($testing && ! $order ? 'daftar temuan' : 'daftar order') }}
            </a>

            @if ($order)
                <p class="text-sm text-slate-500 mt-1">Nomor order: <strong>{{ $order->no_order }}</strong></p>
            @else
                <p class="text-sm text-slate-500 mt-1">
                    Nomor order dibuat otomatis dengan format <strong>SINGKATANPT-TANGGAL-URUTAN</strong>.
                </p>
            @endif
        </div>

        @if ($reopen)
            <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                Order <strong>{{ $order->no_order }}</strong> akan dibuka kembali ke <strong>Ongoing</strong>.
                Data order sudah terisi sesuai order ini; silakan sesuaikan bila perlu lalu simpan.
                Order akan masuk ke menu <strong>Bug / Request</strong> programmer yang ditugaskan
                dan status weekly meeting otomatis menjadi <strong>Bug</strong>.
            </div>
        @elseif ($order)
            <div class="mb-4 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                Menampilkan data order <strong>{{ $order->no_order }}</strong>
                dari temuan <strong>{{ $testing?->tester_name ?? '-' }}</strong>
                ({{ $testing?->testingCompany->nama_pt ?? $order->testingCompany->nama_pt ?? '-' }}).
                Silakan sesuaikan lalu simpan perubahan.
            </div>
        @elseif ($testing)
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                Tinjau order dari temuan <strong>{{ $testing->tester_name }}</strong>
                ({{ $testing->testingCompany->nama_pt ?? '-' }}).
                Setelah data sesuai, klik <strong>Approve</strong> untuk membuat order atau <strong>Tolak</strong> bila temuan tidak dilanjutkan.
            </div>
        @endif

        <form id="form-order"
            action="{{ $reopen ? route('pembimbing.orders.reopen', $order) : ($order ? route('pembimbing.orders.update', $order) : route('pembimbing.orders.store')) }}"
            method="POST" enctype="multipart/form-data"
            class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 sm:p-6 space-y-5">
            @csrf

            @if ($reopen)
                {{-- Buka kembali memakai POST, bukan pembaruan order biasa. --}}
            @elseif ($order)
                @method('PUT')
            @elseif ($testing)
                <input type="hidden" name="testing_id" value="{{ $testing->id }}">
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-searchable-select name="testing_company_id" label="Perusahaan" :options="$companyOptions"
                    :selected="old('testing_company_id', $order?->testing_company_id ?? $testing?->testing_company_id ?? $selectedCompanyId ?? '')"
                    placeholder="Pilih PT" search-placeholder="Cari perusahaan..." required
                    required-message="Perusahaan wajib dipilih." />

                <div>
                    <label for="project_id" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Project <span class="font-normal text-slate-500">(opsional)</span>
                    </label>

                    <select id="project_id" name="project_id"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Tanpa Project</option>
                        @foreach ($projectOptions as $projectId => $projectOption)
                            <option value="{{ $projectId }}"
                                data-company-id="{{ $projectOption['company_id'] ?? '' }}"
                                data-klien-baru="{{ $projectOption['klien_baru'] ? '1' : '0' }}"
                                @selected((string) old('project_id', $order?->project_id ?? '') === (string) $projectId)>
                                {{ $projectOption['label'] }}
                            </option>
                        @endforeach
                    </select>

                    <p class="text-[11px] text-slate-500 mt-1">
                        Pilih Project terbuka milik PT yang dipilih.
                    </p>

                    @error('project_id')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <x-searchable-select name="assigned_programmer_id" label="Assign Programmer" :options="$programmerOptions"
                    :selected="old('assigned_programmer_id', $order?->assigned_programmer_id)"
                    placeholder="Belum di-assign" search-placeholder="Cari programmer..." />

                <div>
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <label for="modul" class="block text-sm font-semibold text-slate-700">Modul <span class="text-red-500">*</span></label>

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

                    <x-searchable-select name="modul" id="modul" label="Modul" :options="$modulOptions"
                        :show-label="false" :selected="old('modul', $order?->modul ?? $testing?->modul ?? '')"
                        placeholder="Pilih modul" search-placeholder="Cari modul..." required
                        required-message="Modul wajib dipilih."
                        empty-message="Belum ada modul. Tambahkan modul baru terlebih dahulu." />

                    <p class="text-[11px] text-slate-500 mt-1">
                        Pilih modul dari daftar, atau tambahkan modul baru.
                    </p>

                </div>

                <div>
                    <label for="feature" class="block text-sm font-semibold text-slate-700 mb-1.5">Feature <span class="text-red-500">*</span></label>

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
                    <label for="level" class="block text-sm font-semibold text-slate-700 mb-1.5">Level <span class="text-red-500">*</span></label>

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
                    <label for="priority" class="block text-sm font-semibold text-slate-700 mb-1.5">Priority <span class="text-red-500">*</span></label>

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
                        Penjelasan <span class="text-red-500">*</span>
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
                <a href="{{ $reopen ? route('pembimbing.orders.show', $order) : ($order ? \App\Support\ListPagination::url('pembimbing.orders.index') : ($testing ? \App\Support\ListPagination::url('pembimbing.temuan.index') : \App\Support\ListPagination::url('pembimbing.orders.index'))) }}"
                    class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold text-center hover:bg-slate-50">
                    {{ $reopen || $order ? 'Kembali' : 'Batal' }}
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
                        {{ $reopen ? 'Simpan & Buka Kembali (Ongoing)' : ($order ? 'Simpan Perubahan' : 'Simpan Order') }}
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
                method="POST" hidden>
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    </div>

    @include('pembimbing.orders.partials.filter-project-script')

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
    </script>
@endsection
