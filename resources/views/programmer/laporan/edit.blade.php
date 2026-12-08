@extends('layouts.workflow')

@section('title', 'Edit Laporan Harian')

@php $active = 'laporan'; @endphp

@section('content')

    <div class="mb-4">

        <a href="{{ route('programmer.laporan.index') }}"
            class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-blue-600 transition">

            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>

            Kembali ke Laporan

        </a>

        <div class="mt-3">

            <div
                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-semibold">
                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                Aktivitas Harian
            </div>

            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 mt-3">
                Edit Laporan Harian
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Perbarui tanggal dan detail kegiatan yang sudah kamu catat.
            </p>

        </div>

    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="px-6 sm:px-8 py-5 border-b border-slate-200 bg-slate-50/70">

            <div class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M11 4H5a2 2 0 00-2 2v13a2 2 0 002 2h13a2 2 0 002-2v-6" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17.5 2.5a2.12 2.12 0 013 3L12 14l-4 1 1-4 8.5-8.5z" />
                    </svg>
                </div>

                <div>

                    <h2 class="text-base font-bold text-slate-900">
                        Informasi Laporan
                    </h2>

                    <p class="text-xs text-slate-500 mt-0.5">
                        Ubah data laporan sesuai kegiatan yang kamu kerjakan.
                    </p>

                </div>

            </div>

        </div>

        <form action="{{ route('programmer.laporan.update', $laporan) }}" method="POST" class="p-6 sm:p-8">

            @csrf
            @method('PUT')

            <div class="space-y-6">

                {{-- TANGGAL --}}
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Tanggal
                        <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">

                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
                            </svg>
                        </div>

                        <input type="date" name="tanggal"
                            value="{{ old('tanggal', $laporan->tanggal?->format('Y-m-d')) }}"
                            class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-700 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 outline-none transition"
                            required>

                    </div>

                    @error('tanggal')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror

                </div>

                {{-- JUDUL --}}
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Judul Laporan
                        <span class="text-red-500">*</span>
                    </label>

                    <input type="text" name="judul" value="{{ old('judul', $laporan->judul) }}"
                        placeholder="Contoh: Perbaikan modul invoice"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-700 placeholder:text-slate-400 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 outline-none transition"
                        required>

                    <p class="text-xs text-slate-400 mt-2">
                        Gunakan judul yang singkat dan sesuai dengan kegiatan.
                    </p>

                    @error('judul')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror

                </div>

                {{-- KEGIATAN --}}
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Kegiatan
                        <span class="text-red-500">*</span>
                    </label>

                    <textarea name="kegiatan" rows="9" placeholder="Jelaskan kegiatan yang kamu lakukan hari ini secara singkat dan jelas..."
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-700 placeholder:text-slate-400 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 outline-none transition resize-y min-h-[180px]"
                        required>{{ old('kegiatan', $laporan->kegiatan) }}</textarea>

                    <div class="flex items-center justify-between mt-2">

                        <p class="text-xs text-slate-400">
                            Jelaskan pekerjaan, tugas, atau aktivitas yang dilakukan.
                        </p>

                        <span id="charCount" class="text-xs text-slate-400">0 karakter</span>

                    </div>

                    @error('kegiatan')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror

                </div>

            </div>

            {{-- BUTTON --}}
            <div class="flex flex-col-reverse sm:flex-row gap-3 mt-8 pt-6 border-t border-slate-100">

                <a href="{{ route('programmer.laporan.index') }}"
                    class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-slate-200 bg-white text-slate-600 text-sm font-semibold hover:bg-slate-50 hover:border-slate-300 transition">

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>

                    Batal

                </a>

                <button type="submit"
                    class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 shadow-lg shadow-blue-600/20 hover:-translate-y-0.5 transition-all duration-200">

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12l4 4L19 7" />
                    </svg>

                    Simpan Perubahan

                </button>

            </div>

        </form>

    </div>

    {{-- CHARACTER COUNTER --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const kegiatan = document.querySelector('textarea[name="kegiatan"]');
            const charCount = document.getElementById('charCount');

            if (!kegiatan || !charCount) return;

            function updateCharCount() {
                charCount.textContent = kegiatan.value.length + ' karakter';
            }

            kegiatan.addEventListener('input', updateCharCount);

            updateCharCount();
        });
    </script>

@endsection
