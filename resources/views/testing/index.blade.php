<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testing | Sistem Informasi PKL</title>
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

        {{-- SIDEBAR --}}
        <aside
            class="hidden lg:flex w-72 bg-gradient-to-b from-[#0b1f3a] via-[#0d2547] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">
            <div class="h-20 flex items-center px-6 border-b border-white/10">
                <div class="w-11 h-11 rounded-xl bg-white flex items-center justify-center mr-3 p-1.5 flex-shrink-0">
                    <img src="{{ asset('images/logo pt miu.png') }}" alt="Logo PT" class="w-full h-full object-contain"
                        onerror="this.style.display='none'">
                </div>
                <div class="min-w-0">
                    <h1 class="font-bold text-sm truncate">PT Mitra Inovasi Unggul</h1>
                    <p class="text-xs text-blue-300">Sistem Informasi PKL</p>
                </div>
            </div>

            <nav class="flex-1 px-4 py-5 space-y-2 overflow-y-auto">
                <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-slate-400">Menu Utama</p>

                <a href="{{ route('siswa.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 12l9-9 9 9M5 10v10h14V10M9 20v-6h6v6" />
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('siswa.laporan') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round"
                            d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2zM9 8h6M9 12h6M9 16h4" />
                    </svg>
                    Laporan Harian
                </a>

                <a href="{{ route('siswa.testing.index') }}"
                    class="relative flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg">
                    <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-white rounded-r-full"></span>
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 8l-2 2 2 2m8-4l2 2-2 2M10 6h4M10 18h4M12 3v3m0 12v3M3 12h3m12 0h3" />
                        <circle cx="12" cy="12" r="4" />
                    </svg>
                    <span class="font-medium">Bug / Testing</span>
                </a>

                <a href="{{ route('siswa.saran.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9.5 18h5M10 21h4M8 15.5c-1.25-1-2-2.53-2-4.25a6 6 0 1112 0c0 1.72-.75 3.25-2 4.25-.8.64-1 1.18-1 2H9c0-.82-.2-1.36-1-2z" />
                    </svg>
                    Saran Perbaikan
                </a>
            </nav>

            <div class="p-4 border-t border-white/10">
                @auth
                    <div class="flex items-center gap-3 px-3 py-3 mb-2 rounded-xl bg-white/5">
                        <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center font-bold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-400">Siswa • {{ auth()->user()->kelompok }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-red-500/10 hover:text-red-400 transition">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M10 17l5-5-5-5M15 12H3M13 5V4a1 1 0 011-1h5a2 2 0 012 2v14a2 2 0 01-2 2h-5a1 1 0 01-1-1v-1" />
                            </svg>
                            Keluar
                        </button>
                    </form>
                @endauth
            </div>
        </aside>

        {{-- KONTEN UTAMA --}}
        <main class="flex-1 min-w-0 lg:ml-72">
            <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">
                <div class="h-16 sm:h-20 px-4 sm:px-7 flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-500">Sistem Informasi PKL</p>
                        <h2 class="text-lg font-bold text-slate-800">Bug / Testing</h2>
                    </div>

                    @auth
                        <div class="flex items-center gap-3">
                            <div class="hidden sm:block text-right">
                                <p class="text-sm font-semibold">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-slate-500">Siswa • {{ auth()->user()->kelompok }}</p>
                            </div>
                            <div
                                class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        </div>
                    @endauth
                </div>
            </header>

            <section class="p-4 sm:p-6 page-enter">


                {{-- HERO --}}
                <div
                    class="relative overflow-hidden mb-8 rounded-2xl bg-gradient-to-br from-[#0d2b57] via-[#12408c] to-[#1a56b8] px-6 sm:px-8 py-8 sm:py-10 text-white shadow-lg shadow-blue-900/15">
                    <span
                        class="pointer-events-none absolute -right-10 -top-16 w-56 h-56 rounded-full bg-white/10"></span>
                    <span
                        class="pointer-events-none absolute right-16 bottom-[-60px] w-40 h-40 rounded-full bg-white/5"></span>

                    <div class="relative z-10">
                        <h1 class="text-2xl sm:text-3xl font-bold">
                            Bug / Testing
                        </h1>

                        <p class="text-sm sm:text-base text-blue-100/80 mt-2 max-w-lg">
                            Kelola dan catat hasil testing aplikasi selama kegiatan PKL.
                        </p>
                    </div>
                </div>


                {{-- NOTIFIKASI --}}
                @if (session('success'))
                    <div
                        class="mb-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- PILIH PERUSAHAAN --}}
                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-5">
                    <div class="px-5 py-3 border-b border-slate-200">
                        <h3 class="text-base font-bold text-slate-900">Pilih Perusahaan</h3>
                        <p class="text-xs text-slate-500 mt-1">Pilih PT untuk melihat laporan testing.</p>
                    </div>

                    <div class="p-4">
                        <div class="flex flex-col xl:flex-row xl:items-center gap-2">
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
                                <button type="button" onclick="openAddCompanyModal()"
                                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition">
                                    <span class="text-lg leading-none">+</span> Tambah PT
                                </button>

                                <button type="button" onclick="openEditCompanyModal()"
                                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-amber-300 bg-amber-50 text-amber-700 text-sm font-semibold hover:bg-amber-100 transition disabled:opacity-50 disabled:cursor-not-allowed"
                                    {{ $selectedCompany ? '' : 'disabled' }}>
                                    Edit PT
                                </button>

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

                {{-- TABEL LAPORAN --}}
                @if ($selectedCompany)
                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                        <div
                            class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div class="min-w-0">
                                <h3 class="text-base font-bold text-slate-900">Laporan Testing</h3>
                                <p class="text-xs text-slate-500 mt-1">
                                    {{ $selectedCompany->nama_pt }} ({{ strtoupper($selectedCompany->singkatan) }})
                                </p>
                            </div>

                            <a href="{{ route('siswa.testing.create', ['company' => $selectedCompany->id]) }}"
                                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition">
                                <span class="text-lg leading-none">+</span> Laporan Testing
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
                                        <col style="width:115px">
                                        <col style="width:95px">
                                        <col style="width:130px">
                                        <col style="width:100px">
                                        <col style="width:125px">
                                    </colgroup>

                                    <thead class="bg-slate-50">
                                        <tr>
                                            @foreach (['No', 'Modul', 'Feature', 'Penjelasan', 'Severity', 'Priority', 'Status', 'Bukti', 'Tester Name', 'Date Found', 'Aksi'] as $heading)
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

                                                <td class="px-3 py-3">
                                                    @php
                                                        $severityClass = match ($testing->severity) {
                                                            'Low' => 'bg-slate-100 text-slate-600',
                                                            'Medium' => 'bg-amber-100 text-amber-700',
                                                            'High' => 'bg-red-100 text-red-700',
                                                            'Critical' => 'bg-red-700 text-white',
                                                            default => 'bg-slate-100 text-slate-600',
                                                        };
                                                    @endphp
                                                    <span
                                                        class="inline-flex px-2 py-1 rounded-full text-[10px] font-semibold {{ $severityClass }}">
                                                        {{ $testing->severity }}
                                                    </span>
                                                </td>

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
                                                        {{ $testing->priority }}
                                                    </span>
                                                </td>

                                                <td class="px-3 py-3">
                                                    @php
                                                        $progressClass = match ($testing->in_progress) {
                                                            'Open' => 'bg-blue-100 text-blue-700',
                                                            'In Progress' => 'bg-amber-100 text-amber-700',
                                                            'Fixed' => 'bg-emerald-100 text-emerald-700',
                                                            'Closed' => 'bg-slate-200 text-slate-700',
                                                            default => 'bg-slate-100 text-slate-600',
                                                        };
                                                    @endphp
                                                    <span
                                                        class="inline-flex px-2 py-1 rounded-full text-[10px] font-semibold {{ $progressClass }}">
                                                        {{ $testing->in_progress }}
                                                    </span>
                                                </td>


                                                
<td class="px-3 py-3">
    @if ($testing->bukti)
        @php
            $buktiUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($testing->bukti);
        @endphp

        <button
            type="button"
            data-evidence-url="{{ $buktiUrl }}"
            class="js-view-evidence text-xs font-semibold text-blue-600 hover:text-blue-800 whitespace-nowrap">
            Lihat Bukti
        </button>
    @else
        <span class="text-xs text-slate-400">Tidak ada</span>
    @endif
</td>



                                                <td class="px-3 py-3 text-xs text-slate-700 break-words">
                                                    {{ $testing->tester_name }}
                                                </td>

                                                <td class="px-3 py-3 text-xs text-slate-700 whitespace-nowrap">
                                                    {{ $testing->date_found?->format('d/m/Y') }}
                                                </td>

                                                <td class="px-3 py-3">
                                                    <div class="flex items-center gap-1.5">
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

                                                        <a href="{{ route('siswa.testing.edit', $testing->id) }}"
                                                            title="Edit"
                                                            class="w-8 h-8 shrink-0 rounded-lg border border-slate-200 text-amber-600 flex items-center justify-center hover:bg-amber-50 transition">
                                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                                stroke="currentColor" stroke-width="1.8">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4z" />
                                                            </svg>
                                                        </a>

                                                        <form
                                                            action="{{ route('siswa.testing.destroy', $testing->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Yakin ingin menghapus laporan testing ini?')">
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
                                Total {{ $testings->count() }} laporan testing
                            </div>
                        @else
                            <div class="px-5 py-10 text-center">
                                <div
                                    class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 3h6M10 3v6l-5.5 8.5A2 2 0 006.2 21h11.6a2 2 0 001.7-3.5L14 9V3" />
                                    </svg>
                                </div>
                                <h4 class="mt-3 text-sm font-bold text-slate-700">Belum ada laporan testing</h4>
                                <p class="text-xs text-slate-400 mt-1">
                                    Belum ada data testing untuk {{ $selectedCompany->nama_pt }}.
                                </p>
                                <a href="{{ route('siswa.testing.create', ['company' => $selectedCompany->id]) }}"
                                    class="inline-flex mt-4 px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                                    + Tambah Laporan
                                </a>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm px-5 py-10 text-center">
                        <h4 class="text-sm font-bold text-slate-700">Pilih perusahaan terlebih dahulu</h4>
                        <p class="text-xs text-slate-400 mt-1">Pilih PT pada dropdown untuk melihat laporan testing.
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
                        class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200">×</button>
                </div>

                <form action="{{ route('siswa.testing.company.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Nama PT</label>
                        <input type="text" name="nama_pt" required placeholder="Contoh: PT Mitra Inovasi Unggul"
                            class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Singkatan</label>
                        <input type="text" name="singkatan" maxlength="20" required placeholder="Contoh: MIU"
                            class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeAddCompanyModal()"
                            class="px-4 py-2 rounded-lg border border-slate-300 text-slate-600 text-sm font-semibold">Batal</button>
                        <button type="submit"
                            class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">Simpan
                            PT</button>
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
                        <p class="text-xs text-slate-500 mt-1">Perbaiki nama atau singkatan perusahaan.</p>
                    </div>
                    <button type="button" onclick="closeEditCompanyModal()"
                        class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200">×</button>
                </div>

                @if ($selectedCompany)
                    <form action="{{ route('siswa.testing.company.update', $selectedCompany->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Nama PT</label>
                            <input type="text" name="nama_pt" value="{{ $selectedCompany->nama_pt }}" required
                                class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                        </div>
                        <div class="mb-5">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Singkatan</label>
                            <input type="text" name="singkatan" value="{{ $selectedCompany->singkatan }}"
                                maxlength="20" required
                                class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="closeEditCompanyModal()"
                                class="px-4 py-2 rounded-lg border border-slate-300 text-slate-600 text-sm font-semibold">Batal</button>
                            <button type="submit"
                                class="px-4 py-2 rounded-lg bg-amber-500 text-white text-sm font-semibold hover:bg-amber-600">Simpan
                                Perubahan</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- MODAL LIHAT BUKTI --}}
    <div id="evidenceModal" class="fixed inset-0 z-[60] hidden bg-slate-950/60 backdrop-blur-sm p-3 sm:p-4">
        <div class="min-h-full flex items-center justify-center">
            <div class="modal-box w-full max-w-5xl max-h-[90vh] bg-white rounded-2xl shadow-2xl overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-slate-200">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Bukti Testing</h3>
                        <p class="text-xs text-slate-500 mt-1">Preview bukti hasil testing.</p>
                    </div>
                    <button type="button" onclick="closeEvidenceModal()"
                        class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 text-xl">×</button>
                </div>

                <div class="p-4 sm:p-6 bg-slate-50 flex items-center justify-center max-h-[75vh] overflow-auto">
                    <img id="evidenceImage" src="" alt="Bukti Testing"
                        class="hidden max-w-full max-h-[65vh] object-contain rounded-xl">

                    <video id="evidenceVideo" controls class="hidden max-w-full max-h-[65vh] rounded-xl">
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

    // MODAL LIHAT BUKTI
    function openEvidenceModal(url) {
        const modal = document.getElementById('evidenceModal');
        const image = document.getElementById('evidenceImage');
        const video = document.getElementById('evidenceVideo');
        const source = document.getElementById('evidenceVideoSource');
        const message = document.getElementById('evidenceUnsupported');

        if (!modal || !image || !video || !source || !message) {
            alert('Elemen modal bukti tidak ditemukan.');
            return;
        }

        // Reset tampilan sebelumnya
        image.onload = null;
        image.onerror = null;
        video.onerror = null;

        image.classList.add('hidden');
        video.classList.add('hidden');
        message.classList.add('hidden');

        image.removeAttribute('src');
        video.pause();
        source.removeAttribute('src');
        video.load();

        // Tampilkan modal terlebih dahulu
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');

        const path = new URL(url, window.location.href).pathname;
        const extension = path.split('.').pop().toLowerCase();

        const imageExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        const videoExtensions = ['mp4', 'webm', 'mov'];

        if (imageExtensions.includes(extension)) {
            image.onload = function () {
                image.classList.remove('hidden');
            };

            image.onerror = function () {
                message.textContent =
                    'Gambar gagal dimuat. Periksa apakah file bukti tersedia di folder storage.';
                message.classList.remove('hidden');
            };

            image.src = url;

        } else if (videoExtensions.includes(extension)) {
            video.onerror = function () {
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

        if (video) {
            video.pause();
            video.onerror = null;
            video.classList.add('hidden');
        }

        source?.removeAttribute('src');
        video?.load();
    }

    // Hubungkan tombol ke fungsi modal
    document.querySelectorAll('.js-view-evidence').forEach(function (button) {
        button.addEventListener('click', function () {
            const url = this.dataset.evidenceUrl;

            if (!url) {
                alert('URL bukti tidak ditemukan.');
                return;
            }

            openEvidenceModal(url);
        });
    });

    // Tutup modal jika area gelap diklik
    ['addCompanyModal', 'editCompanyModal', 'evidenceModal'].forEach(function (id) {
        const modal = document.getElementById(id);

        if (modal) {
            modal.addEventListener('click', function (event) {
                if (event.target !== modal) return;

                if (id === 'addCompanyModal') closeAddCompanyModal();
                if (id === 'editCompanyModal') closeEditCompanyModal();
                if (id === 'evidenceModal') closeEvidenceModal();
            });
        }
    });

    // Tutup modal dengan tombol Escape
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeAddCompanyModal();
            closeEditCompanyModal();
            closeEvidenceModal();
        }
    });
</script>

</body>

</html>
