<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Harian | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800">

    @php

    $menus = [
    [
    'name' => 'Dashboard',
    'route' => route('siswa.dashboard'),
    'active' => false,
    'icon' => '
    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9" />
    <path stroke-linecap="round" stroke-linejoin="round" d="M5 10v10h14V10" />
    <path stroke-linecap="round" stroke-linejoin="round" d="M9 20v-6h6v6" />'
    ],

    [
    'name' => 'Laporan Harian',
    'route' => route('siswa.laporan'),
    'active' => true,
    'icon' => '
    <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
    <path stroke-linecap="round" d="M9 8h6M9 12h6M9 16h4" />'
    ],

    [
    'name' => 'Bug / Testing',
    'route' => route('siswa.testing.index'),
    'active' => false,
    'icon' => '
    <path stroke-linecap="round" stroke-linejoin="round" d="M8 8l-2 2 2 2m8-4l2 2-2 2M10 6h4M10 18h4" />
    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v3m0 12v3M3 12h3m12 0h3" />
    <circle cx="12" cy="12" r="4" />'
    ],

    [
    'name' => 'Saran Perbaikan',
    'route' => route('siswa.saran.index'),
    'active' => false,
    'icon' => '
    <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 18h5M10 21h4" />
    <path stroke-linecap="round" stroke-linejoin="round" d="M8 15.5c-1.25-1-2-2.53-2-4.25a6 6 0 1112 0c0 1.72-.75 3.25-2 4.25-.8.64-1 1.18-1 2H9c0-.82-.2-1.36-1-2z" />'
    ],
    ];

    @endphp


    <div class="min-h-screen flex">

        {{-- =====================================================
         SIDEBAR
    ====================================================== --}}

        <aside class="hidden lg:flex w-72 bg-gradient-to-b from-[#0b1f3a] via-[#0d2547] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">

            {{-- LOGO --}}
            <div class="h-20 flex items-center px-6 border-b border-white/10">

                <div class="w-11 h-11 rounded-xl bg-white shadow-lg shadow-blue-900/30 flex items-center justify-center mr-3 p-1.5 flex-shrink-0">

                    <img
                        src="{{ asset('images/logo pt miu.png') }}"
                        alt="Logo PT"
                        class="w-full h-full object-contain"
                        onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">

                    <div class="hidden w-full h-full items-center justify-center">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-6 h-6"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="#0b376c"
                            stroke-width="1.8">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M3 10l9-5 9 5-9 5-9-5z" />

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M6 12v4.5c0 .83 2.69 3 6 3s6-2.17 6-3V12" />

                            <path
                                stroke-linecap="round"
                                d="M21 11v5" />

                        </svg>

                    </div>

                </div>

                <div class="min-w-0">

                    <h1 class="font-bold text-sm leading-tight tracking-tight truncate">
                        PT Mitra Inovasi Unggul
                    </h1>

                    <p class="text-xs text-blue-300">
                        Sistem Informasi PKL
                    </p>

                </div>

            </div>


            {{-- MENU --}}
            <nav class="flex-1 px-4 py-6 space-y-2">

                <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Menu Utama
                </p>

                @foreach ($menus as $menu)

                <a
                    href="{{ $menu['route'] }}"
                    class="{{ $menu['active']
                        ? 'relative bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg shadow-blue-900/30'
                        : 'text-slate-300 hover:bg-white/8 hover:text-white hover:translate-x-1' }}
                        flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200">

                    @if ($menu['active'])

                    <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-white rounded-r-full"></span>

                    @endif

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">

                        {!! $menu['icon'] !!}

                    </svg>

                    <span class="{{ $menu['active'] ? 'font-medium' : '' }}">
                        {{ $menu['name'] }}
                    </span>

                </a>

                @endforeach

            </nav>


            {{-- USER SIDEBAR --}}
            <div class="p-4 border-t border-white/10">

                <div class="flex items-center gap-3 px-3 py-3 mb-2 rounded-xl bg-white/5">

                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center font-bold shadow-md shadow-blue-900/30">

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


                {{-- LOGOUT --}}
                <form method="POST" action="{{ route('logout') }}">

                    @csrf

                    <button
                        type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-red-500/10 hover:text-red-400 transition">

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
                                d="M10 17l5-5-5-5" />

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M15 12H3" />

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M13 5V4a1 1 0 011-1h5a2 2 0 012 2v14a2 2 0 01-2 2h-5a1 1 0 01-1-1v-1" />

                        </svg>

                        <span>Keluar</span>

                    </button>

                </form>

            </div>

        </aside>


        {{-- =====================================================
         MAIN
    ====================================================== --}}

        <main class="flex-1 lg:ml-72">


            {{-- TOPBAR --}}
            <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">

                <div class="h-20 px-5 sm:px-8 flex items-center justify-between">

                    <div>

                        <p class="text-xs sm:text-sm text-slate-500">
                            Sistem Informasi PKL
                        </p>

                        <h2 class="text-lg sm:text-xl font-bold text-slate-800">
                            Laporan Harian
                        </h2>

                    </div>


                    <div class="flex items-center gap-3">

                        {{-- USER --}}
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


            {{-- =====================================================
             CONTENT
        ====================================================== --}}

            <section class="p-5 sm:p-8">


                {{-- =====================================================
     TOAST NOTIFICATION
====================================================== --}}

                @if (session('success'))

                <div
                    id="success-toast"
                    class="fixed top-6 right-6 z-[9999] w-[calc(100%-2rem)] sm:w-auto sm:min-w-[360px] max-w-md">

                    <div class="flex items-start gap-3 px-5 py-4 rounded-2xl bg-white border border-emerald-200 shadow-xl shadow-slate-900/10">

                        {{-- ICON --}}
                        <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5 text-emerald-600"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M5 13l4 4L19 7" />

                            </svg>

                        </div>


                        {{-- TEXT --}}
                        <div class="flex-1 min-w-0">

                            <p class="text-sm font-bold text-slate-800">
                                Berhasil!
                            </p>

                            <p class="text-sm text-slate-500 mt-0.5 leading-relaxed">
                                {{ session('success') }}
                            </p>

                        </div>


                        {{-- CLOSE --}}
                        <button
                            type="button"
                            onclick="closeSuccessToast()"
                            class="flex-shrink-0 text-slate-400 hover:text-slate-600 transition">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M6 18L18 6M6 6l12 12" />

                            </svg>

                        </button>

                    </div>


                    {{-- PROGRESS BAR --}}
                    <div class="mt-[-4px] mx-4 h-1 bg-emerald-100 rounded-b-full overflow-hidden">

                        <div
                            id="success-progress"
                            class="h-full bg-emerald-500 rounded-full"
                            style="width: 100%; transition: width 4s linear;">
                        </div>

                    </div>

                </div>


                <script>
                    function closeSuccessToast() {
                        const toast = document.getElementById('success-toast');

                        if (toast) {
                            toast.style.opacity = '0';
                            toast.style.transform = 'translateX(20px)';
                            toast.style.transition = 'all 0.3s ease';

                            setTimeout(() => {
                                toast.remove();
                            }, 300);
                        }
                    }

                    document.addEventListener('DOMContentLoaded', function() {

                        const progress = document.getElementById('success-progress');

                        if (progress) {
                            setTimeout(() => {
                                progress.style.width = '0%';
                            }, 100);
                        }

                        setTimeout(() => {
                            closeSuccessToast();
                        }, 4000);

                    });
                </script>

                @endif


                {{-- HERO --}}
                <div class="relative overflow-hidden mb-8 rounded-2xl bg-gradient-to-br from-[#0d2b57] via-[#12408c] to-[#1a56b8] px-6 sm:px-8 py-8 sm:py-10 text-white shadow-lg shadow-blue-900/15">

                    <span class="pointer-events-none absolute -right-10 -top-16 w-56 h-56 rounded-full bg-white/10"></span>

                    <span class="pointer-events-none absolute right-16 bottom-[-60px] w-40 h-40 rounded-full bg-white/5"></span>


                    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

                        <div class="max-w-2xl">

                            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/10 text-xs font-medium mb-4">

                                <span class="w-2 h-2 bg-emerald-400 rounded-full"></span>

                                Aktivitas PKL

                            </div>


                            <h1 class="text-2xl sm:text-3xl font-bold">
                                Laporan Harian
                            </h1>


                            <p class="text-sm sm:text-base text-blue-100/80 mt-2 max-w-lg">

                                Catat kegiatan PKL harian kamu dalam satu halaman.

                            </p>

                        </div>


                        {{-- BUAT LAPORAN --}}
                        <a
                            href="{{ route('siswa.laporan.create') }}"
                            class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white text-blue-700 font-semibold shadow-lg shadow-black/10 hover:bg-blue-50 hover:-translate-y-0.5 transition-all duration-200">

                            <span class="text-xl leading-none">+</span>

                            Buat Laporan

                        </a>

                    </div>

                </div>


                {{-- =====================================================
                 FILTER
            ====================================================== --}}

                <form
                    method="GET"
                    action="{{ route('siswa.laporan') }}"
                    class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 mb-8">

                    <div class="flex flex-col xl:flex-row xl:items-end gap-4">


                        {{-- CARI --}}
                        <div class="flex-1">

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Cari laporan
                            </label>

                            <div class="relative">

                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="w-5 h-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor">

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.8"
                                            d="M21 21l-4.35-4.35m2.1-5.4a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z" />

                                    </svg>

                                </div>


                                <input
                                    type="text"
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="Cari berdasarkan judul atau kegiatan..."
                                    class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 outline-none transition">

                            </div>

                        </div>

                        {{-- BULAN --}}
                        <div class="w-full xl:w-56">

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Bulan
                            </label>

                            <select
                                name="bulan"
                                onchange="this.form.submit()"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 outline-none transition">

                                <option value="">
                                    Semua Bulan
                                </option>

                                <option value="07" {{ request('bulan') === '07' ? 'selected' : '' }}>
                                    Juli
                                </option>

                                <option value="08" {{ request('bulan') === '08' ? 'selected' : '' }}>
                                    Agustus
                                </option>

                                <option value="09" {{ request('bulan') === '09' ? 'selected' : '' }}>
                                    September
                                </option>

                                <option value="10" {{ request('bulan') === '10' ? 'selected' : '' }}>
                                    Oktober
                                </option>

                            </select>

                        </div>


                        {{-- CARI --}}
                        <button
                            type="submit"
                            class="px-5 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
                            Cari
                        </button>


                        {{-- RESET --}}
                        @if(request()->hasAny(['search', 'bulan']))

                        <a
                            href="{{ route('siswa.laporan') }}"
                            class="px-5 py-3 rounded-xl border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50 transition text-center">
                            Reset
                        </a>

                        @endif

                    </div>

                </form>


                {{-- =====================================================
                 DAFTAR LAPORAN
            ====================================================== --}}

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">


                    {{-- HEADER TABEL --}}
                    <div class="px-6 py-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                        <div>

                            <h3 class="text-lg font-bold text-slate-900">
                                Daftar Laporan
                            </h3>

                            <p class="text-sm text-slate-500 mt-1">
                                Catat kegiatan pkl kamu.
                            </p>

                        </div>


                        <span class="inline-flex items-center w-fit px-3 py-1.5 rounded-lg bg-slate-100 text-slate-600 text-xs font-medium">

                            {{ $laporans->total() }} laporan

                        </span>

                    </div>


                    {{-- =================================================
                     JIKA ADA DATA
                ================================================== --}}

                    @if ($laporans->count() > 0)


                    {{-- TABEL --}}
                    <div class="overflow-x-auto">

                        <table class="w-full text-sm table-fixed">

                            <thead class="bg-slate-50 border-b border-slate-200">

                                <tr>

                                    <th class="w-[7%] px-6 py-4 text-left font-semibold text-slate-600 whitespace-nowrap">
                                        No
                                    </th>

                                    <th class="w-[14%] px-6 py-4 text-left font-semibold text-slate-600 whitespace-nowrap">
                                        Tanggal
                                    </th>

                                    <th class="w-[23%] px-6 py-4 text-left font-semibold text-slate-600">
                                        Hal yang Dilakukan
                                    </th>

                                    <th class="w-[30%] px-6 py-4 text-left font-semibold text-slate-600">
                                        Penjelasan
                                    </th>

                                    <th class="w-[13%] px-6 py-4 text-center font-semibold text-slate-600 whitespace-nowrap">
                                        Aksi
                                    </th>

                                </tr>

                            </thead>


                            <tbody class="divide-y divide-slate-100">

                                @foreach ($laporans as $index => $laporan)

                                <tr class="hover:bg-slate-50 transition">


                                    {{-- NO --}}
                                    <td class="px-6 py-5 align-middle text-slate-500">

                                        {{ $laporans->firstItem() + $index }}

                                    </td>


                                    {{-- TANGGAL --}}
                                    <td class="px-6 py-5 align-middle text-slate-600 whitespace-nowrap">

                                        {{ \Carbon\Carbon::parse($laporan->tanggal)->format('d/m/Y') }}

                                    </td>


                                    {{-- JUDUL --}}
                                    <td class="px-6 py-5 align-middle">

                                        <p class="font-semibold text-slate-800 break-words">

                                            {{ $laporan->judul }}

                                        </p>

                                    </td>

                                    {{-- KEGIATAN / PENJELASAN --}}
                                    <td class="px-6 py-5 align-middle">

                                        <p class="text-slate-600 leading-relaxed break-words">
                                            {{ $laporan->kegiatan }}
                                        </p>

                                        @if($laporan->catatan)
                                        <div class="mt-3 pt-3 border-t border-slate-200">

                                            <div class="flex items-start gap-2">

                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    class="w-4 h-4 mt-0.5 flex-shrink-0 text-blue-600"
                                                    fill="none"
                                                    viewBox="0 0 24 24"
                                                    stroke="currentColor"
                                                    stroke-width="1.8">
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M8 10h8M8 14h5" />

                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M19 4H5a2 2 0 00-2 2v12a2 2 0 002 2h3l4 3 4-3h3a2 2 0 002-2V6a2 2 0 00-2-2z" />
                                                </svg>

                                                <div class="min-w-0">

                                                    <p class="text-xs font-semibold text-blue-600 mb-1">
                                                        Catatan Pembimbing
                                                    </p>

                                                    <p class="text-sm text-slate-600 leading-relaxed break-words">
                                                        {{ $laporan->catatan }}
                                                    </p>

                                                </div>

                                            </div>

                                        </div>
                                        @endif

                                    </td>

                                    {{-- AKSI --}}
                                    <td class="px-6 py-5 align-middle">

                                        <div class="flex items-center justify-center gap-2">


                                            {{-- EDIT --}}
                                            <a
                                                href="{{ route('siswa.laporan.edit', $laporan) }}"
                                                class="w-9 h-9 rounded-lg border border-slate-200 text-slate-500 hover:bg-amber-50 hover:text-amber-600 hover:border-amber-200 transition flex items-center justify-center"
                                                title="Edit">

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

                                            </a>


                                            {{-- HAPUS --}}
                                            <form
                                                method="POST"
                                                action="{{ route('siswa.laporan.destroy', $laporan) }}"
                                                class="delete-form">

                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="w-9 h-9 rounded-lg border border-slate-200 text-slate-500 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition"
                                                    title="Hapus">

                                                    <svg
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        class="w-4 h-4 mx-auto"
                                                        fill="none"
                                                        viewBox="0 0 24 24"
                                                        stroke="currentColor"
                                                        stroke-width="1.8">

                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            d="M3 6h18" />

                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            d="M8 6V4h8v2" />

                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            d="M19 6l-1 14H6L5 6" />

                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            d="M10 11v5M14 11v5" />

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


                    {{-- =================================================
                         FOOTER: SHOW + INFO + PAGINATION
                    ================================================== --}}

                    <div class="px-6 py-5 border-t border-slate-200">

                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">


                            {{-- SHOW --}}
                            <form
                                method="GET"
                                action="{{ route('siswa.laporan') }}"
                                class="flex items-center gap-2">

                                {{-- Pertahankan Search --}}
                                @if(request('search'))

                                <input
                                    type="hidden"
                                    name="search"
                                    value="{{ request('search') }}">

                                @endif

                                {{-- Pertahankan Bulan --}}
                                @if(request('bulan'))

                                <input
                                    type="hidden"
                                    name="bulan"
                                    value="{{ request('bulan') }}">

                                @endif


                                <label class="text-sm text-slate-500">
                                    Show
                                </label>


                                <select
                                    name="show"
                                    onchange="this.form.submit()"
                                    class="px-3 py-2 rounded-lg border border-slate-200 bg-white text-sm text-slate-700 focus:border-blue-500 focus:ring-4 focus:ring-blue-50 outline-none transition">

                                    <option
                                        value="5"
                                        {{ $perPage == 5 ? 'selected' : '' }}>
                                        5
                                    </option>

                                    <option
                                        value="10"
                                        {{ $perPage == 10 ? 'selected' : '' }}>
                                        10
                                    </option>

                                    <option
                                        value="15"
                                        {{ $perPage == 15 ? 'selected' : '' }}>
                                        15
                                    </option>

                                    <option
                                        value="25"
                                        {{ $perPage == 25 ? 'selected' : '' }}>
                                        25
                                    </option>

                                </select>


                                <span class="text-sm text-slate-500">
                                    data
                                </span>

                            </form>


                            {{-- INFO DATA --}}
                            <p class="text-sm text-slate-500 text-center">

                                Menampilkan

                                <span class="font-semibold text-slate-700">
                                    {{ $laporans->firstItem() }}
                                </span>

                                sampai

                                <span class="font-semibold text-slate-700">
                                    {{ $laporans->lastItem() }}
                                </span>

                                dari

                                <span class="font-semibold text-slate-700">
                                    {{ $laporans->total() }}
                                </span>

                                laporan

                            </p>


                            {{-- PAGINATION --}}
                            @if ($laporans->hasPages())

                            <div class="flex items-center justify-center gap-1">


                                {{-- PREVIOUS --}}
                                @if ($laporans->onFirstPage())

                                <span
                                    class="w-9 h-9 flex items-center justify-center rounded-lg border border-slate-200 text-slate-300 cursor-not-allowed">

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
                                            d="M15 18l-6-6 6-6" />

                                    </svg>

                                </span>

                                @else

                                <a
                                    href="{{ $laporans->previousPageUrl() }}"
                                    class="w-9 h-9 flex items-center justify-center rounded-lg border border-slate-200 text-slate-500 hover:bg-blue-50 hover:text-blue-600 hover:border-blue-200 transition">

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
                                            d="M15 18l-6-6 6-6" />

                                    </svg>

                                </a>

                                @endif


                                {{-- NOMOR HALAMAN --}}
                                @foreach ($laporans->getUrlRange(1, $laporans->lastPage()) as $page => $url)

                                @if ($page == $laporans->currentPage())

                                <span
                                    class="w-9 h-9 flex items-center justify-center rounded-lg bg-blue-600 text-white text-sm font-semibold">

                                    {{ $page }}

                                </span>

                                @else

                                <a
                                    href="{{ $url }}"
                                    class="w-9 h-9 flex items-center justify-center rounded-lg border border-slate-200 text-slate-600 text-sm hover:bg-blue-50 hover:text-blue-600 hover:border-blue-200 transition">

                                    {{ $page }}

                                </a>

                                @endif

                                @endforeach


                                {{-- NEXT --}}
                                @if ($laporans->hasMorePages())

                                <a
                                    href="{{ $laporans->nextPageUrl() }}"
                                    class="w-9 h-9 flex items-center justify-center rounded-lg border border-slate-200 text-slate-500 hover:bg-blue-50 hover:text-blue-600 hover:border-blue-200 transition">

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
                                            d="M9 18l6-6-6-6" />

                                    </svg>

                                </a>

                                @else

                                <span
                                    class="w-9 h-9 flex items-center justify-center rounded-lg border border-slate-200 text-slate-300 cursor-not-allowed">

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
                                            d="M9 18l6-6-6-6" />

                                    </svg>

                                </span>

                                @endif

                            </div>

                            @endif

                        </div>

                    </div>


                    {{-- =================================================
                     EMPTY STATE
                ================================================== --}}

                    @else

                    <div class="px-6 py-20">

                        <div class="max-w-md mx-auto text-center">


                            <div class="relative w-24 h-24 mx-auto mb-6">

                                <div class="absolute inset-0 bg-blue-50 rounded-3xl rotate-6"></div>

                                <div class="relative w-full h-full bg-white border border-blue-100 rounded-3xl shadow-sm flex items-center justify-center text-blue-600">

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="w-10 h-10"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.5">

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />

                                        <path
                                            stroke-linecap="round"
                                            d="M9 8h6M9 12h6M9 16h4" />

                                    </svg>

                                </div>

                            </div>


                            <h4 class="text-xl font-bold text-slate-800">
                                Belum ada laporan
                            </h4>


                            <p class="text-sm text-slate-500 mt-2 leading-relaxed">

                                @if(request()->hasAny(['search', 'bulan']))

                                Tidak ada laporan yang sesuai dengan filter yang dipilih.

                                @else

                                Belum ada kegiatan PKL yang tercatat.
                                Mulai buat laporan harian untuk menyimpan aktivitas PKL kamu.

                                @endif

                            </p>


                            @if(request()->hasAny(['search', 'bulan']))

                            <a
                                href="{{ route('siswa.laporan') }}"
                                class="inline-flex items-center justify-center gap-2 mt-6 px-5 py-3 rounded-xl border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50 transition">

                                Reset Filter

                            </a>

                            @else

                            <a
                                href="{{ route('siswa.laporan.create') }}"
                                class="inline-flex items-center justify-center gap-2 mt-6 px-5 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 shadow-lg shadow-blue-600/20 hover:-translate-y-0.5 transition-all duration-200">

                                <span class="text-xl leading-none">
                                    +
                                </span>

                                Buat Laporan Pertama

                            </a>

                            @endif

                        </div>

                    </div>

                    @endif

                </div>

                {{-- =====================================================
     MODAL KONFIRMASI HAPUS
====================================================== --}}

                <div
                    id="delete-modal"
                    class="fixed inset-0 z-[9998] hidden items-center justify-center p-4">

                    {{-- BACKDROP --}}
                    <div
                        id="delete-backdrop"
                        class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm">
                    </div>


                    {{-- MODAL --}}
                    <div
                        id="delete-modal-content"
                        class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl p-6 opacity-0 scale-95 transition-all duration-200">

                        {{-- ICON --}}
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-red-50 flex items-center justify-center">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="w-7 h-7 text-red-500"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 9v4" />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 17h.01" />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M10.3 4.5L2.9 17.2A2 2 0 004.6 20h14.8a2 2 0 001.7-2.8L13.7 4.5a2 2 0 00-3.4 0z" />

                            </svg>

                        </div>


                        {{-- TITLE --}}
                        <div class="text-center mt-5">

                            <h3 class="text-lg font-bold text-slate-800">
                                Hapus Laporan?
                            </h3>

                            <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                                Apakah kamu yakin ingin menghapus laporan ini?
                                Data yang sudah dihapus tidak dapat dikembalikan.
                            </p>

                        </div>


                        {{-- BUTTON --}}
                        <div class="flex gap-3 mt-6">

                            <button
                                type="button"
                                id="cancel-delete"
                                class="flex-1 px-4 py-3 rounded-xl border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50 transition">

                                Batal

                            </button>


                            <button
                                type="button"
                                id="confirm-delete"
                                class="flex-1 px-4 py-3 rounded-xl bg-red-600 text-white font-semibold hover:bg-red-700 transition">

                                Hapus

                            </button>

                        </div>

                    </div>

                </div>


                <script>
                    document.addEventListener('DOMContentLoaded', function() {

                        const modal = document.getElementById('delete-modal');
                        const modalContent = document.getElementById('delete-modal-content');
                        const cancelButton = document.getElementById('cancel-delete');
                        const confirmButton = document.getElementById('confirm-delete');
                        const backdrop = document.getElementById('delete-backdrop');

                        let selectedForm = null;


                        // BUKA MODAL
                        document.querySelectorAll('.delete-form').forEach(form => {

                            form.addEventListener('submit', function(event) {

                                event.preventDefault();

                                selectedForm = this;

                                modal.classList.remove('hidden');
                                modal.classList.add('flex');

                                setTimeout(() => {
                                    modalContent.classList.remove('opacity-0', 'scale-95');
                                    modalContent.classList.add('opacity-100', 'scale-100');
                                }, 10);

                            });

                        });


                        // TUTUP MODAL
                        function closeDeleteModal() {

                            modalContent.classList.remove('opacity-100', 'scale-100');
                            modalContent.classList.add('opacity-0', 'scale-95');

                            setTimeout(() => {

                                modal.classList.remove('flex');
                                modal.classList.add('hidden');

                                selectedForm = null;

                            }, 200);

                        }


                        // TOMBOL BATAL
                        cancelButton.addEventListener('click', function() {
                            closeDeleteModal();
                        });


                        // KLIK BACKDROP
                        backdrop.addEventListener('click', function() {
                            closeDeleteModal();
                        });


                        // TOMBOL HAPUS
                        confirmButton.addEventListener('click', function() {

                            if (selectedForm) {

                                selectedForm.submit();

                            }

                        });


                        // ESCAPE
                        document.addEventListener('keydown', function(event) {

                            if (event.key === 'Escape' && !modal.classList.contains('hidden')) {

                                closeDeleteModal();

                            }

                        });

                    });
                </script>


                {{-- =====================================================
                 FOOTER
            ====================================================== --}}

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