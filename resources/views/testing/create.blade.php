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

            <form action="{{ route('siswa.testing.store') }}" method="POST" enctype="multipart/form-data">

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

                        <input type="text" name="modul" id="modul" list="daftar-modul" value="{{ old('modul') }}"
                            placeholder="Contoh: Document BC" required>

                        <datalist id="daftar-modul">
                            @foreach ($moduls as $modul)
                                <option value="{{ $modul }}"></option>
                            @endforeach
                        </datalist>

                        <small class="help-text">
                            Pilih modul yang sudah ada atau tambahkan modul baru.
                        </small>

                        @error('modul')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- FEATURE --}}
                    <div class="form-group">
                        <label for="feature">Feature</label>

                        <input type="text" name="feature" id="feature" value="{{ old('feature') }}"
                            placeholder="Contoh: Button" required>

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
    </script>

</body>

</html>
