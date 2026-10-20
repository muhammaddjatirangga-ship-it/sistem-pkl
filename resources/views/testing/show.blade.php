<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Bug / Request | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800">

    <div class="min-h-screen flex">

{{-- SIDEBAR --}}
<aside
    class="hidden lg:flex w-56 bg-gradient-to-b from-[#0b1f3a] via-[#0d2547] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">

    {{-- LOGO --}}
    <div class="h-14 flex items-center px-3 border-b border-white/10">
        <div class="w-8 h-8 rounded-lg bg-white flex items-center justify-center mr-2 p-1 flex-shrink-0">
            <img src="{{ asset('images/logo pt miu.png') }}"
                alt="Logo PT Mitra Inovasi Unggul"
                class="w-full h-full object-contain">
        </div>

        <div class="min-w-0">
            <h1 class="font-bold text-xs leading-tight truncate">
                PT Mitra Inovasi Unggul
            </h1>
            <p class="text-[10px] text-blue-300">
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
            class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-xs text-slate-300 hover:bg-white/10 hover:text-white transition">

            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 12l9-9 9 9M5 10v10h14V10M9 20v-6h6v6" />
            </svg>

            Dashboard
        </a>

        {{-- LAPORAN HARIAN --}}
        <a href="{{ route('siswa.laporan') }}"
            class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-xs text-slate-300 hover:bg-white/10 hover:text-white transition">

            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round"
                    d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                <path stroke-linecap="round"
                    d="M9 8h6M9 12h6M9 16h4" />
            </svg>

            Laporan Harian
        </a>

        {{-- BUG / TESTING AKTIF --}}
        <a href="{{ route('siswa.testing.index') }}"
            class="relative flex items-center gap-2.5 px-2.5 py-2 rounded-lg bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md">

            <span class="absolute left-0 top-1/2 -translate-y-1/2 w-0.5 h-5 bg-white rounded-r-full"></span>

            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M8 8l-2 2 2 2m8-4l2 2-2 2M10 6h4M10 18h4" />
                <circle cx="12" cy="12" r="4" />
            </svg>

            <span class="font-medium">Bug / Request</span>
        </a>

    </nav>

    {{-- PROFIL --}}
    <div class="p-2.5 border-t border-white/10">
        @auth
            <div class="flex items-center gap-2 px-2 py-2 rounded-lg bg-white/5">

                <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center font-bold text-xs shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="min-w-0">
                    <p class="text-xs font-semibold truncate">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-[10px] text-slate-400 truncate">
                        Tester • {{ auth()->user()->kelompok }}
                    </p>
                </div>

            </div>
        @endauth
    </div>

    {{-- LOGOUT --}}
    <form method="POST" action="{{ route('logout') }}" class="px-2.5 pb-3">
        @csrf

        <button type="submit"
            class="w-full flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-xs text-slate-300 hover:bg-red-500/10 hover:text-red-400 transition">

            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M10 17l5-5-5-5" />
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M15 12H3" />
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M13 5V4a1 1 0 011-1h5a2 2 0 012 2v14a2 2 0 01-1-1v-1" />
            </svg>

            <span>Keluar</span>
        </button>
    </form>

</aside>

       {{-- MAIN --}}
<main class="flex-1 lg:ml-56 min-w-0">

    {{-- HEADER --}}
    <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">
        <div class="h-12 px-4 sm:px-5 flex items-center justify-between">
            <div class="min-w-0">
                <p class="text-[9px] sm:text-[10px] text-slate-500">
                    Sistem Informasi PKL / Bug / Request
                </p>

                <h2 class="text-sm sm:text-base font-bold text-slate-800">
                    Detail Bug / Request
                </h2>
            </div>

            <div class="hidden sm:flex items-center gap-2.5 shrink-0">
                <div class="text-right">
                    <p class="text-xs font-semibold text-slate-800">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="text-[10px] text-slate-500">
                        Tester
                    </p>
                </div>

                <div class="w-7 h-7 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-xs">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </div>
    </header>

            {{-- CONTENT --}}
            <section class="p-5 sm:p-8">
                <div class="max-w-5xl mx-auto">

                    {{-- DETAIL TESTING --}}
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                        {{-- JUDUL --}}
                        <div class="px-6 py-5 border-b border-slate-200">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                                <div>
                                    <h1 class="text-xl font-bold text-slate-900">
                                        {{ $testing->modul }}
                                    </h1>

                                    <p class="text-sm text-slate-500 mt-1">
                                        {{ $testing->testingCompany->nama_pt ?? '-' }}
                                    </p>
                                </div>

                            </div>
                        </div>

                        {{-- INFORMASI TESTING --}}
                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                            {{-- MODUL --}}
                            <div>
                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    Modul
                                </p>

                                <p class="mt-1 font-medium text-slate-800">
                                    {{ $testing->modul ?: '-' }}
                                </p>
                            </div>

                            {{-- FEATURE --}}
                            <div>
                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    Feature
                                </p>

                                <p class="mt-1 font-medium text-slate-800">
                                    {{ $testing->feature ?: '-' }}
                                </p>
                            </div>

                            {{-- LEVEL --}}
                            <div>
                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    Level
                                </p>

                                @php
                                    $level = $testing->level;
                                    $levelClass = match ($level) {
                                        'Low' => 'bg-emerald-100 text-emerald-700',
                                        'Medium' => 'bg-amber-100 text-amber-700',
                                        'High' => 'bg-orange-100 text-orange-700',
                                        'Critical' => 'bg-red-100 text-red-700',
                                        default => 'bg-slate-100 text-slate-700',
                                    };
                                @endphp

                                <div class="mt-2">
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold {{ $levelClass }}">
                                        {{ $level ?: '-' }}
                                    </span>
                                </div>
                            </div>

                            {{-- PRIORITY --}}
                            <div>
                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    Priority
                                </p>

                                @php
                                    $priority = $testing->priority;
                                    $priorityClass = match ($priority) {
                                        'Low' => 'bg-slate-100 text-slate-700',
                                        'Medium' => 'bg-blue-100 text-blue-700',
                                        'High' => 'bg-orange-100 text-orange-700',
                                        default => 'bg-slate-100 text-slate-700',
                                    };
                                @endphp

                                <div class="mt-2">
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold {{ $priorityClass }}">
                                        {{ $priority ?: '-' }}
                                    </span>
                                </div>
                            </div>

                            {{-- TESTER NAME --}}
                            <div>
                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    Tester Name
                                </p>

                                <p class="mt-1 font-medium text-slate-800">
                                    {{ $testing->tester_name ?: ($testing->user->name ?? '-') }}
                                </p>
                            </div>

                            {{-- DATE FOUND --}}
                            <div>
                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    Date Found
                                </p>

                                <p class="mt-1 font-medium text-slate-800">
                                    @if ($testing->date_found)
                                        {{ \Illuminate\Support\Carbon::parse($testing->date_found)->format('d-m-Y') }}
                                    @else
                                        -
                                    @endif
                                </p>
                            </div>

                        </div>

                        {{-- PENJELASAN --}}
                        <div class="px-6 pb-6">
                            <p class="text-xs font-semibold uppercase text-slate-400">
                                Penjelasan Temuan / Saran
                            </p>

                            <div class="mt-2 p-4 rounded-xl bg-slate-50 border border-slate-200 text-sm leading-relaxed whitespace-pre-line break-words">{{ $testing->laporan_testing ?: '-' }}</div>
                        </div>

                        {{-- BUKTI --}}
                        @if ($testing->bukti)
                            @php
                                $buktiUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($testing->bukti);
                                $extension = strtolower(pathinfo($testing->bukti, PATHINFO_EXTENSION));
                            @endphp

                            <div class="px-6 pb-6">
                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    Bukti Screenshot / Video
                                </p>

                                @if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif']))
                                    {{-- BUKTI GAMBAR --}}
                                    <div class="mt-3">
                                        <a href="{{ $buktiUrl }}" target="_blank" rel="noopener noreferrer">
                                            <img src="{{ $buktiUrl }}"
                                                alt="Bukti Testing"
                                                class="max-w-full max-h-96 rounded-xl border border-slate-200 object-contain"
                                                onerror="this.style.display='none'">
                                        </a>
                                    </div>
                                @elseif (in_array($extension, ['mp4', 'webm', 'mov']))
                                    {{-- BUKTI VIDEO --}}
                                    <video controls preload="metadata"
                                        class="mt-3 w-full max-w-2xl max-h-96 rounded-xl bg-black">

                                        <source src="{{ $buktiUrl }}">

                                        Browser tidak mendukung video ini.
                                    </video>
                                @else
                                    {{-- FILE LAIN --}}
                                    <a href="{{ $buktiUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="mt-3 inline-flex px-4 py-2 rounded-xl bg-blue-50 text-blue-700 text-sm font-semibold hover:bg-blue-100">

                                        Buka File Bukti
                                    </a>
                                @endif
                            </div>
                        @else
                            <div class="px-6 pb-6">
                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    Bukti Screenshot / Video
                                </p>

                                <p class="mt-2 text-sm text-slate-400">
                                    Belum ada bukti yang diunggah.
                                </p>
                            </div>
                        @endif

                        {{-- ACTION --}}
                        <div class="px-6 py-5 bg-slate-50 border-t border-slate-200 flex flex-wrap gap-3">

                            <a href="{{ route('siswa.testing.edit', $testing->id) }}"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition">

                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 20h9" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16.5 3.5a2.12 2.12 0 013 3L8 18l-4 1 1-4L16.5 3.5z" />
                                </svg>

                                Edit Testing
                            </a>

                            @if ($testing->order)
                                <a href="{{ route('siswa.orders.show', $testing->order) }}"
                                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">

                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z" />
                                    </svg>

                                    Lihat Order &amp; Forum
                                </a>
                            @endif

                        </div>

                    </div>

                    {{-- CATATAN PEMBIMBING --}}
                    <div id="catatan-section"
                        class="mt-6 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                        {{-- HEADER CATATAN --}}
                        <div class="px-6 py-5 border-b border-slate-200">
                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 10h8M8 14h5M6 19l-3 2 1-4a8 8 0 1114-4.9" />
                                    </svg>
                                </div>

                                <div>
                                    <h3 class="text-lg font-bold text-slate-900">
                                        Catatan PM
                                    </h3>

                                    <p class="text-sm text-slate-500 mt-1">
                                        Catatan atau arahan yang diberikan pembimbing untuk testing ini.
                                    </p>
                                </div>

                            </div>
                        </div>

                        {{-- ISI CATATAN --}}
                        <div class="p-6">

                            @if ($testing->comments && $testing->comments->count() > 0)

                                <div class="space-y-4">

                                    @foreach ($testing->comments as $comment)
                                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">

                                            <div class="flex items-start justify-between gap-4">
                                                <div class="flex items-center gap-3">

                                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-blue-700 text-white flex items-center justify-center font-bold shrink-0">
                                                        {{ strtoupper(substr($comment->user->name ?? 'P', 0, 1)) }}
                                                    </div>

                                                    <div>
                                                        <p class="font-semibold text-slate-800">
                                                            {{ $comment->user->name ?? 'PM' }}
                                                        </p>

                                                        <p class="text-xs text-slate-400">
                                                            PM

                                                            @if ($comment->created_at)
                                                                • {{ $comment->created_at->format('d M Y, H:i') }}
                                                            @endif
                                                        </p>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="mt-4">
                                                <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line break-words">{{ $comment->catatan }}</p>
                                            </div>

                                        </div>
                                    @endforeach

                                </div>

                            @else
                                {{-- BELUM ADA CATATAN --}}
                                <div class="py-10 text-center">

                                    <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M8 10h8M8 14h5M6 19l-3 2 1-4a8 8 0 1114-4.9" />
                                        </svg>
                                    </div>

                                    <h4 class="mt-4 font-semibold text-slate-700">
                                        Belum ada catatan pembimbing
                                    </h4>

                                    <p class="text-sm text-slate-400 mt-1">
                                        PM belum memberikan catatan untuk testing ini.
                                    </p>

                                </div>
                            @endif

                        </div>

                    </div>

                    {{-- KEMBALI --}}
                    <div class="mt-6">

                        <a href="{{ route('siswa.testing.index', ['company' => $testing->testing_company_id]) }}"
                            class="inline-flex items-center gap-2 px-5 py-3 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 transition">

                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 19l-7-7 7-7" />
                            </svg>

                            Kembali ke Testing
                        </a>

                    </div>

                </div>
            </section>

        </main>

    </div>

</body>

</html>
