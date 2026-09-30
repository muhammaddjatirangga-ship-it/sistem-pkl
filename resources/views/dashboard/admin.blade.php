<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* =====================================================
           ANIMASI STATISTIK
        ====================================================== */

        @keyframes statCardIn {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stat-card {
            opacity: 0;
            animation: statCardIn 0.55s cubic-bezier(0.2, 0.7, 0.2, 1) forwards;
            cursor: default;
            -webkit-tap-highlight-color: transparent;

            transition:
                transform 0.28s cubic-bezier(0.2, 0.7, 0.2, 1),
                box-shadow 0.28s ease,
                border-color 0.28s ease;
        }

        .stat-card:nth-child(1) {
            animation-delay: 0.05s;
        }

        .stat-card:nth-child(2) {
            animation-delay: 0.15s;
        }

        .stat-card:nth-child(3) {
            animation-delay: 0.25s;
        }

        .stat-card:nth-child(4) {
            animation-delay: 0.35s;
        }

        .stat-card:nth-child(5) {
            animation-delay: 0.45s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 30px rgba(15, 23, 42, 0.10);
        }


        /* =====================================================
           ICON
        ====================================================== */

        .stat-icon {
            transition:
                transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.10) rotate(-5deg);
        }


        /* =====================================================
           ANGKA
        ====================================================== */

        .stat-card-number {
            display: inline-block;

            transition:
                transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .stat-card:hover .stat-card-number {
            transform: scale(1.07);
        }


        /* =====================================================
           REDUCED MOTION
        ====================================================== */

        @media (prefers-reduced-motion: reduce) {

            .stat-card {
                animation: none;
                opacity: 1;
            }

            .stat-card:hover {
                transform: none;
                box-shadow: none;
            }

        }
    </style>
</head>


<body class="bg-slate-100 text-slate-800">

    <div class="min-h-screen flex">


        {{-- =====================================================
            SIDEBAR
        ====================================================== --}}

        <aside
            class="hidden lg:flex w-72 bg-gradient-to-b from-[#0b1f3a] via-[#0d2547] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">


            {{-- LOGO PT --}}

            <div class="h-20 flex items-center px-6 border-b border-white/10">

                <div
                    class="w-11 h-11 rounded-xl bg-white shadow-lg shadow-blue-900/30 flex items-center justify-center mr-3 p-1.5 flex-shrink-0">

                    <img
                        src="{{ asset('images/logo pt miu.png') }}"
                        alt="Logo PT"
                        class="w-full h-full object-contain"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                    <div class="hidden w-full h-full items-center justify-center">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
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


            {{-- =================================================
                MENU
            ================================================== --}}

            <nav class="flex-1 px-4 py-6 space-y-2">

                <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Menu Utama
                </p>


                {{-- DASHBOARD AKTIF --}}

                <a
                    href="{{ route('admin.dashboard') }}"
                    class="relative flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg shadow-blue-900/30">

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
                            d="M3 12l9-9 9 9" />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M5 10v10h14V10" />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M9 20v-6h6v6" />

                    </svg>


                    <span class="font-medium">
                        Dashboard
                    </span>

                </a>


                {{-- KELOLA USER --}}

                <a
                    href="{{ route('admin.user.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-1 transition-all duration-200">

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
                            d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2" />

                        <circle
                            cx="9"
                            cy="7"
                            r="4" />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />

                    </svg>


                    <span>
                        Kelola User
                    </span>

                </a>

            </nav>


            {{-- =================================================
                PROFILE / LOGOUT
            ================================================== --}}

            <div class="p-4 border-t border-white/10">

                <div
                    class="flex items-center gap-3 px-3 py-3 mb-2 rounded-xl bg-white/5">

                    <div
                        class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center font-bold shadow-md shadow-blue-900/30">

                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                    </div>


                    <div class="min-w-0">

                        <p class="text-sm font-semibold truncate">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="text-xs text-slate-400">
                            Administrator
                        </p>

                    </div>

                </div>


                {{-- LOGOUT --}}

                <form
                    method="POST"
                    action="{{ route('logout') }}">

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


                        <span>
                            Keluar
                        </span>

                    </button>

                </form>

            </div>

        </aside>


        {{-- =====================================================
            MAIN
        ====================================================== --}}

        <main class="flex-1 lg:ml-72">


            {{-- =================================================
                TOPBAR
            ================================================== --}}

            <header
                class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">

                <div
                    class="h-20 px-5 sm:px-8 flex items-center justify-between">


                    <div>

                        <p class="text-xs sm:text-sm text-slate-500">
                            Sistem Informasi PKL
                        </p>

                        <h2 class="text-lg sm:text-xl font-bold text-slate-800">
                            Dashboard Admin
                        </h2>

                    </div>


                    <div class="flex items-center gap-3">


                        {{-- USER --}}

                        <div class="hidden sm:block text-right">

                            <p class="text-sm font-semibold text-slate-800">
                                {{ auth()->user()->name }}
                            </p>

                            <p class="text-xs text-slate-500">
                                Administrator
                            </p>

                        </div>


                        {{-- AVATAR --}}

                        <div
                            class="w-11 h-11 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/25">

                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                        </div>

                    </div>

                </div>

            </header>


            {{-- =================================================
                CONTENT
            ================================================== --}}

            <section class="p-5 sm:p-8">


                {{-- =================================================
                    WELCOME
                ================================================== --}}

                <div
                    class="relative overflow-hidden mb-8 rounded-2xl bg-gradient-to-br from-[#0d2b57] via-[#12408c] to-[#1a56b8] px-6 sm:px-8 py-8 sm:py-10 text-white shadow-lg shadow-blue-900/15">


                    <span
                        class="pointer-events-none absolute -right-10 -top-16 w-56 h-56 rounded-full bg-white/10">
                    </span>

                    <span
                        class="pointer-events-none absolute right-16 bottom-[-60px] w-40 h-40 rounded-full bg-white/5">
                    </span>


                    <div class="relative z-10">

                        <p class="text-sm text-blue-200 mb-2">
                            Panel Administrator
                        </p>

                        <h1 class="text-2xl sm:text-3xl font-bold">

                            Selamat datang,
                            {{ auth()->user()->name }}
                            👋

                        </h1>


                        <p class="text-sm sm:text-base text-blue-100/80 mt-2 max-w-2xl">

                            Kelola akun pengguna dan pantau data pengguna
                            Sistem Informasi PKL melalui dashboard administrator.

                        </p>

                    </div>

                </div>


                {{-- =================================================
                    STATISTICS
                ================================================== --}}

                <div
                    class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-5 mb-8">


                    {{-- TOTAL USER --}}

                    <div
                        class="stat-card relative overflow-hidden bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">

                        <span
                            class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-500 to-blue-400">
                        </span>


                        <div class="flex items-start justify-between">

                            <div>

                                <p class="text-sm font-medium text-slate-500">
                                    Total User
                                </p>

                                <p class="stat-card-number text-3xl font-bold text-slate-900 mt-2">
                                    {{ $totalUser }}
                                </p>

                                <p class="text-xs text-slate-400 mt-2">
                                    Pengguna aktif
                                </p>

                            </div>


                            <div
                                class="stat-icon w-11 h-11 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 text-white shadow-md shadow-blue-500/25 flex items-center justify-center">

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
                                        d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2" />

                                    <circle
                                        cx="9"
                                        cy="7"
                                        r="4" />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />

                                </svg>

                            </div>

                        </div>

                    </div>


                    {{-- TOTAL SISWA --}}

                    <div
                        class="stat-card relative overflow-hidden bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">

                        <span
                            class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-indigo-500 to-indigo-400">
                        </span>


                        <div class="flex items-start justify-between">

                            <div>

                                <p class="text-sm font-medium text-slate-500">
                                    Total Siswa
                                </p>

                                <p class="stat-card-number text-3xl font-bold text-slate-900 mt-2">
                                    {{ $totalSiswa }}
                                </p>

                                <p class="text-xs text-slate-400 mt-2">
                                    Siswa terdaftar
                                </p>

                            </div>


                            <div
                                class="stat-icon w-11 h-11 rounded-xl bg-gradient-to-br from-indigo-500 to-indigo-600 text-white shadow-md shadow-indigo-500/25 flex items-center justify-center">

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
                                        d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2" />

                                    <circle
                                        cx="9"
                                        cy="7"
                                        r="4" />

                                </svg>

                            </div>

                        </div>

                    </div>


                    {{-- KELOMPOK 1 --}}

                    <div
                        class="stat-card relative overflow-hidden bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">

                        <span
                            class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-purple-500 to-purple-400">
                        </span>


                        <div class="flex items-start justify-between">

                            <div>

                                <p class="text-sm font-medium text-slate-500">
                                    Kelompok 1
                                </p>

                                <p class="stat-card-number text-3xl font-bold text-slate-900 mt-2">
                                    {{ $kelompok1 }}
                                </p>

                                <p class="text-xs text-slate-400 mt-2">
                                    Siswa kelompok 1
                                </p>

                            </div>


                            <div
                                class="stat-icon w-11 h-11 rounded-xl bg-gradient-to-br from-purple-500 to-purple-600 text-white shadow-md shadow-purple-500/25 flex items-center justify-center font-bold">

                                K1

                            </div>

                        </div>

                    </div>


                    {{-- KELOMPOK 2 --}}

                    <div
                        class="stat-card relative overflow-hidden bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">

                        <span
                            class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-emerald-500 to-emerald-400">
                        </span>


                        <div class="flex items-start justify-between">

                            <div>

                                <p class="text-sm font-medium text-slate-500">
                                    Kelompok 2
                                </p>

                                <p class="stat-card-number text-3xl font-bold text-slate-900 mt-2">
                                    {{ $kelompok2 }}
                                </p>

                                <p class="text-xs text-slate-400 mt-2">
                                    Siswa kelompok 2
                                </p>

                            </div>


                            <div
                                class="stat-icon w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-600 text-white shadow-md shadow-emerald-500/25 flex items-center justify-center font-bold">

                                K2

                            </div>

                        </div>

                    </div>


                    {{-- PEMBIMBING + GURU --}}

                    <div
                        class="stat-card relative overflow-hidden bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">

                        <span
                            class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-orange-500 to-orange-400">
                        </span>


                        <div class="flex items-start justify-between">

                            <div>

                                <p class="text-sm font-medium text-slate-500">
                                    Pembimbing & Guru
                                </p>

                                <p class="stat-card-number text-3xl font-bold text-slate-900 mt-2">
                                    {{ $totalPembimbing + $totalGuru }}
                                </p>

                                <p class="text-xs text-slate-400 mt-2">
                                    Pembimbing & guru
                                </p>

                            </div>


                            <div
                                class="stat-icon w-11 h-11 rounded-xl bg-gradient-to-br from-orange-500 to-orange-600 text-white shadow-md shadow-orange-500/25 flex items-center justify-center">

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="w-5 h-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8">

                                    <circle
                                        cx="9"
                                        cy="7"
                                        r="4" />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M3 21v-2a4 4 0 014-4h4a4 4 0 014 4v2" />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M16 3.13a4 4 0 010 7.75M21 21v-2a4 4 0 00-3-3.87" />

                                </svg>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                    MAIN CONTENT
                ================================================== --}}

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">


                    {{-- =================================================
                        USER TERBARU
                    ================================================== --}}

                    <div
                        class="xl:col-span-2 bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">


                        <div
                            class="px-6 py-5 border-b border-slate-200 flex items-center justify-between">


                            <div>

                                <h3 class="text-lg font-bold text-slate-900">
                                    User Terbaru
                                </h3>

                                <p class="text-sm text-slate-500 mt-1">
                                    Pengguna yang baru ditambahkan ke sistem
                                </p>

                            </div>


                            <a
                                href="{{ route('admin.user.index') }}"
                                class="inline-flex items-center gap-1 text-sm font-semibold text-blue-600 hover:text-blue-700 hover:gap-2 transition-all">

                                Kelola User

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="w-4 h-4"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M9 5l7 7-7 7" />

                                </svg>

                            </a>

                        </div>


                        <div class="overflow-x-auto">

                            <table class="w-full text-left">


                                <thead>

                                    <tr
                                        class="bg-slate-50 text-slate-500 text-xs font-semibold uppercase tracking-wider">

                                        <th class="px-6 py-4">
                                            Nama
                                        </th>

                                        <th class="px-6 py-4">
                                            Username
                                        </th>

                                        <th class="px-6 py-4">
                                            Role
                                        </th>

                                        <th class="px-6 py-4">
                                            Kelompok
                                        </th>

                                    </tr>

                                </thead>


                                <tbody
                                    class="divide-y divide-slate-100 text-sm text-slate-700">


                                    @forelse($userTerbaru as $user)

                                        <tr class="hover:bg-slate-50 transition">


                                            {{-- NAMA --}}

                                            <td class="px-6 py-4">

                                                <div class="flex items-center gap-3">

                                                    <div
                                                        class="w-9 h-9 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold">

                                                        {{ strtoupper(substr($user->name, 0, 1)) }}

                                                    </div>


                                                    <span class="font-semibold text-slate-800">

                                                        {{ $user->name }}

                                                    </span>

                                                </div>

                                            </td>


                                            {{-- USERNAME --}}

                                            <td class="px-6 py-4 text-slate-500">

                                                {{ $user->username }}

                                            </td>


                                            {{-- ROLE --}}

                                            <td class="px-6 py-4">

                                                @if($user->role === 'siswa')

                                                    <span
                                                        class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">

                                                        Siswa

                                                    </span>

                                                @elseif($user->role === 'pembimbing')

                                                    <span
                                                        class="px-2.5 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">

                                                        Pembimbing

                                                    </span>

                                                @elseif($user->role === 'guru')

                                                    <span
                                                        class="px-2.5 py-1 rounded-full text-xs font-semibold bg-orange-100 text-orange-700">

                                                        Guru

                                                    </span>

                                                @endif

                                            </td>


                                            {{-- KELOMPOK --}}

                                            <td class="px-6 py-4">

                                                @if($user->kelompok)

                                                    <span
                                                        class="px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">

                                                        {{ $user->kelompok }}

                                                    </span>

                                                @else

                                                    <span class="text-slate-400">
                                                        -
                                                    </span>

                                                @endif

                                            </td>

                                        </tr>


                                    @empty

                                        <tr>

                                            <td
                                                colspan="4"
                                                class="px-6 py-10 text-center text-slate-400">

                                                Belum ada user yang terdaftar.

                                            </td>

                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                    </div>


                    {{-- =================================================
                        AKSI CEPAT
                    ================================================== --}}

                    <div
                        class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">


                        <div
                            class="px-6 py-5 border-b border-slate-200">

                            <h3 class="text-lg font-bold text-slate-900">
                                Aksi Cepat
                            </h3>

                            <p class="text-sm text-slate-500 mt-1">
                                Kelola pengguna sistem
                            </p>

                        </div>


                        <div class="p-6 space-y-3">


                            {{-- TAMBAH USER --}}

                            <button
                                type="button"
                                id="openAddUserModal"
                                class="group w-full flex items-center gap-3 p-4 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md shadow-blue-500/25 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-left">


                                <div
                                    class="w-10 h-10 rounded-lg bg-white/15 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">

                                    +

                                </div>


                                <div>

                                    <p class="font-semibold">
                                        Tambah User
                                    </p>

                                    <p class="text-xs text-blue-100 mt-0.5">
                                        Buat akun pengguna baru
                                    </p>

                                </div>

                            </button>


                        </div>

                    </div>

                </div>


                {{-- =================================================
                    FOOTER
                ================================================== --}}

                <div class="mt-8 text-center">

                    <p class="text-xs text-slate-400">

                        Sistem Informasi Laporan PKL • 2026

                    </p>

                </div>

            </section>

        </main>

    </div>


    {{-- =====================================================
        TAMBAH USER MODAL
    ====================================================== --}}

    <div
        id="addUserModal"
        class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">


        {{-- BACKDROP --}}

        <div
            id="addModalBackdrop"
            class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm">
        </div>


        {{-- MODAL --}}

        <div
            class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl overflow-hidden">


            {{-- HEADER --}}

            <div
                class="px-6 py-5 border-b border-slate-200 flex items-center justify-between">

                <div>

                    <h3 class="text-lg font-bold text-slate-900">
                        Tambah User
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Tambahkan akun pengguna baru.
                    </p>

                </div>


                <button
                    type="button"
                    id="closeAddModal"
                    class="w-9 h-9 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5 mx-auto"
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


            {{-- FORM --}}

            <form
                method="POST"
                action="{{ route('admin.user.store') }}"
                id="addUserForm"
                class="p-6 space-y-5">

                @csrf


                {{-- NAMA --}}

                <div>

                    <label
                        for="add_name"
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Nama

                    </label>

                    <input
                        type="text"
                        id="add_name"
                        name="name"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition"
                        placeholder="Masukkan nama user">

                </div>


                {{-- USERNAME --}}

                <div>

                    <label
                        for="add_username"
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Username

                    </label>

                    <input
                        type="text"
                        id="add_username"
                        name="username"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition"
                        placeholder="Masukkan username">

                </div>


                {{-- PASSWORD --}}

                <div>

                    <label
                        for="add_password"
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Password

                    </label>

                    <input
                        type="password"
                        id="add_password"
                        name="password"
                        minlength="8"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition"
                        placeholder="Minimal 8 karakter">

                </div>


                {{-- ROLE --}}

                <div>

                    <label
                        for="add_role"
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Role

                    </label>

                    <select
                        id="add_role"
                        name="role"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition">

                        <option value="">
                            Pilih Role
                        </option>

                        <option value="siswa">
                            Siswa
                        </option>

                        <option value="pembimbing">
                            Pembimbing
                        </option>

                        <option value="guru">
                            Guru
                        </option>

                    </select>

                </div>


                {{-- KELOMPOK --}}

                <div
                    id="addKelompokWrapper"
                    class="hidden">

                    <label
                        for="add_kelompok"
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Kelompok

                    </label>

                    <select
                        id="add_kelompok"
                        name="kelompok"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition">

                        <option value="">
                            Pilih Kelompok
                        </option>

                        <option value="Kelompok 1">
                            Kelompok 1
                        </option>

                        <option value="Kelompok 2">
                            Kelompok 2
                        </option>

                    </select>

                </div>


                {{-- BUTTON --}}

                <div class="flex items-center justify-end gap-3 pt-2">

                    <button
                        type="button"
                        id="cancelAddModal"
                        class="px-5 py-3 rounded-xl border border-slate-300 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">

                        Batal

                    </button>


                    <button
                        type="submit"
                        class="px-5 py-3 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 shadow-md shadow-blue-500/20 transition">

                        Tambah User

                    </button>

                </div>

            </form>

        </div>

    </div>


    {{-- =====================================================
        JAVASCRIPT
    ====================================================== --}}

    <script>

        document.addEventListener('DOMContentLoaded', function () {


            // =================================================
            // TAMBAH USER MODAL
            // =================================================

            const addModal =
                document.getElementById('addUserModal');

            const addForm =
                document.getElementById('addUserForm');

            const openAddModalButton =
                document.getElementById('openAddUserModal');

            const closeAddModalButton =
                document.getElementById('closeAddModal');

            const cancelAddModalButton =
                document.getElementById('cancelAddModal');

            const addModalBackdrop =
                document.getElementById('addModalBackdrop');

            const addRole =
                document.getElementById('add_role');

            const addKelompok =
                document.getElementById('add_kelompok');

            const addKelompokWrapper =
                document.getElementById('addKelompokWrapper');


            // Buka modal

            function openAddModal() {

                addModal.classList.remove('hidden');

                document.body.classList.add('overflow-hidden');

            }


            // Tutup modal

            function closeAddModal() {

                addModal.classList.add('hidden');

                document.body.classList.remove('overflow-hidden');

                addForm.reset();

                addKelompokWrapper.classList.add('hidden');

                addKelompok.required = false;

            }


            // Tombol Tambah User

            openAddModalButton.addEventListener(
                'click',
                openAddModal
            );


            // Tombol X

            closeAddModalButton.addEventListener(
                'click',
                closeAddModal
            );


            // Tombol Batal

            cancelAddModalButton.addEventListener(
                'click',
                closeAddModal
            );


            // Klik backdrop

            addModalBackdrop.addEventListener(
                'click',
                closeAddModal
            );


            // =================================================
            // ROLE & KELOMPOK
            // =================================================

            addRole.addEventListener('change', function () {

                if (this.value === 'siswa') {

                    addKelompokWrapper.classList.remove('hidden');

                    addKelompok.required = true;

                } else {

                    addKelompokWrapper.classList.add('hidden');

                    addKelompok.required = false;

                    addKelompok.value = '';

                }

            });


            // =================================================
            // ESC UNTUK MENUTUP MODAL
            // =================================================

            document.addEventListener(
                'keydown',
                function (event) {

                    if (event.key === 'Escape') {

                        if (
                            !addModal.classList.contains('hidden')
                        ) {

                            closeAddModal();

                        }

                    }

                }
            );

        });

    </script>

</body>

</html>