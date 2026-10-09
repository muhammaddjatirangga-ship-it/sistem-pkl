<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Bug / Testing | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        rel="stylesheet"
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

        <!-- SIDEBAR -->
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

            <nav class="flex-1 px-4 py-6 space-y-2">

                <p class="px-3 mb-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    Menu Utama
                </p>

                <a
                    href="{{ route('pembimbing.dashboard') }}"
                    class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-white/10 hover:text-white">

                    <i class="fa-solid fa-house w-5 text-center"></i>

                    <span>
                        Dashboard
                    </span>

                </a>

                <a
                    href="{{ route('pembimbing.laporan.index') }}"
                    class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-white/10 hover:text-white">

                    <i class="fa-regular fa-file-lines w-5 text-center"></i>

                    <span>
                        Laporan Harian
                    </span>

                </a>

                <a
                    href="{{ route('pembimbing.testing.index') }}"
                    class="relative flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg shadow-blue-900/30">

                    <span
                        class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-white rounded-r-full">
                    </span>

                    <i class="fa-solid fa-bug w-5 text-center"></i>

                    <span class="font-medium">
                        Bug / Testing
                    </span>

                </a>

                <a
                    href="#"
                    class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-white/10 hover:text-white">

                    <i class="fa-regular fa-lightbulb w-5 text-center"></i>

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

        <!-- MAIN -->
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
                            Detail Bug / Testing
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
                                Detail Bug / Testing
                            </h1>

                            <p class="text-sm sm:text-base text-blue-100/80 mt-2 max-w-2xl">
                                Lihat detail hasil testing siswa dan berikan catatan kepada siswa.
                            </p>

                        </div>

                    </div>

                </div>

                <!-- SUCCESS -->
                @if(session('success'))

                    <div
                        id="flash-success"
                        class="mb-6 flex items-start gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700">

                        <i class="fa-solid fa-circle-check mt-0.5"></i>

                        <div>

                            <p class="font-semibold">
                                Berhasil
                            </p>

                            <p class="text-sm">
                                {{ session('success') }}
                            </p>

                        </div>

                    </div>

                @endif

                <!-- ERROR -->
                @if($errors->any())

                    <div
                        class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700">

                        <div class="flex items-center gap-2 font-semibold mb-2">

                            <i class="fa-solid fa-circle-exclamation"></i>

                            Terjadi kesalahan

                        </div>

                        <ul class="list-disc ml-6 text-sm">

                            @foreach($errors->all() as $error)

                                <li>
                                    {{ $error }}
                                </li>

                            @endforeach

                        </ul>

                    </div>

                @endif

                <!-- DETAIL TESTING -->
                <div
                    class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden page-enter">

                    <!-- CARD HEADER -->
                    <div
                        class="px-6 py-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                        <div>

                            <p class="text-sm text-slate-500">
                                Modul
                            </p>

                            <h3 class="text-xl font-bold text-slate-900">
                                {{ $testing->modul }}
                            </h3>

                        </div>

                        @php
                            $statusClass = match ($testing->in_progress) {
                                'Open' => 'bg-blue-100 text-blue-700',
                                'In Progress' => 'bg-yellow-100 text-yellow-700',
                                'Fixed' => 'bg-green-100 text-green-700',
                                'Closed' => 'bg-gray-100 text-gray-700',
                                default => 'bg-gray-100 text-gray-700',
                            };
                        @endphp

                        <span
                            class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold {{ $statusClass }}">

                            {{ $testing->in_progress }}

                        </span>

                    </div>

                    <!-- DETAIL CONTENT -->
                    <div class="p-6">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <!-- PT -->
                            <div>

                                <p class="text-sm text-slate-500 mb-1">
                                    Perusahaan
                                </p>

                                <p class="font-semibold text-slate-900">
                                    {{ $testing->testingCompany->nama_pt ?? '-' }}
                                </p>

                            </div>

                            <!-- KELOMPOK -->
                            <div>

                                <p class="text-sm text-slate-500 mb-1">
                                    Kelompok
                                </p>

                                <p class="font-semibold text-slate-900">
                                    {{ $testing->user->kelompok ?? '-' }}
                                </p>

                            </div>

                            <!-- SISWA -->
                            <div>

                                <p class="text-sm text-slate-500 mb-1">
                                    Siswa
                                </p>

                                <p class="font-semibold text-slate-900">
                                    {{ $testing->user->name ?? '-' }}
                                </p>

                            </div>

                            <!-- FEATURE -->
                            <div>

                                <p class="text-sm text-slate-500 mb-1">
                                    Feature
                                </p>

                                <p class="font-semibold text-slate-900">
                                    {{ $testing->feature }}
                                </p>

                            </div>

                            <!-- SEVERITY -->
                            <div>

                                <p class="text-sm text-slate-500 mb-1">
                                    Severity
                                </p>

                                @php
                                    $severityClass = match ($testing->severity) {
                                        'Low' => 'bg-green-100 text-green-700',
                                        'Medium' => 'bg-yellow-100 text-yellow-700',
                                        'High' => 'bg-orange-100 text-orange-700',
                                        'Critical' => 'bg-red-100 text-red-700',
                                        default => 'bg-gray-100 text-gray-700',
                                    };
                                @endphp

                                <span
                                    class="inline-flex px-3 py-1 rounded-full text-sm font-semibold {{ $severityClass }}">

                                    {{ $testing->severity }}

                                </span>

                            </div>

                            <!-- PRIORITY -->
                            <div>

                                <p class="text-sm text-slate-500 mb-1">
                                    Priority
                                </p>

                                <span
                                    class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-purple-100 text-purple-700">

                                    {{ $testing->priority }}

                                </span>

                            </div>

                            <!-- TESTER -->
                            <div>

                                <p class="text-sm text-slate-500 mb-1">
                                    Tester
                                </p>

                                <p class="font-semibold text-slate-900">
                                    {{ $testing->tester_name }}
                                </p>

                            </div>

                            <!-- TANGGAL -->
                            <div>

                                <p class="text-sm text-slate-500 mb-1">
                                    Tanggal Ditemukan
                                </p>

                                <p class="font-semibold text-slate-900">

                                    @if($testing->date_found)

                                        {{ \Carbon\Carbon::parse($testing->date_found)->format('d M Y') }}

                                    @else

                                        -

                                    @endif

                                </p>

                            </div>

                        </div>

                        <!-- LAPORAN TESTING -->
                        <div class="mt-8">

                            <p class="text-sm font-semibold text-slate-700 mb-2">
                                Laporan Testing
                            </p>

                            <div
                                class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 whitespace-pre-line leading-relaxed">

                                {{ $testing->laporan_testing }}

                            </div>

                        </div>

                        <!-- BUKTI TESTING -->
                        @if($testing->bukti)

                            <div class="mt-8">

                                <p class="text-sm font-semibold text-slate-700 mb-3">
                                    Bukti Testing
                                </p>

                                @php
                                    $extension = strtolower(
                                        pathinfo($testing->bukti, PATHINFO_EXTENSION)
                                    );
                                @endphp

                                @if(in_array($extension, ['jpg', 'jpeg', 'png', 'webp']))

                                    <div
                                        class="rounded-xl overflow-hidden border border-slate-200 bg-slate-50">

                                        <img
                                            src="{{ asset('storage/' . $testing->bukti) }}"
                                            alt="Bukti Testing"
                                            class="max-w-full max-h-[500px] object-contain mx-auto">

                                    </div>

                                @elseif(in_array($extension, ['mp4', 'mov', 'webm']))

                                    <div
                                        class="rounded-xl overflow-hidden border border-slate-200 bg-black">

                                        <video
                                            controls
                                            class="w-full max-h-[500px]">

                                            <source
                                                src="{{ asset('storage/' . $testing->bukti) }}">

                                            Browser Anda tidak mendukung video.

                                        </video>

                                    </div>

                                @else

                                    <a
                                        href="{{ asset('storage/' . $testing->bukti) }}"
                                        target="_blank"
                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">

                                        <i class="fa-solid fa-file"></i>

                                        Lihat Bukti

                                    </a>

                                @endif

                            </div>

                        @endif

                    </div>

                </div>

                <!-- CATATAN PEMBIMBING -->
                <div
                    id="catatan-section"
                    class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mt-6 page-enter">

                    <!-- HEADER CATATAN -->
                    <div
                        class="px-6 py-5 border-b border-slate-200">

                        <div class="flex items-center gap-3">

                            <div
                                class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">

                                <i class="fa-regular fa-comment-dots"></i>

                            </div>

                            <div>

                                <h3 class="text-lg font-bold text-slate-900">
                                    Catatan Pembimbing
                                </h3>

                                <p class="text-sm text-slate-500 mt-1">
                                    Berikan komentar atau catatan untuk siswa.
                                </p>

                            </div>

                        </div>

                    </div>

                    <!-- FORM TAMBAH CATATAN -->
                    <div class="p-6">

                        <form
                            method="POST"
                            action="{{ route('pembimbing.testing.catatan.store', $testing) }}">

                            @csrf

                            @if(request('kelompok'))

                                <input
                                    type="hidden"
                                    name="kelompok"
                                    value="{{ request('kelompok') }}">

                            @endif

                            <div>

                                <label
                                    for="catatan"
                                    class="block text-sm font-medium text-slate-700 mb-2">

                                    Catatan

                                </label>

                                <textarea
                                    id="catatan"
                                    name="catatan"
                                    rows="5"
                                    placeholder="Tulis catatan atau komentar untuk siswa..."
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none text-sm text-slate-700 resize-y">{{ old('catatan') }}</textarea>

                                @error('catatan')

                                    <p class="mt-2 text-sm text-red-600">
                                        {{ $message }}
                                    </p>

                                @enderror

                            </div>

                            <div class="mt-4 flex justify-end">

                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">

                                    <i class="fa-solid fa-paper-plane"></i>

                                    Tambah Catatan

                                </button>

                            </div>

                        </form>

                    </div>

                    <!-- RIWAYAT CATATAN -->
                    @if($comments->count() > 0)

                        <div class="px-6 pb-6">

                            <div class="border-t border-slate-200 pt-6">

                                <div class="flex items-center gap-2 mb-4">

                                    <i class="fa-solid fa-clock-rotate-left text-blue-600"></i>

                                    <h4 class="text-sm font-bold text-slate-800">
                                        Riwayat Catatan
                                    </h4>

                                </div>

                                <div class="space-y-4">

                                    @foreach($comments as $comment)

                                        <div
                                            class="border border-slate-200 rounded-xl p-4 bg-slate-50">

                                            <div
                                                class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">

                                                <div class="flex items-start gap-3">

                                                    <div
                                                        class="w-9 h-9 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center flex-shrink-0 font-semibold">

                                                        {{ strtoupper(substr($comment->user->name ?? 'P', 0, 1)) }}

                                                    </div>

                                                    <div>

                                                        <p class="text-sm font-semibold text-slate-800">

                                                            {{ $comment->user->name ?? 'Pembimbing' }}

                                                        </p>

                                                        <p class="text-xs text-slate-400 mt-0.5">

                                                            {{ $comment->created_at?->format('d M Y, H:i') }}

                                                        </p>

                                                    </div>

                                                </div>

                                                @if(auth()->id() === $comment->user_id)

                                                    <div class="flex items-center gap-2">

                                                        <button
                                                            type="button"
                                                            onclick="toggleEditComment({{ $comment->id }})"
                                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white text-xs font-semibold transition">

                                                            <i class="fa-solid fa-pen"></i>

                                                            Edit

                                                        </button>

                                                        <form
                                                            method="POST"
                                                            action="{{ route('pembimbing.testing.catatan.destroy', [$testing, $comment]) }}"
                                                            onsubmit="return confirm('Hapus catatan ini?')">

                                                            @csrf
                                                            @method('DELETE')

                                                            @if(request('kelompok'))

                                                                <input
                                                                    type="hidden"
                                                                    name="kelompok"
                                                                    value="{{ request('kelompok') }}">

                                                            @endif

                                                            <button
                                                                type="submit"
                                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-600 hover:text-white text-xs font-semibold transition">

                                                                <i class="fa-solid fa-trash"></i>

                                                                Hapus

                                                            </button>

                                                        </form>

                                                    </div>

                                                @endif

                                            </div>

                                            <!-- ISI CATATAN -->
                                            <div
                                                id="comment-content-{{ $comment->id }}"
                                                class="mt-4 pl-12">

                                                <p
                                                    class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">

                                                    {{ $comment->catatan }}

                                                </p>

                                            </div>

                                            <!-- FORM EDIT -->
                                            @if(auth()->id() === $comment->user_id)

                                                <div
                                                    id="comment-edit-{{ $comment->id }}"
                                                    class="hidden mt-4 pl-12">

                                                    <form
                                                        method="POST"
                                                        action="{{ route('pembimbing.testing.catatan.update', [$testing, $comment]) }}">

                                                        @csrf
                                                        @method('PUT')

                                                        @if(request('kelompok'))

                                                            <input
                                                                type="hidden"
                                                                name="kelompok"
                                                                value="{{ request('kelompok') }}">

                                                        @endif

                                                        <textarea
                                                            name="catatan"
                                                            rows="4"
                                                            required
                                                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none text-sm text-slate-700 resize-y">{{ $comment->catatan }}</textarea>

                                                        <div class="flex justify-end gap-2 mt-3">

                                                            <button
                                                                type="button"
                                                                onclick="toggleEditComment({{ $comment->id }})"
                                                                class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 text-sm font-semibold transition">

                                                                Batal

                                                            </button>

                                                            <button
                                                                type="submit"
                                                                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 text-sm font-semibold transition">

                                                                <i class="fa-solid fa-check"></i>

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

                        </div>

                    @endif

                </div>

                <!-- BUTTON KEMBALI -->
                <div class="mt-6 flex justify-end">

                    <a
                        href="{{ route('pembimbing.testing.index', request()->query()) }}"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-sm font-semibold transition">

                        <i class="fa-solid fa-arrow-left"></i>

                        Kembali

                    </a>

                </div>

                <!-- FOOTER -->
                <div class="mt-8 text-center">

                    <p class="text-xs text-slate-400">
                        Sistem Informasi Laporan PKL • 2026
                    </p>

                </div>

            </section>

        </main>

    </div>

    <script>
        function toggleEditComment(id) {
            const content = document.getElementById('comment-content-' + id);
            const edit = document.getElementById('comment-edit-' + id);

            if (!content || !edit) {
                return;
            }

            content.classList.toggle('hidden');
            edit.classList.toggle('hidden');
        }
    </script>

</body>

</html>