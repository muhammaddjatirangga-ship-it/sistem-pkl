<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bug / Request | Sistem Informasi PKL</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <x-bug-request-styles />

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

                {{-- DAFTAR BUG / REQUEST --}}
                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

                        <div
                            class="px-4 py-3 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">

                            <div class="min-w-0">
                                <h3 class="text-sm font-bold text-slate-900">
                                    Daftar Bug / Request
                                </h3>

                                <p class="text-[11px] text-slate-500 mt-0.5">
                                    @if ($selectedCompany)
                                        {{ $selectedCompany->nama_pt }}
                                        ({{ strtoupper($selectedCompany->singkatan) }})
                                    @else
                                        Menampilkan Bug / Request dari semua PT.
                                    @endif
                                </p>
                            </div>

                            <a href="{{ route('siswa.testing.create', array_filter(['company' => $selectedCompany?->id])) }}"
                                class="inline-flex items-center justify-center gap-1.5 h-9 px-3 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 transition">

                                <span class="text-base leading-none">+</span>
                                Buat Bug
                            </a>
                        </div>

                        {{-- TOOLBAR: pilih PT, status, dan jumlah data --}}
                        <form method="GET" action="{{ route('siswa.testing.index') }}" class="sp-filter">

                            <input type="hidden" name="jenis" value="bug">

                            <label style="display:inline-flex;align-items:center;gap:6px;white-space:nowrap;">
                                Show
                                <select name="show" class="sp-select" style="min-width:56px;"
                                    onchange="changeShowData(this)">
                                    @foreach ([5, 10, 15, 25, 50, 100] as $opsi)
                                        <option value="{{ $opsi }}" @selected((int) $perPage === $opsi)>
                                            {{ $opsi }}
                                        </option>
                                    @endforeach
                                </select>
                                data
                            </label>

                            <label style="display:inline-flex;align-items:center;gap:6px;white-space:nowrap;">
                                PT
                                <select name="company" class="sp-select" onchange="this.form.submit()">
                                    <option value="">Semua PT</option>

                                    @foreach ($companies as $company)
                                        <option value="{{ $company->id }}"
                                            @selected($selectedCompany && $selectedCompany->id == $company->id)>
                                            {{ $company->nama_pt }} ({{ strtoupper($company->singkatan) }})
                                        </option>
                                    @endforeach
                                </select>
                            </label>

                            <label style="display:inline-flex;align-items:center;gap:6px;white-space:nowrap;">
                                Status
                                <select name="status" class="sp-select" onchange="this.form.submit()">
                                    <option value="">Semua Status</option>

                                    @foreach ([
                                        \App\Models\Testing::APPROVAL_PENDING => 'Menunggu Persetujuan',
                                        \App\Models\Testing::APPROVAL_APPROVED => 'Disetujui',
                                        \App\Models\Testing::APPROVAL_REJECTED => 'Ditolak',
                                    ] as $value => $label)
                                        <option value="{{ $value }}" @selected($bugStatus === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </label>

                            @if ($selectedCompany || $bugStatus !== '')
                                <a href="{{ route('siswa.testing.index', ['jenis' => 'bug']) }}"
                                    class="sp-reset">Reset</a>
                            @endif

                        </form>

                        @if ($testings->count() > 0)

                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[1160px] table-fixed text-left">

                                    <colgroup>
                                        <col style="width:36px">
                                        <col style="width:85px">
                                        <col style="width:95px">
                                        <col style="width:115px">
                                        <col style="width:185px">
                                        <col style="width:70px">
                                        <col style="width:75px">
                                        <col style="width:80px">
                                        <col style="width:110px">
                                        <col style="width:85px">
                                        <col style="width:115px">
                                        <col style="width:109px">
                                    </colgroup>

                                    <thead class="bg-slate-50">
                                        <tr>
                                            @foreach (['No', 'PT', 'Modul', 'Feature', 'Penjelasan', 'Level', 'Priority', 'Bukti', 'Tester Name', 'Date Found', 'Status', 'Aksi'] as $heading)
                                                <th
                                                    class="px-2 py-2 text-left text-[10px] font-bold uppercase tracking-wide text-slate-500 whitespace-nowrap">
                                                    {{ $heading }}
                                                </th>
                                            @endforeach
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-slate-100">

                                        @foreach ($testings as $testing)
                                            <tr class="hover:bg-slate-50 transition-colors">

                                                <td class="px-2 py-2 text-[11px] font-semibold text-slate-600">
                                                    {{ $testings->firstItem() + $loop->index }}
                                                </td>

                                                {{-- PT ASAL TEMUAN --}}
                                                <td class="px-2 py-2">
                                                    <span
                                                        class="inline-flex px-1.5 py-0.5 rounded-full text-[9.5px] font-semibold bg-slate-100 text-slate-600 whitespace-nowrap"
                                                        title="{{ $testing->testingCompany->nama_pt ?? '-' }}">
                                                        {{ $testing->testingCompany->singkatan ?? '-' }}
                                                    </span>
                                                </td>

                                                <td class="px-2 py-2 text-[11px] text-slate-700 break-words">
                                                    {{ $testing->modul }}
                                                </td>

                                                <td class="px-2 py-2 text-[11px] text-slate-700 break-words">
                                                    {{ $testing->feature }}
                                                </td>

                                                <td class="px-2 py-2 text-[11px] text-slate-600">
                                                    <div class="whitespace-normal break-words line-clamp-2"
                                                        title="{{ $testing->laporan_testing }}">
                                                        {{ $testing->laporan_testing }}
                                                    </div>
                                                </td>

                                                {{-- LEVEL --}}
                                                <td class="px-2 py-2">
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
                                                        class="inline-flex px-1.5 py-0.5 rounded-full text-[9.5px] font-semibold whitespace-nowrap {{ $levelClass }}">
                                                        {{ $testing->level ?: '-' }}
                                                    </span>
                                                </td>

                                                {{-- PRIORITY --}}
                                                <td class="px-2 py-2">
                                                    @php
                                                        $priorityClass = match ($testing->priority) {
                                                            'Low' => 'bg-slate-100 text-slate-600',
                                                            'Medium' => 'bg-amber-100 text-amber-700',
                                                            'High' => 'bg-red-100 text-red-700',
                                                            default => 'bg-slate-100 text-slate-600',
                                                        };
                                                    @endphp

                                                    <span
                                                        class="inline-flex px-1.5 py-0.5 rounded-full text-[9.5px] font-semibold whitespace-nowrap {{ $priorityClass }}">
                                                        {{ $testing->priority ?: '-' }}
                                                    </span>
                                                </td>

                                                {{-- BUKTI --}}
                                                <td class="px-2 py-2">
                                                    @if ($testing->bukti)
                                                        @php
                                                            $buktiUrl = asset('storage/'.$testing->bukti);
                                                        @endphp

                                                        <button type="button"
                                                            data-evidence-url="{{ $buktiUrl }}"
                                                            class="js-view-evidence text-[11px] font-semibold text-blue-600 hover:text-blue-800 whitespace-nowrap">
                                                            Lihat Bukti
                                                        </button>
                                                    @else
                                                        <span class="text-[11px] text-slate-400">Tidak ada</span>
                                                    @endif
                                                </td>

                                                {{-- TESTER NAME --}}
                                                <td class="px-2 py-2 text-[11px] text-slate-700 break-words">
                                                    {{ $testing->tester_name ?: '-' }}
                                                </td>

                                                {{-- DATE FOUND --}}
                                                <td class="px-2 py-2 text-[11px] text-slate-700 whitespace-nowrap">
                                                    {{ $testing->date_found?->format('d/m/Y') ?? '-' }}
                                                </td>

                                                {{-- STATUS --}}
                                                <td class="px-2 py-2">
                                                    <span
                                                        class="inline-flex px-1.5 py-0.5 rounded-full text-[9.5px] font-semibold whitespace-nowrap {{ $testing->approvalStatusBadgeClass() }}">
                                                        {{ $testing->approvalStatusLabel() }}
                                                    </span>
                                                </td>

                                                {{-- AKSI --}}
                                                <td class="px-2 py-2">
                                                    <div class="flex items-center gap-1">

                                                        {{-- DETAIL --}}
                                                        <a href="{{ route('siswa.testing.show', $testing->id) }}"
                                                            title="Lihat detail"
                                                            class="w-7 h-7 shrink-0 rounded-lg border border-slate-200 text-blue-600 flex items-center justify-center hover:bg-blue-50 transition">

                                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                                                stroke="currentColor" stroke-width="1.8">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                                                                <circle cx="12" cy="12" r="3" />
                                                            </svg>
                                                        </a>

                                                        {{-- EDIT & HAPUS: dikunci setelah Bug / Request disetujui --}}
                                                        @if ($testing->approval_status !== \App\Models\Testing::APPROVAL_APPROVED)
                                                            {{-- EDIT --}}
                                                            <a href="{{ route('siswa.testing.edit', $testing->id) }}"
                                                                title="Edit"
                                                                class="w-7 h-7 shrink-0 rounded-lg border border-slate-200 text-amber-600 flex items-center justify-center hover:bg-amber-50 transition">

                                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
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
                                                                    class="w-7 h-7 shrink-0 rounded-lg border border-slate-200 text-red-600 flex items-center justify-center hover:bg-red-50 transition">

                                                                    <svg class="w-3.5 h-3.5" fill="none"
                                                                        viewBox="0 0 24 24" stroke="currentColor"
                                                                        stroke-width="1.8">
                                                                        <path stroke-linecap="round"
                                                                            stroke-linejoin="round"
                                                                            d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3" />
                                                                    </svg>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>

                            <x-compact-pager :paginator="$testings" noun="Bug / Request" />
                        @elseif ($selectedCompany)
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
                                    + Buat Bug
                                </a>
                            </div>

                        @else
                        {{-- BELUM ADA DATA SAMA SEKALI --}}
                        <div class="px-5 py-10 text-center">

                            <div
                                class="w-12 h-12 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center mx-auto">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 7h18M5 7V5a2 2 0 012-2h10a2 2 0 012 2v2M5 7v12a2 2 0 002 2h10a2 2 0 002-2V7" />
                                </svg>
                            </div>

                            <h4 class="mt-3 text-sm font-bold text-slate-700">
                                Belum ada Bug / Request
                            </h4>

                            <p class="text-xs text-slate-400 mt-1">
                                Belum ada temuan bug atau request perbaikan dari kelompok
                                {{ auth()->user()->kelompok }}. Klik Buat Bug untuk menambahkan
                                temuan baru.
                            </p>

                            <a href="{{ route('siswa.testing.create', array_filter(['company' => $selectedCompany?->id])) }}"
                                class="inline-flex mt-4 px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                                + Buat Bug
                            </a>
                        </div>
                    @endif
                </div>
            </section>
        </main>
    </div>

    <x-evidence-modal />

    <script>
        // GANTI JUMLAH DATA TANPA MENGHILANGKAN FILTER YANG SEDANG DIPAKAI
        function changeShowData(select) {
            const url = new URL(window.location.href);

            url.searchParams.set('show', select.value);
            url.searchParams.delete('page');

            window.location.href = url.toString();
        }
    </script>

</body>

</html>