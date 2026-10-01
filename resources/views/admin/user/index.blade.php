<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola User | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800">

    <div class="min-h-screen flex">

        {{-- =====================================================
            SIDEBAR
        ====================================================== --}}

        <aside
            class="hidden lg:flex w-72 bg-gradient-to-b from-[#0b1f3a] via-[#0d2547] to-[#0b1f3a] text-white flex-col fixed inset-y-0 left-0 z-40">

            {{-- LOGO --}}
            <div class="h-20 flex items-center px-6 border-b border-white/10">

                <div
                    class="w-11 h-11 rounded-xl bg-white shadow-lg shadow-blue-900/30 flex items-center justify-center mr-3 p-1.5 flex-shrink-0">

                    <img
                        src="{{ asset('images/logo pt miu.png') }}"
                        alt="Logo PT"
                        class="w-full h-full object-contain">

                </div>

                <div class="min-w-0">

                    <h1 class="font-bold text-sm leading-tight tracking-tight truncate">
                        PT Mitra Inovasi Unggul
                    </h1>

                    <p class="text-xs text-blue-300">
                        Sistem Informasi PKL
                    </p>

                </div>

            </div>


            {{-- MENU --}}
            <nav class="flex-1 px-4 py-6 space-y-2">

                <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Menu Utama
                </p>


                {{-- DASHBOARD --}}
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-1 transition-all duration-200">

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

                    <span class="font-medium">
                        Dashboard
                    </span>

                </a>


                {{-- KELOLA USER --}}
                <a
                    href="{{ route('admin.user.index') }}"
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
                            stroke-linejoin="round"
                            d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2" />

                        <circle
                            cx="9"
                            cy="7"
                            r="4" />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />

                    </svg>

                    <span class="font-medium">
                        Kelola User
                    </span>

                </a>

            </nav>


            {{-- PROFILE / LOGOUT --}}
            <div class="p-4 border-t border-white/10">

                <div
                    class="flex items-center gap-3 px-3 py-3 mb-2 rounded-xl bg-white/5">

                    <div
                        class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center font-bold shadow-md shadow-blue-900/30">

                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                    </div>

                    <div class="min-w-0">

                        <p class="text-sm font-semibold truncate">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="text-xs text-slate-400">
                            Administrator
                        </p>

                    </div>

                </div>


                <form
                    method="POST"
                    action="{{ route('logout') }}">

                    @csrf

                    <button
                        type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-red-500/10 hover:text-red-400 transition">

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
                                d="M10 17l5-5-5-5" />

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M15 12H3" />

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M13 5V4a1 1 0 011-1h5a2 2 0 012 2v14a2 2 0 01-2 2h-5a1 1 0 01-1-1v-1" />

                        </svg>

                        <span>
                            Keluar
                        </span>

                    </button>

                </form>

            </div>

        </aside>


        {{-- =====================================================
            MAIN
        ====================================================== --}}

        <main class="flex-1 lg:ml-72">


            {{-- TOPBAR --}}
            <header
                class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">

                <div
                    class="h-20 px-5 sm:px-8 flex items-center justify-between">

                    <div>

                        <p class="text-xs sm:text-sm text-slate-500">
                            Sistem Informasi PKL
                        </p>

                        <h2 class="text-lg sm:text-xl font-bold text-slate-800">
                            Kelola User
                        </h2>

                    </div>


                    <div class="flex items-center gap-3">

                        <div class="hidden sm:block text-right">

                            <p class="text-sm font-semibold text-slate-800">
                                {{ auth()->user()->name }}
                            </p>

                            <p class="text-xs text-slate-500">
                                Administrator
                            </p>

                        </div>


                        <div
                            class="w-11 h-11 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/25">

                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                        </div>

                    </div>

                </div>

            </header>


            {{-- CONTENT --}}
            <section class="p-5 sm:p-8">


                {{-- SUCCESS --}}
                @if(session('success'))

                    <div
                        class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-700">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5 flex-shrink-0"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M5 13l4 4L19 7" />

                        </svg>

                        <span>
                            {{ session('success') }}
                        </span>

                    </div>

                @endif


                {{-- HEADER --}}
                <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <div>

                        <h3 class="text-2xl font-bold text-slate-900">
                            Daftar User
                        </h3>

                        <p class="text-sm text-slate-500 mt-1">
                            Kelola akun siswa, pembimbing, dan guru.
                        </p>

                    </div>


                    {{-- TAMBAH USER --}}
                    <a
                        href="{{ route('admin.user.create') }}"
                        class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white font-semibold shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">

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
                                d="M12 4v16M4 12h16" />

                        </svg>

                        Tambah User

                    </a>

                </div>


                {{-- TABLE --}}
                <div
                    class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

                    <div
                        class="px-6 py-5 border-b border-slate-200">

                        <h3 class="text-lg font-bold text-slate-900">
                            Semua User
                        </h3>

                        <p class="text-sm text-slate-500 mt-1">
                            Semua akun pengguna selain administrator.
                        </p>

                    </div>


                    <div class="overflow-x-auto">

                        <table class="w-full text-left">

                            <thead>

                                <tr
                                    class="bg-slate-50 text-slate-500 text-xs font-semibold uppercase tracking-wider">

                                    <th class="px-6 py-4">
                                        No
                                    </th>

                                    <th class="px-6 py-4">
                                        Nama
                                    </th>

                                    <th class="px-6 py-4">
                                        Username
                                    </th>

                                    <th class="px-6 py-4">
                                        Role
                                    </th>

                                    <th class="px-6 py-4">
                                        Kelompok
                                    </th>

                                    <th class="px-6 py-4 text-center">
                                        Aksi
                                    </th>

                                </tr>

                            </thead>


                            <tbody
                                class="divide-y divide-slate-100 text-sm text-slate-700">

                                @forelse($userList as $user)

                                    <tr class="hover:bg-slate-50 transition">


                                        {{-- NO --}}
                                        <td class="px-6 py-4 font-medium text-slate-500">
                                            {{ $loop->iteration }}
                                        </td>


                                        {{-- NAMA --}}
                                        <td class="px-6 py-4">

                                            <div class="flex items-center gap-3">

                                                <div
                                                    class="w-9 h-9 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold flex-shrink-0">

                                                    {{ strtoupper(substr($user->name, 0, 1)) }}

                                                </div>

                                                <span class="font-semibold text-slate-800">
                                                    {{ $user->name }}
                                                </span>

                                            </div>

                                        </td>


                                        {{-- USERNAME --}}
                                        <td class="px-6 py-4 text-slate-500">
                                            {{ $user->username }}
                                        </td>


                                        {{-- ROLE --}}
                                        <td class="px-6 py-4">

                                            @if($user->role === 'siswa')

                                                <span
                                                    class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                                    Siswa
                                                </span>

                                            @elseif($user->role === 'pembimbing')

                                                <span
                                                    class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">
                                                    Pembimbing
                                                </span>

                                            @elseif($user->role === 'guru')

                                                <span
                                                    class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-orange-100 text-orange-700">
                                                    Guru
                                                </span>

                                            @endif

                                        </td>


                                        {{-- KELOMPOK --}}
                                        <td class="px-6 py-4">

                                            @if($user->kelompok)

                                                <span
                                                    class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">

                                                    {{ $user->kelompok }}

                                                </span>

                                            @else

                                                <span class="text-slate-400">
                                                    -
                                                </span>

                                            @endif

                                        </td>


                                        {{-- AKSI --}}
                                        <td class="px-6 py-4">

                                            <div class="flex items-center justify-center gap-2">


                                                {{-- EDIT --}}
                                                <a
                                                    href="{{ route('admin.user.edit', $user) }}"
                                                    class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition"
                                                    title="Edit User">

                                                    <svg
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        class="w-4 h-4"
                                                        fill="none"
                                                        viewBox="0 0 24 24"
                                                        stroke="currentColor"
                                                        stroke-width="2">

                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5" />

                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />

                                                    </svg>

                                                </a>


                                                {{-- HAPUS --}}
                                                <form
                                                    method="POST"
                                                    action="{{ route('admin.user.destroy', $user) }}"
                                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus user ini?');">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition"
                                                        title="Hapus User">

                                                        <svg
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            class="w-4 h-4"
                                                            fill="none"
                                                            viewBox="0 0 24 24"
                                                            stroke="currentColor"
                                                            stroke-width="2">

                                                            <path
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-9 0h14" />

                                                        </svg>

                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td
                                            colspan="6"
                                            class="px-6 py-12 text-center">

                                            <div class="flex flex-col items-center justify-center">

                                                <div
                                                    class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400 mb-4">

                                                    <svg
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        class="w-7 h-7"
                                                        fill="none"
                                                        viewBox="0 0 24 24"
                                                        stroke="currentColor"
                                                        stroke-width="1.8">

                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2" />

                                                        <circle
                                                            cx="9"
                                                            cy="7"
                                                            r="4" />

                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            d="M22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />

                                                    </svg>

                                                </div>

                                                <p class="font-semibold text-slate-700">
                                                    Belum ada user
                                                </p>

                                                <p class="text-sm text-slate-400 mt-1">
                                                    Tambahkan user untuk mulai mengelola akun.
                                                </p>

                                            </div>

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>


                {{-- FOOTER --}}
                <div class="mt-8 text-center">

                    <p class="text-xs text-slate-400">
                        Sistem Informasi Laporan PKL • 2026
                    </p>

                </div>

            </section>

        </main>

    </div>

</body>

</html>