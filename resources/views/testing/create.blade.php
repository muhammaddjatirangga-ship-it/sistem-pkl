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
            background: #f8fafc;
            color: #475569;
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

        <p>
            Tambahkan hasil testing aplikasi.
        </p>
    </div>


    <div class="card">

        <form
            action="{{ route('siswa.testing.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf

            <div class="grid">

                {{-- PT --}}
                <div class="form-group">

                    <label for="testing_company_id">
                        Perusahaan
                    </label>

                    <select
                        name="testing_company_id"
                        id="testing_company_id"
                        required
                        onchange="updateCompanyName(this)"
                    >

                        <option value="">
                            Pilih PT
                        </option>

                        @foreach ($companies as $company)

                            <option
                                value="{{ $company->id }}"
                                data-name="{{ $company->nama_pt }}"
                                {{ old('testing_company_id', $selectedCompanyId) == $company->id ? 'selected' : '' }}
                            >
                                {{ $company->nama_pt }}
                                ({{ strtoupper($company->singkatan) }})
                            </option>

                        @endforeach

                    </select>

                    @error('testing_company_id')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- Nama Perusahaan --}}
                <div class="form-group">

                    <label for="perusahaan">
                        Nama Perusahaan
                    </label>

                    <input
                        type="text"
                        name="perusahaan"
                        id="perusahaan"
                        value="{{ old('perusahaan', $selectedCompany->nama_pt ?? '') }}"
                        placeholder="Nama perusahaan"
                        readonly
                        required
                    >

                    @error('perusahaan')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- Modul --}}
                <div class="form-group">

                    <label for="modul">
                        Modul
                    </label>

                    <input
                        type="text"
                        name="modul"
                        id="modul"
                        value="{{ old('modul') }}"
                        placeholder="Contoh: Document BC"
                        required
                    >

                    @error('modul')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- Feature --}}
                <div class="form-group">

                    <label for="feature">
                        Feature
                    </label>

                    <input
                        type="text"
                        name="feature"
                        id="feature"
                        value="{{ old('feature') }}"
                        placeholder="Contoh: Button"
                        required
                    >

                    @error('feature')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- Penjelasan --}}
                <div class="form-group full">

                    <label for="laporan_testing">
                        Penjelasan
                    </label>

                    <textarea
                        name="laporan_testing"
                        id="laporan_testing"
                        placeholder="Jelaskan hasil atau masalah yang ditemukan..."
                        required
                    >{{ old('laporan_testing') }}</textarea>

                    @error('laporan_testing')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- Severity --}}
                <div class="form-group">

                    <label for="severity">
                        Severity
                    </label>

                    <select
                        name="severity"
                        id="severity"
                        required
                    >

                        <option value="">
                            Pilih Severity
                        </option>

                        <option
                            value="Low"
                            {{ old('severity') == 'Low' ? 'selected' : '' }}
                        >
                            Low
                        </option>

                        <option
                            value="Medium"
                            {{ old('severity') == 'Medium' ? 'selected' : '' }}
                        >
                            Medium
                        </option>

                        <option
                            value="High"
                            {{ old('severity') == 'High' ? 'selected' : '' }}
                        >
                            High
                        </option>

                        <option
                            value="Critical"
                            {{ old('severity') == 'Critical' ? 'selected' : '' }}
                        >
                            Critical
                        </option>

                    </select>

                    @error('severity')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- Priority --}}
                <div class="form-group">

                    <label for="priority">
                        Priority
                    </label>

                    <select
                        name="priority"
                        id="priority"
                        required
                    >

                        <option value="">
                            Pilih Priority
                        </option>

                        <option
                            value="Low"
                            {{ old('priority') == 'Low' ? 'selected' : '' }}
                        >
                            Low
                        </option>

                        <option
                            value="Medium"
                            {{ old('priority') == 'Medium' ? 'selected' : '' }}
                        >
                            Medium
                        </option>

                        <option
                            value="High"
                            {{ old('priority') == 'High' ? 'selected' : '' }}
                        >
                            High
                        </option>

                    </select>

                    @error('priority')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- In Progress --}}
                <div class="form-group">

                    <label for="in_progress">
                        In Progress
                    </label>

                    <select
                        name="in_progress"
                        id="in_progress"
                        required
                    >

                        <option value="">
                            Pilih Progress
                        </option>

                        <option
                            value="Open"
                            {{ old('in_progress') == 'Open' ? 'selected' : '' }}
                        >
                            Open
                        </option>

                        <option
                            value="In Progress"
                            {{ old('in_progress') == 'In Progress' ? 'selected' : '' }}
                        >
                            In Progress
                        </option>

                        <option
                            value="Fixed"
                            {{ old('in_progress') == 'Fixed' ? 'selected' : '' }}
                        >
                            Fixed
                        </option>

                        <option
                            value="Closed"
                            {{ old('in_progress') == 'Closed' ? 'selected' : '' }}
                        >
                            Closed
                        </option>

                    </select>

                    @error('in_progress')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- Status --}}
                <div class="form-group">

                    <label for="status">
                        Status Testing
                    </label>

                    <select
                        name="status"
                        id="status"
                        required
                    >

                        <option value="">
                            Pilih Status
                        </option>

                        <option
                            value="Berhasil"
                            {{ old('status') == 'Berhasil' ? 'selected' : '' }}
                        >
                            Berhasil
                        </option>

                        <option
                            value="Gagal"
                            {{ old('status') == 'Gagal' ? 'selected' : '' }}
                        >
                            Gagal
                        </option>

                    </select>

                    @error('status')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- Bukti --}}
                <div class="form-group">

                    <label for="bukti">
                        Bukti
                    </label>

                    <input
                        type="file"
                        name="bukti"
                        id="bukti"
                        accept=".jpg,.jpeg,.png,.webp,.mp4,.mov,.webm"
                    >

                    <small class="help-text">
                        Screenshot atau video MP4. Maksimal 20 MB.
                    </small>

                    @error('bukti')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- Tester --}}
                <div class="form-group">

                    <label for="tester_name">
                        Tester Name
                    </label>

                    <input
                        type="text"
                        name="tester_name"
                        id="tester_name"
                        value="{{ old('tester_name', auth()->user()->name ?? '') }}"
                        required
                    >

                    @error('tester_name')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- Date --}}
                <div class="form-group">

                    <label for="date_found">
                        Date Found
                    </label>

                    <input
                        type="date"
                        name="date_found"
                        id="date_found"
                        value="{{ old('date_found', date('Y-m-d')) }}"
                        required
                    >

                    @error('date_found')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

            </div>


            {{-- Error --}}
            @if ($errors->any())

                <div class="error-box">

                    <strong>
                        Periksa kembali data:
                    </strong>

                    <ul>

                        @foreach ($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif


            {{-- Buttons --}}
            <div class="actions">

                <a
                    href="{{ route('siswa.testing.index', $selectedCompanyId ? ['company' => $selectedCompanyId] : []) }}"
                    class="btn cancel"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="btn save"
                >
                    Simpan Laporan
                </button>

            </div>

        </form>

    </div>

</div>


<script>

    function updateCompanyName(select) {

        const option = select.options[select.selectedIndex];

        const companyName = option.dataset.name || '';

        document.getElementById('perusahaan').value = companyName;

    }


    document.addEventListener('DOMContentLoaded', function () {

        const companySelect =
            document.getElementById('testing_company_id');

        if (companySelect.value) {
            updateCompanyName(companySelect);
        }

    });

</script>

</body>

</html>