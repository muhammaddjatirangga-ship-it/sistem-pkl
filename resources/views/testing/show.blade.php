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
@include('partials.sidebar', ['lebar' => 'w-56'])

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

                        {{-- BUKTI: dibuka lewat modal pratinjau, sama seperti di tabel --}}
                        @if ($testing->bukti)
                            <div class="px-6 pb-6">
                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    Bukti Screenshot / Video
                                </p>

                                <button type="button"
                                    data-evidence-url="{{ \App\Support\Evidence::url($testing->bukti) }}"
                                    data-evidence-title="Bukti Bug / Request {{ $testing->modul }}"
                                    data-evidence-notes="{{ json_encode(array_values(array_filter([
                                        [
                                            'label' => 'Penjelasan Temuan',
                                            'meta' => $testing->tester_name ?: 'Tester',
                                            'body' => $testing->laporan_testing,
                                        ],
                                    ], fn ($note) => filled($note['body'])))) }}"
                                    class="js-view-evidence mt-3 text-sm font-semibold text-blue-600 hover:text-blue-800">
                                    Lihat Bukti
                                </button>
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

    <x-evidence-modal />

</body>

</html>
