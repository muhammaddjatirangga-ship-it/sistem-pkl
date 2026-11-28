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

        /* Riwayat catatan PM: kotak scroll dengan tinggi tetap */
        .catatan-scroll {
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }

        .catatan-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .catatan-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }

        .catatan-scroll::-webkit-scrollbar-track {
            background: transparent;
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

        @include('pembimbing.partials.sidebar-menu')


        <!-- =====================================================
             MAIN
        ====================================================== -->

        <main class="flex-1 lg:ml-60 min-w-0">

            <!-- TOP NAVBAR -->

            @include('pembimbing.partials.topbar', ['judul' => 'Detail Laporan'])


            <!-- CONTENT -->

            <section class="p-4 sm:p-6">

                <!-- HEADER -->

                <div class="page-enter mb-4">

                    <div
                        class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#0d2b57] via-[#12408c] to-[#1a56b8] px-5 sm:px-6 py-4 sm:py-5 text-white shadow-lg shadow-blue-900/15">

                        <span
                            class="pointer-events-none absolute -right-10 -top-16 w-56 h-56 rounded-full bg-white/10">
                        </span>

                        <span
                            class="pointer-events-none absolute right-16 bottom-[-60px] w-40 h-40 rounded-full bg-white/5">
                        </span>

                        <div class="relative z-10">

                            <p class="text-xs text-blue-200 mb-1">
                                PM
                            </p>

                            <h1 class="text-lg sm:text-xl font-bold">
                                Detail Laporan Harian
                            </h1>

                            <p class="text-sm text-blue-100/80 mt-1 max-w-2xl">
                                Lihat aktivitas tester dan berikan catatan PM pada laporan.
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
                    class="bg-white border border-slate-200 rounded-2xl shadow-sm p-4 mb-4 page-enter">

                    <div class="flex items-center gap-3">

                        <div
                            class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center font-bold text-base shadow-sm">

                            <i class="fa-solid fa-users"></i>

                        </div>

                        <div>

                            <p class="text-[10px] text-slate-400 uppercase tracking-wider font-semibold">
                                Kelompok
                            </p>

                            <h3 class="text-sm font-bold text-slate-800">
                                {{ $laporan->user->kelompok ?? '-' }}
                            </h3>

                            <p class="text-xs text-slate-500 mt-0.5">
                                Dibuat oleh: {{ $laporan->user->name ?? 'Tester' }}
                            </p>

                        </div>

                    </div>

                </div>


                <!-- =====================================================
     DETAIL LAPORAN + CATATAN PM (TAB)
====================================================== -->

                <div
                    class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-4 page-enter">

                    {{-- TAB NAVIGATION (sama seperti halaman tester) --}}
                    <div class="border-b border-slate-200 bg-slate-50/80 p-3">
                        <div class="flex flex-col gap-2">

                            <button type="button" id="tabInformasi" onclick="tampilkanTab('informasi')"
                                class="w-full rounded-xl bg-blue-600 px-3 py-2 text-left text-xs font-semibold text-white shadow-sm transition">

                                <i class="fa-regular fa-file-lines mr-2"></i>
                                Informasi Laporan
                            </button>

                            <button type="button" id="tabCatatan" onclick="tampilkanTab('catatan')"
                                class="w-full rounded-xl px-3 py-2 text-left text-xs font-semibold text-slate-500 transition hover:bg-white hover:text-blue-700">

                                <i class="fa-regular fa-comment-dots mr-2"></i>
                                Catatan PM

                                <span class="ml-1 rounded-full bg-slate-200 px-2 py-0.5 text-xs text-slate-600">
                                    {{ $semuaCatatan->count() }}
                                </span>
                            </button>

                        </div>
                    </div>

                    {{-- PANEL INFORMASI LAPORAN --}}
                    <div id="panelInformasi" class="p-4">

                        <div class="mb-5 flex items-center gap-3">

                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">

                                <i class="fa-regular fa-file-lines"></i>

                            </div>

                            <div>

                                <h3 class="text-sm font-bold text-slate-900">
                                    Informasi Laporan
                                </h3>

                                <p class="text-xs text-slate-500">
                                    Detail aktivitas PKL yang dibuat oleh siswa.
                                </p>

                            </div>

                        </div>

                        <div class="space-y-4">

                            <!-- TANGGAL -->

                            <div class="rounded-xl border border-slate-200 p-3">

                                <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    <i class="fa-regular fa-calendar mr-2"></i>
                                    Tanggal
                                </p>

                                <p class="text-sm font-medium text-slate-700">
                                    {{ $laporan->tanggal->format('d/m/Y') }}
                                </p>

                            </div>


                            <!-- JUDUL -->

                            <div class="rounded-xl border border-slate-200 p-3">

                                <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    <i class="fa-solid fa-heading mr-2"></i>
                                    Hal yang Dilakukan
                                </p>

                                <p class="text-sm font-medium text-slate-700">
                                    {{ $laporan->judul }}
                                </p>

                            </div>


                            <!-- KEGIATAN -->

                            <div class="rounded-xl border border-slate-200 p-3">

                                <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    <i class="fa-solid fa-list-check mr-2"></i>
                                    Penjelasan
                                </p>

                                <div class="whitespace-pre-line text-sm leading-7 text-slate-600">
                                    {{ $laporan->kegiatan }}
                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- PANEL CATATAN PM --}}
                    <div id="panelCatatan" class="hidden p-4">

                    <!-- HEADER -->

                    <div class="px-4 py-4 border-b border-slate-200">

                        <div class="flex items-center justify-between gap-4">

                            <div class="flex items-center gap-3">

                                <div
                                    class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0">

                                    <i class="fa-regular fa-comment-dots"></i>

                                </div>

                                <div>

                                    <h3 class="text-sm font-bold text-slate-900">
                                        Catatan PM
                                    </h3>

                                    <p class="text-xs text-slate-500 mt-0.5">
                                        Catatan dan komentar PM untuk laporan siswa.
                                    </p>

                                </div>

                            </div>


                            <!-- TAMBAH CATATAN -->

                            @if (!$catatanPembimbing)
                            <button
                                type="button"
                                onclick="openAddCatatanModal()"
                                class="inline-flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition shadow-sm flex-shrink-0">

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

                    @php
                        $penggunaRiwayat = Auth::user();
                        $tinggiRiwayat = $penggunaRiwayat?->role === 'pembimbing' ? 'max-h-56' : 'max-h-96';
                    @endphp

                    <div class="p-4">

                        @if ($semuaCatatan->count() > 0)

                        <div>

                            <div class="flex items-center justify-between gap-3 mb-4">

                                <p class="text-sm font-semibold text-slate-700">
                                    Riwayat Catatan PM
                                </p>

                                <span
                                    class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 text-slate-500 text-xs font-semibold">

                                    {{ $semuaCatatan->count() }} Catatan

                                </span>

                            </div>


                            <div class="catatan-scroll space-y-4 overflow-y-auto pr-1 {{ $tinggiRiwayat }}">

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

                                                    {{ $catatan->pembimbing->name ?? 'PM' }}

                                                    @if ($catatan->pembimbing_id == Auth::id())

                                                    <span
                                                        class="ml-1 inline-flex items-center px-2 py-0.5 rounded-full bg-blue-100 text-blue-600 text-[10px] font-semibold">

                                                        Anda

                                                    </span>

                                                    @endif

                                                </p>

                                                <p class="text-[10px] text-slate-400">

                                                    {{ $catatan->updated_at->format('d/m/Y H:i') }}

                                                </p>

                                            </div>

                                        </div>


                                        <!-- AKSI CATATAN (milik sendiri atau super admin) -->

                                        @if (Auth::user()->isSuperAdmin() || $catatan->pembimbing_id == Auth::id())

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

                                                <input type="hidden" name="catatan_id" value="{{ $catatan->id }}">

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

                                    @if (Auth::user()->isSuperAdmin() || $catatan->pembimbing_id == Auth::id())

                                    <div class="catatan-edit hidden">

                                        <form
                                            method="POST"
                                            action="{{ route('pembimbing.laporan.catatan.update', $laporan) }}">

                                            @csrf

                                            @method('PUT')

                                            <input type="hidden" name="catatan_id" value="{{ $catatan->id }}">

                                            <textarea
                                                name="catatan"
                                                rows="4"
                                                class="w-full px-4 py-3 rounded-xl border border-blue-200 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none text-sm text-slate-700 resize-y transition"
                                                placeholder="Tulis catatan PM...">{{ $catatan->catatan }}</textarea>


                                            <div
                                                class="mt-3 flex items-center justify-end gap-2">

                                                <!-- BATAL -->

                                                <button
                                                    type="button"
                                                    onclick="cancelEditCatatan(this)"                                                    class="inline-flex items-center justify-center gap-2 px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-xs font-semibold transition">

                                                    <i class="fa-solid fa-xmark"></i>
                                                    Batal
                                                </button>


                                                <!-- SIMPAN -->

                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition shadow-sm">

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
                                Belum ada catatan PM
                            </p>

                            <p class="text-xs text-slate-400 mt-1">
                                Tambahkan catatan untuk memberikan komentar kepada tester.
                            </p>

                        </div>

                        @endif

                    </div>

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
                            class="px-4 py-4 border-b border-slate-200">

                            <div class="flex items-center gap-3">

                                <div
                                    class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">

                                    <i class="fa-regular fa-comment-dots"></i>

                                </div>

                                <div>

                                    <h3 class="text-base font-bold text-slate-900">
                                        Tambah Catatan
                                    </h3>

                                    <p class="text-xs text-slate-500 mt-0.5">
                                        Berikan catatan untuk laporan siswa.
                                    </p>

                                </div>

                            </div>

                        </div>


                        <!-- FORM -->

                        <form
                            method="POST"
                            action="{{ route('pembimbing.laporan.catatan.update', $laporan) }}"
                            class="p-4">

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
                                placeholder="Tulis catatan atau komentar untuk tester..."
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

    <div class="flex justify-end mb-4">

        <a
            href="{{ route('pembimbing.laporan.index') }}"
            class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 hover:text-slate-800 text-xs font-semibold transition shadow-sm">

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

                                                Apakah Anda yakin ingin menghapus catatan ini?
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


        {{-- =====================================================
         JAVASCRIPT TAB (sama seperti halaman tester)
    ====================================================== --}}

        <script>
            function tampilkanTab(tab) {
                const panelInformasi = document.getElementById('panelInformasi');
                const panelCatatan = document.getElementById('panelCatatan');
                const tabInformasi = document.getElementById('tabInformasi');
                const tabCatatan = document.getElementById('tabCatatan');

                if (!panelInformasi || !panelCatatan || !tabInformasi || !tabCatatan) return;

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

            document.addEventListener('DOMContentLoaded', function() {
                @if ($errors->any())
                    // Validasi catatan gagal: langsung buka tab catatan.
                    tampilkanTab('catatan');
                @elseif (session('success'))
                    // Aksi tambah/ubah/hapus catatan: tampilkan hasilnya di tab catatan.
                    tampilkanTab('catatan');
                @endif
            });
        </script>


</body>

</html>
