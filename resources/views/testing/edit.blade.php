<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Laporan Tester</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100">

    <div class="min-h-screen">

        {{-- SIDEBAR --}}
        @include('partials/sidebar')

        {{-- KONTEN UTAMA --}}
        <main class="flex-1 min-w-0 lg:ml-60 min-h-screen">

            {{-- TOPBAR --}}
            <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">
                <div class="h-12 px-4 sm:px-5 flex items-center justify-between">

                    <div class="min-w-0">
                        <p class="text-[9px] sm:text-[10px] text-slate-500 leading-tight">
                            MIU Order App
                        </p>

                        <h2 class="text-sm sm:text-base font-semibold text-slate-800 leading-tight mt-0.5">
                            Edit Laporan Tester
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

            {{-- CONTENT --}}
            <div class="max-w-6xl mx-auto px-6 py-8">

                @if ($errors->any())
                    <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4">
                        <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

                    <form action="{{ route('siswa.testing.update', $testing) }}" method="POST"
                        enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        {{-- PERUSAHAAN --}}
                        <div class="mb-6">
                            <label for="testing_company_id" class="block text-sm font-semibold text-slate-700 mb-2">
                                Perusahaan <span class="text-red-500">*</span>
                            </label>

                            <select name="testing_company_id" id="testing_company_id" required
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}"
                                        {{ old('testing_company_id', $testing->testing_company_id) == $company->id ? 'selected' : '' }}>
                                        {{ $company->singkatan }} - {{ $company->nama_pt }}
                                    </option>
                                @endforeach
                            </select>

                            @error('testing_company_id')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- MODUL DAN FEATURE --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                            <div>
                                <label for="modul" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Modul <span class="text-red-500">*</span>
                                </label>

                                <input type="text" id="modul" name="modul"
                                    value="{{ old('modul', $testing->modul) }}" required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                                @error('modul')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="feature" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Feature <span class="text-red-500">*</span>
                                </label>

                                <select id="feature" name="feature" required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                                    @foreach ($features as $feature)
                                        <option value="{{ $feature }}"
                                            {{ old('feature', $testing->feature) === $feature ? 'selected' : '' }}>
                                            {{ $feature }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('feature')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>



                        {{-- LEVEL DAN PRIORITY --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">


                            {{-- LEVEL --}}
                            <div>
                                <label for="level" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Level <span class="text-red-500">*</span>
                                </label>

                                <select id="level" name="level" required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                                    @foreach (['Level 1', 'Level 2', 'Level 3', 'Level 4', 'Level 5'] as $level)
                                        <option value="{{ $level }}"
                                            {{ old('level', $testing->level) === $level ? 'selected' : '' }}>
                                            {{ $level }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('level')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>


                            {{-- PRIORITY --}}
                            <div>
                                <label for="priority" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Priority <span class="text-red-500">*</span>
                                </label>

                                <select id="priority" name="priority" required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                                    @foreach (['Low', 'Medium', 'High'] as $priority)
                                        <option value="{{ $priority }}"
                                            {{ old('priority', $testing->priority) === $priority ? 'selected' : '' }}>
                                            {{ $priority }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('priority')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>


                        {{-- TESTER DAN TANGGAL OTOMATIS --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                            <div>
                                <label for="tester_name" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Nama Tester (terkunci)
                                </label>

                                <input type="text" id="tester_name" value="{{ $testing->tester_name }}" readonly
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 bg-slate-100 text-slate-600 cursor-not-allowed">

                                <p class="text-xs text-slate-500 mt-2">
                                    Nama tester mengikuti laporan yang tersimpan.
                                </p>
                            </div>

                            <div>
                                <label for="date_found" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Date Found
                                </label>

                                <input type="date" id="date_found"
                                    value="{{ $testing->date_found ? \Illuminate\Support\Carbon::parse($testing->date_found)->format('Y-m-d') : '' }}"
                                    readonly
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 bg-slate-100 text-slate-600 cursor-not-allowed">

                                <p class="text-xs text-slate-500 mt-2">
                                    Tanggal mengikuti tanggal laporan dibuat.
                                </p>
                            </div>

                        </div>

                        {{-- PENJELASAN --}}
                        <div class="mb-6">
                            <label for="laporan_testing" class="block text-sm font-semibold text-slate-700 mb-2">
                                Penjelasan <span class="text-red-500">*</span>
                            </label>

                            <textarea id="laporan_testing" name="laporan_testing" rows="6" required
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('laporan_testing', $testing->laporan_testing) }}</textarea>

                            @error('laporan_testing')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- BUKTI --}}
                        <div class="mb-8">
                            <label for="bukti" class="block text-sm font-semibold text-slate-700 mb-2">
                                Bukti
                            </label>

                            @if ($testing->bukti)
                                <div class="mb-3 text-sm text-slate-500">
                                    Bukti saat ini:
                                    <span class="font-medium text-slate-700">
                                        {{ basename($testing->bukti) }}
                                    </span>
                                </div>
                            @endif

                            <input type="file" id="bukti" name="bukti"
                                accept=".jpg,.jpeg,.png,.webp,.mp4,.mov,.webm"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 bg-white">

                            <p class="text-xs text-slate-500 mt-2">
                                Kosongkan jika tidak ingin mengganti bukti. Maksimal 20 MB.
                            </p>

                            @error('bukti')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- BUTTON --}}
                        <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-3">

                            <a href="{{ \App\Support\ListPagination::url('siswa.testing.index', ['company' => $testing->testing_company_id]) }}"
                                class="px-5 py-3 rounded-xl border border-slate-300 text-slate-700 text-center hover:bg-slate-50 transition">
                                Batal
                            </a>

                            <button type="submit"
                                class="px-5 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
                                Simpan Perubahan
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </main>

    </div>

    @include('components.notification-modal')
</body>

</html>
