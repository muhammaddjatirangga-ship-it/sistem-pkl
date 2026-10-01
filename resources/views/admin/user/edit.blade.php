<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit User | Sistem Informasi PKL</title>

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
                    class="w-11 h-11 rounded-xl bg-white shadow-lg flex items-center justify-center mr-3 p-1.5">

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


                <a
                    href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition">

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
                        class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center font-bold">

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
                            Edit User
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
                            class="w-11 h-11 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center font-bold">

                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                        </div>

                    </div>

                </div>

            </header>


            {{-- CONTENT --}}
            <section class="p-5 sm:p-8">

                <div class="max-w-2xl mx-auto">


                    {{-- BACK --}}
                    <div class="mb-6">

                        <a
                            href="{{ route('admin.user.index') }}"
                            class="inline-flex items-center gap-2 text-sm font-medium text-blue-600 hover:text-blue-700">

                            ← Kembali ke Kelola User

                        </a>

                    </div>


                    {{-- FORM CARD --}}
                    <div
                        class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

                        <div
                            class="px-6 py-5 border-b border-slate-200">

                            <h3 class="text-lg font-bold text-slate-900">
                                Edit User
                            </h3>

                            <p class="text-sm text-slate-500 mt-1">
                                Perbarui data akun pengguna.
                            </p>

                        </div>


                        <form
                            method="POST"
                            action="{{ route('admin.user.update', $user) }}"
                            class="p-6 space-y-5">

                            @csrf
                            @method('PUT')


                            {{-- NAMA --}}
                            <div>

                                <label
                                    for="name"
                                    class="block text-sm font-semibold text-slate-700 mb-2">

                                    Nama

                                </label>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name', $user->name) }}"
                                    required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">

                                @error('name')

                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>

                                @enderror

                            </div>


                            {{-- USERNAME --}}
                            <div>

                                <label
                                    for="username"
                                    class="block text-sm font-semibold text-slate-700 mb-2">

                                    Username

                                </label>

                                <input
                                    type="text"
                                    id="username"
                                    name="username"
                                    value="{{ old('username', $user->username) }}"
                                    required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">

                                @error('username')

                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>

                                @enderror

                            </div>


                            {{-- PASSWORD --}}
                            <div>

                                <label
                                    for="password"
                                    class="block text-sm font-semibold text-slate-700 mb-2">

                                    Password Baru

                                    <span class="font-normal text-slate-400">
                                        (opsional)
                                    </span>

                                </label>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    minlength="8"
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                                    placeholder="Kosongkan jika tidak ingin mengubah">

                                @error('password')

                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>

                                @enderror

                            </div>


                            {{-- ROLE --}}
                            <div>

                                <label
                                    for="role"
                                    class="block text-sm font-semibold text-slate-700 mb-2">

                                    Role

                                </label>

                                <select
                                    id="role"
                                    name="role"
                                    required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">

                                    <option
                                        value="siswa"
                                        {{ old('role', $user->role) === 'siswa' ? 'selected' : '' }}>

                                        Siswa

                                    </option>

                                    <option
                                        value="pembimbing"
                                        {{ old('role', $user->role) === 'pembimbing' ? 'selected' : '' }}>

                                        Pembimbing

                                    </option>

                                    <option
                                        value="guru"
                                        {{ old('role', $user->role) === 'guru' ? 'selected' : '' }}>

                                        Guru

                                    </option>

                                </select>

                                @error('role')

                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>

                                @enderror

                            </div>


                            {{-- KELOMPOK --}}
                            <div
                                id="kelompokWrapper"
                                class="{{ old('role', $user->role) === 'siswa' ? '' : 'hidden' }}">

                                <label
                                    for="kelompok"
                                    class="block text-sm font-semibold text-slate-700 mb-2">

                                    Kelompok

                                </label>

                                <select
                                    id="kelompok"
                                    name="kelompok"
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">

                                    <option value="">
                                        Pilih Kelompok
                                    </option>

                                    <option
                                        value="Kelompok 1"
                                        {{ old('kelompok', $user->kelompok) === 'Kelompok 1' ? 'selected' : '' }}>

                                        Kelompok 1

                                    </option>

                                    <option
                                        value="Kelompok 2"
                                        {{ old('kelompok', $user->kelompok) === 'Kelompok 2' ? 'selected' : '' }}>

                                        Kelompok 2

                                    </option>

                                </select>

                                @error('kelompok')

                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>

                                @enderror

                            </div>


                            {{-- BUTTON --}}
                            <div class="flex items-center justify-end gap-3 pt-2">

                                <a
                                    href="{{ route('admin.user.index') }}"
                                    class="px-5 py-3 rounded-xl border border-slate-300 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">

                                    Batal

                                </a>

                                <button
                                    type="submit"
                                    class="px-5 py-3 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 shadow-md shadow-blue-500/20 transition">

                                    Simpan Perubahan

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </section>

        </main>

    </div>


    {{-- JAVASCRIPT --}}
    <script>

        const role = document.getElementById('role');
        const kelompokWrapper = document.getElementById('kelompokWrapper');
        const kelompok = document.getElementById('kelompok');

        function toggleKelompok() {

            if (role.value === 'siswa') {

                kelompokWrapper.classList.remove('hidden');

                kelompok.required = true;

            } else {

                kelompokWrapper.classList.add('hidden');

                kelompok.required = false;

                kelompok.value = '';

            }

        }

        role.addEventListener('change', toggleKelompok);

        toggleKelompok();

    </script>

</body>

</html>