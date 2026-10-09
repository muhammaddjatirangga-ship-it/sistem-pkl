<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Bug / Testing | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    >

    <style>
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-enter {
            animation: fadeUp .55s ease-out both;
        }

        .menu-link {
            transition: all .2s ease;
        }

        .menu-link:hover {
            transform: translateX(4px);
        }

        .table-row {
            transition: background-color .2s ease;
        }

        .table-row:hover {
            background-color: #f8fafc;
        }

        @media (prefers-reduced-motion: reduce) {
            .page-enter {
                animation: none;
            }

            .menu-link:hover {
                transform: none;
            }
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800 antialiased">

<div class="min-h-screen flex">

{{-- =====================================================
    SIDEBAR
====================================================== --}}
<aside class="hidden lg:flex w-72 bg-gradient-to-b from-[#0b1f3a] via-[#0d2a50] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">

    {{-- LOGO PT MIU --}}
    <div class="h-20 flex items-center px-6 border-b border-white/10">
        <div class="w-11 h-11 rounded-xl bg-white shadow-lg shadow-blue-900/30 flex items-center justify-center mr-3 p-1.5 flex-shrink-0">

            <img src="{{ asset('images/logo pt miu.png') }}"
                 alt="Logo PT"
                 class="w-full h-full object-contain"
                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

            <div class="hidden w-full h-full items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-6 h-6"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="#0b376c"
                     stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10l9-5 9 5-9 5-9-5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12v4.5c0 .83 2.69 3 6 3s6-2.17 6-3V12"/>
                    <path stroke-linecap="round" d="M21 11v5"/>
                </svg>
            </div>

        </div>

        <div class="min-w-0">
            <h1 class="font-bold text-sm leading-tight tracking-tight truncate">
                PT Mitra Inovasi Unggul
            </h1>
            <p class="text-xs text-blue-300 mt-1">
                Sistem Informasi PKL
            </p>
        </div>
    </div>

    {{-- MENU SIDEBAR --}}
    <nav class="flex-1 px-4 py-6 space-y-2">

        <p class="px-3 mb-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
            Menu Utama
        </p>

        {{-- DASHBOARD --}}
        <a href="{{ route('pembimbing.dashboard') }}"
           class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-white/10 hover:text-white transition">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-5 h-5 flex-shrink-0"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 10v10h14V10" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 20v-6h6v6" />
            </svg>

            <span>Dashboard</span>
        </a>

        {{-- LAPORAN HARIAN --}}
        <a href="{{ route('pembimbing.laporan.index') }}"
           class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-white/10 hover:text-white transition">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-5 h-5 flex-shrink-0"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="1.8">
                <path stroke-linecap="round" d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                <path stroke-linecap="round" d="M9 8h6M9 12h6M9 16h4" />
            </svg>

            <span>Laporan Harian</span>
        </a>

        {{-- BUG / TESTING - AKTIF --}}
        <a href="{{ route('pembimbing.testing.index') }}"
           class="relative flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg shadow-blue-900/30 transition">

            <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-white rounded-r-full"></span>

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-5 h-5 flex-shrink-0"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 8l-2 2 2 2m8-4l2 2-2 2M10 6h4M10 18h4" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v3m0 12v3M3 12h3m12 0h3" />
                <circle cx="12" cy="12" r="4" />
            </svg>

            <span class="font-medium text-sm">Bug / Testing</span>
        </a>

        {{-- SARAN PERBAIKAN --}}
        <a href="{{ route('pembimbing.saran.index') }}"
           class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-white/10 hover:text-white transition">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-5 h-5 flex-shrink-0"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 18h5M10 21h4" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 15.5c-1.25-1-2-2.53-2-4.25a6 6 0 1112 0c0 1.72-.75 3.25-2 4.25-.8.64-1 1.18-1 2H9c0-.82-.2-1.36-1-2z" />
            </svg>

            <span>Saran Perbaikan</span>
        </a>

    </nav>

    {{-- PROFIL PEMBIMBING & KELUAR --}}
    <div class="p-4 border-t border-white/10">

        <div class="flex items-center gap-3 px-3 py-3 mb-2 rounded-xl bg-white/5 border border-white/5">

            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center font-bold shadow-md flex-shrink-0">
                {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}
            </div>

            <div class="min-w-0">
                <p class="text-sm font-semibold truncate">
                    {{ auth()->user()->name ?? 'Pembimbing' }}
                </p>
                <p class="text-xs text-slate-400">
                    Pembimbing
                </p>
            </div>

        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-red-500/10 hover:text-red-400 transition">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5 flex-shrink-0"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5M15 12H3" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3h6a2 2 0 012 2v14a2 2 0 01-2 2h-6" />
                </svg>

                <span>Keluar</span>
            </button>
        </form>

    </div>

</aside>


    {{-- MAIN --}}

    <main class="flex-1 lg:ml-72 min-w-0">


        {{-- TOP NAVBAR --}}

        <header
            class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200"
        >

            <div class="h-20 px-5 sm:px-8 flex items-center justify-between">

                <div>

                    <p class="text-xs sm:text-sm text-slate-500">
                        Sistem Informasi PKL
                    </p>

                    <h2 class="text-lg sm:text-xl font-bold text-slate-800">
                        Bug / Testing
                    </h2>

                </div>


                <div class="flex items-center gap-3">

                    <div class="hidden sm:block text-right">

                        <p class="text-sm font-semibold text-slate-800">
                            {{ auth()->user()->name ?? 'Pembimbing' }}
                        </p>

                        <p class="text-xs text-slate-500">
                            Pembimbing
                        </p>

                    </div>

                    <div
                        class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center font-bold shadow-md"
                    >
                        {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}
                    </div>

                </div>

            </div>

        </header>


        {{-- CONTENT --}}

        <section class="p-5 sm:p-8">


            {{-- HERO --}}

            <div class="page-enter mb-7">

                <div
                    class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#0d2b57] via-[#12408c] to-[#1a56b8] px-6 sm:px-8 py-7 text-white shadow-lg shadow-blue-900/15"
                >

                    <span
                        class="pointer-events-none absolute -right-10 -top-16 w-56 h-56 rounded-full bg-white/10"
                    ></span>

                    <span
                        class="pointer-events-none absolute right-16 bottom-[-60px] w-40 h-40 rounded-full bg-white/5"
                    ></span>

                    <div class="relative z-10">

                        <p class="text-sm text-blue-200 mb-2">
                            Pembimbing
                        </p>

                        <h1 class="text-2xl sm:text-3xl font-bold">
                            Bug / Testing Siswa
                        </h1>

                        <p class="text-sm sm:text-base text-blue-100/80 mt-2 max-w-2xl">
                            Pantau laporan bug dan hasil testing siswa berdasarkan kelompok dalam satu halaman.
                        </p>

                    </div>

                </div>

            </div>


            {{-- SUCCESS MESSAGE --}}

            @if(session('success'))

                <div
                    class="mb-6 px-5 py-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm"
                >

                    <div class="flex items-center gap-2">

                        <i class="fa-solid fa-circle-check"></i>

                        <span>
                            {{ session('success') }}
                        </span>

                    </div>

                </div>

            @endif


            {{-- VALIDATION ERROR --}}

            @if($errors->any())

                <div
                    class="mb-6 px-5 py-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm"
                >

                    <div class="flex items-start gap-3">

                        <i class="fa-solid fa-circle-exclamation mt-0.5"></i>

                        <div>

                            <p class="font-semibold mb-1">
                                Terjadi kesalahan.
                            </p>

                            <ul class="list-disc list-inside space-y-1">

                                @foreach($errors->all() as $error)

                                    <li>
                                        {{ $error }}
                                    </li>

                                @endforeach

                            </ul>

                        </div>

                    </div>

                </div>

            @endif


            {{-- FILTER --}}

            <div
                class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5 mb-6 page-enter"
            >

                <form
                    method="GET"
                    action="{{ route('pembimbing.testing.index') }}"
                    class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-6 gap-4"
                >

                    {{-- SEARCH --}}

                    <div class="xl:col-span-2">

                        <label
                            for="search"
                            class="block text-sm font-medium text-slate-700 mb-2"
                        >
                            Cari Testing
                        </label>

                        <div class="relative">

                            <i
                                class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"
                            ></i>

                            <input
                                type="text"
                                id="search"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari modul, feature, tester..."
                                class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none text-sm"
                            >

                        </div>

                    </div>


                    {{-- KELOMPOK --}}

                    <div>

                        <label
                            for="kelompok"
                            class="block text-sm font-medium text-slate-700 mb-2"
                        >
                            Kelompok
                        </label>

                        <select
                            id="kelompok"
                            name="kelompok"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none text-sm bg-white"
                        >

                            <option value="">
                                Semua Kelompok
                            </option>

                            <option
                                value="Kelompok 1"
                                {{ request('kelompok') === 'Kelompok 1' ? 'selected' : '' }}
                            >
                                Kelompok 1
                            </option>

                            <option
                                value="Kelompok 2"
                                {{ request('kelompok') === 'Kelompok 2' ? 'selected' : '' }}
                            >
                                Kelompok 2
                            </option>

                        </select>

                    </div>


                    {{-- PT --}}

                    <div>

                        <label
                            for="pt"
                            class="block text-sm font-medium text-slate-700 mb-2"
                        >
                            PT
                        </label>

                        <select
                            id="pt"
                            name="pt"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none text-sm bg-white"
                        >

                            <option value="">
                                Semua PT
                            </option>

                            @foreach($companies as $company)

                                <option
                                    value="{{ $company->id }}"
                                    {{ request('pt') == $company->id ? 'selected' : '' }}
                                >
                                    {{ $company->singkatan ?: $company->nama_pt }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- SEVERITY --}}

                    <div>

                        <label
                            for="severity"
                            class="block text-sm font-medium text-slate-700 mb-2"
                        >
                            Severity
                        </label>

                        <select
                            id="severity"
                            name="severity"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none text-sm bg-white"
                        >

                            <option value="">
                                Semua Severity
                            </option>

                            <option value="Low" {{ request('severity') === 'Low' ? 'selected' : '' }}>
                                Low
                            </option>

                            <option value="Medium" {{ request('severity') === 'Medium' ? 'selected' : '' }}>
                                Medium
                            </option>

                            <option value="High" {{ request('severity') === 'High' ? 'selected' : '' }}>
                                High
                            </option>

                            <option value="Critical" {{ request('severity') === 'Critical' ? 'selected' : '' }}>
                                Critical
                            </option>

                        </select>

                    </div>


                    {{-- PRIORITY --}}

                    <div>

                        <label
                            for="priority"
                            class="block text-sm font-medium text-slate-700 mb-2"
                        >
                            Priority
                        </label>

                        <select
                            id="priority"
                            name="priority"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none text-sm bg-white"
                        >

                            <option value="">
                                Semua Priority
                            </option>

                            <option value="Low" {{ request('priority') === 'Low' ? 'selected' : '' }}>
                                Low
                            </option>

                            <option value="Medium" {{ request('priority') === 'Medium' ? 'selected' : '' }}>
                                Medium
                            </option>

                            <option value="High" {{ request('priority') === 'High' ? 'selected' : '' }}>
                                High
                            </option>

                        </select>

                    </div>


                    {{-- CARI --}}

                    <div class="flex items-end">

                        <button
                            type="submit"
                            class="w-full px-5 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition"
                        >
                            <i class="fa-solid fa-magnifying-glass mr-1"></i>
                            Cari
                        </button>

                    </div>

                </form>


                {{-- RESET FILTER --}}

                @if(request()->hasAny([
                    'search',
                    'kelompok',
                    'pt',
                    'severity',
                    'priority'
                ]))

                    <div class="mt-4 pt-4 border-t border-slate-100">

                        <a
                            href="{{ route('pembimbing.testing.index') }}"
                            class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-blue-600 transition"
                        >

                            <i class="fa-solid fa-rotate-left"></i>

                            Reset Filter

                        </a>

                    </div>

                @endif

            </div>


            {{-- TABLE --}}

            <div
                class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden page-enter"
            >

                <div
                    class="px-6 py-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3"
                >

                    <div>

                        <h3 class="text-lg font-bold text-slate-900">
                            Data Bug / Testing
                        </h3>

                        <p class="text-sm text-slate-500 mt-1">
                            Daftar laporan testing siswa yang masuk ke sistem.
                        </p>

                    </div>

                    <div
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-blue-50 text-blue-700 text-sm font-medium"
                    >

                        <i class="fa-solid fa-bug"></i>

                        {{ $testings->total() }} testing

                    </div>

                </div>


                @if($testings->count() > 0)

                    <div class="overflow-x-auto">

                        <table class="w-full min-w-[1300px]">

                            <thead>

                                <tr class="bg-slate-50 border-b border-slate-200">

                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 w-16">
                                        No
                                    </th>

                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 w-32">
                                        Kelompok
                                    </th>

                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 w-40">
                                        PT
                                    </th>

                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 w-40">
                                        Modul
                                    </th>

                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 w-40">
                                        Feature
                                    </th>

                                    <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500 w-28">
                                        Severity
                                    </th>

                                    <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500 w-28">
                                        Priority
                                    </th>

                                    <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500 w-32">
                                        In Progress
                                    </th>

                                    <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500 w-32">
                                        Aksi
                                    </th>

                                </tr>

                            </thead>


                            <tbody class="divide-y divide-slate-100">

                                @foreach($testings as $testing)

                                    <tr class="table-row">

                                        {{-- NO --}}

                                        <td class="px-6 py-4 text-sm text-slate-500">
                                            {{ $testings->firstItem() + $loop->index }}
                                        </td>


                                        {{-- KELOMPOK --}}

                                        <td class="px-6 py-4">

                                            <p class="text-sm font-semibold text-slate-800">
                                                {{ $testing->user->kelompok ?? '-' }}
                                            </p>

                                            <p class="text-xs text-slate-400 mt-1">
                                                {{ $testing->user->name ?? 'Siswa' }}
                                            </p>

                                        </td>


                                        {{-- PT --}}

                                        <td class="px-6 py-4">

                                            <p class="text-sm font-semibold text-slate-800">
                                                {{ $testing->testingCompany->singkatan ?? '-' }}
                                            </p>

                                            <p class="text-xs text-slate-400 mt-1">
                                                {{ $testing->testingCompany->nama_pt ?? '-' }}
                                            </p>

                                        </td>


                                        {{-- MODUL --}}

                                        <td class="px-6 py-4">

                                            <p class="text-sm font-medium text-slate-800">
                                                {{ $testing->modul }}
                                            </p>

                                        </td>


                                        {{-- FEATURE --}}

                                        <td class="px-6 py-4">

                                            <p class="text-sm text-slate-600 leading-relaxed">
                                                {{ $testing->feature }}
                                            </p>

                                        </td>


                                        {{-- SEVERITY --}}

                                        <td class="px-6 py-4 text-center">

                                            @php

                                                $severityClass = match ($testing->severity) {

                                                    'Critical'
                                                        => 'bg-red-100 text-red-700',

                                                    'High'
                                                        => 'bg-orange-100 text-orange-700',

                                                    'Medium'
                                                        => 'bg-yellow-100 text-yellow-700',

                                                    default
                                                        => 'bg-emerald-100 text-emerald-700',

                                                };

                                            @endphp

                                            <span
                                                class="inline-flex px-2.5 py-1 rounded-lg text-xs font-semibold {{ $severityClass }}"
                                            >
                                                {{ $testing->severity }}
                                            </span>

                                        </td>


                                        {{-- PRIORITY --}}

                                        <td class="px-6 py-4 text-center">

                                            @php

                                                $priorityClass = match ($testing->priority) {

                                                    'High'
                                                        => 'bg-red-100 text-red-700',

                                                    'Medium'
                                                        => 'bg-yellow-100 text-yellow-700',

                                                    default
                                                        => 'bg-slate-100 text-slate-600',

                                                };

                                            @endphp

                                            <span
                                                class="inline-flex px-2.5 py-1 rounded-lg text-xs font-semibold {{ $priorityClass }}"
                                            >
                                                {{ $testing->priority }}
                                            </span>

                                        </td>


                                        {{-- IN PROGRESS --}}

                                        <td class="px-6 py-4 text-center">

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
                                                class="inline-flex px-2.5 py-1 rounded-lg text-xs font-semibold {{ $progressClass }}"
                                            >
                                                {{ $testing->in_progress }}
                                            </span>

                                        </td>


                                        {{-- AKSI --}}

                                        <td class="px-6 py-4 text-center">

                                            <a
                                                href="{{ route('pembimbing.testing.show', [
                                                    'testing' => $testing->id,
                                                    'kelompok' => request('kelompok'),
                                                    'search' => request('search'),
                                                    'pt' => request('pt'),
                                                    'severity' => request('severity'),
                                                    'priority' => request('priority'),
                                                ]) }}"
                                                class="inline-flex items-center justify-center gap-2 px-3 py-2 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white text-sm font-medium transition"
                                            >

                                                <i class="fa-regular fa-eye"></i>

                                                Detail

                                            </a>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>


                    {{-- PAGINATION --}}

                    <div
                        class="px-6 py-5 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4"
                    >

                        <div class="flex items-center gap-2 text-sm text-slate-500">

                            <span>
                                Tampilkan
                            </span>

                            <select
                                onchange="window.location.href = this.value"
                                class="px-3 py-2 rounded-lg border border-slate-200 bg-white text-sm outline-none focus:border-blue-500"
                            >

                                @foreach([5, 10, 15, 25] as $option)

                                    <option
                                        value="{{ request()->fullUrlWithQuery([
                                            'show' => $option,
                                            'page' => 1
                                        ]) }}"
                                        {{ $perPage == $option ? 'selected' : '' }}
                                    >
                                        {{ $option }}
                                    </option>

                                @endforeach

                            </select>

                            <span>
                                data per halaman
                            </span>

                        </div>


                        <div>
                            {{ $testings->links() }}
                        </div>

                    </div>

                @else

                    {{-- EMPTY STATE --}}

                    <div class="px-6 py-20 text-center">

                        <div
                            class="w-20 h-20 mx-auto rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center"
                        >

                            <i class="fa-solid fa-bug text-3xl"></i>

                        </div>

                        <h4 class="mt-5 text-base font-semibold text-slate-700">
                            Belum Ada Laporan
                        </h4>

                        <p class="text-sm text-slate-500 mt-2 max-w-md mx-auto leading-relaxed">

                            @if(request()->hasAny([
                                'search',
                                'kelompok',
                                'pt',
                                'severity',
                                'priority'
                            ]))

                                Tidak ditemukan laporan testing yang sesuai dengan filter yang dipilih.

                            @else

                                Belum ada laporan testing dari siswa yang masuk ke sistem.

                            @endif

                        </p>


                        @if(request()->hasAny([
                            'search',
                            'kelompok',
                            'pt',
                            'severity',
                            'priority'
                        ]))

                            <a
                                href="{{ route('pembimbing.testing.index') }}"
                                class="inline-flex items-center gap-2 mt-5 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition"
                            >

                                <i class="fa-solid fa-rotate-left"></i>

                                Reset Filter

                            </a>

                        @endif

                    </div>

                @endif

            </div>


            {{-- FOOTER --}}

            <div class="mt-8 text-center">

                <p class="text-xs text-slate-400">
                    Sistem Informasi Laporan PKL • 2026
                </p>

            </div>

        </section>

    </main>

</div>

</body>

</html>