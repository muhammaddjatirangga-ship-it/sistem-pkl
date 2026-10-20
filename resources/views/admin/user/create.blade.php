<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah User | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800">

    <div class="min-h-screen flex">

        {{-- SIDEBAR --}}
        @include('admin.partials.sidebar')


        {{-- MAIN --}}
        <main class="flex-1 lg:ml-60">

            {{-- TOPBAR --}}
            @include('admin.partials.topbar', ['judul' => 'Tambah User'])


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
                                Tambah User
                            </h3>

                            <p class="text-sm text-slate-500 mt-1">
                                Tambahkan akun pengguna baru.
                            </p>

                        </div>


                        <form
                            method="POST"
                            action="{{ route('admin.user.store') }}"
                            class="p-6 space-y-5">

                            @csrf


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
                                    value="{{ old('name') }}"
                                    required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                                    placeholder="Masukkan nama user">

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
                                    value="{{ old('username') }}"
                                    required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                                    placeholder="Masukkan username">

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

                                    Password

                                </label>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    minlength="8"
                                    required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                                    placeholder="Minimal 8 karakter">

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

                                    <option value="">
                                        Pilih Role
                                    </option>

                                    <option
                                        value="siswa"
                                        {{ old('role') === 'siswa' ? 'selected' : '' }}>

                                        Tester

                                    </option>

                                    <option
                                        value="pembimbing"
                                        {{ old('role') === 'pembimbing' ? 'selected' : '' }}>

                                        PM

                                    </option>

                                    <option
                                        value="programmer"
                                        {{ old('role') === 'programmer' ? 'selected' : '' }}>

                                        Programmer

                                    </option>

                                    <option
                                        value="guru"
                                        {{ old('role') === 'guru' ? 'selected' : '' }}>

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
                                class="{{ old('role') === 'siswa' ? '' : 'hidden' }}">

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
                                        {{ old('kelompok') === 'Kelompok 1' ? 'selected' : '' }}>

                                        Kelompok 1

                                    </option>

                                    <option
                                        value="Kelompok 2"
                                        {{ old('kelompok') === 'Kelompok 2' ? 'selected' : '' }}>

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

                                    Tambah User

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
