@php
    $companyOptions = $companies->mapWithKeys(fn ($company) => [
        $company->id => $company->nama_pt.' ('.strtoupper($company->singkatan).')',
    ])->all();
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label for="nama_project" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Project <span class="text-red-500">*</span></label>

        <input type="text" id="nama_project" name="nama_project" required
            value="{{ old('nama_project', $project->nama_project ?? '') }}"
            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">

        @error('nama_project')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="kategori_pt" class="block text-sm font-semibold text-slate-700 mb-1.5">Kategori PT <span class="text-red-500">*</span></label>

        <select id="kategori_pt" name="kategori_pt" required
            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
            @foreach (\App\Models\Project::kategoriOptions() as $value => $label)
                <option value="{{ $value }}"
                    @selected(old('kategori_pt', $project->kategori_pt ?? \App\Models\Project::KATEGORI_PT_LAMA) === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>

        <p class="text-[11px] text-slate-500 mt-1">
            Current PT memakai PT terdaftar. Untuk Klien Baru, tulis nama PT calon klien di Notes; PT tersebut otomatis disimpan sebagai data Perusahaan.
        </p>

        @error('kategori_pt')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div id="pt-terdaftar-field">
        <x-searchable-select name="testing_company_id" label="PT Terdaftar"
            :options="$companyOptions"
            :selected="old('testing_company_id', $project->testing_company_id ?? '')"
            placeholder="Pilih PT" search-placeholder="Cari perusahaan..."
            empty-message="Belum ada PT terdaftar." required />
    </div>

    <div>
        <label for="tanggal_start" class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Mulai <span class="text-red-500">*</span></label>

        <input type="date" id="tanggal_start" name="tanggal_start" required
            value="{{ old('tanggal_start', isset($project) ? $project->tanggal_start?->format('Y-m-d') : now()->format('Y-m-d')) }}"
            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">

        @error('tanggal_start')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="deadline" class="block text-sm font-semibold text-slate-700 mb-1.5">Deadline <span class="text-red-500">*</span></label>

        <input type="date" id="deadline" name="deadline" required
            value="{{ old('deadline', isset($project) ? $project->deadline?->format('Y-m-d') : now()->addMonth()->format('Y-m-d')) }}"
            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">

        @error('deadline')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="notes" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Notes <span id="notes-required" class="text-red-500">*</span>
        </label>

        <textarea id="notes" name="notes" rows="3" placeholder="Tulis nama PT calon klien (untuk kategori Klien Baru)"
            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">{{ old('notes', $project->notes ?? '') }}</textarea>

        @error('notes')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<script>
    (function() {
        function sinkronkanKategori() {
            const kategori = document.getElementById('kategori_pt');
            const field = document.getElementById('pt-terdaftar-field');

            if (!kategori || !field) {
                return;
            }

            const klienBaru = kategori.value === 'klien_baru';
            const input = field.querySelector('input[type="hidden"]');
            const notes = document.getElementById('notes');
            const notesRequired = document.getElementById('notes-required');

            field.classList.toggle('hidden', klienBaru);

            if (input) {
                input.dataset.required = klienBaru ? 'false' : 'true';
            }

            if (notesRequired) {
                notesRequired.classList.toggle('hidden', !klienBaru);
            }

            if (notes) {
                notes.required = klienBaru;
            }
        }

        const kategori = document.getElementById('kategori_pt');

        if (kategori) {
            kategori.addEventListener('change', sinkronkanKategori);
            sinkronkanKategori();
        }
    })();
</script>
