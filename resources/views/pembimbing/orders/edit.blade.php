@extends('layouts.workflow')

@section('title', 'Edit Order')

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

        $backUrl = ($fromProject ?? false)
            ? (\App\Support\ListPagination::urlForPath((string) parse_url(route('pembimbing.projects.show', $order->project_id), PHP_URL_PATH)) ?? route('pembimbing.projects.show', $order->project_id)).'#checklist'
            : \App\Support\ListPagination::url('pembimbing.orders.index');
        $backLabel = ($fromProject ?? false) ? 'Kembali ke Checklist Project' : 'Kembali ke daftar order';
    @endphp

    <div class="max-w-3xl mx-auto">
        <div class="mb-4">
            <a href="{{ $backUrl }}"
                class="text-xs font-semibold text-blue-600 hover:text-blue-800">&larr; {{ $backLabel }}</a>

            <p class="text-sm text-slate-500 mt-1">Nomor order: <strong>{{ $order->no_order }}</strong></p>
        </div>

        <div class="mb-4 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
            Menampilkan data order <strong>{{ $order->no_order }}</strong>
            dari temuan <strong>{{ $testing?->tester_name ?? '-' }}</strong>
            ({{ $testing?->testingCompany->nama_pt ?? $order->testingCompany->nama_pt ?? '-' }}).
            Silakan sesuaikan lalu simpan perubahan.
        </div>

        <form id="form-order" action="{{ route('pembimbing.orders.update', $order) }}" method="POST"
            enctype="multipart/form-data"
            class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 sm:p-6 space-y-5">
                        @csrf
            @method('PUT')
            @if ($fromProject ?? false)
                <input type="hidden" name="return_to" value="project">
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-searchable-select name="testing_company_id" label="Perusahaan" :options="$companyOptions"
                    :selected="old('testing_company_id', $order->testing_company_id)"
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
                                @selected((string) old('project_id', $order->project_id ?? '') === (string) $projectId)>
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
                    :selected="old('assigned_programmer_id', $order->assigned_programmer_id)"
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
                        :show-label="false" :selected="old('modul', $order->modul)"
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
                                {{ old('feature', $order->feature) === $feature ? 'selected' : '' }}>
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
                                {{ old('level', $order->level) === $level ? 'selected' : '' }}>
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
                                {{ old('priority', $order->priority) === $priority ? 'selected' : '' }}>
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
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">{{ old('laporan_testing', $order->laporan_testing) }}</textarea>

                    @error('laporan_testing')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="deadline" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Deadline Order
                    </label>

                    <input type="date" id="deadline" name="deadline"
                        value="{{ old('deadline', $order->deadline?->format('Y-m-d')) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">

                    @error('deadline')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- BUKTI & NAMA PM: posisi sama seperti form tester. --}}
                {{-- Order dari temuan: bukti yang diedit adalah foto milik tester. --}}
                @php
                    $buktiLama = $testing ? $testing->bukti : $order->bukti;
                @endphp

                <div class="md:col-span-2">
                    <label for="bukti" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        {{ $testing ? 'Bukti Tester' : 'Bukti' }}
                    </label>

                    <input type="file" id="bukti" name="bukti"
                        accept=".jpg,.jpeg,.png,.webp,.gif,.mp4,.mov,.webm"
                        class="block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">

                    <p class="text-[11px] text-slate-500 mt-1">
                        Screenshot atau video MP4. Maksimal 20 MB.
                        @if ($buktiLama)
                            File yang diunggah akan menggantikan
                            {{ $testing ? 'bukti dari tester' : 'bukti lama' }}.
                        @endif
                    </p>

                    @if ($buktiLama)
                        @php
                            // Catatan yang menyertai bukti lama order / temuan ini.
                            $buktiLamaNotes = collect([
                                [
                                    'label' => $testing ? 'Penjelasan Temuan' : 'Penjelasan Order',
                                    'meta' => $testing ? $testing->tester_name : $order->no_order,
                                    'body' => $testing ? $testing->laporan_testing : $order->laporan_testing,
                                ],
                            ])->merge(($testing ? $testing->comments : collect())->map(fn ($comment) => [
                                'label' => 'Catatan PM',
                                'meta' => ($comment->user->name ?? 'Pengguna')
                                    .' · '.$comment->created_at->format('d/m/Y H:i'),
                                'body' => $comment->catatan,
                            ]))->filter(fn ($note) => filled($note['body']))->values();
                        @endphp

                        <div class="mt-2">
                            <button type="button"
                                data-evidence-url="{{ \App\Support\Evidence::url($buktiLama) }}"
                                data-evidence-title="{{ $testing ? 'Bukti Tester' : 'Bukti Order' }} {{ $order->no_order }}"
                                data-evidence-notes="{{ $buktiLamaNotes->toJson() }}"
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
                            value="{{ $testing?->date_found?->format('d/m/Y') ?? $order->created_at->format('d/m/Y') }}"
                            readonly
                            class="w-full rounded-lg border border-slate-300 bg-slate-100 px-3 py-2.5 text-sm text-slate-600 cursor-not-allowed">

                        <p class="text-[11px] text-slate-500 mt-1">Tanggal temuan dicatat tester.</p>
                    </div>
                </div>

            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 pt-2 border-t border-slate-100">
                <a href="{{ $backUrl }}"
                    class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold text-center hover:bg-slate-50">
                    Kembali
                </a>

                <button type="submit"
                    class="px-4 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                    Simpan Perubahan
                </button>
            </div>
        </form>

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

    <x-evidence-modal />
@endsection
