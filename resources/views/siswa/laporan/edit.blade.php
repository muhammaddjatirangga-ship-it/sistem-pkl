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
    <aside class="hidden lg:flex w-72 bg-gradient-to-b from-[#0b1f3a] via-[#0d2547] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">

        {{-- LOGO --}}
        <div class="h-20 flex items-center px-6 border-b border-white/10">

            <div class="w-11 h-11 rounded-xl bg-white shadow-lg shadow-blue-900/30 flex items-center justify-center mr-3 p-1.5">

                <img
                    src="{{ asset('images/logo pt miu.png') }}"
                    alt="Logo PT"
                    class="w-full h-full object-contain"
                >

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


        {{-- MENU --}}
        <nav class="flex-1 px-4 py-6">

            <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                Menu Utama
            </p>

            {{-- Dashboard --}}
            <a
                href="{{ route('siswa.dashboard') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition"
            >

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.8">

                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3 12l9-9 9 9"/>

                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M5 10v10h14V10"/>

                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M9 20v-6h6v6"/>

                </svg>

                <span>Dashboard</span>

            </a>


            {{-- Laporan --}}
            <a
                href="{{ route('siswa.laporan') }}"
                class="relative flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg shadow-blue-900/30 mt-2"
            >

                <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-white rounded-r-full"></span>

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.8">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"/>

                    <path stroke-linecap="round"
                          d="M9 8h6M9 12h6M9 16h4"/>

                </svg>

                <span class="font-medium">
                    Laporan Harian
                </span>

            </a>

        </nav>


        {{-- USER --}}
        <div class="p-4 border-t border-white/10">

            <div class="flex items-center gap-3 px-3 py-3 mb-2 rounded-xl bg-white/5">

                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center font-bold">

                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                </div>

                <div class="min-w-0">

                    <p class="text-sm font-semibold truncate">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-xs text-slate-400">
                        Siswa
                    </p>

                </div>

            </div>


            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button
                    type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-red-500/10 hover:text-red-400 transition"
                >

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M10 17l5-5-5-5"/>

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M15 12H3"/>

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M13 5V4a1 1 0 011-1h5a2 2 0 012 2v14a2 2 0 01-2 2h-5a1 1 0 01-1-1v-1"/>

                    </svg>

                    <span>Keluar</span>

                </button>

            </form>

        </div>

    </aside>


    {{-- MAIN --}}
    <main class="flex-1 lg:ml-72">

        {{-- TOPBAR --}}
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">

            <div class="h-20 px-5 sm:px-8 flex items-center justify-between">

                <div>

                    <p class="text-xs sm:text-sm text-slate-500">
                        Sistem Informasi PKL
                    </p>

                    <h2 class="text-lg sm:text-xl font-bold text-slate-800">
                        Edit Laporan
                    </h2>

                </div>


                <div class="flex items-center gap-3">

                    <div class="hidden sm:block text-right">

                        <p class="text-sm font-semibold text-slate-800">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="text-xs text-slate-500">
                            Siswa
                        </p>

                    </div>


                    <div class="w-11 h-11 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/25">

                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                    </div>

                </div>

            </div>

        </header>


        {{-- CONTENT --}}
        <section class="p-5 sm:p-8">

            {{-- BACK --}}
            <a
                href="{{ route('siswa.laporan') }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-blue-600 transition mb-6"
            >

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-4 h-4"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M15 19l-7-7 7-7"/>

                </svg>

                Kembali ke Laporan

            </a>


            {{-- FORM CARD --}}
            <div class="max-w-4xl mx-auto">

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                    {{-- HEADER --}}
                    <div class="px-6 sm:px-8 py-6 border-b border-slate-200">

                        <h1 class="text-xl sm:text-2xl font-bold text-slate-900">
                            Edit Laporan Harian
                        </h1>

                        <p class="text-sm text-slate-500 mt-1">
                            Perbarui data kegiatan PKL yang sudah kamu buat.
                        </p>

                    </div>


                    {{-- FORM --}}
                    <form
                        method="POST"
                        action="{{ route('siswa.laporan.update', $laporan) }}"
                        class="p-6 sm:p-8"
                    >

                        @csrf
                        @method('PUT')


                        {{-- ERROR --}}
                        @if ($errors->any())

                            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700">

                                <p class="font-semibold mb-2">
                                    Ada data yang perlu diperbaiki:
                                </p>

                                <ul class="list-disc list-inside text-sm space-y-1">

                                    @foreach ($errors->all() as $error)

                                        <li>{{ $error }}</li>

                                    @endforeach

                                </ul>

                            </div>

                        @endif


                        {{-- TANGGAL --}}
                        <div class="mb-6">

                            <label
                                for="tanggal"
                                class="block text-sm font-semibold text-slate-700 mb-2"
                            >
                                Tanggal
                            </label>

                            <input
                                type="date"
                                id="tanggal"
                                name="tanggal"
                                value="{{ old('tanggal', $laporan->tanggal?->format('Y-m-d')) }}"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 outline-none transition"
                                required
                            >

                        </div>


                        {{-- JUDUL --}}
                        <div class="mb-6">

                            <label
                                for="judul"
                                class="block text-sm font-semibold text-slate-700 mb-2"
                            >
                                Hal yang Dilakukan
                            </label>

                            <input
                                type="text"
                                id="judul"
                                name="judul"
                                value="{{ old('judul', $laporan->judul) }}"
                                placeholder="Contoh: Membuat halaman login"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 outline-none transition"
                                required
                            >

                        </div>


                        {{-- KEGIATAN --}}
                        <div class="mb-6">

                            <label
                                for="kegiatan"
                                class="block text-sm font-semibold text-slate-700 mb-2"
                            >
                                Penjelasan Kegiatan
                            </label>

                            <textarea
                                id="kegiatan"
                                name="kegiatan"
                                rows="6"
                                placeholder="Jelaskan kegiatan yang kamu lakukan..."
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 outline-none transition resize-none"
                                required
                            >{{ old('kegiatan', $laporan->kegiatan) }}</textarea>

                        </div>


                        {{-- STATUS --}}
                        <div class="mb-8">

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Status
                            </label>

                            <div class="px-4 py-3 rounded-xl bg-slate-100 border border-slate-200 text-sm text-slate-600">

                                {{ $laporan->status }}

                                <input
                                    type="hidden"
                                    name="status"
                                    value="{{ $laporan->status }}"
                                >

                            </div>

                            <p class="text-xs text-slate-400 mt-2">
                                Status laporan tidak dapat diubah oleh siswa.
                            </p>

                        </div>


                        {{-- BUTTON --}}
                        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

                            <a
                                href="{{ route('siswa.laporan') }}"
                                class="inline-flex items-center justify-center px-5 py-3 rounded-xl border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50 transition"
                            >
                                Batal
                            </a>


                            <button
                                type="submit"
                                class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 shadow-lg shadow-blue-600/20 hover:-translate-y-0.5 transition"
                            >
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