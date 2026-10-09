<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Bug / Testing | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800">

    <div class="min-h-screen flex">

        {{-- SIDEBAR --}}
        <aside
            class="hidden lg:flex w-72 bg-gradient-to-b from-[#0b1f3a] via-[#0d2547] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">

            {{-- LOGO --}}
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

                {{-- DASHBOARD --}}
                <a
                    href="{{ route('siswa.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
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


                {{-- LAPORAN HARIAN --}}
                <a
                    href="{{ route('siswa.laporan') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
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


                {{-- TESTING ACTIVE --}}
                <a
                    href="{{ route('siswa.testing.index') }}"
                    class="relative flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg">

                    <span
                        class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-white rounded-r-full">
                    </span>

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M8 8l-2 2 2 2m8-4l2 2-2 2M10 6h4M10 18h4" />

                        <circle
                            cx="12"
                            cy="12"
                            r="4" />

                    </svg>

                    Bug / Testing

                </a>


                {{-- SARAN PERBAIKAN --}}
                <a
                    href="{{ route('siswa.saran.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M9.5 18h5M10 21h4M8 15.5c-1.25-1-2-2.53-2-4.25a6 6 0 1112 0c0 1.72-.75 3.25-2 4.25-.8.64-1 1.36-1 2H9c0-.82-.2-1.36-1-2z" />

                    </svg>

                    Saran Perbaikan

                </a>

            </nav>


            {{-- USER --}}
            <div class="p-4 border-t border-white/10">

                <div class="flex items-center gap-3 px-3 py-3 rounded-xl bg-white/5">

                    <div
                        class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center font-bold">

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


            {{-- LOGOUT --}}
            <form
                method="POST"
                action="{{ route('logout') }}"
                class="px-4 pb-4"
            >

                @csrf

                <button
                    type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-red-500/10 hover:text-red-400 transition"
                >

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M10 17l5-5-5-5"
                        />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M15 12H3"
                        />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M13 5V4a1 1 0 011-1h5a2 2 0 012 2v14a2 2 0 01-2 2h-5a1 1 0 01-1-1v-1"
                        />

                    </svg>

                    <span>
                        Keluar
                    </span>

                </button>

            </form>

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
                            Detail Bug / Testing
                        </h2>

                    </div>

                </div>

            </header>


            {{-- CONTENT --}}
            <section class="p-5 sm:p-8">

                <div class="max-w-5xl mx-auto">


                    {{-- =========================================
                        DETAIL TESTING
                    ========================================== --}}
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">


                        {{-- TITLE --}}
                        <div class="px-6 py-5 border-b border-slate-200">

                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                                <div>

                                    <h1 class="text-xl font-bold text-slate-900">
                                        {{ $testing->modul }}
                                    </h1>

                                    <p class="text-sm text-slate-500 mt-1">
                                        {{ $testing->testingCompany->nama_pt ?? '-' }}
                                    </p>

                                </div>

                            </div>

                        </div>


                        {{-- DATA --}}
                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                            {{-- MODUL --}}
                            <div>

                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    Modul
                                </p>

                                <p class="mt-1 font-medium text-slate-800">
                                    {{ $testing->modul }}
                                </p>

                            </div>


                            {{-- FEATURE --}}
                            <div>

                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    Feature
                                </p>

                                <p class="mt-1 font-medium text-slate-800">
                                    {{ $testing->feature }}
                                </p>

                            </div>


                            {{-- SEVERITY --}}
                            <div>

                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    Severity
                                </p>

                                <p class="mt-1 font-medium text-slate-800">
                                    {{ $testing->severity }}
                                </p>

                            </div>


                            {{-- PRIORITY --}}
                            <div>

                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    Priority
                                </p>

                                <p class="mt-1 font-medium text-slate-800">
                                    {{ $testing->priority }}
                                </p>

                            </div>


                            {{-- IN PROGRESS --}}
                            <div>

                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    In Progress
                                </p>

                                <p class="mt-1 font-medium text-slate-800">
                                    {{ $testing->in_progress }}
                                </p>

                            </div>


                            {{-- TESTER --}}
                            <div>

                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    Tester
                                </p>

                                <p class="mt-1 font-medium text-slate-800">
                                    {{ $testing->tester_name }}
                                </p>

                            </div>


                            {{-- DATE --}}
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

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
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

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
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


                    {{-- =========================================
                        CATATAN PEMBIMBING
                    ========================================== --}}
                    <div id="catatan-section" class="mt-6 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                        {{-- HEADER --}}
                        <div class="px-6 py-5 border-b border-slate-200">

                            <div class="flex items-center gap-3">

                                <div
                                    class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="w-5 h-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.8">

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M8 10h8M8 14h5M6 19l-3 2 1-4a8 8 0 1114-4.9" />

                                    </svg>

                                </div>

                                <div>

                                    <h3 class="text-lg font-bold text-slate-900">
                                        Catatan Pembimbing
                                    </h3>

                                    <p class="text-sm text-slate-500 mt-1">
                                        Catatan atau arahan yang diberikan pembimbing untuk testing ini.
                                    </p>

                                </div>

                            </div>

                        </div>


                        {{-- ISI CATATAN --}}
                        <div class="p-6">

                            @if ($testing->comments->count() > 0)

                                <div class="space-y-4">

                                    @foreach ($testing->comments as $comment)

                                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">

                                            <div class="flex items-start justify-between gap-4">

                                                <div class="flex items-center gap-3">

                                                    <div
                                                        class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-blue-700 text-white flex items-center justify-center font-bold">

                                                        {{ strtoupper(substr($comment->user->name ?? 'P', 0, 1)) }}

                                                    </div>

                                                    <div>

                                                        <p class="font-semibold text-slate-800">

                                                            {{ $comment->user->name ?? 'Pembimbing' }}

                                                        </p>

                                                        <p class="text-xs text-slate-400">

                                                            Pembimbing

                                                            @if ($comment->created_at)
                                                                • {{ $comment->created_at->format('d M Y, H:i') }}
                                                            @endif

                                                        </p>

                                                    </div>

                                                </div>

                                            </div>


                                            <div class="mt-4">

                                                <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">

                                                    {{ $comment->catatan }}

                                                </p>

                                            </div>

                                        </div>

                                    @endforeach

                                </div>

                            @else

                                {{-- BELUM ADA CATATAN --}}
                                <div class="py-10 text-center">

                                    <div
                                        class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center">

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="w-7 h-7"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="1.8">

                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M8 10h8M8 14h5M6 19l-3 2 1-4a8 8 0 1114-4.9" />

                                        </svg>

                                    </div>

                                    <h4 class="mt-4 font-semibold text-slate-700">
                                        Belum ada catatan pembimbing
                                    </h4>

                                    <p class="text-sm text-slate-400 mt-1">
                                        Pembimbing belum memberikan catatan untuk testing ini.
                                    </p>

                                </div>

                            @endif

                        </div>

                    </div>


                    {{-- KEMBALI --}}
                    <div class="mt-6">

                        <a
                            href="{{ route('siswa.testing.index', ['company' => $testing->testing_company_id]) }}"
                            class="inline-flex items-center gap-2 px-5 py-3 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 transition">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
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

                            Kembali ke Testing

                        </a>

                    </div>

                </div>

            </section>

        </main>

    </div>

</body>

</html>