<x-app-layout>

    <div class="min-h-screen bg-gray-100">

        <div class="flex">

            {{-- SIDEBAR --}}
            <aside class="w-64 min-h-screen bg-blue-950 text-white hidden md:block">

                <div class="p-6 border-b border-blue-800">

                    <div class="text-2xl font-bold">
                        🎓 PKL
                    </div>

                    <p class="text-sm text-blue-300 mt-1">
                        Sistem Informasi PKL
                    </p>

                </div>


                <nav class="p-4 space-y-2">

                    <a href="{{ route('siswa.dashboard') }}"
                       class="block px-4 py-3 rounded-lg bg-blue-600">
                        🏠 Dashboard
                    </a>

                    <a href="#"
                       class="block px-4 py-3 rounded-lg hover:bg-blue-900">
                        📄 Laporan Harian
                    </a>

                    <a href="#"
                       class="block px-4 py-3 rounded-lg hover:bg-blue-900">
                        🐞 Bug / Testing
                    </a>

                    <a href="#"
                       class="block px-4 py-3 rounded-lg hover:bg-blue-900">
                        💡 Saran Perbaikan
                    </a>

                    <a href="#"
                       class="block px-4 py-3 rounded-lg hover:bg-blue-900">
                        📚 Riwayat Laporan
                    </a>

                </nav>


                <div class="absolute bottom-0 w-64 p-4">

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button
                            type="submit"
                            class="w-full text-left px-4 py-3 rounded-lg hover:bg-red-600"
                        >
                            🚪 Keluar
                        </button>
                    </form>

                </div>

            </aside>


            {{-- CONTENT --}}
            <main class="flex-1">

                {{-- TOPBAR --}}
                <header class="bg-white border-b">

                    <div class="px-6 py-4 flex justify-between items-center">

                        <div>
                            <h1 class="text-xl font-semibold text-gray-800">
                                Dashboard Siswa
                            </h1>

                            <p class="text-sm text-gray-500">
                                Selamat datang kembali,
                                {{ auth()->user()->name }}.
                            </p>
                        </div>


                        <div class="flex items-center gap-3">

                            <div class="text-right hidden sm:block">
                                <p class="text-sm font-semibold text-gray-800">
                                    {{ auth()->user()->name }}
                                </p>

                                <p class="text-xs text-gray-500">
                                    Siswa
                                </p>
                            </div>

                            <div class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>

                        </div>

                    </div>

                </header>


                {{-- DASHBOARD --}}
                <div class="p-6">

                    {{-- WELCOME --}}
                    <div class="mb-6">

                        <h2 class="text-2xl font-bold text-gray-800">
                            Selamat datang, {{ auth()->user()->name }} 👋
                        </h2>

                        <p class="text-gray-500 mt-1">
                            Pantau semua aktivitas dan laporan PKL kamu.
                        </p>

                    </div>


                    {{-- STATISTICS --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">

                        <div class="bg-white rounded-xl shadow-sm p-5">
                            <p class="text-sm text-gray-500">
                                Total Laporan
                            </p>

                            <p class="text-3xl font-bold text-blue-600 mt-2">
                                5
                            </p>
                        </div>


                        <div class="bg-white rounded-xl shadow-sm p-5">
                            <p class="text-sm text-gray-500">
                                Disetujui
                            </p>

                            <p class="text-3xl font-bold text-green-600 mt-2">
                                3
                            </p>
                        </div>


                        <div class="bg-white rounded-xl shadow-sm p-5">
                            <p class="text-sm text-gray-500">
                                Revisi
                            </p>

                            <p class="text-3xl font-bold text-yellow-500 mt-2">
                                1
                            </p>
                        </div>


                        <div class="bg-white rounded-xl shadow-sm p-5">
                            <p class="text-sm text-gray-500">
                                Menunggu
                            </p>

                            <p class="text-3xl font-bold text-red-500 mt-2">
                                1
                            </p>
                        </div>

                    </div>


                    {{-- LAPORAN TERBARU + AKSI CEPAT --}}
                    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                        {{-- LAPORAN TERBARU --}}
                        <div class="xl:col-span-2 bg-white rounded-xl shadow-sm p-6">

                            <div class="flex justify-between items-center mb-4">

                                <h3 class="text-lg font-semibold text-gray-800">
                                    Laporan Terbaru
                                </h3>

                                <a href="#"
                                   class="text-sm text-blue-600">
                                    Lihat semua
                                </a>

                            </div>


                            <div class="overflow-x-auto">

                                <table class="w-full text-sm">

                                    <thead>
                                        <tr class="border-b">

                                            <th class="text-left py-3">
                                                No
                                            </th>

                                            <th class="text-left py-3">
                                                Judul Laporan
                                            </th>

                                            <th class="text-left py-3">
                                                Tanggal
                                            </th>

                                            <th class="text-left py-3">
                                                Status
                                            </th>

                                        </tr>
                                    </thead>


                                    <tbody>

                                        <tr class="border-b">
                                            <td class="py-3">1</td>
                                            <td>Input Data Barang</td>
                                            <td>24 Sep 2026</td>
                                            <td>
                                                <span class="px-3 py-1 text-xs bg-green-100 text-green-700 rounded-full">
                                                    Disetujui
                                                </span>
                                            </td>
                                        </tr>

                                        <tr class="border-b">
                                            <td class="py-3">2</td>
                                            <td>Bug pada modul login</td>
                                            <td>23 Sep 2026</td>
                                            <td>
                                                <span class="px-3 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full">
                                                    Revisi
                                                </span>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td class="py-3">3</td>
                                            <td>Saran fitur notifikasi</td>
                                            <td>22 Sep 2026</td>
                                            <td>
                                                <span class="px-3 py-1 text-xs bg-red-100 text-red-700 rounded-full">
                                                    Menunggu
                                                </span>
                                            </td>
                                        </tr>

                                    </tbody>

                                </table>

                            </div>

                        </div>


                        {{-- AKSI CEPAT --}}
                        <div class="bg-white rounded-xl shadow-sm p-6">

                            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                                Aksi Cepat
                            </h3>


                            <div class="space-y-3">

                                <a href="#"
                                   class="block bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-lg text-sm">
                                    + Buat Laporan Harian
                                </a>

                                <a href="#"
                                   class="block border border-gray-200 hover:bg-gray-50 px-4 py-3 rounded-lg text-sm">
                                    🐞 Laporkan Bug
                                </a>

                                <a href="#"
                                   class="block border border-gray-200 hover:bg-gray-50 px-4 py-3 rounded-lg text-sm">
                                    💡 Kirim Saran Perbaikan
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </main>

        </div>

    </div>

</x-app-layout>