<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Laporan | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800">


    <div class="min-h-screen flex">

        {{-- SIDEBAR --}}
@include('partials.sidebar', ['lebar' => 'w-56'])

        {{-- MAIN --}}
        <main class="flex-1 min-w-0 lg:ml-56">

            {{-- TOPBAR --}}
            <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">

                <div class="h-12 px-4 sm:px-5 flex items-center justify-between">

                    {{-- TITLE --}}
                    <div class="min-w-0">
                        <p class="text-[9px] sm:text-[10px] text-slate-500 leading-tight">
                            Sistem Informasi PKL
                        </p>

                        <h2 class="text-sm sm:text-base font-semibold text-slate-800 leading-tight mt-0.5">
                            Edit Laporan
                        </h2>
                    </div>

                    {{-- USER --}}
                    <div class="flex items-center gap-2 flex-shrink-0">

                        <div class="hidden sm:block text-right">
                            <p class="text-[11px] font-semibold text-slate-800 leading-tight">
                                {{ auth()->user()->name }}
                            </p>
                            <p class="text-[9px] text-slate-500 leading-tight mt-0.5">
                                Siswa PKL
                            </p>
                        </div>

                        <div
                            class="w-7 h-7 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center text-[11px] font-bold shadow-sm">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>

                    </div>
                </div>
            </header>

            {{-- CONTENT --}}
            <section class="p-4 sm:p-5">

                {{-- VALIDATION ERRORS --}}
                @if ($errors->any())
                    <div class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700">

                        <p class="text-sm font-semibold mb-2">
                            Ada data yang perlu diperbaiki:
                        </p>

                        <ul class="list-disc list-inside text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- BACK --}}
                <a href="{{ route('siswa.laporan') }}"
                    class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-500 hover:text-blue-600 transition mb-4">

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>

                    Kembali ke Laporan
                </a>

                {{-- FORM CARD --}}
                <div class="max-w-4xl mx-auto">

                    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">

                        {{-- CARD HEADER --}}
                        <div class="px-5 sm:px-7 py-4 border-b border-slate-200 bg-white">

                            <div class="flex items-center gap-3">

                                <div
                                    class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">

                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M11 4H5a2 2 0 00-2 2v13a2 2 0 002 2h13a2 2 0 002-2v-6" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M17.5 2.5a2.12 2.12 0 013 3L12 14l-4 1 1-4 8.5-8.5z" />
                                    </svg>

                                </div>

                                <div>
                                    <h2 class="text-base sm:text-lg font-bold text-slate-800">
                                        Informasi Laporan
                                    </h2>

                                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                                        Ubah tanggal dan detail kegiatan PKL.
                                    </p>
                                </div>

                            </div>
                        </div>

                        {{-- FORM --}}
                        <form method="POST" action="{{ route('siswa.laporan.update', $laporan) }}"
                            class="p-5 sm:p-7">

                            @csrf
                            @method('PUT')

                            {{-- TANGGAL --}}
                            <div class="mb-5">

                                <label for="tanggal"
                                    class="block text-xs sm:text-sm font-semibold text-slate-700 mb-2">
                                    Tanggal
                                    <span class="text-red-500">*</span>
                                </label>

                                <input type="date" id="tanggal" name="tanggal"
                                    value="{{ old('tanggal', $laporan->tanggal?->format('Y-m-d')) }}"
                                    class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-200 bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 outline-none transition"
                                    required>

                                @error('tanggal')
                                    <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- JUDUL --}}
                            <div class="mb-5">

                                <label for="judul"
                                    class="block text-xs sm:text-sm font-semibold text-slate-700 mb-2">
                                    Hal yang Dilakukan
                                    <span class="text-red-500">*</span>
                                </label>

                                <input type="text" id="judul" name="judul"
                                    value="{{ old('judul', $laporan->judul) }}"
                                    placeholder="Contoh: Membuat halaman login"
                                    class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-200 bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 outline-none transition"
                                    required>

                                @error('judul')
                                    <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- KEGIATAN --}}
                            <div class="mb-6">

                                <label for="kegiatan"
                                    class="block text-xs sm:text-sm font-semibold text-slate-700 mb-2">
                                    Penjelasan Kegiatan
                                    <span class="text-red-500">*</span>
                                </label>

                                <textarea id="kegiatan" name="kegiatan" rows="6" placeholder="Jelaskan kegiatan yang kamu lakukan..."
                                    class="w-full px-3.5 py-3 text-sm rounded-lg border border-slate-200 bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 outline-none transition resize-y"
                                    required>{{ old('kegiatan', $laporan->kegiatan) }}</textarea>

                                @error('kegiatan')
                                    <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- BUTTON --}}
                            <div
                                class="flex flex-col-reverse sm:flex-row sm:justify-between sm:items-center gap-3 pt-4 border-t border-slate-100">

                                <p class="text-[11px] text-slate-400">
                                    <span class="text-red-500">*</span>
                                    Wajib diisi
                                </p>

                                <div class="flex flex-col-reverse sm:flex-row gap-2.5">

                                    <a href="{{ route('siswa.laporan') }}"
                                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-slate-200 text-xs sm:text-sm text-slate-600 font-semibold hover:bg-slate-50 transition">

                                        Batal
                                    </a>

                                    <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-blue-600 text-white text-xs sm:text-sm font-semibold hover:bg-blue-700 shadow-sm shadow-blue-600/20 transition">

                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>

                                        Simpan Perubahan
                                    </button>

                                </div>
                            </div>

                        </form>
                    </div>
                </div>

                {{-- FOOTER --}}
                <div class="mt-5 text-center">
                    <p class="text-[10px] sm:text-xs text-slate-400">
                        Sistem Informasi Laporan PKL • 2026
                    </p>
                </div>

            </section>
        </main>
    </div>


    @include('components.notification-modal')
</body>

</html>
