<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Saran Perbaikan | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800">

    <div class="min-h-screen flex">

        {{-- =====================================================
            SIDEBAR
        ====================================================== --}}
        <aside class="hidden lg:flex w-72 bg-gradient-to-b from-[#0b1f3a] via-[#0d2547] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">

            <div class="h-20 flex items-center px-6 border-b border-white/10">
                <div class="w-11 h-11 rounded-xl bg-white shadow-lg shadow-blue-900/30 flex items-center justify-center mr-3 p-1.5 flex-shrink-0">
                    <img
                        src="{{ asset('images/logo-pt.png') }}"
                        alt="Logo PT"
                        class="w-full h-full object-contain"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                    >
                    <div class="hidden w-full h-full items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="#0b376c" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10l9-5 9 5-9 5-9-5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12v4.5c0 .83 2.69 3 6 3s6-2.17 6-3V12"/>
                            <path stroke-linecap="round" d="M21 11v5"/>
                        </svg>
                    </div>
                </div>
                <div class="min-w-0">
                    <h1 class="font-bold text-sm leading-tight tracking-tight truncate">PT Nama Perusahaan</h1>
                    <p class="text-xs text-blue-300">Sistem Informasi PKL</p>
                </div>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-slate-400">Menu Utama</p>

                <a href="{{ route('siswa.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/8 hover:text-white hover:translate-x-1 transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 10v10h14V10"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 20v-6h6v6"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('siswa.laporan') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/8 hover:text-white hover:translate-x-1 transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                        <path stroke-linecap="round" d="M9 8h6M9 12h6M9 16h4"/>
                    </svg>
                    <span>Laporan Harian</span>
                </a>

                <a href="#"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/8 hover:text-white hover:translate-x-1 transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 8l-2 2 2 2m8-4l2 2-2 2M10 6h4M10 18h4"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v3m0 12v3M3 12h3m12 0h3"/>
                        <circle cx="12" cy="12" r="4"/>
                    </svg>
                    <span>Bug / Testing</span>
                </a>

                <a href="{{ route('siswa.saran.index') }}"
                   class="relative flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg shadow-blue-900/30">
                    <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-white rounded-r-full"></span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 18h5M10 21h4"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 15.5c-1.25-1-2-2.53-2-4.25a6 6 0 1112 0c0 1.72-.75 3.25-2 4.25-.8.64-1 1.18-1 2H9c0-.82-.2-1.36-1-2z"/>
                    </svg>
                    <span class="font-medium">Saran Perbaikan</span>
                </a>

                <a href="#"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/8 hover:text-white hover:translate-x-1 transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12a9 9 0 109-9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4v8h8"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                    </svg>
                    <span>Riwayat Laporan</span>
                </a>
            </nav>

            <div class="p-4 border-t border-white/10">
                <div class="flex items-center gap-3 px-3 py-3 mb-2 rounded-xl bg-white/5">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center font-bold shadow-md shadow-blue-900/30">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-400">Siswa</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-red-500/10 hover:text-red-400 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H3"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 5V4a1 1 0 011-1h5a2 2 0 012 2v14a2 2 0 01-2 2h-5a1 1 0 01-1-1v-1"/>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>

        </aside>


        {{-- =====================================================
            MAIN CONTENT
        ====================================================== --}}
        <main class="flex-1 lg:ml-72">

            <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">
                <div class="h-20 px-5 sm:px-8 flex items-center justify-between">
                    <div>
                        <p class="text-xs sm:text-sm text-slate-500">Sistem Informasi PKL</p>
                        <h2 class="text-lg sm:text-xl font-bold text-slate-800">Edit Saran Perbaikan</h2>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="hidden sm:block text-right">
                            <p class="text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-500">Siswa</p>
                        </div>
                        <div class="w-11 h-11 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/25">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </div>
                </div>
            </header>


            <section class="p-5 sm:p-8">

                <div class="max-w-2xl">

                    <a href="{{ route('siswa.saran.index') }}"
                       class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-blue-600 transition mb-5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                        Kembali ke daftar saran
                    </a>

                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">

                        <div class="px-6 py-5 border-b border-slate-200">
                            <h3 class="text-lg font-bold text-slate-900">Ubah Saran Perbaikan</h3>
                            <p class="text-sm text-slate-500 mt-1">
                                Isi berdasarkan hasil testing atau pengamatan kamu selama PKL.
                            </p>
                        </div>

                        {{-- ERROR --}}
                        @if ($errors->any())
                            <div class="mx-6 mt-5 flex items-start gap-3 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path stroke-linecap="round" d="M12 8v4M12 16h.01"/>
                                </svg>
                                <ul class="space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('siswa.saran.update', $saran) }}" class="p-6 space-y-5">
                            @csrf
                            @method('PUT')

                            <div>
                                <label for="pt" class="block text-sm font-semibold text-slate-700 mb-2">
                                    PT / Sistem yang diuji
                                </label>
                                <input
                                    id="pt"
                                    name="pt"
                                    type="text"
                                    value="{{ old('pt', $saran->pt) }}"
                                    placeholder="Contoh: TSI, MTC, TSI&amp;MTC"
                                    class="w-full h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100 transition"
                                    required
                                    autofocus
                                >
                            </div>

                            <div>
                                <label for="fitur" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Fitur
                                </label>
                                <input
                                    id="fitur"
                                    name="fitur"
                                    type="text"
                                    value="{{ old('fitur', $saran->fitur) }}"
                                    placeholder="Contoh: Search, Sidebar, Planning -> Work Order"
                                    class="w-full h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100 transition"
                                    required
                                >
                            </div>

                            <div>
                                <label for="temuan" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Temuan / Issue
                                </label>
                                <textarea
                                    id="temuan"
                                    name="temuan"
                                    rows="4"
                                    placeholder="Jelaskan masalah atau kekurangan yang ditemukan..."
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100 transition resize-none"
                                    required
                                >{{ old('temuan', $saran->temuan) }}</textarea>
                            </div>

                            <div>
                                <label for="saran" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Saran Perbaikan
                                </label>
                                <textarea
                                    id="saran"
                                    name="saran"
                                    rows="4"
                                    placeholder="Tuliskan usulan perbaikan untuk temuan di atas..."
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100 transition resize-none"
                                    required
                                >{{ old('saran', $saran->saran) }}</textarea>
                            </div>

                            <div class="flex items-center gap-3 pt-2">
                                <button type="submit"
                                        class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white text-sm font-semibold shadow-md shadow-blue-500/25 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                                    Simpan Perubahan
                                </button>

                                <a href="{{ route('siswa.saran.index') }}"
                                   class="px-6 py-3 rounded-xl border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50 transition">
                                    Batal
                                </a>
                            </div>

                        </form>

                    </div>

                </div>

            </section>

        </main>

    </div>

</body>

</html>