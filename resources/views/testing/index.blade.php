<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bug / Request | Sistem Informasi PKL</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @keyframes pageFade {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes modalIn {
            from {
                opacity: 0;
                transform: translateY(12px) scale(.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .page-enter {
            animation: pageFade .4s ease-out both;
        }

        .modal-box {
            animation: modalIn .2s ease-out both;
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800">
    <div class="min-h-screen flex">


        {{-- =====================================================
     SIDEBAR
====================================================== --}}

        <aside
            class="hidden lg:flex w-56 bg-gradient-to-b from-[#0b1f3a] via-[#0d2547] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">

            {{-- LOGO --}}
            <div class="h-14 flex items-center px-3 border-b border-white/10">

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
                        Sistem Informasi PKL
                    </p>
                </div>
            </div>

            {{-- MENU --}}
            <nav class="flex-1 px-2.5 py-3 space-y-1">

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

                    <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 bg-white rounded-r-full">
                    </span>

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
            <div class="p-2.5 border-t border-white/10">

                <div class="flex items-center gap-2 px-2 py-2 mb-2 rounded-lg bg-white/5">

                    <div
                        class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-xs font-bold shadow-md shadow-blue-900/30 flex-shrink-0">

                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-semibold truncate">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="text-[10px] text-slate-400">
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
                                d="M13 5V4a1 1 0 011-1h5a2 2 0 012 2v14a2 2 0 01-2 2h-5a1 1 0 01-1-1v-1" />
                        </svg>

                        <span>Keluar</span>
                    </button>
                </form>

            </div>
        </aside>

        {{-- KONTEN UTAMA --}}
        <main class="flex-1 min-w-0 lg:ml-56">

            {{-- TOPBAR --}}
            <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">
                <div class="h-12 px-4 sm:px-5 flex items-center justify-between">
                    <div class="min-w-0">
                        <p class="text-[9px] sm:text-[10px] text-slate-500 leading-tight">
                            Sistem Informasi PKL
                        </p>
                        <h2 class="text-sm sm:text-base font-semibold text-slate-800 leading-tight mt-0.5">
                            Bug / Request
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


            <section class="p-4 sm:p-6 page-enter">


                {{-- HERO --}}
                <div
                    class="relative overflow-hidden mb-3 rounded-2xl bg-gradient-to-br from-[#0d2b57] via-[#12408c] to-[#1a56b8] px-5 sm:px-6 py-4 sm:py-5 text-white shadow-lg shadow-blue-900/15">

                    <span class="pointer-events-none absolute -right-10 -top-16 w-56 h-56 rounded-full bg-white/10">
                    </span>

                    <span
                        class="pointer-events-none absolute right-16 bottom-[-60px] w-40 h-40 rounded-full bg-white/5">
                    </span>

                    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                        <div class="max-w-2xl">

                            <div
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/10 text-xs font-medium mb-2">

                                <span class="w-2 h-2 bg-emerald-400 rounded-full"></span>

                                Aktivitas PKL

                            </div>

                            <h1 class="text-lg sm:text-xl font-bold">
                                Bug / Request
                            </h1>

                            <p class="text-sm text-blue-100/80 mt-1 max-w-lg">
                                Pusat pelaporan temuan dan permintaan perbaikan aplikasi selama kegiatan PKL.
                            </p>

                        </div>

                    </div>

                </div>


                {{-- NOTIFIKASI BERHASIL --}}
                @if (session('success'))
                    <div
                        class="mb-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- NOTIFIKASI ERROR --}}
                @if (session('error'))
                    <div class="mb-4 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- NOTIFIKASI VALIDASI --}}
                @if ($errors->any())
                    <div class="mb-4 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                        <p class="font-semibold mb-1">Terjadi kesalahan:</p>
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FILTER JENIS DATA: BUG / REQUEST --}}
                <x-jenis-filter active="bug" />

                {{-- PILIH PERUSAHAAN --}}
                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-5">

                    <div class="px-5 py-4 border-b border-slate-200">
                        <h3 class="text-base font-bold text-slate-900">Pilih Perusahaan</h3>
                        <p class="text-xs text-slate-500 mt-1">
                            Pilih perusahaan untuk melihat daftar bug dan request yang tercatat.
                        </p>
                    </div>

                    <div class="p-4">
                        <div class="flex flex-col xl:flex-row xl:items-center gap-3">

                            <form action="{{ route('siswa.testing.index') }}" method="GET" class="flex-1 min-w-0">
                                <select name="company" onchange="this.form.submit()"
                                    class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 py-2.5 text-sm">

                                    <option value="">Pilih PT</option>

                                    @foreach ($companies as $company)
                                        <option value="{{ $company->id }}"
                                            {{ $selectedCompany && $selectedCompany->id == $company->id ? 'selected' : '' }}>
                                            {{ $company->nama_pt }} ({{ strtoupper($company->singkatan) }})
                                        </option>
                                    @endforeach
                                </select>
                            </form>

                            <div class="flex flex-wrap gap-2">

                                {{-- TAMBAH PT --}}
                                <button type="button" onclick="openAddCompanyModal()"
                                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition">
                                    <span class="text-lg leading-none">+</span>
                                    Tambah PT
                                </button>

                                {{-- EDIT PT --}}
                                <button type="button" onclick="openEditCompanyModal()"
                                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-amber-300 bg-amber-50 text-amber-700 text-sm font-semibold hover:bg-amber-100 transition disabled:opacity-50 disabled:cursor-not-allowed"
                                    {{ $selectedCompany ? '' : 'disabled' }}>
                                    Edit PT
                                </button>

                                {{-- HAPUS PT --}}
                                @if ($selectedCompany)
                                    <form action="{{ route('siswa.testing.company.destroy', $selectedCompany->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus PT {{ $selectedCompany->nama_pt }}? PT yang masih memiliki laporan tidak dapat dihapus.')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-red-50 border border-red-200 text-red-600 text-sm font-semibold hover:bg-red-100 transition">
                                            Hapus PT
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- DAFTAR BUG / REQUEST --}}
                @if ($selectedCompany)

                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

                        <div
                            class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                            <div class="min-w-0">
                                <h3 class="text-base font-bold text-slate-900">
                                    Daftar Bug / Request
                                </h3>

                                <p class="text-xs text-slate-500 mt-1">
                                    {{ $selectedCompany->nama_pt }}
                                    ({{ strtoupper($selectedCompany->singkatan) }})
                                </p>
                            </div>

                            <a href="{{ route('siswa.testing.create', ['company' => $selectedCompany->id]) }}"
                                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition">

                                <span class="text-lg leading-none">+</span>
                                Buat Bug / Request
                            </a>
                        </div>

                        @if ($testings->count() > 0)

                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[1050px] table-fixed text-left">

                                    <colgroup>
                                        <col style="width:45px">
                                        <col style="width:105px">
                                        <col style="width:130px">
                                        <col style="width:220px">
                                        <col style="width:90px">
                                        <col style="width:90px">
                                        <col style="width:95px">
                                        <col style="width:130px">
                                        <col style="width:100px">
                                        <col style="width:125px">
                                    </colgroup>

                                    <thead class="bg-slate-50">
                                        <tr>
                                            @foreach (['No', 'Modul', 'Feature', 'Penjelasan', 'Level', 'Priority', 'Bukti', 'Tester Name', 'Date Found', 'Aksi'] as $heading)
                                                <th
                                                    class="px-3 py-3 text-left text-[11px] font-bold uppercase tracking-wide text-slate-500">
                                                    {{ $heading }}
                                                </th>
                                            @endforeach
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-slate-100">

                                        @foreach ($testings as $testing)
                                            <tr class="hover:bg-slate-50 transition-colors">

                                                <td class="px-3 py-3 text-xs font-semibold text-slate-600">
                                                    {{ $loop->iteration }}
                                                </td>

                                                <td class="px-3 py-3 text-xs text-slate-700 break-words">
                                                    {{ $testing->modul }}
                                                </td>

                                                <td class="px-3 py-3 text-xs text-slate-700 break-words">
                                                    {{ $testing->feature }}
                                                </td>

                                                <td class="px-3 py-3 text-xs text-slate-600">
                                                    <div class="max-w-[220px] whitespace-normal break-words line-clamp-3"
                                                        title="{{ $testing->laporan_testing }}">
                                                        {{ $testing->laporan_testing }}
                                                    </div>
                                                </td>

                                                {{-- LEVEL --}}
                                                <td class="px-3 py-3">
                                                    @php
                                                        $levelClass = match ($testing->level) {
                                                            'Low' => 'bg-slate-100 text-slate-600',
                                                            'Medium' => 'bg-amber-100 text-amber-700',
                                                            'High' => 'bg-red-100 text-red-700',
                                                            'Critical' => 'bg-red-700 text-white',
                                                            default => 'bg-slate-100 text-slate-600',
                                                        };
                                                    @endphp

                                                    <span
                                                        class="inline-flex px-2 py-1 rounded-full text-[10px] font-semibold {{ $levelClass }}">
                                                        {{ $testing->level ?: '-' }}
                                                    </span>
                                                </td>

                                                {{-- PRIORITY --}}
                                                <td class="px-3 py-3">
                                                    @php
                                                        $priorityClass = match ($testing->priority) {
                                                            'Low' => 'bg-slate-100 text-slate-600',
                                                            'Medium' => 'bg-amber-100 text-amber-700',
                                                            'High' => 'bg-red-100 text-red-700',
                                                            default => 'bg-slate-100 text-slate-600',
                                                        };
                                                    @endphp

                                                    <span
                                                        class="inline-flex px-2 py-1 rounded-full text-[10px] font-semibold {{ $priorityClass }}">
                                                        {{ $testing->priority ?: '-' }}
                                                    </span>
                                                </td>

                                                {{-- BUKTI --}}
                                                <td class="px-3 py-3">
                                                    @if ($testing->bukti)
                                                        @php
                                                            $buktiUrl = asset('storage/'.$testing->bukti);
                                                        @endphp

                                                        <button type="button"
                                                            data-evidence-url="{{ $buktiUrl }}"
                                                            class="js-view-evidence text-xs font-semibold text-blue-600 hover:text-blue-800 whitespace-nowrap">
                                                            Lihat Bukti
                                                        </button>
                                                    @else
                                                        <span class="text-xs text-slate-400">Tidak ada</span>
                                                    @endif
                                                </td>

                                                {{-- TESTER NAME --}}
                                                <td class="px-3 py-3 text-xs text-slate-700 break-words">
                                                    {{ $testing->tester_name ?: '-' }}
                                                </td>

                                                {{-- DATE FOUND --}}
                                                <td class="px-3 py-3 text-xs text-slate-700 whitespace-nowrap">
                                                    {{ $testing->date_found?->format('d/m/Y') ?? '-' }}
                                                </td>

                                                {{-- AKSI --}}
                                                <td class="px-3 py-3">
                                                    <div class="flex items-center gap-1.5">

                                                        {{-- DETAIL --}}
                                                        <a href="{{ route('siswa.testing.show', $testing->id) }}"
                                                            title="Lihat detail"
                                                            class="w-8 h-8 shrink-0 rounded-lg border border-slate-200 text-blue-600 flex items-center justify-center hover:bg-blue-50 transition">

                                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                                stroke="currentColor" stroke-width="1.8">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                                                                <circle cx="12" cy="12" r="3" />
                                                            </svg>
                                                        </a>

                                                        {{-- EDIT --}}
                                                        <a href="{{ route('siswa.testing.edit', $testing->id) }}"
                                                            title="Edit"
                                                            class="w-8 h-8 shrink-0 rounded-lg border border-slate-200 text-amber-600 flex items-center justify-center hover:bg-amber-50 transition">

                                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                                stroke="currentColor" stroke-width="1.8">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4z" />
                                                            </svg>
                                                        </a>

                                                        {{-- HAPUS --}}
                                                        <form
                                                            action="{{ route('siswa.testing.destroy', $testing->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">

                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit" title="Hapus"
                                                                class="w-8 h-8 shrink-0 rounded-lg border border-slate-200 text-red-600 flex items-center justify-center hover:bg-red-50 transition">

                                                                <svg class="w-4 h-4" fill="none"
                                                                    viewBox="0 0 24 24" stroke="currentColor"
                                                                    stroke-width="1.8">
                                                                    <path stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                        d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3" />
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

                            <div class="px-4 py-3 border-t border-slate-100 text-xs text-slate-500">
                                Total {{ $testings->count() }} Bug / Request
                            </div>
                        @else
                            {{-- DATA KOSONG --}}
                            <div class="px-5 py-10 text-center">

                                <div
                                    class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 3h6M10 3v6l-5.5 8.5A2 2 0 006.2 21h11.6a2 2 0 001.7-3.5L14 9V3" />
                                    </svg>
                                </div>

                                <h4 class="mt-3 text-sm font-bold text-slate-700">
                                    Belum ada Bug / Request
                                </h4>

                                <p class="text-xs text-slate-400 mt-1">
                                    Belum ada temuan bug atau request perbaikan untuk
                                    {{ $selectedCompany->nama_pt }}.
                                </p>

                                <a href="{{ route('siswa.testing.create', ['company' => $selectedCompany->id]) }}"
                                    class="inline-flex mt-4 px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                                    + Buat Bug / Request
                                </a>
                            </div>

                        @endif
                    </div>
                @else
                    {{-- BELUM PILIH PT --}}
                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm px-5 py-10 text-center">

                        <div
                            class="w-12 h-12 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center mx-auto">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 7h18M5 7V5a2 2 0 012-2h10a2 2 0 012 2v2M5 7v12a2 2 0 002 2h10a2 2 0 002-2V7" />
                            </svg>
                        </div>

                        <h4 class="mt-3 text-sm font-bold text-slate-700">
                            Pilih perusahaan terlebih dahulu
                        </h4>

                        <p class="text-xs text-slate-400 mt-1">
                            Pilih PT pada dropdown untuk melihat daftar Bug / Request.
                        </p>
                    </div>

                @endif
            </section>
        </main>
    </div>

    {{-- MODAL TAMBAH PT --}}
    <div id="addCompanyModal" class="fixed inset-0 z-50 hidden bg-slate-950/50 backdrop-blur-sm p-4">

        <div class="min-h-full flex items-center justify-center">
            <div class="modal-box w-full max-w-md bg-white rounded-2xl shadow-2xl p-5">

                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Tambah PT</h3>
                        <p class="text-xs text-slate-500 mt-1">Tambahkan perusahaan baru.</p>
                    </div>

                    <button type="button" onclick="closeAddCompanyModal()"
                        class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200">
                        ×
                    </button>
                </div>

                <form action="{{ route('siswa.testing.company.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Nama PT
                        </label>

                        <input type="text" name="nama_pt" required placeholder="Contoh: PT Mitra Inovasi Unggul"
                            class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Singkatan
                        </label>

                        <input type="text" name="singkatan" maxlength="20" required placeholder="Contoh: MIU"
                            class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeAddCompanyModal()"
                            class="px-4 py-2 rounded-lg border border-slate-300 text-slate-600 text-sm font-semibold">
                            Batal
                        </button>

                        <button type="submit"
                            class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                            Simpan PT
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL EDIT PT --}}
    <div id="editCompanyModal" class="fixed inset-0 z-50 hidden bg-slate-950/50 backdrop-blur-sm p-4">

        <div class="min-h-full flex items-center justify-center">
            <div class="modal-box w-full max-w-md bg-white rounded-2xl shadow-2xl p-5">

                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Edit PT</h3>
                        <p class="text-xs text-slate-500 mt-1">
                            Perbaiki nama atau singkatan perusahaan.
                        </p>
                    </div>

                    <button type="button" onclick="closeEditCompanyModal()"
                        class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200">
                        ×
                    </button>
                </div>

                @if ($selectedCompany)
                    <form action="{{ route('siswa.testing.company.update', $selectedCompany->id) }}" method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Nama PT
                            </label>

                            <input type="text" name="nama_pt" value="{{ $selectedCompany->nama_pt }}" required
                                class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                        </div>

                        <div class="mb-5">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Singkatan
                            </label>

                            <input type="text" name="singkatan" value="{{ $selectedCompany->singkatan }}"
                                maxlength="20" required
                                class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                        </div>

                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="closeEditCompanyModal()"
                                class="px-4 py-2 rounded-lg border border-slate-300 text-slate-600 text-sm font-semibold">
                                Batal
                            </button>

                            <button type="submit"
                                class="px-4 py-2 rounded-lg bg-amber-500 text-white text-sm font-semibold hover:bg-amber-600">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- MODAL LIHAT BUKTI --}}
    <div id="evidenceModal" class="fixed inset-0 z-[60] hidden bg-slate-950/60 backdrop-blur-sm p-3 sm:p-4">

        <div class="min-h-full flex items-center justify-center">
            <div
                class="modal-box w-full max-w-5xl h-[90vh] flex flex-col bg-white rounded-2xl shadow-2xl overflow-hidden">

                <div class="flex shrink-0 items-center justify-between px-5 py-4 border-b border-slate-200">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Bukti Bug / Request</h3>
                        <p class="text-xs text-slate-500 mt-1">
                            Preview gambar atau video pendukung.
                        </p>
                    </div>

                    <button type="button" onclick="closeEvidenceModal()"
                        class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 text-xl">
                        ×
                    </button>
                </div>

                {{-- TOOLBAR ZOOM (HANYA UNTUK GAMBAR) --}}
                <div id="evidenceZoomToolbar"
                    class="hidden shrink-0 items-center justify-between gap-3 px-4 sm:px-6 py-3 border-b border-slate-200 bg-white">

                    <p class="hidden sm:block text-[11px] text-slate-500">
                        Gunakan tombol, scroll, atau klik dua kali untuk zoom. Geser gambar untuk melihat bagian lain.
                    </p>

                    <div class="flex items-center gap-1.5 ml-auto">
                        <button type="button" onclick="zoomEvidenceOut()" title="Perkecil"
                            class="w-9 h-9 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 text-lg leading-none">
                            −
                        </button>

                        <span id="evidenceZoomLevel"
                            class="min-w-[52px] text-center text-xs font-semibold text-slate-600">100%</span>

                        <button type="button" onclick="zoomEvidenceIn()" title="Perbesar"
                            class="w-9 h-9 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 text-lg leading-none">
                            +
                        </button>

                        <button type="button" onclick="resetEvidenceZoom()" title="Reset ke ukuran awal"
                            class="px-3 h-9 rounded-lg border border-slate-200 text-slate-600 text-xs font-semibold hover:bg-slate-100">
                            Reset
                        </button>
                    </div>
                </div>

                <div id="evidenceImageStage"
                    class="flex-1 min-h-0 p-4 sm:p-6 bg-slate-50 flex items-center justify-center overflow-hidden touch-none">

                    <img id="evidenceImage" src="" alt="Bukti Bug / Request"
                        class="hidden max-w-full max-h-full object-contain rounded-xl select-none will-change-transform cursor-zoom-in">

                    <video id="evidenceVideo" controls class="hidden max-w-full max-h-full rounded-xl">
                        <source id="evidenceVideoSource" src="">
                        Browser Anda tidak mendukung video.
                    </video>

                    <p id="evidenceUnsupported" class="hidden text-sm text-slate-500">
                        Format bukti tidak dapat ditampilkan. Silakan periksa file yang diunggah.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // MODAL TAMBAH PT
        function openAddCompanyModal() {
            document.getElementById('addCompanyModal')?.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeAddCompanyModal() {
            document.getElementById('addCompanyModal')?.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        // MODAL EDIT PT
        function openEditCompanyModal() {
            const modal = document.getElementById('editCompanyModal');

            if (!modal) return;

            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeEditCompanyModal() {
            document.getElementById('editCompanyModal')?.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        // ZOOM GAMBAR BUKTI
        const evidenceZoomState = {
            scale: 1,
            min: 1,
            max: 5,
            step: 0.25,
            x: 0,
            y: 0
        };

        function applyEvidenceZoom() {
            const image = document.getElementById('evidenceImage');
            const level = document.getElementById('evidenceZoomLevel');
            const stage = document.getElementById('evidenceImageStage');

            if (!image) return;

            image.style.transform =
                'translate(' + evidenceZoomState.x + 'px, ' + evidenceZoomState.y + 'px) scale(' + evidenceZoomState
                .scale + ')';

            image.style.cursor = evidenceZoomState.scale > 1 ? 'grab' : 'zoom-in';

            if (level) {
                level.textContent = Math.round(evidenceZoomState.scale * 100) + '%';
            }

            if (stage) {
                stage.style.cursor = evidenceZoomState.scale > 1 ? 'grab' : 'default';
            }
        }

        function setEvidenceZoom(scale) {
            evidenceZoomState.scale = Math.min(evidenceZoomState.max, Math.max(evidenceZoomState.min, scale));

            if (evidenceZoomState.scale === 1) {
                evidenceZoomState.x = 0;
                evidenceZoomState.y = 0;
            }

            applyEvidenceZoom();
        }

        function zoomEvidenceIn() {
            setEvidenceZoom(evidenceZoomState.scale + evidenceZoomState.step);
        }

        function zoomEvidenceOut() {
            setEvidenceZoom(evidenceZoomState.scale - evidenceZoomState.step);
        }

        function resetEvidenceZoom() {
            setEvidenceZoom(1);
        }

        function panEvidenceImage(deltaX, deltaY) {
            const stage = document.getElementById('evidenceImageStage');
            const image = document.getElementById('evidenceImage');

            if (!stage || !image || evidenceZoomState.scale <= 1) return;

            const maxX = Math.max(0, (image.clientWidth * evidenceZoomState.scale - stage.clientWidth) / 2);
            const maxY = Math.max(0, (image.clientHeight * evidenceZoomState.scale - stage.clientHeight) / 2);

            evidenceZoomState.x = Math.min(maxX, Math.max(-maxX, evidenceZoomState.x + deltaX));
            evidenceZoomState.y = Math.min(maxY, Math.max(-maxY, evidenceZoomState.y + deltaY));

            applyEvidenceZoom();
        }

        function initEvidenceZoom() {
            const stage = document.getElementById('evidenceImageStage');
            const image = document.getElementById('evidenceImage');

            if (!stage || !image) return;

            stage.addEventListener('wheel', function(event) {
                if (image.classList.contains('hidden')) return;

                event.preventDefault();

                setEvidenceZoom(evidenceZoomState.scale + (event.deltaY < 0 ? evidenceZoomState.step : -evidenceZoomState
                    .step));
            }, {
                passive: false
            });

            image.addEventListener('dblclick', function() {
                setEvidenceZoom(evidenceZoomState.scale > 1 ? 1 : 2.5);
            });

            let isDragging = false;
            let lastX = 0;
            let lastY = 0;

            stage.addEventListener('pointerdown', function(event) {
                if (evidenceZoomState.scale <= 1) return;

                isDragging = true;
                lastX = event.clientX;
                lastY = event.clientY;
                stage.setPointerCapture(event.pointerId);
                stage.style.cursor = 'grabbing';
            });

            stage.addEventListener('pointermove', function(event) {
                if (!isDragging) return;

                panEvidenceImage(event.clientX - lastX, event.clientY - lastY);
                lastX = event.clientX;
                lastY = event.clientY;
            });

            function stopDragging() {
                if (!isDragging) return;

                isDragging = false;
                stage.style.cursor = evidenceZoomState.scale > 1 ? 'grab' : 'default';
            }

            stage.addEventListener('pointerup', stopDragging);
            stage.addEventListener('pointercancel', stopDragging);
        }

        initEvidenceZoom();

        // MODAL LIHAT BUKTI
        function openEvidenceModal(url) {
            const modal = document.getElementById('evidenceModal');
            const image = document.getElementById('evidenceImage');
            const stage = document.getElementById('evidenceImageStage');
            const zoomToolbar = document.getElementById('evidenceZoomToolbar');
            const video = document.getElementById('evidenceVideo');
            const source = document.getElementById('evidenceVideoSource');
            const message = document.getElementById('evidenceUnsupported');

            if (!modal || !image || !stage || !zoomToolbar || !video || !source || !message) {
                alert('Elemen modal bukti tidak ditemukan.');
                return;
            }

            image.onload = null;
            image.onerror = null;
            video.onerror = null;

            image.classList.add('hidden');
            zoomToolbar.classList.add('hidden');
            zoomToolbar.classList.remove('flex');
            video.classList.add('hidden');
            message.classList.add('hidden');

            resetEvidenceZoom();
            image.removeAttribute('src');
            video.pause();
            source.removeAttribute('src');
            video.load();

            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');

            const path = new URL(url, window.location.href).pathname;
            const extension = path.split('.').pop().toLowerCase();

            const imageExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            const videoExtensions = ['mp4', 'webm', 'mov'];

            if (imageExtensions.includes(extension)) {
                image.onload = function() {
                    image.classList.remove('hidden');
                    zoomToolbar.classList.remove('hidden');
                    zoomToolbar.classList.add('flex');
                    resetEvidenceZoom();
                };

                image.onerror = function() {
                    image.classList.add('hidden');
                    zoomToolbar.classList.add('hidden');
                    zoomToolbar.classList.remove('flex');
                    message.textContent =
                        'Gambar gagal dimuat. Periksa apakah file bukti tersedia di folder storage.';
                    message.classList.remove('hidden');
                };

                image.src = url;

            } else if (videoExtensions.includes(extension)) {
                video.onerror = function() {
                    video.classList.add('hidden');
                    message.textContent =
                        'Video gagal diputar atau formatnya tidak didukung browser.';
                    message.classList.remove('hidden');
                };

                source.src = url;
                video.load();
                video.classList.remove('hidden');

            } else {
                message.textContent = 'Format file bukti tidak didukung.';
                message.classList.remove('hidden');
            }
        }

        function closeEvidenceModal() {
            const modal = document.getElementById('evidenceModal');
            const image = document.getElementById('evidenceImage');
            const zoomToolbar = document.getElementById('evidenceZoomToolbar');
            const video = document.getElementById('evidenceVideo');
            const source = document.getElementById('evidenceVideoSource');

            modal?.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');

            if (image) {
                image.onload = null;
                image.onerror = null;
                image.removeAttribute('src');
                image.classList.add('hidden');
            }

            zoomToolbar?.classList.add('hidden');
            zoomToolbar?.classList.remove('flex');
            resetEvidenceZoom();

            if (video) {
                video.pause();
                video.onerror = null;
                video.classList.add('hidden');
            }

            source?.removeAttribute('src');
            video?.load();
        }

        // EVENT TOMBOL LIHAT BUKTI
        document.querySelectorAll('.js-view-evidence').forEach(function(button) {
            button.addEventListener('click', function() {
                const url = this.dataset.evidenceUrl;

                if (!url) {
                    alert('URL bukti tidak ditemukan.');
                    return;
                }

                openEvidenceModal(url);
            });
        });

        // TUTUP MODAL SAAT AREA GELAP DIKLIK
        ['addCompanyModal', 'editCompanyModal', 'evidenceModal'].forEach(function(id) {
            const modal = document.getElementById(id);

            if (modal) {
                modal.addEventListener('click', function(event) {
                    if (event.target !== modal) return;

                    if (id === 'addCompanyModal') closeAddCompanyModal();
                    if (id === 'editCompanyModal') closeEditCompanyModal();
                    if (id === 'evidenceModal') closeEvidenceModal();
                });
            }
        });

        // TUTUP MODAL DENGAN ESCAPE + ZOOM VIA KEYBOARD
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeAddCompanyModal();
                closeEditCompanyModal();
                closeEvidenceModal();
                return;
            }

            const modal = document.getElementById('evidenceModal');
            const image = document.getElementById('evidenceImage');

            if (!modal || modal.classList.contains('hidden') || !image || image.classList.contains('hidden')) {
                return;
            }

            if (event.key === '+' || event.key === '=') {
                event.preventDefault();
                zoomEvidenceIn();
            } else if (event.key === '-') {
                event.preventDefault();
                zoomEvidenceOut();
            } else if (event.key === '0') {
                event.preventDefault();
                resetEvidenceZoom();
            }
        });
    </script>

</body>

</html>