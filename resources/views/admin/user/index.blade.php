<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola User | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @include('components.bug-request-styles')

    <style>
        /* Kolom tabel user: ukuran disamakan dengan tabel role Tester & PM (12px, ringkas) */
        .au-user {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .au-avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 999px;
            background: #dbeafe;
            color: #2563eb;
            font-size: 10.5px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .au-name {
            font-weight: 600;
            color: #1f2937;
            word-break: break-word;
        }

        .au-role-pm {
            background: #f3e8ff;
            color: #7e22ce;
        }

        .au-role-programmer {
            background: #dcfce7;
            color: #15803d;
        }

        .au-role-guru {
            background: #ffedd5;
            color: #c2410c;
        }

        .au-role-admin {
            background: #f1f5f9;
            color: #475569;
        }

        .au-kelompok {
            background: #e0e7ff;
            color: #4338ca;
        }

        .au-act {
            width: 1%;
            text-align: center;
            white-space: nowrap;
        }

        .au-act-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .au-act-wrap form {
            margin: 0;
        }

        .au-field {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
    </style>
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

        <main class="flex-1 min-w-0 lg:ml-56">


            {{-- TOPBAR --}}
            @include('admin.partials.topbar', ['judul' => 'Kelola User'])


            {{-- CONTENT --}}
            <section class="p-4 sm:p-5">


                {{-- SUCCESS --}}
                @if (session('success'))

                    <div class="sp-alert">

                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">

                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />

                        </svg>

                        <span>
                            {{ session('success') }}
                        </span>

                    </div>

                @endif


                {{-- TABLE --}}
                <div class="sp-card">

                    {{-- HEADER KARTU: judul daftar + tombol tambah user --}}
                    <div class="sp-head">

                        <div class="sp-head-title">
                            Semua User
                            <span class="sp-head-count">{{ $userList->total() }}</span>
                        </div>

                        <a href="{{ route('admin.user.create') }}" class="sp-newbtn">
                            <span style="font-size:14px;line-height:1">+</span>
                            Tambah User
                        </a>

                    </div>


                    {{-- FILTER: jumlah data + pencarian --}}
                    <form method="GET" action="{{ route('admin.user.index') }}" class="sp-filter">

                        <label class="au-field">
                            Show
                            <select name="show" class="sp-select" onchange="this.form.submit()">
                                @foreach ([5, 10, 15, 25, 50, 100] as $opsi)
                                    <option value="{{ $opsi }}" @selected((int) $perPage === $opsi)>{{ $opsi }}
                                    </option>
                                @endforeach
                            </select>
                            data
                        </label>

                        <div class="sp-search">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="7" />
                                <path stroke-linecap="round" d="M21 21l-4.3-4.3" />
                            </svg>
                            <input type="text" id="au-search" name="search"
                                value="{{ $search }}" autocomplete="off"
                                placeholder="Cari nama atau username..." class="sp-input">
                        </div>

                        <button type="submit" class="sp-gobtn">Cari</button>

                        @if ($search !== '')
                            <a href="{{ route('admin.user.index') }}" class="sp-reset">Reset</a>
                        @endif

                    </form>


                    @if ($userList->count() > 0)

                        <div class="sp-wrap">

                            <table class="sp-table">

                                <thead>

                                    <tr>
                                        <th class="sp-no">No</th>
                                        <th>Nama</th>
                                        <th>Username</th>
                                        <th>Role</th>
                                        <th>Kelompok</th>
                                        <th style="text-align:center">Aksi</th>
                                    </tr>

                                </thead>


                                <tbody>

                                    @foreach ($userList as $user)

                                        @php
                                            $roleClass = match ($user->role) {
                                                'pembimbing' => 'au-role-pm',
                                                'programmer' => 'au-role-programmer',
                                                'guru' => 'au-role-guru',
                                                'admin' => 'au-role-admin',
                                                default => 'sp-chip-blue',
                                            };
                                        @endphp

                                        <tr>

                                            {{-- NO --}}
                                            <td class="sp-no">
                                                {{ $userList->firstItem() + $loop->index }}
                                            </td>


                                            {{-- NAMA --}}
                                            <td>
                                                <div class="au-user">

                                                    <span class="au-avatar">
                                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                                    </span>

                                                    <span class="au-name">
                                                        {{ $user->name }}
                                                    </span>

                                                </div>
                                            </td>


                                            {{-- USERNAME --}}
                                            <td class="sp-muted">
                                                {{ $user->username }}
                                            </td>


                                            {{-- ROLE --}}
                                            <td>
                                                <span class="sp-chip {{ $roleClass }}">
                                                    {{ $user->roleLabel() }}
                                                </span>
                                            </td>


                                            {{-- KELOMPOK --}}
                                            <td>
                                                @if ($user->kelompok)
                                                    <span class="sp-chip au-kelompok">
                                                        {{ $user->kelompok }}
                                                    </span>
                                                @else
                                                    <span class="sp-muted">-</span>
                                                @endif
                                            </td>


                                            {{-- AKSI --}}
                                            <td class="au-act">
                                                <div class="au-act-wrap">

                                                    {{-- EDIT --}}
                                                    <a href="{{ route('admin.user.edit', $user) }}"
                                                        class="sp-btn sp-edit" title="Edit User" aria-label="Edit User">

                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">

                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5" />

                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />

                                                        </svg>

                                                    </a>


                                                    {{-- HAPUS --}}
                                                    <form method="POST"
                                                        action="{{ route('admin.user.destroy', $user) }}"
                                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus user ini?');">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="sp-btn sp-del"
                                                            title="Hapus User" aria-label="Hapus User">

                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke="currentColor"
                                                                stroke-width="2">

                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-9 0h14" />

                                                            </svg>

                                                        </button>

                                                    </form>

                                                </div>
                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>


                        <x-compact-pager :paginator="$userList" noun="user" />
                    @else

                        {{-- EMPTY STATE --}}
                        <div class="sp-empty">

                            <div class="sp-empty-ico">

                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.8">

                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2" />

                                    <circle cx="9" cy="7" r="4" />

                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />

                                </svg>

                            </div>

                            <h4>
                                {{ $search !== '' ? 'User tidak ditemukan' : 'Belum ada user' }}
                            </h4>

                            <p>
                                {{ $search !== ''
                                    ? 'Tidak ada user yang cocok dengan pencarian "' . $search . '".'
                                    : 'Tambahkan user untuk mulai mengelola akun.' }}
                            </p>

                        </div>

                    @endif

                </div>


                <div class="mt-4 text-center">

                    <p class="text-xs text-slate-400">
                        Sistem Informasi Laporan PKL • 2026
                    </p>

                </div>


                {{-- Pencarian otomatis: cari 0,4 detik setelah berhenti mengetik --}}
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const input = document.getElementById('au-search');

                        if (!input) return;

                        let timer;

                        input.addEventListener('input', function() {
                            clearTimeout(timer);

                            timer = setTimeout(function() {
                                input.form.submit();
                            }, 400);
                        });

                        input.form.addEventListener('submit', function() {
                            clearTimeout(timer);
                        });
                    });
                </script>

            </section>

        </main>

    </div>

</body>

</html>
