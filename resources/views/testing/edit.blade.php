<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Testing | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800">

    <div class="min-h-screen flex">

        {{-- SIDEBAR --}}
        <aside
            class="hidden lg:flex w-72 bg-gradient-to-b from-[#0b1f3a] via-[#0d2547] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">

            <div class="h-20 flex items-center px-6 border-b border-white/10">

                <div class="w-11 h-11 rounded-xl bg-white flex items-center justify-center mr-3 p-1.5 flex-shrink-0">

                    <img
                        src="{{ asset('images/logo pt miu.png') }}"
                        alt="Logo PT Mitra Inovasi Unggul"
                        class="w-full h-full object-contain">

                </div>

                <div class="min-w-0">

                    <h1 class="font-bold text-sm leading-tight truncate">
                        PT Mitra Inovasi Unggul
                    </h1>

                    <p class="text-xs text-blue-300">
                        Sistem Informasi PKL
                    </p>

                </div>

            </div>


            <nav class="flex-1 px-4 py-6 space-y-2">

                <a
                    href="{{ route('siswa.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M3 12l9-9 9 9M5 10v10h14V10M9 20v-6h6v6" />

                    </svg>

                    Dashboard
                </a>


                <a
                    href="{{ route('siswa.laporan') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <path
                            stroke-linecap="round"
                            d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />

                        <path
                            stroke-linecap="round"
                            d="M9 8h6M9 12h6M9 16h4" />

                    </svg>

                    Laporan Harian
                </a>


                <a
                    href="{{ route('siswa.testing.index') }}"
                    class="relative flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg">

                    <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-white rounded-r-full"></span>

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M8 8l-2 2 2 2m8-4l2 2-2 2M10 6h4M10 18h4" />

                        <circle cx="12" cy="12" r="4" />

                    </svg>

                    Testing
                </a>


                <a
                    href="{{ route('siswa.saran.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M9.5 18h5M10 21h4M8 15.5c-1.25-1-2-2.53-2-4.25a6 6 0 1112 0c0 1.72-.75 3.25-2 4.25-.8.64-1 1.18-1 2H9c0-.82-.2-1.36-1-2z" />

                    </svg>

                    Saran Perbaikan
                </a>

            </nav>

        </aside>


        {{-- MAIN --}}
        <main class="flex-1 lg:ml-72">

            <header class="sticky top-0 z-30 bg-white border-b border-slate-200">

                <div class="h-20 px-5 sm:px-8 flex items-center justify-between">

                    <div>
                        <p class="text-xs sm:text-sm text-slate-500">
                            Sistem Informasi PKL
                        </p>

                        <h2 class="text-lg sm:text-xl font-bold">
                            Edit Testing
                        </h2>
                    </div>

                    <a
                        href="{{ route('siswa.testing.index', ['company' => $testing->testing_company_id]) }}"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold hover:bg-slate-50">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-4 h-4"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M15 19l-7-7 7-7" />

                        </svg>

                        Kembali
                    </a>

                </div>

            </header>


            <section class="p-5 sm:p-8">

                <div class="max-w-5xl mx-auto">

                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm">

                        <div class="px-6 py-5 border-b border-slate-200">

                            <h1 class="text-xl font-bold">
                                Edit Laporan Testing
                            </h1>

                            <p class="text-sm text-slate-500 mt-1">
                                Perbarui data laporan testing.
                            </p>

                        </div>


                        @if ($errors->any())

                            <div class="mx-6 mt-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700">

                                <ul class="list-disc list-inside text-sm space-y-1">

                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach

                                </ul>

                            </div>

                        @endif


                        <form
                            method="POST"
                            action="{{ route('siswa.testing.update', $testing->id) }}"
                            enctype="multipart/form-data"
                            class="p-6">

                            @csrf
                            @method('PUT')


                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                {{-- PT --}}
                                <div>
                                    <label class="block text-sm font-semibold mb-2">
                                        Perusahaan
                                    </label>

                                    <select
                                        name="testing_company_id"
                                        required
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                                        @foreach ($companies as $company)

                                            <option
                                                value="{{ $company->id }}"
                                                {{ $testing->testing_company_id == $company->id ? 'selected' : '' }}>

                                                {{ $company->singkatan }} - {{ $company->nama_pt }}

                                            </option>

                                        @endforeach

                                    </select>
                                </div>


                                {{-- NAMA PERUSAHAAN --}}
                                <div>
                                    <label class="block text-sm font-semibold mb-2">
                                        Nama Perusahaan
                                    </label>

                                    <input
                                        type="text"
                                        name="perusahaan"
                                        value="{{ old('perusahaan', $testing->perusahaan) }}"
                                        required
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>


                                {{-- MODUL --}}
                                <div>
                                    <label class="block text-sm font-semibold mb-2">
                                        Modul
                                    </label>

                                    <input
                                        type="text"
                                        name="modul"
                                        value="{{ old('modul', $testing->modul) }}"
                                        required
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>


                                {{-- FEATURE --}}
                                <div>
                                    <label class="block text-sm font-semibold mb-2">
                                        Feature
                                    </label>

                                    <input
                                        type="text"
                                        name="feature"
                                        value="{{ old('feature', $testing->feature) }}"
                                        required
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>


                                {{-- SEVERITY --}}
                                <div>
                                    <label class="block text-sm font-semibold mb-2">
                                        Severity
                                    </label>

                                    <select
                                        name="severity"
                                        required
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3">

                                        @foreach (['Low', 'Medium', 'High', 'Critical'] as $severity)

                                            <option
                                                value="{{ $severity }}"
                                                {{ old('severity', $testing->severity) === $severity ? 'selected' : '' }}>

                                                {{ $severity }}

                                            </option>

                                        @endforeach

                                    </select>
                                </div>


                                {{-- PRIORITY --}}
                                <div>
                                    <label class="block text-sm font-semibold mb-2">
                                        Priority
                                    </label>

                                    <select
                                        name="priority"
                                        required
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3">

                                        @foreach (['Low', 'Medium', 'High'] as $priority)

                                            <option
                                                value="{{ $priority }}"
                                                {{ old('priority', $testing->priority) === $priority ? 'selected' : '' }}>

                                                {{ $priority }}

                                            </option>

                                        @endforeach

                                    </select>
                                </div>


                                {{-- IN PROGRESS --}}
                                <div>
                                    <label class="block text-sm font-semibold mb-2">
                                        In Progress
                                    </label>

                                    <select
                                        name="in_progress"
                                        required
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3">

                                        @foreach (['Open', 'In Progress', 'Fixed', 'Closed'] as $progress)

                                            <option
                                                value="{{ $progress }}"
                                                {{ old('in_progress', $testing->in_progress) === $progress ? 'selected' : '' }}>

                                                {{ $progress }}

                                            </option>

                                        @endforeach

                                    </select>
                                </div>


                                {{-- STATUS --}}
                                <div>
                                    <label class="block text-sm font-semibold mb-2">
                                        Status
                                    </label>

                                    <select
                                        name="status"
                                        required
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3">

                                        <option
                                            value="Berhasil"
                                            {{ old('status', $testing->status) === 'Berhasil' ? 'selected' : '' }}>
                                            Berhasil
                                        </option>

                                        <option
                                            value="Gagal"
                                            {{ old('status', $testing->status) === 'Gagal' ? 'selected' : '' }}>
                                            Gagal
                                        </option>

                                    </select>
                                </div>


                                {{-- TESTER --}}
                                <div>
                                    <label class="block text-sm font-semibold mb-2">
                                        Tester Name
                                    </label>

                                    <input
                                        type="text"
                                        name="tester_name"
                                        value="{{ old('tester_name', $testing->tester_name) }}"
                                        required
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3">
                                </div>


                                {{-- DATE --}}
                                <div>
                                    <label class="block text-sm font-semibold mb-2">
                                        Date Found
                                    </label>

                                    <input
                                        type="date"
                                        name="date_found"
                                        value="{{ old('date_found', $testing->date_found?->format('Y-m-d')) }}"
                                        required
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3">
                                </div>

                            </div>


                            {{-- PENJELASAN --}}
                            <div class="mt-5">

                                <label class="block text-sm font-semibold mb-2">
                                    Penjelasan
                                </label>

                                <textarea
                                    name="laporan_testing"
                                    rows="5"
                                    required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 resize-y">{{ old('laporan_testing', $testing->laporan_testing) }}</textarea>

                            </div>


                            {{-- BUKTI --}}
                            <div class="mt-5">

                                <label class="block text-sm font-semibold mb-2">
                                    Bukti
                                </label>

                                @if ($testing->bukti)

                                    <div class="mb-3 text-sm text-slate-500">
                                        Bukti saat ini tersedia.
                                    </div>

                                @endif

                                <input
                                    type="file"
                                    name="bukti"
                                    accept=".jpg,.jpeg,.png,.webp,.mp4,.mov,.webm"
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3">

                                <p class="text-xs text-slate-400 mt-2">
                                    Kosongkan jika tidak ingin mengganti bukti.
                                </p>

                            </div>


                            {{-- BUTTON --}}
                            <div class="mt-7 flex flex-wrap justify-end gap-3">

                                <a
                                    href="{{ route('siswa.testing.index', ['company' => $testing->testing_company_id]) }}"
                                    class="px-5 py-3 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50">

                                    Batal

                                </a>

                                <button
                                    type="submit"
                                    class="px-5 py-3 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">

                                    Simpan Perubahan

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </section>

        </main>

    </div>

</body>

</html>