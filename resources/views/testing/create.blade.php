<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buat Laporan Testing</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f1f5f9;
            color: #172033;
        }

        .page {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
        }

        .header {
            background: linear-gradient(135deg, #193f7c, #215dc1);
            color: white;
            border-radius: 18px;
            padding: 28px;
            margin-bottom: 22px;
        }

        .header h1 {
            margin: 0 0 8px;
        }

        .header p {
            margin: 0;
            color: #dbeafe;
        }

        .card {
            background: white;
            border-radius: 16px;
            padding: 28px;
            border: 1px solid #dce4ef;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .full {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-size: 14px;
            font-weight: bold;
        }

        .label-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 7px;
        }

        .label-row label {
            margin-bottom: 0;
        }

        .btn-mini {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 10px;
            border-radius: 7px;
            border: 1px solid #bfdbfe;
            background: #eff6ff;
            color: #1d4ed8;
            font-family: inherit;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-mini:hover {
            background: #dbeafe;
        }

        .modul-add {
            display: flex;
            gap: 8px;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px dashed #bfdbfe;
            border-radius: 9px;
            background: #f8fbff;
        }

        .modul-add[hidden] {
            display: none;
        }

        .modul-add input {
            flex: 1;
            min-width: 0;
        }

        .modul-select {
            position: relative;
        }

        .modul-trigger {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            width: 100%;
            padding: 12px;
            border: 1px solid #d5deea;
            border-radius: 9px;
            background: white;
            font-family: inherit;
            font-size: 14px;
            text-align: left;
            cursor: pointer;
        }

        .modul-trigger:focus {
            border-color: #347cf1;
        }

        .modul-trigger .placeholder {
            color: #94a3b8;
        }

        .modul-trigger .chevron {
            color: #64748b;
            font-size: 11px;
        }

        .modul-options {
            position: absolute;
            z-index: 20;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #d5deea;
            border-radius: 9px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
            overflow: hidden;
        }

        .modul-options[hidden] {
            display: none;
        }

        .modul-options input {
            border: 0;
            border-bottom: 1px solid #e2e8f0;
            border-radius: 0;
            padding: 10px 12px;
            font-size: 13px;
        }

        .modul-options ul {
            list-style: none;
            margin: 0;
            padding: 4px 0;
            max-height: 230px;
            overflow-y: auto;
        }

        .modul-options li {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 4px 8px 4px 4px;
        }

        .modul-options li[hidden] {
            display: none;
        }

        .modul-option {
            flex: 1;
            min-width: 0;
            padding: 7px 8px;
            border: 0;
            border-radius: 6px;
            background: transparent;
            color: #172033;
            font-family: inherit;
            font-size: 13px;
            text-align: left;
            cursor: pointer;
            overflow-wrap: anywhere;
        }

        .modul-option:hover,
        .modul-option.selected {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .modul-options .empty {
            padding: 10px 12px;
            color: #64748b;
            font-size: 13px;
        }

        .btn-hapus {
            padding: 3px 8px;
            border-radius: 6px;
            border: 1px solid #fecaca;
            background: #fef2f2;
            color: #b91c1c;
            font-family: inherit;
            font-size: 11px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-hapus:hover {
            background: #fee2e2;
        }

        .success-box {
            margin-bottom: 20px;
            padding: 14px 16px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 10px;
            color: #047857;
            font-size: 13px;
        }

        input,
        select,
        textarea {
            width: 100%;
            border: 1px solid #d5deea;
            border-radius: 9px;
            padding: 12px;
            font-size: 14px;
            outline: none;
            background: white;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #347cf1;
        }

        input[readonly] {
            background: #f1f5f9;
            color: #475569;
            cursor: not-allowed;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .help-text {
            display: block;
            margin-top: 6px;
            font-size: 12px;
            color: #64748b;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 5px;
        }

        .error-box {
            margin-top: 20px;
            padding: 14px 16px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            color: #b91c1c;
            font-size: 13px;
        }

        .error-box strong {
            display: block;
            margin-bottom: 7px;
        }

        .error-box ul {
            margin: 0;
            padding-left: 20px;
        }

        .actions {
            margin-top: 25px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn {
            padding: 12px 18px;
            border-radius: 9px;
            text-decoration: none;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
        }

        .cancel {
            border: 1px solid #d5deea;
            background: white;
            color: #172033;
        }

        .cancel:hover {
            background: #f8fafc;
        }

        .save {
            border: 0;
            background: #2563eb;
            color: white;
        }

        .save:hover {
            background: #1d4ed8;
        }

        @media (max-width: 700px) {
            .page {
                margin: 20px auto;
                padding: 14px;
            }

            .card {
                padding: 20px;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <div class="page">

        <div class="header">
            <h1>Buat Laporan Testing</h1>
            <p>Tambahkan hasil testing aplikasi.</p>
        </div>

        <div class="card">

            @if (session('success'))
                <div class="success-box">{{ session('success') }}</div>
            @endif

            <form action="{{ route('siswa.testing.store') }}" method="POST" enctype="multipart/form-data"
                id="form-buat-testing">

                @csrf

                <div class="grid">


                    {{-- PERUSAHAAN --}}
                    <div class="form-group">
                        <label for="testing_company_id">Perusahaan</label>

                        <select name="testing_company_id" id="testing_company_id" required>
                            <option value="">Pilih PT</option>

                            @foreach ($companies as $company)
                                <option value="{{ $company->id }}"
                                    {{ old('testing_company_id', $selectedCompanyId ?? request('company')) == $company->id ? 'selected' : '' }}>
                                    {{ $company->nama_pt }} ({{ strtoupper($company->singkatan) }})
                                </option>
                            @endforeach
                        </select>

                        @error('testing_company_id')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>


                    {{-- MODUL --}}
                    <div class="form-group">
                        <div class="label-row">
                            <label for="modul">Modul</label>

                            <button type="button" class="btn-mini" id="btn-tambah-modul"
                                aria-controls="modul-add" aria-expanded="{{ $errors->has('nama') ? 'true' : 'false' }}">
                                + Tambah Modul
                            </button>
                        </div>

                        {{-- Form tambah modul dipisah dari form utama (atribut form) agar tidak bersarang. --}}
                        <div class="modul-add" id="modul-add" @if (! $errors->has('nama')) hidden @endif>
                            <input type="text" name="nama" form="form-tambah-modul" value="{{ old('nama') }}"
                                placeholder="Nama modul baru" required>

                            <button type="submit" form="form-tambah-modul" class="btn-mini">
                                Simpan
                            </button>
                        </div>

                        @error('nama')
                            <div class="error">{{ $message }}</div>
                        @enderror

                        <div class="modul-select" id="modul-select">
                            <input type="hidden" name="modul" id="modul" value="{{ old('modul') }}">

                            <button type="button" class="modul-trigger" id="btn-modul"
                                aria-haspopup="listbox" aria-expanded="false" aria-controls="modul-options">
                                <span id="modul-label" class="{{ old('modul') ? '' : 'placeholder' }}">
                                    {{ old('modul') ?: 'Pilih modul' }}
                                </span>

                                <span class="chevron">&#9662;</span>
                            </button>

                            <div class="modul-options" id="modul-options" hidden>
                                <input type="text" id="modul-search" placeholder="Cari modul..."
                                    autocomplete="off" aria-label="Cari modul">

                                <ul role="listbox" aria-label="Daftar modul">
                                    @forelse ($moduls as $modul)
                                        <li>
                                            <button type="button" class="modul-option" role="option"
                                                data-modul="{{ $modul->nama }}">
                                                {{ $modul->nama }}
                                            </button>

                                            <button type="submit" class="btn-hapus"
                                                form="form-hapus-modul-{{ $modul->id }}"
                                                onclick="return confirm('Hapus modul {{ addslashes($modul->nama) }}?')">
                                                Hapus
                                            </button>
                                        </li>
                                    @empty
                                        <li class="empty">Belum ada modul. Tambahkan modul baru terlebih dahulu.</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>

                        <div class="error" id="modul-client-error" hidden>
                            Modul wajib dipilih.
                        </div>

                        <small class="help-text">
                            Pilih modul dari daftar, atau tambahkan modul baru.
                        </small>

                        @error('modul')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- FEATURE --}}
                    <div class="form-group">
                        <label for="feature">Feature</label>

                        <select name="feature" id="feature" required>
                            @foreach ($features as $feature)
                                <option value="{{ $feature }}" {{ old('feature') === $feature ? 'selected' : '' }}>
                                    {{ $feature }}
                                </option>
                            @endforeach
                        </select>

                        <small class="help-text">
                            Pilihan feature mengikuti master feature milik PM.
                        </small>

                        @error('feature')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- PENJELASAN --}}
                    <div class="form-group full">
                        <label for="laporan_testing">Penjelasan</label>

                        <textarea name="laporan_testing" id="laporan_testing" placeholder="Jelaskan hasil atau masalah yang ditemukan..."
                            required>{{ old('laporan_testing') }}</textarea>

                        @error('laporan_testing')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>



                    {{-- LEVEL --}}
                    <div class="form-group">
                        <label for="level">Level</label>

                        <select name="level" id="level" required>
                            <option value="">Pilih Level</option>

                            @foreach (['Level 1', 'Level 2', 'Level 3', 'Level 4', 'Level 5'] as $level)
                                <option value="{{ $level }}" {{ old('level') == $level ? 'selected' : '' }}>
                                    {{ $level }}
                                </option>
                            @endforeach
                        </select>

                        @error('level')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>



                    {{-- PRIORITY --}}
                    <div class="form-group">
                        <label for="priority">Priority</label>

                        <select name="priority" id="priority" required>
                            <option value="">Pilih Priority</option>

                            @foreach (['Low', 'Medium', 'High'] as $priority)
                                <option value="{{ $priority }}"
                                    {{ old('priority') == $priority ? 'selected' : '' }}>
                                    {{ $priority }}
                                </option>
                            @endforeach
                        </select>

                        @error('priority')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- BUKTI --}}
                    <div class="form-group">
                        <label for="bukti">Bukti</label>

                        <input type="file" name="bukti" id="bukti"
                            accept=".jpg,.jpeg,.png,.webp,.mp4,.mov,.webm">

                        <small class="help-text">
                            Screenshot atau video MP4. Maksimal 20 MB.
                        </small>

                        @error('bukti')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- TESTER OTOMATIS --}}
                    <div class="form-group">
                        <label for="tester_name">Nama Tester (terkunci)</label>

                        <input type="text" id="tester_name" value="{{ auth()->user()->name }}" readonly>

                        <small class="help-text">
                            Nama terisi otomatis berdasarkan akun yang login.
                        </small>

                        @error('tester_name')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- TANGGAL OTOMATIS --}}
                    <div class="form-group">
                        <label for="date_found">Date Found</label>

                        <input type="date" id="date_found" value="{{ now()->format('Y-m-d') }}" readonly>

                        <small class="help-text">
                            Tanggal terisi otomatis saat membuat laporan.
                        </small>

                        @error('date_found')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- ERROR VALIDASI --}}
                @if ($errors->any())
                    <div class="error-box">
                        <strong>Periksa kembali data:</strong>

                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- BUTTON --}}
                <div class="actions">
                    <a href="{{ route(
                        'siswa.testing.index',
                        array_filter([
                            'jenis' => 'bug',
                            'company' => $selectedCompanyId ?? request('company'),
                        ]),
                    ) }}"
                        class="btn cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn save">
                        Simpan Laporan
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

    </div>

    <script>
        const btnTambahModul = document.getElementById('btn-tambah-modul');
        const formTambahModul = document.getElementById('modul-add');

        if (btnTambahModul && formTambahModul) {
            btnTambahModul.addEventListener('click', function() {
                const isHidden = formTambahModul.hasAttribute('hidden');

                formTambahModul.toggleAttribute('hidden', !isHidden);
                btnTambahModul.setAttribute('aria-expanded', String(isHidden));

                if (isHidden) {
                    formTambahModul.querySelector('input[name="nama"]')?.focus();
                }
            });
        }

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

        if (btnModul) {
            btnModul.addEventListener('click', function(event) {
                event.stopPropagation();

                if (modulOptions.hasAttribute('hidden')) {
                    bukaDaftarModul();
                } else {
                    tutupDaftarModul();
                }
            });
        }

        modulOptions?.querySelectorAll('.modul-option').forEach(function(option) {
            option.addEventListener('click', function() {
                const namaModul = option.dataset.modul;

                modulInput.value = namaModul;
                modulLabel.textContent = namaModul;
                modulLabel.classList.remove('placeholder');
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

        document.getElementById('form-buat-testing')?.addEventListener('submit', function(event) {
            if (!modulInput || modulInput.value.trim() !== '') {
                return;
            }

            event.preventDefault();
            modulError?.removeAttribute('hidden');
            bukaDaftarModul();
        });
    </script>

</body>

</html>
