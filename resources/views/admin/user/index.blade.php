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


            {{-- =================================================
                LOGO PT
            ================================================== --}}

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

                    <p class="text-xs text-blue-300">
                        Sistem Informasi PKL
                    </p>

                </div>

            </div>


            {{-- =================================================
                MENU
            ================================================== --}}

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


                {{-- KELOLA USER AKTIF --}}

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


            {{-- =================================================
                PROFILE / LOGOUT
            ================================================== --}}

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


                {{-- LOGOUT --}}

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


            {{-- =================================================
                TOPBAR
            ================================================== --}}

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


                        {{-- USER --}}

                        <div class="hidden sm:block text-right">

                            <p class="text-sm font-semibold text-slate-800">
                                {{ auth()->user()->name }}
                            </p>

                            <p class="text-xs text-slate-500">
                                Administrator
                            </p>

                        </div>


                        {{-- AVATAR --}}

                        <div
                            class="w-11 h-11 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/25">

                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                        </div>

                    </div>

                </div>

            </header>


            {{-- =================================================
                CONTENT
            ================================================== --}}

            <section class="p-5 sm:p-8">


                {{-- SUCCESS MESSAGE --}}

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


                {{-- =================================================
                    PAGE HEADER
                ================================================== --}}

                <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">


                    {{-- TAMBAH USER --}}

                    <button
                        type="button"
                        id="openAddUserModal"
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

                    </button>

                </div>


                {{-- =================================================
                    TABLE
                ================================================== --}}

                <div
                    class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">


                    {{-- TABLE HEADER --}}

                    <div
                        class="px-6 py-5 border-b border-slate-200">

                        <h3 class="text-lg font-bold text-slate-900">
                            Daftar User
                        </h3>

                        <p class="text-sm text-slate-500 mt-1">
                            Semua akun pengguna selain administrator.
                        </p>

                    </div>


                    {{-- TABLE --}}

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

                                                <button
                                                    type="button"
                                                    data-edit-user
                                                    data-id="{{ $user->id }}"
                                                    data-name="{{ $user->name }}"
                                                    data-username="{{ $user->username }}"
                                                    data-role="{{ $user->role }}"
                                                    data-kelompok="{{ $user->kelompok }}"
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

                                                </button>


                                                {{-- HAPUS --}}

                                                <form
                                                    method="POST"
                                                    action="{{ route('admin.user.destroy', $user) }}"
                                                    class="delete-user-form">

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


                {{-- =================================================
                    FOOTER
                ================================================== --}}

                <div class="mt-8 text-center">

                    <p class="text-xs text-slate-400">

                        Sistem Informasi Laporan PKL • 2026

                    </p>

                </div>

            </section>

        </main>

    </div>


    {{-- =====================================================
        TAMBAH USER MODAL
    ====================================================== --}}

    <div
        id="addUserModal"
        class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">


        {{-- BACKDROP --}}

        <div
            id="addModalBackdrop"
            class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm">
        </div>


        {{-- MODAL --}}

        <div
            class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl overflow-hidden">


            {{-- HEADER --}}

            <div
                class="px-6 py-5 border-b border-slate-200 flex items-center justify-between">

                <div>

                    <h3 class="text-lg font-bold text-slate-900">
                        Tambah User
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Tambahkan akun pengguna baru.
                    </p>

                </div>


                <button
                    type="button"
                    id="closeAddModal"
                    class="w-9 h-9 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5 mx-auto"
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


            {{-- FORM --}}

            <form
                method="POST"
                action="{{ route('admin.user.store') }}"
                id="addUserForm"
                class="p-6 space-y-5">

                @csrf


                {{-- NAMA --}}

                <div>

                    <label
                        for="add_name"
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Nama

                    </label>

                    <input
                        type="text"
                        id="add_name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition"
                        placeholder="Masukkan nama user">

                </div>


                {{-- USERNAME --}}

                <div>

                    <label
                        for="add_username"
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Username

                    </label>

                    <input
                        type="text"
                        id="add_username"
                        name="username"
                        value="{{ old('username') }}"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition"
                        placeholder="Masukkan username">

                </div>


                {{-- PASSWORD --}}

                <div>

                    <label
                        for="add_password"
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Password

                    </label>

                    <input
                        type="password"
                        id="add_password"
                        name="password"
                        minlength="8"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition"
                        placeholder="Minimal 8 karakter">

                </div>


                {{-- ROLE --}}

                <div>

                    <label
                        for="add_role"
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Role

                    </label>

                    <select
                        id="add_role"
                        name="role"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition">

                        <option value="">
                            Pilih Role
                        </option>

                        <option value="siswa">
                            Siswa
                        </option>

                        <option value="pembimbing">
                            Pembimbing
                        </option>

                        <option value="guru">
                            Guru
                        </option>

                    </select>

                </div>


                {{-- KELOMPOK --}}

                <div
                    id="addKelompokWrapper"
                    class="hidden">

                    <label
                        for="add_kelompok"
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Kelompok

                    </label>

                    <select
                        id="add_kelompok"
                        name="kelompok"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition">

                        <option value="">
                            Pilih Kelompok
                        </option>

                        <option value="Kelompok 1">
                            Kelompok 1
                        </option>

                        <option value="Kelompok 2">
                            Kelompok 2
                        </option>

                    </select>

                </div>


                {{-- BUTTON --}}

                <div class="flex items-center justify-end gap-3 pt-2">

                    <button
                        type="button"
                        id="cancelAddModal"
                        class="px-5 py-3 rounded-xl border border-slate-300 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">

                        Batal

                    </button>


                    <button
                        type="submit"
                        class="px-5 py-3 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 shadow-md shadow-blue-500/20 transition">

                        Tambah User

                    </button>

                </div>

            </form>

        </div>

    </div>


    {{-- =====================================================
        EDIT USER MODAL
    ====================================================== --}}

    <div
        id="editUserModal"
        class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">


        {{-- BACKDROP --}}

        <div
            id="editModalBackdrop"
            class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm">
        </div>


        {{-- MODAL --}}

        <div
            class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl overflow-hidden">


            {{-- HEADER --}}

            <div
                class="px-6 py-5 border-b border-slate-200 flex items-center justify-between">

                <div>

                    <h3 class="text-lg font-bold text-slate-900">
                        Edit User
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Perbarui data akun pengguna.
                    </p>

                </div>


                <button
                    type="button"
                    id="closeEditModal"
                    class="w-9 h-9 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5 mx-auto"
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


            {{-- FORM --}}

            <form
                id="editUserForm"
                method="POST"
                class="p-6 space-y-5">

                @csrf
                @method('PUT')


                {{-- NAMA --}}

                <div>

                    <label
                        for="edit_name"
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Nama

                    </label>

                    <input
                        type="text"
                        id="edit_name"
                        name="name"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition">

                </div>


                {{-- USERNAME --}}

                <div>

                    <label
                        for="edit_username"
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Username

                    </label>

                    <input
                        type="text"
                        id="edit_username"
                        name="username"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition">

                </div>


                {{-- PASSWORD --}}

                <div>

                    <label
                        for="edit_password"
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Password Baru
                        <span class="font-normal text-slate-400">
                            (opsional)
                        </span>

                    </label>

                    <input
                        type="password"
                        id="edit_password"
                        name="password"
                        minlength="8"
                        placeholder="Kosongkan jika tidak ingin mengubah"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition">

                </div>


                {{-- ROLE --}}

                <div>

                    <label
                        for="edit_role"
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Role

                    </label>

                    <select
                        id="edit_role"
                        name="role"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition">

                        <option value="siswa">
                            Siswa
                        </option>

                        <option value="pembimbing">
                            Pembimbing
                        </option>

                        <option value="guru">
                            Guru
                        </option>

                    </select>

                </div>


                {{-- KELOMPOK --}}

                <div id="editKelompokWrapper">

                    <label
                        for="edit_kelompok"
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Kelompok

                    </label>

                    <select
                        id="edit_kelompok"
                        name="kelompok"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition">

                        <option value="">
                            Pilih Kelompok
                        </option>

                        <option value="Kelompok 1">
                            Kelompok 1
                        </option>

                        <option value="Kelompok 2">
                            Kelompok 2
                        </option>

                    </select>

                </div>


                {{-- BUTTON --}}

                <div class="flex items-center justify-end gap-3 pt-2">

                    <button
                        type="button"
                        id="cancelEditModal"
                        class="px-5 py-3 rounded-xl border border-slate-300 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">

                        Batal

                    </button>


                    <button
                        type="submit"
                        class="px-5 py-3 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 shadow-md shadow-blue-500/20 transition">

                        Simpan Perubahan

                    </button>

                </div>

            </form>

        </div>

    </div>


    {{-- =====================================================
        JAVASCRIPT
    ====================================================== --}}

    <script>

        document.addEventListener('DOMContentLoaded', function () {


            // =================================================
            // TAMBAH USER MODAL
            // =================================================

            const addModal = document.getElementById('addUserModal');
            const addForm = document.getElementById('addUserForm');

            const openAddModalButton =
                document.getElementById('openAddUserModal');

            const closeAddModalButton =
                document.getElementById('closeAddModal');

            const cancelAddModalButton =
                document.getElementById('cancelAddModal');

            const addModalBackdrop =
                document.getElementById('addModalBackdrop');

            const addRole =
                document.getElementById('add_role');

            const addKelompok =
                document.getElementById('add_kelompok');

            const addKelompokWrapper =
                document.getElementById('addKelompokWrapper');


            function openAddModal() {

                addModal.classList.remove('hidden');

                document.body.classList.add('overflow-hidden');

            }


            function closeAddModal() {

                addModal.classList.add('hidden');

                document.body.classList.remove('overflow-hidden');

                addForm.reset();

                addKelompokWrapper.classList.add('hidden');

                addKelompok.required = false;

            }


            openAddModalButton.addEventListener(
                'click',
                openAddModal
            );


            closeAddModalButton.addEventListener(
                'click',
                closeAddModal
            );


            cancelAddModalButton.addEventListener(
                'click',
                closeAddModal
            );


            addModalBackdrop.addEventListener(
                'click',
                closeAddModal
            );


            // Tampilkan kelompok jika role siswa

            addRole.addEventListener('change', function () {

                if (this.value === 'siswa') {

                    addKelompokWrapper.classList.remove('hidden');

                    addKelompok.required = true;

                } else {

                    addKelompokWrapper.classList.add('hidden');

                    addKelompok.required = false;

                    addKelompok.value = '';

                }

            });


            // =================================================
            // EDIT MODAL
            // =================================================

            const editModal =
                document.getElementById('editUserModal');

            const editForm =
                document.getElementById('editUserForm');

            const editName =
                document.getElementById('edit_name');

            const editUsername =
                document.getElementById('edit_username');

            const editPassword =
                document.getElementById('edit_password');

            const editRole =
                document.getElementById('edit_role');

            const editKelompok =
                document.getElementById('edit_kelompok');

            const editKelompokWrapper =
                document.getElementById('editKelompokWrapper');


            function openEditModal(button) {

                const id = button.dataset.id;

                const name = button.dataset.name;

                const username = button.dataset.username;

                const role = button.dataset.role;

                const kelompok = button.dataset.kelompok;


                editForm.action =
                    `/admin/user/${id}`;


                editName.value =
                    name || '';

                editUsername.value =
                    username || '';

                editPassword.value =
                    '';

                editRole.value =
                    role || 'siswa';

                editKelompok.value =
                    kelompok || '';


                if (role === 'siswa') {

                    editKelompokWrapper.classList.remove('hidden');

                    editKelompok.required = true;

                } else {

                    editKelompokWrapper.classList.add('hidden');

                    editKelompok.required = false;

                    editKelompok.value = '';

                }


                editModal.classList.remove('hidden');

                document.body.classList.add('overflow-hidden');

            }


            function closeEditModal() {

                editModal.classList.add('hidden');

                document.body.classList.remove('overflow-hidden');

            }


            document
                .querySelectorAll('[data-edit-user]')
                .forEach(function (button) {

                    button.addEventListener(
                        'click',
                        function () {

                            openEditModal(this);

                        }
                    );

                });


            document
                .getElementById('closeEditModal')
                .addEventListener(
                    'click',
                    closeEditModal
                );


            document
                .getElementById('cancelEditModal')
                .addEventListener(
                    'click',
                    closeEditModal
                );


            document
                .getElementById('editModalBackdrop')
                .addEventListener(
                    'click',
                    closeEditModal
                );


            editRole.addEventListener('change', function () {

                if (this.value === 'siswa') {

                    editKelompokWrapper.classList.remove('hidden');

                    editKelompok.required = true;

                } else {

                    editKelompokWrapper.classList.add('hidden');

                    editKelompok.required = false;

                    editKelompok.value = '';

                }

            });


            // =================================================
            // KONFIRMASI HAPUS
            // =================================================

            document
                .querySelectorAll('.delete-user-form')
                .forEach(function (form) {

                    form.addEventListener(
                        'submit',
                        function (event) {

                            const confirmed = confirm(
                                'Apakah kamu yakin ingin menghapus user ini?'
                            );


                            if (!confirmed) {

                                event.preventDefault();

                            }

                        }
                    );

                });


            // =================================================
            // ESC UNTUK MENUTUP MODAL
            // =================================================

            document.addEventListener(
                'keydown',
                function (event) {

                    if (event.key === 'Escape') {

                        if (
                            !addModal.classList.contains('hidden')
                        ) {

                            closeAddModal();

                        }


                        if (
                            !editModal.classList.contains('hidden')
                        ) {

                            closeEditModal();

                        }

                    }

                }
            );

        });

    </script>

</body>

</html>