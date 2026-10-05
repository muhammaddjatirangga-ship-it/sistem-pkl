<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Testing | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800">

    <div class="min-h-screen flex">

        {{-- SIDEBAR --}}
        <aside
            class="hidden lg:flex w-72 bg-gradient-to-b from-[#0b1f3a] via-[#0d2547] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">

            {{-- LOGO TIM --}}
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

            {{-- MENU --}}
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

            {{-- USER --}}
            <div class="p-4 border-t border-white/10">

                <div class="flex items-center gap-3 px-3 py-3 rounded-xl bg-white/5">

                    <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center font-bold">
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

            </div>

        </aside>


        {{-- MAIN --}}
        <main class="flex-1 lg:ml-72">

            {{-- HEADER --}}
            <header class="sticky top-0 z-30 bg-white border-b border-slate-200">

                <div class="h-20 px-5 sm:px-8 flex items-center justify-between">

                    <div>
                        <p class="text-xs sm:text-sm text-slate-500">
                            Sistem Informasi PKL
                        </p>

                        <h2 class="text-lg sm:text-xl font-bold">
                            Detail Testing
                        </h2>
                    </div>

                    <a
                        href="{{ route('siswa.testing.index', ['company' => $testing->testing_company_id]) }}"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50">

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


            {{-- CONTENT --}}
            <section class="p-5 sm:p-8">

                <div class="max-w-5xl mx-auto">

                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                        {{-- TITLE --}}
                        <div class="px-6 py-5 border-b border-slate-200">

                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                                <div>
                                    <h1 class="text-xl font-bold text-slate-900">
                                        {{ $testing->modul }}
                                    </h1>

                                    <p class="text-sm text-slate-500 mt-1">
                                        {{ $testing->testingCompany->nama_pt ?? $testing->perusahaan }}
                                    </p>
                                </div>

                                <span class="inline-flex w-fit px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $testing->status === 'Berhasil'
                                        ? 'bg-green-50 text-green-700'
                                        : 'bg-red-50 text-red-700' }}">
                                    {{ $testing->status }}
                                </span>

                            </div>

                        </div>


                        {{-- DATA --}}
                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    Modul
                                </p>

                                <p class="mt-1 font-medium text-slate-800">
                                    {{ $testing->modul }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    Feature
                                </p>

                                <p class="mt-1 font-medium text-slate-800">
                                    {{ $testing->feature }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    Severity
                                </p>

                                <p class="mt-1 font-medium text-slate-800">
                                    {{ $testing->severity }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    Priority
                                </p>

                                <p class="mt-1 font-medium text-slate-800">
                                    {{ $testing->priority }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    In Progress
                                </p>

                                <p class="mt-1 font-medium text-slate-800">
                                    {{ $testing->in_progress }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    Tester
                                </p>

                                <p class="mt-1 font-medium text-slate-800">
                                    {{ $testing->tester_name }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    Date Found
                                </p>

                                <p class="mt-1 font-medium text-slate-800">
                                    {{ $testing->date_found?->format('d-m-Y') }}
                                </p>
                            </div>

                        </div>


                        {{-- PENJELASAN --}}
                        <div class="px-6 pb-6">

                            <p class="text-xs font-semibold uppercase text-slate-400">
                                Penjelasan
                            </p>

                            <div class="mt-2 p-4 rounded-xl bg-slate-50 border border-slate-200 text-sm leading-relaxed whitespace-pre-line">
                                {{ $testing->laporan_testing }}
                            </div>

                        </div>


                        {{-- BUKTI --}}
                        @if ($testing->bukti)

                            <div class="px-6 pb-6">

                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    Bukti
                                </p>

                                <a
                                    href="{{ asset('storage/' . $testing->bukti) }}"
                                    target="_blank"
                                    class="mt-2 inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-50 text-blue-700 text-sm font-semibold hover:bg-blue-100">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-4 h-4"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.8">

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M15 10l4.55-2.27A1 1 0 0121 8.62v6.76a1 1 0 01-1.45.89L15 14M5 19h8a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />

                                    </svg>

                                    Lihat Bukti

                                </a>

                            </div>

                        @endif


                        {{-- ACTION --}}
                        <div class="px-6 py-5 bg-slate-50 border-t border-slate-200 flex flex-wrap gap-3">

                            <a
                                href="{{ route('siswa.testing.edit', $testing->id) }}"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-4 h-4"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 20h9" />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M16.5 3.5a2.12 2.12 0 013 3L8 18l-4 1 1-4L16.5 3.5z" />

                                </svg>

                                Edit Testing

                            </a>

                        </div>

                    </div>

                </div>

            </section>

        </main>

    </div>

</body>

</html>