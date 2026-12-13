<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Laporan | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body class="bg-slate-50 text-slate-800">

    <div class="min-h-screen">

        {{-- SIDEBAR --}}
@include('partials.sidebar', ['lebar' => 'w-56'])

        {{-- MAIN CONTENT --}}
        <div class="min-h-screen lg:ml-56">

            {{-- TOPBAR --}}
            <header
                class="sticky top-0 z-30 flex h-12 items-center justify-between
    border-b border-slate-200 bg-white/95 px-4 shadow-sm
    backdrop-blur sm:px-5">

                {{-- JUDUL HALAMAN --}}
                <div class="min-w-0">
                    <p class="text-[9px] text-slate-500 sm:text-[10px]">
                        Sistem Informasi PKL / Laporan Harian
                    </p>

                    <h2 class="text-sm font-bold text-slate-800">
                        Detail Laporan Harian
                    </h2>
                </div>

                {{-- PROFIL HEADER --}}
                <div class="flex flex-shrink-0 items-center gap-2">

                    <div
                        class="flex h-7 w-7 items-center justify-center
            rounded-full bg-blue-100 text-xs font-bold text-blue-700">
                        {{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 1)) }}
                    </div>

                    <div class="hidden sm:block">
                        <p class="text-xs font-semibold text-slate-700">
                            {{ auth()->user()->name ?? 'Siswa' }}
                        </p>

                        <p class="text-[10px] text-slate-400">
                            Siswa PKL
                        </p>
                    </div>

                </div>

            </header>
            {{-- PAGE CONTENT --}}
            <main class="p-4 sm:p-5">

                {{-- TOMBOL KEMBALI --}}
                <div class="mb-4">
                    <a href="{{ route('siswa.laporan') }}"
                        class="inline-flex items-center gap-2 text-sm font-medium
                        text-slate-500 transition hover:text-blue-700">
                        <i class="fa-solid fa-arrow-left text-xs"></i>
                        Kembali ke Laporan
                    </a>
                </div>

                {{-- BANNER DETAIL LAPORAN --}}
                <div class="mb-5">
                    <div
                        class="relative overflow-hidden rounded-2xl
                        bg-gradient-to-br from-[#0d2b57] via-[#12408c] to-[#1a56b8]
                        px-5 py-4 text-white shadow-lg shadow-blue-900/15 sm:px-6 sm:py-5">

                        {{-- ORNAMEN BANNER --}}
                        <span
                            class="pointer-events-none absolute -right-10 -top-16
                            h-56 w-56 rounded-full bg-white/10"></span>

                        <span
                            class="pointer-events-none absolute bottom-[-60px] right-16
                            h-40 w-40 rounded-full bg-white/5"></span>

                        <div class="relative z-10">
                            <p class="mb-1 text-xs text-blue-200">Siswa</p>

                            <h1 class="text-lg font-bold sm:text-xl">
                                Detail Laporan Harian
                            </h1>

                            <p class="mt-1 max-w-2xl text-sm text-blue-100/80">
                                Lihat detail aktivitas PKL dan catatan dari pembimbing.
                            </p>
                        </div>

                    </div>
                </div>

                {{-- CARD KELOMPOK --}}
                <div class="mb-4 rounded-2xl border border-slate-200
                    bg-white p-4 shadow-sm">

                    <div class="flex items-center gap-3">

                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center
                            rounded-full bg-gradient-to-br from-blue-400 to-blue-600
                            text-base font-bold text-white shadow-sm">
                            <i class="fa-solid fa-users"></i>
                        </div>

                        <div class="min-w-0">
                            <p
                                class="text-xs font-semibold uppercase
                                tracking-wider text-slate-400">
                                Kelompok
                            </p>

                            <h3 class="mt-0.5 text-sm font-bold text-slate-800">
                                {{ $laporan->user->kelompok ?? (auth()->user()->kelompok ?? '-') }}
                            </h3>

                            <p class="mt-0.5 text-xs text-slate-500">
                                Dibuat oleh:
                                <span class="font-medium text-slate-700">
                                    {{ $laporan->user->name ?? auth()->user()->name }}
                                </span>
                            </p>
                        </div>

                    </div>
                </div>

                {{-- CARD DETAIL LAPORAN --}}
                <div
                    class="overflow-hidden rounded-2xl border border-slate-200
                    bg-white shadow-sm">

                    {{-- TAB NAVIGATION VERTIKAL --}}
                    <div class="border-b border-slate-200 bg-slate-50/80 p-3">
                        <div class="flex flex-col gap-2">

                            {{-- TAB INFORMASI --}}
                            <button type="button" id="tabInformasi" onclick="tampilkanTab('informasi')"
                                class="w-full rounded-xl bg-blue-600 px-3 py-2
                                text-left text-xs font-semibold text-white shadow-sm transition">

                                <i class="fa-solid fa-file-lines mr-2"></i>
                                Informasi Laporan
                            </button>

                            {{-- TAB CATATAN --}}
                            <button type="button" id="tabCatatan" onclick="tampilkanTab('catatan')"
                                class="w-full rounded-xl px-3 py-2 text-left
                                text-xs font-semibold text-slate-500 transition
                                hover:bg-white hover:text-blue-700">

                                <i class="fa-solid fa-comments mr-2"></i>
                                Catatan PM

                                <span
                                    class="ml-1 rounded-full bg-slate-200 px-2 py-0.5
                                    text-xs text-slate-600">
                                    {{ $semuaCatatan->count() }}
                                </span>
                            </button>

                        </div>
                    </div>

                    {{-- PANEL INFORMASI LAPORAN --}}
                    <div id="panelInformasi" class="p-4">

                        <div class="mb-5 flex items-center gap-3">
                            <div
                                class="flex h-10 w-10 items-center justify-center
                                rounded-xl bg-blue-50 text-blue-600">
                                <i class="fa-solid fa-clipboard-list"></i>
                            </div>

                            <div>
                                <h2 class="text-sm font-bold text-slate-800">
                                    Informasi Laporan
                                </h2>
                                <p class="text-xs text-slate-500">
                                    Rincian aktivitas harian selama PKL.
                                </p>
                            </div>
                        </div>

                        <div class="space-y-4">

                            {{-- TANGGAL --}}
                            <div class="rounded-xl border border-slate-200 p-3">
                                <p
                                    class="mb-2 text-xs font-semibold uppercase
                                    tracking-wider text-slate-400">
                                    <i class="fa-regular fa-calendar mr-2"></i>
                                    Tanggal
                                </p>

                                <p class="text-sm font-medium text-slate-700">
                                    {{ $laporan->tanggal?->format('d/m/Y') ?? '-' }}
                                </p>
                            </div>

                            {{-- JUDUL KEGIATAN --}}
                            <div class="rounded-xl border border-slate-200 p-3">
                                <p
                                    class="mb-2 text-xs font-semibold uppercase
                                    tracking-wider text-slate-400">
                                    <i class="fa-solid fa-heading mr-2"></i>
                                    Judul Kegiatan
                                </p>

                                <p class="text-sm font-medium text-slate-700">
                                    {{ $laporan->judul ?? '-' }}
                                </p>
                            </div>

                            {{-- DESKRIPSI KEGIATAN --}}
                            <div class="rounded-xl border border-slate-200 p-3">
                                <p
                                    class="mb-2 text-xs font-semibold uppercase
                                    tracking-wider text-slate-400">
                                    <i class="fa-solid fa-list-check mr-2"></i>
                                    Deskripsi Kegiatan
                                </p>

                                <div
                                    class="whitespace-pre-line text-sm leading-7
                                    text-slate-600">
                                    {{ $laporan->kegiatan ?? '-' }}</div>
                            </div>

                        </div>
                    </div>

                    {{-- PANEL CATATAN PEMBIMBING --}}
                    <div id="panelCatatan" class="hidden p-4">

                        <div class="mb-5 flex items-center gap-3">
                            <div
                                class="flex h-10 w-10 items-center justify-center
                                rounded-xl bg-blue-50 text-blue-600">
                                <i class="fa-solid fa-comments"></i>
                            </div>

                            <div>
                                <h2 class="text-sm font-bold text-slate-800">
                                    Catatan PM
                                </h2>
                                <p class="text-xs text-slate-500">
                                    Masukan dan evaluasi dari pembimbing PKL.
                                </p>
                            </div>
                        </div>

                        @if ($semuaCatatan->isNotEmpty())

                            <div class="space-y-4">

                                @foreach ($semuaCatatan as $catatan)
                                    <div class="rounded-xl border border-slate-200 p-3">

                                        {{-- IDENTITAS PEMBIMBING --}}
                                        <div
                                            class="mb-3 flex flex-wrap items-start
                                            justify-between gap-3">

                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="flex h-10 w-10 shrink-0
                                                    items-center justify-center rounded-full
                                                    bg-blue-100 text-sm font-bold text-blue-700">

                                                    {{ strtoupper(substr($catatan->pembimbing->name ?? 'P', 0, 1)) }}

                                                </div>

                                                <div>
                                                    <p class="text-sm font-semibold text-slate-800">
                                                        {{ $catatan->pembimbing->name ?? 'PM' }}
                                                    </p>

                                                    <p class="mt-1 text-xs text-slate-400">
                                                        <i class="fa-regular fa-clock mr-1"></i>
                                                        {{ $catatan->created_at?->format('d/m/Y H:i') ?? '-' }}
                                                    </p>
                                                </div>
                                            </div>

                                            @if (auth()->id() === $catatan->pembimbing_id)
                                                <span
                                                    class="rounded-full bg-blue-50 px-3 py-1
                                                    text-xs font-semibold text-blue-700">
                                                    Anda
                                                </span>
                                            @endif

                                        </div>

                                        {{-- ISI CATATAN --}}
                                        <div
                                            class="whitespace-pre-line rounded-lg
                                            bg-slate-50 p-4 text-sm leading-7
                                            text-slate-600">
                                            {{ $catatan->catatan }}</div>

                                    </div>
                                @endforeach

                            </div>
                        @else
                            {{-- KONDISI BELUM ADA CATATAN --}}
                            <div
                                class="rounded-xl border border-dashed border-slate-300
                                px-5 py-10 text-center">

                                <div
                                    class="mx-auto mb-3 flex h-14 w-14 items-center
                                    justify-center rounded-full bg-slate-100 text-slate-400">
                                    <i class="fa-solid fa-comment-slash text-xl"></i>
                                </div>

                                <h3 class="text-sm font-semibold text-slate-700">
                                    Belum Ada Catatan
                                </h3>

                                <p class="mt-1 text-sm text-slate-500">
                                    PM belum memberikan catatan untuk laporan ini.
                                </p>

                            </div>

                        @endif

                    </div>

                </div>


            </main>

        </div>

    </div>

    {{-- JAVASCRIPT TAB --}}
    <script>
        function tampilkanTab(tab) {
            const panelInformasi = document.getElementById('panelInformasi');
            const panelCatatan = document.getElementById('panelCatatan');
            const tabInformasi = document.getElementById('tabInformasi');
            const tabCatatan = document.getElementById('tabCatatan');

            const kelasAktif =
                'w-full rounded-xl bg-blue-600 px-3 py-2 text-left text-xs font-semibold text-white shadow-sm transition';

            const kelasTidakAktif =
                'w-full rounded-xl px-3 py-2 text-left text-xs font-semibold text-slate-500 transition hover:bg-white hover:text-blue-700';

            if (tab === 'informasi') {
                panelInformasi.classList.remove('hidden');
                panelCatatan.classList.add('hidden');

                tabInformasi.className = kelasAktif;
                tabCatatan.className = kelasTidakAktif;
            } else {
                panelInformasi.classList.add('hidden');
                panelCatatan.classList.remove('hidden');

                tabInformasi.className = kelasTidakAktif;
                tabCatatan.className = kelasAktif;
            }
        }
    </script>


    @include('components.notification-modal')
</body>

</html>
