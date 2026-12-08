<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Laporan Tester</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100">

    <div class="min-h-screen">

        {{-- SIDEBAR --}}
        <aside
            class="hidden lg:flex w-56 bg-gradient-to-b from-[#0b1f3a] via-[#0d2547] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">

            {{-- LOGO --}}
            <div class="h-14 flex items-center px-3 border-b border-white/10 shrink-0">
                <div
                    class="w-8 h-8 rounded-lg bg-white shadow-lg shadow-blue-900/30 flex items-center justify-center mr-2 flex-shrink-0 p-1">

                    <img src="{{ asset('images/logo pt miu.png') }}" alt="Logo PT" class="w-full h-full object-contain"
                        onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">

                    {{-- LOGO CADANGAN --}}
                    <div class="hidden w-full h-full items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="#0b376c" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10l9-5 9 5-9 5-9-5z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6 12v4.5c0 .83 2.69 3 6 3s6-2.17 6-3V12" />
                            <path stroke-linecap="round" d="M21 11v5" />
                        </svg>
                    </div>
                </div>

                <div class="min-w-0">
                    <h1 class="font-bold text-xs leading-tight tracking-tight truncate">
                        PT Mitra Inovasi Unggul
                    </h1>
                    <p class="text-[10px] text-blue-300 mt-0.5">
                        MIU Order App
                    </p>
                </div>
            </div>

            {{-- MENU --}}
            <nav class="flex-1 px-2.5 py-3 space-y-1 overflow-y-auto">

                <p class="px-2.5 mb-2 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                    Menu Utama
                </p>

                {{-- DASHBOARD --}}
                <a href="{{ route('siswa.dashboard') }}"
                    class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-xs text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5 transition-all duration-200">

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 12l9-9 9 9M5 10v10h14V10M9 20v-6h6v6" />
                    </svg>

                    <span>Dashboard</span>
                </a>

                {{-- LAPORAN HARIAN --}}
                <a href="{{ route('siswa.laporan') }}"
                    class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-xs text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5 transition-all duration-200">

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2zM9 8h6M9 12h6M9 16h4" />
                    </svg>

                    <span>Laporan Harian</span>
                </a>

                {{-- BUG / REQUEST AKTIF --}}
                <a href="{{ route('siswa.testing.index') }}"
                    class="relative flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-xs transition-all duration-200 bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md shadow-blue-900/30">

                    <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 bg-white rounded-r-full"></span>

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 8l-2 2 2 2m8-4l2 2-2 2M10 6h4M10 18h4M12 3v3m0 12v3M3 12h3m12 0h3" />
                        <circle cx="12" cy="12" r="4" />
                    </svg>

                    <span class="font-medium">Bug / Request</span>
                </a>

            </nav>

            {{-- USER SIDEBAR --}}
            <div class="p-2.5 border-t border-white/10 shrink-0">

                @auth
                    <div class="flex items-center gap-2 px-2 py-2 mb-2 rounded-lg bg-white/5">

                        <div
                            class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-xs font-bold shadow-md shadow-blue-900/30 flex-shrink-0">

                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>

                        <div class="min-w-0">
                            <p class="text-xs font-semibold truncate">
                                {{ auth()->user()->name }}
                            </p>

                            <p class="text-[10px] text-slate-400 truncate">
                                Tester • {{ auth()->user()->kelompok }}
                            </p>
                        </div>
                    </div>

                    {{-- LOGOUT --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                            class="w-full flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-xs text-slate-300 hover:bg-red-500/10 hover:text-red-400 transition">

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H3" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M13 5V4a1 1 0 011-1h5a2 2 0 012 2v14h-6a1 1 0 01-1-1v-1" />
                            </svg>

                            <span>Keluar</span>
                        </button>
                    </form>
                @endauth

            </div>
        </aside>

        {{-- KONTEN UTAMA --}}
        <main class="flex-1 min-w-0 lg:ml-56 min-h-screen">

            {{-- TOPBAR --}}
            <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">
                <div class="h-12 px-4 sm:px-5 flex items-center justify-between">

                    <div class="min-w-0">
                        <p class="text-[9px] sm:text-[10px] text-slate-500 leading-tight">
                            MIU Order App
                        </p>

                        <h2 class="text-sm sm:text-base font-semibold text-slate-800 leading-tight mt-0.5">
                            Edit Laporan Tester
                        </h2>
                    </div>

                    @auth
                        <div class="flex items-center gap-2 flex-shrink-0">

                            <div class="hidden sm:block text-right">
                                <p class="text-[11px] font-semibold text-slate-800 leading-tight">
                                    {{ auth()->user()->name }}
                                </p>

                                <p class="text-[9px] text-slate-500 leading-tight mt-0.5">
                                    Tester • {{ auth()->user()->kelompok }}
                                </p>
                            </div>

                            <div
                                class="w-7 h-7 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center text-[11px] font-bold shadow-sm">

                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>

                        </div>
                    @endauth

                </div>
            </header>

            {{-- CONTENT --}}
            <div class="max-w-6xl mx-auto px-6 py-8">

                @if ($errors->any())
                    <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4">
                        <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

                    <form action="{{ route('siswa.testing.update', $testing) }}" method="POST"
                        enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        {{-- PERUSAHAAN --}}
                        <div class="mb-6">
                            <label for="testing_company_id" class="block text-sm font-semibold text-slate-700 mb-2">
                                Perusahaan
                            </label>

                            <select name="testing_company_id" id="testing_company_id" required
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}"
                                        {{ old('testing_company_id', $testing->testing_company_id) == $company->id ? 'selected' : '' }}>
                                        {{ $company->singkatan }} - {{ $company->nama_pt }}
                                    </option>
                                @endforeach
                            </select>

                            @error('testing_company_id')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- MODUL DAN FEATURE --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                            <div>
                                <label for="modul" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Modul
                                </label>

                                <input type="text" id="modul" name="modul"
                                    value="{{ old('modul', $testing->modul) }}" required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                                @error('modul')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="feature" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Feature
                                </label>

                                <select id="feature" name="feature" required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                                    @foreach ($features as $feature)
                                        <option value="{{ $feature }}"
                                            {{ old('feature', $testing->feature) === $feature ? 'selected' : '' }}>
                                            {{ $feature }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('feature')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>



                        {{-- LEVEL DAN PRIORITY --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">


                            {{-- LEVEL --}}
                            <div>
                                <label for="level" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Level
                                </label>

                                <select id="level" name="level" required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                                    @foreach (['Level 1', 'Level 2', 'Level 3', 'Level 4', 'Level 5'] as $level)
                                        <option value="{{ $level }}"
                                            {{ old('level', $testing->level) === $level ? 'selected' : '' }}>
                                            {{ $level }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('level')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>


                            {{-- PRIORITY --}}
                            <div>
                                <label for="priority" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Priority
                                </label>

                                <select id="priority" name="priority" required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                                    @foreach (['Low', 'Medium', 'High'] as $priority)
                                        <option value="{{ $priority }}"
                                            {{ old('priority', $testing->priority) === $priority ? 'selected' : '' }}>
                                            {{ $priority }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('priority')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>


                        {{-- TESTER DAN TANGGAL OTOMATIS --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                            <div>
                                <label for="tester_name" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Nama Tester (terkunci)
                                </label>

                                <input type="text" id="tester_name" value="{{ $testing->tester_name }}" readonly
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 bg-slate-100 text-slate-600 cursor-not-allowed">

                                <p class="text-xs text-slate-500 mt-2">
                                    Nama tester mengikuti laporan yang tersimpan.
                                </p>
                            </div>

                            <div>
                                <label for="date_found" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Date Found
                                </label>

                                <input type="date" id="date_found"
                                    value="{{ $testing->date_found ? \Illuminate\Support\Carbon::parse($testing->date_found)->format('Y-m-d') : '' }}"
                                    readonly
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 bg-slate-100 text-slate-600 cursor-not-allowed">

                                <p class="text-xs text-slate-500 mt-2">
                                    Tanggal mengikuti tanggal laporan dibuat.
                                </p>
                            </div>

                        </div>

                        {{-- PENJELASAN --}}
                        <div class="mb-6">
                            <label for="laporan_testing" class="block text-sm font-semibold text-slate-700 mb-2">
                                Penjelasan
                            </label>

                            <textarea id="laporan_testing" name="laporan_testing" rows="6" required
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('laporan_testing', $testing->laporan_testing) }}</textarea>

                            @error('laporan_testing')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- BUKTI --}}
                        <div class="mb-8">
                            <label for="bukti" class="block text-sm font-semibold text-slate-700 mb-2">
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

                            <input type="file" id="bukti" name="bukti"
                                accept=".jpg,.jpeg,.png,.webp,.mp4,.mov,.webm"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 bg-white">

                            <p class="text-xs text-slate-500 mt-2">
                                Kosongkan jika tidak ingin mengganti bukti. Maksimal 20 MB.
                            </p>

                            @error('bukti')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- BUTTON --}}
                        <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-3">

                            <a href="{{ route('siswa.testing.index', ['company' => $testing->testing_company_id]) }}"
                                class="px-5 py-3 rounded-xl border border-slate-300 text-slate-700 text-center hover:bg-slate-50 transition">
                                Batal
                            </a>

                            <button type="submit"
                                class="px-5 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
                                Simpan Perubahan
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </main>

    </div>

    @include('components.notification-modal')
</body>

</html>
