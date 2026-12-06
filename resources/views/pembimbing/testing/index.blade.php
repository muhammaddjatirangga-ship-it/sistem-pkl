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
@include('pembimbing.partials.sidebar-menu')


    {{-- MAIN --}}

    <main class="flex-1 lg:ml-60 min-w-0">


        {{-- TOP NAVBAR --}}

        @include('pembimbing.partials.topbar', ['judul' => 'Bug / Testing'])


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
                            PM
                        </p>

                        <h1 class="text-2xl sm:text-3xl font-bold">
                            Bug / Testing Tester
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


                    {{-- LEVEL --}}

                    <div>

                        <label
                            for="level"
                            class="block text-sm font-medium text-slate-700 mb-2"
                        >
                            Level
                        </label>

                        <select
                            id="level"
                            name="level"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none text-sm bg-white"
                        >

                            <option value="">
                                Semua Level
                            </option>

                            <option value="Level 1" {{ request('level') === 'Level 1' ? 'selected' : '' }}>
                                Level 1
                            </option>

                            <option value="Level 2" {{ request('level') === 'Level 2' ? 'selected' : '' }}>
                                Level 2
                            </option>

                            <option value="Level 3" {{ request('level') === 'Level 3' ? 'selected' : '' }}>
                                Level 3
                            </option>

                            <option value="Level 4" {{ request('level') === 'Level 4' ? 'selected' : '' }}>
                                Level 4
                            </option>

                            <option value="Level 5" {{ request('level') === 'Level 5' ? 'selected' : '' }}>
                                Level 5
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
                    'level',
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


            {{-- KELOLA PT --}}

            <div
                class="bg-white border border-slate-200 rounded-2xl shadow-sm mb-6 px-5 py-4 page-enter"
            >

                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">

                    <div>

                        <h3 class="text-sm font-bold text-slate-900">
                            Tambah PT
                        </h3>

                        <p class="text-xs text-slate-500 mt-1">
                            PT baru langsung bisa dipilih tester saat membuat Bug / Request.
                        </p>

                    </div>

                    <form
                        action="{{ route('pembimbing.testing.company.store') }}"
                        method="POST"
                        class="flex flex-col sm:flex-row gap-2 w-full lg:max-w-2xl"
                    >

                        @csrf

                        <input
                            type="text"
                            name="nama_pt"
                            value="{{ old('nama_pt') }}"
                            placeholder="Nama PT"
                            required
                            class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none text-sm"
                        >

                        <input
                            type="text"
                            name="singkatan"
                            value="{{ old('singkatan') }}"
                            placeholder="Singkatan"
                            maxlength="20"
                            required
                            class="sm:w-36 px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none text-sm uppercase"
                        >

                        <button
                            type="submit"
                            class="px-5 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition"
                        >
                            Tambah PT
                        </button>

                    </form>

                </div>

                @error('nama_pt')

                    <p class="mt-2 text-xs text-red-600">
                        {{ $message }}
                    </p>

                @enderror

                @error('singkatan')

                    <p class="mt-2 text-xs text-red-600">
                        {{ $message }}
                    </p>

                @enderror


                @if($companies->isNotEmpty())

                    <div class="mt-4 pt-4 border-t border-slate-100">

                        <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Daftar PT
                        </h4>

                        <div class="mt-2 divide-y divide-slate-100">

                            @foreach($companies as $company)

                                <div class="flex items-center justify-between gap-3 py-2">

                                    <div class="min-w-0">

                                        <p class="text-sm font-semibold text-slate-800 truncate">
                                            {{ $company->nama_pt }}
                                        </p>

                                        <p class="text-xs text-slate-500">
                                            {{ strtoupper($company->singkatan) }}
                                        </p>

                                    </div>

                                    <div class="flex items-center gap-2 shrink-0">

                                        <button
                                            type="button"
                                            data-company-id="{{ $company->id }}"
                                            data-company-nama="{{ $company->nama_pt }}"
                                            data-company-singkatan="{{ $company->singkatan }}"
                                            class="js-edit-company inline-flex items-center px-3 py-1.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 text-xs font-semibold hover:bg-amber-100 transition"
                                        >
                                            Edit
                                        </button>

                                        <form
                                            action="{{ route('pembimbing.testing.company.destroy', $company->id) }}"
                                            method="POST"
                                            data-confirm="Yakin ingin menghapus PT {{ $company->nama_pt }}? PT yang masih memiliki laporan tidak dapat dihapus."
                                            data-confirm-title="Hapus PT?"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="inline-flex items-center px-3 py-1.5 rounded-lg bg-red-50 border border-red-200 text-red-600 text-xs font-semibold hover:bg-red-100 transition"
                                            >
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    </div>

                @endif

            </div>


            {{-- MASTER MODUL --}}

            <div
                class="bg-white border border-slate-200 rounded-2xl shadow-sm mb-6 px-5 py-4 page-enter"
            >

                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">

                    <div>

                        <h3 class="text-sm font-bold text-slate-900">
                            Tambah Modul
                        </h3>

                        <p class="text-xs text-slate-500 mt-1">
                            Modul baru langsung bisa dipilih saat membuat order.
                        </p>

                    </div>

                    <form
                        action="{{ route('pembimbing.modul.store') }}"
                        method="POST"
                        class="flex flex-col sm:flex-row gap-2 w-full lg:max-w-xl"
                    >

                        @csrf

                        <input
                            type="text"
                            name="nama"
                            value="{{ old('nama') }}"
                            placeholder="Contoh: Document BC"
                            required
                            class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none text-sm"
                        >

                        <button
                            type="submit"
                            class="px-5 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition"
                        >
                            Tambah Modul
                        </button>

                    </form>

                </div>

                @error('nama')

                    <p class="mt-2 text-xs text-red-600">
                        {{ $message }}
                    </p>

                @enderror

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
                            Daftar laporan testing tester yang masuk ke sistem.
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
                                        Level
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
                                                {{ $testing->user->name ?? 'Tester' }}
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


                                        {{-- LEVEL --}}

                                        <td class="px-6 py-4 text-center">

                                            @php

                                                $levelClass = match ($testing->level) {

                                                    'Level 5'
                                                        => 'bg-red-100 text-red-700',

                                                    'Level 4'
                                                        => 'bg-orange-100 text-orange-700',

                                                    'Level 3'
                                                        => 'bg-yellow-100 text-yellow-700',

                                                    'Level 2'
                                                        => 'bg-blue-100 text-blue-700',

                                                    default
                                                        => 'bg-emerald-100 text-emerald-700',

                                                };

                                            @endphp

                                            <span
                                                class="inline-flex px-2.5 py-1 rounded-lg text-xs font-semibold {{ $levelClass }}"
                                            >
                                                {{ $testing->level }}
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
                                                    'level' => request('level'),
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
                                'level',
                                'priority'
                            ]))

                                Tidak ditemukan laporan testing yang sesuai dengan filter yang dipilih.

                            @else

                                Belum ada laporan testing dari tester yang masuk ke sistem.

                            @endif

                        </p>


                        @if(request()->hasAny([
                            'search',
                            'kelompok',
                            'pt',
                            'level',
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

                <p class="text-[10px] text-slate-400">
                    Sistem Informasi Laporan PKL • 2026
                </p>

            </div>

        </section>

    </main>

</div>


{{-- MODAL EDIT PT --}}

<div
    id="editCompanyModal"
    class="fixed inset-0 z-50 hidden bg-slate-950/50 p-4"
>

    <div class="min-h-full flex items-center justify-center">

        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-5">

            <div class="flex items-center justify-between mb-5">

                <div>

                    <h3 class="text-lg font-bold text-slate-900">
                        Edit PT
                    </h3>

                    <p class="text-xs text-slate-500 mt-1">
                        Perbaiki nama atau singkatan perusahaan.
                    </p>

                </div>

                <button
                    type="button"
                    onclick="closeEditCompanyModal()"
                    class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200"
                >
                    ×
                </button>

            </div>

            <form id="editCompanyForm" method="POST" action="">

                @csrf
                @method('PUT')

                <div class="mb-4">

                    <label
                        for="editCompanyNama"
                        class="block text-sm font-semibold text-slate-700 mb-2"
                    >
                        Nama PT
                    </label>

                    <input
                        type="text"
                        id="editCompanyNama"
                        name="nama_pt"
                        required
                        class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm"
                    >

                </div>

                <div class="mb-5">

                    <label
                        for="editCompanySingkatan"
                        class="block text-sm font-semibold text-slate-700 mb-2"
                    >
                        Singkatan
                    </label>

                    <input
                        type="text"
                        id="editCompanySingkatan"
                        name="singkatan"
                        maxlength="20"
                        required
                        class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm uppercase"
                    >

                </div>

                <div class="flex justify-end gap-2">

                    <button
                        type="button"
                        onclick="closeEditCompanyModal()"
                        class="px-4 py-2 rounded-lg border border-slate-300 text-slate-600 text-sm font-semibold"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="px-4 py-2 rounded-lg bg-amber-500 text-white text-sm font-semibold hover:bg-amber-600"
                    >
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>
    const editCompanyModal = document.getElementById('editCompanyModal');
    const editCompanyForm = document.getElementById('editCompanyForm');

    document.querySelectorAll('.js-edit-company').forEach(function (button) {
        button.addEventListener('click', function () {
            editCompanyForm.action = "{{ url('/pembimbing/testing/company') }}/" + button.dataset.companyId;
            document.getElementById('editCompanyNama').value = button.dataset.companyNama;
            document.getElementById('editCompanySingkatan').value = button.dataset.companySingkatan;

            editCompanyModal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        });
    });

    function closeEditCompanyModal() {
        editCompanyModal?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    editCompanyModal?.addEventListener('click', function (event) {
        if (event.target === editCompanyModal) {
            closeEditCompanyModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeEditCompanyModal();
        }
    });
</script>

<x-confirm-modal />
</body>

</html>
