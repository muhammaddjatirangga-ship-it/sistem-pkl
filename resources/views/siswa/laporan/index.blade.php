<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Harian | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .lh-title {
            display: flex;
            align-items: baseline;
            gap: 8px;
            margin: 2px 2px 14px;
        }

        .lh-title h3 {
            font-size: 26px;
            font-weight: 300;
            color: #334155;
            line-height: 1.2;
            margin: 0;
        }

        .lh-title span {
            font-size: 13px;
            color: #1d6fe0;
        }

        .lh-title b {
            font-weight: 700;
            color: #334155;
            font-size: 18px;
            margin-right: 2px;
        }

        .lh-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            overflow: hidden;
        }

        /* tab bar */
        .lh-tabbar {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 8px;
            padding: 8px 12px 0;
            border-bottom: 1px solid #dee2e6;
            background: #fff;
        }

        .lh-tabs {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .lh-tab {
            display: inline-block;
            padding: 6px 12px;
            font-size: 12px;
            color: #1d4f91;
            background: #fff;
            border: 1px solid #dee2e6;
            border-bottom: 1px solid #fff;
            border-radius: 3px 3px 0 0;
            margin-bottom: -1px;
            font-weight: 500;
        }

        .lh-newbtn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 5px;
            padding: 5px 10px;
            font-size: 11.5px;
            font-weight: 600;
            color: #fff !important;
            background: #1769e0;
            border-radius: 3px;
            text-decoration: none;
            transition: background .15s;
        }

        .lh-newbtn:hover {
            background: #0f55bd;
        }

        .lh-select,
        .lh-input {
            font-size: 12px;
            color: #1f2937;
            background: #fff;
            border: 1px solid #8c939d;
            border-radius: 3px;
            outline: none;
        }

        .lh-select {
            height: 26px;
            min-width: 56px;
            cursor: pointer;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            padding: 0 26px 0 8px;
            background-color: #fff;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23475569' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 8px center;
            background-size: 11px;
        }

        .lh-select:hover {
            border-color: #1769e0;
        }

        .lh-input {
            height: 26px;
            padding: 0 8px;
            border-color: #d9dde3;
            width: 190px;
        }

        .lh-select:focus,
        .lh-input:focus {
            border-color: #1769e0;
            box-shadow: 0 0 0 3px rgba(23, 105, 224, .15);
        }

        /* toolbar show / bulan / search */
        .lh-body {
            padding: 10px 12px 8px;
        }

        .lh-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 7px 12px;
            margin-bottom: 10px;
            background: #f3f4f6;
            font-size: 12px;
            color: #475569;
        }

        .lh-toolbar label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .lh-left {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 16px;
        }

        .lh-reset {
            margin-left: 8px;
            font-size: 11.5px;
            color: #1769e0;
            text-decoration: none;
        }

        .lh-reset:hover {
            text-decoration: underline;
        }

        /* tabel */
        .lh-wrap {
            overflow-x: auto;
        }

        .lh-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            line-height: 1.35;
            color: #444;
        }

        .lh-table th,
        .lh-table td {
            border: 1px solid #e5e7eb;
            padding: 4px 8px;
            vertical-align: middle;
        }

        .lh-table thead th {
            background: #fff;
            color: #1e3a5f;
            font-weight: 700;
            text-align: left;
            font-size: 11.5px;
            padding: 5px 8px;
        }

        .lh-table thead .lh-group {
            text-align: center;
        }

        .lh-table thead .lh-sub {
            text-align: center;
            font-size: 11px;
            color: #2563a8;
            padding: 3px 4px;
        }

        .lh-sortable {
            cursor: pointer;
            user-select: none;
            white-space: nowrap;
        }

        .lh-sortable:hover {
            background: #f8fafc;
        }

        .lh-sort {
            float: right;
            margin-left: 8px;
            color: #a3a9b3;
            font-size: 10px;
            letter-spacing: -1px;
            font-weight: 400;
        }

        .lh-sortable.asc .lh-sort,
        .lh-sortable.desc .lh-sort {
            color: #1769e0;
        }

        .lh-table tbody tr:nth-child(even) {
            background: #f4f5f7;
        }

        .lh-table tbody tr:hover {
            background: #eaf2fd;
        }

        .lh-table td.lh-no {
            color: #1d6fe0;
            width: 40px;
        }

        .lh-table td.lh-date {
            white-space: nowrap;
            width: 84px;
        }

        .lh-table td.lh-judul {
            font-weight: 600;
            color: #1f2937;
            word-break: break-word;
            min-width: 140px;
        }

        .lh-table td.lh-isi {
            word-break: break-word;
            min-width: 200px;
        }

        .lh-table td.lh-act {
            width: 44px;
            text-align: center;
            padding: 3px 2px;
        }

        .lh-act form {
            margin: 0;
        }

        .lh-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 20px;
            border: 0;
            border-radius: 3px;
            color: #fff !important;
            cursor: pointer;
            text-decoration: none;
            transition: transform .12s, filter .12s;
        }

        .lh-btn:hover {
            filter: brightness(.92);
            transform: translateY(-1px);
        }

        .lh-btn svg {
            width: 12px;
            height: 12px;
        }

        .lh-view {
            background: #3fb0ee;
        }

        .lh-edit {
            background: #f6a53a;
        }

        .lh-del {
            background: #ef4444;
        }

        /* footer */
        .lh-foot {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 10px 2px 2px;
            font-size: 12px;
            color: #475569;
        }

        .lh-pager {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 4px;
        }

        .lh-pg {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 28px;
            height: 28px;
            padding: 0 11px;
            border: 1px solid #e5e7eb;
            border-radius: 999px;
            background: #fff;
            color: #6b7280;
            font-size: 12px;
            text-decoration: none;
            transition: all .15s;
        }

        .lh-pg.num {
            padding: 0;
            width: 28px;
        }

        a.lh-pg:hover {
            background: #eff6ff;
            color: #1769e0;
            border-color: #bfdbfe;
        }

        .lh-pg.on {
            background: #0d6efd;
            border-color: #0d6efd;
            color: #fff;
            font-weight: 600;
        }

        .lh-pg.off {
            color: #c4c9d1;
            cursor: not-allowed;
        }

        .lh-dots {
            padding: 0 3px;
            color: #9ca3af;
        }

        @media (max-width: 640px) {
            .lh-input {
                width: 150px;
            }

            .lh-title h3 {
                font-size: 22px;
            }
        }
    </style>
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
    <path stroke-linecap="round" stroke-linejoin="round" d="M9 20v-6h6v6" />',
            ],

            [
                'name' => 'Laporan Harian',
                'route' => route('siswa.laporan'),
                'active' => true,
                'icon' => '
    <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
    <path stroke-linecap="round" d="M9 8h6M9 12h6M9 16h4" />',
            ],

            [
                'name' => 'Bug / Testing',
                'route' => route('siswa.testing.index'),
                'active' => false,
                'icon' => '
    <path stroke-linecap="round" stroke-linejoin="round" d="M8 8l-2 2 2 2m8-4l2 2-2 2M10 6h4M10 18h4" />
    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v3m0 12v3M3 12h3m12 0h3" />
    <circle cx="12" cy="12" r="4" />',
            ],

            [
                'name' => 'Saran Perbaikan',
                'route' => route('siswa.saran.index'),
                'active' => false,
                'icon' => '
    <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 18h5M10 21h4" />
    <path stroke-linecap="round" stroke-linejoin="round" d="M8 15.5c-1.25-1-2-2.53-2-4.25a6 6 0 1112 0c0 1.72-.75 3.25-2 4.25-.8.64-1 1.18-1 2H9c0-.82-.2-1.36-1-2z" />',
            ],
        ];

    @endphp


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
        
                    <img
                        src="{{ asset('images/logo pt miu.png') }}"
                        alt="Logo PT"
                        class="w-full h-full object-contain"
                        onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
        
                    <div class="hidden w-full h-full items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="#0b376c"
                            stroke-width="1.8">
        
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 10l9-5 9 5-9 5-9-5z" />
        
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
        
                @foreach ($menus as $menu)
                    <a href="{{ $menu['route'] }}"
                        class="{{ $menu['active']
                            ? 'relative bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md shadow-blue-900/30'
                            : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' }}
                            flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-xs transition-all duration-200">
        
                        @if ($menu['active'])
                            <span
                                class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 bg-white rounded-r-full">
                            </span>
                        @endif
        
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-4 h-4 flex-shrink-0"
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
                            Siswa
                        </p>
                    </div>
                </div>
        
                {{-- LOGOUT --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
        
                    <button type="submit"
                        class="w-full flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-xs text-slate-300 hover:bg-red-500/10 hover:text-red-400 transition">
        
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-4 h-4 flex-shrink-0"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8">
        
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10 17l5-5-5-5" />
        
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 12H3" />
        
                            <path stroke-linecap="round" stroke-linejoin="round"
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
                                Laporan Harian
                            </h2>
                        </div>
                
                        {{-- USER --}}
                        <div class="flex items-center gap-2 flex-shrink-0">
                
                            <div class="hidden sm:block text-right">
                                <p class="text-[11px] font-semibold text-slate-800 leading-tight">
                                    {{ auth()->user()->name }}
                                </p>
                
                                <p class="text-[9px] text-slate-500 leading-tight mt-0.5">
                                    Siswa
                                </p>
                            </div>
                
                            <div
                                class="w-7 h-7 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center text-[11px] font-bold shadow-sm">
                
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                
                            </div>
                
                        </div>
                
                    </div>
                
                </header>
                
            
                {{-- =====================================================
                     CONTENT
                ====================================================== --}}
            
                <section class="p-4 sm:p-5">
        

                {{-- =====================================================
     TOAST NOTIFICATION
====================================================== --}}

                @if (session('success'))
                    <div id="success-toast"
                        class="fixed top-6 right-6 z-[9999] w-[calc(100%-2rem)] sm:w-auto sm:min-w-[360px] max-w-md">

                        <div
                            class="flex items-start gap-3 px-5 py-4 rounded-2xl bg-white border border-emerald-200 shadow-xl shadow-slate-900/10">

                            {{-- ICON --}}
                            <div
                                class="flex-shrink-0 w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center">

                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">

                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />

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
                            <button type="button" onclick="closeSuccessToast()"
                                class="flex-shrink-0 text-slate-400 hover:text-slate-600 transition">

                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">

                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />

                                </svg>

                            </button>

                        </div>


                        {{-- PROGRESS BAR --}}
                        <div class="mt-[-4px] mx-4 h-1 bg-emerald-100 rounded-b-full overflow-hidden">

                            <div id="success-progress" class="h-full bg-emerald-500 rounded-full"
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
                <div
                    class="relative overflow-hidden mb-3 rounded-2xl bg-gradient-to-br from-[#0d2b57] via-[#12408c] to-[#1a56b8] px-5 sm:px-6 py-4 sm:py-5 text-white shadow-lg shadow-blue-900/15">

                    <span
                        class="pointer-events-none absolute -right-10 -top-16 w-56 h-56 rounded-full bg-white/10"></span>

                    <span
                        class="pointer-events-none absolute right-16 bottom-[-60px] w-40 h-40 rounded-full bg-white/5"></span>


                    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                        <div class="max-w-2xl">

                            <div
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/10 text-xs font-medium mb-2">

                                <span class="w-2 h-2 bg-emerald-400 rounded-full"></span>

                                Aktivitas PKL

                            </div>


                            <h1 class="text-lg sm:text-xl font-bold">
                                Laporan Harian
                            </h1>


                            <p class="text-sm text-blue-100/80 mt-1 max-w-lg">

                                Catat kegiatan PKL harian kamu dalam satu halaman.

                            </p>

                        </div>

                    </div>

                </div>


                {{-- Form tunggal untuk Show, Search, dan Bulan (kontrolnya memakai atribut form="lh-form") --}}
                <form id="lh-form" method="GET" action="{{ route('siswa.laporan') }}"></form>


                <div class="lh-card">

                    {{-- TAB BAR: tab + tombol Buat Laporan + filter bulan --}}
                    <div class="lh-tabbar">

                        <div class="lh-tabs">
                            <span class="lh-tab">Daftar Laporan</span>

                            <a href="{{ route('siswa.laporan.create') }}" class="lh-newbtn">
                                <span style="font-size:15px;line-height:1">+</span>
                                Buat Laporan
                            </a>
                        </div>

                    </div>


                    <div class="lh-body">

                        {{-- TOOLBAR: Show entries + Search --}}
                        <div class="lh-toolbar">

                            <div class="lh-left">
                                <label>
                                    Show
                                    <select name="show" form="lh-form" class="lh-select"
                                        onchange="this.form.submit()">
                                        @foreach ([5, 10, 15, 25, 50, 100] as $opsi)
                                            <option value="{{ $opsi }}"
                                                {{ (int) $perPage === $opsi ? 'selected' : '' }}>{{ $opsi }}
                                            </option>
                                        @endforeach
                                    </select>
                                    data
                                </label>

                                <label>
                                    Bulan
                                    <select name="bulan" form="lh-form" class="lh-select"
                                        onchange="this.form.submit()">
                                        <option value="">Semua Bulan</option>
                                        @foreach (['07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober'] as $kode => $nama)
                                            <option value="{{ $kode }}"
                                                {{ request('bulan') === $kode ? 'selected' : '' }}>{{ $nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </label>
                            </div>

                            <label>
                                Search:
                                <input type="text" id="lh-search" name="search" form="lh-form"
                                    autocomplete="off" value="{{ request('search') }}"
                                    placeholder="Judul atau kegiatan..." class="lh-input">

                                @if (request()->hasAny(['search', 'bulan']))
                                    <a href="{{ route('siswa.laporan') }}" class="lh-reset">Reset</a>
                                @endif
                            </label>

                        </div>


                        @if ($laporans->count() > 0)

                            {{-- TABEL --}}
                            <div class="lh-wrap">
                                <table class="lh-table" id="lh-table">

                                    <thead>
                                        <tr>
                                            <th rowspan="2" class="lh-sortable" data-type="num"
                                                style="width:48px">No <span class="lh-sort">&uarr;&darr;</span></th>
                                            <th rowspan="2" class="lh-sortable" data-type="text">Tanggal <span
                                                    class="lh-sort">&uarr;&darr;</span></th>
                                            <th rowspan="2" class="lh-sortable" data-type="text">Hal yang
                                                Dilakukan <span class="lh-sort">&uarr;&darr;</span></th>
                                            <th rowspan="2" class="lh-sortable" data-type="text">Penjelasan <span
                                                    class="lh-sort">&uarr;&darr;</span></th>
                                            <th colspan="3" class="lh-group">Action</th>
                                        </tr>
                                        <tr>
                                            <th class="lh-sub">View</th>
                                            <th class="lh-sub">Edit</th>
                                            <th class="lh-sub">Delete</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($laporans as $index => $laporan)
                                            <tr>
                                                <td class="lh-no" data-sort="{{ $laporans->firstItem() + $index }}">
                                                    {{ $laporans->firstItem() + $index }}
                                                </td>

                                                <td class="lh-date"
                                                    data-sort="{{ \Carbon\Carbon::parse($laporan->tanggal)->format('Y-m-d') }}">
                                                    {{ \Carbon\Carbon::parse($laporan->tanggal)->format('d/m/Y') }}
                                                </td>

                                                <td class="lh-judul">{{ $laporan->judul }}</td>

                                                <td class="lh-isi">{{ $laporan->kegiatan }}</td>

                                                <td class="lh-act">
                                                    <a href="{{ route('siswa.laporan.show', $laporan) }}"
                                                        class="lh-btn lh-view" title="Lihat Detail">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor"
                                                            stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z" />
                                                            <circle cx="12" cy="12" r="2.5" />
                                                        </svg>
                                                    </a>
                                                </td>

                                                <td class="lh-act">
                                                    <a href="{{ route('siswa.laporan.edit', $laporan) }}"
                                                        class="lh-btn lh-edit" title="Edit">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor"
                                                            stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M11 4H5a2 2 0 00-2 2v13a2 2 0 002 2h13a2 2 0 002-2v-6" />
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M17.5 2.5a2.12 2.12 0 013 3L12 14l-4 1 1-4 8.5-8.5z" />
                                                        </svg>
                                                    </a>
                                                </td>

                                                <td class="lh-act">
                                                    <form method="POST"
                                                        action="{{ route('siswa.laporan.destroy', $laporan) }}"
                                                        class="delete-form">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="lh-btn lh-del" title="Hapus">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke="currentColor"
                                                                stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M3 6h18" />
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M8 6V4h8v2" />
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M19 6l-1 14H6L5 6" />
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M10 11v5M14 11v5" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>

                                </table>
                            </div>


                            {{-- FOOTER: info + pagination --}}
                            @php
                                $halaman = $laporans->currentPage();
                                $terakhir = $laporans->lastPage();
                                $awal = max(1, $halaman - 2);
                                $akhir = min($terakhir, $halaman + 2);
                            @endphp

                            <div class="lh-foot">

                                <p>
                                    Menampilkan
                                    <strong>{{ $laporans->firstItem() }}</strong>
                                    sampai
                                    <strong>{{ $laporans->lastItem() }}</strong>
                                    dari
                                    <strong>{{ $laporans->total() }}</strong>
                                    laporan
                                </p>

                                @if ($laporans->hasPages())
                                    <nav class="lh-pager" aria-label="Pagination">

                                        @if ($laporans->onFirstPage())
                                            <span class="lh-pg off">Previous</span>
                                        @else
                                            <a href="{{ $laporans->previousPageUrl() }}" class="lh-pg">Previous</a>
                                        @endif

                                        @if ($awal > 1)
                                            <a href="{{ $laporans->url(1) }}" class="lh-pg num">1</a>
                                            @if ($awal > 2)
                                                <span class="lh-dots">&hellip;</span>
                                            @endif
                                        @endif

                                        @for ($p = $awal; $p <= $akhir; $p++)
                                            @if ($p === $halaman)
                                                <span class="lh-pg num on">{{ $p }}</span>
                                            @else
                                                <a href="{{ $laporans->url($p) }}"
                                                    class="lh-pg num">{{ $p }}</a>
                                            @endif
                                        @endfor

                                        @if ($akhir < $terakhir)
                                            @if ($akhir < $terakhir - 1)
                                                <span class="lh-dots">&hellip;</span>
                                            @endif
                                            <a href="{{ $laporans->url($terakhir) }}"
                                                class="lh-pg num">{{ $terakhir }}</a>
                                        @endif

                                        @if ($laporans->hasMorePages())
                                            <a href="{{ $laporans->nextPageUrl() }}" class="lh-pg">Next</a>
                                        @else
                                            <span class="lh-pg off">Next</span>
                                        @endif

                                    </nav>
                                @endif

                            </div>
                        @else
                            {{-- EMPTY STATE --}}
                            <div class="px-6 py-16">
                                <div class="max-w-md mx-auto text-center">

                                    <div class="relative w-24 h-24 mx-auto mb-6">
                                        <div class="absolute inset-0 bg-blue-50 rounded-3xl rotate-6"></div>
                                        <div
                                            class="relative w-full h-full bg-white border border-blue-100 rounded-3xl shadow-sm flex items-center justify-center text-blue-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                                <path stroke-linecap="round" d="M9 8h6M9 12h6M9 16h4" />
                                            </svg>
                                        </div>
                                    </div>

                                    <h4 class="text-xl font-bold text-slate-800">Belum ada laporan</h4>

                                    <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                                        @if (request()->hasAny(['search', 'bulan']))
                                            Tidak ada laporan yang sesuai dengan filter yang dipilih.
                                        @else
                                            Belum ada kegiatan PKL yang tercatat.
                                            Mulai buat laporan harian untuk menyimpan aktivitas PKL kamu.
                                        @endif
                                    </p>

                                    @if (request()->hasAny(['search', 'bulan']))
                                        <a href="{{ route('siswa.laporan') }}"
                                            class="inline-flex items-center justify-center gap-2 mt-6 px-5 py-3 rounded-xl border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50 transition">
                                            Reset Filter
                                        </a>
                                    @else
                                        <a href="{{ route('siswa.laporan.create') }}"
                                            class="inline-flex items-center justify-center gap-2 mt-6 px-5 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
                                            <span class="text-xl leading-none">+</span>
                                            Buat Laporan Pertama
                                        </a>
                                    @endif

                                </div>
                            </div>

                        @endif

                    </div>

                </div>


                {{-- Search otomatis: cari sendiri 0,4 detik setelah berhenti mengetik (tanpa Enter) --}}

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const input = document.getElementById('lh-search');
                        const form = document.getElementById('lh-form');

                        if (!input || !form) return;

                        let timer;

                        input.addEventListener('input', function() {
                            clearTimeout(timer);

                            timer = setTimeout(function() {
                                form.submit();
                            }, 400);
                        });

                        // Tekan Enter tetap bisa digunakan jika diperlukan.
                        form.addEventListener('submit', function() {
                            clearTimeout(timer);
                        });
                    });
                </script>



                {{-- Urutkan baris di halaman yang sedang tampil (klik judul kolom) --}}
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        var table = document.getElementById('lh-table');
                        if (!table) return;

                        var tbody = table.querySelector('tbody');

                        table.querySelectorAll('thead th.lh-sortable').forEach(function(th, colIndex) {
                            th.addEventListener('click', function() {
                                var arah = th.classList.contains('asc') ? 'desc' : 'asc';

                                table.querySelectorAll('thead th.lh-sortable').forEach(function(x) {
                                    x.classList.remove('asc', 'desc');
                                });
                                th.classList.add(arah);

                                var numerik = th.getAttribute('data-type') === 'num';
                                var baris = Array.prototype.slice.call(tbody.querySelectorAll('tr'));

                                function nilai(tr) {
                                    var td = tr.children[colIndex];
                                    var v = td.getAttribute('data-sort');
                                    if (v === null) v = td.textContent.trim();
                                    return numerik ? parseFloat(v) : v.toLowerCase();
                                }

                                baris.sort(function(a, b) {
                                    var x = nilai(a),
                                        y = nilai(b);
                                    var hasil = numerik ? x - y : x.localeCompare(y, 'id');
                                    return arah === 'asc' ? hasil : -hasil;
                                });

                                baris.forEach(function(tr) {
                                    tbody.appendChild(tr);
                                });
                            });
                        });
                    });
                </script>


                {{-- =====================================================
     MODAL KONFIRMASI HAPUS
====================================================== --}}

                <div id="delete-modal" class="fixed inset-0 z-[9998] hidden items-center justify-center p-4">

                    {{-- BACKDROP --}}
                    <div id="delete-backdrop" class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm">
                    </div>


                    {{-- MODAL --}}
                    <div id="delete-modal-content"
                        class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl p-6 opacity-0 scale-95 transition-all duration-200">

                        {{-- ICON --}}
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-red-50 flex items-center justify-center">

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-red-500" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">

                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4" />

                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 17h.01" />

                                <path stroke-linecap="round" stroke-linejoin="round"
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

                            <button type="button" id="cancel-delete"
                                class="flex-1 px-4 py-3 rounded-xl border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50 transition">

                                Batal

                            </button>


                            <button type="button" id="confirm-delete"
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

                <div class="mt-4 text-center">

                    <p class="text-xs text-slate-400">
                        Sistem Informasi Laporan PKL • 2026
                    </p>

                </div>

            </section>

        </main>

    </div>

</body>

</html>
