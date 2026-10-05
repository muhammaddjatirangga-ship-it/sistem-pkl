<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Testing | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>

        @keyframes pageFade {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes cardIn {
            from {
                opacity: 0;
                transform: translateY(14px) scale(.985);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes modalIn {
            from {
                opacity: 0;
                transform: translateY(18px) scale(.97);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .page-enter {
            animation: pageFade .55s ease-out both;
        }

        .section-card {
            animation: cardIn .5s ease-out both;
        }

        .modal-box {
            animation: modalIn .25s ease-out both;
        }

    </style>

</head>


<body class="bg-slate-100 text-slate-800">

<div class="min-h-screen flex">


    {{-- =====================================================
        SIDEBAR
    ====================================================== --}}

    <aside
        class="hidden lg:flex w-72 bg-gradient-to-b from-[#0b1f3a] via-[#0d2547] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40"
    >


        {{-- =================================================
            LOGO PT
        ================================================== --}}

        <div
            class="h-20 flex items-center px-6 border-b border-white/10"
        >

            <div
                class="w-11 h-11 rounded-xl bg-white shadow-lg shadow-blue-900/30 flex items-center justify-center mr-3 p-1.5 flex-shrink-0"
            >

                <img
                    src="{{ asset('images/logo pt miu.png') }}"
                    alt="Logo PT"
                    class="w-full h-full object-contain"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                >


                {{-- LOGO CADANGAN --}}

                <div
                    class="hidden w-full h-full items-center justify-center"
                >

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-6 h-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="#0b376c"
                        stroke-width="1.8"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M3 10l9-5 9 5-9 5-9-5z"
                        />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M6 12v4.5c0 .83 2.69 3 6 3s6-2.17 6-3V12"
                        />

                        <path
                            stroke-linecap="round"
                            d="M21 11v5"
                        />

                    </svg>

                </div>

            </div>


            <div class="min-w-0">

                <h1
                    class="font-bold text-sm leading-tight tracking-tight truncate"
                >
                    PT Mitra Inovasi Unggul
                </h1>

                <p class="text-xs text-blue-300">
                    Sistem Informasi PKL
                </p>

            </div>

        </div>



        {{-- =================================================
            MENU
        ================================================== --}}

        <nav
            class="flex-1 px-4 py-6 space-y-2 overflow-y-auto"
        >

            <p
                class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-slate-400"
            >
                Menu Utama
            </p>



            {{-- =================================================
                DASHBOARD
            ================================================== --}}

            <a
                href="{{ route('siswa.dashboard') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/8 hover:text-white hover:translate-x-1 transition-all duration-200"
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
                        d="M3 12l9-9 9 9"
                    />

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M5 10v10h14V10"
                    />

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M9 20v-6h6v6"
                    />

                </svg>


                <span>
                    Dashboard
                </span>

            </a>



            {{-- =================================================
                LAPORAN HARIAN
            ================================================== --}}

            <a
                href="{{ route('siswa.laporan') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/8 hover:text-white hover:translate-x-1 transition-all duration-200"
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
                        d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"
                    />

                    <path
                        stroke-linecap="round"
                        d="M9 8h6M9 12h6M9 16h4"
                    />

                </svg>


                <span>
                    Laporan Harian
                </span>

            </a>



            {{-- =================================================
                BUG / TESTING - ACTIVE
            ================================================== --}}

            <a
                href="{{ route('siswa.testing.index') }}"
                class="relative flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg shadow-blue-900/30"
            >

                <span
                    class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-white rounded-r-full"
                >
                </span>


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
                        d="M8 8l-2 2 2 2m8-4l2 2-2 2M10 6h4M10 18h4"
                    />

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M12 3v3m0 12v3M3 12h3m12 0h3"
                    />

                    <circle
                        cx="12"
                        cy="12"
                        r="4"
                    />

                </svg>


                <span class="font-medium">
                    Bug / Testing
                </span>

            </a>



            {{-- =================================================
                SARAN PERBAIKAN
            ================================================== --}}

            <a
                href="{{ route('siswa.saran.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/8 hover:text-white hover:translate-x-1 transition-all duration-200"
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
                        d="M9.5 18h5M10 21h4"
                    />

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M8 15.5c-1.25-1-2-2.53-2-4.25a6 6 0 1112 0c0 1.72-.75 3.25-2 4.25-.8.64-1 1.18-1 2H9c0-.82-.2-1.36-1-2z"
                    />

                </svg>


                <span>
                    Saran Perbaikan
                </span>

            </a>

        </nav>



        {{-- =================================================
            PROFILE / LOGOUT
        ================================================== --}}

        <div
            class="p-4 border-t border-white/10"
        >

            @auth

                <div
                    class="flex items-center gap-3 px-3 py-3 mb-2 rounded-xl bg-white/5"
                >

                    <div
                        class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center font-bold shadow-md shadow-blue-900/30"
                    >

                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                    </div>


                    <div class="min-w-0">

                        <p
                            class="text-sm font-semibold truncate"
                        >
                            {{ auth()->user()->name }}
                        </p>

                        <p class="text-xs text-slate-400">
                            Siswa • {{ auth()->user()->kelompok }}
                        </p>

                    </div>

                </div>



                {{-- =================================================
                    LOGOUT
                ================================================== --}}

                <form
                    method="POST"
                    action="{{ route('logout') }}"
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

            @endauth

        </div>

    </aside>



    {{-- =====================================================
        MAIN CONTENT
    ====================================================== --}}

    <main class="flex-1 lg:ml-72">



        {{-- =================================================
            TOPBAR
        ================================================== --}}

        <header
            class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200"
        >

            <div
                class="h-20 px-5 sm:px-8 flex items-center justify-between"
            >

                <div>

                    <p class="text-xs sm:text-sm text-slate-500">
                        Sistem Informasi PKL
                    </p>

                    <h2 class="text-lg sm:text-xl font-bold text-slate-800">
                        Testing
                    </h2>

                </div>



                @auth

                    <div class="flex items-center gap-3">


                        {{-- NOTIFICATION --}}

                        <button
                            type="button"
                            class="relative w-10 h-10 rounded-xl border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-50 hover:border-slate-300 transition"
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
                                    d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-12 0v3.2a2 2 0 01-.6 1.4L4 17h5"
                                />

                                <path
                                    stroke-linecap="round"
                                    d="M10 20h4"
                                />

                            </svg>


                            <span
                                class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full"
                            >
                            </span>

                        </button>



                        {{-- USER NAME --}}

                        <div
                            class="hidden sm:block text-right"
                        >

                            <p
                                class="text-sm font-semibold text-slate-800"
                            >
                                {{ auth()->user()->name }}
                            </p>

                            <p class="text-xs text-slate-500">
                                Siswa • {{ auth()->user()->kelompok }}
                            </p>

                        </div>



                        {{-- AVATAR --}}

                        <div
                            class="w-11 h-11 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/25"
                        >

                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                        </div>

                    </div>

                @endauth

            </div>

        </header>



        {{-- =================================================
            CONTENT
        ================================================== --}}

        <section
            class="p-5 sm:p-8 page-enter"
        >



            {{-- =================================================
                HERO
            ================================================== --}}

            <div
                class="relative overflow-hidden mb-8 rounded-2xl bg-gradient-to-br from-[#0d2b57] via-[#12408c] to-[#1a56b8] px-6 sm:px-8 py-8 sm:py-10 text-white shadow-lg shadow-blue-900/15"
            >

                <span
                    class="pointer-events-none absolute -right-10 -top-16 w-56 h-56 rounded-full bg-white/10"
                >
                </span>

                <span
                    class="pointer-events-none absolute right-16 bottom-[-60px] w-40 h-40 rounded-full bg-white/5"
                >
                </span>


                <div class="relative z-10">

                    <h1 class="text-2xl sm:text-3xl font-bold">
                        Bug / Testing
                    </h1>

                    <p class="text-sm sm:text-base text-blue-100/80 mt-2 max-w-lg">
                        Kelola dan catat hasil testing aplikasi selama kegiatan PKL.
                    </p>

                </div>

            </div>



            {{-- =================================================
                SUCCESS
            ================================================== --}}

            @if (session('success'))

                <div
                    class="mb-6 px-5 py-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm"
                >

                    {{ session('success') }}

                </div>

            @endif



            {{-- =================================================
                PILIH PERUSAHAAN
            ================================================== --}}

            <div
                class="section-card bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-7"
            >

                <div
                    class="px-6 py-5 border-b border-slate-200"
                >

                    <h3 class="text-lg font-bold text-slate-900">
                        Pilih Perusahaan
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Pilih PT untuk melihat laporan testing.
                    </p>

                </div>


                <div class="p-6">

                    <div
                        class="flex flex-col lg:flex-row gap-3"
                    >


                        {{-- DROPDOWN --}}

                        <form
                            action="{{ route('siswa.testing.index') }}"
                            method="GET"
                            class="flex-1"
                        >

                            <select
                                name="company"
                                onchange="this.form.submit()"
                                class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500 py-3"
                            >

                                <option value="">
                                    Pilih PT
                                </option>


                                @foreach ($companies as $company)

                                    <option
                                        value="{{ $company->id }}"
                                        {{ $selectedCompany && $selectedCompany->id == $company->id ? 'selected' : '' }}
                                    >

                                        {{ $company->nama_pt }}
                                        ({{ strtoupper($company->singkatan) }})

                                    </option>

                                @endforeach

                            </select>

                        </form>



                        {{-- TAMBAH PT --}}

                        <button
                            type="button"
                            onclick="openAddCompanyModal()"
                            class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition"
                        >

                            <span class="text-lg">
                                +
                            </span>

                            Tambah PT

                        </button>



                        {{-- EDIT PT --}}

                        <button
                            type="button"
                            onclick="openEditCompanyModal()"
                            class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-amber-300 bg-amber-50 text-amber-700 font-semibold hover:bg-amber-100 transition disabled:opacity-50 disabled:cursor-not-allowed"
                            {{ $selectedCompany ? '' : 'disabled' }}
                        >

                            <svg
                                class="w-4 h-4"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 20h9"
                                />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4z"
                                />

                            </svg>

                            Edit PT

                        </button>

                    </div>

                </div>

            </div>



            {{-- =================================================
                LAPORAN TESTING
            ================================================== --}}

            @if ($selectedCompany)

                <div
                    class="section-card bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden"
                >

                    <div
                        class="px-6 py-5 border-b border-slate-200 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4"
                    >

                        <div>

                            <h3 class="text-lg font-bold text-slate-900">
                                Laporan Testing
                            </h3>

                            <p class="text-sm text-slate-500 mt-1">

                                {{ $selectedCompany->nama_pt }}
                                ({{ strtoupper($selectedCompany->singkatan) }})

                            </p>

                        </div>


                        <a
                            href="{{ route('siswa.testing.create', ['company' => $selectedCompany->id]) }}"
                            class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition"
                        >

                            <span class="text-lg">
                                +
                            </span>

                            Laporan Testing

                        </a>

                    </div>



                    @if ($testings->count() > 0)

                        <div class="overflow-x-auto">

                            <table class="w-full min-w-[1250px]">

                                <thead class="bg-slate-50">

                                    <tr>

                                        <th class="px-5 py-4 text-left text-xs font-semibold text-slate-500">
                                            No
                                        </th>

                                        <th class="px-5 py-4 text-left text-xs font-semibold text-slate-500">
                                            Modul
                                        </th>

                                        <th class="px-5 py-4 text-left text-xs font-semibold text-slate-500">
                                            Feature
                                        </th>

                                        <th class="px-5 py-4 text-left text-xs font-semibold text-slate-500">
                                            Penjelasan
                                        </th>

                                        <th class="px-5 py-4 text-left text-xs font-semibold text-slate-500">
                                            Severity
                                        </th>

                                        <th class="px-5 py-4 text-left text-xs font-semibold text-slate-500">
                                            Priority
                                        </th>

                                        <th class="px-5 py-4 text-left text-xs font-semibold text-slate-500">
                                            In Progress
                                        </th>

                                        <th class="px-5 py-4 text-left text-xs font-semibold text-slate-500">
                                            Bukti
                                        </th>

                                        <th class="px-5 py-4 text-left text-xs font-semibold text-slate-500">
                                            Tester Name
                                        </th>

                                        <th class="px-5 py-4 text-left text-xs font-semibold text-slate-500">
                                            Date Found
                                        </th>

                                        <th class="px-5 py-4 text-left text-xs font-semibold text-slate-500">
                                            Aksi
                                        </th>

                                    </tr>

                                </thead>


                                <tbody class="divide-y divide-slate-100">

                                    @foreach ($testings as $testing)

                                        <tr class="hover:bg-slate-50 transition">


                                            <td class="px-5 py-4 text-sm font-semibold text-slate-600">
                                                {{ $loop->iteration }}
                                            </td>


                                            <td class="px-5 py-4 text-sm text-slate-700">
                                                {{ $testing->modul }}
                                            </td>


                                            <td class="px-5 py-4 text-sm text-slate-700">
                                                {{ $testing->feature }}
                                            </td>


                                            <td class="px-5 py-4 text-sm text-slate-600 max-w-xs">
                                                {{ $testing->laporan_testing }}
                                            </td>


                                            <td class="px-5 py-4">

                                                @php

                                                    $severityClass = match ($testing->severity) {

                                                        'Low'
                                                            => 'bg-slate-100 text-slate-600',

                                                        'Medium'
                                                            => 'bg-amber-100 text-amber-700',

                                                        'High'
                                                            => 'bg-red-100 text-red-700',

                                                        'Critical'
                                                            => 'bg-red-700 text-white',

                                                        default
                                                            => 'bg-slate-100 text-slate-600',
                                                    };

                                                @endphp


                                                <span
                                                    class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $severityClass }}"
                                                >

                                                    {{ $testing->severity }}

                                                </span>

                                            </td>


                                            <td class="px-5 py-4">

                                                @php

                                                    $priorityClass = match ($testing->priority) {

                                                        'Low'
                                                            => 'bg-slate-100 text-slate-600',

                                                        'Medium'
                                                            => 'bg-amber-100 text-amber-700',

                                                        'High'
                                                            => 'bg-red-100 text-red-700',

                                                        default
                                                            => 'bg-slate-100 text-slate-600',
                                                    };

                                                @endphp


                                                <span
                                                    class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $priorityClass }}"
                                                >

                                                    {{ $testing->priority }}

                                                </span>

                                            </td>


                                            <td class="px-5 py-4">

                                                @php

                                                    $progressClass = match ($testing->in_progress) {

                                                        'Open'
                                                            => 'bg-blue-100 text-blue-700',

                                                        'In Progress'
                                                            => 'bg-amber-100 text-amber-700',

                                                        'Fixed'
                                                            => 'bg-emerald-100 text-emerald-700',

                                                        'Closed'
                                                            => 'bg-slate-200 text-slate-700',

                                                        default
                                                            => 'bg-slate-100 text-slate-600',
                                                    };

                                                @endphp


                                                <span
                                                    class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $progressClass }}"
                                                >

                                                    {{ $testing->in_progress }}

                                                </span>

                                            </td>


                                            {{-- =================================================
                                                BUKTI - DIUBAH KE MODAL
                                            ================================================== --}}

                                            <td class="px-5 py-4">

                                                @if ($testing->bukti)

                                                    <button
                                                        type="button"
                                                        onclick="openEvidenceModal('{{ url('/storage/' . $testing->bukti) }}')"
                                                        class="text-sm font-semibold text-blue-600 hover:text-blue-800 transition"
                                                    >

                                                        Lihat Bukti

                                                    </button>

                                                @else

                                                    <span class="text-sm text-slate-400">
                                                        Tidak ada
                                                    </span>

                                                @endif

                                            </td>


                                            <td class="px-5 py-4 text-sm text-slate-700">
                                                {{ $testing->tester_name }}
                                            </td>


                                            <td class="px-5 py-4 text-sm text-slate-700 whitespace-nowrap">
                                                {{ $testing->date_found?->format('d/m/Y') }}
                                            </td>


                                            <td class="px-5 py-4">

                                                <div class="flex items-center gap-2">


                                                    {{-- VIEW --}}

                                                    <a
                                                        href="{{ route('siswa.testing.show', $testing->id) }}"
                                                        title="Lihat"
                                                        class="w-9 h-9 rounded-lg border border-slate-200 text-blue-600 flex items-center justify-center hover:bg-blue-50 transition"
                                                    >

                                                        <svg
                                                            class="w-4 h-4"
                                                            fill="none"
                                                            viewBox="0 0 24 24"
                                                            stroke="currentColor"
                                                            stroke-width="1.8"
                                                        >

                                                            <path
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"
                                                            />

                                                            <circle
                                                                cx="12"
                                                                cy="12"
                                                                r="3"
                                                            />

                                                        </svg>

                                                    </a>



                                                    {{-- EDIT --}}

                                                    <a
                                                        href="{{ route('siswa.testing.edit', $testing->id) }}"
                                                        title="Edit"
                                                        class="w-9 h-9 rounded-lg border border-slate-200 text-amber-600 flex items-center justify-center hover:bg-amber-50 transition"
                                                    >

                                                        <svg
                                                            class="w-4 h-4"
                                                            fill="none"
                                                            viewBox="0 0 24 24"
                                                            stroke="currentColor"
                                                            stroke-width="1.8"
                                                        >

                                                            <path
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                d="M12 20h9"
                                                            />

                                                            <path
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4z"
                                                            />

                                                        </svg>

                                                    </a>



                                                    {{-- DELETE --}}

                                                    <form
                                                        action="{{ route('siswa.testing.destroy', $testing->id) }}"
                                                        method="POST"
                                                    >

                                                        @csrf

                                                        @method('DELETE')


                                                        <button
                                                            type="submit"
                                                            title="Hapus"
                                                            onclick="return confirm('Yakin ingin menghapus laporan testing ini?')"
                                                            class="w-9 h-9 rounded-lg border border-slate-200 text-red-600 flex items-center justify-center hover:bg-red-50 transition"
                                                        >

                                                            <svg
                                                                class="w-4 h-4"
                                                                fill="none"
                                                                viewBox="0 0 24 24"
                                                                stroke="currentColor"
                                                                stroke-width="1.8"
                                                            >

                                                                <path
                                                                    stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    d="M4 7h16"
                                                                />

                                                                <path
                                                                    stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    d="M10 11v6"
                                                                />

                                                                <path
                                                                    stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    d="M14 11v6"
                                                                />

                                                                <path
                                                                    stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    d="M6 7l1 13h10l1-13"
                                                                />

                                                                <path
                                                                    stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    d="M9 7V4h6v3"
                                                                />

                                                            </svg>

                                                        </button>

                                                    </form>

                                                </div>

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @else

                        <div
                            class="px-6 py-14 text-center"
                        >

                            <div
                                class="w-16 h-16 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto"
                            >

                                <svg
                                    class="w-8 h-8"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M9 3h6"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M10 3v6l-5.5 8.5A2 2 0 0 0 6.2 21h11.6a2 2 0 0 0 1.7-3.5L14 9V3"
                                    />

                                </svg>

                            </div>


                            <h4
                                class="mt-4 font-bold text-slate-700"
                            >
                                Belum ada laporan testing
                            </h4>


                            <p
                                class="text-sm text-slate-400 mt-1"
                            >

                                Belum ada data testing untuk
                                {{ $selectedCompany->nama_pt }}.

                            </p>

                        </div>

                    @endif

                </div>

            @else

                <div
                    class="section-card bg-white border border-slate-200 rounded-2xl shadow-sm px-6 py-14 text-center"
                >

                    <h4 class="font-bold text-slate-700">
                        Pilih perusahaan terlebih dahulu
                    </h4>

                    <p class="text-sm text-slate-400 mt-1">
                        Pilih PT pada dropdown untuk melihat laporan testing.
                    </p>

                </div>

            @endif

        </section>

    </main>

</div>



{{-- =====================================================
    MODAL TAMBAH PT
====================================================== --}}

<div
    id="addCompanyModal"
    class="fixed inset-0 z-50 hidden bg-slate-950/50 backdrop-blur-sm p-4"
>

    <div class="min-h-full flex items-center justify-center">

        <div
            class="modal-box w-full max-w-md bg-white rounded-3xl shadow-2xl p-6"
        >

            <div
                class="flex items-center justify-between mb-6"
            >

                <div>

                    <h3 class="text-xl font-bold text-slate-900">
                        Tambah PT
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Tambahkan perusahaan baru.
                    </p>

                </div>


                <button
                    type="button"
                    onclick="closeAddCompanyModal()"
                    class="w-9 h-9 rounded-xl bg-slate-100 text-slate-500 hover:bg-slate-200"
                >
                    ×
                </button>

            </div>


            <form
                action="{{ route('siswa.testing.company.store') }}"
                method="POST"
            >

                @csrf


                <div class="mb-4">

                    <label
                        class="block text-sm font-semibold text-slate-700 mb-2"
                    >
                        Nama PT
                    </label>

                    <input
                        type="text"
                        name="nama_pt"
                        required
                        placeholder="Contoh: PT Mitra Inovasi Unggul"
                        class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                    >

                </div>


                <div class="mb-6">

                    <label
                        class="block text-sm font-semibold text-slate-700 mb-2"
                    >
                        Singkatan
                    </label>

                    <input
                        type="text"
                        name="singkatan"
                        maxlength="20"
                        required
                        placeholder="Contoh: MIU"
                        class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                    >

                </div>


                <div class="flex justify-end gap-3">

                    <button
                        type="button"
                        onclick="closeAddCompanyModal()"
                        class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 font-semibold hover:bg-slate-50"
                    >
                        Batal
                    </button>


                    <button
                        type="submit"
                        class="px-5 py-2.5 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700"
                    >
                        Simpan PT
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>



{{-- =====================================================
    MODAL EDIT PT
====================================================== --}}

<div
    id="editCompanyModal"
    class="fixed inset-0 z-50 hidden bg-slate-950/50 backdrop-blur-sm p-4"
>

    <div class="min-h-full flex items-center justify-center">

        <div
            class="modal-box w-full max-w-md bg-white rounded-3xl shadow-2xl p-6"
        >

            <div
                class="flex items-center justify-between mb-6"
            >

                <div>

                    <h3 class="text-xl font-bold text-slate-900">
                        Edit PT
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Perbaiki nama atau singkatan perusahaan.
                    </p>

                </div>


                <button
                    type="button"
                    onclick="closeEditCompanyModal()"
                    class="w-9 h-9 rounded-xl bg-slate-100 text-slate-500 hover:bg-slate-200"
                >
                    ×
                </button>

            </div>


            @if ($selectedCompany)

                <form
                    action="{{ route('siswa.testing.company.update', $selectedCompany->id) }}"
                    method="POST"
                >

                    @csrf

                    @method('PUT')


                    <div class="mb-4">

                        <label
                            class="block text-sm font-semibold text-slate-700 mb-2"
                        >
                            Nama PT
                        </label>

                        <input
                            type="text"
                            name="nama_pt"
                            value="{{ $selectedCompany->nama_pt }}"
                            required
                            class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                        >

                    </div>


                    <div class="mb-6">

                        <label
                            class="block text-sm font-semibold text-slate-700 mb-2"
                        >
                            Singkatan
                        </label>

                        <input
                            type="text"
                            name="singkatan"
                            value="{{ $selectedCompany->singkatan }}"
                            maxlength="20"
                            required
                            class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                        >

                    </div>


                    <div class="flex justify-end gap-3">

                        <button
                            type="button"
                            onclick="closeEditCompanyModal()"
                            class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 font-semibold hover:bg-slate-50"
                        >
                            Batal
                        </button>


                        <button
                            type="submit"
                            class="px-5 py-2.5 rounded-xl bg-amber-500 text-white font-semibold hover:bg-amber-600"
                        >
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            @endif

        </div>

    </div>

</div>



{{-- =====================================================
    MODAL LIHAT BUKTI
    TAMBAHAN BARU - BAGIAN INI SAJA
====================================================== --}}

<div
    id="evidenceModal"
    class="fixed inset-0 z-[60] hidden bg-slate-950/50 backdrop-blur-sm p-4"
>

    <div class="min-h-full flex items-center justify-center">

        <div
            class="modal-box w-full max-w-5xl max-h-[90vh] bg-white rounded-3xl shadow-2xl overflow-hidden"
        >

            <div
                class="flex items-center justify-between px-6 py-5 border-b border-slate-200"
            >

                <div>

                    <h3 class="text-xl font-bold text-slate-900">
                        Bukti Testing
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Preview bukti hasil testing.
                    </p>

                </div>


                <button
                    type="button"
                    onclick="closeEvidenceModal()"
                    class="w-9 h-9 rounded-xl bg-slate-100 text-slate-500 hover:bg-slate-200 transition text-xl"
                >
                    ×
                </button>

            </div>


            <div
                class="p-6 bg-slate-50 flex items-center justify-center max-h-[75vh] overflow-auto"
            >

                {{-- GAMBAR --}}

                <img
                    id="evidenceImage"
                    src=""
                    alt="Bukti Testing"
                    class="hidden max-w-full max-h-[65vh] object-contain rounded-2xl shadow-sm"
                >


                {{-- VIDEO --}}

                <video
                    id="evidenceVideo"
                    controls
                    class="hidden max-w-full max-h-[65vh] rounded-2xl shadow-sm"
                >

                    <source
                        id="evidenceVideoSource"
                        src=""
                    >

                    Browser Anda tidak mendukung video.

                </video>

            </div>

        </div>

    </div>

</div>



{{-- =====================================================
    JAVASCRIPT MODAL
====================================================== --}}

<script>

    function openAddCompanyModal()
    {
        document
            .getElementById('addCompanyModal')
            .classList
            .remove('hidden');

        document.body.classList.add('overflow-hidden');
    }


    function closeAddCompanyModal()
    {
        document
            .getElementById('addCompanyModal')
            .classList
            .add('hidden');

        document.body.classList.remove('overflow-hidden');
    }


    function openEditCompanyModal()
    {
        const modal =
            document.getElementById('editCompanyModal');

        if (!modal) {
            return;
        }

        modal.classList.remove('hidden');

        document.body.classList.add('overflow-hidden');
    }


    function closeEditCompanyModal()
    {
        const modal =
            document.getElementById('editCompanyModal');

        if (!modal) {
            return;
        }

        modal.classList.add('hidden');

        document.body.classList.remove('overflow-hidden');
    }


    const addCompanyModal =
        document.getElementById('addCompanyModal');


    if (addCompanyModal) {

        addCompanyModal.addEventListener(
            'click',
            function (event) {

                if (event.target === this) {

                    closeAddCompanyModal();

                }

            }
        );

    }


    const editCompanyModal =
        document.getElementById('editCompanyModal');


    if (editCompanyModal) {

        editCompanyModal.addEventListener(
            'click',
            function (event) {

                if (event.target === this) {

                    closeEditCompanyModal();

                }

            }
        );

    }



    /* =====================================================
        MODAL LIHAT BUKTI
        TAMBAHAN BARU
    ====================================================== */

    function openEvidenceModal(url)
    {
        const modal =
            document.getElementById('evidenceModal');

        const image =
            document.getElementById('evidenceImage');

        const video =
            document.getElementById('evidenceVideo');

        const videoSource =
            document.getElementById('evidenceVideoSource');


        if (!modal || !image || !video || !videoSource) {
            return;
        }


        // Reset tampilan
        image.classList.add('hidden');

        video.classList.add('hidden');

        image.src = '';

        video.pause();

        video.currentTime = 0;

        videoSource.src = '';


        // Ambil ekstensi file
        const extension = url
            .split('?')[0]
            .split('.')
            .pop()
            .toLowerCase();


        const imageExtensions = [
            'jpg',
            'jpeg',
            'png',
            'webp',
            'gif'
        ];


        const videoExtensions = [
            'mp4',
            'mov',
            'webm'
        ];


        // Jika gambar
        if (imageExtensions.includes(extension)) {

            image.src = url;

            image.classList.remove('hidden');

        }


        // Jika video
        else if (videoExtensions.includes(extension)) {

            videoSource.src = url;

            video.load();

            video.classList.remove('hidden');

        }


        // Tampilkan modal
        modal.classList.remove('hidden');

        document.body.classList.add('overflow-hidden');
    }


    function closeEvidenceModal()
    {
        const modal =
            document.getElementById('evidenceModal');

        const video =
            document.getElementById('evidenceVideo');

        const image =
            document.getElementById('evidenceImage');


        if (!modal) {
            return;
        }


        modal.classList.add('hidden');

        document.body.classList.remove('overflow-hidden');


        if (video) {

            video.pause();

            video.currentTime = 0;

        }


        if (image) {

            image.src = '';

        }

    }


    // Klik area luar modal
    const evidenceModal =
        document.getElementById('evidenceModal');


    if (evidenceModal) {

        evidenceModal.addEventListener(
            'click',
            function (event) {

                if (event.target === this) {

                    closeEvidenceModal();

                }

            }
        );

    }


    // Tombol ESC
    document.addEventListener(
        'keydown',
        function (event) {

            if (event.key === 'Escape') {

                closeEvidenceModal();

            }

        }
    );

</script>


</body>

</html>