<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buat Laporan | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800">

<div class="min-h-screen py-8 px-4 sm:px-6 lg:px-8">

    <div class="w-full max-w-4xl mx-auto">

        {{-- HEADER --}}
        <div class="mb-6">

            <a
                href="{{ route('siswa.laporan') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-blue-600 transition"
            >
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-4 h-4"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M15 19l-7-7 7-7"/>

                </svg>

                Kembali ke Laporan
            </a>


            <div class="mt-5">

                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-semibold">

                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>

                    Aktivitas PKL

                </div>


                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-3">
                    Buat Laporan Harian
                </h1>

                <p class="text-sm text-slate-500 mt-1">
                    Catat kegiatan PKL yang kamu lakukan hari ini.
                </p>

            </div>

        </div>


        {{-- FORM CARD --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            {{-- FORM HEADER --}}
            <div class="px-6 sm:px-8 py-5 border-b border-slate-200 bg-slate-50/70">

                <div class="flex items-center gap-3">

                    <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.8">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"/>

                            <path stroke-linecap="round"
                                  d="M9 8h6M9 12h6M9 16h4"/>

                        </svg>

                    </div>


                    <div>

                        <h2 class="text-base font-bold text-slate-900">
                            Informasi Laporan
                        </h2>

                        <p class="text-xs text-slate-500 mt-0.5">
                            Isi data laporan sesuai kegiatan PKL kamu.
                        </p>

                    </div>

                </div>

            </div>


            {{-- FORM --}}
            <form
                action="{{ route('siswa.laporan.store') }}"
                method="POST"
                class="p-6 sm:p-8"
            >

                @csrf


                <div class="space-y-6">


                    {{-- TANGGAL --}}
                    <div>

                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Tanggal
                            <span class="text-red-500">*</span>
                        </label>

                        <div class="relative">

                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-5 h-5"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.8">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>

                                </svg>

                            </div>


                            <input
                                type="date"
                                name="tanggal"
                                value="{{ old('tanggal', date('Y-m-d')) }}"
                                class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-700 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 outline-none transition"
                                required
                            >

                        </div>


                        @error('tanggal')

                            <p class="flex items-center gap-1 text-xs text-red-500 mt-2">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-4 h-4"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="2">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M12 9v3m0 4h.01M10.3 4.5L2.9 17a2 2 0 001.7 3h14.8a2 2 0 001.7-3L13.7 4.5a2 2 0 00-3.4 0z"/>

                                </svg>

                                {{ $message }}

                            </p>

                        @enderror

                    </div>


                    {{-- JUDUL --}}
                    <div>

                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Judul Laporan
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            name="judul"
                            value="{{ old('judul') }}"
                            placeholder="Contoh: QC Website PT TSI"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-700 placeholder:text-slate-400 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 outline-none transition"
                            required
                        >


                        <p class="text-xs text-slate-400 mt-2">
                            Gunakan judul yang singkat dan sesuai dengan kegiatan.
                        </p>


                        @error('judul')

                            <p class="text-xs text-red-500 mt-1">
                                {{ $message }}
                            </p>

                        @enderror

                    </div>


                    {{-- KEGIATAN --}}
                    <div>

                        <div class="flex items-center justify-between mb-2">

                            <label class="block text-sm font-semibold text-slate-700">
                                Kegiatan
                                <span class="text-red-500">*</span>
                            </label>

                            <span class="text-xs text-slate-400">
                                Wajib diisi
                            </span>

                        </div>


                        <textarea
                            name="kegiatan"
                            rows="9"
                            placeholder="Jelaskan kegiatan PKL yang kamu lakukan hari ini secara singkat dan jelas..."
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-700 placeholder:text-slate-400 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 outline-none transition resize-y min-h-[180px]"
                            required
                        >{{ old('kegiatan') }}</textarea>


                        <div class="flex items-center justify-between mt-2">

                            <p class="text-xs text-slate-400">
                                Jelaskan pekerjaan, tugas, atau aktivitas yang dilakukan.
                            </p>

                            <span id="charCount" class="text-xs text-slate-400">
                                0 karakter
                            </span>

                        </div>


                        @error('kegiatan')

                            <p class="text-xs text-red-500 mt-1">
                                {{ $message }}
                            </p>

                        @enderror

                    </div>


                    {{-- STATUS INFO --}}
                    <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">

                        <div class="flex items-start gap-3">

                            <div class="flex-shrink-0 w-9 h-9 rounded-lg bg-white text-blue-600 border border-blue-100 flex items-center justify-center">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-5 h-5"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.8">

                                    <circle cx="12"
                                            cy="12"
                                            r="9"/>

                                    <path stroke-linecap="round"
                                          d="M12 11v5"/>

                                    <path stroke-linecap="round"
                                          d="M12 8h.01"/>

                                </svg>

                            </div>


                            <div>

                                <p class="text-sm font-semibold text-blue-800">
                                    Status laporan
                                </p>

                                <p class="text-xs text-blue-600 mt-1 leading-relaxed">
                                    Setelah laporan disimpan, status awal akan menjadi
                                    <span class="font-semibold">
                                        Menunggu
                                    </span>
                                    dan laporan dapat direview oleh pembimbing.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- BUTTON --}}
                <div class="flex flex-col-reverse sm:flex-row gap-3 mt-8 pt-6 border-t border-slate-100">

                    <a
                        href="{{ route('siswa.laporan') }}"
                        class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-slate-200 bg-white text-slate-600 text-sm font-semibold hover:bg-slate-50 hover:border-slate-300 transition"
                    >

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-4 h-4"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.8">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M6 18L18 6M6 6l12 12"/>

                        </svg>

                        Batal

                    </a>


                    <button
                        type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 shadow-lg shadow-blue-600/20 hover:-translate-y-0.5 transition-all duration-200"
                    >

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.8">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M5 12l4 4L19 7"/>

                        </svg>

                        Simpan Laporan

                    </button>

                </div>

            </form>

        </div>


        {{-- FOOTER --}}
        <div class="mt-6 text-center">

            <p class="text-xs text-slate-400">
                Sistem Informasi Laporan PKL • 2026
            </p>

        </div>

    </div>

</div>


{{-- CHARACTER COUNTER --}}
<script>
    const kegiatan = document.querySelector('textarea[name="kegiatan"]');
    const charCount = document.getElementById('charCount');

    function updateCharCount() {
        const total = kegiatan.value.length;

        charCount.textContent = total + ' karakter';
    }

    kegiatan.addEventListener('input', updateCharCount);

    updateCharCount();
</script>

</body>
</html>