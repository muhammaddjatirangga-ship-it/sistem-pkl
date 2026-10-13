<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Laporan Testing</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100">

    <div class="min-h-screen">

        {{-- SIDEBAR --}}
        <aside
            class="hidden lg:flex w-72 bg-gradient-to-b from-[#0b1f3a] via-[#0d2547] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">
        
            {{-- LOGO DAN IDENTITAS --}}
            <div class="h-20 flex items-center px-6 border-b border-white/10">
                <div class="w-11 h-11 rounded-xl bg-white flex items-center justify-center mr-3 p-1.5 flex-shrink-0">
                    <img
                        src="{{ asset('images/logo pt miu.png') }}"
                        alt="Logo PT"
                        class="w-full h-full object-contain"
                        onerror="this.style.display='none'">
                </div>
        
                <div class="min-w-0">
                    <h1 class="font-bold text-sm truncate">PT Mitra Inovasi Unggul</h1>
                    <p class="text-xs text-blue-300">Sistem Informasi PKL</p>
                </div>
            </div>
        
            {{-- MENU --}}
            <nav class="flex-1 px-4 py-5 space-y-2 overflow-y-auto">
                <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Menu Utama
                </p>
        
                {{-- DASHBOARD --}}
                <a href="{{ route('siswa.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 12l9-9 9 9M5 10v10h14V10M9 20v-6h6v6" />
                    </svg>
                    Dashboard
                </a>
        
                {{-- LAPORAN HARIAN --}}
                <a href="{{ route('siswa.laporan') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round"
                            d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2zM9 8h6M9 12h6M9 16h4" />
                    </svg>
                    Laporan Harian
                </a>
        
                {{-- BUG / TESTING AKTIF --}}
                <a href="{{ route('siswa.testing.index') }}"
                    class="relative flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg">
                    <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-white rounded-r-full"></span>
        
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 8l-2 2 2 2m8-4l2 2-2 2M10 6h4M10 18h4M12 3v3m0 12v3M3 12h3m12 0h3" />
                        <circle cx="12" cy="12" r="4" />
                    </svg>
        
                    <span class="font-medium">Bug / Testing</span>
                </a>
        
                {{-- SARAN PERBAIKAN --}}
                <a href="{{ route('siswa.saran.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9.5 18h5M10 21h4M8 15.5c-1.25-1-2-2.53-2-4.25a6 6 0 1112 0c0 1.72-.75 3.25-2 4.25-.8.64-1 1.18-1 2H9c0-.82-.2-1.36-1-2z" />
                    </svg>
                    Saran Perbaikan
                </a>
            </nav>
        
            {{-- PROFIL SISWA DAN KELUAR --}}
            <div class="p-4 border-t border-white/10">
                @auth
                    <div class="flex items-center gap-3 px-3 py-3 mb-2 rounded-xl bg-white/5">
                        <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center font-bold shrink-0">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
        
                        <div class="min-w-0">
                            <p class="text-sm font-semibold truncate">
                                {{ auth()->user()->name }}
                            </p>
                            <p class="text-xs text-slate-400">
                                Siswa • {{ auth()->user()->kelompok }}
                            </p>
                        </div>
                    </div>
        
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-red-500/10 hover:text-red-400 transition">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M10 17l5-5-5-5M15 12H3M13 5V4a1 1 0 011-1h5a2 2 0 012 2v14a2 2 0 01-2 2h-5a1 1 0 01-1-1v-1" />
                            </svg>
                            Keluar
                        </button>
                    </form>
                @endauth
            </div>
        </aside>


        <!-- MAIN CONTENT -->
        <main class="lg:ml-72 min-h-screen">

            <!-- HEADER -->
            <header class="bg-white border-b border-slate-200 px-6 py-5">

                <div class="max-w-6xl mx-auto">

                    <h1 class="text-2xl font-bold text-slate-800">
                        Edit Laporan Testing
                    </h1>

                    <p class="text-sm text-slate-500 mt-1">
                        Perbarui data laporan testing
                    </p>

                </div>

            </header>


            <!-- CONTENT -->
            <div class="max-w-6xl mx-auto px-6 py-8">

                @if ($errors->any())

                    <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4">

                        <ul class="list-disc list-inside text-sm text-red-600 space-y-1">

                            @foreach ($errors->all() as $error)

                                <li>
                                    {{ $error }}
                                </li>

                            @endforeach

                        </ul>

                    </div>

                @endif


                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

                    <form
                        action="{{ route('siswa.testing.update', $testing) }}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf
                        @method('PUT')


                        <!-- PERUSAHAAN -->
                        <div class="mb-6">

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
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


                        <!-- MODUL + FEATURE -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                            <!-- MODUL -->
                            <div>

                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Modul
                                </label>

                                <input
                                    type="text"
                                    name="modul"
                                    value="{{ old('modul', $testing->modul) }}"
                                    required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                            </div>


                            <!-- FEATURE -->
                            <div>

                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Feature
                                </label>

                                <input
                                    type="text"
                                    name="feature"
                                    value="{{ old('feature', $testing->feature) }}"
                                    required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                            </div>

                        </div>


                        <!-- SEVERITY + PRIORITY + IN PROGRESS -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

                            <!-- SEVERITY -->
                            <div>

                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Severity
                                </label>

                                <select
                                    name="severity"
                                    required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                                    @foreach (['Low', 'Medium', 'High', 'Critical'] as $severity)

                                        <option
                                            value="{{ $severity }}"
                                            {{ old('severity', $testing->severity) === $severity ? 'selected' : '' }}>

                                            {{ $severity }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>


                            <!-- PRIORITY -->
                            <div>

                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Priority
                                </label>

                                <select
                                    name="priority"
                                    required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                                    @foreach (['Low', 'Medium', 'High'] as $priority)

                                        <option
                                            value="{{ $priority }}"
                                            {{ old('priority', $testing->priority) === $priority ? 'selected' : '' }}>

                                            {{ $priority }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>


                            <!-- IN PROGRESS -->
                            <div>

                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    In Progress
                                </label>

                                <select
                                    name="in_progress"
                                    required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                                    @foreach (['Open', 'In Progress', 'Fixed', 'Closed'] as $progress)

                                        <option
                                            value="{{ $progress }}"
                                            {{ old('in_progress', $testing->in_progress) === $progress ? 'selected' : '' }}>

                                            {{ $progress }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                        </div>


                        <!-- TESTER + TANGGAL -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                            <!-- TESTER -->
                            <div>

                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Tester
                                </label>

                                <input
                                    type="text"
                                    name="tester_name"
                                    value="{{ old('tester_name', $testing->tester_name) }}"
                                    required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                            </div>


                            <!-- TANGGAL -->
                            <div>

                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Tanggal Testing
                                </label>

                                <input
                                    type="date"
                                    name="date_found"
                                    value="{{ old('date_found', optional($testing->date_found)->format('Y-m-d')) }}"
                                    required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                            </div>

                        </div>


                        <!-- LAPORAN TESTING -->
                        <div class="mb-6">

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Laporan Testing
                            </label>

                            <textarea
                                name="laporan_testing"
                                rows="6"
                                required
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('laporan_testing', $testing->laporan_testing) }}</textarea>

                        </div>


                        <!-- BUKTI -->
                        <div class="mb-8">

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Bukti
                            </label>

                            @if ($testing->bukti)

                                <div class="mb-3 text-sm text-slate-500">
                                    Bukti saat ini:
                                    <span class="font-medium text-slate-700">
                                        {{ basename($testing->bukti) }}
                                    </span>
                                </div>

                            @endif

                            <input
                                type="file"
                                name="bukti"
                                accept=".jpg,.jpeg,.png,.webp,.mp4,.mov,.webm"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 bg-white">

                            <p class="text-xs text-slate-500 mt-2">
                                Kosongkan jika tidak ingin mengganti bukti.
                            </p>

                        </div>


                        <!-- BUTTON -->
                        <div class="flex items-center justify-end gap-3">

                            <a
                                href="{{ route('siswa.testing.index', ['company' => $testing->testing_company_id]) }}"
                                class="px-5 py-3 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 transition">

                                Batal

                            </a>

                            <button
                                type="submit"
                                class="px-5 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">

                                Simpan Perubahan

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </main>

    </div>

</body>

</html>