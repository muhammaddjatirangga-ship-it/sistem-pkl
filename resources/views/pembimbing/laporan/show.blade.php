<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Laporan | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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

        <!-- =====================================================
             SIDEBAR
        ====================================================== -->

        <aside
            class="hidden lg:flex w-72 bg-gradient-to-b from-[#0b1f3a] via-[#0d2a50] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">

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

                    <p class="text-xs text-blue-300 mt-1">
                        Sistem Informasi PKL
                    </p>

                </div>

            </div>


            <!-- MENU -->

            <nav class="flex-1 px-4 py-6 space-y-2">

                <p
                    class="px-3 mb-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    Menu Utama
                </p>

                <!-- DASHBOARD -->

                <a
                    href="{{ route('pembimbing.dashboard') }}"
                    class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-white/10 hover:text-white">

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

                    <span>
                        Dashboard
                    </span>

                </a>


                <!-- LAPORAN HARIAN -->

                <a
                    href="{{ route('pembimbing.laporan.index') }}"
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
                            d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />

                        <path
                            stroke-linecap="round"
                            d="M9 8h6M9 12h6M9 16h4" />

                    </svg>

                    <span class="font-medium">
                        Laporan Harian
                    </span>

                </a>


                <!-- BUG / TESTING -->

                <a
                    href="#"
                    class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-white/10 hover:text-white">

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
                            d="M8 8l-2 2 2 2m8-4l2 2-2 2M10 6h4M10 18h4" />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 3v3m0 12v3M3 12h3m12 0h3" />

                        <circle
                            cx="12"
                            cy="12"
                            r="4" />

                    </svg>

                    <span>
                        Bug / Testing
                    </span>

                </a>


                <!-- SARAN PERBAIKAN -->

                <a
                    href="#"
                    class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-white/10 hover:text-white">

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
                            d="M9.5 18h5M10 21h4" />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M8 15.5c-1.25-1-2-2.53-2-4.25a6 6 0 1112 0c0 1.72-.75 3.25-2 4.25-.8.64-1 1.18-1 2H9c0-.82-.2-1.36-1-2z" />

                    </svg>

                    <span>
                        Saran Perbaikan
                    </span>

                </a>

            </nav>


            <!-- PROFILE + LOGOUT -->

            <div class="p-4 border-t border-white/10">

                <div
                    class="flex items-center gap-3 px-3 py-3 mb-2 rounded-xl bg-white/5 border border-white/5">

                    <div
                        class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center font-bold shadow-md">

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


                <form
                    method="POST"
                    action="{{ route('logout') }}">

                    @csrf

                    <button
                        type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-red-500/10 hover:text-red-400 transition">

                        <i class="fa-solid fa-right-from-bracket w-5 text-center"></i>

                        <span>
                            Keluar
                        </span>

                    </button>

                </form>

            </div>

        </aside>


        <!-- =====================================================
             MAIN
        ====================================================== -->

        <main class="flex-1 lg:ml-72 min-w-0">

            <!-- TOP NAVBAR -->

            <header
                class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">

                <div class="h-20 px-5 sm:px-8 flex items-center justify-between">

                    <div>

                        <p class="text-xs sm:text-sm text-slate-500">
                            Sistem Informasi PKL
                        </p>

                        <h2 class="text-lg sm:text-xl font-bold text-slate-800">
                            Detail Laporan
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
                            class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center font-bold shadow-md">

                            {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}

                        </div>

                    </div>

                </div>

            </header>


            <!-- CONTENT -->

            <section class="p-5 sm:p-8">

                <!-- HEADER -->

                <div class="page-enter mb-7">

                    <div
                        class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#0d2b57] via-[#12408c] to-[#1a56b8] px-6 sm:px-8 py-7 text-white shadow-lg shadow-blue-900/15">

                        <span
                            class="pointer-events-none absolute -right-10 -top-16 w-56 h-56 rounded-full bg-white/10">
                        </span>

                        <span
                            class="pointer-events-none absolute right-16 bottom-[-60px] w-40 h-40 rounded-full bg-white/5">
                        </span>

                        <div class="relative z-10">

                            <p class="text-sm text-blue-200 mb-2">
                                Pembimbing
                            </p>

                            <h1 class="text-2xl sm:text-3xl font-bold">
                                Detail Laporan Harian
                            </h1>

                            <p class="text-sm sm:text-base text-blue-100/80 mt-2 max-w-2xl">
                                Lihat aktivitas siswa dan berikan catatan pembimbing pada laporan.
                            </p>

                        </div>

                    </div>

                </div>


                <!-- =====================================================
                     TOAST SUCCESS
                ====================================================== -->

                @if (session('success'))

                <div
                    id="success-toast"
                    class="fixed top-6 right-6 z-[9999] w-[calc(100%-2rem)] sm:w-auto sm:min-w-[360px] max-w-md">

                    <div
                        class="flex items-start gap-3 px-5 py-4 rounded-2xl bg-white border border-emerald-200 shadow-xl shadow-slate-900/10">

                        <div
                            class="flex-shrink-0 w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center">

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

                        <div class="flex-1 min-w-0">

                            <p class="text-sm font-bold text-slate-800">
                                Berhasil!
                            </p>

                            <p class="text-sm text-slate-500 mt-0.5 leading-relaxed">
                                {{ session('success') }}
                            </p>

                        </div>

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

                    <div
                        class="mt-[-4px] mx-4 h-1 bg-emerald-100 rounded-b-full overflow-hidden">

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


                <!-- =====================================================
                     DETAIL KELOMPOK
                ====================================================== -->

                <div
                    class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 mb-6 page-enter">

                    <div class="flex items-center gap-4">

                        <div
                            class="w-14 h-14 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center font-bold text-xl shadow-md">

                            <i class="fa-solid fa-users"></i>

                        </div>

                        <div>

                            <p class="text-xs text-slate-400 uppercase tracking-wider font-semibold">
                                Kelompok
                            </p>

                            <h3 class="text-lg font-bold text-slate-800">
                                {{ $laporan->user->kelompok ?? '-' }}
                            </h3>

                            <p class="text-sm text-slate-500 mt-1">
                                Dibuat oleh: {{ $laporan->user->name ?? 'Siswa' }}
                            </p>

                        </div>

                    </div>

                </div>


                <!-- =====================================================
     DETAIL LAPORAN
====================================================== -->

                <div
                    class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-6 page-enter">

                    <!-- HEADER -->

                    <div class="px-6 py-5 border-b border-slate-200">

                        <div class="flex items-center gap-3">

                            <div
                                class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">

                                <i class="fa-regular fa-file-lines"></i>

                            </div>

                            <div>

                                <h3 class="text-lg font-bold text-slate-900">
                                    Informasi Laporan
                                </h3>

                                <p class="text-sm text-slate-500 mt-1">
                                    Detail aktivitas PKL yang dibuat oleh siswa.
                                </p>

                            </div>

                        </div>

                    </div>


                    <!-- ISI -->

                    <div class="p-6 space-y-6">

                        <!-- TANGGAL -->

                        <div>

                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                                Tanggal
                            </p>

                            <p class="text-sm font-semibold text-slate-700">
                                {{ $laporan->tanggal->format('d/m/Y') }}
                            </p>

                        </div>


                        <!-- JUDUL -->

                        <div>

                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                                Hal yang Dilakukan
                            </p>

                            <div
                                class="rounded-xl bg-slate-50 border border-slate-200 px-4 py-4">

                                <p class="text-sm font-semibold text-slate-800 leading-relaxed">
                                    {{ $laporan->judul }}
                                </p>

                            </div>

                        </div>


                        <!-- KEGIATAN -->

                        <div>

                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                                Penjelasan
                            </p>

                            <div
                                class="rounded-xl bg-slate-50 border border-slate-200 px-4 py-4">

                                <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                                    {{ $laporan->kegiatan }}
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- =====================================================
     CATATAN PEMBIMBING
====================================================== -->

                <div
                    class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-6 page-enter">

                    <!-- HEADER -->

                    <div class="px-6 py-5 border-b border-slate-200">

                        <div class="flex items-center justify-between gap-4">

                            <div class="flex items-center gap-3">

                                <div
                                    class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0">

                                    <i class="fa-regular fa-comment-dots"></i>

                                </div>

                                <div>

                                    <h3 class="text-lg font-bold text-slate-900">
                                        Catatan Pembimbing
                                    </h3>

                                    <p class="text-sm text-slate-500 mt-1">
                                        Catatan dan komentar pembimbing untuk laporan siswa.
                                    </p>

                                </div>

                            </div>


                            <!-- TAMBAH CATATAN -->

                            @if (!$catatanPembimbing)
                            <button
                                type="button"
                                onclick="openAddCatatanModal()"
                                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition shadow-sm flex-shrink-0">

                                <i class="fa-solid fa-plus"></i>

                                <span class="hidden sm:inline">
                                    Tambah Catatan
                                </span>

                            </button>
                            @endif

                        </div>

                    </div>


                    <!-- =================================================
         RIWAYAT CATATAN
    ================================================== -->

                    <div class="p-6">

                        @if ($semuaCatatan->count() > 0)

                        <div>

                            <div class="flex items-center justify-between gap-3 mb-4">

                                <p class="text-sm font-semibold text-slate-700">
                                    Riwayat Catatan Pembimbing
                                </p>

                                <span
                                    class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 text-slate-500 text-xs font-semibold">

                                    {{ $semuaCatatan->count() }} Catatan

                                </span>

                            </div>


                            <div class="space-y-4">

                                @foreach ($semuaCatatan as $catatan)

                                <div
                                    class="catatan-card rounded-xl border border-slate-200 bg-slate-50 p-4">

                                    <!-- HEADER CATATAN -->

                                    <div class="flex items-center justify-between gap-3 mb-3">

                                        <div class="flex items-center gap-3 min-w-0">

                                            <!-- AVATAR -->

                                            <div
                                                class="w-9 h-9 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-sm flex-shrink-0">

                                                {{ strtoupper(substr($catatan->pembimbing->name ?? 'P', 0, 1)) }}

                                            </div>


                                            <!-- NAMA + WAKTU -->

                                            <div class="min-w-0">

                                                <p class="text-sm font-semibold text-slate-800 truncate">

                                                    {{ $catatan->pembimbing->name ?? 'Pembimbing' }}

                                                    @if ($catatan->pembimbing_id == Auth::id())

                                                    <span
                                                        class="ml-1 inline-flex items-center px-2 py-0.5 rounded-full bg-blue-100 text-blue-600 text-[10px] font-semibold">

                                                        Anda

                                                    </span>

                                                    @endif

                                                </p>

                                                <p class="text-xs text-slate-400">

                                                    {{ $catatan->updated_at->format('d/m/Y H:i') }}

                                                </p>

                                            </div>

                                        </div>


                                        <!-- AKSI CATATAN SENDIRI -->

                                        @if ($catatan->pembimbing_id == Auth::id())

                                        <div class="flex items-center gap-2 flex-shrink-0">

                                            <!-- EDIT -->

                                            <button
                                                type="button"
                                                onclick="editCatatan(this)"
                                                class="w-9 h-9 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-600 flex items-center justify-center transition"
                                                title="Edit catatan">

                                                <i class="fa-solid fa-pen-to-square text-sm"></i>

                                            </button>


                                            <!-- HAPUS -->

                                            <form
                                                method="POST"
                                                action="{{ route('pembimbing.laporan.catatan.delete', $laporan) }}"
                                                class="delete-catatan-form">

                                                @csrf

                                                @method('DELETE')

                                                <button
                                                    type="button"
                                                    onclick="openDeleteCatatanModal(this)"
                                                    class="w-9 h-9 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 flex items-center justify-center transition"
                                                    title="Hapus catatan">

                                                    <i class="fa-solid fa-trash text-sm"></i>

                                                </button>

                                            </form>

                                        </div>

                                        @endif

                                    </div>


                                    <!-- =================================================
                                 TAMPILAN CATATAN
                            ================================================== -->

                                    <div
                                        class="catatan-view rounded-lg bg-white border border-slate-200 px-4 py-3">

                                        <p
                                            class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">

                                            {{ $catatan->catatan ?: 'Tidak ada catatan.' }}

                                        </p>

                                    </div>


                                    <!-- =================================================
                                 FORM EDIT INLINE
                            ================================================== -->

                                    @if ($catatan->pembimbing_id == Auth::id())

                                    <div class="catatan-edit hidden">

                                        <form
                                            method="POST"
                                            action="{{ route('pembimbing.laporan.catatan.update', $laporan) }}">

                                            @csrf

                                            @method('PUT')


                                            <textarea
                                                name="catatan"
                                                rows="4"
                                                class="w-full px-4 py-3 rounded-xl border border-blue-200 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none text-sm text-slate-700 resize-y transition"
                                                placeholder="Tulis catatan pembimbing...">{{ $catatan->catatan }}</textarea>


                                            <div
                                                class="mt-3 flex items-center justify-end gap-2">

                                                <!-- BATAL -->

                                                <button
                                                    type="button"
                                                    onclick="cancelEditCatatan(this)"
                                                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-sm font-semibold transition">

                                                    <i class="fa-solid fa-xmark"></i>

                                                    Batal

                                                </button>


                                                <!-- SIMPAN -->

                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition shadow-sm">

                                                    <i class="fa-solid fa-floppy-disk"></i>

                                                    Simpan Perubahan

                                                </button>

                                            </div>

                                        </form>

                                    </div>

                                    @endif

                                </div>

                                @endforeach

                            </div>

                        </div>

                        @else

                        <!-- BELUM ADA CATATAN -->

                        <div
                            class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-6 py-10 text-center">

                            <div
                                class="mx-auto w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center mb-3">

                                <i class="fa-regular fa-comment-dots text-lg"></i>

                            </div>

                            <p class="text-sm font-semibold text-slate-700">
                                Belum ada catatan pembimbing
                            </p>

                            <p class="text-xs text-slate-400 mt-1">
                                Tambahkan catatan untuk memberikan komentar kepada siswa.
                            </p>

                        </div>

                        @endif

                    </div>

                </div>


                <!-- =====================================================
     MODAL TAMBAH CATATAN
====================================================== -->

                <div
                    id="add-catatan-modal"
                    class="fixed inset-0 z-[9997] hidden items-center justify-center px-4">

                    <!-- BACKDROP -->

                    <div
                        class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"
                        onclick="closeAddCatatanModal()">
                    </div>


                    <!-- MODAL -->

                    <div
                        class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">

                        <!-- HEADER -->

                        <div
                            class="px-6 py-5 border-b border-slate-200">

                            <div class="flex items-center gap-3">

                                <div
                                    class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">

                                    <i class="fa-regular fa-comment-dots"></i>

                                </div>

                                <div>

                                    <h3 class="text-lg font-bold text-slate-900">
                                        Tambah Catatan
                                    </h3>

                                    <p class="text-sm text-slate-500 mt-1">
                                        Berikan catatan untuk laporan siswa.
                                    </p>

                                </div>

                            </div>

                        </div>


                        <!-- FORM -->

                        <form
                            method="POST"
                            action="{{ route('pembimbing.laporan.catatan.update', $laporan) }}"
                            class="p-6">

                            @csrf

                            @method('PUT')


                            <label
                                for="catatan-baru"
                                class="block text-sm font-semibold text-slate-700 mb-2">

                                Catatan

                            </label>


                            <textarea
                                id="catatan-baru"
                                name="catatan"
                                rows="5"
                                placeholder="Tulis catatan atau komentar untuk siswa..."
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none text-sm text-slate-700 resize-y transition"></textarea>


                            @error('catatan')

                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>

                            @enderror


                            <!-- BUTTON -->

                            <div class="mt-5 flex flex-col-reverse sm:flex-row justify-end gap-3">

                                <button
                                    type="button"
                                    onclick="closeAddCatatanModal()"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-sm font-semibold transition">

                                    <i class="fa-solid fa-xmark"></i>

                                    Batal

                                </button>


                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition shadow-sm">

                                    <i class="fa-solid fa-floppy-disk"></i>

                                    Simpan Catatan

                                </button>

                            </div>

                        </form>

                    </div>

                </div>
    </div>

    <!-- =====================================================
     BUTTON KEMBALI
====================================================== -->

    <div class="flex justify-end mb-8">

        <a
            href="{{ route('pembimbing.laporan.index') }}"
            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 hover:text-slate-800 text-sm font-semibold transition shadow-sm">

            <i class="fa-solid fa-arrow-left"></i>

            Kembali

        </a>

    </div>


    <!-- FOOTER -->

    <div class="mt-8 text-center">


        <!-- =====================================================
         MODAL KONFIRMASI HAPUS CATATAN
    ====================================================== -->

        <div
            id="delete-catatan-modal"
            class="fixed inset-0 z-[9998] hidden items-center justify-center px-4">

            <!-- BACKDROP -->

            <div
                class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"
                onclick="closeDeleteCatatanModal()">
            </div>


            <!-- MODAL -->

            <div
                class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">

                <div class="p-6">

                    <div
                        class="mx-auto w-14 h-14 rounded-full bg-red-50 text-red-600 flex items-center justify-center mb-4">

                        <i class="fa-solid fa-trash text-xl"></i>

                    </div>


                    <h3
                        class="text-lg font-bold text-slate-900 text-center">

                        Hapus Catatan?

                    </h3>


                    <p
                        class="text-sm text-slate-500 text-center mt-2 leading-relaxed">

                        Apakah Anda yakin ingin menghapus catatan Anda?

                        <br>

                        Catatan yang dihapus tidak dapat dikembalikan.

                    </p>


                    <div class="mt-6 flex flex-col-reverse sm:flex-row gap-3">

                        <button
                            type="button"
                            onclick="closeDeleteCatatanModal()"
                            class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-sm font-semibold transition">

                            <i class="fa-solid fa-xmark"></i>

                            Batal

                        </button>


                        <button
                            type="button"
                            onclick="submitDeleteCatatan()"
                            class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition shadow-sm">

                            <i class="fa-solid fa-trash"></i>

                            Hapus

                        </button>

                    </div>

                </div>

            </div>

        </div>


        <script>
            // ==========================================
            // EDIT CATATAN INLINE
            // ==========================================

            function editCatatan(button) {

                const card = button.closest('.catatan-card');

                if (!card) return;

                const view = card.querySelector('.catatan-view');
                const edit = card.querySelector('.catatan-edit');

                if (!view || !edit) return;

                // Sembunyikan tampilan catatan
                view.classList.add('hidden');

                // Tampilkan form edit
                edit.classList.remove('hidden');

                // Fokus ke textarea
                const textarea = edit.querySelector('textarea');

                if (textarea) {

                    textarea.focus();

                    // Posisikan cursor di akhir tulisan
                    textarea.setSelectionRange(
                        textarea.value.length,
                        textarea.value.length
                    );
                }

            }


            // ==========================================
            // BATAL EDIT CATATAN
            // ==========================================

            function cancelEditCatatan(button) {

                const card = button.closest('.catatan-card');

                if (!card) return;

                const view = card.querySelector('.catatan-view');
                const edit = card.querySelector('.catatan-edit');

                if (!view || !edit) return;

                // Sembunyikan form edit
                edit.classList.add('hidden');

                // Tampilkan kembali catatan
                view.classList.remove('hidden');

            }


            // ==========================================
            // MODAL TAMBAH CATATAN
            // ==========================================

            function openAddCatatanModal() {

                const modal = document.getElementById('add-catatan-modal');

                if (!modal) return;

                modal.classList.remove('hidden');
                modal.classList.add('flex');

                const textarea = document.getElementById('catatan-baru');

                if (textarea) {

                    setTimeout(() => {
                        textarea.focus();
                    }, 100);

                }

            }


            function closeAddCatatanModal() {

                const modal = document.getElementById('add-catatan-modal');

                if (!modal) return;

                modal.classList.add('hidden');
                modal.classList.remove('flex');

            }


            // ==========================================
            // FORM HAPUS CATATAN
            // ==========================================

            let deleteCatatanForm = null;


            function openDeleteCatatanModal(button) {

                const modal = document.getElementById('delete-catatan-modal');

                if (!modal) return;

                // Ambil form hapus dari tombol yang diklik
                deleteCatatanForm = button.closest('.delete-catatan-form');

                if (!deleteCatatanForm) {

                    console.error('Form hapus catatan tidak ditemukan.');

                    return;

                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');

            }


            function closeDeleteCatatanModal() {

                const modal = document.getElementById('delete-catatan-modal');

                if (!modal) return;

                modal.classList.add('hidden');
                modal.classList.remove('flex');

                deleteCatatanForm = null;

            }


            function submitDeleteCatatan() {

                if (!deleteCatatanForm) {

                    console.error('Form hapus catatan tidak ditemukan.');

                    return;

                }

                deleteCatatanForm.submit();

            }


            // ==========================================
            // ESC UNTUK MENUTUP MODAL
            // ==========================================

            document.addEventListener('keydown', function(event) {

                if (event.key !== 'Escape') return;

                closeAddCatatanModal();
                closeDeleteCatatanModal();

            });
        </script>


</body>

</html>