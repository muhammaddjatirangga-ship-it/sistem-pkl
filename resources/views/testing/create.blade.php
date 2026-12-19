<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buat Bug | MIU Order App</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        #modul-options li[hidden] {
            display: none;
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800 antialiased">

    <div class="min-h-screen flex">

        @include('partials/sidebar')

        <main class="flex-1 min-w-0 lg:ml-60 p-4 sm:p-6">
            <div class="max-w-4xl mx-auto">

            <div class="mb-4">
                <a href="{{ \App\Support\ListPagination::url('siswa.testing.index', array_filter(['jenis' => 'bug', 'company' => $selectedCompanyId ?? request('company')])) }}"
                    class="text-xs font-semibold text-blue-600 hover:text-blue-800">&larr; Kembali ke daftar Bug</a>

                <h1 class="text-xl font-bold text-slate-900 mt-2">Buat Bug</h1>
                <p class="text-sm text-slate-500 mt-1">
                    Tambahkan hasil testing aplikasi.
                </p>
            </div>


            @php
                $companyOptions = $companies->mapWithKeys(fn ($company) => [
                    $company->id => $company->nama_pt.' ('.strtoupper($company->singkatan).')',
                ])->all();

                $modulOptions = $moduls->mapWithKeys(fn ($modul) => [
                    $modul->nama => [
                        'label' => $modul->nama,
                        'aside' => view('partials.modul-hapus-button', ['modul' => $modul])->render(),
                    ],
                ])->all();
            @endphp

            <form id="form-buat-testing" action="{{ route('siswa.testing.store') }}" method="POST"
                enctype="multipart/form-data"
                class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 sm:p-6 space-y-5">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    {{-- PERUSAHAAN --}}
                    <x-searchable-select name="testing_company_id" label="Perusahaan" :options="$companyOptions"
                        :selected="old('testing_company_id', $selectedCompanyId ?? request('company'))"
                        placeholder="Pilih PT" search-placeholder="Cari perusahaan..." required
                        required-message="Perusahaan wajib dipilih." />

                    {{-- MODUL --}}
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label for="modul" class="block text-sm font-semibold text-slate-700">Modul <span class="text-red-500">*</span></label>

                            <button type="button" id="btn-tambah-modul" aria-controls="modul-add"
                                aria-expanded="{{ $errors->has('nama') ? 'true' : 'false' }}"
                                class="text-xs font-semibold text-blue-600 hover:text-blue-800">
                                + Tambah Modul
                            </button>
                        </div>

                        {{-- Form tambah modul dipisah dari form utama (atribut form) agar tidak bersarang. --}}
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
                            :show-label="false" :selected="old('modul')" placeholder="Pilih modul"
                            search-placeholder="Cari modul..." required required-message="Modul wajib dipilih."
                            empty-message="Belum ada modul. Tambahkan modul baru terlebih dahulu." />

                        <p class="text-[11px] text-slate-500 mt-1">
                            Pilih modul dari daftar, atau tambahkan modul baru.
                        </p>

                    </div>

                    {{-- FEATURE --}}
                    <div>
                        <label for="feature" class="block text-sm font-semibold text-slate-700 mb-1.5">Feature <span class="text-red-500">*</span></label>

                        <select name="feature" id="feature" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                            @foreach ($features as $feature)
                                <option value="{{ $feature }}" {{ old('feature') === $feature ? 'selected' : '' }}>
                                    {{ $feature }}
                                </option>
                            @endforeach
                        </select>

                        <p class="text-[11px] text-slate-500 mt-1">
                            Pilihan feature mengikuti master feature milik PM.
                        </p>

                        @error('feature')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- LEVEL --}}
                    <div>
                        <label for="level" class="block text-sm font-semibold text-slate-700 mb-1.5">Level <span class="text-red-500">*</span></label>

                        <select name="level" id="level" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Pilih Level</option>

                            @foreach (['Level 1', 'Level 2', 'Level 3', 'Level 4', 'Level 5'] as $level)
                                <option value="{{ $level }}" {{ old('level') == $level ? 'selected' : '' }}>
                                    {{ $level }}
                                </option>
                            @endforeach
                        </select>

                        @error('level')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- PRIORITY --}}
                    <div>
                        <label for="priority" class="block text-sm font-semibold text-slate-700 mb-1.5">Priority <span class="text-red-500">*</span></label>

                        <select name="priority" id="priority" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Pilih Priority</option>

                            @foreach (['Low', 'Medium', 'High'] as $priority)
                                <option value="{{ $priority }}" {{ old('priority') == $priority ? 'selected' : '' }}>
                                    {{ $priority }}
                                </option>
                            @endforeach
                        </select>

                        @error('priority')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- PENJELASAN --}}
                    <div class="md:col-span-2">
                        <label for="laporan_testing" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Penjelasan <span class="text-red-500">*</span>
                        </label>

                        <textarea name="laporan_testing" id="laporan_testing" rows="5" required
                            placeholder="Jelaskan hasil atau masalah yang ditemukan..."
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">{{ old('laporan_testing') }}</textarea>

                        @error('laporan_testing')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- BUKTI --}}
                    <div class="md:col-span-2">
                        <label for="bukti" class="block text-sm font-semibold text-slate-700 mb-1.5">Bukti</label>

                        <input type="file" name="bukti" id="bukti"
                            accept=".jpg,.jpeg,.png,.webp,.mp4,.mov,.webm"
                            class="block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">

                        <p class="text-[11px] text-slate-500 mt-1">
                            Screenshot atau video MP4. Maksimal 20 MB.
                        </p>

                        @error('bukti')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- TESTER OTOMATIS --}}
                    <div>
                        <label for="tester_name" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Nama Tester (terkunci)
                        </label>

                        <input type="text" id="tester_name" value="{{ auth()->user()->name }}" readonly
                            class="w-full rounded-lg border border-slate-300 bg-slate-100 px-3 py-2.5 text-sm text-slate-600 cursor-not-allowed">

                        <p class="text-[11px] text-slate-500 mt-1">Terisi otomatis dari akun yang login.</p>
                    </div>

                    {{-- TANGGAL OTOMATIS --}}
                    <div>
                        <label for="date_found" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Date Found
                        </label>

                        <input type="text" id="date_found" value="{{ now()->format('d/m/Y') }}" readonly
                            class="w-full rounded-lg border border-slate-300 bg-slate-100 px-3 py-2.5 text-sm text-slate-600 cursor-not-allowed">

                        <p class="text-[11px] text-slate-500 mt-1">Tanggal terisi otomatis saat membuat laporan.</p>
                    </div>

                </div>

                <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 pt-2 border-t border-slate-100">
                    <a href="{{ \App\Support\ListPagination::url('siswa.testing.index', array_filter(['jenis' => 'bug', 'company' => $selectedCompanyId ?? request('company')])) }}"
                        class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold text-center hover:bg-slate-50">
                        Batal
                    </a>

                    <button type="submit"
                        class="px-4 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                        Simpan Bug
                    </button>
                </div>
            </form>

            {{-- Form tambah modul baru, di luar form utama. --}}
            <form id="form-tambah-modul" action="{{ route('siswa.testing.modul.store') }}" method="POST" hidden>
                @csrf

                <input type="hidden" name="company" value="{{ $selectedCompanyId ?? request('company') }}">
            </form>

            {{-- Form hapus modul, di luar form utama. --}}
            @foreach ($moduls as $modul)
                <form id="form-hapus-modul-{{ $modul->id }}"
                    action="{{ route('siswa.testing.modul.destroy', $modul) }}" method="POST" hidden>
                    @csrf
                    @method('DELETE')

                    <input type="hidden" name="company" value="{{ $selectedCompanyId ?? request('company') }}">
                </form>
            @endforeach

            </div>
        </main>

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
    </script>

    @include('components.notification-modal')
</body>

</html>
