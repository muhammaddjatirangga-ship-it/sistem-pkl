<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit User | MIU Order App</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800">

    <div class="min-h-screen flex">

        {{-- =====================================================
            SIDEBAR
        ====================================================== --}}

        @include('admin.partials.sidebar')


        {{-- =====================================================
            MAIN
        ====================================================== --}}

        <main class="flex-1 lg:ml-56">


            {{-- TOPBAR --}}
            @include('admin.partials.topbar', ['judul' => 'Edit User'])


            {{-- CONTENT --}}
            <section class="p-5 sm:p-8">

                <div class="max-w-2xl mx-auto">


                    {{-- BACK --}}
                    <div class="mb-6">

                        <a
                            href="{{ \App\Support\ListPagination::url('admin.user.index') }}"
                            class="inline-flex items-center gap-2 text-sm font-medium text-blue-600 hover:text-blue-700">

                            ← Kembali ke Kelola User

                        </a>

                    </div>


                    {{-- FORM CARD --}}
                    <div
                        class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

                        <div
                            class="px-6 py-5 border-b border-slate-200">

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

                                    Nama <span class="text-red-500">*</span>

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

                                    Username <span class="text-red-500">*</span>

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

                                    Role <span class="text-red-500">*</span>

                                </label>

                                @if ($rincianData)
                                    <input
                                        type="hidden"
                                        name="role"
                                        value="{{ $user->role }}">
                                @endif

                                <select
                                    id="role"
                                    name="role"
                                    @disabled($rincianData)
                                    required
                                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition @if ($rincianData) bg-slate-100 text-slate-500 cursor-not-allowed @endif">

                                    <option
                                        value="siswa"
                                        {{ old('role', $user->role) === 'siswa' ? 'selected' : '' }}>

                                        Tester

                                    </option>

                                    <option
                                        value="pembimbing"
                                        {{ old('role', $user->role) === 'pembimbing' ? 'selected' : '' }}>

                                        PM

                                    </option>

                                    <option
                                        value="programmer"
                                        {{ old('role', $user->role) === 'programmer' ? 'selected' : '' }}>

                                        Programmer

                                    </option>

                                </select>

                                @error('role')

                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>

                                @enderror

                                @if ($rincianData)

                                    <p class="mt-1 text-xs text-slate-500">
                                        Role terkunci karena akun ini sudah memiliki data:
                                        {{ $rincianData }}.
                                    </p>

                                @endif

                            </div>


                            {{-- KELOMPOK --}}
                            <div
                                id="kelompokWrapper"
                                class="{{ old('role', $user->role) === 'siswa' ? '' : 'hidden' }}">

                                <label
                                    for="kelompok"
                                    class="block text-sm font-semibold text-slate-700 mb-2">

                                    Kelompok <span class="text-red-500">*</span>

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
                                    href="{{ \App\Support\ListPagination::url('admin.user.index') }}"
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

    @include('components.notification-modal')
</body>

</html>
